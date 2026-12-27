{{-- A later page of an item's comments: which story, the way back to it, then the thread and the form. @since 0.4.0 --}}
@extends('theme::layouts.base')

@section('main')
    <div class="wrap narrow">
        <h1 class="headline">{{ __('Comments on “:title”', ['title' => $page->title]) }}</h1>
        <p class="found">{{ __('Page :current of :total', ['current' => $page->comments->current, 'total' => $page->comments->total]) }}</p>
        <p class="chips"><a href="{{ $page->url }}">{{ __('Read the story') }}</a></p>
        @include('theme::partials.comments', ['comments' => $page->comments])
    </div>
@endsection
