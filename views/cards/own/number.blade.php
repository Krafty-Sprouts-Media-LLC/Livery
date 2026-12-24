{{-- A big number and what it is, leading to its story. The number is the picture. --}}
@if (trim((string) $values['number']) !== '')
    <article class="tile figure coat" style="@include('theme::partials.paint', ['kicker' => null, 'wear' => $values['paint']])">
        <div class="panel">
            <p class="big"><b>{{ $values['number'] }}@if (trim((string) $values['unit']) !== '')<small>{{ $values['unit'] }}</small>@endif</b></p>
            @if (trim((string) $values['sentence']) !== '')
                <p>{{ $values['sentence'] }}</p>
            @endif
            @if (trim((string) $values['title']) !== '')
                <h2 @include('theme::partials.cut', ['title' => $values['title']])>@include('theme::partials.story-link', ['title' => $values['title'], 'address' => $values['address']])</h2>
            @endif
        </div>
    </article>
@endif
