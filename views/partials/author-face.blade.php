{{-- An author's picture, given $name and $picture, its url and alt, or null for the first letters of their first and last names. The name stands beside it, so it is decoration. --}}
@php
    $names = preg_split('/\s+/u', trim($name), -1, PREG_SPLIT_NO_EMPTY) ?: [''];
    $letters = mb_strtoupper(mb_substr($names[0], 0, 1).(count($names) > 1 ? mb_substr(end($names), 0, 1) : ''));
@endphp
@if (($picture['url'] ?? '') !== '')
    <span class="author-face"><img src="{{ $picture['url'] }}" alt="" loading="lazy" decoding="async"></span>
@else
    <span class="author-face letters" aria-hidden="true">{{ $letters }}</span>
@endif
