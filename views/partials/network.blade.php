{{--
    The line above the bar: who publishes the site, which opens the list of its sister sites, and the light and dark
    switch. The name comes from the theme's settings and the sites from the menu in the Network line place. A link's
    label may carry a few words on the site after a bar, as in "Inquiral | Films, shows and games". It opens with no script.
--}}
@php
    $publisher = trim((string) ($themeSettings['publisher'] ?? ''));
    $sisters = array_values(array_filter($navigation['network'] ?? [], fn (array $item): bool => ($item['url'] ?? null) !== null));
    $own = $publisher === '' ? '' : __('A :name publication', ['name' => '<b>'.e($publisher).'</b>']);
@endphp
<div class="network">
    @if ($own !== '' && $sisters !== [])
        <details class="net-own">
            <summary class="net-open"><span>{!! $own !!}</span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6"/></svg></summary>
            <div class="net-list">
                <p>{{ __('More from :name', ['name' => $publisher]) }}</p>
                <ul>
                    @foreach ($sisters as $item)
                        @php([$name, $about] = array_pad(explode(' | ', $item['label'], 2), 2, ''))
                        <li><a href="{{ $item['url'] }}"@if ($item['opensNewTab']) target="_blank" rel="noopener"@endif><strong>{{ $name }}</strong>@if ($about !== '')<span>{{ $about }}</span>@endif</a></li>
                    @endforeach
                </ul>
            </div>
        </details>
    @else
        <p class="net-open"><span>{!! $own !!}</span></p>
    @endif
    <x-teme::scheme-switch />
</div>
