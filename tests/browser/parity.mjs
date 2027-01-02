// The theme against the demo the owner approved, part by part, on a computer, a tablet and a phone. A difference is a bug
// unless it is in KNOWN with its reason. Something the owner chose also goes in PLAN.md, under Deliberate differences.
import { browser, demo, pages, report, site } from './lib.mjs';

const STORY = '#/story/how-do-submarines-navigate-underwater';
const LIST = '#/story/toyota-limited-edition-cars';
const LETTERS = ['fontFamily', 'fontSize', 'fontWeight', 'fontStretch', 'lineHeight', 'letterSpacing'];
const PADDING = ['paddingTop', 'paddingRight', 'paddingBottom', 'paddingLeft'];
const COLOUR = ['color', 'backgroundColor'];

// A photo's caption wears its story's paint on a phone, so its colours are left out.
// The big number grows with its tile, so its size is left out.
// name, [theme page, selector], [demo page, selector], what is compared. `cut` letters both titles alike first, since each
// is fitted to its own length.
const PARTS = [
    [
        'network line',
        ['article', '.network'],
        [STORY, '#network'],
        [...PADDING, ...COLOUR, 'height', 'fontSize'],
    ],
    ['its words', ['article', '.net-open'], [STORY, '.net-open'], [...LETTERS, 'color', 'height']],
    [
        'its button',
        ['article', '.network [data-teme-scheme=dark]'],
        [STORY, '.net-tool'],
        [...LETTERS, 'color', 'height'],
    ],
    ['bar', ['article', '.bar'], [STORY, '#bar'], [...PADDING, ...COLOUR, 'height']],
    [
        'bar link',
        ['article', '.bar-menu nav > ul > li > a'],
        [STORY, '#sections > ul > li > a'],
        [...LETTERS, 'color'],
    ],
    ['search', ['article', '.find > summary'], [STORY, '#bar [data-find]'], [...LETTERS, 'color']],
    ['article category', ['article', '.crumb a'], [STORY, '.crumb a'], LETTERS],
    ['article title', ['article', '.hood [data-title]'], [STORY, '.hood h1'], LETTERS, 'mid'],
    ['long article title', ['article', '.hood [data-title]'], [STORY, '.hood h1'], LETTERS, 'long'],
    ['title panel', ['article', '.hood .panel'], [STORY, '.hood .panel'], PADDING],
    ['writer', ['article', '.byline p > a'], [STORY, '.byline p a'], LETTERS],
    ['date', ['article', '.byline .sub'], [STORY, '.byline p span'], LETTERS],
    ['comment and share', ['article', '.acts a'], [STORY, '.acts a'], [...LETTERS, ...PADDING, 'height']],
    ['stripe', ['article', '.stripe'], [STORY, '.stripe'], PADDING],
    [
        'stripe link',
        ['article', '.stripe li:not(.here) a'],
        [STORY, '.stripe li:not(.here) a'],
        [...LETTERS, ...PADDING],
    ],
    [
        'stripe, the part being read',
        ['article', '.stripe .here a'],
        [STORY, '.stripe .here a'],
        [...LETTERS, ...PADDING],
    ],
    ['stripe, more in', ['article', '.back'], [STORY, '.back'], LETTERS],
    ['road', ['article', '.road'], [STORY, '.road'], [...PADDING, 'backgroundColor']],
    ['text', ['article', '.text > p'], [STORY, '.text p'], [...LETTERS, 'color', 'maxWidth']],
    ['heading', ['article', '.text > h2'], [STORY, '.text section > h2'], [...LETTERS, 'color'], 'mid'],
    ['long heading', ['article', '.text > h2'], [STORY, '.text section > h2'], [...LETTERS, 'color'], 'long'],
    ['list number', ['list', '.no'], [LIST, '.no'], LETTERS, 'mid'],
    ['at a glance', ['list', '.jump-list p'], [LIST, '.jump-list h2'], LETTERS],
    [
        'at a glance, link',
        ['list', '.jump-list a'],
        [LIST, '.jump-list a'],
        [...LETTERS, ...PADDING, 'color'],
    ],
    ['at a glance, number', ['list', '.jump-list b'], [LIST, '.jump-list b'], LETTERS],
    ['comments heading', ['article', '.comments-title'], [STORY, '.comments > h2'], [...LETTERS, 'color']],
    [
        'form label',
        ['article', '.teme-field label'],
        [STORY, '.comments form > label'],
        [...LETTERS, 'color'],
    ],
    ['form box', ['article', '#c-text'], [STORY, '.comments textarea'], [...LETTERS, ...PADDING, ...COLOUR]],
    [
        'form field',
        ['article', '#c-name'],
        [STORY, '.comments form input'],
        [...LETTERS, ...PADDING, ...COLOUR, 'height'],
    ],
    [
        'form button',
        ['article', '.teme-submit button'],
        [STORY, '.comments form .btn'],
        [...LETTERS, ...PADDING, ...COLOUR, 'height'],
    ],
    ['lead tile title', ['front', '.lead :is(h2, h3)'], ['#/', '.lead h3'], LETTERS, 'mid'],
    ['tile title', ['tag', '.stack :is(h2, h3)'], ['#/section/vehicles', '.stack h3'], LETTERS, 'mid'],
    ['tile title, long', ['tag', '.stack :is(h2, h3)'], ['#/section/vehicles', '.stack h3'], LETTERS, 'long'],
    ['tile category', ['tag', '.stack .sub'], ['#/section/vehicles', '.stack .sub'], LETTERS],
    [
        'listing heading',
        ['tag', '.head h1'],
        ['#/section/vehicles', '.head h1'],
        [...LETTERS, 'color'],
        'brief',
    ],
    ['listing head', ['tag', '.head'], ['#/section/vehicles', '.head'], PADDING],
    [
        'subcategory button',
        ['topics', '.topics a:not([aria-current])'],
        ['#/section/vehicles', '.topics a:not([aria-current])'],
        [...LETTERS, ...PADDING, ...COLOUR, 'height'],
    ],
    [
        'subcategory, All',
        ['topics', '.topics [aria-current]'],
        ['#/section/vehicles', '.topics [aria-current]'],
        COLOUR,
    ],
    ['footer heading', ['article', '.foot .columns h2'], [STORY, 'footer nav h2'], [...LETTERS, 'color']],
    [
        'footer link',
        ['article', '.foot .columns a'],
        [STORY, 'footer nav a'],
        [...LETTERS, 'color', 'height'],
    ],
    [
        'follow heading',
        ['article', '.foot-follow h2'],
        [STORY, '.foot-top section h2'],
        [...LETTERS, 'color'],
    ],
    [
        'follow icon',
        ['article', '.foot .follow-us a'],
        [STORY, 'footer .follow-us a'],
        ['width', 'height', 'color'],
    ],
    [
        'big number',
        ['frontTiles', '.figure b'],
        ['#/', '.figure b'],
        [...LETTERS.filter((k) => !['fontSize', 'lineHeight', 'letterSpacing'].includes(k))],
    ],
    [
        'big number, its words',
        ['frontTiles', '.figure p:not(.big)'],
        ['#/', '.figure p'],
        [...LETTERS, 'maxWidth'],
    ],
    ['big number, title', ['frontTiles', '.figure h2'], ['#/', '.figure h3'], LETTERS, 'brief'],
    ['quick answer', ['frontTiles', '.ask'], ['#/', '.ask'], [...PADDING, ...COLOUR]],
    ['quick answer, its words', ['frontTiles', '.ask p'], ['#/', '.ask p'], LETTERS],
    ['diagram', ['frontTiles', '.moving'], ['#/', '.moving'], PADDING],
    ['diagram, sentence', ['frontTiles', '.diagram > p'], ['#/', '.diagram > p'], LETTERS],
    ['diagram, slider', ['frontTiles', '.diagram label'], ['#/', '.diagram label'], LETTERS],
    ['diagram, story', ['frontTiles', '.go a'], ['#/', '.moving > a'], LETTERS],
    ['top ad', ['articleAds', '.ad-top .ad-space'], [STORY, '.place-A > div'], ['width', 'height']],
    [
        'ad beside the article',
        ['articleAds', '.ad-beside .ad-space'],
        [STORY, '.place-E > div'],
        ['width', 'height'],
    ],
    [
        'ad above the footer',
        ['articleAds', '.ad-bottom .ad-space'],
        [STORY, '.place-G > div'],
        ['width', 'height'],
    ],
    [
        'the word Advertisement',
        ['articleAds', '.ad-top > span'],
        [STORY, '.place-A > span'],
        [...LETTERS, 'color', 'width'],
    ],
    [
        'page number',
        ['front', '.pagination li:not(.end) a'],
        ['#/', '.pagination li:not(.end) a'],
        [...LETTERS, ...PADDING, 'color', 'height'],
    ],
    [
        'page number, this one',
        ['front', '.pagination [aria-current]'],
        ['#/', '.pagination [aria-current]'],
        [...LETTERS, 'color', 'height'],
    ],
    [
        'page numbers, Next',
        ['front', '.pagination [rel=next]'],
        ['#/', '.pagination [rel=next]'],
        [...LETTERS, ...PADDING, 'color', 'height'],
    ],
    [
        'photo credit',
        ['credit', '.photo-credit'],
        [STORY, '.photo-credit'],
        [...LETTERS, ...PADDING, 'color', 'height'],
    ],
    ['photo caption', ['caption', '.photo-words'], [LIST, '.photo-words'], [...LETTERS, ...PADDING]],
    ['author box', ['authors', '.author-box > div'], [STORY, '.author-box > div'], PADDING],
    ['author box, picture', ['authors', '.author-face'], [STORY, '.author-box .author-face'], ['width']],
    ['author box, name', ['authors', '.author-box h2'], [STORY, '.author-box h2'], LETTERS],
    ['author box, role', ['authors', '.author-role'], [STORY, '.author-role'], LETTERS],
    ['author box, bio', ['authors', '.author-bio'], [STORY, '.author-bio'], LETTERS],
    ['author box, covers', ['authors', '.author-covers'], [STORY, '.author-covers'], LETTERS],
    ['author box, link', ['authors', '.author-links a'], [STORY, '.author-links a'], ['width', 'height']],
    [
        'author page, name',
        ['authorPage', '.author-head h1'],
        ['#/author', '.author-head h1'],
        [...LETTERS, 'color'],
    ],
    ['author page, role', ['authorPage', '.author-role'], ['#/author', '.author-role'], LETTERS],
    ['author page, covers', ['authorPage', '.author-covers'], ['#/author', '.author-covers'], LETTERS],
    ['author page, head', ['authorPage', '.author-head'], ['#/author', '.author-head'], PADDING],
    [
        'author page, picture',
        ['authorPage', '.author-head .author-face'],
        ['#/author', '.author-head .author-face'],
        ['width', 'height'],
    ],
];

/** part, property (or *), width (or *), and why it is not a bug. */
const KNOWN = [
    [
        'list number',
        '*',
        1536,
        'the ad beside the demo article narrows its text to the smaller layout; the theme page has none',
    ],
    [
        'stripe',
        'shown',
        390,
        'on a phone the demo keeps the stripe as the line under the bar; the theme has .now for it',
    ],
];

const chrome = await browser();
const { ok, finish } = report();
const read = async (address, asks, width) => {
    const page = await chrome.page({ viewport: { width, height: 800 } });
    await page.goto(address);
    await page.evaluate(() => document.fonts.ready);
    await page.waitForTimeout(200);
    const found = await page.evaluate(
        (all) =>
            all.map(([selector, what, cut]) => {
                const e = [...document.querySelectorAll(selector)].find((x) => x.checkVisibility());
                if (!e) return null;
                const title = e.matches('.no') ? e.parentElement : e;
                const was = [title.className, title.style.cssText];
                // The picture's shape decides how wide the title's panel is.
                document.querySelector('.hood')?.style.setProperty('--ratio', '1.5');
                if (cut) {
                    title.classList.remove('brief', 'mid', 'long');
                    title.classList.add(cut);
                    title.style.setProperty('--wd', '100%');
                }
                const [style, box] = [getComputedStyle(e), e.getBoundingClientRect()];
                const got = Object.fromEntries(
                    what.map((k) => [
                        k,
                        k === 'width' || k === 'height'
                            ? `${Math.round(box[k])}px`
                            : k === 'fontFamily'
                              ? style[k].split(',')[0].replaceAll('"', '')
                              : style[k],
                    ]),
                );
                [title.className, title.style.cssText] = was;
                return got;
            }),
        asks,
    );
    await page.context().close();
    return found;
};
const near = (a, b) => {
    const [x, y] = [parseFloat(a), parseFloat(b)];
    return a === b || (/^-?[\d.]+(px|%)$/.test(a) && /^-?[\d.]+(px|%)$/.test(b) && Math.abs(x - y) <= 0.6);
};
const used = new Set();
for (const width of [1536, 900, 390]) {
    const got = PARTS.map(() => ({}));
    for (const [side, i] of [
        ['theme', 1],
        ['demo', 2],
    ])
        for (const where of new Set(PARTS.map((p) => p[i][0]))) {
            const mine = PARTS.map((p, n) => [p, n]).filter(([p]) => p[i][0] === where);
            const address = side === 'theme' ? site + pages[where] : demo + where;
            const found = await read(
                address,
                mine.map(([p]) => [p[i][1], p[3], p[4]]),
                width,
            );
            mine.forEach(([, n], at) => (got[n][side] = found[at]));
        }
    const differ = PARTS.flatMap(([name, , , what], n) => {
        const { theme, demo: drawn } = got[n];
        if (!theme && !drawn) return [];
        const off = theme && drawn ? what.filter((k) => !near(theme[k], drawn[k])) : ['shown'];
        return off
            .filter((k) => {
                const known = KNOWN.findIndex(
                    ([part, property, at]) =>
                        part === name && ['*', k].includes(property) && ['*', width].includes(at),
                );
                used.add(known);
                return known < 0;
            })
            .map((k) =>
                k === 'shown'
                    ? `${name}: only in the ${theme ? 'theme' : 'demo'}`
                    : `${name}, ${k}: theme ${theme[k]}, demo ${drawn[k]}`,
            );
    });
    differ.forEach((line) => console.log(`     ${width} ${line}`));
    ok(`${PARTS.length} parts at ${width}, as in the demo`, differ.length === 0, differ.length);
}
const stale = KNOWN.filter((_, i) => !used.has(i));
ok('every known difference still differs', stale.length === 0, stale);
await chrome.close();
finish(chrome.errors);
