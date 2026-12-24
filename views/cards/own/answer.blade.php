{{-- A question and its short answer. --}}
@if (trim((string) $values['question']) !== '' && trim((string) $values['answer']) !== '')
    <article class="tile ask">
        <h2 @include('theme::partials.cut', ['title' => $values['question']])>{{ $values['question'] }}</h2>
        <p>{{ $values['answer'] }}</p>
    </article>
@endif
