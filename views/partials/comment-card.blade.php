{{-- A comment, given $comment and $withReply: who wrote it and when, their words, which core has escaped, then its actions, where core's script puts Edit for a moderator. @since 0.4.0 --}}
<article class="comment"@if ($comment->legacyId !== null) id="comment-{{ $comment->legacyId }}"@endif aria-labelledby="c-{{ $comment->id }}-by c-{{ $comment->id }}-at{{ $comment->pending ? ' c-'.$comment->id.'-state' : '' }}">
    @if ($comment->pending)
        <p class="waiting" id="c-{{ $comment->id }}-state"><strong>{{ __('Awaiting moderation.') }}</strong> {{ __('Only you can see it until a moderator approves it.') }}</p>
    @endif
    <header>
        <span class="initials" aria-hidden="true">{{ $comment->initials }}</span>
        <p>
            <b id="c-{{ $comment->id }}-by">@if ($comment->url !== null)<a href="{{ $comment->url }}" rel="ugc nofollow">{{ $comment->name }}</a>@else{{ $comment->name }}@endif @if ($comment->byAuthor)<span class="by-writer">{{ __('Author') }}</span>@endif</b>
            @if ($comment->pending)
                <time id="c-{{ $comment->id }}-at" datetime="{{ $comment->iso }}">{{ $comment->dateText }}</time>
            @else
                <a href="{{ $comment->permalink }}"><time id="c-{{ $comment->id }}-at" datetime="{{ $comment->iso }}">{{ $comment->dateText }}</time><span class="sr-only">, {{ __(':name’s comment', ['name' => $comment->name]) }}</span></a>
            @endif
        </p>
    </header>
    @if ($comment->isReply)
        <p class="sr-only">{{ $comment->parentName === null ? __('In reply to a removed comment') : __('In reply to :name', ['name' => $comment->parentName]) }}</p>
    @endif
    <div class="teme-comment-body">{!! $comment->bodyHtml !!}</div>
    @if ($withReply && ! $comment->pending)
        <p class="actions" data-teme-actions="{{ $comment->name }}"@if ($comment->replyUrl === null) hidden @endif>@if ($comment->replyUrl !== null)<a href="{{ $comment->replyUrl }}" rel="nofollow" data-teme-reply="{{ $comment->id }}">{{ __('Reply') }}<span class="sr-only"> {{ __('to :name', ['name' => $comment->name]) }}</span></a>@endif</p>
    @endif
</article>
