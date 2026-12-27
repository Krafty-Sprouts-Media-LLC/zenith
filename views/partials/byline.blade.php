{{-- Who wrote it and when, given $authors, $published and $publishedText; $readingMinutes when it is to be shown. @since 0.3.0 --}}
@if ($authors !== [])
    <span>{{ __('By') }} @foreach ($authors as $author){{ $loop->first ? '' : ($loop->last ? ' '.__('and').' ' : ', ') }}@if ($author->url !== '')<a href="{{ $author->url }}" rel="author">{{ $author->name }}</a>@else{{ $author->name }}@endif @endforeach</span>
    <span aria-hidden="true">·</span>
@endif
<time datetime="{{ $published->format(DATE_ATOM) }}">{{ $publishedText }}</time>
@if (($readingMinutes ?? null) !== null && ($themeSettings['show_reading_time'] ?? true))
    <span aria-hidden="true">·</span>
    <span>{{ trans_choice(':count min read', $readingMinutes, ['count' => $readingMinutes]) }}</span>
@endif
