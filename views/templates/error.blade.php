{{-- Any other error. It leans on as little as it can, so it has little to fail on itself. @since 0.4.0 --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <div class="wrap">
        <div class="lost">
            <h1 class="headline">{{ __('Something went wrong') }}</h1>
            @if (($page->code ?? 500) >= 500)
                <p class="standfirst">{{ __('It’s on our side. Try again in a minute.') }}</p>
            @endif
            <a class="button" href="{{ $site->url }}">{{ __('Go to the home page') }}</a>
        </div>
    </div>
@endsection
