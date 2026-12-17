{{-- Every archive: a category, a tag, a type, a date or an author, titled by its subject, then its stories as a wall. An author's shows what they chose to say of themselves. --}}
@extends('theme::layouts.base')

@section('main')
    <header class="head">
        <h1 @include('theme::partials.cut', ['title' => $page->heading ?? $page->subject?->title ?? ''])>{{ $page->heading ?? $page->subject?->title }}</h1>
        @if (($page->subject?->role ?? '') !== '')
            <p>{{ $page->subject->role }}</p>
        @endif
        @if ($page->introHtml !== null)
            <div class="intro">{!! $page->introHtml !!}</div>
        @elseif (($page->subject?->description ?? '') !== '')
            <p>{{ $page->subject->description }}</p>
        @endif
        @if (($page->subject?->links ?? []) !== [])
            <ul class="topics">@foreach ($page->subject->links as $link)<li><a href="{{ $link->url }}" rel="me noopener">{{ $link->label }}</a></li>@endforeach</ul>
        @endif
    </header>
    @if ($page->items === [])
        <div class="band"><p>{{ __('Nothing here yet.') }}</p></div>
    @else
        @include('theme::partials.wall', ['items' => $page->items, 'lead' => $page->pagination->previous === null])
    @endif
    <div class="band pages">@include('theme::partials.pagination', ['pagination' => $page->pagination])</div>
@endsection
