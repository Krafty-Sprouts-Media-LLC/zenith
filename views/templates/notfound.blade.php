{{-- Nothing at this address: said plainly, with a search, the way home and the newest stories. @since 0.4.0 --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <div class="wrap">
        <div class="lost">
            <p class="lost-number" aria-hidden="true">404</p>
            <h1 class="headline">{{ __('We couldn’t find that page') }}</h1>
            <p class="standfirst">{{ __('It may have moved, or the address may have a typo. Try a search, or start from the home page.') }}</p>
            <x-teme::search-overlay id="page-search" class="search search-big" />
            <a class="button" href="{{ $language->home ?? $site->url }}">{{ __('Go to the home page') }}</a>
        </div>
        @if ($page->latest !== [])
            <section aria-labelledby="newest">
                <h2 class="section-title" id="newest">{{ __('Latest stories') }}</h2>
                <div class="tiles">
                    @foreach (array_slice($page->latest, 0, 3) as $item)
                        @include('theme::partials.card', ['item' => $item, 'as' => 'tile', 'level' => 3])
                    @endforeach
                </div>
            </section>
        @endif
    </div>
@endsection
