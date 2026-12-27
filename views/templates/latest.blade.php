{{--
    Latest posts, at the home address or the posts page: on page 1 the lead story
    across the page, then pinned stories and the feed; later pages, the feed alone.
    @since 0.3.0
--}}
@extends('theme::layouts.base')

@section('main')
    @if (! $isFront)
        <div class="wrap"><h1 class="page-title">{{ $page->feed->subject?->title ?? __('Latest stories') }}</h1></div>
    @endif
    @if ($page->lead === null && $page->featured === [] && $page->feed->items === [])
        <div class="wrap"><p class="empty">{{ __('Nothing published yet.') }}</p></div>
    @else
        @if ($page->lead !== null)
            <div class="wrap lead-wrap">@include('theme::partials.card', ['item' => $page->lead, 'as' => 'lead', 'level' => 2])</div>
        @endif
        @if ($page->featured !== [] || $page->feed->items !== [])
            @include('theme::partials.feed', ['items' => $page->feed->items, 'featured' => $page->featured, 'pagination' => $page->feed->pagination, 'heading' => $isFront ? __('Latest stories') : '', 'level' => $isFront ? 3 : 2])
        @endif
    @endif
@endsection
