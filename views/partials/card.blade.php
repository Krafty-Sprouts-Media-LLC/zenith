{{--
    One story. Expects $item; $as says how it is drawn: "lead" (the large story on
    top of the latest posts), "row" (the list, the default), "tile" (three in a
    row) or "mini" (beside an article).
    Optional: $level, the heading's level; $snippetHtml, a search's matched words.
    @since 0.3.0
--}}
@php
    $as ??= 'row';
    $level ??= 2;
    $small = in_array($as, ['mini', 'tile'], true);
@endphp
<article class="card card-{{ $as }}{{ $item->image !== null ? ' has-media' : '' }}">
    @if ($item->image !== null)
        <div class="card-media">
            <x-teme::image :id="$item->image->id" :context="['lead' => 'lead', 'row' => 'thumb', 'tile' => 'card', 'mini' => 'mini'][$as]" :priority="$as === 'lead'" :decorative="true" />
        </div>
    @endif
    <div class="card-text">
        @if ($as !== 'mini')
            @include('theme::partials.kicker', ['kicker' => $item->kicker])
        @endif
        <h{{ $level }} class="card-title">@if ($item->url !== '')<a href="{{ $item->url }}">{{ $item->title }}</a>@else{{ $item->title }}@endif</h{{ $level }}>
        @if (($snippetHtml ?? '') !== '')
            {{-- Core made the snippet and escaped its words. --}}
            <p class="standfirst">{!! $snippetHtml !!}</p>
        @elseif (! $small && ($words = $item->standfirst ?? $item->opening()) !== null && $words !== '')
            <p class="standfirst">{{ $words }}</p>
        @endif
        <p class="meta">@include('theme::partials.byline', ['authors' => $small ? [] : $item->authors, 'published' => $item->published, 'publishedText' => $item->publishedText, 'readingMinutes' => $item->readingMinutes])</p>
    </div>
</article>
