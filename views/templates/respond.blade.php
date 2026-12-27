{{-- Core's pages about writing a comment: the reply page when there is no script, and the answer to a form sent without one. Every word is core's, from $page, so the theme can't misstate what happened. @since 0.4.0 --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <div class="wrap narrow">
        <h1 class="headline" id="page-h" tabindex="-1">{{ $page->heading }}</h1>
        {{-- Core built each of these lines and escaped the words in it. --}}
        @foreach ($page->lead as $line)
            <p class="standfirst">{!! $line !!}</p>
        @endforeach
        @if ($page->hint !== null)
            <p class="found">{{ $page->hint }}</p>
        @endif
        <div class="comments">
            @if ($page->context !== null)
                @include('theme::partials.comment-card', ['comment' => $page->context, 'withReply' => false])
            @endif
            @if ($page->echoHtml !== null)
                <section class="comment" aria-labelledby="wrote"><h2 id="wrote">{{ __('What you wrote') }}</h2><div class="teme-comment-body">{!! $page->echoHtml !!}</div></section>
            @endif
            @if ($page->keep !== null)
                <div class="teme-field"><label for="keep">{{ __('Your comment') }}</label><textarea id="keep" rows="6" readonly>{{ $page->keep }}</textarea></div>
            @endif
            @if ($page->form !== null)
                <x-teme::comment-form :form="$page->form" />
            @endif
            @if ($page->links !== [])
                <ul class="chips">@foreach ($page->links as $link)<li><a href="{{ $link['href'] }}">{{ $link['text'] }}</a></li>@endforeach</ul>
            @endif
        </div>
    </div>
@endsection
