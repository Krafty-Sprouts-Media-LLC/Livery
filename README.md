# Livery

A magazine theme for [Teme](https://github.com/temecms/teme). A livery is the paint scheme a car, a plane or a train wears; here every story wears a paint of its own.

It was designed for [Ingenuary](https://ingenuary.com/), a magazine about vehicles, tech, science and machinery, by [Krafty Sprouts Media](https://kraftysprouts.com). Any Teme site can use it.

- **The front page** is one edge-to-edge wall: the lead, the pinned posts, then the newest.
- **An article** opens with its title on the paint and its picture beside it. The paint runs on down the page as the contents list, which follows the reader.
- **Titles** are cut to fit: short ones are set wide, long ones close up before they shrink.
- It works with no JavaScript. The one small script only marks the part being read and lets a tile grow into its story.

## Set it up

1. Add the folder to `TEME_THEME_PATHS`, or install the package, then check it: `php artisan teme:theme:check livery`.
2. Choose it under **Themes**.
3. Under **Content › Navigation**, give its places a menu. Each is optional:
   - **Header**: your sections.
   - **Network line, above the bar**: your sister sites. To add a few words about a site, put them after a bar in its label, as in `Inquiral | Films, shows and games`.
   - **Footer column 1, 2 and 3**: a menu for each column. Small screens show them in the Menu too.
   - **Follow icons**: leave it empty to show the social links from **Settings › General**. A menu here is shown instead of them, for other links or another order.
4. Under **Settings › Design**, give your main categories a paint, under *Paint*. Any other category gets one by itself, and always the same one. The publisher's name on the line above the bar and the three footer headings are there too.

Languages: English, Spanish, German, Brazilian Portuguese, Italian and French. Each page shows Livery's words in its own language.

Regions, under **Content › Regions**: *Tiles among the front page's stories*, up to four of Livery's own cards, found in Add card: **Big number**, **Quick answer** and **Moving diagram**; *Front page, under the wall*; *After the article*; and *Footer, such as a newsletter*.

## After an update

Open **Tools › Page cache** and choose **Clear the page cache**, then look at the front page in a private window. Teme may otherwise serve pages it saved before the update, which look broken until they expire, up to an hour later. If a page still looks broken after clearing, it puts itself right within that hour.

## Ads

Four regions under **Content › Regions**, *Ad placements*, take an ad from any network. Each shows only while it holds something.

To fill one: open the region, add a **Custom HTML** card, paste the network's code for one ad, list the websites it loads from, and publish. Only administrators can add or change that card's code.

| Place | Size on computers | Size on phones |
|---|---|---|
| Above the bar, every page | 970 × 90 | 320 × 100 |
| A tile on the front page | 300 × 250 | 300 × 250 |
| Beside the article, under its contents list | 300 × 250, or up to 300 × 600 on screens 940 pixels tall or more | Not loaded |
| Above the footer, every page | 970 × 250 | 300 × 250 |

Choose the network's responsive units where it has them: a fixed 970-pixel ad is cut off at the sides on a phone or a tablet. The place beside the article needs an article with a contents list. Ads inside the text are a plugin's work, such as Ad Placr's.

## What it reads from the writing

Nothing needs marking up.

| In the article | What readers see |
|---|---|
| Headings numbered 1, 2, 3, with or without a full stop, or a title with a count such as "10 Cars Worth Collecting" and at least that many main headings | Numbered items and a list to jump from |
| A paragraph that starts with a bold label such as **Key Insight:**, **Pro Tip:**, **Key Points:** or **Note:** | A tinted note |
| Three or more main headings | The contents list |

If the guess about lists is ever wrong, add a select field to the type under **Settings › Types** with the handle `layout` and the choices *Automatic*, *List* and *Article*.

## Working on it

`assets/css/theme.css` and `assets/js/theme.js` are the sources. After a change, run `node build.mjs`, which needs no packages. It writes the small copies browsers fetch into `public/build`, and those are committed. The formatter's settings are in `.oxfmtrc.json`.

There is no Tailwind and no Alpine. Teme's page policy blocks Alpine's normal build, and one plain stylesheet is under half of Teme's size budget.

Photo colours: the paint comes from the category today. When Teme can tell a theme a picture's main colour ([temecms/teme#1215](https://github.com/temecms/teme/issues/1215)), `views/partials/paint.blade.php` is the one place to mix it.

## Licences

MIT. The fonts are Anybody and STIX Two Text, under the SIL Open Font License; their licences are in `public/fonts`.
