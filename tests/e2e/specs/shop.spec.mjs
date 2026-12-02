// Customer journeys: browse, search, cart, register, profile, checkout.
import { test, expect } from '@playwright/test';
import { DEMO, loginAdmin, uid } from './helpers.mjs';

test('browse: home, brand filter and product detail', async ({ page }) => {
  await page.goto('');
  await expect(page.getByRole('heading', { name: 'New arrivals' })).toBeVisible();
  await page.getByRole('link', { name: /^Vans/ }).first().click();
  await expect(page.getByRole('heading', { level: 1 })).toContainText('Vans');
  await expect(page.locator('.product-card')).toHaveCount(1);
  await page.locator('.product-card__title a').first().click();
  await expect(page).toHaveURL(/productsdetail\/5$/);
  await expect(page.getByRole('heading', { level: 1 })).toContainText('Authentic Core Classics');
  // gallery thumbnails swap the main image, zoom opens a dialog
  const thumbs = page.locator('.gallery__thumbs button');
  await thumbs.nth(1).click();
  await expect(thumbs.nth(1)).toHaveAttribute('aria-pressed', 'true');
  await page.locator('[data-zoom]').click();
  await expect(page.locator('#lightbox')).toBeVisible();
  await page.keyboard.press('Escape');
  await expect(page.locator('#lightbox')).toBeHidden();
});

test('search with results and without', async ({ page }) => {
  await page.goto('');
  await page.fill('#s', 'samoa');
  await page.press('#s', 'Enter');
  await expect(page.locator('.result-meta')).toContainText('Search results for');
  await expect(page.locator('.product-card')).toHaveCount(2);
  await page.fill('#s', 'zzzz');
  await page.press('#s', 'Enter');
  await expect(page.getByRole('heading', { name: 'No shoes found' })).toBeVisible();
});

test('cart: add, change quantity, remove, clear', async ({ page }) => {
  page.on('dialog', (d) => d.accept());
  await page.goto('productsdetail/2');
  await page.click('#plus');
  await page.click('#plus');
  await page.click('#minus');
  await expect(page.locator('#qty')).toHaveValue('2');
  await page.locator('.pdp__buy .addtocart').click();
  await expect(page.locator('#totalqty')).toHaveText('2');
  await expect(page.locator('.toast')).toContainText('Added');

  await page.goto('products');
  await page.locator('.addtocart[data-shoes-id="5"]').click();
  await expect(page.locator('#totalqty')).toHaveText('3');
  await page.locator('.addtocart[data-shoes-id="5"]').click();
  await expect(page.locator('#totalqty')).toHaveText('4');

  await page.goto('index.php?shoppingcart');
  await expect(page.locator('.cart-line')).toHaveCount(2);
  await expect(page.locator('#cart_total')).toHaveText('Rp 2.760.000');
  await page.fill('#qty2', '3');
  await page.locator('.editcart[data-shoes-id="2"]').click();
  await expect(page.locator('#cart_total')).toHaveText('Rp 3.490.000');
  await expect(page.locator('#totalqty')).toHaveText('5');

  await page.fill('#qty5', '1');
  await page.fill('#qty2', '1');
  await page.click('#updateallcart');
  await expect(page.locator('#cart_total')).toHaveText('Rp 1.380.000');

  await page.locator('.removecart[data-shoes-id="5"]').click();
  await expect(page.locator('.cart-line')).toHaveCount(1);
  await expect(page.locator('#totalqty')).toHaveText('1');

  await page.click('#clearcart');
  await expect(page.getByRole('heading', { name: 'Your cart is empty' })).toBeVisible();
  await expect(page.locator('#totalqty')).toHaveText('0');
});

test('register, sign in, edit profile, check out, and the admin sees the order', async ({ page, browser }) => {
  const user = `e2e${uid()}`;
  const name = `E2E Shopper ${user}`;

  // registration error page for an invalid submission
  await page.request.post('process/submit_regis.php', { form: { customer_name: 'x' } });
  await page.goto('index.php?regis');
  await page.fill('#customer_name_f', name);
  await page.fill('#customer_email_f', `${user}@example.com`);
  await page.fill('#phone_no_f', '081234567890');
  await page.locator('input[name="gender"][value="Female"]').check();
  await page.fill('#customer_address_f', 'Jl. Sudirman 1');
  await page.fill('#city_f', 'Jakarta');
  await page.fill('#province_f', 'DKI Jakarta');
  await page.fill('#post_code_f', '10220');
  await page.fill('#country_f', 'Indonesia');
  await page.fill('#username_f', user);
  await page.fill('#password_f', 'secret123');
  await page.fill('#cpassword_f', 'secret123');
  await page.locator('input[name="term"]').check();
  await page.click('#submit');
  await expect(page).toHaveURL(/regis_success/);
  await expect(page.getByRole('heading', { name: /welcome aboard/i })).toBeVisible();

  // the same username cannot be registered twice
  const dup = await page.request.post('process/submit_regis.php', { maxRedirects: 0, form: {
    customer_name: name, customer_email: `${user}@example.com`, phone_no: '0812', gender: 'Male', customer_address: 'a',
    post_code: '1', country: 'ID', province: 'p', city: 'c', username: user, password: 'x', cpassword: 'x', term: 'on' } });
  expect(dup.headers().location).toContain('regis_error');

  // sign in with the new account
  await page.goto('index.php?checkout');
  await page.fill('#page_login_username', user);
  await page.fill('#page_login_password', 'secret123');
  await page.click('#page_login_submit');
  await expect(page.getByRole('heading', { name: 'Your cart is empty' })).toBeVisible();

  // profile: validation error, then a good update
  await page.goto('index.php?customer_detail');
  await expect(page.locator('#fullname_f')).toHaveValue(name);
  await expect(page.locator('input[name="sex"][value="Female"]')).toBeChecked();
  await page.locator('#phone_f').evaluate((el) => { el.removeAttribute('pattern'); el.value = 'abc'; });
  await page.click('#submit');
  await expect(page).toHaveURL(/customer_detail&error/);
  await expect(page.locator('.alert--error')).toBeVisible();
  await page.fill('#phone_f', '0899999');
  await page.fill('#city_f', 'Bandung');
  await page.click('#submit');
  await expect(page).toHaveURL(/customer_detail&sucessed/);
  await expect(page.locator('.alert--success')).toBeVisible();
  await expect(page.locator('#city_f')).toHaveValue('Bandung');

  // checkout
  await page.goto('productsdetail/11');
  await page.locator('.pdp__buy .addtocart').click();
  await expect(page.locator('#totalqty')).toHaveText('1');
  await page.goto('index.php?checkout');
  await expect(page.locator('.summary-lines li')).toHaveCount(1);
  await page.fill('#address', 'Jl. Braga 5');
  await page.fill('#city', 'Bandung');
  await page.fill('#country', 'Indonesia');
  await page.fill('#email', `${user}@example.com`);
  await page.fill('#phone', '0899999');
  await page.locator('input[name="commit"]').check();
  await page.getByRole('button', { name: 'Place order' }).click();
  await expect(page).toHaveURL(/ordersuccess/);
  await expect(page.getByRole('heading', { name: /your order is in/i })).toBeVisible();

  // the admin sees it, with its line items
  const admin = await browser.newPage({ baseURL: test.info().project.use.baseURL });
  await loginAdmin(admin);
  await admin.goto('admin/admin.php?p=order');
  const row = admin.locator('#datalisttable tbody tr', { hasText: name });
  await expect(row).toHaveCount(1);
  await expect(row).toContainText('Rp 419.000');
  await row.getByRole('link', { name: /view/i }).click();
  await expect(admin.locator('#orderdetail')).toContainText('Flying Dutch Sneakers');
  await admin.goto('admin/admin.php?p=customer');
  await expect(admin.locator('#datalisttable')).toContainText(user);
  await admin.close();
});

test('the demo customer keeps its username and password', async ({ page }) => {
  await page.request.post('serviceforajax/ceklogin.php', { form: { ...DEMO, level: 'user' } });
  await page.goto('index.php?customer_detail');
  await expect(page.locator('#username_f')).toHaveAttribute('readonly', '');
  await expect(page.locator('#password_f')).toBeDisabled();
});

test('contact form validates and explains that the demo does not send mail', async ({ page }) => {
  await page.goto('contact');
  await page.fill('#author', 'Tester');
  await page.fill('#email', 'tester@example.com');
  await page.fill('#text', 'Do you have size 44?');
  await page.click('#submit');
  await expect(page.locator('#contact_notice')).toBeVisible();
});
