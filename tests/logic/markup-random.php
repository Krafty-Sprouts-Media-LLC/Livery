<?php

// Random hostile text, judged by PHP's own HTML parser: restyling an article may add boxes and numbers, but never bring
// a picture, script or handler to life that wasn't there. Needs PHP 8.4: php tests/logic/markup-random.php [how many] [seed]
if (! class_exists(Dom\HTMLDocument::class)) {
    echo 'Skipped: this needs PHP 8.4, and here is '.PHP_VERSION.".\n";
    exit(0);
}
$read = require __DIR__.'/article.php';

$bits = ['<p>', '</p>', '<strong>', '</strong>', 'Note:', ' x ', '<h2>', '<h2 id="a">', '<h2 id="b" title="', "<h2 id='c' title='", '</h2>', '1. ', '2. ', '3. ', '<h3>', '</h3>', '<div>', '</div>', '<table>', '</table>', '<tr><td>', '</td></tr>',
    '<img src=x onerror=1>', '<img alt="', "<img alt='", '<a title="', '<a title=', '<p id="', '"', "'", '>', '">', "'>", '<', '=', ' ', '/', '/>', "\n", "\x0B", "\x02", "\x03", "\x020\x03", '&lt;', '`',
    '<!--', '-->', '--!>', '<!-->', '<![CDATA[', ']]>', '<?', '</', '<svg>', '</svg>', '<math>', '</math>', '<noscript>', '</noscript>', '<style>', '</style>', '<title>', '</title>',
    '<textarea>', '</textarea>', '<script>', '</script>', '<iframe>', '</iframe>', '<template>', '</template>', '<select>', '</select>', '<pre>', '</pre>', '<foreignObject>', '</foreignObject>', '<plaintext>', '<desc>', '</desc>', '<mi>', '</mi>'];
$whole = ['<p><strong>Note:</strong> x</p>', '<h2 id="a">1. a</h2>', '<h2 id="b">2. b</h2><h2 id="c">3. c</h2>', '<h3>1. x</h3>', '<p><strong>Note:</strong> <img src=x onerror=1></p>', '<h2 id="a">1. <img src=x onerror=1></h2>'];
$heads = [['a', '1. a'], ['b', '2. b'], ['c', '3. c']];
$box = '<nav class="jump-list"><p id="jump-h">x</p><ol><li><a href="#a"><b>1</b><span>a</span></a></li></ol></nav>';

$live = function (string $html): array {
    $found = [];
    foreach (Dom\HTMLDocument::createFromString('<!doctype html><body>'.$html, LIBXML_NOERROR)->querySelectorAll('img, script, iframe, style, [onerror]') as $element) {
        $marks = [];
        foreach ($element->attributes as $attribute) {
            $marks[] = $attribute->name.'='.$attribute->value;
        }
        $found[] = $element->localName.' '.implode(' ', $marks);
    }
    sort($found);

    return $found;
};
$many = (int) ($argv[1] ?? 10000);
mt_srand((int) ($argv[2] ?? 1));
$changed = $wrong = 0;
for ($i = 0; $i < $many; $i++) {
    $html = '';
    for ($n = mt_rand(2, 14); $n > 0; $n--) {
        $html .= mt_rand(0, 3) === 0 ? $whole[array_rand($whole)] : $bits[array_rand($bits)];
    }
    $article = $read($html, $heads);
    $got = $article['opening'].($article['jumps'] === [] ? '' : $box).$article['body'];
    if ($got === $html) {
        continue;
    }
    $changed++;
    if ($live($html) !== $live($got)) {
        $wrong++;
        echo $wrong < 4 ? 'WRONG: '.json_encode($html, JSON_INVALID_UTF8_SUBSTITUTE)."\n    -> ".json_encode($got, JSON_INVALID_UTF8_SUBSTITUTE)."\n" : '';
    }
}
echo "{$many} random texts, {$changed} restyled, {$wrong} brought something to life.\n";
exit($wrong === 0 && $changed > 0 ? 0 : 1);
