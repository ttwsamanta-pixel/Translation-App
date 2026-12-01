import { useEffect, useState, type FormEvent } from 'react';
import { Globe } from 'lucide-react';
import { Panel } from './dashboard';
import type { AdminApi } from './website';

type Destination = {
  id: number;
  hostname: string;
  origin: string;
  code: string;
  site_id?: number;
  site_name?: string;
  locale?: string;
  username?: string;
  enabled?: number;
  publish_mode?: string;
  retention_enabled?: number;
  retention_days?: number;
  grace_days?: number;
  verified_at?: string;
  last_success?: string;
  last_error?: string;
  group_name: string;
  provider: string;
  daily_limit: number;
  priority: number;
};
type Publication = {
  article_id: number;
  domain_id: number;
  hostname: string;
  code: string;
  title: string;
  job_id: number;
  provider: string;
  action: string;
  status: string;
  attempts: number;
  error_code?: string;
  updated_at: string;
  removed_at?: string;
};
type Report = { enabled: boolean; destinations: Destination[]; publications: Publication[] };
type Migration = {
  id: number;
  plan: { startDate: string; endDate: string };
  state: string;
  processed: number;
  error_code?: string;
};
type Provider = { id: number; name: string; enabled: number };

export function WordPressAdmin({ api, token, canEdit }: { api: AdminApi; token?: string; canEdit: boolean }) {
  const [data, setData] = useState<Report>();
  const [migrations, setMigrations] = useState<Migration[]>([]);
  const [providers, setProviders] = useState<Provider[]>([]);
  const [editing, setEditing] = useState<Destination>();
  const [tick, setTick] = useState(0);
  const [busy, setBusy] = useState(false);
  const [message, setMessage] = useState('');
  const [selected, setSelected] = useState<string[]>([]);
  const [customRange, setCustomRange] = useState<{ startDate: string; endDate: string }>();
  const today = new Date().toISOString().slice(0, 10);
  const earliestDate = new Date(Date.parse(today) - 29 * 86_400_000).toISOString().slice(0, 10);
  const sevenDayRange = {
    startDate: new Date(Date.parse(today) - 6 * 86_400_000).toISOString().slice(0, 10),
    endDate: today,
  };
  const range = customRange ?? sevenDayRange;
  useEffect(() => {
    if (!token) return;
    let current = true;
    void Promise.all([
      api<Report>('wordpress/destinations', token),
      api<{ items: Migration[] }>('wordpress/migrations', token),
      canEdit ? api<{ items: Provider[] }>('catalog/providers', token) : Promise.resolve({ items: [] }),
    ])
      .then(([report, runs, available]) => {
        if (current) {
          setData(report);
          setMigrations(runs.items);
          setProviders(available.items.filter((provider) => provider.enabled));
        }
      })
      .catch((error: Error) => {
        if (current) setMessage(error.message);
      });
    return () => {
      current = false;
    };
  }, [api, token, tick, canEdit]);

  async function perform(action: () => Promise<string>) {
    setBusy(true);
    setMessage('');
    try {
      setMessage(await action());
      setTick((value) => value + 1);
    } catch (error) {
      setMessage(error instanceof Error ? error.message : 'The request failed.');
    } finally {
      setBusy(false);
    }
  }
  function remove(path: string, explanation: string) {
    if (!window.confirm(explanation)) return;
    void perform(async () => {
      const result = await api<{ changed: boolean }>(path, token, 'DELETE');
      return result.changed ? 'Deletion requested.' : 'Refresh the status.';
    });
  }
  function save(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    if (!editing) return;
    const form = new FormData(event.currentTarget);
    const password = String(form.get('password') ?? '').trim();
    void perform(async () => {
      await api('wordpress/destinations/' + editing.id, token, 'PUT', {
        siteId: Number(form.get('siteId')),
        username: form.get('username'),
        ...(password && { password }),
        enabled: form.has('enabled'),
        publishMode: form.get('publishMode'),
        retentionEnabled: form.has('retentionEnabled'),
        retentionDays: Number(form.get('retentionDays')),
        graceDays: Number(form.get('graceDays')),
      });
      setEditing(undefined);
      return 'Destination saved. Test the connection after changing its identity or credentials.';
    });
  }
  function startMigration(event: FormEvent<HTMLFormElement>) {
    event.preventDefault();
    const form = new FormData(event.currentTarget);
    void perform(async () => {
      const result = await api<{ id: number }>('wordpress/migrations', token, 'POST', {
        ...range,
        categories: String(form.get('categories') ?? '')
          .split(',')
          .map((name) => name.trim())
          .filter(Boolean),
        domains: form.getAll('domains').map(Number),
        providerId: Number(form.get('providerId')) || null,
        batchSize: Number(form.get('batchSize')),
        concurrency: Number(form.get('concurrency')),
        publishMode: form.get('publishMode'),
      });
      return `Backfill #${result.id} queued for ${range.startDate} to ${range.endDate} (UTC).`;
    });
  }
  if (!token) return <p className="panel empty">Sign in to view WordPress destinations.</p>;
  const verified = data?.destinations.filter((item) => item.enabled && item.verified_at) ?? [];
  const ready = canEdit ? (data?.publications ?? []).filter((item) =>
    item.action === 'draft' && item.status === 'synced' && !item.removed_at) : [];
  const draftKeys = ready.map((item) => item.domain_id + ':' + item.article_id);
  const checked = ready.filter((item) => selected.includes(item.domain_id + ':' + item.article_id));
  function publishSelected() {
    if (!checked.length || !window.confirm(`Publish ${checked.length} selected drafts on their WordPress sites?`)) return;
    void perform(async () => {
      const result = await api<{ published: number; skipped: number }>('wordpress/publications/publish', token, 'POST', {
        items: checked.map((item) => ({ domainId: item.domain_id, articleId: item.article_id })),
      });
      setSelected([]);
      return `Queued ${result.published} drafts for publication. Skipped ${result.skipped}.`;
    });
  }
  return (
    <div className="dashboard">
      {message && (
        <p className="notice" role="status">
          {message}
        </p>
      )}
      <Panel
        title="WordPress Multisite destinations"
        icon={<Globe />}
        action={
          <button className="secondary" onClick={() => setTick((value) => value + 1)}>
            Refresh
          </button>
        }
      >
        <div className="detail-body">
          <p>
            WordPress publishing{' '}
            {data ? (data.enabled ? 'enabled' : 'paused on the server') : 'status loading'}.
          </p>
          <div className="table-scroll">
            <table>
              <thead>
                <tr>
                  {[
                    'Domain',
                    'Locale',
                    'Site ID',
                    'Group',
                    'Provider',
                    'Daily quota',
                    'Priority',
                    'Status',
                    'Last sync',
                    'Actions',
                  ].map((item) => (
                    <th key={item}>{item}</th>
                  ))}
                </tr>
              </thead>
              <tbody>
                {data?.destinations.map((item) => (
                  <tr key={item.id}>
                    <td>
                      {item.site_name && (
                        <strong>
                          {item.site_name}
                          <br />
                        </strong>
                      )}
                      {item.hostname}
                    </td>
                    <td>{item.locale ?? item.code}</td>
                    <td>{item.site_id ?? '—'}</td>
                    <td>{item.group_name}</td>
                    <td>{item.provider}</td>
                    <td>{item.daily_limit}</td>
                    <td>{item.priority}</td>
                    <td>
                      {item.last_error ??
                        (item.verified_at ? (item.enabled ? item.publish_mode : 'Disabled') : 'Unverified')}
                    </td>
                    <td>{item.last_success ? new Date(item.last_success).toLocaleString() : '—'}</td>
                    <td>
                      {canEdit && (
                        <div className="config-section">
                          <button className="secondary" disabled={busy} onClick={() => setEditing(item)}>
                            {item.site_id ? 'Edit' : 'Configure'}
                          </button>
                          {item.site_id && (
                            <button
                              className="secondary"
                              disabled={busy}
                              onClick={() =>
                                void perform(async () => {
                                  const result = await api<{ connected: boolean; code?: string }>(
                                    'wordpress/destinations/' + item.id + '/test',
                                    token,
                                    'POST',
                                  );
                                  return result.connected
                                    ? 'WordPress site, locale, credentials, and publishing permissions verified.'
                                    : (result.code ?? 'Connection failed.');
                                })
                              }
                            >
                              Test connection
                            </button>
                          )}
                          {item.site_id && <button className="text-button" disabled={busy} onClick={() => {
                            setEditing(undefined);
                            remove(`wordpress/destinations/${item.id}`, `Delete the WordPress connection for ${item.hostname}? Existing WordPress posts stay on the site.`);
                          }}>Delete connection</button>}
                        </div>
                      )}
                    </td>
                  </tr>
                ))}
              </tbody>
            </table>
          </div>
          {editing && (
            <form className="config-form" key={editing.id} onSubmit={save}>
              <h3>{editing.hostname}</h3>
              <p>{editing.origin}/wp-json/ttw-destination/v1</p>
              <div className="config-grid">
                <label>
                  Multisite site ID
                  <input type="number" name="siteId" min="1" defaultValue={editing.site_id} required />
                </label>
                <label>
                  Application user
                  <input name="username" defaultValue={editing.username} required />
                </label>
                <label>
                  Application password
                  <input
                    name="password"
                    type="password"
                    autoComplete="new-password"
                    required={!editing.site_id}
                  />
                </label>
                <label>
                  Publish mode
                  <select name="publishMode" defaultValue={editing.publish_mode ?? 'draft'}>
                    <option value="draft">Draft</option>
                    <option value="publish">Publish</option>
                  </select>
                </label>
                <label>
                  Retention days
                  <input
                    name="retentionDays"
                    type="number"
                    min="30"
                    max="1095"
                    defaultValue={editing.retention_days ?? 180}
                    required
                  />
                </label>
                <label>
                  Grace days
                  <input
                    name="graceDays"
                    type="number"
                    min="0"
                    max="90"
                    defaultValue={editing.grace_days ?? 7}
                    required
                  />
                </label>
                <label>
                  <input name="enabled" type="checkbox" defaultChecked={Boolean(editing.enabled)} /> Enable
                  publishing
                </label>
                <label>
                  <input
                    name="retentionEnabled"
                    type="checkbox"
                    defaultChecked={Boolean(editing.retention_enabled)}
                  />{' '}
                  Move expired news posts to the WordPress Trash
                </label>
              </div>
              <div className="config-section">
                <button className="primary" disabled={busy}>
                  Save destination
                </button>
                <button className="secondary" type="button" onClick={() => setEditing(undefined)}>
                  Cancel
                </button>
              </div>
            </form>
          )}
        </div>
      </Panel>
      <Panel title="WordPress backfill" icon={<Globe />}>
        {canEdit && (
          <form className="config-form" onSubmit={startMigration}>
            <div className="config-grid">
              <label>
                Date range
                <select
                  value={customRange ? 'custom' : 'last7'}
                  onChange={(event) => setCustomRange(event.target.value === 'custom' ? range : undefined)}
                >
                  <option value="last7">Last 7 days</option>
                  <option value="custom">Custom date range</option>
                </select>
              </label>
              <label>
                Start date (UTC)
                <input
                  type="date"
                  min={earliestDate}
                  max={range.endDate || today}
                  value={range.startDate}
                  onChange={(event) => setCustomRange({ ...range, startDate: event.target.value })}
                  required
                />
              </label>
              <label>
                End date (UTC)
                <input
                  type="date"
                  min={range.startDate || earliestDate}
                  max={today}
                  value={range.endDate}
                  onChange={(event) => setCustomRange({ ...range, endDate: event.target.value })}
                  required
                />
              </label>
              <label>
                Category names, comma-separated
                <input name="categories" placeholder="All eligible categories" />
              </label>
              <label>
                Provider
                <select name="providerId">
                  <option value="">Use distribution rules</option>
                  {providers.map((provider) => (
                    <option key={provider.id} value={provider.id}>
                      {provider.name}
                    </option>
                  ))}
                </select>
              </label>
              <label>
                Batch size
                <input name="batchSize" type="number" min="1" max="20" defaultValue="5" required />
              </label>
              <label>
                Concurrency
                <input name="concurrency" type="number" min="1" max="4" defaultValue="1" required />
              </label>
              <label>
                Publication mode
                <select name="publishMode">
                  <option value="draft">Draft</option>
                  <option value="publish">Publish</option>
                </select>
              </label>
              <fieldset>
                <legend>Verified destinations</legend>
                {verified.map((item) => (
                  <label key={item.id}>
                    <input name="domains" type="checkbox" value={item.id} /> {item.hostname}
                  </label>
                ))}
              </fieldset>
            </div>
            <p>Choose dates within the last 30 UTC calendar days. Both dates are included.</p>
            <button className="primary" disabled={busy || !data?.enabled || !verified.length}>
              Start backfill
            </button>
          </form>
        )}
        <div className="table-scroll">
          <table>
            <thead>
              <tr>
                <th>Run</th>
                <th>Date range (UTC)</th>
                <th>Articles read</th>
                <th>Status</th>
                <th>Actions</th>
              </tr>
            </thead>
            <tbody>
              {migrations.map((migration) => (
                <tr key={migration.id}>
                  <td>#{migration.id}</td>
                  <td>
                    {migration.plan.startDate} to {migration.plan.endDate}
                  </td>
                  <td>{migration.processed}</td>
                  <td>{migration.error_code ?? migration.state}</td>
                  <td>
                    {canEdit && migration.state === 'failed' && (
                      <button
                        className="secondary"
                        disabled={busy}
                        onClick={() =>
                          void perform(async () => {
                            const result = await api<{ changed: boolean }>(
                              `wordpress/migrations/${migration.id}/retry`,
                              token,
                              'POST',
                            );
                            return result.changed ? 'Backfill queued for retry.' : 'Refresh the run status.';
                          })
                        }
                      >
                        Retry backfill
                      </button>
                    )}
                    {canEdit && migration.state !== 'running' && <button className="text-button" disabled={busy}
                      onClick={() => remove(`wordpress/migrations/${migration.id}`, 'Delete this backfill run? Saved articles and existing translation jobs stay in the app.')}>Delete</button>}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </Panel>
      <Panel title="Publication and cleanup history" icon={<Globe />} action={draftKeys.length > 0 && (
        <button className="primary" disabled={busy || !checked.length} onClick={publishSelected}>
          Publish selected{checked.length ? ` (${checked.length})` : ''}
        </button>
      )}>
        <div className="table-scroll">
          <table>
            <thead>
              <tr>
                {draftKeys.length > 0 && <th><input type="checkbox" aria-label="Select all synced WordPress drafts"
                  checked={checked.length === draftKeys.length} disabled={busy}
                  onChange={(event) => setSelected(event.target.checked ? draftKeys : [])} /></th>}
                {[
                  'Article',
                  'Domain',
                  'Language',
                  'Provider',
                  'Translation job',
                  'Action',
                  'Status',
                  'Attempts',
                  'Updated',
                  'Actions',
                ].map((item) => (
                  <th key={item}>{item}</th>
                ))}
              </tr>
            </thead>
            <tbody>
              {data?.publications.map((item) => (
                <tr key={item.domain_id + ':' + item.article_id}>
                  {draftKeys.length > 0 && <td>{draftKeys.includes(item.domain_id + ':' + item.article_id) && (
                    <input type="checkbox" aria-label={`Select draft ${item.article_id} for ${item.hostname}`} disabled={busy}
                      checked={selected.includes(item.domain_id + ':' + item.article_id)}
                      onChange={(event) => {
                        const key = item.domain_id + ':' + item.article_id;
                        setSelected((ids) => event.target.checked ? [...ids, key] : ids.filter((value) => value !== key));
                      }} />
                  )}</td>}
                  <td>
                    #{item.article_id} {item.title}
                  </td>
                  <td>{item.hostname}</td>
                  <td>{item.code}</td>
                  <td>{item.provider}</td>
                  <td>#{item.job_id}</td>
                  <td>{item.action}</td>
                  <td>{item.error_code ?? item.status}</td>
                  <td>{item.attempts}</td>
                  <td>{new Date(item.updated_at).toLocaleString()}</td>
                  <td>
                    {canEdit && item.status === 'failed' && (
                      <button
                        className="secondary"
                        disabled={busy}
                        onClick={() =>
                          void perform(async () => {
                            await api(
                              `wordpress/publications/${item.domain_id}/${item.article_id}/retry`,
                              token,
                              'POST',
                            );
                            return 'Publication queued for retry.';
                          })
                        }
                      >
                        Retry
                      </button>
                    )}
                    {canEdit && item.status === 'synced' && item.action === 'draft' && (
                      <button
                        className="secondary"
                        disabled={busy}
                        onClick={() =>
                          void perform(async () => {
                            const result = await api<{ changed: boolean }>(
                              `wordpress/publications/${item.domain_id}/${item.article_id}/publish`,
                              token,
                              'POST',
                            );
                            return result.changed
                              ? 'Draft queued for publication.'
                              : 'Refresh the publication status.';
                          })
                        }
                      >
                        Publish draft
                      </button>
                    )}
                    {canEdit && !item.removed_at && <button className="text-button" disabled={busy}
                      onClick={() => remove(`wordpress/publications/${item.domain_id}/${item.article_id}`,
                        `Delete this publication for ${item.hostname}? Its WordPress post will move to the Trash.`)}>Delete</button>}
                  </td>
                </tr>
              ))}
            </tbody>
          </table>
        </div>
      </Panel>
    </div>
  );
}
