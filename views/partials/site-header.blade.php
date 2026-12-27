{{--
    Sticky header: logo or name, primary menu, search.
    Wide nav and narrow <details>: CSS chooses, with no script of the theme's.
    @since 0.2.0
--}}
<header class="site-header">
    <div class="wrap header-inner">
        @if ($isFront)
            <h1 class="site-title">@include('theme::partials.site-name')</h1>
        @else
            <p class="site-title">@include('theme::partials.site-name')</p>
        @endif

        <div class="nav-wide">
            <x-teme::navigation slot="primary" :label="__('Primary')" />
        </div>

        <x-teme::search-overlay id="search-wide" class="search search-wide" />

        <details class="nav-narrow">
            <summary>{{ __('Menu') }}</summary>
            <div class="nav-narrow-body">
                <x-teme::search-overlay id="search-narrow" class="search" />
                <x-teme::navigation slot="primary" :label="__('Primary')" />
            </div>
        </details>
    </div>
</header>
