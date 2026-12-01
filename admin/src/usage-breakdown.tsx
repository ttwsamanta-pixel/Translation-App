import { useEffect, useState } from 'react';
import { Activity } from 'lucide-react';
import { money, number } from './data';
import { Panel } from './dashboard';
import type { AdminApi } from './website';

type Cost = { label: string; requests: number; characters: number; estimated_cost: number };

export function UsageBreakdown({ api, token, days }: { api: AdminApi; token?: string; days: number }) {
  const [group, setGroup] = useState('day');
  const [rows, setRows] = useState<Cost[]>([]);
  const [error, setError] = useState('');
  useEffect(() => {
    if (!token) return;
    let current = true;
    void api<{ items: Cost[] }>(`usage/breakdown?group=${group}&days=${days}`, token)
      .then(({ items }) => {
        if (current) {
          setRows(items);
          setError('');
        }
      })
      .catch((failure: Error) => {
        if (current) {
          setRows([]);
          setError(failure.message);
        }
      });
    return () => {
      current = false;
    };
  }, [api, token, days, group]);
  if (!token) return null;
  return (
    <Panel
      title="Estimated cost breakdown"
      icon={<Activity />}
      action={
        <select aria-label="Group costs by" value={group} onChange={(event) => setGroup(event.target.value)}>
          {['day', 'month', 'language', 'domain', 'article', 'category'].map((item) => (
            <option key={item}>{item}</option>
          ))}
        </select>
      }
    >
      {error && (
        <p className="notice" role="status">
          {error}
        </p>
      )}
      <div className="table-scroll">
        <table>
          <thead>
            <tr>
              <th>{group}</th>
              <th>Requests</th>
              <th>Characters</th>
              <th>Estimated cost</th>
            </tr>
          </thead>
          <tbody>
            {rows.map((row) => (
              <tr key={row.label}>
                <td>{row.label}</td>
                <td>{number(row.requests)}</td>
                <td>{number(row.characters)}</td>
                <td>{money(row.estimated_cost)}</td>
              </tr>
            ))}
          </tbody>
        </table>
      </div>
    </Panel>
  );
}
