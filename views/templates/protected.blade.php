{{-- An item behind a password: its title, core's line saying so, and core's form. @since 0.4.0 --}}
@extends('theme::layouts.base')
@section('no-ads', 'yes')

@section('main')
    <div class="wrap narrow">
        <h1 class="headline" id="page-h" tabindex="-1">{{ $page->title }}</h1>
        <p class="standfirst">{{ $page->lead() }}</p>
        <x-teme::password-form :page="$page" />
    </div>
@endsection
