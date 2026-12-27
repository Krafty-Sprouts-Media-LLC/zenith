{{-- A category, tag, type or date: a band in its badge's colour with its name, words and topics, then its stories. @since 0.4.0 --}}
@extends('theme::layouts.base')

@section('main')
    @php($subject = $page->subject)
    <header class="band band-{{ crc32($subject?->title ?? '') % 4 + 1 }}">
        <div class="wrap">
            @include('theme::partials.trail', ['crumbs' => $page->breadcrumbs])
            <h1 class="headline">{{ $page->heading ?? $subject?->title ?? $site->name }}</h1>
            @if ($page->introHtml !== null)
                <div class="standfirst">{!! $page->introHtml !!}</div>
            @elseif (($subject?->description ?? '') !== '')
                <p class="standfirst">{{ $subject->description }}</p>
            @endif
            @if (($subject?->parent ?? null) !== null || ($subject?->children ?? []) !== [])
                <nav class="chips" aria-label="{{ __('Topics') }}">
                    @if ($subject->parent !== null)
                        <a href="{{ $subject->parent->url }}">{{ __('All :section', ['section' => $subject->parent->name]) }}</a>
                    @endif
                    @foreach ($subject->children as $topic)
                        <a href="{{ $topic->url }}">{{ $topic->name }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
    </header>
    @if ($page->items === [])
        <div class="wrap"><p class="empty">{{ __('Nothing here yet.') }}</p></div>
    @else
        @include('theme::partials.feed', ['items' => $page->items, 'pagination' => $page->pagination, 'level' => 2])
    @endif
@endsection
