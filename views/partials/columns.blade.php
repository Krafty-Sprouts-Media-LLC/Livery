{{--
    The Footer columns menu, given $label, its name for assistive technology. Each heading in the menu starts a column
    and the links under it fill it; links that sit under no heading share a column of their own, first. The columns are
    always open, so a heading here is words and not the button core's menus fold a list with. Nothing without a menu.
--}}
@php
    $items = $navigation['footer'] ?? null;
    $loose = array_values(array_filter($items ?? [], fn (array $item): bool => ! $item['heading']));
    $columns = array_values(array_filter($items ?? [], fn (array $item): bool => $item['heading'] && $item['children'] !== []));
    if ($loose !== []) {
        array_unshift($columns, ['label' => null, 'children' => $loose]);
    }
@endphp
@if ($items === null)
    {{-- Core's note that the place has no menu, outside production. --}}
    <x-teme::navigation slot="footer" :label="$label" />
@elseif ($columns !== [])
    <nav class="columns" aria-label="{{ $label }}">
        @foreach ($columns as $column)
            <div>
                @if ($column['label'] !== null)
                    <p class="column-head">{{ $column['label'] }}</p>
                @endif
                <ul>
                    @foreach ($column['children'] as $item)
                        @if (($item['url'] ?? null) !== null)
                            <li><a href="{{ $item['url'] }}"@if ($item['current']) aria-current="page"@endif @if ($item['opensNewTab']) target="_blank" rel="noopener"@endif>{{ $item['label'] }}</a></li>
                        @endif
                    @endforeach
                </ul>
            </div>
        @endforeach
    </nav>
@endif
