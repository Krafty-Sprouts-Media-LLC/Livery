{{-- Any other error. It reads nothing from $page, so it has nothing to fail on. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <header class="head"><h1>{{ __('Something went wrong') }}</h1><p>{{ __('It’s on our side. Try again in a minute.') }}</p></header>
    <div class="band"><p><a class="button" href="{{ $site->url }}">{{ __('Go to the home page') }}</a></p></div>
@endsection
