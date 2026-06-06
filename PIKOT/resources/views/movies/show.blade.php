@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold">Movie Details</h2>
        <a href="{{ route('movies.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Back</a>
    </div>

    <div class="bg-white shadow-sm rounded-lg p-6">
        <div class="flex flex-col md:flex-row gap-6">
            <img src="{{ asset('storage/' . $movie->poster_path) }}" alt="{{ $movie->title }} poster" class="h-60 w-40 object-cover rounded">
            <div class="space-y-2">
                <div>
                    <div class="text-sm text-slate-500">Title</div>
                    <div class="text-lg font-medium">{{ $movie->title }}</div>
                </div>
                <div>
                    <div class="text-sm text-slate-500">Genre</div>
                    <div>{{ $movie->genre }}</div>
                </div>
                <div>
                    <div class="text-sm text-slate-500">Director</div>
                    <div>{{ $movie->director }}</div>
                </div>
                <div>
                    <div class="text-sm text-slate-500">Release Year</div>
                    <div>{{ $movie->release_year }}</div>
                </div>
                <div class="pt-4 flex items-center gap-3">
                    <a href="{{ route('movies.edit', $movie) }}" class="inline-flex items-center gap-2 rounded-md bg-blue-700 text-white px-4 py-2 text-sm hover:bg-blue-600">
                        <i class="fa-solid fa-pen-to-square"></i>Edit
                    </a>
                    <form action="{{ route('movies.destroy', $movie) }}" method="POST" onsubmit="return confirm('Delete this movie?')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-rose-700 text-white px-4 py-2 text-sm hover:bg-rose-600">
                            <i class="fa-solid fa-trash"></i>Delete
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>
@endsection
