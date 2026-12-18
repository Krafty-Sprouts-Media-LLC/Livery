# Livery: the plan

Where Livery stands, what comes next and in what order, and how each version is made and checked. Change this file whenever the plan changes; the version headings in `CHANGELOG.md` record what was actually done.

Last updated: 18/12/2026.

## Where it stands

- **Live on ingenuary.com:** version 0.1.2, the newest release, installed from this repository.
- **Not set up there yet:** no menus are chosen for Header, Footer columns or Follow icons, and no category has a paint of its own.
- **Not yet in place:** places made for display ads; the notes that tell the next person or agent how to work on Livery (`AGENTS.md`, `CLAUDE.md`), a list of Teme's gaps (`FINDINGS.md`), and tests anyone can run.
- **How it was checked so far:** Teme's theme check, and scripts run on one computer against balafama's content: readability, overflow, clipped words, tap sizes, menus, the contents list, phones, dark mode and running with no script. Those scripts are not in this repository, so nobody else can run them again.

## Open issues

### In Livery

| Issue | What | Planned for |
|---|---|---|
| [#1](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/1) | Article text is 19px on phones; try 20px | 0.1.3 |
| [#2](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/2) | A story with no title shows as a blank tile | 0.1.3 |

### In Teme, which Livery waits for or works around

| Issue | What | What Livery does meanwhile |
|---|---|---|
| [teme#1215](https://github.com/temecms/teme/issues/1215) | A template can't know a picture's main colour | Paints each story by its category |
| [teme#1217](https://github.com/temecms/teme/issues/1217) | An item can be published with an empty title. The same article also went out untitled on a WordPress site, so the title was lost before it reached either | Nothing yet; #2 makes such a story readable |
| [teme#1218](https://github.com/temecms/teme/issues/1218) | A theme in a folder can't load its own PHP helpers | Does that work in Blade, in `single.blade.php`, `wall.blade.php` and `paint.blade.php` |

## What comes next, in order

Each step is one version. A step starts only when the one before it is released, unless this file says otherwise.

### 0.1.3: the two fixes

- #1: article text at 20px on phones, about 22px on wide screens.
- #2: a story with no title gets readable words in its tile, its heading and its line in lists, and never an empty link.

### 0.2.0: places for display ads

Ingenuary will earn from display ads, and 0.1 has no place made for them: only Teme's general regions and the spaces between listed stories. The demo showed ad boxes, but nobody planned where an ad network's ads should go. This version does, before anything else is built on top.

- **Agree the places first, with the owner,** from the ad network the site will use (its sizes, and whether it places ads itself or into places the theme leaves).
- Places to consider: under the bar on every page (728 × 90 or 970 × 250); inside the wall, after a whole row of stories (300 × 250 on phones, wider on computers); inside articles, which Ad Placr already does by paragraph or heading; in the article's stripe on computers, under the contents list (300 × 600, which needs the stripe at least 300px wide); after the article; and in the footer.
- Each place is a region with its size and the narrowest screen it shows on, grouped as *Ad placements* in Content › Regions, so an ad network's code or a plugin's card can be put there and nothing loads on a phone that isn't meant for one.
- Each place keeps its height before the ad arrives, so the page doesn't jump.
- Labelled "Advertisement", as the demo did.

### 0.3.0: the groundwork

Nothing a reader sees changes. This makes Livery safe to keep changing.

- `AGENTS.md` and `CLAUDE.md`: what Livery is, the rules below, how to build, check and release it.
- `FINDINGS.md`: each Teme gap Livery met, its issue, and what Livery does until it is fixed. It starts with the three above.
- **Checks anyone can run, first:** the browser checks from the first versions, kept in `tests/browser/`. They read balafama's own content through a private, read-only preview, so they need nothing new: no second copy of Teme and no made-up content.
- **Tests with Teme's testing kit (`teme/testing`), later and only if worth it:** they make their own posts, pictures and menus for each test and throw them away after, so they can test what balafama's content doesn't have, such as a story with no title or a menu with headings. They need one development copy of Teme with its own database, shared by every theme and plugin in the workshop: one copy, not one per theme. They never run on balafama, whose database a test run would empty.
- **Parity with the demo.** The demo (`Demo/ingeuary/ingenuary-livery.html`) is the design the owner approved, so the theme must match it wherever nobody chose otherwise. A check opens the same kinds of page in both, at phone, tablet and computer widths, and compares the measured font sizes, line heights, weights, widths, spacing and colours of the same parts: the bar, the tiles, the article's title, intro, byline, text, headings, notes and tables, the contents list, comments and the footer. Every difference is either fixed or listed under *Deliberate differences* below, with the reason and the owner's yes.

### 0.4.0: setting up on ingenuary.com, and what that shows

- Choose the three menus and the category paints on ingenuary.com, from the README's steps.
- Read the site on a phone and a computer, light and dark, and file what is wrong.
- Fix what that finds.

### 0.5.0: photo colours

When Teme gives a template a picture's colour (teme#1215), mix each story's paint from its photo in `views/partials/paint.blade.php`, keeping the category paint for a picture whose colour Teme doesn't know. Until then this step waits, and 0.6.0 may go first.

### 0.6.0: the front page's extra tiles

The tiles the demo had and 0.1 left out, each as a card an editor places in the *Front page, under the wall* region:

- a big number with its sentence, linking to its story;
- a quick answer: a question and a short reply;
- a moving diagram, if Teme lets a theme's card carry the little script it needs. Check that before starting.

### Later, as projects of their own

- **Gadgets:** the starting grid and the device pages need device records. Those come from rebuilding the IDB plugin for Teme, which is its own project. Livery then draws its records.
- **Teme's directory:** listing Livery so any Teme site can find it under Add theme. Needs icon and screenshots, and passing the directory's checks.

## Deliberate differences from the demo

Only changes the owner asked for, or agreed to, belong here. Anything else that differs is a bug.

| What | Demo | Theme | Why |
|---|---|---|---|
| Colours | Mixed from each photo | From the category, until teme#1215 | Teme can't give a template a picture's colour yet |
| Gadgets section and starting grid | Shown | Not yet | Needs IDB rebuilt for Teme |
| Big number, quick answer and diagram tiles | On the wall | Not yet | Planned for 0.6.0 |
| Article text on phones | 19px | 19px today; 20px from 0.1.3 | The owner asked for 20px (#1); the demo should get it too |

## How we work

The rules come from `../../AGENTS.md`, the workshop's, and from Teme's handbook in `balafama/docs/guides/developers/`. In short:

1. **Only this folder.** Never edit Teme or another workshop package. Never edit balafama's `.env` unless the owner asks.
2. **Only what Teme gives a theme:** the view data and `<x-teme::…>` components in `docs/reference/theme.md`, never Teme's own classes. No Tailwind, no Alpine, no other libraries.
3. **A gap or a bug in Teme goes on Teme's issue list**, and into `FINDINGS.md`. It is never worked around without saying so.
4. **A bug in Livery goes on this repository's issues** before it is fixed, so each fix has a record.
5. **Every change but documentation is a new version**, with its heading in `CHANGELOG.md`, dated dd/MM/yyyy.
6. **Never run tests on balafama.** Never run `migrate:fresh`, `db:wipe` or the like there.
7. **No release without the owner's yes.** Pushing and tagging are public.

## How a version is made

1. The issue exists, or this file names the step.
2. Change the sources: `assets/css/theme.css`, `assets/js/theme.js`, `views/`. Keep the CSS laid out one setting a line; `.oxfmtrc.json` holds the formatter's settings.
3. Run `node build.mjs`.
4. Check it:
   - `php artisan teme:theme:check livery` in `balafama/` passes, within the size budgets;
   - the tests pass, once 0.2.0 has them;
   - read the changed pages on a phone and a computer, light and dark, with real content;
   - the parity check finds no difference that isn't listed under *Deliberate differences*. A change the owner asks for goes in the theme and the demo together, or into that list.
5. Raise `version` in `teme-theme.json`, add its `CHANGELOG.md` heading, and update this file.
6. Commit here, with a Conventional Commits message.
7. Ask the owner. On their yes: push, tag `vX.Y.Z`, publish the GitHub release, and check that it installs from the repository.
8. On ingenuary.com: Themes, then Livery's ⋯ menu, then **Update…**, with the version left empty.

## Menus on ingenuary.com

Each place a theme leaves for a menu holds one menu, built under Content › Navigation; that is how Teme works. Livery's Footer columns turn the headings in one menu into columns, so the footer can have any number of them, edited in one place.

- **Header:** Vehicles, with Cars, Aircraft and Watercraft under it; Tech, with Gadgets; Science, with Energy; then Latest. These are the categories the site has now; add Tools & Machinery when it has stories.
- **Footer columns:** a heading *About* with About, Our writers, Contact and Advertise; a heading *The small print* with Editorial policy, Affiliate disclosure, Privacy and Terms of use; a heading *More from Krafty Sprouts Media* with the sister sites. Each page has to exist first.
- **Follow icons:** the site's social pages and its feed.

## Questions for the owner

- Which ad network will ingenuary.com use, and does it place its own ads or fill places the theme leaves? Version 0.2.0 starts from the answer.
