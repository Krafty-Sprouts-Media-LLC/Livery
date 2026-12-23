{{-- An item behind a password: its title, core's line and core's form. --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <header class="head"><h1 id="page-h" tabindex="-1">{{ $page->title }}</h1><p>{{ $page->lead() }}</p></header>
    <div class="band"><x-teme::password-form :page="$page" /></div>
@endsection
