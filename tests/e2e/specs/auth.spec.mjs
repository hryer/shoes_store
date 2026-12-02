// Sign in / out for both roles and protection of member and admin pages.
import { test, expect } from '@playwright/test';
import { DEMO, adminPages } from './helpers.mjs';

test.describe('admin protection when logged out', () => {
  for (const [name, path] of adminPages) {
    test(`${name} redirects to the admin login`, async ({ page }) => {
      await page.goto(path);
      await expect(page).toHaveURL(/admin\/(index\.php)?$/);
      await expect(page.locator('#login_submit')).toBeVisible();
    });
  }
  test('admin endpoints answer 403', async ({ request }) => {
    for (const ep of ['showshoesadmin.php', 'showdatashoesedit.php', 'addshoes.php', 'editshoes.php', 'deleteshoes.php', 'uploadshoesimage.php']) {
      expect((await request.post(`serviceforajax/${ep}`, { form: { shoes_id: '2' } })).status(), ep).toBe(403);
    }
  });
});

test('customer-only pages ask to sign in when logged out', async ({ page }) => {
  for (const path of ['index.php?checkout', 'index.php?customer_detail']) {
    await page.goto(path);
    await expect(page.getByRole('heading', { name: /please sign in first/i })).toBeVisible();
  }
  const r = await page.request.post('process/save_order.php', { form: { address: 'x', city: 'x', country: 'x', email: 'a@b.c', phone: '1' }, maxRedirects: 0 });
  expect(r.status()).toBe(302);
  expect(r.headers().location).toContain('nologin');
});

test('customer sign in from the header: wrong password, then demo login, then log out', async ({ page }) => {
  await page.goto('products');
  await page.click('#account_toggle');
  await page.fill('#login_username', DEMO.username);
  await page.fill('#login_password', 'wrong');
  await page.click('#login_submit');
  await expect(page.locator('#login_error')).toBeVisible();
  await expect(page.locator('#login_error')).toContainText(/wrong username or password/i);

  await page.getByRole('button', { name: 'Fill in demo login' }).first().click();
  await expect(page.locator('#login_password')).toHaveValue(DEMO.password);
  await page.click('#login_submit');
  // The page reloads after a successful sign-in. Wait for the signed-in header before
  // opening the account menu: opening it on the old page loses the menu on reload.
  await expect(page.locator('#customer_name_active')).toHaveText('Demo Customer');
  await page.click('#account_toggle');

  await page.getByRole('link', { name: 'Log out' }).click();
  await page.goto('index.php?customer_detail');
  await expect(page.getByRole('heading', { name: /please sign in first/i })).toBeVisible();
});

test('customer can sign in from the checkout sign-in card', async ({ page }) => {
  await page.goto('index.php?checkout');
  await page.fill('#page_login_username', DEMO.username);
  await page.fill('#page_login_password', DEMO.password);
  await page.click('#page_login_submit');
  await expect(page.getByRole('heading', { name: 'Checkout' })).toBeVisible();
});

test('admin login: validation, wrong password, demo login, logout', async ({ page }) => {
  await page.goto('admin/');
  await page.click('#login_submit');
  await expect(page.locator('#success')).toContainText(/username/i);
  await page.fill('#username', DEMO.username);
  await page.fill('#password', 'nope');
  await page.click('#login_submit');
  await expect(page.locator('#success')).toContainText(/wrong username or password/i);
  await page.click('#demo_fill');
  await page.click('#login_submit');
  await expect(page).toHaveURL(/admin\/admin\.php$/);
  await expect(page.locator('#activeuser')).toHaveText('Demo Admin');
  await page.getByRole('link', { name: 'Log out' }).last().click();
  await expect(page).toHaveURL(/admin\/(index\.php)?$/);
  await page.goto('admin/admin.php?p=order');
  await expect(page).toHaveURL(/admin\/(index\.php)?$/);
});
