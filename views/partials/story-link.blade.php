{{--
    A link to a story from what an editor typed, given its $title and its $address: a path on this site, such as
    /how-wings-bend/, or a whole web address. Anything else is no link, and the title stands alone.
--}}
@php
    $to = trim((string) $address);
    if ($to !== '' && preg_match('~^https?://~i', $to) !== 1) {
        $to = preg_match('~^//|[:\\\\]~', $to) === 1 ? '' : '/'.ltrim($to, '/');
    }
@endphp
@if ($to !== '')<a href="{{ $to }}">{{ $title }}</a>@else{{ $title }}@endif
