{{-- The latest posts. Page 1 is one wall, the lead first, then the pinned posts, then the rest, with the front-page region under it; later pages are the wall alone. --}}
@extends('theme::layouts.base')

@section('main')
    @if (! $isFront && $page->feed->subject !== null)
        @include('theme::partials.head', ['title' => $page->feed->subject->title])
    @endif
    @php($items = [...($page->lead !== null ? [$page->lead] : []), ...$page->featured, ...$page->feed->items])
    @if ($items === [])
        <div class="band"><p>{{ __('Nothing published yet.') }}</p></div>
    @else
        @include('theme::partials.wall', ['items' => $items, 'lead' => $page->lead !== null, 'ad' => $page->lead !== null, 'tiles' => $page->lead !== null])
    @endif
    @if ($page->lead !== null)
        @regionHasContent('front-page')
            <div class="band front-region"><x-teme::region name="front-page" /></div>
        @endregionHasContent
    @endif
    <div class="band pages">@include('theme::partials.pagination', ['pagination' => $page->feed->pagination])</div>
@endsection
