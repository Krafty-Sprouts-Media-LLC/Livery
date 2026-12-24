// The front page's own tiles, made up by preview.php: where they stand, no holes for one to four of them, and a diagram
// that moves, comes back to what the page drew, and is whole without the script.
import { box, browser, noSideScroll, pages, report, site } from './lib.mjs';

const chrome = await browser();
const { ok, finish } = report();
const page = await chrome.page();

await page.goto(site + pages.front);
ok('an empty place draws nothing', (await page.locator('.tiles').count()) === 0);
const stories = await page.locator('.wall > .tile').count();

await page.goto(site + pages.frontTiles);
const order = await page.evaluate(() => {
    const wall = document.querySelector('.wall');
    return [wall.children.length, [...wall.children].findIndex((e) => e.matches('.tiles'))];
});
ok('after the first six stories, and none lost', order[0] === stories + 1 && order[1] === 6, order);

const drawn = await page.locator('.tiles .teme-region').innerHTML();
const holes = [];
for (const width of [1920, 1536, 1280, 1081, 1000, 821, 700, 390, 320]) {
    await page.setViewportSize({ width, height: 800 });
    for (const which of [
        '0',
        '1',
        '2',
        '01',
        '02',
        '12',
        '012',
        '0011',
        '0122',
        '2222',
        '0001',
        '201',
        '021',
        '0012',
        '2001',
    ]) {
        const got = await page.evaluate(
            ([html, picks]) => {
                const region = document.querySelector('.tiles .teme-region');
                region.innerHTML = html;
                const cards = [...region.children];
                region.replaceChildren(...[...picks].map((n) => cards[+n].cloneNode(true)));
                const all = region.parentElement.getBoundingClientRect();
                const area = [...region.querySelectorAll('.tile')].reduce((sum, e) => {
                    const r = e.getBoundingClientRect();
                    return sum + r.width * r.height;
                }, 0);
                const cut = [...region.querySelectorAll('.tile')].some(
                    (e) => e.scrollHeight > e.clientHeight + 1 || e.scrollWidth > e.clientWidth + 1,
                );
                return { covered: area / all.width / all.height, cut };
            },
            [drawn, which],
        );
        if (Math.abs(got.covered - 1) > 0.002 || got.cut || !(await noSideScroll(page)))
            holes.push([width, which, got]);
    }
}
ok('one to four tiles at nine widths: no holes, nothing cut off', holes.length === 0, holes);

await page.setViewportSize({ width: 1536, height: 800 });
await page.goto(site + pages.frontTiles);
for (const [name, far] of [
    ['balance', { to: '-10', says: '41% of the weight is on the back wheels, 59% on the front.' }],
    ['nose', { to: '3', says: 'At 300 km/h the nose takes 0.04 seconds to enter the tunnel.' }],
]) {
    const diagram = page.locator(`[data-diagram=${name}]`);
    const slider = diagram.locator('input');
    const shown = async () => [
        await diagram.locator('svg').innerHTML(),
        await diagram.locator('p').innerText(),
    ];
    const slide = (to) =>
        slider.evaluate((e, v) => {
            e.value = v;
            e.dispatchEvent(new Event('input', { bubbles: true }));
        }, to);
    const [first, rest] = [await shown(), await slider.inputValue()];
    await slide(far.to);
    const moved = await shown();
    ok(`${name} moves and says so`, moved[0] !== first[0] && moved[1] === far.says, moved[1]);
    await slide(rest);
    ok(`${name} comes back to what the page drew`, JSON.stringify(await shown()) === JSON.stringify(first), [
        first,
        await shown(),
    ]);
    await slider.focus();
    await page.keyboard.press('ArrowLeft');
    ok(`${name} moves with the keyboard`, (await shown())[0] !== first[0]);
}
ok(
    'the number and the diagram lead to their stories',
    (await page.locator('.figure h2 a').getAttribute('href')) === '/hemiplegia/' &&
        (await page.locator('.go a').first().getAttribute('href')) === '/hemiplegia/',
);

const bare = await chrome.page({ javaScriptEnabled: false });
await bare.goto(site + pages.frontTiles);
ok(
    'with no script, the drawing and its words are there and the slider is not',
    (await box(page, '.diagram svg')) !== null &&
        (await bare.locator('.diagram svg').first().isVisible()) &&
        (await bare.locator('.diagram p').first().isVisible()) &&
        !(await bare.locator('.diagram input').first().isVisible()),
);
await chrome.close();
finish(chrome.errors);
