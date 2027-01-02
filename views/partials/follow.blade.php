{{--
    The site's social links as icons: the menu in the Follow icons place when the site chose one, and otherwise the links
    from Settings › General, which Teme draws itself. In a menu, a link Teme doesn't recognise shows its words. Given
    $headed, they stand under a heading, as in the footer. Nothing with neither.
--}}
@php
    $marks = [
        'facebook' => '<path d="M14 8.5V6.7c0-.8.4-1.1 1.1-1.1h2.3V2.1h-3.3C10.7 2.1 9.6 4.3 9.6 6.4v2.1H7.1v3.9h2.5V22H14v-9.6h3l.5-3.9z"/>',
        'x' => '<path d="M18.2 2.5h3.3l-7.2 8.2L22.8 21.5h-6.6l-5.2-6.8-5.9 6.8H1.8l7.7-8.8L1.3 2.5h6.8l4.7 6.2zm-1.2 17h1.8L7 4.4H5z"/>',
        'instagram' => '<path fill-rule="evenodd" d="M8 2h8a6 6 0 0 1 6 6v8a6 6 0 0 1-6 6H8a6 6 0 0 1-6-6V8a6 6 0 0 1 6-6zm0 2a4 4 0 0 0-4 4v8a4 4 0 0 0 4 4h8a4 4 0 0 0 4-4V8a4 4 0 0 0-4-4zm4 2.8a5.2 5.2 0 1 1 0 10.4 5.2 5.2 0 0 1 0-10.4zm0 2a3.2 3.2 0 1 0 0 6.4 3.2 3.2 0 0 0 0-6.4zM17.2 5.5a1.3 1.3 0 1 1 0 2.6 1.3 1.3 0 0 1 0-2.6z"/>',
        'youtube' => '<path d="M21.8 7.8a2.8 2.8 0 0 0-2-2C18 5.3 12 5.3 12 5.3s-6 0-7.8.5a2.8 2.8 0 0 0-2 2A29 29 0 0 0 1.8 12c0 1.4.1 2.8.4 4.2a2.8 2.8 0 0 0 2 2c1.8.5 7.8.5 7.8.5s6 0 7.8-.5a2.8 2.8 0 0 0 2-2 29 29 0 0 0 .4-4.2 29 29 0 0 0-.4-4.2zM10 15.2V8.8l5.5 3.2z"/>',
        'linkedin' => '<path d="M3.5 9h3.8v11.5H3.5zM5.4 3.3a2.2 2.2 0 1 1 0 4.4 2.2 2.2 0 0 1 0-4.4zM9.8 9h3.6v1.6c.5-.9 1.7-1.9 3.6-1.9 3.8 0 4.5 2.5 4.5 5.7v6.1h-3.8v-5.4c0-1.3 0-3-1.8-3s-2.2 1.4-2.2 2.9v5.5H9.8z"/>',
        'rss' => '<path d="M5.5 16.2a2.3 2.3 0 1 1 0 4.6 2.3 2.3 0 0 1 0-4.6zM3.5 9.6v3a8 8 0 0 1 8 8h3a11 11 0 0 0-11-11zm0-6.6v3a14.6 14.6 0 0 1 14.6 14.6h3A17.6 17.6 0 0 0 3.5 3z"/>',
    ];
    $menu = array_values(array_filter($navigation['social'] ?? [], fn (array $item): bool => ($item['url'] ?? null) !== null));
    // A Teme older than 3.1 has no $site->social.
    $settings = $menu === [] ? ($site->social ?? []) : [];
@endphp
@if ($menu !== [] || $settings !== [])
    @if ($headed ?? false)
        <section class="foot-follow">
            <h2>{{ __('Follow :name', ['name' => $site->name]) }}</h2>
    @endif
    <ul class="follow-us" aria-label="{{ __('Follow :name', ['name' => $site->name]) }}">
        @foreach ($menu as $item)
            <li><a href="{{ $item['url'] }}" rel="me noopener"@if ($item['opensNewTab']) target="_blank"@endif>@if (isset($marks[$item['network'] ?? '']))<svg viewBox="0 0 24 24" aria-hidden="true">{!! $marks[$item['network']] !!}</svg><span class="sr-only">{{ $item['label'] }}</span>@else{{ $item['label'] }}@endif</a></li>
        @endforeach
        @foreach ($settings as $link)
            <li><a href="{{ $link->url }}" rel="me noopener">{!! $link->icon() !!}<span class="sr-only">{{ $link->name }}</span></a></li>
        @endforeach
    </ul>
    @if ($headed ?? false)
        </section>
    @endif
@endif
