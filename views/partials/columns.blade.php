{{--
    The footer's three menus as columns, each under its own heading from the theme's settings, given $label, the name of
    the whole for assistive technology. Always open. A heading inside a menu is left out and its links kept, since the
    column has a heading already. A column of more than five links runs them in two.
--}}
@php
    $columns = [];
    foreach ([1, 2, 3] as $n) {
        $links = [];
        foreach ($navigation["footer-{$n}"] ?? [] as $item) {
            array_push($links, ...($item['heading'] ? $item['children'] : [$item]));
        }
        $links = array_values(array_filter($links, fn (array $item): bool => ($item['url'] ?? null) !== null));
        if ($links !== []) {
            // A heading left as Livery gives it is in the page's language; one the site wrote stays as written.
            $heading = trim((string) ($themeSettings["footer_heading_{$n}"] ?? ''));
            $columns[] = [is_string($said = __($heading)) ? $said : $heading, $links];
        }
    }
@endphp
@if ($columns !== [])
    <nav class="columns" aria-label="{{ $label }}">
        @foreach ($columns as [$heading, $links])
            <section>
                @if ($heading !== '')
                    <h2>{{ $heading }}</h2>
                @endif
                <ul{!! count($links) > 5 ? ' class="split"' : '' !!}>
                    @foreach ($links as $item)
                        <li><a href="{{ $item['url'] }}"@if ($item['current']) aria-current="page"@endif @if ($item['opensNewTab']) target="_blank" rel="noopener"@endif>{{ explode(' | ', $item['label'], 2)[0] }}</a></li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </nav>
@else
    {{-- Core's notes that the places have no menu, outside production. --}}
    @foreach ([1, 2, 3] as $n)
        <x-teme::navigation :slot="'footer-'.$n" :label="$label" />
    @endforeach
@endif
