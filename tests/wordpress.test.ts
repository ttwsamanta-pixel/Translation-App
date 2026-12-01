import assert from 'node:assert/strict';
import test from 'node:test';
import { decryptProviderCredential } from '../packages/shared/src/provider-credentials';
import { wordpressMigrationSchema } from '../packages/shared/src/wordpress-migration';
import {
  protectWordPressPassword,
  publicIPv4,
  retentionCutoff,
  validateDestination,
} from '../packages/shared/src/wordpress';

test('WordPress destinations require an allowlisted HTTPS hostname and exclude the source', () => {
  const prior = process.env.WORDPRESS_DESTINATION_HOSTS;
  const source = process.env.SOURCE_HOST;
  process.env.WORDPRESS_DESTINATION_HOSTS = 'pilot-fr.example.net, www.travelandtourworld.com';
  process.env.SOURCE_HOST = 'travelandtourworld.com';
  try {
    assert.equal(validateDestination('https://pilot-fr.example.net').hostname, 'pilot-fr.example.net');
    for (const origin of [
      'http://pilot-fr.example.net',
      'https://pilot-fr.example.net/path',
      'https://pilot-fr.example.net:444',
      'https://user@pilot-fr.example.net',
      'https://pilot-fr.example.net.evil.example',
      'https://www.travelandtourworld.com',
      'https://127.0.0.1',
    ])
      assert.throws(() => validateDestination(origin), /wordpress_destination_not_allowed/, origin);
  } finally {
    if (prior === undefined) delete process.env.WORDPRESS_DESTINATION_HOSTS;
    else process.env.WORDPRESS_DESTINATION_HOSTS = prior;
    if (source === undefined) delete process.env.SOURCE_HOST;
    else process.env.SOURCE_HOST = source;
  }
});

test('WordPress HTTPS rejects private, loopback, non-unicast, and reserved DNS answers', () => {
  for (const address of [
    '0.0.0.0',
    '10.1.2.3',
    '127.0.0.1',
    '169.254.0.1',
    '172.31.255.254',
    '192.168.0.1',
    '100.64.0.1',
    '203.0.113.77',
    '224.0.0.1',
    '::ffff:127.0.0.1',
  ])
    assert.equal(publicIPv4(address), false, address);
  assert.equal(publicIPv4('8.8.8.8'), true);
});

test('destination application passwords are encrypted and bound to the domain ID', () => {
  const prior = process.env.WORDPRESS_CREDENTIAL_SECRET;
  const secret = 'b7'.repeat(32);
  process.env.WORDPRESS_CREDENTIAL_SECRET = secret;
  try {
    const ciphertext = protectWordPressPassword('test fixture password', 3);
    assert.ok(!ciphertext.includes('test fixture password'));
    assert.equal(
      decryptProviderCredential(ciphertext, Buffer.from(secret, 'hex'), 3),
      'test fixture password',
    );
    assert.throws(() => decryptProviderCredential(ciphertext, Buffer.from(secret, 'hex'), 4));
  } finally {
    if (prior === undefined) delete process.env.WORDPRESS_CREDENTIAL_SECRET;
    else process.env.WORDPRESS_CREDENTIAL_SECRET = prior;
  }
});

test('retention counts calendar days in the destination timezone plus the grace period', () => {
  const instant = new Date('2026-11-30T23:30:00Z');
  assert.equal(retentionCutoff(instant, 'America/New_York', 180, 0), '2026-06-03');
  assert.equal(retentionCutoff(instant, 'Europe/Paris', 180, 0), '2026-06-04');
  assert.equal(retentionCutoff(instant, 'Europe/Paris', 180, 7), '2026-05-28');
});

test('backfill accepts a bounded 30-day UTC selection and caps batch size and concurrency', () => {
  const today = Date.parse(new Date().toISOString().slice(0, 10));
  const date = (delta: number) => new Date(today + delta * 86400000).toISOString().slice(0, 10);
  const plan = {
    startDate: date(-29),
    endDate: date(0),
    categories: ['Travel'],
    domains: [1, 2, 3],
    providerId: null,
    batchSize: 5,
    concurrency: 1,
    publishMode: 'draft',
  };
  assert.ok(wordpressMigrationSchema.safeParse(plan).success);
  for (const change of [
    { startDate: date(-30) },
    { endDate: date(1) },
    { endDate: date(-30) },
    { domains: [] },
    { batchSize: 21 },
    { concurrency: 5 },
  ])
    assert.equal(wordpressMigrationSchema.safeParse({ ...plan, ...change }).success, false);
});
