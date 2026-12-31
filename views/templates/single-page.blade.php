{{-- A page, such as About or Privacy: its title, its picture and its text. As the home page its title is an <h2>, under the site's own <h1>. --}}
@extends('theme::layouts.base')

@section('main')
    <article>
        <header class="head">
            <x-teme::around-title where="before" />
            <h{{ $isFront ? 2 : 1 }} data-title @include('theme::partials.cut', ['title' => $page->title])>{{ $page->title }}</h{{ $isFront ? 2 : 1 }}>
            <x-teme::around-title where="after" />
            @if (($page->standfirst ?? '') !== '')
                <p>{{ $page->standfirst }}</p>
            @endif
        </header>
        <div class="road page-road">
            @if ($page->lead !== null && $page->leadIsFeatured)
                <figure class="page-picture"><x-teme::image :id="$page->lead->id" context="wide" :priority="true" :alt="$page->lead->alt" :decorative="$page->lead->decorative" />@if (($words = trim(($page->lead->caption ?? '').' '.($page->lead->credit ?? ''))) !== '')<figcaption>{{ $words }}</figcaption>@endif</figure>
            @endif
            @include('theme::partials.field-list', ['fields' => $page->shownFields('before')])
            <div class="text">{!! $page->bodyHtml !!}</div>
            @include('theme::partials.field-list', ['fields' => $page->shownFields('after')])
            @include('theme::partials.comments', ['comments' => $page->comments])
        </div>
        @if ($isFront)
            @regionHasContent('front-page')
                <div class="band front-region"><x-teme::region name="front-page" /></div>
            @endregionHasContent
        @endif
    </article>
@endsection
