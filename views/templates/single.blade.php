{{--
    An article. Its title sits on the paint beside its picture, and the paint carries on down the page as the stripe,
    which holds the article's parts; the text is one column beside it.

    Two things are read from the writing itself, so a writer marks nothing. A list: the headings a writer numbered
    1, 2, 3, or, when the title gives a count, the first that many. And a labelled note, such as "Key Insight:".
    A site may overrule the first with a select field on the type whose handle is "layout" and whose choice reads
    List or Article.

    Only plainly written markup is restyled. After any change to how the text is read, run tests/logic/markup.php and
    tests/logic/markup-random.php.
--}}
@extends('theme::layouts.base')

@section('main')
    @php
        // Only tags written the plain, normal way may be restyled. Comments, scripts, drawings and the like, and a tag with
        // a < or > inside an attribute, are set aside, with a marker in their place, and put back as they were. An article
        // with anything written oddly, or holding a control character, is shown exactly as it came, and is no list.
        $s = '[\t\n\f\r ]';
        $attribute = '(?:'.$s.'++[^\t\n\f\r "\'<>=/]++(?:'.$s.'*+='.$s.'*+(?:"[^"%1$s]*+"|\'[^\'%1$s]*+\'|[^\t\n\f\r "\'<>=`]++))?+)*+'.$s.'*+/?+>';
        [$anyTag, $plainTag] = [sprintf($attribute, ''), sprintf($attribute, '<>')];
        $raw = 'script|style|textarea|title|iframe|xmp|noembed|noframes|plaintext';
        $own = 'svg|math|noscript';
        [$aside, $odd] = [[], false];
        $body = preg_match('/[\x00-\x08\x0B\x0E-\x1F]/', $page->bodyHtml) !== 0 ? null : preg_replace_callback(
            '~<!--(?!-?>)(?:(?!--!?>).)*+-->'
            .'|<('.$raw.')\b'.$anyTag.'(?:(?!</\1|<!--).)*+</\1'.$s.'*+>'
            .'|<('.$own.')\b'.$plainTag.'(?:[^<]++|</?(?!(?:'.$raw.'|'.$own.')\b)[a-z][a-z0-9:-]*+'.$plainTag.')*+</\2'.$s.'*+>'
            .'|(?<tag></?(?!(?:'.$raw.'|'.$own.')\b)[a-z][a-z0-9:-]*+'.$anyTag.')'
            .'|(?<odd><[a-z/!?])~is',
            function (array $m) use (&$aside, &$odd): string {
                $odd = $odd || ($m['odd'] ?? '') !== '';
                if (($m['tag'] ?? '') !== '' && strpbrk(substr($m[0], 1, -1), '<>') === false) {
                    return $m[0];
                }
                $aside[] = $m[0];

                return "\x02".(count($aside) - 1)."\x03";
            },
            $page->bodyHtml,
        );
        $odd = $odd || $body === null;

        $heads = array_values(array_filter($page->headings, fn (array $h): bool => $h['level'] === 2));
        $bare = fn (string $words): string => (string) preg_replace('/^\s*(?:\d+(?:\.+\d+)*[.)]|\d+(?:\.+\d+)+)\s+/', '', $words);
        $gap = '(?:\s|\xC2\xA0|&nbsp;)+';
        $chosen = mb_strtolower(trim((string) ($page->field('layout')?->text ?? '')));
        $items = [];

        if (($themeSettings['number_lists'] ?? true) && $chosen !== 'article' && ! $odd) {
            $run = function (string $after) use ($heads): array {
                $found = [];
                foreach ($heads as $i => $head) {
                    if (preg_match('/^\s*(\d{1,2})'.$after.'/', $head['text'], $m) === 1 && (int) $m[1] === count($found) + 1) {
                        $found[] = $i;
                    }
                }

                return $found;
            };
            $numbered = $run('[.)]\s');
            $spaced = $run($gap);
            preg_match_all('/(?<![\d,.$€£-])\d{1,2}(?![\d,.%-])/', $page->title, $m);
            $count = array_values(array_filter(array_map('intval', $m[0]), fn (int $n): bool => $n > 2))[0] ?? 0;
            $items = match (true) {
                $count > 0 && count($numbered) >= $count => array_slice($numbered, 0, $count),
                count($numbered) > 2 => $numbered,
                $count > 0 && count($spaced) >= $count => array_slice($spaced, 0, $count),
                $count > 0 && count($heads) >= $count => range(0, $count - 1),
                count($spaced) > 2 => $spaced,
                $chosen === 'list' => array_keys(array_filter($heads, fn (array $h): bool => preg_match('/^(frequently asked|faqs?\b|conclusion|final (thoughts|verdict)|the bottom line|in summary|preguntas frecuentes|conclusión|häufige fragen|fazit|perguntas frequentes|conclusão|domande frequenti|conclusioni|questions fréquentes|foire aux questions)/i', $bare($h['text'])) !== 1)),
                default => [],
            };
        }

        $order = array_flip($items);
        // "1 Ford", with no full stop: the number is the writer's own only when the list starts at 1 and most of it is
        // numbered so. Otherwise it belongs to the name, as in "4 Runner".
        $plain = array_filter($items, fn (int $i): bool => preg_match('/^\s*\d{1,2}'.$gap.'/', $heads[$i]['text']) === 1);
        $typed = count($plain) * 2 > count($items) && preg_match('/^\s*1'.$gap.'/', $heads[$items[0]]['text']) === 1;
        $places = [];
        $parts = [['id' => 'story', 'name' => __('Opening')]];
        $jumps = [];
        foreach ($heads as $i => $head) {
            $name = $items === [] ? $head['text'] : $bare($head['text']);
            $number = isset($order[$i]) ? $order[$i] + 1 : null;
            if ($typed && $number !== null && $name === $head['text']) {
                $name = (string) preg_replace('/^\s*\d{1,2}'.$gap.'/', '', $name);
            }
            $places[$head['id']] = [$number, $name];
            $parts[] = ['id' => $head['id'], 'name' => ($number !== null ? $number.'. ' : '').$name];
            if ($number !== null) {
                $jumps[] = [$head['id'], $number, $name];
            }
        }

        // The labels a note opens with, in the languages Livery speaks. French puts a space before its colon.
        $labels = '(?:Key (?:Insight|Point|Takeaway|Fact)|Pro Tip|Quick Tip|Important Note|Common Mistake|Warning|Note)s?'
            .'|Nota(?: importante)?|Dato (?:clave|curioso)|Punto clave|Consejo(?: práctico| importante| pro)?|Error común|Advertencia'
            .'|(?:Wichtiger )?Hinweis|Kernaussage|Praxistipp|Tipp|Häufiger Fehler|Wissenswert|Achtung'
            .'|Dica(?: prática| importante)?|Ponto-chave|Erro comum|Atenção'
            .'|Punto chiave|Consiglio(?: pratico)?|Errore comune|Attenzione'
            .'|Point clé|Conseil(?: pratique)?|À noter|Remarque(?: importante)?|Erreur fréquente|Attention';
        // A note's words are one paragraph; what runs on into another block is not a note.
        $block = '(?!</?(?:p|pre|div|section|article|aside|figure|blockquote|details|table|t[dhr]|[uo]l|li|h[1-6])[\s/>])';
        $body = $odd ? $page->bodyHtml : preg_replace('~<p(?=[\s>])[^>]*><strong>('.$labels.')(?:'.$gap.':|:?)</strong>:?\s*((?:'.$block.'.)*+)</p>~si', '<div class="aside-note"><strong>$1</strong><p>$2</p></div>', $body) ?? $body;
        if ($items !== []) {
            $before = '(\s*(?:(?:<[^>]+>|\x02\d+\x03)\s*)*)';
            $strip = fn (string $html): string => preg_replace('/^'.$before.'(?:\d+(?:\.+\d+)*[.)]|\d+(?:\.+\d+)+)\s+/', '$1', $html) ?? $html;
            $body = preg_replace_callback('~<h([23])\b([^>]*)>(.*?)</h\1>~s', function (array $h) use ($places, $strip, $typed, $gap, $before): string {
                $id = preg_match('/\bid="([^"]*)"/', $h[2], $m) === 1 ? html_entity_decode($m[1]) : '';
                $number = $h[1] === '2' ? ($places[$id][0] ?? null) : null;
                $words = $strip($h[3]);
                if ($typed && $number !== null && $words === $h[3]) {
                    $words = preg_replace('/^'.$before.'\d{1,2}'.$gap.'/', '$1', $words) ?? $words;
                }

                return $number === null
                    ? "<h{$h[1]}{$h[2]}>{$words}</h{$h[1]}>"
                    : "<h2{$h[2]} data-no=\"{$number}\"><b class=\"no\">{$number}<span class=\"sr-only\">.</span></b><span>{$words}</span></h2>";
            }, $body) ?? $body;
        }
        // The article's own main headings are cut to fit, as titles are (partials/cut.blade.php).
        $body = $odd ? $body : preg_replace_callback('~<h2\b([^>]*\bid="([^"]*)"[^>]*)>~', function (array $h) use ($places): string {
            $name = $places[html_entity_decode($h[2])][1] ?? null;
            if ($name === null || preg_match('/\b(?:class|style)=/', $h[1]) === 1) {
                return $h[0];
            }
            $letters = mb_strlen($name);

            return '<h2'.$h[1].' style="--wd:'.(int) round(max(72, min(124, 138 - $letters * 0.9))).'%"'.($letters > 62 ? ' class="long"' : '').'>';
        }, $body) ?? $body;
        $opening = '';
        if (count($jumps) > 2 && preg_match('~<h2\b~', $body, $m, PREG_OFFSET_CAPTURE) === 1) {
            $opening = substr($body, 0, $m[0][1]);
            $body = substr($body, $m[0][1]);
        }
        if (! $odd) {
            [$opening, $body] = array_map(fn (string $part): string => preg_replace_callback('~\x02(\d+)\x03~', fn (array $m): string => $aside[(int) $m[1]], $part) ?? $part, [$opening, $body]);
        }
        $striped = ($themeSettings['show_parts'] ?? true) && count($heads) > 2;
        $pictured = $page->lead !== null && $page->leadIsFeatured;
        // The photo's words: a credit alone fits in its corner; a caption, or a credit too long for that, goes under it.
        [$caption, $credit] = $pictured ? [trim($page->lead->caption ?? ''), trim($page->lead->credit ?? '')] : ['', ''];
        $under = $caption !== '' || mb_strlen($credit) > 60;
    @endphp
    <article class="post coat" style="@include('theme::partials.paint', ['kicker' => $page->kicker])">
        @php(ob_start())
        @if ($pictured)<x-teme::image :id="$page->lead->id" context="feature" :priority="true" :alt="$page->lead->alt" :decorative="$page->lead->decorative" />@endif
        @php($picture = trim((string) ob_get_clean()))
        @php($ratio = preg_match('/\bwidth="(\d+)"/', $picture, $w) === 1 && preg_match('/\bheight="(\d+)"/', $picture, $h) === 1 && (int) $h[1] > 0 ? round($w[1] / $h[1], 3) : 1.5)
        <header class="hood{{ $picture === '' ? ' bare' : ($under ? ' told' : '') }}" style="--ratio:{{ $ratio }}">
            <div class="panel">
                @if ($page->kicker !== null)
                    <p class="crumb"><a href="{{ $page->kicker->url }}">{{ $page->kicker->name }}</a></p>
                @endif
                <x-teme::around-title where="before" />
                <h{{ $isFront ? 2 : 1 }} data-title @include('theme::partials.cut', ['title' => $page->title])>{{ $page->title }}</h{{ $isFront ? 2 : 1 }}>
                <x-teme::around-title where="after" />
                @if (($page->standfirst ?? '') !== '')
                    <p class="standfirst">{{ $page->standfirst }}</p>
                @endif
                <div class="byline">
                    <p>
                        @foreach ($page->authors as $author)@if (! $loop->first){{ $loop->last ? ' '.__('and').' ' : ', ' }}@endif @if ($author->url !== '')<a href="{{ $author->url }}" rel="author">{{ $author->name }}</a>@else<b>{{ $author->name }}</b>@endif @endforeach
                        <span class="sub"><time datetime="{{ $page->published->format(DATE_ATOM) }}">{{ $page->publishedText }}</time>@if ($page->updatedText !== null && $page->updated !== null)<br>{{ __('Updated') }} <time datetime="{{ $page->updated->format(DATE_ATOM) }}">{{ $page->updatedText }}</time>@endif</span>
                    </p>
                    <div class="acts">
                        @if ($page->comments !== null && ($page->comments->open || $page->comments->count > 0))
                            <a href="#comments"><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="M4 5.500h16v11H10.500L6 20.500v-4H4z"/></svg><span>{{ $page->comments->count === 0 ? __('Comment') : trans_choice(':count comment|:count comments', $page->comments->count, ['count' => $page->comments->count]) }}</span></a>
                        @endif
                        <x-teme::share title="{{ $page->title }}" />
                    </div>
                </div>
            </div>
            @if ($picture !== '')
                <figure>{!! $picture !!}@if ($credit !== '' && ! $under)<figcaption class="photo-credit">{{ $credit }}</figcaption>@endif</figure>
                @if ($under)
                    <p class="photo-words">{{ trim($caption.' '.$credit) }}</p>
                @endif
            @endif
        </header>
        @php($beside = false)
        @regionHasContent('ad-beside')
            @php($beside = $striped)
        @endregionHasContent
        <div class="body{{ $striped ? '' : ' plain' }}{{ $beside ? ' with-ad' : '' }}">
            @if ($striped)
                <div class="stripe">
                    <div class="parts">
                        <nav aria-label="{{ __('In this story') }}">@include('theme::partials.parts', ['parts' => $parts])</nav>
                        @if ($page->kicker !== null)
                            <a class="back" href="{{ $page->kicker->url }}">{{ __('More in :topic', ['topic' => $page->kicker->name]) }}</a>
                        @endif
                        @includeWhen($beside, 'theme::partials.ad', ['region' => 'ad-beside'])
                    </div>
                </div>
                <details class="now">
                    <summary><span data-now>{{ __('In this story') }}</span><svg class="ico" viewBox="0 0 24 24" aria-hidden="true"><path d="m5 9 7 7 7-7"/></svg></summary>
                    <nav aria-label="{{ __('In this story') }}">@include('theme::partials.parts', ['parts' => $parts])</nav>
                </details>
            @endif
            <div class="road">
                @include('theme::partials.field-list', ['fields' => $page->shownFields('before')])
                <div class="text" id="story">
                    @if (count($jumps) > 2)
                        {!! $opening !!}
                        <nav class="jump-list" aria-labelledby="jump-h">
                            <p id="jump-h">{{ __('The :count, at a glance', ['count' => count($jumps)]) }}</p>
                            <ol>@foreach ($jumps as [$id, $number, $name])<li><a href="#{{ $id }}"><b>{{ $number }}</b><span>{{ $name }}</span></a></li>@endforeach</ol>
                        </nav>
                    @endif
                    {!! $body !!}
                </div>
                @include('theme::partials.field-list', ['fields' => $page->shownFields('after')])
                @if ($page->tags !== [])
                    <ul class="topics tags" aria-label="{{ __('Tags') }}">@foreach ($page->tags as $tag)<li><a href="{{ $tag->url }}" rel="tag">{{ $tag->name }}</a></li>@endforeach</ul>
                @endif
                @if ($themeSettings['show_author_box'] ?? true)
                    @include('theme::partials.author-box', ['authors' => $page->authors])
                @endif
                <x-teme::region name="after-content" />
                @include('theme::partials.comments', ['comments' => $page->comments])
            </div>
        </div>
    </article>
    @if (($themeSettings['show_related'] ?? true) && $page->related !== [])
        <section class="next" aria-label="{{ __('Read next') }}">
            <div class="wall">
                @foreach ($page->related as $entry)
                    @include('theme::partials.tile', ['item' => $entry['item'], 'shape' => count($page->related) === 1 ? 'side' : 'stack', 'span' => match (count($page->related)) { 1 => 'w12 h2', 2 => 'w6 h2', default => 'w4 h2' }, 'label' => $entry['reason']])
                @endforeach
            </div>
        </section>
    @endif
@endsection
