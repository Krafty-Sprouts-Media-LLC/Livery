<?php

// Only plainly written markup is restyled; anything else is shown as it came. Needs only PHP: php tests/logic/markup.php
$read = require __DIR__.'/article.php';

$list = '<h2 id="a">1. Ford</h2><p>x</p><h2 id="b">2. Audi</h2><p>x</p><h2 id="c">3. Fiat</h2><p>x</p>';
$heads = [['a', '1. Ford'], ['b', '2. Audi'], ['c', '3. Fiat']];
$note = '<p><strong>Note:</strong> Rest.</p>';
$drawn = '<div class="aside-note"><strong>Note</strong><p>Rest.</p></div>';
$live = '<img src=x onerror=alert(1)>';

// Restyled: what the text must then hold.
$restyled = [
    'a note' => [$note, $drawn],
    'a note beside a picture whose words hold a tag' => ['<img alt="<p>">'.$note, '<img alt="<p>">'.$drawn],
    'a note after a drawing' => ['<svg viewBox="0 0 1 1"><path d="M0 0"/></svg>'.$note, '<path d="M0 0"/></svg>'.$drawn],
    'a note after a script' => ['<script>if (a < b) { c("<p>") }</script>'.$note, '<script>if (a < b) { c("<p>") }</script>'.$drawn],
    'a numbered heading' => [$list, '<h2 id="b" data-no="2" style="--wd:'],
    'a number behind a drawing' => [str_replace('2. ', '<svg><path d="M0 0"/></svg>2. ', $list), '<span><svg><path d="M0 0"/></svg>Audi</span></h2>'],
    'a number behind a comment' => [str_replace('2. ', '<!-- x -->2. ', $list), '<span><!-- x -->Audi</span></h2>'],
];

foreach (['Nota importante:', 'Wichtiger Hinweis:', 'Dica:', 'Punto chiave:', 'Point clé :', "Point clé\u{00A0}:"] as $label) {
    $restyled["a note in another language, {$label}"] = ["<p><strong>{$label}</strong> Rest.</p>", '<div class="aside-note"><strong>'.trim($label, " :\u{00A0}").'</strong><p>Rest.</p></div>'];
}

// Left alone: the whole text comes out as it went in.
$alone = [
    'a note in a picture\'s words' => '<img alt="<p><strong>Note:</strong> '.$live.'</p>">',
    'a heading in a picture\'s words' => '<img alt="<h2 id=\'a\'>1. x</h2><h2>'.$live.'</h2>">',
    'a note in a script' => '<script>var t = "'.$note.'";</script>',
    'a note in a style' => '<style>/* '.$note.' */</style>',
    'a note in noscript' => '<noscript>'.$note.'</noscript>',
    'a note in a comment' => '<!-- '.$note.' --><p>x</p>',
    'a sample of code' => '<pre><code>&lt;p&gt;&lt;strong&gt;Note:&lt;/strong&gt; x&lt;/p&gt;</code></pre>',
    'a sample that opens with a label' => '<pre><strong>Note:</strong> x</pre><p>y</p>',
    'a label whose paragraph is never closed' => '<div><p><strong>Note:</strong> x</div><p>y</p>',
    'a tag left open' => '<p>x</p><img alt="'.$note,
    'a stray quote' => '<img x" alt="a>'.$note.'">',
    'a comment closed the odd way' => '<!-- a --!><img alt="-->'.$note.'">',
    'a drawing that names its own end' => '<svg><a title="</svg>'.$note.'"></a></svg>',
    'a drawing with a style that does' => '<svg><style><a title="</style>'.$note.'"></a></style></svg>',
    'noscript that names its own end' => '<noscript><a title="</noscript>'.$note.'"></a></noscript>',
    'a marker of our own in the text' => "<p>\x020\x03</p>".$note.'<!-- x -->',
    'odd white space' => "<img\x0Balt=\"".$note.'">',
    'a good note beside something odd' => $note.'<img x"y alt="<p>">',
    'a good list beside something odd' => $list.'<img x"y alt="<p>">',
];

$wrong = 0;
$ok = function (string $what, bool $passed, mixed $got) use (&$wrong): void {
    if (! $passed) {
        $wrong++;
        echo "FAIL {$what}\n     ", json_encode($got, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES | JSON_INVALID_UTF8_SUBSTITUTE), "\n";
    }
};
foreach ($restyled as $what => [$html, $want]) {
    $got = $read($html, str_contains($html, '<h2') ? $heads : []);
    $ok("restyled: {$what}", str_contains($got['opening'].$got['body'], $want), $got);
}
foreach ($alone as $what => $html) {
    $got = $read($html, $heads);
    $ok("left alone: {$what}", $got['opening'].$got['body'] === $html, $got);
}
// An article left alone is not a list either: its contents say what its headings say, and there is no box to place.
$got = $read($list.'<img x"y alt="<p>">', $heads);
$ok('left alone: the contents match the headings', $got['contents'] === ['1. Ford', '2. Audi', '3. Fiat'] && $got['jumps'] === [] && $got['opening'] === '', $got);

echo $wrong === 0 ? (count($restyled) + count($alone) + 1)." readings are right.\n" : "{$wrong} failed.\n";
exit($wrong === 0 ? 0 : 1);
