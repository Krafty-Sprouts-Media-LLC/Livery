# Livery: the plan

Where Livery stands, what comes next and in what order, and how each version is made and checked. Change this file whenever the plan changes; the version headings in `CHANGELOG.md` record what was actually done.

Last updated: 02/01/2027.

## Where it stands

- **Live on ingenuary.com:** version 0.6.0, installed from this repository. 0.8.0 is the newest release and waits to be installed there.
- **Not set up there yet:** only the header menu is chosen, and no category has a paint of its own.

## Open issues

### In Livery

| Issue | What | Planned for |
|---|---|---|
| [#17](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/17) | Use what Teme 4 gives: photo colours, menu descriptions, picking a story | Next to build |
| [#8](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/8) | The demo's Latest page, stories grouped by day, isn't in the theme | To decide |
| [#9](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/9) | Small differences: the Share button's icon and words, and what "not found" says | To decide |

In Teme: see `FINDINGS.md`.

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

### 0.3.0: places for display ads (released 24/12/2026)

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

### 0.3.1: unusual markup left alone (released 24/12/2026)

- #12: Vervain's guard around everything Livery reads and restyles in an article. An article with anything oddly written in it is shown as Teme gave it, and is not drawn as a list, so its contents match its headings.
- Compared on all 6,636 published articles on balafama, before and after: every one comes out byte for byte the same.

### 0.4.0: the groundwork (done 23/12/2026)

Nothing a reader sees or a site installs changed, so it has no release of its own; it lies in the repository and stays out of the package.

- `AGENTS.md` and `CLAUDE.md`: how to change, check and release Livery. `FINDINGS.md`: Teme's gaps.
- `tests/browser/`: the checks used so far, for anyone to run on balafama, with the parity check against the demo.
- `tests/logic/`: which headings make a list, and how a wall is laid out, checked with PHP alone.
- `.github/workflows/checks.yml`: on every push, the built files, the version, the budgets and the logic. On a version tag, it publishes the release.
- The parity check found its first bug on its first run, and 0.3.0 fixes it: headings inside an article were never cut to fit ([#11](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/11)).
- No Pest tests: Teme's kit empties the database it runs on, and this workshop keeps no second copy of Teme.

### 0.5.0: the front page's extra tiles (released 24/12/2026)

- [#13](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/13): a big number with its sentence, a quick answer, and a diagram a reader can move, each a card an editor adds. It was planned as 0.7.0 and went first; the two after it moved up by one.
- They stand among the stories, after the first six, as in the demo, in a region of their own: `wall-tiles`. The plan had said under the wall. They share one row there; the demo has its number beside the lead story.
- Two diagrams, both from the demo. A new one needs a drawing and its sums, so it comes with a version of Livery.

### 0.6.0: five languages, and long web addresses (released 24/12/2026)

- [#15](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/15): a long web address no longer widens the page. Found by reading ingenuary.com's own pages at three sizes; nothing else was wrong there.
- [#14](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/14): Livery's own words in the five languages, the footer's headings and the labels of notes. German and French were checked on every kind of page. The translations were written with Livery and no native speaker has read them.
- The articles, menus and categories in each language are the site's own work, in Teme.

### 0.7.0: the page numbers (released 25/12/2026)

- [#16](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/16): slanted plates in the middle. Four designs were drawn in `Demo/ingeuary/ingenuary-livery-pages.html`; the owner chose A, the plates (25/12/2026). They are in the main demo too, under the front page and the sections.

### 0.7.1: the photo's credit (released 01/01/2027)

- [#18](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/18): five placements were drawn in `Demo/ingeuary/ingenuary-livery-credit.html`. The owner chose A, the photo's corner, for a credit alone, and B, right under the photo, when it is long. "Long" is any caption, or a credit over 60 letters. The main demo has both: the submarine story and the Toyota list.

### 0.8.0: follow icons from Settings, and the authors (released 02/01/2027)

- [#19](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/19): the follow icons are the social links from Settings › General, unless a menu is chosen for them.
- [#20](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/20): an author's picture, role, coverage and links, under articles and on their own page. Designs were drawn in `Demo/ingeuary/ingenuary-livery-author.html`; the owner chose A, a small version of the article's header, and E, the picture beside the name.
- Still to look at: a real writer's page on ingenuary.com.

### Not urgent: name developer kit 2 ([#21](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/21))

Teme 5, the newest Teme, brings developer kit 2. Livery names kit 1 in `requires.teme`, which Teme 5 accepts, so nothing is broken. The five changes in kit 2 (Teme's guide `docs/guides/developers/plugins/kit-2.md`) are about plugins, so the line in the manifest is all there is to change. To do with the next version that changes anything else: name both kits, begin the page's own ids with `livery-`, and take out the workarounds for the gaps Teme has closed since 29/12/2026 (`FINDINGS.md`).

### Next: setting up on ingenuary.com, and what that shows

- Choose the menus and the category paints on ingenuary.com, from the README's steps.
- Read the site on a phone and a computer, light and dark, and file what is wrong.
- Fix what that finds.

### Photo colours: Teme allows it since 24/12/2026 ([#17](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/17))

Teme now gives a template a picture's colour (teme#1215). Mix each story's paint from its photo in `views/partials/paint.blade.php`, keeping the category paint for a picture whose colour Teme doesn't know.

### Later, as projects of their own

- **Gadgets,** later (the owner, 24/12/2026): the starting grid and the device pages need device records. Those come from rebuilding the IDB plugin for Teme, which is its own project. Livery then draws its records.
- Listing Livery in Teme's directory is not needed (the owner, 24/12/2026).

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

Livery's part is done in 0.6.0: a `lang/xx.json` for each of the five, checked on each kind of page in German and French, whose words are the longest. When the first language starts, add the language switcher to a menu, and check its real pages.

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
| Big number, quick answer and diagram tiles | Set by hand at places on the wall | Together, after the first six stories | An editor adds any one to four of them |
| A few words about each sister site | Always shown | Only when added after a bar in the link's label | Teme's menu links have no description |
| The comment form's website field and privacy line | Always shown | As the site's comment settings say | They are Teme's settings |

How to work on Livery, check it and release it is in `AGENTS.md`.

## Menus on ingenuary.com

A menu and the categories are separate things. Categories decide where an article lives and its address; a menu is a list of links the owner builds under Content › Navigation. Livery draws whatever menu is chosen for each of its places, and never changes a category or an article. What goes in the menus is the owner's choice; this is a starting point.

- **Header:** the top-level categories, Vehicles, Tech and Science, each with its subcategories under it, and Latest. Ingenuary's categories today: Vehicles (Aircraft, Bikes, Cars, Trains, Trucks, Watercraft); Tech (AI & Machine Learning, Apps & Software, Gadgets, Mobile, Social Media, Tools & Machinery); Science (Energy, Space); and Features.
- **Footer:** three menus, one per column, from 0.2.0: *About* with About, Our writers, Contact and Advertise; *The small print* with Editorial policy, Affiliate disclosure, Privacy and Terms of use; *More from Krafty Sprouts Media* with the sister sites. Each page has to exist first.
- **Follow icons:** the site's social pages and its feed.

## Gadgets and the device database

In the demo, Gadgets was a section of its own built on device records. On Ingenuary, Gadgets is a category under Tech, holding articles, and Inquiral has the same at `/tech/gadgets/`. That stays as it is. The device database, rebuilt from IDB, would be its own kind of content with its own address, such as `/devices/`, listing specs, and Livery would draw its pages. Nothing moves out of the Gadgets category.
