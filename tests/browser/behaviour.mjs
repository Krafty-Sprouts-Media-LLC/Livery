// What a reader does: menus, the light and dark button, the contents list, search, the comment form, phones, and a browser
// with no script.
import { box, browser, noSideScroll, pages, report, site } from './lib.mjs';

const chrome = await browser();
const { ok, finish } = report();
const page = await chrome.page();
const has = (selector) => page.locator(selector).count();
const shown = (selector) => page.locator(selector).first().isVisible();
const at = (width, height = 844) => page.setViewportSize({ width, height });

// ---- the line above the bar
await page.goto(site + pages.article);
const [line, bar] = [await box(page, '.network'), await box(page, '.bar')];
ok('the network line is above the bar', line.bottom <= bar.top + 1, { line, bar });
await page.click('.net-open');
ok('it opens the sister sites', (await has('.net-list a')) === 6 && (await shown('.net-list a')));
ok('with a few words on those that have them', (await has('.net-list span')) === 3);
await page.keyboard.press('Escape');
ok('Escape folds them', !(await shown('.net-list')));
const button = () =>
    page.evaluate(() =>
        [...document.querySelectorAll('.network [data-teme-scheme]')]
            .filter((b) => b.checkVisibility())
            .map((b) => b.dataset.temeScheme)
            .join(),
    );
ok('one button, Dark on a light page', (await button()) === 'dark', await button());
await page.click('.network [data-teme-scheme=dark]');
ok(
    'it becomes Light and keeps the focus',
    (await button()) === 'light' &&
        (await page.evaluate(() => document.activeElement.dataset.temeScheme)) === 'light',
);
await page.reload();
ok('the choice is remembered', (await button()) === 'light');
await page.click('.network [data-teme-scheme=light]');

// ---- the bar's menu
await page.goto(site + pages.tag);
await page.waitForTimeout(300);
ok('the current section is marked', (await has('.bar-menu [aria-current=page]')) === 1);
await page.hover('.bar-menu a[href="/a/"]');
ok('a section opens its links on hover', await shown('.bar-menu a[href="/a/g/"]'));
await page.mouse.move(700, 600);
await page.click('.bar-menu [data-teme-heading]');
await page.mouse.move(700, 600);
ok('a heading opens on click and stays', await shown('.bar-menu a[href="/d/"]'));
await page.keyboard.press('Escape');
ok('Escape folds it', !(await shown('.bar-menu a[href="/d/"]')));

// ---- the footer
const columns = await page.evaluate(() =>
    [...document.querySelectorAll('.foot .columns section')].map((s) => ({
        heading: s.querySelector('h2')?.textContent,
        links: s.querySelectorAll('a').length,
        split: s.querySelector('ul').className === 'split',
        bars: s.textContent.includes('|'),
        open: [...s.querySelectorAll('a')].every((a) => a.checkVisibility()),
    })),
);
ok(
    'three footer columns, each open and under its heading',
    columns.length === 3 && columns.every((c) => c.heading && c.open && !c.bars),
    columns,
);
ok(
    'only a long column runs in two',
    columns.every((c) => c.split === c.links > 5),
    columns,
);
ok('the follow icons, from their menu', (await has('.foot .follow-us svg')) === 6);
await page.goto(site + pages.followSettings);
const follows = await page.evaluate(() =>
    [...document.querySelectorAll('.foot-follow .follow-us a')].map((a) => [
        a.textContent.trim(),
        a.getAttribute('href'),
        Math.round(a.querySelector('svg').getBoundingClientRect().width),
    ]),
);
ok(
    'the follow icons, from Settings when they have no menu',
    JSON.stringify(follows) ===
        JSON.stringify([
            ['Facebook', 'https://www.facebook.com/example', 21],
            ['Pinterest', 'https://www.pinterest.com/example', 21],
            ['Our forum', 'https://forum.example.com/', 21],
        ]),
    follows,
);
ok('and in the phone’s menu too', (await has('.all .follow-us a')) === 3);

// ---- authors
const said = (selector) =>
    page.evaluate(
        (q) =>
            [...document.querySelectorAll(q)].map((e) => ({
                picture: e.querySelector('.author-face img') !== null,
                letters: e.querySelector('.letters')?.textContent ?? '',
                role: e.querySelector('.author-role')?.textContent ?? '',
                covers: e.querySelector('.author-covers')?.textContent ?? '',
                links: [...e.querySelectorAll('.author-links a')].map((a) => a.textContent.trim()).join(', '),
                bio: e.querySelector('.author-bio') !== null,
            })),
        selector,
    );
const everything = {
    picture: true,
    letters: '',
    role: 'Senior writer',
    covers: 'Covers: Cars, ships and how machines work',
    links: 'X, LinkedIn, My own site',
    bio: true,
};
const onlyBio = { picture: false, letters: 'SA', role: '', covers: '', links: '', bio: true };
for (const [name, selector, due] of [
    ['authors', '.author-box', [everything, onlyBio]],
    ['authorPage', '.author-head', [everything]],
    ['authorPageBio', '.author-head', [onlyBio]],
]) {
    await page.goto(site + pages[name]);
    const got = await said(selector);
    ok(
        `${name}: what each author filled in, and nothing else`,
        JSON.stringify(got) === JSON.stringify(due),
        got,
    );
    const bad = [];
    for (const width of [1920, 1536, 1081, 821, 600, 390, 320]) {
        await page.setViewportSize({ width, height: 800 });
        const spills = await page.evaluate(
            (q) =>
                [...document.querySelectorAll(`${q} :is(h1, h2, p, a)`)].filter((e) => {
                    const [a, b] = [e.getBoundingClientRect(), e.closest(q).getBoundingClientRect()];
                    return a.right > b.right + 1 || a.left < b.left - 1 || a.bottom > b.bottom + 1;
                }).length,
            selector,
        );
        if (spills || !(await noSideScroll(page))) bad.push([width, spills]);
    }
    ok(`${name}: the words keep inside at seven widths`, bad.length === 0, bad);
}

// ---- subcategories
await at(1536, 800);
await page.goto(site + pages.topics);
ok(
    'subcategories as buttons, All marked',
    (await has('.topics a')) === 7 && (await has('.topics [aria-current=page]')) === 1,
);

// ---- a list article
await at(1536, 800);
await page.goto(site + pages.list);
ok('15 items, 15 at a glance', (await has('.text [data-no]')) === 15 && (await has('.jump-list li')) === 15);
ok(
    'every contents link has its heading',
    await page.evaluate(() =>
        [...document.querySelectorAll('.stripe ol a, .jump-list a')].every((a) =>
            document.getElementById(decodeURIComponent(a.hash.slice(1))),
        ),
    ),
);
await page.evaluate(() => document.querySelectorAll('[data-no]')[13].scrollIntoView());
await page.waitForTimeout(300);
ok(
    'the contents list follows, and keeps its place in view',
    await page.evaluate(() => {
        const here = document.querySelector('.stripe .here');
        const [list, item] = [here.parentElement.getBoundingClientRect(), here.getBoundingClientRect()];
        return (
            here.textContent.trim().startsWith('14.') &&
            item.top >= list.top - 1 &&
            item.bottom <= list.bottom + 1
        );
    }),
);

// ---- the comment form
await page.goto(site + pages.article);
const row = await page.evaluate(() =>
    ['c-name', 'c-email', 'c-url'].map((id) => document.getElementById(id)?.getBoundingClientRect().top),
);
ok(
    'name, email and website on one line',
    row.every((top) => Math.abs(top - row[0]) < 2),
    row,
);
const lost = await page.evaluate(() =>
    [
        '[name=path]',
        '[name=parent]',
        '[name=token]',
        '[name=_token]',
        '[name=subject]',
        '[name=remember]',
        '[data-teme-status]',
        '[data-teme-cancel]',
        '[data-teme-guest]',
    ].filter((q) => !document.querySelector(`[data-teme-form] ${q}`)),
);
ok("the form keeps what Teme's script needs", lost.length === 0, lost);

// ---- the photo's words
for (const [name, words, where] of [
    ['credit', '.photo-credit', 'in its corner'],
    ['caption', '.photo-words', 'right under it'],
]) {
    await page.goto(site + pages[name]);
    const bad = [];
    for (const width of [1920, 1536, 1081, 821, 390, 320]) {
        await page.setViewportSize({ width, height: 800 });
        const [photo, said] = [await box(page, '.hood figure'), await box(page, words)];
        const good =
            photo &&
            said &&
            said.right <= width + 1 &&
            (name === 'credit'
                ? Math.abs(said.bottom - photo.bottom) < 1 &&
                  Math.abs(said.right - photo.right) < 1 &&
                  said.left > photo.left
                : Math.abs(said.top - photo.bottom) < 1 && Math.abs(said.left - photo.left) < 1);
        if (!good || !(await noSideScroll(page))) bad.push([width, photo, said]);
    }
    ok(`the photo's ${name} stands ${where}, at six widths`, bad.length === 0, bad);
    ok(`and nowhere else`, (await page.locator('.photo-credit, .photo-words').count()) === 1);
}
await page.goto(site + pages.article);

// ---- page numbers
for (const [name, few, most] of [
    ['front', '1 2 3 …', '1 2 3 …'],
    ['frontMiddle', '1 … 50 …', '1 … 48 49 50 51 52 …'],
]) {
    await page.goto(site + pages[name]);
    await page.evaluate(() => document.fonts.ready);
    const bad = [];
    for (const width of [1920, 1536, 1100, 1000, 900, 760, 700, 600, 390, 360, 320]) {
        await page.setViewportSize({ width, height: 800 });
        const got = await page.evaluate(() => {
            const nav = document.querySelector('.pagination').getBoundingClientRect();
            const all = [...document.querySelectorAll('.pagination li')].filter((e) => e.checkVisibility());
            const at = all.map((e) => e.getBoundingClientRect());
            return {
                lines: new Set(at.map((r) => Math.round(r.top + r.height / 2))).size,
                off: Math.round((at[0].left + at.at(-1).right - nav.left - nav.right) / 2),
                over: Math.round(Math.max(nav.left - at[0].left, at.at(-1).right - nav.right)),
                small: at.filter((r, i) => !all[i].matches('.gap') && (r.width < 40 || r.height < 44)).length,
                says: all
                    .filter((e) => !e.matches('.end'))
                    .map((e) => e.textContent.replace(/\D*(\d+|…)\D*/, '$1'))
                    .join(' '),
            };
        });
        if (
            got.lines !== 1 ||
            Math.abs(got.off) > 1 ||
            got.over > 0 ||
            got.small ||
            !got.says.startsWith(width <= 1000 ? few : most)
        )
            bad.push([width, got]);
    }
    ok(`${name}: the page numbers are on one line, in the middle, at eleven widths`, bad.length === 0, bad);
}
await page.goto(site + pages.article);

// ---- a long address in the text
await page.setViewportSize({ width: 390, height: 844 });
await page.evaluate(() => {
    document
        .querySelector('.text p')
        .append(' example.com/WIDTHxHEIGHT/BACKGROUND/FOREGROUND/AND-SOMETHING-MORE.format');
});
ok(
    'a long web address breaks rather than widen the page',
    await page.evaluate(() => document.documentElement.scrollWidth <= innerWidth),
);
await page.setViewportSize({ width: 1536, height: 742 });

// ---- search
await page.click('.find summary');
// The box takes the cursor a moment after it opens; letters typed sooner are lost.
await page.waitForFunction(() => document.activeElement?.matches('.find input'));
await page.keyboard.type('stroke');
await page.waitForSelector('.find [role=option]', { timeout: 120_000 }).catch(() => {});
ok('search suggests', (await has('.find [role=option]')) > 0);

// ---- phones
await at(390);
await page.goto(site + pages.list);
ok(
    'article text is 20px',
    (await page.evaluate(() => getComputedStyle(document.querySelector('.text > p')).fontSize)) === '20px',
);
await page.evaluate(() => scrollTo(0, 2000));
await page.click('.now summary');
await page.click('.now li:nth-child(6) a');
await page.waitForTimeout(400);
ok(
    'the contents line jumps, folds and names the part',
    await page.evaluate(
        () =>
            !document.querySelector('.now').open &&
            document.querySelector('[data-now]').textContent.startsWith('5.'),
    ),
);
for (const [width, y] of [
    [390, 0],
    [390, 900],
    [320, 0],
]) {
    await at(width);
    await page.evaluate((v) => scrollTo(0, v), y);
    await page.click('.all > summary');
    await page.waitForTimeout(120);
    const [menu, over] = [await box(page, '.all-body'), await box(page, '.bar')];
    ok(
        `the menu hangs from the bar and reaches the foot, at ${width}, scrolled ${y}`,
        Math.abs(menu.top - over.bottom) < 2 && Math.abs(menu.bottom - 844) < 2 && (await noSideScroll(page)),
        { menu, over },
    );
    await page.click('.all > summary');
}

// ---- a tile opens its story
const wall = await chrome.page();
await wall.goto(site + pages.tag);
await wall.click('.tile a', { noWaitAfter: true });
await wall.waitForURL((u) => !u.pathname.startsWith('/tag'), { timeout: 90_000 });
ok('a tile opens its story', (await wall.locator('.hood h1').count()) === 1);

// ---- no script
const still = await chrome.page({ javaScriptEnabled: false, viewport: { width: 390, height: 844 } });
await still.goto(site + pages.list);
for (const [what, press, sign] of [
    ['contents', '.now summary', '.now li a'],
    ['menu', '.all > summary', '.all-body'],
    ['sister sites', '.net-open', '.net-list a'],
]) {
    await still.click(press);
    ok(`with no script, the ${what} opens`, await still.locator(sign).first().isVisible());
    await still.click(press);
}
await chrome.close();
finish(chrome.errors);
