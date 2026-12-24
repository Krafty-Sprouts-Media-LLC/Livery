<?php

// Every language file has the same words, each used by a template, with the same :names in it: php tests/logic/words.php
// With Teme beside it, also that every word a template prints is in Livery's file or in Teme's own.
$theme = dirname(__DIR__, 2);
$used = [];
foreach (new RecursiveIteratorIterator(new RecursiveDirectoryIterator($theme.'/views', FilesystemIterator::SKIP_DOTS)) as $file) {
    preg_match_all("/(?:__|trans_choice)\\(\\s*'((?:[^'\\\\]|\\\\.)*)'/", file_get_contents($file), $m);
    array_push($used, ...array_map(stripslashes(...), $m[1]));
}
foreach (json_decode(file_get_contents($theme.'/teme-theme.json'), true)['settings'] as $setting) {
    if (str_starts_with($setting['key'], 'footer_heading_')) {
        $used[] = $setting['default'];
    }
}
$used = array_unique($used);
$names = function (string $words): array {
    preg_match_all('/:[a-z]+/', $words, $m);
    $found = array_unique($m[0]);
    sort($found);

    return $found;
};
$bad = [];
$first = null;
foreach (glob($theme.'/lang/*.json') as $path) {
    $code = basename($path, '.json');
    $words = json_decode(file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
    $first ??= array_keys($words);
    if (array_keys($words) !== $first) {
        $bad[] = "{$code} has other words than the first file: ".implode(', ', [...array_diff($first, array_keys($words)), ...array_diff(array_keys($words), $first)]);
    }
    foreach ($words as $english => $said) {
        if ($names($english) !== $names($said) || trim($said) === '' || substr_count($english, '|') !== substr_count($said, '|')) {
            $bad[] = "{$code}: “{$english}” and “{$said}” don't match.";
        }
    }
    foreach (array_diff(array_keys($words), $used) as $spare) {
        $bad[] = "{$code}: no template prints “{$spare}”.";
    }
    if (is_file($core = $theme."/../../../lang/{$code}.json")) {
        foreach (array_diff($used, array_keys($words), array_keys(json_decode(file_get_contents($core), true))) as $missing) {
            $bad[] = "{$code}: “{$missing}” has no translation.";
        }
    }
}
echo $bad === [] ? count(glob($theme.'/lang/*.json')).' languages, '.count($first ?? [])." words each, all good.\n" : implode("\n", $bad)."\n";
exit($bad === [] && $first !== null ? 0 : 1);
