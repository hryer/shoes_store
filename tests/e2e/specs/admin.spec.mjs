// Admin CRUD: products (with photo upload) and brands.
import { test, expect } from '@playwright/test';
import { loginAdmin, uid } from './helpers.mjs';

// smallest valid PNG (1x1)
const PNG = Buffer.from('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mP8z8BQDwAEhQGAhKmMIQAAAABJRU5ErkJggg==', 'base64');

test.beforeEach(async ({ page }) => {
  page.on('dialog', (d) => d.accept());
  await loginAdmin(page);
});

test('product: add, validate, edit, upload a photo, delete', async ({ page }) => {
  const name = `E2E Runner ${uid()}`;
  await page.goto('admin/admin.php?p=product');
  await expect(page.locator('#datalisttable tbody tr[data-id]')).toHaveCount(11);

  // add with a missing field shows an inline error
  await page.locator('.add_data').click();
  await expect(page.locator('#dataformplaceholder')).toBeVisible();
  await expect(page.locator('#editshoes')).toBeHidden();
  await page.fill('#shoes_name', name);
  await page.click('#addshoes');
  await expect(page.locator('#updatestatus')).toContainText('brand');

  await page.selectOption('#brand_id', { label: 'Nike' });
  await page.fill('#price', '550000');
  await page.fill('#stock', '7');
  await page.fill('#desc', 'Lightweight e2e trainer.');
  await page.click('#addshoes');
  await expect(page.locator('.toast')).toContainText('Product added');
  await expect(page.locator('#dataformplaceholder')).toBeHidden();
  const row = page.locator('#datalisttable tbody tr', { hasText: name });
  await expect(row).toHaveCount(1);
  await expect(row).toContainText('Rp 550.000');
  await expect(page.locator('#product_count')).toHaveText('12 total');

  // edit
  await row.locator('.linkedit').click();
  await expect(page.locator('#editshoes')).toBeVisible();
  await expect(page.locator('#shoes_name')).toHaveValue(name);
  await expect(page.locator('#brand_id option:checked')).toHaveText('Nike');
  await page.fill('#stock', '3');
  await page.fill('#price', '600000');
  await page.click('#editshoes');
  await expect(page.locator('.toast').last()).toContainText('Changes saved');
  await expect(row).toContainText('Rp 600.000');
  await expect(row.locator('.badge')).toHaveText('3');

  // upload: wrong type is refused, a real image becomes the main photo
  await row.locator('.linkedit').click();
  await page.setInputFiles('#shoes_image', { name: 'notes.txt', mimeType: 'text/plain', buffer: Buffer.from('not an image') });
  await page.click('#uploadimage');
  await expect(page.locator('#updatestatus')).toContainText('Only JPG, PNG');
  await page.setInputFiles('#shoes_image', { name: 'shoe.png', mimeType: 'image/png', buffer: PNG });
  await page.click('#uploadimage');
  await expect(page.locator('#currentimage img')).toBeVisible();
  const src = await page.locator('#currentimage img').getAttribute('src');
  expect(src).toMatch(/asset\/product_display\/upload-\d+-.*\.png$/);
  expect((await page.request.get(src)).status()).toBe(200);
  const id = await row.getAttribute('data-id');
  await page.goto(`productsdetail/${id}`);
  await expect(page.locator('#gallery_main')).toHaveAttribute('src', src);

  // delete
  await page.goto('admin/admin.php?p=product');
  await page.locator('#datalisttable tbody tr', { hasText: name }).locator('.linkdelete').click();
  await expect(page.locator('#datalisttable tbody tr', { hasText: name })).toHaveCount(0);
  await expect(page.locator('#product_count')).toHaveText('11 total');
  expect((await page.goto(`productsdetail/${id}`)).status()).toBe(404);
});

test('brand: add, edit, refuse deleting a brand in use, delete', async ({ page }) => {
  const name = `E2E Brand ${uid()}`;
  await page.goto('admin/admin.php?p=brand');
  await page.fill('#brand_name', name);
  await page.fill('#brand_desc', 'Made by the test suite');
  await page.click('#addbrand');
  await expect(page.locator('#updatestatus')).toHaveText('Brand added.');
  const row = page.locator('#datalisttable tbody tr', { hasText: name });
  await expect(row).toContainText('Made by the test suite');

  // the new brand shows up as a store filter
  await page.goto('products');
  await expect(page.getByRole('link', { name: new RegExp(name) })).toBeVisible();

  await page.goto('admin/admin.php?p=brand');
  await row.getByRole('link', { name: /edit/i }).click();
  await expect(page.locator('#brand_name')).toHaveValue(name);
  await page.fill('#brand_desc', 'Edited');
  await page.click('#editbrand');
  await expect(page.locator('#updatestatus')).toHaveText('Brand updated.');
  await expect(row).toContainText('Edited');

  // empty name is rejected
  await page.locator('#brand_name').evaluate((el) => el.removeAttribute('required'));
  await page.click('#addbrand');
  await expect(page.locator('#updatestatus')).toContainText('fill in the brand name');

  // a brand with products cannot be deleted
  await page.locator('#datalisttable tbody tr', { hasText: 'Vans' }).getByRole('button', { name: /delete/i }).click();
  await expect(page.locator('#updatestatus')).toContainText('cannot be deleted');

  await page.locator('#datalisttable tbody tr', { hasText: name }).getByRole('button', { name: /delete/i }).click();
  await expect(page.locator('#updatestatus')).toHaveText('Brand deleted.');
  await expect(page.locator('#datalisttable tbody tr', { hasText: name })).toHaveCount(0);
});

test('read-only lists: orders with detail, customers, admins, groups', async ({ page }) => {
  await page.goto('admin/admin.php?p=order');
  await page.locator('#datalisttable tbody tr', { hasText: '#9' }).getByRole('link', { name: /view/i }).click();
  await expect(page.locator('#orderdetail')).toContainText('Order #9');
  await expect(page.locator('#orderdetail tbody tr').first()).toBeVisible();
  await page.goto('admin/admin.php?p=customer');
  await expect(page.locator('#datalisttable')).toContainText('Demo Customer');
  await page.goto('admin/admin.php?p=user_admin');
  await expect(page.locator('#datalisttable')).toContainText('Demo Admin');
  await page.goto('admin/admin.php?p=user_group');
  await expect(page.locator('#datalisttable tbody tr').first()).toBeVisible();
  // unknown module falls back to products
  await page.goto('admin/admin.php?p=../../config/config');
  await expect(page.getByRole('heading', { level: 1 })).toContainText('Products');
});
