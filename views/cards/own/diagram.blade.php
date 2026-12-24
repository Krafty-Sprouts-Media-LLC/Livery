{{--
    A drawing a reader can move, leading to its story. It is drawn here as it stands before anyone moves it, with its
    sentence; assets/js/theme.js moves the parts marked data-move and the numbers marked data-say, by the same sums.
    Without the script there is nothing to slide, so the slider stays hidden.
--}}
@php
    $say = fn (string $words, array $numbers): string => strtr(e($words), array_combine(
        array_map(fn (string $k): string => ':'.$k, array_keys($numbers)),
        array_map(fn (string $k, string $n): string => '<b><span data-say="'.$k.'">'.$n.'</span>'.($k === 'time' ? ' '.e(__('seconds')) : '%').'</b>', array_keys($numbers), $numbers),
    ));
@endphp
<article class="tile moving coat" style="@include('theme::partials.paint', ['kicker' => null, 'wear' => $values['paint']])">
    <div class="diagram" data-diagram="{{ $values['diagram'] === 'nose' ? 'nose' : 'balance' }}">
        @if ($values['diagram'] === 'nose')
            <h2>{{ __('How long the air gets') }}</h2>
            <div class="canvas">
                <svg viewBox="0 0 432 190" aria-hidden="true">
                    <path class="b" d="M300 10 H432 V150 H404 V80 A42 42 0 0 0 320 80 V150 H300 Z"/>
                    <path class="a" data-move="nose" d="M0 70 H86 C180.5 72 237.2 106 296 130 C300 138 294 144 284 144 H0 Z"/>
                    <rect class="track" x="0" y="158" width="432" height="22" rx="11"/>
                    <rect class="hot" data-move="bar" x="0" y="158" width="405" height="22" rx="11"/>
                </svg>
            </div>
            <p aria-live="polite">{!! $say(__('At 300 km/h the nose takes :time to enter the tunnel.'), ['time' => '0.18']) !!}</p>
            <label hidden>{{ __('Nose length, in meters') }}<input type="range" min="3" max="16" step="1" value="15"></label>
        @else
            <h2>{{ __('Where the weight sits') }}</h2>
            <div class="canvas">
                <svg viewBox="0 0 432 190" aria-hidden="true">
                    <path class="a" d="M8 100 C5 90 9 78 18 73 C24 62 42 56 66 54 C92 51 116 50 134 48 C152 32 174 17 202 13 C234 9 264 15 292 27 C326 41 362 53 398 61 C413 65 422 75 424 87 L421 104 L365 108 A37 37 0 0 0 291 108 L122 108 A37 37 0 0 0 48 108 L14 107 Z"/>
                    <path class="paper" d="M152 49 C166 37 184 25 206 22 C236 19 262 26 284 37 C292 41 298 46 302 51 Z"/>
                    <rect class="hot" data-move="engine" x="347" y="62" width="46" height="34" rx="6"/>
                    <circle class="b" cx="85" cy="108" r="30"/><circle class="paper" cx="85" cy="108" r="13"/>
                    <circle class="b" cx="328" cy="108" r="30"/><circle class="paper" cx="328" cy="108" r="13"/>
                    <rect class="track" x="20" y="158" width="392" height="22" rx="11"/>
                    <rect class="hot" data-move="bar" x="172.88" y="158" width="239.12" height="22" rx="11"/>
                </svg>
            </div>
            <p aria-live="polite">{!! $say(__(':back of the weight is on the back wheels, :front on the front.'), ['back' => '61', 'front' => '39']) !!}</p>
            <label hidden>{{ __('Slide the engine') }}<input type="range" min="-10" max="290" step="5" value="285"></label>
        @endif
    </div>
    @if (trim((string) $values['title']) !== '')
        <p class="go">@include('theme::partials.story-link', ['title' => $values['title'], 'address' => $values['address']])</p>
    @endif
</article>
