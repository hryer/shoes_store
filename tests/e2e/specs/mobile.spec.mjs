// Phone-sized viewports: no horizontal overflow on any page, menu works.
import { test, expect } from '@playwright/test';
import { publicPages, customerPages, adminPages, loginCustomer, loginAdmin } from './helpers.mjs';

for (const width of [360, 390]) {
  test.describe(`${width}px wide`, () => {
    test.use({ viewport: { width, height: 800 }, isMobile: true, hasTouch: true });

    const all = [
      ...publicPages.map(([n, p, s]) => [n, p, s, null]),
      ...customerPages.map(([n, p]) => [n, p, 200, loginCustomer]),
      ...adminPages.map(([n, p]) => [n, p, 200, loginAdmin]),
    ];
    for (const [name, path, status, login] of all) {
      test(`${name} fits the screen`, async ({ page }) => {
        if (login) await login(page);
        await page.request.post('serviceforajax/addtocart.php', { form: { shoes_id: '2', qty: '1' } });
        await page.goto(path, { waitUntil: 'networkidle' });
        const overflow = await page.evaluate(() => document.documentElement.scrollWidth - window.innerWidth);
        expect(overflow, `page is ${overflow}px wider than the viewport`).toBeLessThanOrEqual(0);
      });
    }

    test('menu toggle opens the navigation', async ({ page }) => {
      await page.goto('');
      await expect(page.locator('#main_nav')).toBeHidden();
      await page.click('.nav-toggle');
      await expect(page.locator('#main_nav')).toBeVisible();
      await page.locator('#main_nav').getByRole('link', { name: 'FAQs' }).click();
      await expect(page).toHaveURL(/faqs$/);
    });
  });
}
