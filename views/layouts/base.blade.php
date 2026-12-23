{{-- Every page's frame: core's document, the bar, the page's one <main>, and the footer, with a place for an ad at the top and the bottom. A page with nothing to read, such as an error, says so with a "no-ads" section and has neither. --}}
@php($ads = ! $__env->hasSection('no-ads'))
<x-teme::document>
    @includeWhen($ads, 'theme::partials.ad', ['region' => 'ad-top'])
    @include('theme::partials.site-header')
    <main id="main" class="site-main" tabindex="-1">
        @yield('main')
    </main>
    @includeWhen($ads, 'theme::partials.ad', ['region' => 'ad-bottom'])
    @include('theme::partials.site-footer')
</x-teme::document>
