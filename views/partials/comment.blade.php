{{-- One place in the thread, given $comment: a comment, one that was removed, or a link from another site, with its replies under it. --}}
<li class="c-item{{ $comment->pending ? ' is-pending' : '' }}" id="comment-{{ $comment->id }}" data-teme-comment="{{ $comment->id }}">
    @if ($comment->removed)
        <div class="c-comment c-removed"@if ($comment->legacyId !== null) id="comment-{{ $comment->legacyId }}"@endif><p>{{ __('This comment was removed.') }}</p></div>
    @elseif ($comment->kind !== 'comment')
        <p class="c-comment c-ping"@if ($comment->legacyId !== null) id="comment-{{ $comment->legacyId }}"@endif>{{ __('Linked from') }} <a href="{{ $comment->url }}" rel="ugc nofollow">{{ $comment->name }}</a> <time datetime="{{ $comment->iso }}">{{ $comment->dateText }}</time></p>
    @else
        @include('theme::partials.comment-card', ['comment' => $comment, 'withReply' => true])
    @endif
    @if ($comment->replies !== [])
        <ol class="c-replies" data-teme-replies>
            @foreach ($comment->replies as $reply)
                @include('theme::partials.comment', ['comment' => $reply])
            @endforeach
        </ol>
    @endif
</li>
