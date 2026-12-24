<?php

// Reads an article the way views/templates/single.blade.php does, by running that template's own code. Used by
// markup.php and markup-random.php. LIVERY_ARTICLE names another copy of the template to read instead.
// The eval() runs only that code, from this repository, never anything given from outside.
if (! function_exists('__')) {
    function __(string $words): string
    {
        return $words;
    }
}

$view = str_replace("\r\n", "\n", file_get_contents(getenv('LIVERY_ARTICLE') ?: dirname(__DIR__, 2).'/views/templates/single.blade.php'));
preg_match('/@php\n(.*?)@endphp/s', $view, $code) === 1 || exit("single.blade.php has no code to test.\n");

/**
 * What the template makes of an article: the text before the "at a glance" box, the text after it, the contents and
 * the box's own lines. $headings are pairs of an id and its words.
 */
return function (string $html, array $headings = [], string $title = 'An article') use ($code): array {
    $page = new class($title, array_map(fn (array $h): array => ['level' => 2, 'id' => $h[0], 'text' => $h[1]], $headings), $html)
    {
        public $lead = null;

        public $leadIsFeatured = false;

        public function __construct(public $title, public $headings, public $bodyHtml) {}

        public function field(string $handle): mixed
        {
            return null;
        }
    };
    $themeSettings = [];
    eval($code[1]);

    return ['opening' => $opening, 'body' => $body, 'contents' => array_column(array_slice($parts, 1), 'name'), 'jumps' => $jumps];
};
