{{-- The site's social links as icons, from the menu in the Follow icons place; a link Teme doesn't recognise shows its words. Nothing without a menu. --}}
@php
    $marks = [
        'facebook' => '<path d="M14 8.500V6.700c0-.8.4-1.100 1.100-1.100h2.300V2.100h-3.300C10.700 2.100 9.600 4.300 9.600 6.400v2.100H7.100v3.900h2.500V22H14v-9.600h3l.5-3.900z"/>',
        'x' => '<path d="M18.200 2.500h3.300l-7.200 8.200L22.800 21.500h-6.600l-5.200-6.800-5.900 6.800H1.800l7.700-8.800L1.300 2.500h6.800l4.700 6.200zm-1.200 17h1.800L7 4.400H5z"/>',
        'instagram' => '<path fill-rule="evenodd" d="M8 2h8a6 6 0 0 1 6 6v8a6 6 0 0 1-6 6H8a6 6 0 0 1-6-6V8a6 6 0 0 1 6-6zm0 2a4 4 0 0 0-4 4v8a4 4 0 0 0 4 4h8a4 4 0 0 0 4-4V8a4 4 0 0 0-4-4zm4 2.800a5.200 5.200 0 1 1 0 10.400 5.200 5.200 0 0 1 0-10.400zm0 2a3.200 3.200 0 1 0 0 6.400 3.200 3.200 0 0 0 0-6.400zM17.200 5.500a1.300 1.300 0 1 1 0 2.600 1.300 1.300 0 0 1 0-2.600z"/>',
        'youtube' => '<path d="M21.800 7.800a2.800 2.800 0 0 0-2-2C18 5.300 12 5.300 12 5.300s-6 0-7.800.5a2.800 2.800 0 0 0-2 2A29 29 0 0 0 1.800 12c0 1.400.1 2.800.4 4.200a2.800 2.800 0 0 0 2 2c1.800.5 7.800.5 7.800.5s6 0 7.800-.5a2.800 2.800 0 0 0 2-2 29 29 0 0 0 .4-4.200 29 29 0 0 0-.4-4.200zM10 15.200V8.800l5.500 3.200z"/>',
        'linkedin' => '<path d="M3.500 9h3.800v11.500H3.500zM5.400 3.300a2.200 2.200 0 1 1 0 4.400 2.200 2.200 0 0 1 0-4.400zM9.800 9h3.600v1.600c.5-.9 1.700-1.900 3.600-1.900 3.800 0 4.500 2.500 4.500 5.700v6.100h-3.800v-5.400c0-1.300 0-3-1.800-3s-2.200 1.400-2.200 2.900v5.500H9.800z"/>',
        'rss' => '<path d="M5.500 16.200a2.300 2.300 0 1 1 0 4.600 2.300 2.300 0 0 1 0-4.600zM3.500 9.600v3a8 8 0 0 1 8 8h3a11 11 0 0 0-11-11zm0-6.600v3a14.600 14.600 0 0 1 14.600 14.600h3A17.600 17.600 0 0 0 3.500 3z"/>',
    ];
@endphp
@if (($navigation['social'] ?? null) !== null && $navigation['social'] !== [])
    <ul class="follow-us" aria-label="{{ __('Follow :name', ['name' => $site->name]) }}">
        @foreach ($navigation['social'] as $item)
            @if (($item['url'] ?? null) !== null)
                <li><a href="{{ $item['url'] }}" rel="me noopener"@if ($item['opensNewTab']) target="_blank"@endif>@if (isset($marks[$item['network'] ?? '']))<svg viewBox="0 0 24 24" aria-hidden="true">{!! $marks[$item['network']] !!}</svg><span class="sr-only">{{ $item['label'] }}</span>@else{{ $item['label'] }}@endif</a></li>
            @endif
        @endforeach
    </ul>
@endif
