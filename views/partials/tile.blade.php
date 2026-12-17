{{--
    A story on the wall, given $item, its $shape (side: paint beside the picture; stack: paint under it; flat: a short
    side one) and its $span, and optionally $priority, $level and $label, a word or two on why it is here. The whole
    tile is a link through its title, stretched with CSS. A story with no picture is all paint.
--}}
<article class="tile coat {{ $shape }} {{ $span }}{{ $item->image === null ? ' plain' : '' }}" style="@include('theme::partials.paint', ['kicker' => $item->kicker])">
    <div class="panel">
        <h{{ $level ?? 2 }} @include('theme::partials.cut', ['title' => $item->title])>@if ($item->url !== '')<a href="{{ $item->url }}">{{ $item->title }}</a>@else{{ $item->title }}@endif</h{{ $level ?? 2 }}>
        @if ($shape === 'side' && ($item->standfirst ?? '') !== '')
            <p>{{ $item->standfirst }}</p>
        @endif
        <p class="sub">{{ implode(', ', array_filter([($label ?? '') !== '' ? $label : $item->kicker?->name, $item->readingMinutes ? trans_choice(':count minute read', $item->readingMinutes, ['count' => $item->readingMinutes]) : null])) }}</p>
    </div>
    @if ($item->image !== null)
        <figure><x-teme::image :id="$item->image->id" :context="$shape === 'side' ? 'lead' : 'card'" :priority="$priority ?? false" :decorative="true" /></figure>
    @endif
</article>
