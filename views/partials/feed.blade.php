{{--
    A list of stories with the sidebar beside it, given $items and $pagination.
    Optional: $heading, over the list; $level, the stories' heading level;
    $featured, pinned stories that come first; $snippets, a search's matched
    words, in the items' order.
    @since 0.4.0
--}}
<div class="wrap columns{{ \Illuminate\Support\Facades\Blade::check('regionHasContent', 'sidebar') ? ' has-aside' : '' }}">
    <div class="column-main">
        @if (($heading ?? '') !== '')
            <h2 class="section-title">{{ $heading }}</h2>
        @endif
        <div class="feed-list">
            @foreach ($featured ?? [] as $item)
                @include('theme::partials.card', ['item' => $item, 'as' => 'row', 'level' => $level ?? 2, 'snippetHtml' => null])
            @endforeach
            @foreach ($items as $item)
                @include('theme::partials.card', ['item' => $item, 'as' => 'row', 'level' => $level ?? 2, 'snippetHtml' => $snippets[$loop->index] ?? null])
                <x-teme::between-items :after="$loop->iteration" :last="$loop->last" />
            @endforeach
        </div>
        @include('theme::partials.pagination', ['pagination' => $pagination])
    </div>
    @regionHasContent('sidebar')
        <aside class="column-aside" aria-label="{{ __('Sidebar') }}"><x-teme::region name="sidebar" /></aside>
    @endregionHasContent
</div>
