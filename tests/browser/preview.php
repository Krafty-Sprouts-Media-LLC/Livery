<?php

// balafama wearing Livery, for the browser checks: tests/browser/run.mjs starts it. Read-only and GET only: the active
// theme, the menus and the ads are set in this process's memory, never saved, and the page cache is off.
$root = getenv('TEME_ROOT') ?: throw new RuntimeException('Start it with tests/browser/run.mjs.');
$theme = dirname(__DIR__, 2);
$path = rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH));
if ($_SERVER['REQUEST_METHOD'] !== 'GET' || str_contains($path, '..')) {
    http_response_code(405);

    return;
}
$file = str_starts_with($path, '/themes/livery/') ? $theme.'/public/'.substr($path, 15) : $root.'/public'.$path;
if ($path !== '/' && is_file($file) && ! str_ends_with($file, '.php')) {
    $types = ['css' => 'text/css', 'js' => 'text/javascript', 'woff2' => 'font/woff2', 'webp' => 'image/webp', 'svg' => 'image/svg+xml', 'png' => 'image/png', 'jpg' => 'image/jpeg'];
    header('Content-Type: '.($types[pathinfo($file, PATHINFO_EXTENSION)] ?? 'application/octet-stream'));
    readfile($file);

    return;
}
foreach (['TEME_THEME_PATHS' => $theme, 'PAGE_CACHE_ENABLED' => 'false', 'APP_URL' => 'http://'.$_SERVER['HTTP_HOST']] as $key => $value) {
    putenv("$key=$value");
    $_ENV[$key] = $_SERVER[$key] = $value;
}
chdir($root.'/public');
$_SERVER['SCRIPT_NAME'] = '/index.php';
$_SERVER['SCRIPT_FILENAME'] = $root.'/public/index.php';
define('LARAVEL_START', microtime(true));
require $root.'/vendor/autoload.php';
$app = require $root.'/bootstrap/app.php';
$app->booted(function ($app): void {
    $app->resolving(App\Domain\Themes\ActiveTheme::class, function ($active) use ($app): void {
        $livery = $app->make(App\Domain\Themes\ThemeRegistry::class)->find('livery');
        (fn () => [$this->read, $this->theme] = [true, $livery])->call($active);
        (fn () => $this->point())->call($active);
    });
    // Made-up subcategories, on a tag page asked for with ?topics.
    Illuminate\Support\Facades\View::composer('theme::templates.archive', function ($view): void {
        if (! isset($_GET['topics'])) { return; }
        $page = $view->getData()['page'];
        $copy = function (object $o, array $new): object { $v = array_merge((fn () => get_object_vars($this))->call($o), $new); $r = new ReflectionClass($o); return $r->newInstanceArgs(array_map(fn ($p) => $v[$p->getName()], $r->getConstructor()->getParameters())); };
        $t = fn ($n) => new App\Domain\Site\ViewModels\TermLink($n, '/x/', 'category');
        $new = $_GET['topics'] === 'up' ? ['parent' => $t('Vehicles')] : ['children' => array_map($t, ['Aircraft', 'Bikes', 'Cars', 'Trains', 'Trucks', 'Watercraft'])];
        $view->with('page', $copy($page, ['subject' => $copy($page->subject, $new)]));
    });
    // Made-up authors, on an article or an author's page asked for with ?author: full has everything filled in, and bio
    // only a bio. An article asked for with full has both.
    $author = function (string $which): object {
        $full = $which === 'full';
        $link = fn (string $name, ?string $network, string $to) => new App\Domain\Site\ViewModels\ProfileLink($name, $to, $network);

        return (object) [
            'name' => $full ? 'Author’s Name' : 'Second Author', 'url' => '/author/deborah/',
            'bio' => 'A few sentences the author wrote about themselves: what they did before, what they like to take apart, and why they write about it.',
            'picture' => $full ? ['url' => '/themes/livery/brand/icon-512.png', 'alt' => ''] : null,
            'role' => $full ? 'Senior writer' : null, 'coverage' => $full ? 'Cars, ships and how machines work' : null,
            'links' => $full ? [$link('X', 'x', 'https://x.com/example'), $link('LinkedIn', 'linkedin', 'https://www.linkedin.com/in/example'), $link('My own site', null, 'https://example.com/')] : [],
        ];
    };
    Illuminate\Support\Facades\View::composer(['theme::templates.single', 'theme::templates.archive'], function ($view) use ($author): void {
        $which = $_GET['author'] ?? null;
        if ($which === null) { return; }
        $page = $view->getData()['page'];
        $copy = function (object $o, array $new): object { $v = array_merge((fn () => get_object_vars($this))->call($o), $new); $r = new ReflectionClass($o); return $r->newInstanceArgs(array_map(fn ($p) => $v[$p->getName()], $r->getConstructor()->getParameters())); };
        if ($view->name() === 'theme::templates.single') {
            $view->with('page', $copy($page, ['authors' => $which === 'full' ? [$author('full'), $author('bio')] : [$author('bio')]]));

            return;
        }
        $a = $author($which);
        $view->with('page', (object) array_merge(get_object_vars($page), ['subject' => (object) ['kind' => 'author', 'title' => $a->name, 'url' => $a->url, 'description' => $a->bio, 'picture' => $a->picture, 'role' => $a->role, 'coverage' => $a->coverage, 'links' => $a->links]]));
    });
    // Made-up words for an article's photo, asked for with ?photo=credit or ?photo=caption.
    Illuminate\Support\Facades\View::composer('theme::templates.single', function ($view): void {
        if (! isset($_GET['photo'])) { return; }
        $copy = function (object $o, array $new): object { $v = array_merge((fn () => get_object_vars($this))->call($o), $new); $r = new ReflectionClass($o); return $r->newInstanceArgs(array_map(fn ($p) => $v[$p->getName()], $r->getConstructor()->getParameters())); };
        $page = $view->getData()['page'];
        $view->with('page', $copy($page, ['lead' => $copy($page->lead, ['credit' => 'Photo by Photographer’s Name', 'caption' => $_GET['photo'] === 'caption' ? 'A plug-in hybrid SUV parked in a covered garage. Heavier models often do better in crash tests than their size suggests.' : null])]));
    });
    // Made-up ads in the four places, on a page asked for with ?ads; ?ads=wall fills that one alone. In memory only.
    Illuminate\Support\Facades\View::creator('theme::*', function () use ($app): void {
        if (! isset($_GET['ads'])) { return; }
        $made = [];
        foreach (['ad-top' => ['970x90', '320x100', null], 'ad-wall' => ['300x250', '300x250', null], 'ad-beside' => ['300x250', '300x250', 1081], 'ad-bottom' => ['970x250', '300x250', null]] as $slug => [$wide, $phone, $min]) {
            if ($_GET['ads'] !== '1' && $slug !== 'ad-'.$_GET['ads']) { continue; }
            $made[$slug] = ['html' => '<a class="fake" href="https://example.com/">'.$slug.'</a>', 'before' => '', 'after' => '', 'start' => '', 'end' => '', 'undeclared' => false, 'minWidth' => $min];
        }
        (fn () => $this->drawn = $made + $this->drawn)->call($app->make(App\Domain\Regions\Regions::class));
    });
    // Made-up tiles on the front page, asked for with ?tiles, drawn by core from what an editor would have saved. In memory only.
    $filling = false;
    Illuminate\Support\Facades\View::creator('theme::templates.latest', function () use ($app, &$filling): void {
        if (! isset($_GET['tiles']) || $filling) { return; }
        $filling = true;
        $node = $app->make(App\Domain\Cards\Theme\ThemeCardNode::class);
        $context = new App\Domain\Cards\RenderContext($app->make(App\Domain\Cards\LinkResolver::class));
        $story = ['title' => 'Why airplane wings bend', 'address' => 'hemiplegia/'];
        $html = '';
        foreach (['number' => ['number' => '7.6', 'unit' => 'm', 'sentence' => 'is how far Boeing bent a 787 wingtip upward in its load test.'] + $story, 'answer' => ['question' => 'Why not give a turbine four blades?', 'answer' => 'A fourth blade adds cost and weight for decades and catches only a little more energy.'], 'diagram' => $story, 'diagram ' => ['diagram' => 'nose', 'paint' => 'teal'] + $story] as $card => $values) {
            $attrs = ['id' => str_repeat('0', 26), 'card' => 'livery:'.trim($card), 'values' => $values];
            $node->validate($attrs);
            $html .= $node->renderHtml($attrs, $context);
        }
        (fn () => $this->drawn = ['wall-tiles' => ['html' => $html, 'before' => '', 'after' => '', 'start' => '', 'end' => '', 'undeclared' => false, 'minWidth' => null]] + $this->drawn)->call($app->make(App\Domain\Regions\Regions::class));
    });
    // The theme's words in another language, on a page asked for with ?words=de. The article stays as it was written.
    Illuminate\Support\Facades\View::creator('theme::*', function () use ($app): void {
        if (preg_match('/^(es|de|pt_BR|it|fr)$/', $_GET['words'] ?? '') === 1) { $app->setLocale($_GET['words']); }
    });
    // Made-up menus, set in memory before a page is drawn.
    Illuminate\Support\Facades\View::creator('theme::*', function () use ($app): void {
        $link = fn (string $l, string $u, array $c = [], ?string $n = null): array => ['label' => $l, 'url' => $u, 'current' => $u === '/tag/stroke/', 'opensNewTab' => $n !== null, 'heading' => false, 'network' => $n, 'children' => $c];
        $head = fn (string $l, array $c): array => ['label' => $l, 'url' => null, 'current' => false, 'opensNewTab' => false, 'heading' => true, 'network' => null, 'children' => $c];
        $slots = [
            'primary' => ['label' => 'Header', 'tree' => [$link('Tech', '/a/', [$link('Gadgets', '/a/g/'), $link('Apps & Software', '/a/s/')]), $link('Vehicles', '/tag/stroke/'), $link('Science', '/c/'), $head('More', [$link('Tools & Machinery', '/d/'), $link('Latest', '/e/')])]],
            'network' => ['label' => 'n', 'tree' => [$link('Animal of Things | Animals', 'https://example.com/1', [], 'none'), $link('Homequirer | Homes', 'https://example.com/2', [], 'none'), $link('Inquiral | Films, shows and games', 'https://example.com/3', [], 'none'), $link('The Quirer', 'https://example.com/4', [], 'none'), $link('The Verbalia', 'https://example.com/5', [], 'none'), $link('Bingegy', 'https://example.com/6', [], 'none')]],
            'footer-1' => ['label' => '1', 'tree' => [$link('About Ingenuary', '/about/'), $link('Our writers', '/w/'), $link('How we measure', '/h/'), $link('Contact', '/co/'), $link('Advertise', '/ad/')]],
            'footer-2' => ['label' => '2', 'tree' => [$link('Editorial policy', '/ed/'), $link('Affiliate disclosure', '/af/'), $link('Privacy', '/p/'), $link('Terms of use', '/t/')]],
            'footer-3' => ['label' => '3', 'tree' => [$link('Animal of Things | Animals', 'https://example.com/1'), $link('Homequirer', 'https://example.com/2'), $link('Inquiral', 'https://example.com/3'), $link('The Quirer', 'https://example.com/4'), $link('The Verbalia', 'https://example.com/5'), $link('Bingegy', 'https://example.com/6')]],
            'social' => ['label' => 'Follow icons', 'tree' => [$link('Facebook', 'https://example.com/f', [], 'facebook'), $link('X', 'https://example.com/x', [], 'x'), $link('Instagram', 'https://example.com/i', [], 'instagram'), $link('YouTube', 'https://example.com/y', [], 'youtube'), $link('LinkedIn', 'https://example.com/l', [], 'linkedin'), $link('RSS feed', '/feed/', [], 'rss')]],
        ];
        if (($_GET['follow'] ?? '') === 'settings') { $slots['social']['tree'] = []; }
        (fn () => $this->slots ??= $slots)->call($app->make(App\Domain\Menus\SlotMenus::class));
    });
    // Made-up social links in Settings › General, and no menu for them, on a page asked for with ?follow=settings.
    if (($_GET['follow'] ?? '') === 'settings') {
        $app->when(App\Domain\Site\SocialLinks::class)->needs(Teme\Contracts\Settings\SettingsReader::class)->give(fn () => new class implements Teme\Contracts\Settings\SettingsReader
        {
            public function group(string $group): array { return []; }

            public function get(string $group, string $key): mixed
            {
                return [['url' => 'https://www.facebook.com/example', 'name' => ''], ['url' => 'https://www.pinterest.com/example', 'name' => ''], ['url' => 'https://forum.example.com/', 'name' => 'Our forum']];
            }

            public function string(string $group, string $key): string { return ''; }

            public function int(string $group, string $key): int { return 0; }

            public function bool(string $group, string $key): bool { return false; }

            public function stringList(string $group, string $key): array { return []; }
        });
    }
});
$app->handleRequest(Illuminate\Http\Request::capture());
