import { defineConfig } from '@playwright/test';

// Changing anything here that affects rendering (viewports, locale, the
// threshold) changes most screenshots: run `task visual:update` afterwards.

export default defineConfig({
  testDir: '.',
  // One flat folder: [user--]name--desktop.png. The overview relies on it.
  snapshotPathTemplate: '{testDir}/snapshots/{arg}--{projectName}{ext}',
  fullyParallel: true,
  forbidOnly: true,
  retries: 0,
  // Never serve the report: it would keep the container running.
  reporter: [['list'], ['html', { open: 'never', outputFolder: 'playwright-report' }]],
  expect: {
    toHaveScreenshot: {
      // Per-pixel colour difference that still counts as the same. Playwright's
      // default, 0.2, lets e.g. a dark blue to dark green change pass.
      threshold: 0.1,
      animations: 'disabled',
      caret: 'hide',
      scale: 'css',
    },
  },
  use: {
    baseURL: process.env.BASE_URL ?? 'http://nginx:8080',
    browserName: 'chromium',
    locale: 'da-DK',
    timezoneId: 'Europe/Copenhagen',
  },
  projects: [
    // Logs in the users from users.ts once; the viewports reuse the sessions.
    { name: 'setup', testMatch: /auth\.setup\.ts/ },
    {
      name: 'desktop',
      testMatch: /\.spec\.ts$/,
      dependencies: ['setup'],
      use: { viewport: { width: 1280, height: 800 }, deviceScaleFactor: 1 },
    },
    {
      name: 'mobile',
      testMatch: /\.spec\.ts$/,
      dependencies: ['setup'],
      use: { viewport: { width: 375, height: 667 }, deviceScaleFactor: 1, isMobile: true, hasTouch: true },
    },
  ],
});
