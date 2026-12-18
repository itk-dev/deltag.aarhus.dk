import { test, expect } from '@playwright/test';
import { sessionFile, users, wholePixelBox } from './users';

// One test per page in users.ts, per user, at each viewport.

for (const { user, password, pages } of users) {
  test.describe(user, () => {
    // Logged-in users reuse the session auth.setup.ts saved.
    if (password) {
      test.use({ storageState: sessionFile(user) });

      // Without a saved orientation, Drupal's toolbar opens its first tray by
      // default, and on narrow screens whether it does depends on timing
      // (core/modules/toolbar/js/toolbar.js). A saved orientation tells it the
      // user has used the toolbar, so the tray stays closed.
      test.beforeEach(async ({ page }) => {
        await page.addInitScript(() => {
          sessionStorage.setItem('Drupal.toolbar.toolbarState', JSON.stringify({ orientation: 'horizontal' }));
        });
      });
    }

    for (const { name, path, selector, mask = [], status, prepare } of pages) {
      test(name, async ({ page }) => {
        // A page that doesn't answer as expected fails the test, so an error
        // page is never taken as the screenshot.
        const response = await page.goto(path);
        if (status) {
          expect(response?.status(), `${path} answered ${response?.status()}`).toBe(status);
        } else {
          expect(response?.ok(), `${path} answered ${response?.status()}`).toBeTruthy();
        }

        // E.g. open a menu before the screenshot.
        await prepare?.(page);

        // [user--]name.png; the config adds --desktop or --mobile.
        const file = user === 'anonymous' ? `${name}.png` : `${user}--${name}.png`;
        const options = { mask: mask.map((s) => page.locator(s)) };

        // toHaveScreenshot waits until two screenshots in a row match, then
        // compares with the one in snapshots/.
        if (selector) {
          await expect(page).toHaveScreenshot(file, { ...options, fullPage: true, clip: await wholePixelBox(page, selector) });
        } else {
          await expect(page).toHaveScreenshot(file, { ...options, fullPage: true });
        }
      });
    }
  });
}

