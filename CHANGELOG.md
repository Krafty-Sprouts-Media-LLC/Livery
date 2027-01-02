# Changelog

## 0.8.0 - not released yet

- The follow icons show the social links from Settings › General, with no menu needed. A menu chosen in the Follow icons place is still used first. On a Teme older than 3.1, only the menu works.
- The box about an author, under each article, is a small version of the article's header: their picture, role, bio, what they cover and their links, as they filled them in under *On your author page*. An author with no picture gets their initials, and anything left empty isn't shown.
- An author's own page shows their picture and what they cover too, and their links as icons. The picture is beside their name.
- On a Teme older than 5.0, the box has the picture and the bio only.

## 0.7.1 - 01/01/2027

- An article's photo credit stands with its photo: a credit alone on a small plate in the photo's corner, and a caption, or a very long credit, right under the photo. It used to be the first line of the text.
- On pages such as About, the picture's caption and credit show under it. They weren't shown before.

## 0.7.0 - 25/12/2026

- New page numbers under every listing, search and long comment threads: slanted plates in the middle of the page, the one you are on taller and in orange, with Previous and Next at the ends. On a phone they stay on one line.
- Readers who ask their device for less motion no longer see any colours fade.

## 0.6.0 - 24/12/2026

- A long web address written out in an article no longer makes the page scroll sideways on phones and tablets.
- Livery speaks Spanish, German, Brazilian Portuguese, Italian and French. A page in one of them has all of Livery's words in that language, and the footer's three headings too, unless you wrote your own.
- Notes are recognised by their usual labels in those languages, such as "Dica", "Hinweis" and "Point clé".

## 0.5.0 - 24/12/2026

- Up to four tiles of your own among the front page's stories, after the first six: a big number, a quick answer, and a diagram readers can move. Add them under Content › Regions, *Tiles among the front page's stories*. An empty place shows nothing.
- The moving diagram has two drawings so far: where a car's weight sits, and a train's nose in a tunnel.

## 0.3.1 - 24/12/2026

- Notes, numbered headings and the cut of a heading are drawn only from plainly written text. Anything unusual in an article, such as markup a plugin adds, is shown exactly as Teme gives it. Ordinary articles look the same as before.
- A code sample that opens with a label such as "Note:" is no longer taken for a note.

## 0.3.0 - 24/12/2026

- Four places for ads, under *Ad placements* in Content › Regions: above the bar, a tile on the front page, beside the article, and above the footer. They take any network's ad, hold its space before it arrives, and carry the word Advertisement. An empty place shows nothing.
- The place beside the article is for computers only. Phones and tablets never load it.
- Pages with nothing to read, such as "not found", errors, password pages and the reply form, carry no ads.
- The main headings inside an article are cut to fit, as titles are: short ones run wide, long ones close up, and very long ones are smaller.
- On tablets the walls have no holes, however many stories there are.

## 0.2.1 - 23/12/2026

- List articles no longer show each number twice when the writer typed it with no full stop, as in "1 Ford Mustang Bullitt". A number that belongs to a name, such as "4 Runner" or a year, stays.
- Headings numbered that way, 1, 2, 3, now make a list even when the title gives no count.
- The reading time is gone from tiles and articles.

## 0.2.0 - 18/12/2026

**Menus to choose again:** the Footer columns place is gone. Its one menu is now three, one for each column, under Content › Navigation.

Added:

- A line above the bar saying who publishes the site, which opens the list of its sister sites. The publisher's name is a setting and the sites are a menu.
- Three footer menus, each with its own heading, set under Settings › Design. A column of more than five links runs in two.
- A category's subcategories as buttons under its name, and the way back up from a subcategory.
- The Ingenuary mark as the default favicon: two bars leaning at the theme's own angle, white and orange. A site icon chosen under Settings › Design still wins. The logo and icon files are in `public/brand`.

Changed:

- One Light or Dark button, on the line above the bar, in place of Light, Dark and System. Until a reader presses it, the site follows their device.
- The comment form: shorter labels with their help inside them, and the name, email address and website on one line where there is room.
- Article text is 20px on phones, up from 19px, and about 22px on wide screens.

Fixed:

- On phones, the titles of medium length on tiles were smaller than the rest.
- A standing page's text lines up with its title instead of sitting in the middle.
- The "at a glance" box on list articles has room above it, and its lettering matches the titles.
- "Go to the home page" on the "not found" page was lettered in the reading face.

## 0.1.2 - 17/12/2026

- The footer columns are always open. Teme folds a menu's headings when a page loads, so before this readers saw the headings alone until they pressed one.
- Links in the footer menu that sit under no heading share a column of their own.
- A heading opened in the header stays open until it is pressed again.

## 0.1.1 - 17/12/2026

- Asks for Teme 1.23 or later. 0.1.0 said 1.20, but the search suggestions, the light and dark switch and the share button it uses arrived in 1.23.

## 0.1.0 - 17/12/2026

The first version.

- The front page wall, with the lead, the pinned posts and the newest, and no gaps however many there are.
- Articles with the title on their paint, the contents list down the side, and a line under the bar on small screens.
- List articles and labelled notes, found from the writing.
- Category, tag, author, date and type pages, search with suggestions, standing pages, comments, password pages, "not found" and error pages.
- Light and dark, eight paints, and a paint of your choice for up to five categories.
- Regions under the front page wall, after an article and in the footer.
