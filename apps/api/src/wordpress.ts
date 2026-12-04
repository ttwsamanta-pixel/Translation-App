import {
  BadRequestException,
  Body,
  ConflictException,
  Controller,
  Delete,
  Get,
  NotFoundException,
  Param,
  Post,
  Put,
  Req,
} from '@nestjs/common';
import type { Request } from 'express';
import { z } from 'zod';
import { execute, rows, transaction } from '../../../packages/database/src/db';
import { accountManagers, domainManagers } from '../../../packages/shared/src/roles';
import {
  protectWordPressPassword,
  testWordPress,
  validateDestination,
  WordPressError,
  type WordPressDestination,
} from '../../../packages/shared/src/wordpress';
import { authorize } from './management';
import { wordpressMigrationSchema } from '../../../packages/shared/src/wordpress-migration';

const id = z.coerce.number().int().min(1).max(4_294_967_295);
const settings = z.object({
  siteId: id,
  username: z
    .string()
    .trim()
    .min(1)
    .max(190)
    .regex(/^[^:\r\n]+$/),
  password: z.string().trim().min(8).max(128).optional(),
  enabled: z.boolean(),
  publishMode: z.enum(['draft', 'publish']),
  retentionEnabled: z.boolean(),
  retentionDays: z.number().int().min(30).max(1095),
  graceDays: z.number().int().min(0).max(90),
});
function parse<T>(schema: z.ZodType<T>, input: unknown): T {
  const parsed = schema.safeParse(input);
  if (!parsed.success)
    throw new BadRequestException(
      parsed.error.issues.map((issue) => issue.path.join('.') + ' ' + issue.message),
    );
  return parsed.data;
}

@Controller('api/v1/wordpress')
export class WordPressController {
  @Get('migrations')
  async migrations(@Req() request: Request) {
    await authorize(request, domainManagers);
    return { items: await rows('SELECT * FROM wordpress_migrations WHERE removed_at IS NULL ORDER BY id DESC LIMIT 50') };
  }

  @Post('migrations')
  async createMigration(@Req() request: Request, @Body() body: unknown) {
    await authorize(request, accountManagers);
    if (process.env.WORDPRESS_PUBLISH_ENABLED !== 'true')
      throw new ConflictException('Enable the WordPress worker first.');
    const plan = parse(wordpressMigrationSchema, body);
    plan.domains = [...new Set(plan.domains)];
    const eligible = await rows<{ domain_id: number }>(`SELECT w.domain_id FROM wordpress_destinations w
      JOIN domains d ON d.id=w.domain_id JOIN translation_groups g ON g.id=d.group_id
      WHERE w.enabled=1 AND w.verified_at IS NOT NULL AND d.enabled=1 AND g.enabled=1`);
    const available = new Set(eligible.map((destination) => destination.domain_id));
    if (plan.domains.some((domainId) => !available.has(domainId)))
      throw new BadRequestException('Select active, verified WordPress destinations.');
    if (
      plan.providerId &&
      !(await rows('SELECT id FROM translation_providers WHERE id=? AND enabled=1', [plan.providerId])).length
    )
      throw new BadRequestException('Choose an enabled provider.');
    const result = await execute('INSERT INTO wordpress_migrations (plan) VALUES (?)', [
      JSON.stringify(plan),
    ]);
    return { id: result.insertId };
  }

  @Post('migrations/:migration/retry')
  async retryMigration(@Req() request: Request, @Param('migration') migration: string) {
    await authorize(request, accountManagers);
    const result = await execute(
      `UPDATE wordpress_migrations SET state='pending',error_code=NULL,retry_generation=retry_generation+1
      WHERE id=? AND removed_at IS NULL AND state='failed'`,
      [parse(id, migration)],
    );
    return { changed: Boolean(result.affectedRows) };
  }

  @Get('destinations')
  async list(@Req() request: Request) {
    await authorize(request, domainManagers);
    const [destinations, publications] = await Promise.all([
      rows(`SELECT d.id,d.hostname,d.origin,l.code,g.name group_name,COALESCE(r.priority,g.priority) priority,
        COALESCE(d.daily_limit,g.daily_limit) daily_limit,p.name provider,w.site_id,w.username,w.enabled,w.publish_mode,
        w.site_name,w.locale,w.retention_enabled,w.retention_days,w.grace_days,w.verified_at,w.last_success,w.last_error
        FROM domains d JOIN languages l ON l.id=d.language_id JOIN translation_groups g ON g.id=d.group_id
        LEFT JOIN domain_routing r ON r.domain_id=d.id JOIN translation_providers p ON p.id=COALESCE(r.provider_id,g.provider_id)
        LEFT JOIN wordpress_destinations w ON w.domain_id=d.id AND w.removed_at IS NULL
        WHERE d.removed_at IS NULL ORDER BY d.hostname`),
      rows(`SELECT w.article_id,w.domain_id,d.hostname,l.code,a.title,t.job_id,p.name provider,w.action,w.status,w.attempts,
        w.error_code,w.remote_url,w.updated_at,w.remote_media_id,w.removed_at
        FROM wordpress_publications w JOIN domains d ON d.id=w.domain_id JOIN languages l ON l.id=d.language_id
        JOIN articles a ON a.id=w.article_id JOIN article_translations t ON t.id=w.translation_id
        JOIN translation_jobs j ON j.id=t.job_id JOIN translation_providers p ON p.id=COALESCE(
          (SELECT u.provider_id FROM provider_usage u WHERE u.job_id=j.id AND u.success=1 ORDER BY u.id DESC LIMIT 1),
          j.provider_id)
        WHERE d.removed_at IS NULL AND (w.removed_at IS NULL OR w.status<>'removed')
        ORDER BY w.updated_at DESC LIMIT 100`),
    ]);
    return { enabled: process.env.WORDPRESS_PUBLISH_ENABLED === 'true', destinations, publications };
  }

  @Put('destinations/:domain')
  async save(@Req() request: Request, @Param('domain') domain: string, @Body() body: unknown) {
    await authorize(request, accountManagers);
    const domainId = parse(id, domain);
    const config = parse(settings, body);
    return transaction(async (conn) => {
      const [record] = await rows<{ origin: string }>(
        'SELECT origin FROM domains WHERE id=? AND removed_at IS NULL FOR UPDATE',
        [domainId],
        conn,
      );
      if (!record) throw new NotFoundException();
      if (config.enabled) {
        try {
          validateDestination(record.origin);
        } catch (error) {
          throw new BadRequestException((error as WordPressError).code);
        }
      }
      const [existing] = await rows<{
        site_id: number;
        username: string;
        encrypted_password: string;
        verified_at: Date | null;
      }>(
        'SELECT site_id,username,encrypted_password,verified_at FROM wordpress_destinations WHERE domain_id=? FOR UPDATE',
        [domainId],
        conn,
      );
      if (
        existing &&
        existing.site_id !== config.siteId &&
        (
          await rows(
            'SELECT article_id FROM wordpress_publications WHERE domain_id=? LIMIT 1',
            [domainId],
            conn,
          )
        ).length
      )
        throw new ConflictException(
          'This destination has publication history. Register the replacement as a new domain.',
        );
      if (!existing && !config.password)
        throw new BadRequestException('An application password is required.');
      const changed =
        !existing ||
        Boolean(config.password) ||
        existing.site_id !== config.siteId ||
        existing.username !== config.username;
      let password = existing?.encrypted_password ?? '';
      if (config.password) {
        try {
          password = protectWordPressPassword(config.password, domainId);
        } catch (error) {
          throw new BadRequestException((error as WordPressError).code);
        }
      }
      await execute(
        `INSERT INTO wordpress_destinations (domain_id,site_id,username,encrypted_password,enabled,publish_mode,retention_enabled,retention_days,grace_days,verified_at)
        VALUES (?,?,?,?,?,?,?,?,?,?) AS incoming ON DUPLICATE KEY UPDATE site_id=incoming.site_id,username=incoming.username,
        encrypted_password=incoming.encrypted_password,enabled=incoming.enabled,publish_mode=incoming.publish_mode,
        retention_enabled=incoming.retention_enabled,retention_days=incoming.retention_days,grace_days=incoming.grace_days,verified_at=incoming.verified_at,removed_at=NULL`,
        [
          domainId,
          config.siteId,
          config.username,
          password,
          config.enabled,
          config.publishMode,
          config.retentionEnabled,
          config.retentionDays,
          config.graceDays,
          changed ? null : (existing?.verified_at ?? null),
        ],
        conn,
      );
      if (changed) await execute('DELETE FROM wordpress_menu_deliveries WHERE domain_id=?', [domainId], conn);
      return { saved: true };
    });
  }

  @Post('destinations/:domain/test')
  async test(@Req() request: Request, @Param('domain') domain: string) {
    await authorize(request, accountManagers);
    const domainId = parse(id, domain);
    const [destination] = await rows<WordPressDestination>(
      `SELECT w.*,d.origin,l.code FROM wordpress_destinations w JOIN domains d ON d.id=w.domain_id
        JOIN languages l ON l.id=d.language_id WHERE w.domain_id=?`,
      [domainId],
    );
    if (!destination) throw new NotFoundException();
    try {
      const result = await testWordPress(destination);
      await execute(
        `UPDATE wordpress_destinations SET verified_at=COALESCE(verified_at,UTC_TIMESTAMP()),last_error=NULL,site_name=?,locale=?
        WHERE domain_id=? AND site_id=? AND username=? AND encrypted_password=?`,
        [
          result.siteName,
          result.locale,
          domainId,
          destination.site_id,
          destination.username,
          destination.encrypted_password,
        ],
      );
      return { connected: true, ...result };
    } catch (error) {
      const code = error instanceof WordPressError ? error.code : 'wordpress_test_failed';
      await execute('UPDATE wordpress_destinations SET last_error=? WHERE domain_id=?', [code, domainId]);
      return { connected: false, code };
    }
  }

  @Post('publications/:domain/:article/retry')
  async retry(@Req() request: Request, @Param('domain') domain: string, @Param('article') article: string) {
    await authorize(request, accountManagers);
    const result = await execute(
      `UPDATE wordpress_publications SET status='pending',generation=generation+1,attempts=0,error_code=NULL
      WHERE domain_id=? AND article_id=? AND status='failed'`,
      [parse(id, domain), parse(id, article)],
    );
    return { changed: Boolean(result.affectedRows) };
  }

  @Post('publications/:domain/:article/publish')
  async publishDraft(
    @Req() request: Request,
    @Param('domain') domain: string,
    @Param('article') article: string,
  ) {
    await authorize(request, accountManagers);
    return this.queueDraft(parse(id, domain), parse(id, article));
  }

  @Post('publications/publish')
  async publishDrafts(@Req() request: Request, @Body() body: unknown) {
    await authorize(request, accountManagers);
    const { items } = parse(z.object({ items: z.array(z.object({ domainId: id, articleId: id })).min(1).max(100) }), body);
    const unique = new Map(items.map((item) => [item.domainId + ':' + item.articleId, item]));
    let published = 0;
    for (const item of unique.values()) {
      if ((await this.queueDraft(item.domainId, item.articleId)).changed) published++;
    }
    return { published, skipped: unique.size - published };
  }

  @Delete('destinations/:domain')
  async removeDestination(@Req() request: Request, @Param('domain') domain: string) {
    await authorize(request, accountManagers);
    const result = await execute(`UPDATE wordpress_destinations SET enabled=0,verified_at=NULL,removed_at=UTC_TIMESTAMP()
      WHERE domain_id=? AND removed_at IS NULL`, [parse(id, domain)]);
    return { changed: Boolean(result.affectedRows) };
  }

  @Delete('migrations/:migration')
  async removeMigration(@Req() request: Request, @Param('migration') migration: string) {
    await authorize(request, accountManagers);
    const result = await execute(`UPDATE wordpress_migrations SET removed_at=UTC_TIMESTAMP(),
      state=IF(state='pending','cancelled',state) WHERE id=? AND removed_at IS NULL AND state<>'running'`, [parse(id, migration)]);
    if (!result.affectedRows) throw new ConflictException('Wait for the backfill to finish before deleting it.');
    return { changed: true };
  }

  @Delete('publications/:domain/:article')
  async removePublication(@Req() request: Request, @Param('domain') domain: string, @Param('article') article: string) {
    await authorize(request, accountManagers);
    const result = await execute(`UPDATE wordpress_publications p JOIN wordpress_destinations w ON w.domain_id=p.domain_id
      SET p.removed_at=UTC_TIMESTAMP(),p.generation=p.generation+1,p.attempts=0,p.error_code=NULL,
        p.status=IF(p.status='removed','removed','pending'),p.action='withdraw'
      WHERE p.domain_id=? AND p.article_id=? AND p.removed_at IS NULL AND w.enabled=1 AND w.verified_at IS NOT NULL`,
      [parse(id, domain), parse(id, article)]);
    if (!result.affectedRows) throw new ConflictException('An enabled, verified destination is required to remove this WordPress post.');
    return { changed: true };
  }

  private async queueDraft(domainId: number, articleId: number) {
    const result = await execute(
      `UPDATE wordpress_publications p JOIN wordpress_destinations w ON w.domain_id=p.domain_id
      JOIN domains d ON d.id=p.domain_id JOIN articles a ON a.id=p.article_id
      JOIN article_translations t ON t.id=p.translation_id
      SET p.action='publish',p.status='pending',p.generation=p.generation+1,p.attempts=0,p.error_code=NULL
      WHERE p.domain_id=? AND p.article_id=? AND p.removed_at IS NULL AND p.action='draft' AND p.status='synced'
        AND w.enabled=1 AND w.verified_at IS NOT NULL AND d.enabled=1 AND a.status='publish' AND t.state='published'`,
      [domainId, articleId],
    );
    return { changed: Boolean(result.affectedRows) };
  }
}
