{{-- Numbered pages, given $pagination. $label names them, and $back and $on word Previous and Next, for a list such as comments that runs oldest first. @since 0.3.0 --}}
@if ($pagination->previous !== null || $pagination->next !== null)
    <nav class="pagination" aria-label="{{ $label ?? __('Pages') }}">
        <ol>
            @if ($pagination->previous !== null)
                <li><a href="{{ $pagination->previous }}" rel="prev">{{ $back ?? __('Previous') }}</a></li>
            @endif
            @foreach ($pagination->pages() as $link)
                <li @if (! $loop->first && ! $loop->last && $link['number'] !== null && abs($link['number'] - $pagination->current) > 1) class="far"@endif>
                    @if ($link['number'] === null)
                        <span class="gap" aria-hidden="true">…</span>
                    @elseif ($link['current'])
                        <span aria-current="page"><span class="sr-only">{{ __('Page') }} </span>{{ $link['number'] }}</span>
                    @else
                        <a href="{{ $link['url'] }}"><span class="sr-only">{{ __('Page') }} </span>{{ $link['number'] }}</a>
                    @endif
                </li>
            @endforeach
            @if ($pagination->next !== null)
                <li><a href="{{ $pagination->next }}" rel="next">{{ $on ?? __('Next') }}</a></li>
            @endif
        </ol>
    </nav>
@endif
