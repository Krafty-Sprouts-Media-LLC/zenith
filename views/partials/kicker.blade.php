{{-- Primary category as a badge link, given $kicker. Its pastel comes from its name, so a category keeps one colour on every page. @since 0.3.0 --}}
@if ($kicker !== null)
    <p class="kicker"><a class="badge badge-{{ crc32($kicker->name) % 4 + 1 }}" href="{{ $kicker->url }}">{{ $kicker->name }}</a></p>
@endif
