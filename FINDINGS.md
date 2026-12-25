# Findings: Teme's gaps

What Livery needed from Teme and didn't find, and what it does until that changes. When one closes, change the theme, then move its row to *Settled*.

## Open

| Issue | What | What Livery does meanwhile | Where |
|---|---|---|---|
| [teme#1215](https://github.com/temecms/teme/issues/1215) | A template can't know a picture's main colour | Paints each story by its category | `views/partials/paint.blade.php` |
| [teme#1217](https://github.com/temecms/teme/issues/1217) | An item can be published with an empty title | Nothing: a title is Teme's to require (the owner's call) | |
| [teme#1218](https://github.com/temecms/teme/issues/1218) | A theme in a folder can't load its own PHP | Works lists and walls out in Blade | `views/templates/single.blade.php`, `views/partials/wall.blade.php` |
| [teme#1312](https://github.com/temecms/teme/issues/1312) | A menu link has no short description | Reads it from the label, after a bar: `Inquiral \| Films, shows and games` | `views/partials/network.blade.php`, `columns.blade.php` |
| [teme#1409](https://github.com/temecms/teme/issues/1409) | A theme's card can't ask for a story | Asks for the story's title and address as text | `views/cards/own/`, `views/partials/story-link.blade.php` |
| [teme#1444](https://github.com/temecms/teme/issues/1444) | After an update, saved pages can still ask for the old stylesheet, which is gone | The README says to clear the page cache after each update | |

## Good to know

- **Core folds a menu's headings on load.** A menu whose headings must stay open can't use `<x-teme::navigation>`; the footer draws its own lists.
- **`requires.teme` is met by Teme's version or the plugin kit's** (from Teme 2.0). `>=1.23.0 <2.0` therefore still works on Teme 2.x, whose kit is 1.x.
- **A region with `minWidth` is fetched by core's script,** so it is empty with no script, and its space has to be held by the theme.
- **There is no way to preview a theme with made-up menus or ads.** `tests/browser/preview.php` sets them in memory through Teme's own classes, so a Teme update may break it. It never ships.
- **Teme's test kit empties the database it runs on,** so Livery has none of those tests.
