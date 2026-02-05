<section>
    <h2>Features</h2>

    <div>
        {{-- @dd($section) --}}
        @foreach ($section['data']['items'] as $item)
            <div class="grid grid-cols-3 gap-4">
                {{-- <div class=""> --}}
                <h4>{{ $item['title'] }}</h4>
                <p>{{ $item['description'] }}</p>
                {{-- </div> --}}
            </div>
        @endforeach
    </div>
</section>
