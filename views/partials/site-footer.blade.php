{{-- Footer: mark, footer menu, colour scheme, copyright. @since 0.2.0 --}}
<footer class="site-footer">
    <div class="wrap footer-inner">
        <a href="{{ $language->home ?? $site->url }}" class="footer-brand">
            <span class="site-mark" aria-hidden="true"></span>
            <span>{{ $site->name }}</span>
        </a>
        <x-teme::navigation slot="footer" :label="__('Footer')" />
        <div class="footer-end">
            <x-teme::scheme-switch class="scheme" />
            <p class="copyright">© {{ $site->year }} {{ $site->name }}</p>
        </div>
    </div>
</footer>
