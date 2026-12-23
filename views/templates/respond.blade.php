{{-- Core's pages about writing a comment: the reply page without JavaScript, and the answer to a form posted without it. The words are core's. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <header class="head">
        <h1 id="page-h" tabindex="-1">{{ $page->heading }}</h1>
        {{-- Core built each line and escaped its words. --}}
        @foreach ($page->lead as $line)
            <p>{!! $line !!}</p>
        @endforeach
        @if ($page->hint !== null)
            <p class="teme-hint">{{ $page->hint }}</p>
        @endif
    </header>
    <div class="road page-road"><div class="comments">
        @if ($page->context !== null)
            <div class="c-context">@include('theme::partials.comment-card', ['comment' => $page->context, 'withReply' => false])</div>
        @endif
        @if ($page->echoHtml !== null)
            <section aria-labelledby="echo-h"><h2 id="echo-h">{{ __('What you wrote') }}</h2><div class="teme-comment-body">{!! $page->echoHtml !!}</div></section>
        @endif
        @if ($page->keep !== null)
            <div class="teme-field"><label for="c-keep">{{ __('Your comment') }}</label><textarea id="c-keep" rows="6" readonly>{{ $page->keep }}</textarea></div>
        @endif
        @if ($page->form !== null)
            <x-teme::comment-form :form="$page->form" />
        @endif
        <ul class="c-next">@foreach ($page->links as $link)<li><a href="{{ $link['href'] }}">{{ $link['text'] }}</a></li>@endforeach</ul>
    </div></div>
@endsection
