{{-- The search: the form filled in, how many were found, and each result as a line with its snippet. --}}
@extends('theme::layouts.base')

@section('main')
    @include('theme::partials.head', ['title' => $page->subject?->title ?? __('Search')])
    <div class="band results">
        @include('theme::partials.search-form', ['id' => 'search-results', 'value' => $page->search?->query ?? ''])
        @if ($page->search === null || $page->search->empty)
            <p>{{ __('Type a word or two to search the site.') }}</p>
        @elseif ($page->search->results === [])
            <p role="status">{{ __('Nothing matched “:query”. Try fewer words, or check the spelling.', ['query' => $page->search->query]) }}</p>
        @else
            <p role="status">{{ $page->search->totalCapped ? __('More than :count results', ['count' => \Illuminate\Support\Number::format($page->search->total, locale: app()->getLocale())]) : ($page->search->total === 1 ? __('1 result') : __(':count results', ['count' => \Illuminate\Support\Number::format($page->search->total, locale: app()->getLocale())])) }}</p>
            <div class="rows single">
                @foreach ($page->search->results as $result)
                    @include('theme::partials.row', ['item' => $result->item, 'snippetHtml' => $result->snippetHtml])
                    <x-teme::between-items :after="$loop->iteration" :last="$loop->last" />
                @endforeach
            </div>
            @include('theme::partials.pagination', ['pagination' => $page->pagination])
        @endif
    </div>
@endsection
