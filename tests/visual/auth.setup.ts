import { test as setup, expect } from '@playwright/test';
import { sessionFile, users } from './users';

// Logs in each user with a password once per run and saves the session.
// The form's selectors are Drupal's; change them for other sites, e.g.
// Symfony: '#username', '#password', 'button[type="submit"]'.

const login = {
  path: '/user/login#drupal-login',
  username: '#edit-name',
  password: '#edit-pass',
  submit: '#edit-submit',
  /** Only on the page after a successful login. */
  loggedIn: 'body.user-logged-in',
};

for (const { user, password } of users) {
  if (!password) {
    continue;
  }

  setup(`login ${user}`, async ({ page }) => {
    await page.goto(login.path);
    await page.locator(login.username).fill(user);
    await page.locator(login.password).fill(password);
    await page.locator(login.submit).click();
    // Without this, a failed login would be screenshotted as a visual change.
    await expect(page.locator(login.loggedIn).first(), `login failed for ${user}`).toBeAttached();
    // Drupal's toolbar remembers its open tray in localStorage; don't save it
    // with the session, or the tray covers the mobile screenshots.
    await page.evaluate(() => localStorage.removeItem('Drupal.toolbar.activeTabID'));
    await page.context().storageState({ path: sessionFile(user) });
  });
}
