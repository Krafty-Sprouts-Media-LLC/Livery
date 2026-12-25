{{--
    A listing's pages, given $pagination, and optionally $label, $older and $newer: slanted plates in the middle, the
    page being read taller and orange, Previous and Next at the ends. Where there is little room, a few numbers do for
    all of them, 1 2 3 … 152 or 1 … 76 … 152, and the ends show only their arrows, so it always stays on one line.
--}}
@if ($pagination->previous !== null || $pagination->next !== null)
@php
    [$now, $last] = [$pagination->current, $pagination->total ?? 0];
    $few = match (true) {
        $last <= 5 => range(1, max(1, $last)),
        $now <= 3 => [1, 2, 3, $last],
        $now >= $last - 2 => [1, $last - 2, $last - 1, $last],
        default => [1, $now, $last],
    };
    $plates = [];
    $hidden = $gap = false;
    foreach ($pagination->pages() as $link) {
        $kept = $link['number'] === null || in_array($link['number'], $few, true);
        if ($link['number'] === null) {
            $gap = true;
        } elseif ($kept) {
            if ($hidden && ! $gap) {
                $plates[] = [['number' => null], 'plate-short'];
            }
            $hidden = $gap = false;
        } else {
            $hidden = true;
        }
        $plates[] = [$link, $kept ? '' : 'plate-wide'];
    }
@endphp
<nav class="pagination" aria-label="{{ $label ?? __('Pages') }}">
    <ol>
        @if ($pagination->previous !== null)
            <li class="end"><a href="{{ $pagination->previous }}" rel="prev"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M20 12H5m6.5-7L4.5 12l7 7"/></svg><span>{{ $older ?? __('Previous') }}</span></a></li>
        @endif
        @foreach ($plates as [$link, $where])
            <li class="{{ trim($where.($link['number'] === null ? ' gap' : '')) }}">@if ($link['number'] === null)<span aria-hidden="true">…</span>@elseif ($link['current'])<span aria-current="page"><span class="sr-only">{{ __('Page') }} </span>{{ $link['number'] }}</span>@else<a href="{{ $link['url'] }}"><span class="sr-only">{{ __('Page') }} </span>{{ $link['number'] }}</a>@endif</li>
        @endforeach
        @if ($pagination->next !== null)
            <li class="end"><a href="{{ $pagination->next }}" rel="next"><span>{{ $newer ?? __('Next') }}</span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 12h15m-6.5-7 7 7-7 7"/></svg></a></li>
        @endif
    </ol>
</nav>
@endif
