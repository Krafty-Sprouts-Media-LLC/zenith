{{--
    The top of an article: its picture beside the badge, title, standfirst and
    writers, from $page. The featured_image_style setting puts the picture above
    the text instead, or leaves it out.
    @since 0.4.0
--}}
@php
    $style = $themeSettings['featured_image_style'] ?? 'beside';
    $picture = $page->lead !== null && $page->leadIsFeatured && $style !== 'hidden' ? $page->lead : null;
@endphp
<header class="article-head{{ $picture !== null ? ' picture-'.$style : '' }}">
    @if ($picture !== null)
        <figure class="article-picture">
            <x-teme::image :id="$picture->id" :context="$style === 'wide' ? 'wide' : 'feature'" :priority="true" :alt="$picture->alt" :decorative="$picture->decorative" />
            @if (($picture->caption ?? '') !== '' || ($picture->credit ?? '') !== '')
                <figcaption>{{ $picture->caption }} @if (($picture->credit ?? '') !== '')<span class="credit">{{ $picture->credit }}</span>@endif</figcaption>
            @endif
        </figure>
    @endif
    <div class="article-title">
        @include('theme::partials.kicker', ['kicker' => $page->kicker])
        <x-teme::around-title where="before" />
        <h{{ $isFront ? 2 : 1 }} class="headline">{{ $page->title }}</h{{ $isFront ? 2 : 1 }}>
        <x-teme::around-title where="after" />
        @if (($page->standfirst ?? '') !== '')
            <p class="standfirst">{{ $page->standfirst }}</p>
        @endif
        <div class="writers">
            @if ($page->authors !== [])
                <span class="avatars">@foreach (array_slice($page->authors, 0, 3) as $person)@include('theme::partials.avatar', ['person' => $person])@endforeach</span>
            @endif
            <div class="writers-text">
                @if ($page->authors !== [])
                    <p class="writers-names">@foreach ($page->authors as $author){{ $loop->first ? '' : ($loop->last ? ' '.__('and').' ' : ', ') }}@if ($author->url !== '')<a href="{{ $author->url }}" rel="author">{{ $author->name }}</a>@else{{ $author->name }}@endif @endforeach</p>
                @endif
                <p class="meta">
                    <time datetime="{{ $page->published->format(DATE_ATOM) }}">{{ $page->publishedText }}</time>
                    @if ($page->updated !== null)
                        <span aria-hidden="true">·</span> <span>{{ __('Updated') }} <time datetime="{{ $page->updated->format(DATE_ATOM) }}">{{ $page->updatedText }}</time></span>
                    @endif
                    @if ($themeSettings['show_reading_time'] ?? true)
                        <span aria-hidden="true">·</span> <span>{{ trans_choice(':count min read', $page->readingMinutes, ['count' => $page->readingMinutes]) }}</span>
                    @endif
                </p>
            </div>
            @if ($themeSettings['show_share'] ?? true)
                <x-teme::share class="share" :title="$page->title" />
            @endif
        </div>
    </div>
</header>
