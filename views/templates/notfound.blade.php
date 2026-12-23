{{-- Nothing at this address: said plainly, with a search and the newest stories. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    @include('theme::partials.head', ['title' => __('We couldn’t find that page'), 'line' => __('It may have moved, or the address may have a typo. Try a search, or start from one of the newest stories.')])
    <div class="band">
        @include('theme::partials.search-form', ['id' => 'search-notfound', 'value' => ''])
        @if (($page->latest ?? []) !== [])
            <div class="rows">
                @foreach ($page->latest as $item)
                    @include('theme::partials.row', ['item' => $item])
                @endforeach
            </div>
        @endif
        <p><a class="button" href="{{ $site->url }}">{{ __('Go to the home page') }}</a></p>
    </div>
@endsection
