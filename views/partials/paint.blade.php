{{--
    The paint a story wears, as custom properties for a style attribute, given its primary category ($kicker) or null:
    the panel, its lettering, an accent and a tint for light pages, and the same for dark ones. A category the site gave
    a paint to wears that one, with the categories under it; any other gets one from its address, always the same.
    Or, given $wear, the paint of that name.
    Every pair was mixed so its lettering reads at 7:1 or better.
    When core can say a picture's own colour (temecms/teme#1215), it is mixed here.
--}}
@php
    $paints = [
        'oxblood' => ['#7c0310', '#ffffff', '#8d1a1e', '#feebe9', '#feaba4', '#361715'],
        'navy' => ['#183d86', '#ffffff', '#234993', '#e9f1fe', '#a6c5fd', '#142139'],
        'teal' => ['#005256', '#ffffff', '#0b585c', '#dcf6f8', '#83d4d8', '#01282a'],
        'sky' => ['#55aee8', '#10131a', '#00537c', '#e2f3ff', '#88cdfd', '#062437'],
        'orange' => ['#fa8233', '#10131a', '#7b3702', '#feece2', '#feaf83', '#341a09'],
        'graphite' => ['#2e333d', '#ffffff', '#484d58', '#e9f0fe', '#bec4d2', '#1d222b'],
        'green' => ['#004f38', '#ffffff', '#135b42', '#e0f7eb', '#92d5b7', '#02291c'],
        'yellow' => ['#efbd24', '#10131a', '#614900', '#f8f0db', '#e2c06d', '#2c2001'],
    ];
    $address = rtrim((string) parse_url($kicker->url ?? '', PHP_URL_PATH), '/').'/';
    $paint = $paints[$wear ?? ''] ?? null;
    $closest = 0;
    foreach ($paint === null ? range(1, 5) : [] as $n) {
        $topic = $themeSettings["paint_topic_{$n}"] ?? null;
        $under = is_object($topic) ? rtrim((string) parse_url($topic->url, PHP_URL_PATH), '/').'/' : '';
        if (strlen($under) > max(1, $closest) && str_starts_with($address, $under)) {
            $paint = $paints[$themeSettings["paint_{$n}"] ?? ''] ?? null;
            $closest = strlen($under);
        }
    }
    $paint ??= $address === '/' ? $paints['graphite'] : array_values($paints)[crc32($address) % count($paints)];
@endphp
--paint:{{ $paint[0] }};--on:{{ $paint[1] }};--cl:{{ $paint[2] }};--tl:{{ $paint[3] }};--g:{{ $paint[4] }};--d:{{ $paint[5] }}
