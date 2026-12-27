{{--
    Floor template: any kind of page without a template of its own.
    @since 0.1.0
    @since 0.2.0 Uses the site layout shell.
--}}
@extends('theme::layouts.base')

@section('main')
    <div class="wrap narrow">
        @unless ($isFront)
            <h1 class="headline">{{ $site->name }}</h1>
        @endunless
        @if ($site->tagline !== '')
            <p class="standfirst">{{ $site->tagline }}</p>
        @endif
    </div>
@endsection
