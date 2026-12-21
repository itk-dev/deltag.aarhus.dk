import path from 'node:path';
import type { Page } from '@playwright/test';

/** One page to screenshot. */
export type VisualPage = {
  /** Part of the file name: letters, digits, and single dashes. Unique per user. */
  name: string;
  /** URL path, starting with "/". */
  path: string;
  /** Screenshot only this element (the first match); leave out for the whole page. */
  selector?: string;
  /** Selectors to paint over: things that change between runs, like dates. */
  mask?: string[];
  /**
   * Elements whose text changes between runs and whose size matters, e.g.
   * dates in a table column or in text that wraps: selector → text. The
   * elements get the text, so their size and line wrapping don't vary, and
   * are masked. Use a text in the same format and of a typical length.
   */
  fixedText?: Record<string, string>;
  /** The expected HTTP status, for pages that aren't 2xx on purpose (e.g. 404). */
  status?: number;
  /** Runs after the page has loaded, before the screenshot, e.g. to open a menu. */
  prepare?: (page: Page) => Promise<void>;
};

/** A user and the pages screenshotted as that user. */
export type VisualUser = {
  /** Login name, and the prefix of the user's file names. "anonymous" isn't logged in. */
  user: string;
  /** The fixture password; leave out for anonymous. */
  password?: string;
  pages: VisualPage[];
};

/**
 * The pages to screenshot, per user, each at every viewport.
 *
 * @example
 * [
 *   {
 *     user: 'anonymous',
 *     pages: [
 *       { name: 'frontpage', path: '/' },
 *       // Only the main content, so a header change doesn't show on every page.
 *       { name: 'news', path: '/news', selector: 'main' },
 *       { name: 'header', path: '/', selector: 'header' },
 *       { name: 'events', path: '/events', selector: 'main', mask: ['time', '.date'] },
 *       { name: 'not-found', path: '/does-not-exist', status: 404 },
 *       {
 *         name: 'language-menu',
 *         path: '/',
 *         selector: 'header',
 *         prepare: async (page) => {
 *           await page.getByRole('button', { name: 'Sprog' }).click();
 *           await page.getByRole('menu').waitFor();
 *         },
 *       },
 *     ],
 *   },
 *   {
 *     // Logged in; its file names start with "editor--".
 *     user: 'editor',
 *     password: 'editor-fixture-password',
 *     pages: [{ name: 'admin-content', path: '/admin/content', mask: ['.last-saved'] }],
 *   },
 * ]
 */
// Users, passwords and paths come from the fixtures (task fixtures:load). The
// paths are pathauto aliases of the fixture titles, so renaming a fixture
// changes them.
export const users: VisualUser[] = [
  {
    user: 'anonymous',
    pages: [
      { name: 'hearings', path: '/hoeringer' },
      {
        name: 'citizen-proposals',
        path: '/borgerforslag',
        // The end date on the cards, which wraps.
        fixedText: { '.card strong.ms-1': 'Onsdag d. 1. januar 2000' },
      },
      { name: 'projects', path: '/projekter' },
      {
        name: 'events',
        path: '/begivenheder',
        // The day and month on the image, and the date and time lines on the cards.
        mask: [
          '.activity-teaser-image > .position-absolute',
          'div:has(> .fa-calendar-day) > p',
          'div:has(> .fa-clock) > p',
        ],
      },
      { name: 'early-involvement', path: '/tidlig-inddragelse' },

      { name: 'static-page', path: '/statisk-side-223232323' },
      {
        name: 'hearing',
        path: '/hoering/hoering-1',
        // The decision's council meeting date in the banner, whose text wraps
        // on narrow screens.
        fixedText: {
          '.header-notification .container > div':
            'Fra byrådsmødet d. 1. januar 2000 er der en offentliggørelse vedrørende denne høring: afvist Læs hele offentliggørelsen',
        },
        mask: [
          // Startdato and Svarfrist in the sidebar.
          '.group-right time',
          // The hearing id is "H" and the node id, which depends on how much
          // content the database has had (e.g. how often fixtures were loaded).
          '.group-right h4:text-is("Hørings-id") + p',
          // The hearing reply's date.
          '.hearing-ticket .card-footer',
          // "Andre igangværende høringer": the view sorts only by deadline, and
          // the fixture hearings share one, so which hearings show varies.
          '.row:has(> .activity-teaser)',
        ],
        // The varying hearings also vary the list's height (e.g. two-line
        // titles), which a mask can't hide: fix the height first.
        prepare: async (page) => {
          await page.addStyleTag({
            content: '.row:has(> .activity-teaser) { height: 400px; overflow: hidden; }',
          });
        },
      },
      {
        name: 'project-timeline',
        path: '/project/timeline-demo-project',
        // The month on each timeline card.
        mask: ['.project-timeline-card__date-wrapper'],
        // The month and year under the horizontal timeline's dots (not
        // "today"), whose widths place the dots.
        fixedText: {
          '.project-timeline__horizontal-dot:not([data-today-marker]) + .project-timeline__horizontal-label .project-timeline__horizontal-month':
            'Jan',
          '.project-timeline__horizontal-year': '2000',
        },
        // On mobile, timeline.js centers the active dot by the labels' widths:
        // have it measure the fixed texts (it does on resize).
        prepare: async (page) => {
          await page.evaluate(() => window.dispatchEvent(new Event('resize')));
        },
      },
      { name: 'project-all-sections', path: '/project/project-all-content-sections' },
      { name: 'login', path: '/user/login' },
    ],
  },
  {
    // Has "create hearing content" and "access content overview".
    user: 'hearing_editor',
    password: 'hearing_editor-password',
    pages: [
      // The "Opdateret" column.
      { name: 'admin-content', path: '/admin/content', fixedText: { 'td.views-field-changed': '01/01/2000 - 00:00' } },
      {
        name: 'add-hearing',
        path: '/node/add/hearing',
        // The map tiles come from OpenStreetMap and can differ between runs.
        mask: ['.septima-widget'],
        // The map is drawn by JavaScript after the page has loaded.
        prepare: async (page) => {
          await page.waitForFunction(
            () => (document.querySelector('.septima-widget')?.getBoundingClientRect().height ?? 0) > 0,
          );
        },
      },
      { name: 'add-citizen-proposal', path: '/citizen_proposal/add' },
    ],
  },
  {
    // Has "administer dialogue proposals".
    user: 'dialogue_editor',
    password: 'dialogue_editor-password',
    pages: [
      // The "Oprettelsesdato" column.
      {
        name: 'dialogue-proposals',
        path: '/admin/content/dialogue-proposal',
        fixedText: { 'td.views-field-created': '2000-01-01 00:00:00' },
      },
      {
        name: 'dialogue-proposal-replies',
        // The list sorts by "Opdateret", and the fixtures create every reply
        // in the same second, so unfiltered, which replies show, in which
        // order, varies. The "Kommentar" filter narrows it to one reply.
        path: '/admin/content/dialogue-proposal/replies?author_name=Kommentar%208%20til%20forslag%20161',
        // The "Opdateret" column.
        fixedText: { 'td.views-field-changed': '01/01/2000 - 00:00' },
      },
    ],
  },
];

/**
 * Where a user's login session is saved by auth.setup.ts.
 *
 * @param user - the user's name from users
 * @returns the session file's path
 */
export const sessionFile = (user: string): string => path.join(__dirname, '.auth', `${user}.json`);

/**
 * Returns the box of the first element matching the selector, in page
 * coordinates and rounded out to whole pixels to prevent fractional pixels
 * from causing mismatches between runs.
 */
export const wholePixelBox = async (
    page: Page,
    selector: string,
): Promise<{ x: number; y: number; width: number; height: number }> => {
  const locator = page.locator(selector).first();
  await locator.waitFor();
  const box = await locator.boundingBox();
  if (!box) {
    throw new Error(`${selector} isn't visible`);
  }
  // boundingBox() is relative to the viewport; the clip is in page coordinates.
  const scrollY = await page.evaluate(() => window.scrollY);
  const scrollX = await page.evaluate(() => window.scrollX);
  const x = Math.floor(box.x + scrollX);
  const y = Math.floor(box.y + scrollY);
  return {
    x,
    y,
    width: Math.ceil(box.x + scrollX + box.width) - x,
    height: Math.ceil(box.y + scrollY + box.height) - y,
  };
};
