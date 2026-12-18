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
        {{-- A category's subcategories, or the way back up from one of them. --}}
        @php($up = $page->subject?->parent)
        @php($under = $page->subject?->children ?? [])
        @if ($up !== null || $under !== [])
            <nav class="topics" aria-label="{{ __('Topics') }}">
                @if ($up !== null)<a href="{{ $up->url }}">{{ __('All :name', ['name' => $up->name]) }}</a>@endif
                @if ($under !== [])<a href="{{ $page->subject->url }}" aria-current="page">{{ $up === null ? __('All') : $page->subject->title }}</a>@endif
                @foreach ($under as $topic)<a href="{{ $topic->url }}">{{ $topic->name }}</a>@endforeach
            </nav>
        @endif
    </header>
    @if ($page->items === [])
        <div class="band"><p>{{ __('Nothing here yet.') }}</p></div>
    @else
        @include('theme::partials.wall', ['items' => $page->items, 'lead' => $page->pagination->previous === null])
    @endif
    <div class="band pages">@include('theme::partials.pagination', ['pagination' => $page->pagination])</div>
@endsection
