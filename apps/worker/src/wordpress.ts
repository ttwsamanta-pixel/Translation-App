import { Queue, Worker } from 'bullmq';
import type IORedis from 'ioredis';
import { z } from 'zod';
import { execute, rows, transaction } from '../../../packages/database/src/db';
import {
  articleSchema,
  normalizeHost,
  sha256,
  localDay,
  type Article,
} from '../../../packages/shared/src/article';
import {
  retentionCutoff,
  sourceBackfill,
  testWordPress,
  wordpressRequest,
  WordPressError,
  type WordPressDestination,
} from '../../../packages/shared/src/wordpress';
import {
  wordpressMigrationSchema,
  type WordPressMigration,
} from '../../../packages/shared/src/wordpress-migration';
import { storeArticle } from '../../api/src/ingest';
import { syncWordPressMenus } from './wordpress-menus';

export const wordpressQueue = 'wordpress-publication';
type Action = 'draft' | 'publish' | 'withdraw' | 'expire';
type Job = { articleId: number; domainId: number; generation: number };
const migrationQueue = 'wordpress-backfill';
type MigrationJob = { id: number; sourceCursor: number; retry_generation: number };
const sourcePage = z.object({
  items: z.array(articleSchema).max(20),
  cursor: z.number().int().nonnegative(),
  done: z.boolean(),
});

async function migrate(job: MigrationJob, lastAttempt: boolean) {
  const identity = [job.id, job.sourceCursor, job.retry_generation];
  const [record] = await rows<{ plan: WordPressMigration }>(
    `SELECT plan FROM wordpress_migrations
    WHERE id=? AND source_cursor=? AND retry_generation=? AND state IN ('pending','running')`,
    identity,
  );
  if (!record) return;
  const guard = "WHERE id=? AND source_cursor=? AND retry_generation=? AND state IN ('pending','running')";
  try {
    const parsed = wordpressMigrationSchema.safeParse(record.plan);
    if (!parsed.success) throw new WordPressError('wordpress_migration_window_expired', false);
    const plan = parsed.data;
    const { startDate, endDate, batchSize, categories } = plan;
    const claimed = await execute("UPDATE wordpress_migrations SET state='running' " + guard, identity);
    if (!claimed.affectedRows) return;
    const batch = await sourceBackfill(sourcePage, {
      startDate,
      endDate,
      categories,
      cursor: job.sourceCursor,
      limit: batchSize,
    });
    const source = normalizeHost(process.env.SOURCE_HOST ?? '');
    const expectedId = process.env.SOURCE_SITE_ID;
    if (
      (!batch.done && batch.cursor <= job.sourceCursor) ||
      batch.items.length > batchSize ||
      batch.items.some((article) => {
        const date = new Date(article.publishedAt).toISOString().slice(0, 10);
        return (
          article.sourceHost !== source ||
          normalizeHost(new URL(article.canonical).hostname) !== source ||
          (expectedId && article.siteId !== expectedId) ||
          article.status !== 'publish' ||
          article.articleType !== 'post' ||
          Number(article.postId) <= job.sourceCursor ||
          Number(article.postId) > batch.cursor ||
          date < startDate ||
          date > endDate
        );
      })
    )
      throw new WordPressError('wordpress_source_identity_mismatch', false);
    for (let offset = 0; offset < batch.items.length; offset += plan.concurrency) {
      const results = await Promise.allSettled(
        batch.items
          .slice(offset, offset + plan.concurrency)
          .map((article) =>
            transaction((conn) => storeArticle(conn, article, '', '', { ...plan, id: job.id })),
          ),
      );
      const rejected = results.find((result) => result.status === 'rejected');
      if (rejected?.status === 'rejected') throw rejected.reason;
    }
    await execute(
      `UPDATE wordpress_migrations SET source_cursor=?,processed=processed+?,state=?,error_code=NULL ` + guard,
      [batch.cursor, batch.items.length, batch.done ? 'completed' : 'running', ...identity],
    );
  } catch (error) {
    const failure = error instanceof WordPressError ? error : new WordPressError('wordpress_migration_error');
    await execute(`UPDATE wordpress_migrations SET state=?,attempts=attempts+1,error_code=? ` + guard, [
      lastAttempt || !failure.retryable ? 'failed' : 'running',
      failure.code,
      ...identity,
    ]);
    if (failure.retryable && !lastAttempt) throw failure;
  }
}
type Work = WordPressDestination & {
  translation_id: number;
  action: Action;
  status: string;
  source_hash: string;
  payload: Article;
  title: string;
  excerpt: string;
  content: string;
  slug: string;
  seo_title: string;
  seo_description: string;
  content_type: 'post' | 'page';
  published_at: Date;
  localized_terms: { categories: string[]; tags: string[]; imageAlt: string } | null;
};

const receipt = z.object({
  postId: z.number().int().nonnegative(),
  url: z.string().max(1500).default(''),
  mediaId: z.number().int().nonnegative().default(0),
});

async function publish({ articleId, domainId, generation }: Job, lastAttempt: boolean) {
  const identity = [domainId, articleId, generation];
  const [job] = await rows<Work>(
    `SELECT p.*,w.site_id,w.username,w.encrypted_password,d.origin,l.code,j.source_hash,v.payload,t.title,t.excerpt,
     t.content,t.slug,t.seo_title,t.seo_description,t.localized_terms,a.content_type,a.published_at
     FROM wordpress_publications p JOIN wordpress_destinations w ON w.domain_id=p.domain_id
     JOIN domains d ON d.id=p.domain_id JOIN languages l ON l.id=d.language_id
     JOIN articles a ON a.id=p.article_id JOIN article_translations t ON t.id=p.translation_id
     JOIN translation_jobs j ON j.id=t.job_id JOIN article_versions v ON v.article_id=a.id AND v.source_hash=j.source_hash
     WHERE p.domain_id=? AND p.article_id=? AND p.generation=? AND w.enabled=1 AND w.verified_at IS NOT NULL AND d.enabled=1
       AND p.status IN ('pending','retrying') AND (p.action IN ('withdraw','expire') OR (t.state='published' AND a.status='publish'))`,
    identity,
  );
  if (!job) return;
  try {
    await testWordPress(job);
    const remote = await wordpressRequest(job, 'publications', receipt, {
      key: sha256(job.payload.sourceHost + ':' + job.payload.postId),
      revision: job.translation_id,
      generation,
      sourceHash: job.source_hash,
      siteId: job.site_id,
      origin: job.origin,
      sourceCanonical: job.payload.canonical,
      sourceAuthor: job.payload.author,
      pageTemplate: job.payload.pageTemplate ?? '',
      action: job.action,
      type: job.content_type,
      title: job.title,
      content: job.content,
      excerpt: job.excerpt,
      publishedAt: job.published_at.toISOString(),
      slug: job.slug,
      seoTitle: job.seo_title,
      seoDescription: job.seo_description,
      image: job.payload.featuredImage,
      imageAlt: job.localized_terms?.imageAlt ?? job.payload.imageAlt,
      categories: job.localized_terms?.categories ?? job.payload.categories,
      sourceCategoryIds: job.payload.categoryIds ?? [],
      tags: job.localized_terms?.tags ?? job.payload.tags,
    });
    const removal = job.action === 'withdraw' || job.action === 'expire';
    const url = URL.parse(remote.url);
    if (!removal && (!remote.postId || !url || url.origin !== job.origin))
      throw new WordPressError('wordpress_permalink_mismatch', false);
    await execute(
      `UPDATE wordpress_publications SET status=?,remote_post_id=?,remote_url=?,remote_media_id=?,attempts=attempts+1,error_code=NULL
      WHERE domain_id=? AND article_id=? AND generation=?`,
      [
        removal ? 'removed' : 'synced',
        remote.postId || null,
        removal ? null : remote.url,
        remote.mediaId || null,
        ...identity,
      ],
    );
    await execute(
      'UPDATE wordpress_destinations SET last_success=UTC_TIMESTAMP(),last_error=NULL WHERE domain_id=?',
      [domainId],
    );
  } catch (error) {
    const failure =
      error instanceof WordPressError ? error : new WordPressError('wordpress_publication_error');
    await execute(
      'UPDATE wordpress_publications SET status=?,attempts=attempts+1,error_code=? WHERE domain_id=? AND article_id=? AND generation=?',
      [lastAttempt || !failure.retryable ? 'failed' : 'retrying', failure.code, ...identity],
    );
    await execute('UPDATE wordpress_destinations SET last_error=? WHERE domain_id=?', [
      failure.code,
      domainId,
    ]);
    if (failure.retryable && !lastAttempt) throw failure;
  }
}

async function reconcile() {
  await execute(`INSERT INTO wordpress_publications (article_id,domain_id,translation_id,action)
    SELECT t.article_id,t.domain_id,t.id,IF(w.publish_mode='draft' OR m.publish_mode='draft','draft','publish') FROM article_translations t
    JOIN wordpress_destinations w ON w.domain_id=t.domain_id JOIN domains d ON d.id=t.domain_id JOIN articles a ON a.id=t.article_id
    LEFT JOIN wordpress_publications existing ON existing.domain_id=t.domain_id AND existing.article_id=t.article_id
    LEFT JOIN wordpress_migration_jobs m ON m.job_id=t.job_id
    WHERE w.enabled=1 AND w.verified_at IS NOT NULL AND d.enabled=1 AND t.state='published' AND t.mock=0 AND a.status='publish'
      AND existing.removed_at IS NULL
      AND (existing.action IS NULL OR existing.action<>'expire')
      AND (a.content_type='page' OR existing.article_id IS NOT NULL OR m.job_id IS NOT NULL
        OR (a.published_at >= UTC_TIMESTAMP() - INTERVAL 30 DAY AND t.updated_at >= w.verified_at))
      AND (a.content_type='page' OR w.retention_enabled=0 OR a.published_at >= DATE_SUB(UTC_TIMESTAMP(),INTERVAL (w.retention_days+w.grace_days+1) DAY))
      AND (existing.article_id IS NULL OR existing.translation_id<>t.id OR existing.action='withdraw'
        OR (existing.action='draft' AND w.publish_mode='publish' AND COALESCE(m.publish_mode,'publish')='publish'))
    ORDER BY t.id LIMIT 250
    ON DUPLICATE KEY UPDATE generation=wordpress_publications.generation+1,translation_id=t.id,
      action=IF(w.publish_mode='draft' OR m.publish_mode='draft','draft','publish'),
      status='pending',attempts=0,error_code=NULL`);
  await execute(`UPDATE wordpress_publications p JOIN wordpress_destinations w ON w.domain_id=p.domain_id
    JOIN articles a ON a.id=p.article_id
    SET p.action='withdraw',p.status='pending',p.generation=p.generation+1,p.attempts=0,p.error_code=NULL
    WHERE w.enabled=1 AND p.action IN ('publish','draft') AND (a.status='withdrawn' OR NOT EXISTS
      (SELECT 1 FROM article_translations t WHERE t.article_id=p.article_id AND t.domain_id=p.domain_id AND t.state='published'))`);
  const old = await rows<{
    domain_id: number;
    article_id: number;
    published_at: Date;
    timezone: string;
    retention_days: number;
    grace_days: number;
  }>(
    `SELECT p.domain_id,p.article_id,a.published_at,d.timezone,w.retention_days,w.grace_days
      FROM wordpress_publications p JOIN wordpress_destinations w ON w.domain_id=p.domain_id
      JOIN articles a ON a.id=p.article_id JOIN domains d ON d.id=p.domain_id
      WHERE w.enabled=1 AND w.retention_enabled=1 AND p.action IN ('publish','draft') AND a.content_type='post'
        AND a.published_at < DATE_SUB(UTC_TIMESTAMP(), INTERVAL (w.retention_days+w.grace_days-1) DAY)
      ORDER BY a.published_at,p.domain_id LIMIT 250`,
  );
  for (const item of old) {
    if (
      localDay(item.published_at, item.timezone) >=
      retentionCutoff(new Date(), item.timezone, item.retention_days, item.grace_days)
    )
      continue;
    await execute(
      `UPDATE wordpress_publications SET action='expire',status='pending',generation=generation+1,attempts=0,error_code=NULL
      WHERE domain_id=? AND article_id=? AND action IN ('draft','publish')`,
      [item.domain_id, item.article_id],
    );
  }
}

export function startWordPressPublishing(connection: IORedis) {
  if (process.env.WORDPRESS_PUBLISH_ENABLED !== 'true') return;
  const queue = new Queue<Job>(wordpressQueue, { connection });
  const backfills = new Queue<MigrationJob>(migrationQueue, { connection });
  const backfillWorker = new Worker<MigrationJob>(
    migrationQueue,
    (job) => migrate(job.data, job.attemptsMade + 1 >= (job.opts.attempts ?? 1)),
    { connection, concurrency: 1 },
  );
  backfillWorker.on('error', (error) =>
    console.error(JSON.stringify({ event: 'wordpress_migration_worker_error', type: error.name })),
  );
  const worker = new Worker<Job>(
    wordpressQueue,
    (job) => publish(job.data, job.attemptsMade + 1 >= (job.opts.attempts ?? 1)),
    {
      connection,
      concurrency: Math.max(1, Math.min(8, Number(process.env.WORDPRESS_PUBLISH_CONCURRENCY) || 2)),
    },
  );
  worker.on('error', (error) =>
    console.error(JSON.stringify({ event: 'wordpress_worker_error', type: error.name })),
  );
  let active = false;
  async function dispatch() {
    if (active || connection.status !== 'ready') return;
    active = true;
    try {
      await reconcile();
      const jobs = await rows<Job>(`SELECT p.article_id articleId,p.domain_id domainId,p.generation
        FROM wordpress_publications p JOIN wordpress_destinations w ON w.domain_id=p.domain_id JOIN domains d ON d.id=p.domain_id
        WHERE w.enabled=1 AND w.verified_at IS NOT NULL AND d.enabled=1 AND p.status IN ('pending','retrying')
        ORDER BY p.updated_at LIMIT 250`);
      await queue.addBulk(
        jobs.map((data) => ({
          name: 'sync',
          data,
          opts: {
            jobId: `wp-${data.domainId}-${data.articleId}-${data.generation}`,
            attempts: 5,
            backoff: { type: 'exponential', delay: 30_000 },
            removeOnComplete: { age: 3600 },
            removeOnFail: { age: 3600 },
          },
        })),
      );
      const plans = await rows<MigrationJob>(`SELECT id,source_cursor AS sourceCursor,retry_generation FROM wordpress_migrations
        WHERE state IN ('pending','running') ORDER BY id LIMIT 10`);
      await backfills.addBulk(
        plans.map((data) => ({
          name: 'import',
          data,
          opts: {
            jobId: `backfill-${data.id}-${data.sourceCursor}-${data.retry_generation}`,
            attempts: 4,
            backoff: { type: 'exponential', delay: 30_000 },
            removeOnComplete: { age: 3600 },
            removeOnFail: { age: 3600 },
          },
        })),
      );
    } catch (error) {
      console.error(
        JSON.stringify({
          event: 'wordpress_dispatch_error',
          type: error instanceof Error ? error.name : 'unknown',
          code: (error as { code?: string }).code,
        }),
      );
    } finally {
      active = false;
    }
  }
  const timer = setInterval(() => void dispatch(), 10_000);
  void dispatch();
  let menuSync: Promise<void> | undefined;
  const syncMenus = () => {
    menuSync ??= syncWordPressMenus().catch(() => {
      console.error(JSON.stringify({ event: 'wordpress_menu_dispatch_error' }));
    }).finally(() => { menuSync = undefined; });
  };
  const menuTimer = setInterval(syncMenus, 30_000);
  syncMenus();
  return async () => {
    clearInterval(timer);
    clearInterval(menuTimer);
    await Promise.all([worker.close(), backfillWorker.close(), menuSync]);
    await Promise.all([queue.close(), backfills.close()]);
  };
}
