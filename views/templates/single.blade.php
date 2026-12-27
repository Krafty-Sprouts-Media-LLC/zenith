{{--
    An article: its picture beside its title, then the text, with related stories,
    the sidebar and an ad place beside it. On a phone those come after the text.
    @since 0.1.0
    @since 0.4.0 The full article layout.
--}}
@extends('theme::layouts.base')

@section('main')
    @php
        $has = fn (string $region): bool => \Illuminate\Support\Facades\Blade::check('regionHasContent', $region);
        $related = ($themeSettings['show_related'] ?? true) ? $page->related : [];
    @endphp
    <div class="wrap">
        @include('theme::partials.trail', ['crumbs' => $page->breadcrumbs])
        <article>
            @include('theme::partials.article-head')
            <div class="columns{{ $related !== [] || $has('sidebar') || $has('ad-beside') ? ' has-aside' : ' alone' }}">
                <div class="column-main">
                    @include('theme::partials.fields', ['fields' => $page->shownFields('before')])
                    <div class="prose">{!! $page->bodyHtml !!}</div>
                    @include('theme::partials.fields', ['fields' => $page->shownFields('after')])
                    @if ($page->tags !== [])
                        <ul class="tags" aria-label="{{ __('Tags') }}">
                            @foreach ($page->tags as $tag)
                                <li><a href="{{ $tag->url }}" rel="tag">{{ $tag->name }}</a></li>
                            @endforeach
                        </ul>
                    @endif
                    @if ($themeSettings['show_author_box'] ?? true)
                        @include('theme::partials.author-box', ['authors' => $page->authors])
                    @endif
                    <x-teme::region name="after-content" />
                    @include('theme::partials.comments', ['comments' => $page->comments])
                </div>
                @if ($related !== [] || $has('sidebar') || $has('ad-beside'))
                    <aside class="column-aside" aria-label="{{ __('Sidebar') }}">
                        <x-teme::region name="sidebar" />
                        @if ($related !== [])
                            <section class="aside-list" aria-labelledby="related-h">
                                <h2 id="related-h">{{ __('Related') }}</h2>
                                @foreach ($related as $entry)
                                    @include('theme::partials.card', ['item' => $entry['item'], 'as' => 'mini', 'level' => 3])
                                @endforeach
                            </section>
                        @endif
                        <div class="ad-beside"><x-teme::region name="ad-beside" /></div>
                    </aside>
                @endif
            </div>
        </article>
    </div>
@endsection
