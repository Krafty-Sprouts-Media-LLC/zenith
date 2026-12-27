{{-- The search: its field filled in, how many were found and where, then each result with the words that matched. @since 0.4.0 --}}
@extends('theme::layouts.base')

@section('main')
    @php
        $search = $page->search;
        $results = $search?->results ?? [];
        $kinds = $search?->sections ?? [];
        $number = fn (int $count): string => (string) \Illuminate\Support\Number::format($count, locale: app()->getLocale());
    @endphp
    <header class="band band-plain">
        <div class="wrap">
            <h1 class="headline">{{ __('Search') }}</h1>
            <x-teme::search-overlay id="page-search" class="search search-big" :value="$search?->query ?? ''" />
            <p class="found" role="status">
                @if ($search === null || $search->empty)
                    {{ __('Type a word or two to search the site.') }}
                @elseif ($results === [])
                    {{ __('Nothing matched “:query”. Try fewer words, or check the spelling.', ['query' => $search->query]) }}
                @elseif ($search->totalCapped)
                    {{ __('More than :count results', ['count' => $number($search->total)]) }}
                @else
                    {{ $search->total === 1 ? __('1 result') : __(':count results', ['count' => $number($search->total)]) }}
                @endif
            </p>
            @if (count($kinds) > 1)
                <nav class="chips" aria-label="{{ __('Kinds of result') }}">
                    <a href="{{ $search->allUrl }}"@if ($search->section === null) aria-current="page"@endif>{{ __('All') }}</a>
                    @foreach ($kinds as $kind)
                        <a href="{{ $kind->url }}"@if ($kind->current) aria-current="page"@endif>{{ $kind->label }}</a>
                    @endforeach
                </nav>
            @endif
        </div>
    </header>
    @if ($results !== [])
        @include('theme::partials.feed', ['items' => array_map(fn ($result) => $result->item, $results), 'snippets' => array_map(fn ($result): string => $result->snippetHtml, $results), 'pagination' => $page->pagination, 'level' => 2])
    @endif
@endsection
