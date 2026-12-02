import { expect } from '@playwright/test';

export const DEMO = { username: 'demo', password: 'demo1234' };

// Every storefront / admin page with the state it needs. `status` defaults to 200.
export const publicPages = [
  ['home', ''],
  ['home-alias', 'home'],
  ['products', 'products'],
  ['products-brand', 'index.php?products&brand_id=1'],
  ['products-search', 'index.php?products&s=adidas'],
  ['products-search-empty', 'index.php?products&s=zzzz'],
  ['product-detail', 'productsdetail/2'],
  ['product-no-image', 'productsdetail/8'],
  ['product-not-found', 'productsdetail/9999', 404],
  ['about', 'about'],
  ['faqs', 'faqs'],
  ['contact', 'contact'],
  ['cart', 'index.php?shoppingcart'],
  ['checkout-logged-out', 'index.php?checkout'],
  ['profile-logged-out', 'index.php?customer_detail'],
  ['register', 'index.php?regis'],
  ['register-error', 'index.php?regis_error'],
  ['register-success', 'index.php?regis_success'],
  ['not-logged-in', 'index.php?nologin'],
  ['order-success', 'index.php?ordersuccess'],
  ['not-found', 'no-such-page', 404],
  ['admin-login', 'admin/'],
];
export const customerPages = [
  ['customer-home', ''],
  ['customer-profile', 'index.php?customer_detail'],
  ['customer-profile-saved', 'index.php?customer_detail&sucessed'],
  ['customer-profile-error', 'index.php?customer_detail&error'],
  ['customer-checkout', 'index.php?checkout'],
];
export const adminPages = [
  ['admin-products', 'admin/admin.php?p=product'],
  ['admin-default', 'admin/admin.php'],
  ['admin-brands', 'admin/admin.php?p=brand'],
  ['admin-brand-edit', 'admin/admin.php?p=brand&edit=11'],
  ['admin-customers', 'admin/admin.php?p=customer'],
  ['admin-orders', 'admin/admin.php?p=order'],
  ['admin-order-detail', 'admin/admin.php?p=order&id=9'],
  ['admin-groups', 'admin/admin.php?p=user_group'],
  ['admin-admins', 'admin/admin.php?p=user_admin'],
];

/** Collect console errors, failed requests and HTTP errors on a page. */
export function watch(page, { allow404 = false } = {}) {
  const problems = [];
  page.on('console', (m) => { if (m.type() === 'error' && !(allow404 && /404/.test(m.text()))) problems.push(`console: ${m.text()}`); });
  page.on('pageerror', (e) => problems.push(`pageerror: ${e.message}`));
  page.on('requestfailed', (r) => problems.push(`failed: ${r.url()} ${r.failure()?.errorText}`));
  page.on('response', (r) => {
    if (r.status() >= 400 && !(allow404 && r.request().resourceType() === 'document')) problems.push(`http ${r.status()}: ${r.url()}`);
  });
  return problems;
}

export async function brokenImages(page) {
  return page.evaluate(async () => {
    const imgs = [...document.images];
    await Promise.all(imgs.filter((i) => !i.complete).map((i) => new Promise((r) => { i.onload = i.onerror = r; })));
    return imgs.filter((i) => i.currentSrc && i.naturalWidth === 0).map((i) => i.currentSrc);
  });
}

export async function loginCustomer(page, user = DEMO) {
  const r = await page.request.post('serviceforajax/ceklogin.php', { form: { ...user, level: 'user' } });
  expect((await r.text()).trim()).not.toBe('failed');
}
export async function loginAdmin(page) {
  const r = await page.request.post('serviceforajax/ceklogin.php', { form: { ...DEMO, level: 'admin' } });
  expect((await r.text()).trim()).toBe('1');
}
export const uid = () => `${Date.now().toString(36)}${Math.floor(Math.random() * 1e4)}`;
