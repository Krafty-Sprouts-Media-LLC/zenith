{{--
    An item's comments, given $comments: how many, the thread, its pages, then core's form. Nothing while comments are
    off, or closed with none written. The form, its words and its rules are core's: the theme only styles it. Core's
    script finds the data-teme-* names, so they stay as they are.
    @since 0.4.0
--}}
@if ($comments !== null && ($comments->open || $comments->count > 0))
    <section class="comments" id="comments" aria-labelledby="comments-h">
        <h2 id="comments-h" data-teme-count="{{ $comments->count }}">{{ $comments->count === 0 ? __('Comments') : ($comments->count === 1 ? __('1 comment') : __(':count comments', ['count' => \Illuminate\Support\Number::format($comments->count, locale: app()->getLocale())])) }}</h2>
        @if ($comments->count === 0)
            <p class="quiet" data-teme-empty>{{ __('No comments yet. Start the conversation.') }}</p>
        @endif
        <ol class="thread" data-teme-thread data-teme-depth="{{ $comments->depth }}"@if ($comments->items === []) hidden @endif>
            @foreach ($comments->items as $comment)
                @include('theme::partials.comment', ['comment' => $comment])
            @endforeach
        </ol>
        @if ($comments->total > 1)
            @include('theme::partials.pagination', ['pagination' => $comments->pagination, 'label' => __('Pages of comments'), 'back' => __('Older'), 'on' => __('Newer')])
        @endif
        @if ($comments->form !== null)
            <x-teme::comment-form :form="$comments->form" />
        @else
            <p class="quiet">{{ __('Comments are closed.') }}</p>
            <x-teme::thread-script />
        @endif
    </section>
@endif
