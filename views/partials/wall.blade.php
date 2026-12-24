{{--
    Any number of stories as a wall with no gaps, given $items and $lead, whether the first one leads, and optionally
    $ad, whether the wall may hold the front page's ad. Rows of three, of a wide and a narrow one, and of four take
    turns; whatever is left at the end shares its row evenly. A listing's own plugins' lines take a full row of their
    own after a finished one. The ad takes one tile of the wall, wide enough for it and past the first two rows where
    there are that many; no story is left out for it. With $tiles, the editor's own tiles take a full row after the first
    two, or the end of a shorter wall. That row fills its width by itself, whatever it holds.
--}}
@php
    $rows = [
        [['stack', 'w4 h2'], ['stack', 'w4 h2'], ['stack', 'w4 h2']],
        [['side', 'w8 h2'], ['stack', 'w4 h2']],
        [['stack', 'w3 h2'], ['stack', 'w3 h2'], ['stack', 'w3 h2'], ['stack', 'w3 h2']],
        [['stack', 'w4 h2'], ['side', 'w8 h2']],
    ];
    $lay = function (int $left) use ($lead, $rows): array {
        $plan = [];
        if ($lead && $left > 0) {
            $plan = match (true) {
                $left >= 3 => [['side', 'w8 h2 lead'], ['flat', 'w4'], ['flat', 'w4']],
                $left === 2 => [['side', 'w8 h2 lead'], ['stack', 'w4 h2']],
                default => [['side', 'w12 h2 lead']],
            };
            $left -= count($plan);
        }
        for ($turn = 0; $left > 0; $turn++) {
            $row = $rows[$turn % 4];
            if ($left < count($row)) {
                $row = match ($left) {
                    1 => [['side', 'w12 h2']],
                    2 => [['stack', 'w6 h2'], ['stack', 'w6 h2']],
                    default => [['stack', 'w4 h2'], ['stack', 'w4 h2'], ['stack', 'w4 h2']],
                };
            }
            array_push($plan, ...$row);
            $left -= count($row);
        }

        return $plan;
    };
    $plan = $lay(count($items));
    $spot = null;
@endphp
@if ($ad ?? false)
    @regionHasContent('ad-wall')
        @php
            $wider = $lay(count($items) + 1);
            $fits = array_keys(array_filter($wider, fn (array $tile): bool => $tile[0] === 'stack' && $tile[1] !== 'w3 h2'));
            $spot = array_values(array_filter($fits, fn (int $at): bool => $at > 5))[0] ?? array_pop($fits);
            if ($spot === null) {
                $plan[] = ['stack', 'w12'];
                $spot = count($items);
            } else {
                $plan = $wider;
            }
        @endphp
    @endregionHasContent
@endif
@php
    // Two across, on a tablet, an odd one out at the end takes the row.
    $halves = array_keys(array_filter($plan, fn (array $tile): bool => preg_match('/^w[346]\b/', $tile[1]) === 1));
    if (count($halves) % 2 === 1) {
        $plan[end($halves)][1] .= ' odd';
    }
    // Only a wall with a lead ends a row at its sixth tile.
    $break = $lead && count($plan) > 6 ? 6 : null;
    $row = '';
@endphp
@if ($tiles ?? false)
    @regionHasContent('wall-tiles')
        @php(ob_start())
        <div class="tiles"><x-teme::region name="wall-tiles" /></div>
        @php($row = (string) ob_get_clean())
    @endregionHasContent
@endif
<div class="wall">
    @foreach ($items as $item)
        @if ($spot === $loop->index)
            @if ($spot === $break){!! $row !!}@endif
            <div class="ad-tile {{ $plan[$spot][1] }}">@include('theme::partials.ad', ['region' => 'ad-wall'])</div>
        @endif
        @php($at = $loop->index + ($spot !== null && $loop->index >= $spot ? 1 : 0))
        @if ($at === $break){!! $row !!}@endif
        @include('theme::partials.tile', ['item' => $item, 'shape' => $plan[$at][0], 'span' => $plan[$at][1], 'priority' => $lead && $loop->first])
        <x-teme::between-items :after="$loop->iteration" :last="$loop->last" />
    @endforeach
    @if ($spot === count($items))
        @if ($spot === $break){!! $row !!}@endif
        <div class="ad-tile {{ $plan[$spot][1] }}">@include('theme::partials.ad', ['region' => 'ad-wall'])</div>
    @endif
    @if ($break === null){!! $row !!}@endif
</div>
