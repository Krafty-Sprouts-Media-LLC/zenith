{{-- A plain page, such as About or Contact: its title and text in one column, with no ads, no writer and nothing beside it. @since 0.4.0 --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <article class="wrap narrow">
        @include('theme::partials.trail', ['crumbs' => $page->breadcrumbs])
        <x-teme::around-title where="before" />
        <h{{ $isFront ? 2 : 1 }} class="headline">{{ $page->title }}</h{{ $isFront ? 2 : 1 }}>
        <x-teme::around-title where="after" />
        @if (($page->standfirst ?? '') !== '')
            <p class="standfirst">{{ $page->standfirst }}</p>
        @endif
        @if ($page->lead !== null && $page->leadIsFeatured)
            <figure class="article-picture"><x-teme::image :id="$page->lead->id" context="content" :priority="true" :alt="$page->lead->alt" :decorative="$page->lead->decorative" /></figure>
        @endif
        @include('theme::partials.fields', ['fields' => $page->shownFields('before')])
        <div class="prose">{!! $page->bodyHtml !!}</div>
        @include('theme::partials.fields', ['fields' => $page->shownFields('after')])
        @include('theme::partials.comments', ['comments' => $page->comments])
    </article>
@endsection
