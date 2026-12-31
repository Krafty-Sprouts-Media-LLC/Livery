// Every kind of page, at seven widths and schemes: words that are hard to read or too small, titles cut off, targets too
// small for a thumb, and pages that scroll sideways.
import { browser, pages, report, site } from './lib.mjs';

const chrome = await browser();
const { ok, finish } = report();
const page = await chrome.page();
const seen = new Set();
const looks = [
    ['light', 1536],
    ['dark', 1536],
    ['light', 1080],
    ['light', 820],
    ['light', 390],
    ['dark', 390],
    ['light', 320],
];

for (const [name, path] of Object.entries(pages)) {
    await page.setViewportSize({ width: 1536, height: 800 });
    await page.goto(site + path);
    await page.evaluate(() => document.fonts.ready);
    for (const [scheme, width] of looks) {
        await page.setViewportSize({ width, height: 800 });
        await page.evaluate((s) => {
            document.documentElement.dataset.scheme = s;
        }, scheme);
        await page.waitForTimeout(60);
        for (const problem of await page.evaluate(look)) {
            const key = `${scheme} ${width} ${problem}`;
            if (!seen.has(key)) {
                seen.add(key);
                console.log(`${key} @ ${name}`);
            }
        }
    }
}
ok(
    `${Object.keys(pages).length} pages, ${looks.length} looks each, no problem found`,
    seen.size === 0,
    seen.size,
);
await chrome.close();
finish(chrome.errors);

function look() {
    const out = [];
    const shows = (e) => {
        const q = e.getBoundingClientRect();
        return q.width > 1 && q.height > 1 && e.checkVisibility({ visibilityProperty: true });
    };
    const say = (e) => `${e.tagName}.${e.className} "${e.textContent.trim().slice(0, 20)}"`;

    if (document.documentElement.scrollWidth > innerWidth) {
        const wide = [...document.querySelectorAll('body *')].find(
            (e) =>
                e.getBoundingClientRect().right > innerWidth + 1 &&
                !e.closest('.table-scroll, figure, .tile'),
        );
        out.push(`scrolls sideways: ${wide ? say(wide) : '?'}`);
    }

    // Colours are read off a canvas, since the stylesheet mixes them and a browser may give back any notation.
    const canvas = document.createElement('canvas').getContext('2d', { willReadFrequently: true });
    const colour = (c) => {
        canvas.clearRect(0, 0, 1, 1);
        canvas.fillStyle = c;
        canvas.fillRect(0, 0, 1, 1);
        return [...canvas.getImageData(0, 0, 1, 1).data];
    };
    const light = (c) =>
        c
            .slice(0, 3)
            .map((v) => ((v /= 255) <= 0.04045 ? v / 12.92 : ((v + 0.055) / 1.055) ** 2.4))
            .reduce((sum, v, i) => sum + v * [0.2126, 0.7152, 0.0722][i], 0);
    const behind = (e) => {
        for (; e; e = e.parentElement) {
            const c = colour(getComputedStyle(e).backgroundColor);
            if (c[3] > 240) return c;
        }
        return [255, 255, 255];
    };
    const words = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
    for (let node = words.nextNode(); node; node = words.nextNode()) {
        const e = node.parentElement;
        const skip = 'script, style, .sr-only, .teme-sr-only, .teme-skip-link, .teme-hp, svg, [disabled]';
        if (!node.data.trim() || e.closest(skip) || !shows(e)) continue;
        // The part being read, and the plates of the page numbers and the photo's credit, have their ground on a ::before.
        const here = e.closest('.here a, .pagination :is(a, [aria-current]), .photo-credit');
        const ground = here ? colour(getComputedStyle(here, '::before').backgroundColor) : behind(e);
        const [a, b] = [light(colour(getComputedStyle(e).color)), light(ground)].sort((x, y) => y - x);
        const contrast = (a + 0.05) / (b + 0.05);
        const size = parseFloat(getComputedStyle(e).fontSize);
        if (contrast < (size >= 24 ? 3 : 4.5)) out.push(`contrast ${contrast.toFixed(1)}: ${say(e)}`);
        if (size < 12) out.push(`${size}px words: ${say(e)}`);
    }

    document.querySelectorAll('.tile').forEach((tile) => {
        const t = tile.getBoundingClientRect();
        tile.querySelectorAll('h2, h3, p').forEach((x) => {
            const q = x.getBoundingClientRect();
            if (q.height && (q.bottom > t.bottom + 1 || q.right > t.right + 1))
                out.push(`cut off: ${say(x)}`);
        });
    });
    if (innerWidth < 500)
        document
            .querySelectorAll('.site-main a, .bar a, .bar summary, .network summary, button')
            .forEach((e) => {
                const inWords =
                    '.text p, .text li, .teme-comment-body, .tile, .row, .teme-privacy, p.c-empty, .ad-space';
                if (shows(e) && e.getBoundingClientRect().height < 24 && !e.closest(inWords))
                    out.push(`small target: ${say(e)}`);
            });
    return out;
}
