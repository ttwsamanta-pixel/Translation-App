import { resolve4 } from 'node:dns/promises';
import { request } from 'node:https';
import { isIPv4 } from 'node:net';
import { z } from 'zod';
import { decryptProviderCredential, encryptProviderCredential } from './provider-credentials';
import { normalizeHost } from './host';
import { localDay } from './article';

export class WordPressError extends Error {
  constructor(
    readonly code: string,
    readonly retryable = true,
  ) {
    super(code);
  }
}

export type WordPressDestination = {
  domain_id: number;
  site_id: number;
  origin: string;
  code: string;
  username: string;
  encrypted_password: string;
};

export function wordpressCredentialKey() {
  const secret = process.env.WORDPRESS_CREDENTIAL_SECRET ?? '';
  return /^[\da-f]{64}$/i.test(secret) ? Buffer.from(secret, 'hex') : undefined;
}

export function protectWordPressPassword(password: string, domainId: number) {
  const key = wordpressCredentialKey();
  if (!key) throw new WordPressError('wordpress_secret_missing', false);
  return encryptProviderCredential(password, key, domainId);
}

export function validateDestination(origin: string) {
  const url = URL.parse(origin);
  const allowed = new Set(
    (process.env.WORDPRESS_DESTINATION_HOSTS ?? '').split(',').map((host) => host.trim().toLowerCase()),
  );
  const host = url?.hostname ?? '';
  if (
    !url ||
    url.protocol !== 'https:' ||
    url.origin !== origin ||
    url.username ||
    url.password ||
    url.port ||
    !allowed.has(host) ||
    !/^(?:[a-z0-9-]+\.)+[a-z]{2,63}$/.test(host) ||
    normalizeHost(host) === normalizeHost(process.env.SOURCE_HOST ?? 'travelandtourworld.com')
  ) {
    throw new WordPressError('wordpress_destination_not_allowed', false);
  }
  return url;
}

export function publicIPv4(address: string) {
  if (!isIPv4(address)) return false;
  const [a, b, c] = address.split('.').map(Number);
  return (
    a > 0 &&
    a < 224 &&
    a !== 10 &&
    a !== 127 &&
    !(a === 100 && b >= 64 && b <= 127) &&
    !(a === 169 && b === 254) &&
    !(a === 172 && b >= 16 && b <= 31) &&
    !(a === 192 && [0, 168].includes(b)) &&
    !(a === 198 && (b === 18 || b === 19 || (b === 51 && c === 100))) &&
    !(a === 203 && b === 0 && c === 113)
  );
}

export async function wordpressRequest<T>(
  destination: WordPressDestination,
  route: 'identity' | 'publications' | 'menus',
  schema: z.ZodType<T>,
  body?: object,
): Promise<T> {
  const url = validateDestination(destination.origin);
  const key = wordpressCredentialKey();
  if (!key) throw new WordPressError('wordpress_secret_missing', false);
  let password: string;
  try {
    password = decryptProviderCredential(destination.encrypted_password, key, destination.domain_id);
  } catch {
    throw new WordPressError('wordpress_credential_unreadable', false);
  }
  return wordpressJson(
    url,
    '/wp-json/ttw-destination/v1/' + route,
    destination.username,
    password,
    schema,
    body,
  );
}

export async function sourceBackfill<T>(schema: z.ZodType<T>, body: object) {
  const origin = process.env.WORDPRESS_SOURCE_ORIGIN ?? '';
  const username = process.env.WORDPRESS_SOURCE_USERNAME ?? '';
  const password = process.env.WORDPRESS_SOURCE_APP_PASSWORD ?? '';
  const url = URL.parse(origin);
  if (
    !url ||
    url.protocol !== 'https:' ||
    url.origin !== origin ||
    url.port ||
    normalizeHost(url.hostname) !== normalizeHost(process.env.SOURCE_HOST ?? '') ||
    !username ||
    !password
  ) {
    throw new WordPressError('wordpress_source_not_configured', false);
  }
  return wordpressJson(url, '/wp-json/ttw-source/v1/backfill', username, password, schema, body);
}

async function wordpressJson<T>(
  url: URL,
  path: string,
  username: string,
  password: string,
  schema: z.ZodType<T>,
  body?: object,
): Promise<T> {
  const addresses = await resolve4(url.hostname).catch(() => []);
  if (!addresses.length || !addresses.every(publicIPv4)) throw new WordPressError('wordpress_dns_not_public');
  const raw = body === undefined ? undefined : JSON.stringify(body);
  const response = await new Promise<unknown>((resolve, reject) => {
    const req = request(
      {
        hostname: url.hostname,
        servername: url.hostname,
        lookup: (_hostname, options, next) =>
          options.all ? next(null, [{ address: addresses[0], family: 4 }]) : next(null, addresses[0], 4),
        path,
        method: raw === undefined ? 'GET' : 'POST',
        signal: AbortSignal.timeout(40_000),
        headers: {
          Authorization: 'Basic ' + Buffer.from(username + ':' + password).toString('base64'),
          Accept: 'application/json',
          ...(raw !== undefined
            ? { 'Content-Type': 'application/json', 'Content-Length': Buffer.byteLength(raw) }
            : {}),
        },
      },
      (res) => {
        const status = res.statusCode ?? 0;
        if (status < 200 || status >= 300) {
          res.resume();
          reject(
            new WordPressError('wordpress_http_' + status, status === 409 || status === 429 || status >= 500),
          );
          return;
        }
        const chunks: Buffer[] = [];
        let size = 0;
        res.on('data', (chunk: Buffer) => {
          size += chunk.length;
          if (size > (path.endsWith('/backfill') ? 12_000_000 : 128_000))
            req.destroy(new WordPressError('wordpress_response_too_large', false));
          else chunks.push(chunk);
        });
        res.on('error', reject);
        res.on('end', () => {
          try {
            resolve(JSON.parse(Buffer.concat(chunks).toString('utf8')));
          } catch {
            reject(new WordPressError('wordpress_invalid_json'));
          }
        });
      },
    );
    req.on('error', (error) =>
      reject(error instanceof WordPressError ? error : new WordPressError('wordpress_network_error')),
    );
    req.end(raw);
  });
  const result = schema.safeParse(response);
  if (!result.success) throw new WordPressError('wordpress_invalid_response', false);
  return result.data;
}

export async function testWordPress(destination: WordPressDestination) {
  const result = await wordpressRequest(
    destination,
    'identity',
    z.object({
      siteId: z.number(),
      siteName: z.string().max(190),
      origin: z.string(),
      locale: z.string(),
      multisite: z.literal(true),
      canPublish: z.literal(true),
      networkOrigin: z.string(),
    }),
  );
  if (
    result.siteId !== destination.site_id ||
    result.origin !== destination.origin ||
    (process.env.WORDPRESS_NETWORK_ORIGIN && result.networkOrigin !== process.env.WORDPRESS_NETWORK_ORIGIN) ||
    result.locale.replaceAll('_', '-').split('-')[0].toLowerCase() !==
      destination.code.split('-')[0].toLowerCase()
  )
    throw new WordPressError('wordpress_site_identity_mismatch', false);
  return result;
}

export function retentionCutoff(now: Date, timeZone: string, days: number, grace: number) {
  const cutoff = new Date(localDay(now, timeZone) + 'T00:00:00Z');
  cutoff.setUTCDate(cutoff.getUTCDate() - days - grace);
  return cutoff.toISOString().slice(0, 10);
}
