// What the browser checks share: where things are, the pages they look at, and a browser that reads saved copies of them.
import { existsSync, readFileSync, statSync } from 'node:fs';
import { createRequire } from 'node:module';
import { homedir } from 'node:os';
import { join, resolve } from 'node:path';
import { fileURLToPath, pathToFileURL } from 'node:url';

export const theme = fileURLToPath(new URL('../../', import.meta.url));
export const root = resolve(process.env.TEME_ROOT ?? join(theme, '../../..'));
export const saved = join(theme, 'tests/browser/.saved');
export const port = Number(process.env.LIVERY_PORT ?? 18230);
export const site = `http://127.0.0.1:${port}`;
export const demo = pathToFileURL(
    resolve(process.env.LIVERY_DEMO ?? join(theme, '../../Demo/ingeuary/ingenuary-livery.html')),
).href;
const herd = join(homedir(), '.config/herd/bin/php84/php.exe');
export const php = process.env.PHP_BIN ?? (existsSync(herd) ? herd : 'php');

// Real pages of balafama, and some with made-up ads, tiles or subcategories that preview.php adds.
export const pages = {
    front: '/',
    frontMiddle: '/page/50/',
    tag: '/tag/stroke/',
    category: '/category/news/',
    article: '/prostatitis/',
    list: '/the-15-most-popular-vegan-protein-sources/',
    longTitle:
        '/register-to-attend-famsagas-week-long-health-conference-towards-sustainable-development-18th-24th-november/',
    noPicture: '/how-to-waterproof-hiking-boots-leather-gore-tex-and-synthetic-methods-that-work/',
    page: '/about/',
    // The first story on the tag page, which a check opens.
    fromTile: '/hemiplegia/',
    search: '/?s=fear',
    nothingFound: '/?s=zzqqx',
    missing: '/no-such-page/',
    frontAds: '/?ads=1',
    frontTiles: '/?tiles=1',
    articleAds: '/prostatitis/?ads=1',
    credit: '/prostatitis/?photo=credit',
    caption: '/prostatitis/?photo=caption',
    missingAds: '/no-such-page/?ads=1',
    authors: '/prostatitis/?author=full',
    authorPage: '/author/deborah/?author=full',
    authorPageBio: '/author/deborah/?author=bio',
    authorDe: '/prostatitis/?author=full&words=de',
    // The follow icons from Settings › General, with no menu chosen for them.
    followSettings: '/about/?follow=settings',
    topics: '/tag/stroke/?topics=1',
    articleDe: '/prostatitis/?words=de',
    articleFr: '/prostatitis/?words=fr',
    listDe: '/the-15-most-popular-vegan-protein-sources/?words=de',
    frontDe: '/?tiles=1&words=de',
    topicsFr: '/tag/stroke/?topics=up&words=fr',
    missingDe: '/no-such-page/?words=de',
};
const byAddress = Object.fromEntries(Object.entries(pages).map(([name, path]) => [path, name]));

/** The file behind an address, so a picture or a stylesheet doesn't cost a whole request to Teme, or null. */
function onDisk(path) {
    if (path.includes('..') || path.endsWith('/')) return null;
    const places = [
        ['/themes/livery/', join(theme, 'public')],
        ['/storage/', join(root, 'storage/app/public')],
        ['/', join(root, 'public')],
    ];
    const [prefix, folder] = places.find(([start]) => path.startsWith(start));
    const file = join(folder, path.slice(prefix.length));
    return !file.endsWith('.php') && existsSync(file) && statSync(file).isFile() ? file : null;
}

/** Starts Chrome. Playwright comes from Teme's own node_modules, so Livery needs no packages. */
export async function browser() {
    const { chromium } = createRequire(join(root, 'package.json'))('playwright');
    const chrome = await chromium.launch({ channel: 'chrome' });
    const errors = [];
    return {
        errors,
        close: () => chrome.close(),
        /** A page that gets what is in `pages` as its saved copy, and files from the disk. The rest is asked of the preview. */
        async page(options = {}) {
            const context = await chrome.newContext({
                viewport: { width: 1536, height: 742 },
                reducedMotion: 'reduce',
                ...options,
            });
            context.setDefaultNavigationTimeout(90_000);
            await context.route(
                (url) => url.origin === site,
                (route) => {
                    const url = new URL(route.request().url());
                    const name = byAddress[url.pathname + url.search];
                    if (name !== undefined)
                        return route.fulfill({
                            contentType: 'text/html; charset=utf-8',
                            body: readFileSync(join(saved, `${name}.html`)),
                        });
                    const file = onDisk(decodeURIComponent(url.pathname));
                    return file ? route.fulfill({ path: file }) : route.continue();
                },
            );
            const page = await context.newPage();
            page.on('pageerror', (error) => errors.push(error.message));
            return page;
        },
    };
}

/** Counts passes and failures; finish() ends the process with the answer. */
export function report() {
    let failed = 0;
    return {
        ok(what, passed, got) {
            if (!passed) failed++;
            console.log(
                passed ? 'pass' : 'FAIL',
                what,
                passed || got === undefined ? '' : JSON.stringify(got).slice(0, 500),
            );
        },
        finish(errors = []) {
            errors.slice(0, 5).forEach((message) => console.log('FAIL script error:', message));
            process.exitCode = failed + errors.length > 0 ? 1 : 0;
        },
    };
}

export const noSideScroll = (page) => page.evaluate(() => document.documentElement.scrollWidth <= innerWidth);
/** The first one on show, or null. */
export const box = (page, selector) =>
    page.evaluate((q) => {
        const e = [...document.querySelectorAll(q)].find((x) => x.checkVisibility());
        return e ? e.getBoundingClientRect().toJSON() : null;
    }, selector);
