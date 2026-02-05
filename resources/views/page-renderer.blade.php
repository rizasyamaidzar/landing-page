<!DOCTYPE html>
<html>

<head>
    <title>{{ $page->title }}</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    {{-- <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script> --}}
</head>

<body>

    @foreach ($page->sections ?? [] as $section)
        @includeIf('sections.' . $section['type'] . '.' . ($section['data']['variant'] ?? 'default'), [
            'data' => $section,
        ])
        {{-- @dd($section) --}}
    @endforeach

</body>

</html>
