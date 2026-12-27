{{-- The way back up, given $crumbs, a breadcrumb trail whose last step is the page itself: that is left out, since its title is right below. @since 0.4.0 --}}
@if (count($crumbs ?? []) > 1)
    <nav class="trail" aria-label="{{ __('Breadcrumb') }}">
        <ol>
            @foreach (array_slice($crumbs, 0, -1) as $crumb)
                <li><a href="{{ $crumb->url }}">{{ $crumb->name }}</a></li>
            @endforeach
        </ol>
    </nav>
@endif
