import { z } from 'zod';
import { execute, rows } from '../../../packages/database/src/db';
import { normalizeHost } from '../../../packages/shared/src/article';
import { testWordPress, wordpressRequest, WordPressError, type WordPressDestination } from '../../../packages/shared/src/wordpress';
import type { WordPressMenus } from '../../../packages/shared/src/wordpress-menu';

type MenuDelivery = WordPressDestination & {
  source_host: string;
  revision: number;
  menus: WordPressMenus;
};

async function existingCategories({ menus, domain_id, source_host }: MenuDelivery) {
  const ids = [...new Set(Object.values(menus).flat()
    .filter((item) => item.type === 'category').map((item) => item.target))];
  if (!ids.length) return {};
  const names = await rows<{ source_id: number; label: string }>(
    `SELECT source_id,label FROM (
      SELECT requested.source_id,
        JSON_UNQUOTE(JSON_EXTRACT(t.localized_terms,CONCAT('$.categories[',categories.ordinal-1,']'))) label,
        ROW_NUMBER() OVER(PARTITION BY requested.source_id ORDER BY p.updated_at DESC,p.article_id DESC) preference
      FROM wordpress_publications p JOIN article_translations t ON t.id=p.translation_id
      JOIN translation_jobs j ON j.id=t.job_id JOIN articles a ON a.id=p.article_id
      JOIN article_versions v ON v.article_id=a.id AND v.source_hash=j.source_hash
      CROSS JOIN JSON_TABLE(v.payload,'$.categoryIds[*]' COLUMNS(ordinal FOR ORDINALITY,source_id BIGINT PATH '$')) categories
      JOIN JSON_TABLE(?,'$[*]' COLUMNS(source_id BIGINT PATH '$')) requested ON requested.source_id=categories.source_id
      WHERE p.domain_id=? AND a.source_host=? AND p.status='synced' AND p.action IN ('publish','draft')
      AND p.removed_at IS NULL AND t.localized_terms IS NOT NULL
    ) ranked WHERE preference=1 AND label IS NOT NULL AND label<>''`,
    [JSON.stringify(ids), domain_id, source_host],
  );
  return Object.fromEntries(names.map((row) => [String(row.source_id), row.label]));
}

export async function syncWordPressMenus() {
  const source = normalizeHost(process.env.SOURCE_HOST ?? '');
  const deliveries = await rows<MenuDelivery>(
    `SELECT w.domain_id,w.site_id,w.username,w.encrypted_password,d.origin,l.code,s.source_host,s.revision,s.menus
      FROM wordpress_menu_sources s
      JOIN wordpress_destinations w ON w.enabled=1 AND w.verified_at IS NOT NULL AND w.removed_at IS NULL
      JOIN domains d ON d.id=w.domain_id AND d.enabled=1 AND d.removed_at IS NULL
      JOIN languages l ON l.id=d.language_id
      LEFT JOIN wordpress_menu_deliveries m ON m.domain_id=w.domain_id AND m.source_host=s.source_host
      WHERE s.source_host=? AND (m.domain_id IS NULL OR (m.revision<s.revision AND m.next_attempt<=UTC_TIMESTAMP()))
      ORDER BY w.domain_id LIMIT 8`, [source],
  );
  await Promise.all(deliveries.map(async (delivery) => {
    const { domain_id, source_host, revision, menus, site_id, origin } = delivery;
    try {
      await testWordPress(delivery);
      await wordpressRequest(delivery, 'menus', z.object({ accepted: z.literal(true) }), {
        siteId: site_id, origin, sourceHost: source_host, revision: Number(revision), menus,
        categories: await existingCategories(delivery),
      });
      await execute(
        `INSERT INTO wordpress_menu_deliveries VALUES (?,?,?,UTC_TIMESTAMP()) AS incoming
        ON DUPLICATE KEY UPDATE revision=GREATEST(wordpress_menu_deliveries.revision,incoming.revision),
        next_attempt=UTC_TIMESTAMP()`,
        [domain_id, source_host, revision],
      );
    } catch (error) {
      await execute(
        `INSERT INTO wordpress_menu_deliveries VALUES (?,?,0,UTC_TIMESTAMP()+INTERVAL 5 MINUTE) AS incoming
        ON DUPLICATE KEY UPDATE next_attempt=incoming.next_attempt`,
        [domain_id, source_host],
      );
      console.error(JSON.stringify({ event: 'wordpress_menu_sync_failed', domainId: domain_id,
        code: error instanceof WordPressError ? error.code : 'menu_sync_error' }));
    }
  }));
}
