{{-- A comment, given $comment and $withReply: who and when, the words, then its actions line, where core's script puts Edit. Its words are core's, escaped. --}}
<article class="c-comment"@if ($comment->legacyId !== null) id="comment-{{ $comment->legacyId }}"@endif aria-labelledby="c-{{ $comment->id }}-by c-{{ $comment->id }}-at{{ $comment->pending ? ' c-'.$comment->id.'-state' : '' }}">
    @if ($comment->pending)
        <p class="c-state" id="c-{{ $comment->id }}-state"><strong>{{ __('Awaiting moderation.') }}</strong> {{ __('Only you can see it until a moderator approves it.') }}</p>
    @endif
    <p class="c-who">
        <span class="c-name" id="c-{{ $comment->id }}-by">@if ($comment->url !== null)<a href="{{ $comment->url }}" rel="ugc nofollow">{{ $comment->name }}</a>@else{{ $comment->name }}@endif @if ($comment->byAuthor)<span class="c-badge">{{ __('Author') }}</span>@endif</span>
        @if ($comment->pending)
            <time id="c-{{ $comment->id }}-at" datetime="{{ $comment->iso }}">{{ $comment->dateText }}</time>
        @else
            <a class="c-time" href="{{ $comment->permalink }}"><time id="c-{{ $comment->id }}-at" datetime="{{ $comment->iso }}">{{ $comment->dateText }}</time><span class="sr-only">, {{ __(':name’s comment', ['name' => $comment->name]) }}</span></a>
        @endif
    </p>
    @if ($comment->isReply)
        <p class="c-inreply">{{ $comment->parentName === null ? __('In reply to a removed comment') : __('In reply to :name', ['name' => $comment->parentName]) }}</p>
    @endif
    <div class="teme-comment-body">{!! $comment->bodyHtml !!}</div>
    @if ($withReply && ! $comment->pending)
        @php($canReply = $comment->replyUrl !== null)
        <p class="c-actions" data-teme-actions="{{ $comment->name }}"@unless ($canReply) hidden @endunless>@if ($canReply)<a class="c-reply" href="{{ $comment->replyUrl }}" rel="nofollow" data-teme-reply="{{ $comment->id }}">{{ __('Reply') }}<span class="sr-only"> {{ __('to :name', ['name' => $comment->name]) }}</span></a>@endif</p>
    @endif
</article>
