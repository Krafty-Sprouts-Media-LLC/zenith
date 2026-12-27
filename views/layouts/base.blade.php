{{--
    Page shell: document, the top ad place, sticky header, one <main>, footer.
    A template with nothing to read sets a "no-ads" section and has no ad.
    @since 0.2.0
--}}
<x-teme::document>
    <div class="site">
        @unless ($__env->hasSection('no-ads'))
            @regionHasContent('ad-top')
                <div class="ad-top"><x-teme::region name="ad-top" /></div>
            @endregionHasContent
        @endunless
        @include('theme::partials.site-header')
        <main id="main" class="site-main" tabindex="-1">
            @yield('main')
        </main>
        @include('theme::partials.site-footer')
    </div>
</x-teme::document>
