<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Movie Collection</title>

    @if (file_exists(public_path('hot')) || file_exists(public_path('build/manifest.json')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/tailwindcss@3.4.4/dist/tailwind.min.css">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" integrity="sha512-3N6R6E8i7tZJ3cLMmHYp8X5P3lXk25YfQ0BDZZq6Q/6hQazJx6vNT6G1P8c5i4PcQxwq5j1jUqVxV5mO5F2xUg==" crossorigin="anonymous" referrerpolicy="no-referrer">
    @endif
</head>
<body class="bg-slate-100 text-slate-900 min-h-screen">
    <div class="max-w-6xl mx-auto px-4 py-8">
        <div class="flex items-center justify-between mb-6">
            <h1 class="text-2xl font-semibold">Movie Collection System</h1>
            <a href="{{ route('movies.index') }}" class="text-sm text-slate-600 hover:text-slate-900">
                <i class="fa-solid fa-film mr-2"></i>All Movies
            </a>
        </div>

        @if (session('success'))
            <div class="mb-6 rounded-md bg-emerald-50 border border-emerald-200 px-4 py-3 text-emerald-800">
                <i class="fa-solid fa-circle-check mr-2"></i>{{ session('success') }}
            </div>
        @endif

        @yield('content')
    </div>
</body>
</html>
