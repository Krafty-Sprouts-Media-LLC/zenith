{{-- An item's shown fields, label and value, given $fields. Nothing when there are none. @since 0.4.0 --}}
@if ($fields !== [])
    <dl class="fields">
        @foreach ($fields as $field)
            <div>
                <dt>{{ $field->label }}</dt>
                <dd>@if ($field->image !== null)<x-teme::image :id="$field->image->id" context="content" :alt="$field->image->alt" :decorative="$field->image->decorative" />@elseif ($field->url !== null)<a href="{{ $field->url }}">{{ $field->text }}</a>@else{!! implode('<br>', array_map('e', preg_split('/\R/', $field->text) ?: [])) !!}@endif</dd>
            </div>
        @endforeach
    </dl>
@endif
