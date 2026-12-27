{{-- A person's picture, or their initials, given $person. Decoration: their name is always beside it. @since 0.4.0 --}}
@if ($person->picture !== null)
    <img class="avatar" src="{{ $person->picture['url'] }}" alt="" width="56" height="56" loading="lazy">
@else
    <span class="avatar" aria-hidden="true">{{ implode('', array_map(fn (string $word): string => mb_strtoupper(mb_substr($word, 0, 1)), array_slice(preg_split('/\s+/u', trim($person->name)) ?: [], 0, 2))) }}</span>
@endif
