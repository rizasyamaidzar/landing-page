<section>
    <h1 class="text-red-600 text-3xl">{{ $section['data']['title'] }}</h1>
    <p>{{ $section['data']['subtitle'] ?? '' }}</p>
    {{-- @dd($section['data']) --}}
    @if (!empty($section['data']['button_text']))
        <a href="{{ $section['data']['button_link'] }}">
            {{ $section['data']['button_text'] }}
        </a>
    @endif
</section>
