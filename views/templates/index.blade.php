{{-- The floor every kind of page falls to. Any view model may land here, so it reads nothing from $page; with this theme's templates, none does. --}}
@extends('theme::layouts.base')

@section('main')
    <div class="band"><p>{{ __('This page has no template of its own.') }}</p></div>
@endsection
