@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold">Movies</h2>
        <a href="{{ route('movies.create') }}" class="inline-flex items-center gap-2 rounded-md bg-slate-900 text-white px-4 py-2 text-sm hover:bg-slate-800">
            <i class="fa-solid fa-plus"></i>Add Movie
        </a>
    </div>

    <div class="bg-white shadow-sm rounded-lg overflow-hidden">
        <table class="w-full text-sm">
            <thead class="bg-slate-100 text-slate-600">
                <tr>
                    <th class="text-left px-4 py-3">Poster</th>
                    <th class="text-left px-4 py-3">Title</th>
                    <th class="text-left px-4 py-3">Genre</th>
                    <th class="text-left px-4 py-3">Director</th>
                    <th class="text-left px-4 py-3">Release Year</th>
                    <th class="text-left px-4 py-3">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($movies as $movie)
                    <tr class="border-t">
                        <td class="px-4 py-3">
                            <img
                                src="{{ asset('storage/' . $movie->poster_path) }}"
                                alt="{{ $movie->title }} poster"
                                class="h-16 w-12 object-cover rounded"
                            >
                        </td>
                        <td class="px-4 py-3 font-medium">{{ $movie->title }}</td>
                        <td class="px-4 py-3">{{ $movie->genre }}</td>
                        <td class="px-4 py-3">{{ $movie->director }}</td>
                        <td class="px-4 py-3">{{ $movie->release_year }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-2">
                                <a href="{{ route('movies.show', $movie) }}" class="inline-flex items-center gap-1 text-slate-700 hover:text-slate-900">
                                    <i class="fa-solid fa-eye"></i>View
                                </a>
                                <a href="{{ route('movies.edit', $movie) }}" class="inline-flex items-center gap-1 text-blue-700 hover:text-blue-900">
                                    <i class="fa-solid fa-pen-to-square"></i>Edit
                                </a>
                                <form action="{{ route('movies.destroy', $movie) }}" method="POST" onsubmit="return confirm('Delete this movie?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="inline-flex items-center gap-1 text-rose-700 hover:text-rose-900">
                                        <i class="fa-solid fa-trash"></i>Delete
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-slate-500">
                            No movies added yet.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
