<?php

// The two pieces of reasoning in Livery's templates, run on their own: which headings are a list's items and what their
// names are (views/templates/single.blade.php), and how a wall is laid out (views/partials/wall.blade.php). It runs the
// templates' own code, taken from the files, so it needs PHP and nothing else: php tests/logic/run.php
// The eval() calls run only that code, from this repository, never anything given from outside.
// With --walls it prints every wall's layout as JSON, for tests/browser/walls.mjs to draw.

$views = dirname(__DIR__, 2).'/views/';
$bad = 0;
$ok = function (string $what, bool $passed, mixed $got = null) use (&$bad): void {
    echo $passed ? 'pass ' : 'FAIL ', $what, "\n";
    if (! $passed) {
        $bad++;
        echo '     ', json_encode($got, JSON_UNESCAPED_UNICODE), "\n";
    }
};
/** The @php blocks of a template, in order. */
$blocks = function (string $file, int $expected) use ($views): array {
    preg_match_all('/@php\n(.*?)@endphp/s', str_replace("\r\n", "\n", file_get_contents($views.$file)), $m);
    if (count($m[1]) !== $expected) {
        throw new RuntimeException("{$file} has ".count($m[1])." @php blocks, not {$expected}. Bring this script in step with it.");
    }

    return $m[1];
};
function __(string $words): string
{
    return $words;
}

// ---- walls
$code = implode("\n", $blocks('partials/wall.blade.php', 3));
[$first, $ad, $last] = $blocks('partials/wall.blade.php', 3);
$layout = function (int $stories, bool $lead, bool $withAd) use ($first, $ad, $last): array {
    $items = array_fill(0, $stories, null);
    eval($first.($withAd ? $ad : '').$last);

    return ['stories' => $stories, 'lead' => $lead, 'ad' => $spot, 'break' => $break, 'tiles' => $plan];
};
$walls = [];
foreach ([true, false] as $lead) {
    foreach (range(1, 24) as $stories) {
        foreach ([false, true] as $withAd) {
            $walls[] = $layout($stories, $lead, $withAd);
        }
    }
}
if (in_array('--walls', $argv, true)) {
    echo json_encode($walls);
    exit(0);
}
$ok('every story has a tile, and the ad one more', array_filter($walls, fn (array $w): bool => count($w['tiles']) !== $w['stories'] + ($w['ad'] === null ? 0 : 1)) === []);
$ok('the ad is always placed, in a tile wide enough for it', array_filter($walls, fn (array $w): bool => $w['ad'] !== null && str_starts_with($w['tiles'][$w['ad']][1] ?? 'w3', 'w3')) === []);
$ok('the ad never leads', array_filter($walls, fn (array $w): bool => $w['ad'] === 0) === []);

// ---- the address an editor types on a tile
[$link] = $blocks('partials/story-link.blade.php', 1);
foreach (['/how-wings-bend/' => '/how-wings-bend/', ' how-wings-bend/ ' => '/how-wings-bend/', 'https://example.com/x/' => 'https://example.com/x/', '' => '', 'javascript:alert(1)' => '', '//example.com' => '', '/\\example.com' => ''] as $typed => $want) {
    $got = (function (string $address) use ($link): string {
        eval($link);

        return $to;
    })((string) $typed);
    $ok('address: '.json_encode((string) $typed, JSON_UNESCAPED_SLASHES), $got === $want, $got);
}

// ---- lists
[$parts] = $blocks('templates/single.blade.php', 1);
$words = fn (string $html): string => trim((string) preg_replace('/(\s|\xC2\xA0)+/', ' ', html_entity_decode(strip_tags($html), ENT_QUOTES | ENT_HTML5)));
$themeSettings = [];
foreach (json_decode(file_get_contents(__DIR__.'/numbers.json'), true, flags: JSON_THROW_ON_ERROR) as $case) {
    $found = [];
    $html = '<p>Opening.</p>';
    foreach ($case['headings'] as $n => $written) {
        $found[] = ['level' => 2, 'text' => html_entity_decode(strip_tags($written), ENT_QUOTES | ENT_HTML5), 'id' => "h{$n}"];
        $html .= "<h2 id=\"h{$n}\">{$written}</h2><p>Words.</p>";
    }
    $page = new class($case['title'], $found, $html)
    {
        public $lead = null;

        public $leadIsFeatured = false;

        public function __construct(public $title, public $headings, public $bodyHtml) {}

        public function field(string $handle): mixed
        {
            return null;
        }
    };
    $drawn = (function () use ($parts, $page, $themeSettings, $words): array {
        eval($parts);
        preg_match_all('~<h2([^>]*)>(.*?)</h2>~s', $opening.$body, $m, PREG_SET_ORDER);

        $cuts = array_filter($m, fn (array $h): bool => preg_match('/style="--wd:(\d+)%"/', $h[1], $w) !== 1 || $w[1] < 72 || $w[1] > 124);
        if ($cuts !== []) {
            throw new RuntimeException('A heading is not cut to fit: '.$cuts[array_key_first($cuts)][0]);
        }

        return [
            'headings' => array_map(fn (array $h): array => [preg_match('/data-no="(\d+)"/', $h[1], $n) ? (int) $n[1] : null, $words(preg_replace('~<b class="no">.*?</b>~', '', $h[2]))], $m),
            'contents' => array_map(fn (array $p): string => $words($p['name']), array_slice($parts, 1)),
            'at a glance' => array_map(fn (array $j): array => [$j[1], $words($j[2])], $jumps),
        ];
    })();
    $see = array_map(fn (array $s): array => [$s[0], $words($s[1])], $case['readers_see']);
    $ok('list: '.$case['what'], $drawn === [
        'headings' => $see,
        'contents' => array_map(fn (array $s): string => ($s[0] ? $s[0].'. ' : '').$s[1], $see),
        'at a glance' => array_values(array_filter($see, fn (array $s): bool => $s[0] !== null)),
    ], $drawn);
}

echo $bad === 0 ? "All good.\n" : "{$bad} failed.\n";
exit($bad === 0 ? 0 : 1);
