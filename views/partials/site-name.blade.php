{{-- The site's logo, or the Zenith colour mark and the site's name, as a link home. Beside the name the logo is decoration, so the name isn't read twice. @since 0.2.0 --}}
@php($named = $site->logo === null || (bool) ($themeSettings['show_name_with_logo'] ?? false))
<a href="{{ $language->home ?? $site->url }}" class="site-title-link">
    @if ($site->logo !== null)
        <x-teme::image :id="$site->logo->id" context="logo" :alt="$site->logo->alt" :decorative="$named" />
    @else
        <span class="site-mark" aria-hidden="true"></span>
    @endif
    @if ($named)
        <span>{{ $site->name }}</span>
    @endif
</a>
