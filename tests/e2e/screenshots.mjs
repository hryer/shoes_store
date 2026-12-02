// Walks every page of the store (logged out, as the demo customer and as the
// demo admin) and saves full-page JPEG screenshots for desktop and mobile.
//
//   BASE_URL=http://127.0.0.1:8080/ OUT_DIR=/path/to/out node screenshots.mjs
//
// Output: $OUT_DIR/desktop/<page-id>.jpg and $OUT_DIR/mobile/<page-id>.jpg
// State is prepared through the app's own endpoints (login, add to cart) so the
// same script works against any version of the UI. Run it against a throwaway
// container with fresh seed data: it logs in and fills the cart, nothing else.
import { chromium } from '@playwright/test';
import fs from 'node:fs';
import path from 'node:path';

const BASE = (process.env.BASE_URL || 'http://127.0.0.1:8080/').replace(/\/?$/, '/');
const OUT = process.env.OUT_DIR || path.resolve('screenshots');
const ONLY = process.env.ONLY ? process.env.ONLY.split(',') : null;
const SKIP_EXISTING = process.env.SKIP_EXISTING === '1'; // resume an interrupted run

const viewports = {
  desktop: { viewport: { width: 1440, height: 900 }, deviceScaleFactor: 2 },
  mobile: { viewport: { width: 390, height: 844 }, deviceScaleFactor: 3, isMobile: true, hasTouch: true },
};

async function login(page, level) {
  const r = await page.request.post(BASE + 'serviceforajax/ceklogin.php', {
    form: { username: 'demo', password: 'demo1234', level },
  });
  const body = (await r.text()).trim();
  if (body === 'failed' || !body) throw new Error(`login as ${level} failed`);
}
const loginCustomer = (page) => login(page, 'user');
const loginAdmin = (page) => login(page, 'admin');
async function fillCart(page) {
  for (const [id, qty] of [[2, 1], [5, 2], [11, 1]]) {
    await page.request.post(BASE + 'serviceforajax/addtocart.php', { form: { shoes_id: String(id), qty: String(qty) } });
  }
}

// id, path, optional setup(page) before navigation, optional act(page) after
const pages = [
  // public
  { id: 'home', path: '' },
  { id: 'products', path: 'products' },
  { id: 'products-brand', path: 'index.php?products&brand_id=1' },
  { id: 'products-search', path: 'index.php?products&s=adidas' },
  { id: 'products-search-empty', path: 'index.php?products&s=zzzz' },
  { id: 'product-detail', path: 'productsdetail/2' },
  { id: 'product-detail-no-image', path: 'productsdetail/8' },
  { id: 'product-not-found', path: 'productsdetail/9999', status: [200, 404] }, // 404 since the revamp
  { id: 'about', path: 'about' },
  { id: 'faqs', path: 'faqs' },
  { id: 'contact', path: 'contact' },
  { id: 'cart-empty', path: 'index.php?shoppingcart' },
  { id: 'cart-filled', path: 'index.php?shoppingcart', setup: fillCart },
  { id: 'checkout-logged-out', path: 'index.php?checkout' },
  { id: 'product-image-zoom', path: 'productsdetail/2', act: async (page) => {
      // revamped UI: <dialog> lightbox; old UI: lightbox.js on a[rel^=lightbox]
      await page.locator('[data-zoom], a[rel^="lightbox"]').first().click();
      await page.waitForTimeout(1200);
    } },
  { id: 'login-error', path: 'products', act: async (page) => {
      // revamped UI keeps the sign-in form in a header popover
      const toggle = page.locator('#account_toggle');
      if (await toggle.count()) await toggle.click();
      const user = (await page.locator('#login_username').count()) ? '#login_username' : '#username';
      const pass = (await page.locator('#login_password').count()) ? '#login_password' : '#password';
      await page.fill(user, 'demo');
      await page.fill(pass, 'wrong-password');
      await page.click('#login_submit');
      await page.locator('#login_error').waitFor({ state: 'visible' });
    } },
  { id: 'register', path: 'index.php?regis' },
  { id: 'register-error', path: 'index.php?regis_error' },
  { id: 'register-success', path: 'index.php?regis_success' },
  { id: 'not-logged-in', path: 'index.php?nologin' },
  { id: 'order-success', path: 'index.php?ordersuccess' },
  { id: 'not-found', path: 'this-page-does-not-exist', status: 404 },
  // customer
  { id: 'customer-home', path: '', setup: loginCustomer },
  { id: 'customer-account', path: 'index.php?customer_detail', setup: loginCustomer },
  { id: 'customer-account-saved', path: 'index.php?customer_detail&sucessed', setup: loginCustomer },
  { id: 'customer-account-error', path: 'index.php?customer_detail&error', setup: loginCustomer },
  { id: 'customer-checkout-empty', path: 'index.php?checkout', setup: loginCustomer },
  { id: 'customer-checkout', path: 'index.php?checkout', setup: async (p) => { await loginCustomer(p); await fillCart(p); } },
  // admin
  { id: 'admin-login', path: 'admin/' },
  { id: 'admin-login-error', path: 'admin/', act: async (page) => {
      await page.fill('#username', 'demo');
      await page.fill('#password', 'wrong-password');
      await page.click('#login_submit');
      await page.waitForFunction(() => (document.querySelector('#success')?.textContent || '').trim() !== '');
    } },
  { id: 'admin-products', path: 'admin/admin.php?p=product', setup: loginAdmin },
  { id: 'admin-product-add', path: 'admin/admin.php?p=product', setup: loginAdmin, act: async (page) => {
      await page.locator('.add_data').first().click();
      await page.locator('#addshoes').waitFor({ state: 'visible' });
      await page.evaluate(() => window.scrollTo(0, 0));
    } },
  { id: 'admin-product-edit', path: 'admin/admin.php?p=product', setup: loginAdmin, act: async (page) => {
      await page.locator('.linkedit[data-shoes-id="2"], .linkedit[shoes-id="2"]').first().click();
      await page.locator('#editshoes').waitFor({ state: 'visible' });
      await page.waitForFunction(() => document.querySelector('#shoes_name')?.value !== '');
      await page.locator('#currentimage img').waitFor();
      await page.evaluate(() => window.scrollTo(0, 0));
    } },
  { id: 'admin-brands', path: 'admin/admin.php?p=brand', setup: loginAdmin },
  { id: 'admin-brand-edit', path: 'admin/admin.php?p=brand&edit=11', setup: loginAdmin },
  { id: 'admin-brand-saved', path: 'admin/admin.php?p=brand&msg=updated', setup: loginAdmin },
  { id: 'admin-brand-in-use', path: 'admin/admin.php?p=brand&msg=inuse', setup: loginAdmin },
  { id: 'admin-customers', path: 'admin/admin.php?p=customer', setup: loginAdmin },
  { id: 'admin-orders', path: 'admin/admin.php?p=order', setup: loginAdmin },
  { id: 'admin-order-detail', path: 'admin/admin.php?p=order&id=9', setup: loginAdmin },
  { id: 'admin-groups', path: 'admin/admin.php?p=user_group', setup: loginAdmin },
  { id: 'admin-admins', path: 'admin/admin.php?p=user_admin', setup: loginAdmin },
];

const STABLE_CSS = `*,*::before,*::after{animation:none!important;transition:none!important;caret-color:transparent!important;scroll-behavior:auto!important}`;

const browser = await chromium.launch({ headless: true });
const failures = [];
try {
  for (const [vpName, vp] of Object.entries(viewports)) {
    fs.mkdirSync(path.join(OUT, vpName), { recursive: true });
    for (const p of pages) {
      if (ONLY && !ONLY.includes(p.id)) continue;
      if (SKIP_EXISTING && fs.existsSync(path.join(OUT, vpName, `${p.id}.jpg`))) continue;
      const context = await browser.newContext({ ...vp, reducedMotion: 'reduce' });
      const page = await context.newPage();
      try {
        if (p.setup) await p.setup(page);
        const resp = await page.goto(BASE + p.path, { waitUntil: 'networkidle' });
        const want = [].concat(p.status || 200);
        if (resp && !want.includes(resp.status())) throw new Error(`HTTP ${resp.status()} (expected ${want.join('/')})`);
        await page.addStyleTag({ content: STABLE_CSS }).catch(() => {});
        if (p.act) await p.act(page);
        await page.waitForLoadState('networkidle');
        await page.evaluate(async () => {
          await document.fonts.ready;
          await Promise.all([...document.images].filter((i) => !i.complete).map((i) => new Promise((r) => { i.onload = i.onerror = r; })));
        });
        await page.waitForTimeout(300);
        const file = path.join(OUT, vpName, `${p.id}.jpg`);
        await page.screenshot({ path: file, fullPage: true, type: 'jpeg', quality: 90, animations: 'disabled' });
        console.log(`ok   ${vpName}/${p.id}`);
      } catch (err) {
        failures.push(`${vpName}/${p.id}: ${err.message}`);
        console.log(`FAIL ${vpName}/${p.id}: ${err.message}`);
      } finally {
        await context.close();
      }
    }
  }
} finally {
  await browser.close();
}
if (failures.length) {
  console.error(`\n${failures.length} screenshot(s) failed`);
  process.exit(1);
}
