{{-- The foot: what the site puts in the footer region, such as a newsletter, then the footer menu, whose headings make its columns, and the follow icons. --}}
<footer class="foot">
    @regionHasContent('footer')
        <div class="foot-region"><x-teme::region name="footer" /></div>
    @endregionHasContent
    <div class="foot-main">
        @include('theme::partials.columns', ['label' => __('Footer')])
        @include('theme::partials.follow')
    </div>
    <p class="foot-end"><span>© {{ $site->year }} {{ $site->name }}</span>@if ($site->feedUrl !== '') <a href="{{ $site->feedUrl }}">{{ __('RSS feed') }}</a>@endif</p>
</footer>
