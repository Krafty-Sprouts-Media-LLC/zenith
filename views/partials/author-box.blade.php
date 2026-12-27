{{-- About each of an article's writers who has written a bio, given $authors. @since 0.4.0 --}}
@foreach ($authors as $author)
    @if (($author->bio ?? '') !== '')
        <section class="author-box" aria-labelledby="author-{{ $loop->index }}">
            @include('theme::partials.avatar', ['person' => $author])
            <div>
                <h2 id="author-{{ $loop->index }}">{{ __('About :name', ['name' => $author->name]) }}</h2>
                <p>{{ $author->bio }}</p>
                @if ($author->url !== '')
                    <p><a href="{{ $author->url }}">{{ __('More from :name', ['name' => $author->name]) }}</a></p>
                @endif
            </div>
        </section>
    @endif
@endforeach
