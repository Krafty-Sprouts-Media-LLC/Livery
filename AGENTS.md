# AGENTS.md: Livery

Read this before changing the theme. The workshop's own rules are in `../../AGENTS.md`.

## What this is

A magazine theme for Teme (`krafty-sprouts/livery`, code `livery`), live on ingenuary.com and made for any Teme site. Every story wears a paint; its title sits on the paint, and in an article the paint runs down the page as the contents list, called the stripe.

`PLAN.md` says what is done, what is next and what the owner decided. `README.md` is for the people who run a site. `FINDINGS.md` lists Teme's gaps.

## Where things are

| Path | What |
|---|---|
| `teme-theme.json` | The manifest: menus, regions, settings, version |
| `views/layouts/base.blade.php` | Every page's frame |
| `views/templates/` | One file for each kind of page |
| `views/partials/` | The pieces: `tile`, `row`, `wall`, `ad`, `columns`, `network`, `paint`, `cut` and the rest. Each opens with a comment saying what it is given |
| `views/cards/own/` | The cards Livery brings, declared under `cards.provides`. A diagram is drawn there first; `theme.js` moves it by the same sums |
| `views/components/comment-form.blade.php` | Core's comment form laid out Livery's way, against its contract 1. Keep the field names, the ids and every `data-teme-*` |
| `lang/` | Livery's words in other languages, only those Teme's own `lang/` lacks. A new word in a template goes in every file |
| `assets/css/theme.css`, `assets/js/theme.js` | The sources |
| `public/build/` | What `node build.mjs` writes. Committed, never edited by hand |
| `tests/` | The checks, below |
| `../../Demo/ingeuary/ingenuary-livery/` | The demo the owner approved. `python build.py` there makes `../ingenuary-livery.html` |

## Rules

1. **The demo and the theme match.** A change the owner asks for goes into both, or into *Deliberate differences* in `PLAN.md` with the reason. Any other difference is a bug.
2. **Only what Teme gives a theme:** the view data and the `<x-teme::…>` components in `docs/reference/theme.md`. Never Teme's own `App\` classes. The one exception is `tests/browser/preview.php`, which never ships.
3. **No Tailwind, no Alpine, no libraries, no inline scripts.** The page works with no script; the script only adds to it.
4. **Nothing marks up the writing.** Lists, notes and the contents are read from the article as it is written.
5. **Picking a design is not approval to build it.** Say what would be built, and wait for the owner's clear yes.
6. **Ads belong to no network.** The places are regions. Never put a network's name or code in the theme.
7. **Menus and categories are the owner's.** Livery draws the menus it is given and changes neither.
8. **Invent no words for the site:** no slogans, no made-up counts or claims.
9. **Every printed word goes through `__()`,** in plain English.
10. **A bug goes on this repository's issues before it is fixed.** A gap in Teme goes on temecms/teme and into `FINDINGS.md`, and is never worked around in silence.
11. **Never run Teme's tests on balafama.** They empty its database.

## Change something

```bash
node build.mjs                                  # after any change to assets/
../../../node_modules/.bin/oxfmt -c .oxfmtrc.json assets/css/theme.css assets/js/theme.js tests/browser/*.mjs
```

## Check it

```bash
php tests/logic/run.php                         # lists and walls; needs only PHP
php tests/logic/words.php                       # the languages have the same words, and none is missing
php tests/logic/markup.php                      # unusual markup in an article is left as it came
php tests/logic/markup-random.php               # and hostile text can't use the restyling; needs PHP 8.4
node tests/version.mjs                          # one version, within Teme's budgets
node tests/browser/run.mjs                      # everything below, on balafama's real pages
node tests/browser/run.mjs ads parity           # only those
node tests/browser/run.mjs --saved parity       # with the pages saved last time
```

And from `balafama/`: `php artisan teme:theme:check livery`.

| Browser check | What it looks for |
|---|---|
| `sweep` | Every kind of page at seven widths and schemes: contrast, small words, cut-off titles, small targets, sideways scrolling |
| `behaviour` | Menus, the light and dark button, the contents list, search, the comment form, phones, no script |
| `ads` | The four places filled and empty |
| `tiles` | The front page's own tiles: their place, no holes, the diagrams moving and back, no script |
| `walls` | No holes, for 1 to 24 stories, with and without the row of tiles |
| `languages` | Pages in German and French, with no word left in English; the sweep measures how they fit |
| `parity` | The theme against the demo, 72 parts at three widths |

They need Chrome and balafama's database. The preview they start is read-only, wears Livery in its own memory only, and stops when they end. Run them one at a time: this computer runs short of memory. A page that takes minutes means the computer is busy, not that the theme is broken.

A new kind of page goes in `pages` in `tests/browser/lib.mjs`, and a new kind of heading in `tests/logic/numbers.json`. Look at the changed pages yourself too, on a phone and a computer, light and dark: the checks measure, they don't see.

GitHub runs everything above but the browser checks, and that the built files match their sources, on every push.

## Release it

1. Raise `version` in `teme-theme.json`, and write its heading in `CHANGELOG.md`, for the people who run a site. Features raise the middle number, fixes the last.
2. Ordinary commits may be pushed at any time. **A release waits for the owner's yes, every time.**
3. On the yes: date the heading (`## 1.2.3 - dd/MM/yyyy`), commit, push, then `git tag -a v1.2.3 -m "Livery 1.2.3"` and push the tag. The workflow checks it and publishes the release. Never move or delete a pushed tag.
4. Check that the release is there and installs, close its issues, and update `PLAN.md`.

## Talking to the owner

Plain words, no jargon, short. File what they report before fixing it, and say what was not checked.
