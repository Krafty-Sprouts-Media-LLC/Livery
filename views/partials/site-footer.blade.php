{{-- The foot: what the site puts in the footer region, such as a newsletter, with the follow icons beside it, then the three footer menus. --}}
<footer class="foot">
    <div class="foot-top">
        @regionHasContent('footer')
            <div class="foot-region"><x-teme::region name="footer" /></div>
        @endregionHasContent
        @if (($navigation['social'] ?? []) !== [])
            <section class="foot-follow">
                <h2>{{ __('Follow :name', ['name' => $site->name]) }}</h2>
                @include('theme::partials.follow')
            </section>
        @endif
    </div>
    @include('theme::partials.columns', ['label' => __('Footer')])
    <p class="foot-end"><span>© {{ $site->year }} {{ $site->name }}</span>@if ($site->feedUrl !== '') <a href="{{ $site->feedUrl }}">{{ __('RSS feed') }}</a>@endif</p>
</footer>
