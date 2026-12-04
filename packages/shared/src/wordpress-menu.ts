import { z } from 'zod';

export const menuLocations = ['primary', 'footer', 'continents_news', 'category_menu', 'category_hub_menu'] as const;
const item = z.object({
  id: z.number().int().positive(),
  parent: z.number().int().nonnegative(),
  type: z.enum(['category', 'page', 'home', 'news', 'heading']),
  target: z.number().int().nonnegative(),
  label: z.string().trim().max(200),
});

export const wordpressMenus = z.partialRecord(z.enum(menuLocations), z.array(item).max(200))
  .refine((menus) => Object.values(menus).every((items) => {
    const seen = new Set<number>();
    for (const entry of items) {
      if (seen.has(entry.id) || (entry.parent && !seen.has(entry.parent))) return false;
      seen.add(entry.id);
      if (['category', 'page'].includes(entry.type) && !entry.target) return false;
    }
    return true;
  }), 'Expected unique menu items in parent-first order');

export type WordPressMenus = z.infer<typeof wordpressMenus>;
