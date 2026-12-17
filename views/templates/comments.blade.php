{{-- A later page of an item's comments: the story linked, then the thread and the form. --}}
@extends('theme::layouts.base')

@section('main')
    @include('theme::partials.head', ['title' => __('Comments on “:title”', ['title' => $page->title]), 'line' => __('Page :current of :total', ['current' => $page->comments->current, 'total' => $page->comments->total])])
    <div class="road page-road">
        <p><a class="button" href="{{ $page->url }}">{{ __('Read the story') }}</a></p>
        @include('theme::partials.comments', ['comments' => $page->comments])
    </div>
@endsection
