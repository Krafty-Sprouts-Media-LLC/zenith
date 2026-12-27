{{-- A writer: their picture, name, role and what they chose to say of themselves, then their stories. @since 0.4.0 --}}
@extends('theme::layouts.base')

@section('main')
    @php($subject = $page->subject)
    <header class="band band-plain">
        <div class="wrap writer">
            @if ($subject?->image !== null)
                <x-teme::image :id="$subject->image->id" context="avatar" :decorative="true" />
            @endif
            <div>
                <p class="eyebrow">{{ __('Author') }}</p>
                <h1 class="headline">{{ $subject?->title }}</h1>
                @if (($subject?->role ?? '') !== '')
                    <p class="role">{{ $subject->role }}</p>
                @endif
                @foreach (array_filter([$subject?->description, $subject?->coverage]) as $words)
                    <p class="standfirst">{{ $words }}</p>
                @endforeach
                @if (($subject?->links ?? []) !== [])
                    <ul class="chips">@foreach ($subject->links as $link)<li><a href="{{ $link->url }}" rel="me noopener">{{ $link->label }}</a></li>@endforeach</ul>
                @endif
            </div>
        </div>
    </header>
    @if ($page->items === [])
        <div class="wrap"><p class="empty">{{ __('Nothing here yet.') }}</p></div>
    @else
        @include('theme::partials.feed', ['items' => $page->items, 'pagination' => $page->pagination, 'level' => 2])
    @endif
@endsection
