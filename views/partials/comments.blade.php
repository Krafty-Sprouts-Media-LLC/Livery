{{-- The thread, given $comments, and core's form. Nothing while comments are off, or closed with none written. Core's script finds the data-teme-* hooks. --}}
@if ($comments !== null && ($comments->open || $comments->count > 0))
<section class="comments" id="comments" aria-labelledby="comments-h">
    <h2 class="comments-title" id="comments-h" data-teme-count="{{ $comments->count }}">{{ $comments->count === 0 ? __('Comments') : ($comments->count === 1 ? __('1 comment') : __(':count comments', ['count' => \Illuminate\Support\Number::format($comments->count, locale: app()->getLocale())])) }}</h2>
    @if ($comments->count === 0)
        <p class="c-empty" data-teme-empty>{{ __('No comments yet. Start the conversation.') }}</p>
    @endif
    <ol class="c-thread" data-teme-thread data-teme-depth="{{ $comments->depth }}"@if ($comments->items === []) hidden @endif>
        @foreach ($comments->items as $comment)
            @include('theme::partials.comment', ['comment' => $comment])
        @endforeach
    </ol>
    @if ($comments->total > 1)
        @include('theme::partials.pagination', ['pagination' => $comments->pagination, 'label' => __('Pages of comments'), 'older' => __('Older'), 'newer' => __('Newer')])
    @endif
    @if ($comments->form !== null)
        <x-teme::comment-form :form="$comments->form" />
    @else
        <p class="c-closed">{{ __('Comments are closed.') }}</p>
        <x-teme::thread-script />
    @endif
</section>
@endif
