{{-- A story as a line in a list, given $item, and optionally $level and a search result's $snippetHtml. --}}
<article class="row coat" style="@include('theme::partials.paint', ['kicker' => $item->kicker])">
    <div class="thumb">@if ($item->image !== null)<x-teme::image :id="$item->image->id" context="thumb" :decorative="true" />@endif</div>
    <div>
        <h{{ $level ?? 2 }}>@if ($item->url !== '')<a href="{{ $item->url }}">{{ $item->title }}</a>@else{{ $item->title }}@endif</h{{ $level ?? 2 }}>
        @if (($snippetHtml ?? null) !== null)
            {{-- Escaped by core before its matches were marked. --}}
            <p class="snippet">{!! $snippetHtml !!}</p>
        @endif
        <p class="sub">{{ implode(', ', array_filter([$item->kicker?->name, $item->publishedText])) }}</p>
    </div>
</article>
