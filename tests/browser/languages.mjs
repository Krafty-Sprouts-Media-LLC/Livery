// Livery's words in other languages, on pages preview.php draws in German and French: nothing Livery or Teme can say in
// that language is left in English. How the longer words fit is the sweep's to say, on the same pages.
import { readFileSync } from 'node:fs';
import { join } from 'node:path';
import { browser, pages, report, root, site, theme } from './lib.mjs';

const chrome = await browser();
const { ok, finish } = report();
const page = await chrome.page();
const read = (path) => JSON.parse(readFileSync(path, 'utf8'));

for (const [name, path] of Object.entries(pages)) {
    const code = path.match(/[?&]words=(\w+)/)?.[1];
    if (!code) continue;
    const words = { ...read(join(root, `lang/${code}.json`)), ...read(join(theme, `lang/${code}.json`)) };
    const english = Object.keys(words).filter((k) => words[k] !== k);
    await page.goto(site + path);
    const [left, said] = await page.evaluate((all) => {
        const known = new Set(all);
        const texts = [];
        const walk = document.createTreeWalker(document.body, NodeFilter.SHOW_TEXT);
        while (walk.nextNode()) {
            const parent = walk.currentNode.parentElement;
            // The article, the menus and the tiles' own words are the site's.
            if (
                !parent.closest(
                    'script, style, noscript, template, .bar-menu li, .columns li, .follow-us, .text > :not(.jump-list)',
                )
            )
                texts.push(walk.currentNode.textContent.trim());
        }
        for (const e of document.querySelectorAll('[aria-label], [placeholder]'))
            if (!e.closest('.follow-us li')) texts.push(e.getAttribute('aria-label') ?? e.placeholder);
        return [[...new Set(texts.filter((t) => known.has(t)))], texts];
    }, english);
    const translated = new Set(Object.values(words));
    const count = new Set(said.filter((t) => translated.has(t))).size;
    ok(`${name}: ${count} words in ${code}, none left in English`, left.length === 0 && count > 5, left);
}
await chrome.close();
finish(chrome.errors);
