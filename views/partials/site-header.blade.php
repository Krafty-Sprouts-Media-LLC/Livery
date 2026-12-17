{{-- The bar: the name, an <h1> only on the home page; the menu and the search. Small screens get one Menu that holds everything, the footer's pages too. Both open with no script. --}}
<header class="bar">
    @if ($isFront)
        <h1 class="logo">@include('theme::partials.site-name')</h1>
    @else
        <p class="logo">@include('theme::partials.site-name')</p>
    @endif
    <div class="bar-menu"><x-teme::navigation slot="primary" :label="__('Primary')" /></div>
    <details class="find" name="bar">
        <summary><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M10.500 3.500a7 7 0 1 0 0 14 7 7 0 0 0 0-14ZM16 16l5 5"/></svg><span>{{ __('Search') }}</span></summary>
        <div class="find-body"><x-teme::search-overlay /></div>
    </details>
    <div class="bar-scheme"><x-teme::scheme-switch /></div>
    <details class="all" name="bar">
        <summary>{{ __('Menu') }}</summary>
        <div class="all-body">
            <div class="all-main"><x-teme::navigation slot="primary" :label="__('Sections')" /></div>
            <div class="columns"><x-teme::navigation slot="footer" :label="__('More pages')" /></div>
            @include('theme::partials.follow')
            <x-teme::scheme-switch />
        </div>
    </details>
</header>
