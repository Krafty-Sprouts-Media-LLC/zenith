{{-- One place in a thread, given $comment: a comment, one that was removed, or a link from another site, with its replies under it. @since 0.4.0 --}}
<li id="comment-{{ $comment->id }}" data-teme-comment="{{ $comment->id }}">
    @if ($comment->removed)
        <p class="comment quiet"@if ($comment->legacyId !== null) id="comment-{{ $comment->legacyId }}"@endif>{{ __('This comment was removed.') }}</p>
    @elseif ($comment->kind !== 'comment')
        <p class="comment quiet"@if ($comment->legacyId !== null) id="comment-{{ $comment->legacyId }}"@endif>{{ __('Linked from') }} <a href="{{ $comment->url }}" rel="ugc nofollow">{{ $comment->name }}</a> <time datetime="{{ $comment->iso }}">{{ $comment->dateText }}</time></p>
    @else
        @include('theme::partials.comment-card', ['comment' => $comment, 'withReply' => true])
    @endif
    @if ($comment->replies !== [])
        <ol data-teme-replies>
            @foreach ($comment->replies as $reply)
                @include('theme::partials.comment', ['comment' => $reply])
            @endforeach
        </ol>
    @endif
</li>
