import { z } from 'zod';

const id = z.number().int().min(1).max(4_294_967_295);
export const wordpressMigrationSchema = z
  .object({
    startDate: z.iso.date(),
    endDate: z.iso.date(),
    categories: z.array(z.string().trim().min(1).max(200)).max(100),
    domains: z.array(id).min(1).max(150),
    providerId: id.nullable(),
    batchSize: z.number().int().min(1).max(20),
    concurrency: z.number().int().min(1).max(4),
    publishMode: z.enum(['draft', 'publish']),
  })
  .refine((value) => {
    const start = Date.parse(value.startDate);
    const end = Date.parse(value.endDate);
    const today = Date.parse(new Date().toISOString().slice(0, 10));
    return start <= end && end <= today && start >= today - 29 * 86400000;
  }, 'Choose a range within the last 30 UTC calendar days.');

export type WordPressMigration = z.infer<typeof wordpressMigrationSchema>;
export type MigrationAllocation = Pick<WordPressMigration, 'domains' | 'providerId' | 'publishMode'> & {
  id: number;
};
