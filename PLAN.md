# Livery: the plan

Where Livery stands, what comes next and in what order, and how each version is made and checked. Change this file whenever the plan changes; the version headings in `CHANGELOG.md` record what was actually done.

Last updated: 23/12/2026.

## Where it stands

- **Live on ingenuary.com:** version 0.2.0, installed from this repository. 0.2.1 is released and waits to be installed there.
- **Not set up there yet:** no menus are chosen, and no category has a paint of its own.
- **Not yet in place:** places made for display ads; the notes that tell the next person or agent how to work on Livery (`AGENTS.md`, `CLAUDE.md`), a list of Teme's gaps (`FINDINGS.md`), and tests anyone can run.
- **How it was checked so far:** Teme's theme check, and scripts run on one computer against balafama's content: readability, overflow, clipped words, tap sizes, menus, the contents list, phones, dark mode and running with no script. Those scripts are not in this repository, so nobody else can run them again.

## Open issues

### In Livery

| Issue | What | Planned for |
|---|---|---|
| [#8](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/8) | The demo's Latest page, stories grouped by day, isn't in the theme | To decide |
| [#9](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/9) | Small differences: the Share button's icon and words, and what "not found" says | To decide |

### In Teme, which Livery waits for or works around

| Issue | What | What Livery does meanwhile |
|---|---|---|
| [teme#1215](https://github.com/temecms/teme/issues/1215) | A template can't know a picture's main colour | Paints each story by its category |
| [teme#1217](https://github.com/temecms/teme/issues/1217) | An item can be published with an empty title. The same article also went out untitled on a WordPress site, so the title was lost before it reached either; lowered to later | Nothing: a title is Teme's to require, so #2 was closed (the owner's call, 18/12/2026) |
| [teme#1218](https://github.com/temecms/teme/issues/1218) | A theme in a folder can't load its own PHP helpers | Does that work in Blade, in `single.blade.php`, `wall.blade.php` and `paint.blade.php` |

A menu link also has no field for a short description, which the list of sister sites shows. Livery reads it from the label, after a bar.

## What comes next, in order

Each step is one version. A step starts only when the one before it is released, unless this file says otherwise.

### 0.2.0: matching the demo (released 18/12/2026)

It was planned as 0.1.3. It adds features and replaces the Footer columns place, so it is 0.2.0, and each later version moved up by one (18/12/2026).

- #1: article text at 20px on phones, about 22px on wide screens, in the demo too.
- #6, which also settles #3: the Krafty Sprouts Media line above the bar, with the light and dark switch on it as one button.
- #4: the comment form drawn as the demo draws it, and the Website field, the remember box and the privacy line added to the demo.
- #5: three footer menus, each with its own heading.
- The Ingenuary mark as the default favicon, already in the repository.
- **The parity pass (done 18/12/2026):** about 45 parts measured in the theme and the demo at three widths, and eight kinds of page compared side by side on a phone and a computer. Fixed with it: the subcategory buttons, where a page's text sits, the "at a glance" box, medium tile titles on phones, and the "not found" button. What is left is #8 and #9.

### 0.2.1: numbers shown twice, and the reading time (released 23/12/2026)

- #10: a typed number followed only by a space is taken off when the list starts at 1 and more than half its items are numbered. Any other number stays, such as a year or "4 Runner".
- #7: no reading time on tiles or articles, in the theme and the demo.

### 0.3.0: places for display ads (built, waiting for the owner's yes to release)

Built 23/12/2026: A, C on the front page, E and G, as the regions `ad-top`, `ad-wall`, `ad-beside` and `ad-bottom`. Decided while building:

- **No ads where there is nothing to read:** "not found", errors, password pages and the reply form. Ad networks commonly forbid ads on such pages. The demo's "not found" page has none either.
- **The front page tile adds a tile and leaves no story out.** It takes the first place wide enough for a 300-pixel ad after the first two rows.
- **Beside the article starts at 1081 pixels,** and only where the article has a contents list. The column is wider while an ad is in it, as in the demo.

Ingenuary will earn from display ads, and Livery was designed without them. Ad Placr places ads only inside an article's text, by paragraph or heading; everything outside the text is the theme's to give or the ad network's to take. The demo drew a few grey boxes, but nobody planned where an ad network's ads go.

The places work with any network, whichever approves the site (ad.plus or Ezoic are the likely ones): standard ad sizes, each place a region that takes a network's code or a plugin's card, and nothing in the theme tied to one network. A network that places its own ads simply leaves the empty regions alone.

1. **A demo of the places, in new files** (`Demo/ingeuary/ingenuary-livery-ads/`), Livery with every place filled by a labelled box of its real size, on phones and computers. Nothing is built in the theme until the owner has seen it and chosen.
2. **Then the theme:** each chosen place as a region with its size and the narrowest screen it shows on, under *Ad placements* in Content › Regions, holding its space before the ad arrives so the page doesn't jump, and labelled "Advertisement" in small upright letters beside it. The demo changes with it, so the two stay the same.

The ad places now live in the main demo, `Demo/ingeuary/ingenuary-livery.html`: the chosen ones are on, the others are under Try it out, ticked off. (`ingenuary-livery-ads.html` was where they were first tried.) The owner's decisions so far:

- **The word "Advertisement" is small and stands upright beside each ad,** not above it, so it adds no height (18/12/2026).
- **The top ad (A) sits above the bar, not under it,** on every page. It scrolls away and the bar stays at the top. Under the bar, the menus' dropdowns would cover it (18/12/2026).
- **Front page: the top ad (A), one tile in the wall in place of a story (C), and above the footer (G).** A full-width band between rows of tiles (B) felt forced there, and is out (18/12/2026).
- **Beside the article (E): chosen.** Under the contents list on computers, 300 × 250, or 300 × 600 where the screen is tall enough to show it with the list (18/12/2026).
- **Tiles that stand in for a story are the kind of place that fits.** Two more are in the demo to try: a tile on category pages (C), and a tile beside *Read next* at the end of an article (I).
- Still to decide: the tiles on category pages and beside Read next (C there, I), the band after the lead story on category pages (B), inside the article (D, Ad Placr's), after the article (F), and the bar stuck to the foot of phones (H).

### 0.4.0: the groundwork

Nothing a reader sees changes. This makes Livery safe to keep changing.

- `AGENTS.md` and `CLAUDE.md`: what Livery is, the rules below, how to build, check and release it.
- `FINDINGS.md`: each Teme gap Livery met, its issue, and what Livery does until it is fixed. It starts with the three above.
- **Checks on balafama:** balafama is where every workshop theme and plugin is tried, with its real content, menus and plugins. The browser checks from the first versions go in `tests/browser/`, so anyone can run them against balafama.
- **A GitHub workflow** (`.github/workflows/`): on every push it runs `node build.mjs`, fails when the built files differ from those committed, and checks the stylesheet and script against Teme's budgets (15 KB and 20 KB compressed); on a version tag it checks that `teme-theme.json`, `CHANGELOG.md` and the tag name the same version, and makes the GitHub release from that version's changelog heading. Teme's full theme check and the visual checks still run on balafama.
- **No Pest test suite.** Teme's testing kit empties the database it runs on, so it can never run on balafama; it would need a second copy of Teme, which this workshop doesn't keep.
- **Parity with the demo.** The demo (`Demo/ingeuary/ingenuary-livery.html`) is the design the owner approved, so the theme must match it wherever nobody chose otherwise. A check opens the same kinds of page in both, at phone, tablet and computer widths, and compares the measured font sizes, line heights, weights, widths, spacing and colours of the same parts: the bar, the tiles, the article's title, intro, byline, text, headings, notes and tables, the contents list, comments and the footer. Every difference is either fixed or listed under *Deliberate differences* below, with the reason and the owner's yes.

### 0.5.0: setting up on ingenuary.com, and what that shows

- Choose the menus and the category paints on ingenuary.com, from the README's steps.
- Read the site on a phone and a computer, light and dark, and file what is wrong.
- Fix what that finds.

### 0.6.0: photo colours

When Teme gives a template a picture's colour (teme#1215), mix each story's paint from its photo in `views/partials/paint.blade.php`, keeping the category paint for a picture whose colour Teme doesn't know. Until then this step waits, and 0.7.0 may go first.

### 0.7.0: the front page's extra tiles

The tiles the demo had and 0.1 left out, each as a card an editor places in the *Front page, under the wall* region:

- a big number with its sentence, linking to its story;
- a quick answer: a question and a short reply;
- a moving diagram, if Teme lets a theme's card carry the little script it needs. Check that before starting.

### Later, as projects of their own

- **Gadgets:** the starting grid and the device pages need device records. Those come from rebuilding the IDB plugin for Teme, which is its own project. Livery then draws its records.
- **Teme's directory:** listing Livery so any Teme site can find it under Add theme. Needs icon and screenshots, and passing the directory's checks.

## The Krafty Sprouts Media line

Chosen 18/12/2026 from a separate demo (`Demo/ingeuary/ingenuary-livery-network.html`) and moved into the main demo. A thin line on top of the bar: "A Krafty Sprouts Media publication", opening the list of sister sites, and the light and dark switch on its other side. The sister sites stay in the footer too, by the owner's choice. In the theme from 0.2.0 (#6).

## Other languages

Ingenuary is planned to be published in more languages. Teme handles the languages themselves: each page's language and direction, the links between versions, and a language switcher an editor adds to any menu, which Livery's menus draw with nothing more.

What Livery has to do:

- **Fonts.** Anybody, the titles' face, covers Latin-script languages and Vietnamese. STIX Two Text, the reading face, also covers Greek and Cyrillic. Livery ships only their Latin and Latin Extended files today, so Vietnamese, and the dotted letters of Yoruba and Igbo (ẹ, ọ), fall back to another face. Adding the Vietnamese files fixes that. No subset covers Arabic, Hebrew, Devanagari, Chinese, Japanese or Korean: those need a face of their own for each script, chosen by the page's language, and the title-fitting (`--wd`), which works by stretching Anybody, does nothing for them.
- **Right-to-left.** Arabic or Hebrew would need a pass over the stylesheet: its seams lean one way, the list numbers hang to the left, and some rules use left and right rather than start and end.
- **Words.** Every word Livery writes goes through Teme's translator; each language needs a `lang/xx.json` in the theme.
- **The demo** gets a page in each new script, to be checked like any other.

**The languages, chosen by the owner (18/12/2026):** Spanish, German, Brazilian Portuguese, Italian and French. All five use the Latin script, so Livery's fonts cover them as they are; none needs right-to-left. The research behind the choice is `Demo/ingeuary/reports/Languages for Ingenuary.md`. The suggestion was to add them one or two at a time, Spanish and German first, so every translation is checked before it goes live.

What this means for Livery when the first one starts: a `lang/xx.json` for each of the five; the language switcher in a menu; a check of each kind of page in the longest of them, German and French, whose text runs 15 to 35% longer than English, so buttons, the bar and the tiles must still fit; and a page of each language in the demo.

## Logo and favicon

Adopted 18/12/2026, from the Livery demo: two bars, white and orange (#ff7a2f), on near-black (#10131a), beside the name in Anybody, wide and heavy. The bars were redrawn to lean at the theme's own angle, 11 degrees; the demo's leaned at 17.

- `public/brand/` in the theme: `icon.svg`, the theme's default favicon (`site_icon`), and the icon and logo files as PNG.
- `Demo/ingeuary/ingenuary-brand/`, with its own `index.html` to view them: the same files, profile pictures, and covers for X, Facebook, LinkedIn and YouTube. The covers' backgrounds were made with fal; the mark and name on them are drawn exactly, never generated.
- Livery draws the name as text in the bar. A logo picture is only for places outside the site.

## Deliberate differences from the demo

Only changes the owner asked for, or agreed to, belong here. Anything else that differs is a bug.

| What | Demo | Theme | Why |
|---|---|---|---|
| Colours | Mixed from each photo | From the category, until teme#1215 | Teme can't give a template a picture's colour yet |
| Gadgets section and starting grid | Shown | Not yet | Needs IDB rebuilt for Teme |
| Big number, quick answer and diagram tiles | On the wall | Not yet | Planned for 0.7.0 |
| A few words about each sister site | Always shown | Only when added after a bar in the link's label | Teme's menu links have no description |
| The comment form's website field and privacy line | Always shown | As the site's comment settings say | They are Teme's settings |

## How we work

The rules come from `../../AGENTS.md`, the workshop's, and from Teme's handbook in `balafama/docs/guides/developers/`. In short:

1. **Only this folder.** Never edit Teme or another workshop package. Never edit balafama's `.env` unless the owner asks.
2. **Only what Teme gives a theme:** the view data and `<x-teme::…>` components in `docs/reference/theme.md`, never Teme's own classes. No Tailwind, no Alpine, no other libraries.
3. **A gap or a bug in Teme goes on Teme's issue list**, and into `FINDINGS.md`. It is never worked around without saying so.
4. **A bug in Livery goes on this repository's issues** before it is fixed, so each fix has a record.
5. **Every change but documentation is a new version**, with its heading in `CHANGELOG.md`, dated dd/MM/yyyy.
6. **Never run tests on balafama.** Never run `migrate:fresh`, `db:wipe` or the like there.
7. **Push freely, release only on the owner's yes** (the owner's standing rule, 18/12/2026). Ordinary commits, such as notes, the plan and unreleased work, are pushed to GitHub without asking. A release, which is a tag and a GitHub release, waits for the owner's yes, because a tag is what a site installs.

## How a version is made

1. The issue exists, or this file names the step.
2. Change the sources: `assets/css/theme.css`, `assets/js/theme.js`, `views/`. Keep the CSS laid out one setting a line; `.oxfmtrc.json` holds the formatter's settings.
3. Run `node build.mjs`.
4. Check it:
   - `php artisan teme:theme:check livery` in `balafama/` passes, within the size budgets;
   - the browser checks pass on balafama, once 0.4.0 has them;
   - read the changed pages on a phone and a computer, light and dark, with real content;
   - the parity check finds no difference that isn't listed under *Deliberate differences*. A change the owner asks for goes in the theme and the demo together, or into that list.
5. Raise `version` in `teme-theme.json`, add its `CHANGELOG.md` heading, and update this file.
6. Commit here, with a Conventional Commits message.
7. Push the commits. Then ask the owner. On their yes: tag `vX.Y.Z`, publish the GitHub release, and check that it installs from the repository.
8. On ingenuary.com: Themes, then Livery's ⋯ menu, then **Update…**, with the version left empty.

## Menus on ingenuary.com

A menu and the categories are separate things. Categories decide where an article lives and its address; a menu is a list of links the owner builds under Content › Navigation. Livery draws whatever menu is chosen for each of its places, and never changes a category or an article. What goes in the menus is the owner's choice; this is a starting point.

- **Header:** the top-level categories, Vehicles, Tech and Science, each with its subcategories under it, and Latest. Ingenuary's categories today: Vehicles (Aircraft, Bikes, Cars, Trains, Trucks, Watercraft); Tech (AI & Machine Learning, Apps & Software, Gadgets, Mobile, Social Media, Tools & Machinery); Science (Energy, Space); and Features.
- **Footer:** three menus, one per column, from 0.2.0: *About* with About, Our writers, Contact and Advertise; *The small print* with Editorial policy, Affiliate disclosure, Privacy and Terms of use; *More from Krafty Sprouts Media* with the sister sites. Each page has to exist first.
- **Follow icons:** the site's social pages and its feed.

## Gadgets and the device database

In the demo, Gadgets was a section of its own built on device records. On Ingenuary, Gadgets is a category under Tech, holding articles, and Inquiral has the same at `/tech/gadgets/`. That stays as it is. The device database, rebuilt from IDB, would be its own kind of content with its own address, such as `/devices/`, listing specs, and Livery would draw its pages. Nothing moves out of the Gadgets category.
