// Playwright config for the shoes store e2e suite.
// BASE_URL: where the app is served (default http://127.0.0.1:8080/).
// Tests change data (register, orders, products), so run them against a
// throwaway container with fresh seed data, never against the live demo.
import { defineConfig, devices } from '@playwright/test';

export default defineConfig({
  testDir: './specs',
  workers: 1,
  fullyParallel: false,
  retries: 0,
  timeout: 30_000,
  expect: { timeout: 7_000 },
  reporter: [['list'], ['json', { outputFile: 'test-results/results.json' }]],
  use: {
    baseURL: (process.env.BASE_URL || 'http://127.0.0.1:8080/').replace(/\/?$/, '/'),
    headless: true,
    trace: 'retain-on-failure',
    ...devices['Desktop Chrome'],
    viewport: { width: 1280, height: 800 },
  },
});
