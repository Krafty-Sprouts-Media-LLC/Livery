# Findings: Teme's gaps

What Livery needed from Teme and didn't find, and what it does until that changes. When one closes, change the theme, then move its row to *Settled*.

## Open

Checked against Teme 4.12.2 on 29/12/2026.

| Issue | What | What Livery does meanwhile | Where |
|---|---|---|---|
| [teme#1943](https://github.com/temecms/teme/issues/1943) | An article's finished text comes only as one string | Finds notes and numbered headings with search patterns, behind a guard | `views/templates/single.blade.php` |
| [teme#1950](https://github.com/temecms/teme/issues/1950) | A picture's width and height aren't given | Draws it first and reads them from the `<img>` | `views/templates/single.blade.php` |
| [teme#1955](https://github.com/temecms/teme/issues/1955) | A category doesn't say what it is under | Guesses from its address | `views/partials/paint.blade.php` |
| [teme#1957](https://github.com/temecms/teme/issues/1957) | A theme's settings can't repeat | Five pairs of category and paint | `teme-theme.json` |
| [teme#1963](https://github.com/temecms/teme/issues/1963) | A category has no colour of its own | The same five pairs | `teme-theme.json` |
| [teme#1952](https://github.com/temecms/teme/issues/1952) | A region's cards come in one piece | The tiles share a row of their own | `views/partials/wall.blade.php` |
| [teme#1973](https://github.com/temecms/teme/issues/1973) | `@regionHasContent` is no value | Sets a variable inside it | `views/templates/single.blade.php` |
| [teme#1954](https://github.com/temecms/teme/issues/1954) | A theme's card can't name its regions | Nothing: the tiles are offered in every region |  |
| [teme#1965](https://github.com/temecms/teme/issues/1965) | A region has one size, and its space isn't held | Sizes for each width, and the space, in the stylesheet | `assets/css/theme.css` |
| [teme#1959](https://github.com/temecms/teme/issues/1959) | The scheme switch is always three buttons | Hides two, and moves the focus by script | `assets/css/theme.css`, `assets/js/theme.js` |
| [teme#1960](https://github.com/temecms/teme/issues/1960) | A manifest's font has no width range | Writes every `@font-face` itself | `assets/css/theme.css` |
| [teme#1969](https://github.com/temecms/teme/issues/1969) | Always up to seven page links | Works the short set out in Blade | `views/partials/pagination.blade.php` |
| [teme#1971](https://github.com/temecms/teme/issues/1971) | No component draws a field | Copies the default theme's list | `views/partials/field-list.blade.php` |
| [teme#1974](https://github.com/temecms/teme/issues/1974) | No component or guide for the comment thread | Copies the default theme's three views, hooks and all | `views/partials/comment*.blade.php` |
| [teme#1964](https://github.com/temecms/teme/issues/1964) | Common words are translated in the default theme only | Copies 25 of its 55 words from there | `lang/` |
| [teme#1940](https://github.com/temecms/teme/issues/1940) | A theme's own text settings have one value for every language | Translates the footer headings only while they are Livery's own | `views/partials/columns.blade.php` |
| [teme#1946](https://github.com/temecms/teme/issues/1946) | The publisher's name in Settings isn't given to themes | A Publisher setting of its own | `views/partials/network.blade.php` |
| [teme#1968](https://github.com/temecms/teme/issues/1968) | Nothing joins writers' names by language | Commas and the word "and" | `views/templates/single.blade.php` |
| [teme#1970](https://github.com/temecms/teme/issues/1970) | No short way to write a number by language | Laravel's `Number::format` with the locale, each time | `views/partials/comments.blade.php` |
| [teme#1956](https://github.com/temecms/teme/issues/1956) | No way to preview a theme without changing the site | A preview that reaches into Teme's classes; it never ships | `tests/browser/preview.php` |
| [teme#1414](https://github.com/temecms/teme/issues/1414) | A subcategory's page isn't given its siblings | Shows only the way back up | `views/templates/archive.blade.php` |
| [teme#1444](https://github.com/temecms/teme/issues/1444) | After an update, saved pages can still ask for the old stylesheet, which is gone | The README says to clear the page cache after each update |  |
| [teme#1446](https://github.com/temecms/teme/issues/1446) | The admin never shows the site's own icon | Nothing |  |

## Closed in Teme, Livery still to follow ([#17](https://github.com/Krafty-Sprouts-Media-LLC/Livery/issues/17))

| Issue | What Teme gives now | What Livery still does |
|---|---|---|
| [teme#1215](https://github.com/temecms/teme/issues/1215) | Every image has its main `colour` | Paints each story by its category |
| [teme#1312](https://github.com/temecms/teme/issues/1312) | A menu item has a `description` | Reads it from the label, after a bar |
| [teme#1409](https://github.com/temecms/teme/issues/1409) | A card can ask for a story (`content`) | Asks for its title and address as text |
| [teme#1345](https://github.com/temecms/teme/issues/1345) | `$site->social`, with each network's icon | Its own menu place and its own drawings |
| [teme#1218](https://github.com/temecms/teme/issues/1218) | A theme in a folder can load its own PHP | Works lists and walls out in Blade |

## Settled

- [teme#1217](https://github.com/temecms/teme/issues/1217): an item can no longer be published without a title.

## Good to know

- **Core folds a menu's headings on load.** A menu whose headings must stay open can't use `<x-teme::navigation>`; the footer draws its own lists.
- **`requires.teme` is met by Teme's version or the plugin kit's** (from Teme 2.0). `>=1.23.0 <2.0` therefore still works on Teme 2.x, whose kit is 1.x.
- **A region with `minWidth` is fetched by core's script,** so it is empty with no script, and its space has to be held by the theme.
- **There is no way to preview a theme with made-up menus or ads.** `tests/browser/preview.php` sets them in memory through Teme's own classes, so a Teme update may break it. It never ships.
- **Teme's test kit empties the database it runs on,** so Livery has none of those tests.
