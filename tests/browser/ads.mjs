// The four places for ads, with made-up ads drawn at their real sizes, and the same pages with none.
import { box, browser, noSideScroll, pages, report, site } from './lib.mjs';

const chrome = await browser();
const { ok, finish } = report();
const page = await chrome.page();
let asked = 0;
await page.context().route('**/_teme/region?**', (route) => {
    asked++;
    return route.fulfill({
        contentType: 'text/html',
        body: '<div class="teme-region"><a class="fake" href="https://example.com/">ad</a></div>',
    });
});
const sizes = `.fake { display: grid; place-content: center; margin: auto; width: 300px; height: 250px }
    .ad-top .fake { width: 970px; height: 90px } .ad-bottom .fake { width: 970px }
    @media (max-width: 1080px) { .ad-top .fake, .ad-bottom .fake { width: 728px } }
    @media (max-width: 820px) { .ad-top .fake { width: 320px; height: 100px } .ad-bottom .fake { width: 300px } }`;
const open = async (path) => {
    await page.goto(site + path);
    await page.addStyleTag({ content: sizes });
    await page.waitForTimeout(200);
};
/** The made-up ads that don't fit the space held for them. */
const spills = () =>
    page.evaluate(() =>
        [...document.querySelectorAll('.fake')]
            .filter((e) => e.checkVisibility())
            .filter((e) => {
                const [ad, space] = [
                    e.getBoundingClientRect(),
                    e.closest('.ad-space').getBoundingClientRect(),
                ];
                return ad.left < space.left - 1 || ad.right > space.right + 1 || ad.bottom > space.bottom + 1;
            })
            .map((e) => e.closest('.ad-place').className),
    );

await open(pages.front);
ok('empty places draw nothing', (await page.locator('.ad-place, .ad-tile').count()) === 0);
const stories = await page.locator('.wall > .tile').count();

await open(pages.frontAds);
const [top, line] = [await box(page, '.ad-top'), await box(page, '.network')];
ok('the top ad is above everything', top.top === 0 && top.bottom <= line.top + 1, { top, line });
ok(
    'one tile in the wall, and no story lost',
    (await page.locator('.wall > .ad-tile').count()) === 1 &&
        (await page.locator('.wall > .tile').count()) === stories,
);
ok('one above the footer', (await box(page, '.ad-bottom')).bottom <= (await box(page, '.foot')).top + 1);
for (const width of [1536, 1180, 1081, 1000, 821, 390, 360]) {
    await page.setViewportSize({ width, height: 800 });
    const out = await spills();
    ok(`the front page at ${width}: every ad fits`, out.length === 0 && (await noSideScroll(page)), out);
}
await page.setViewportSize({ width: 320, height: 800 });
ok('at 320 nothing scrolls sideways', await noSideScroll(page));
await page.setViewportSize({ width: 1536, height: 900 });
await page.evaluate(() => scrollTo(0, 700));
await page.waitForTimeout(100);
ok(
    'the bar stays and the ad scrolls away',
    (await box(page, '.bar')).top === 0 && (await box(page, '.ad-top')).bottom < 0,
);

await page.setViewportSize({ width: 1536, height: 742 });
await open(pages.articleAds);
ok('beside the article: asked for once', asked === 1, asked);
await page.evaluate(() => scrollTo(0, 1500));
await page.waitForTimeout(150);
const ad = await box(page, '.ad-beside .fake');
ok('whole and in view beside the text', ad.width === 300 && ad.top > 64 && ad.bottom <= 743, ad);
ok('the contents list keeps its room', (await box(page, '.stripe ol')).height >= 149);
await page.setViewportSize({ width: 1920, height: 1000 });
ok('a tall screen holds 600', (await box(page, '.ad-beside .ad-space')).height >= 599);
for (const width of [1081, 1080]) {
    await page.setViewportSize({ width, height: 800 });
    ok(
        `${width > 1080 ? 'shown' : 'not shown'} at ${width}`,
        ((await box(page, '.ad-beside')) !== null) === width > 1080,
    );
}
asked = 0;
await page.setViewportSize({ width: 390, height: 844 });
await open(pages.articleAds);
ok('a phone never asks for it', asked === 0, asked);

await open(pages.missingAds);
ok('"not found" has no ads', (await page.locator('.ad-place').count()) === 0);
await chrome.close();
finish(chrome.errors);
