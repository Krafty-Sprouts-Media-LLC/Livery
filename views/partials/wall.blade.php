{{--
    Any number of stories as a wall with no gaps, given $items and $lead, whether the first one leads. Rows of three,
    of a wide and a narrow one, and of four take turns; whatever is left at the end shares its row evenly. A listing's
    own plugins' lines, such as an ad, take a full row of their own after a finished one.
--}}
@php
    $plan = [];
    $left = count($items);
    if ($lead && $left > 0) {
        $plan = match (true) {
            $left >= 3 => [['side', 'w8 h2 lead'], ['flat', 'w4'], ['flat', 'w4']],
            $left === 2 => [['side', 'w8 h2 lead'], ['stack', 'w4 h2']],
            default => [['side', 'w12 h2 lead']],
        };
        $left -= count($plan);
    }
    $rows = [
        [['stack', 'w4 h2'], ['stack', 'w4 h2'], ['stack', 'w4 h2']],
        [['side', 'w8 h2'], ['stack', 'w4 h2']],
        [['stack', 'w3 h2'], ['stack', 'w3 h2'], ['stack', 'w3 h2'], ['stack', 'w3 h2']],
        [['stack', 'w4 h2'], ['side', 'w8 h2']],
    ];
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
@endphp
<div class="wall">
    @foreach ($items as $item)
        @include('theme::partials.tile', ['item' => $item, 'shape' => $plan[$loop->index][0], 'span' => $plan[$loop->index][1], 'priority' => $lead && $loop->first])
        <x-teme::between-items :after="$loop->iteration" :last="$loop->last" />
    @endforeach
</div>
