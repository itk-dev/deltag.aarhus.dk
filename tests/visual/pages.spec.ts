import { test, expect } from '@playwright/test';
import { sessionFile, users, wholePixelBox } from './users';

// One test per page in users.ts, per user, at each viewport.

for (const { user, password, pages } of users) {
  test.describe(user, () => {
    // Logged-in users reuse the session auth.setup.ts saved.
    if (password) {
      test.use({ storageState: sessionFile(user) });

      // Keep Drupal's toolbar tray closed on every page
      // (core/modules/toolbar/js/toolbar.js), before the page's scripts run:
      // - Forget the open tab the saved session may hold: the toolbar can
      //   write it while auth.setup.ts saves the session.
      // - Without a saved orientation, the toolbar opens its first tray by
      //   default, and on narrow screens whether it does depends on timing.
      //   A saved orientation tells it the user has used the toolbar.
      test.beforeEach(async ({ page }) => {
        await page.addInitScript(() => {
          localStorage.removeItem('Drupal.toolbar.activeTabID');
          sessionStorage.setItem('Drupal.toolbar.toolbarState', JSON.stringify({ orientation: 'horizontal' }));
        });
      });
    }

    for (const { name, path, selector, mask = [], fixedText = {}, status, prepare } of pages) {
      test(name, async ({ page }) => {
        // A page that doesn't answer as expected fails the test, so an error
        // page is never taken as the screenshot.
        const response = await page.goto(path);
        if (status) {
          expect(response?.status(), `${path} answered ${response?.status()}`).toBe(status);
        } else {
          expect(response?.ok(), `${path} answered ${response?.status()}`).toBeTruthy();
        }

        // Drupal makes image style derivatives on their first request, and
        // parallel requests for one can get an error, which shows as a broken
        // image. Reload until every image has loaded (the derivative exists
        // by then), or give up after a few tries.
        for (let attempt = 1; ; attempt++) {
          await page.waitForFunction(() =>
            Array.from(document.images).every((image) => image.complete || image.loading === 'lazy'),
          );
          const broken = await page.evaluate(
            () => Array.from(document.images).filter((image) => image.currentSrc && image.complete && image.naturalWidth === 0).length,
          );
          if (broken === 0 || attempt === 3) {
            break;
          }
          await page.reload();
        }

        // Fixed texts, so e.g. dates don't change sizes between runs.
        for (const [fixedSelector, text] of Object.entries(fixedText)) {
          await page.locator(fixedSelector).evaluateAll((elements, text) => {
            for (const element of elements) {
              element.textContent = text;
            }
          }, text);
        }

        // E.g. open a menu before the screenshot.
        await prepare?.(page);

        // Move the mouse outside the page, so nothing is hovered.
        await page.mouse.move(-1, -1);

        // [user--]name.png; the config adds --desktop or --mobile.
        const file = user === 'anonymous' ? `${name}.png` : `${user}--${name}.png`;
        const options = { mask: [...mask, ...Object.keys(fixedText)].map((s) => page.locator(s)) };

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

