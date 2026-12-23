// Walls of 1 to 24 stories, with and without a lead and an ad, drawn empty: no holes, and room for the ad.
import { execFileSync } from 'node:child_process';
import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { browser, php, report, theme } from './lib.mjs';

const walls = JSON.parse(
    execFileSync(php, [join(theme, 'tests/logic/run.php'), '--walls'], { encoding: 'utf8' }),
);
const css = readFileSync(join(theme, 'assets/css/theme.css'), 'utf8');
const chrome = await browser();
const { ok, finish } = report();
const page = await chrome.page();
await page.setContent(`<style>${css}</style><main class="site-main"></main>`);
for (const width of [1920, 1536, 1081, 1000, 821, 390]) {
    await page.setViewportSize({ width, height: 800 });
    const bad = await page.evaluate((all) => {
        const main = document.querySelector('main');
        return all.flatMap((wall) => {
            main.innerHTML = `<div class="wall">${wall.tiles
                .map(([shape, span], i) =>
                    i === wall.ad
                        ? `<div class="ad-tile ${span}"><div class="ad-place ad-wall"><span>Advertisement</span><div class="ad-space"></div></div></div>`
                        : `<article class="tile ${shape} ${span}"><figure></figure></article>`,
                )
                .join('')}</div>`;
            const box = main.firstChild.getBoundingClientRect();
            const area = [...main.firstChild.children].reduce((sum, e) => {
                const r = e.getBoundingClientRect();
                return sum + r.width * r.height;
            }, 0);
            const covered = area / box.width / box.height;
            const room = main.querySelector('.ad-space')?.getBoundingClientRect().width ?? 300;
            return Math.abs(covered - 1) > 0.001 || room < 299
                ? [
                      `${wall.stories} stories${wall.lead ? ', lead' : ''}${wall.ad === null ? '' : ', ad'}: ${covered.toFixed(3)} covered, ${room} for the ad`,
                  ]
                : [];
        });
    }, walls);
    ok(`${walls.length} walls at ${width}, no holes`, bad.length === 0, bad);
}
await chrome.close();
finish(chrome.errors);
