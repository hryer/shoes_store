// Every page answers with the right status and renders cleanly.
import { test, expect } from '@playwright/test';
import { publicPages, customerPages, adminPages, watch, brokenImages, loginCustomer, loginAdmin } from './helpers.mjs';

async function check(page, path, status = 200) {
  const problems = watch(page, { allow404: status === 404 });
  const resp = await page.goto(path, { waitUntil: 'networkidle' });
  expect(resp.status()).toBe(status);
  await expect(page.locator('h1').first()).toBeVisible();
  expect(await brokenImages(page)).toEqual([]);
  expect(problems).toEqual([]);
}

test.describe('public pages', () => {
  for (const [name, path, status] of publicPages) {
    test(name, async ({ page }) => { await check(page, path, status); });
  }
});

test.describe('customer pages', () => {
  for (const [name, path] of customerPages) {
    test(name, async ({ page }) => {
      await loginCustomer(page);
      await page.request.post('serviceforajax/addtocart.php', { form: { shoes_id: '2', qty: '1' } });
      await check(page, path);
    });
  }
});

test.describe('admin pages', () => {
  for (const [name, path] of adminPages) {
    test(name, async ({ page }) => { await loginAdmin(page); await check(page, path); });
  }
});

test('healthz answers without the database', async ({ request }) => {
  const r = await request.get('healthz');
  expect(r.status()).toBe(200);
  expect((await r.text()).trim()).toBe('ok');
});

test('include-only folders and dotfiles are not served', async ({ request }) => {
  for (const p of ['config/config.php', 'classes/database.php', 'layout/home_layout.php', 'admin/modules/brand_layout/brand_content.php', '.htaccess']) {
    expect((await request.get(p)).status(), p).toBe(403);
  }
});
