@extends('layouts.app')

@section('content')
    <div class="flex items-center justify-between mb-4">
        <h2 class="text-xl font-semibold">Add Movie</h2>
        <a href="{{ route('movies.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Back</a>
    </div>

    @if ($errors->any())
        <div class="mb-6 rounded-md bg-rose-50 border border-rose-200 px-4 py-3 text-rose-800">
            <ul class="list-disc list-inside">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('movies.store') }}" method="POST" enctype="multipart/form-data" class="bg-white shadow-sm rounded-lg p-6 space-y-4">
        @csrf

        <div>
            <label class="block text-sm font-medium mb-1">Movie Title</label>
            <input type="text" name="title" value="{{ old('title') }}" class="w-full rounded-md border-slate-300" required>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Genre</label>
            <input type="text" name="genre" value="{{ old('genre') }}" class="w-full rounded-md border-slate-300" required>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Director</label>
            <input type="text" name="director" value="{{ old('director') }}" class="w-full rounded-md border-slate-300" required>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Release Year</label>
            <input type="number" name="release_year" value="{{ old('release_year') }}" class="w-full rounded-md border-slate-300" required>
        </div>

        <div>
            <label class="block text-sm font-medium mb-1">Poster (Image Upload)</label>
            <input type="file" name="poster" class="w-full" accept="image/*" required>
        </div>

        <div class="flex items-center gap-3">
            <button type="submit" class="inline-flex items-center gap-2 rounded-md bg-slate-900 text-white px-4 py-2 text-sm hover:bg-slate-800">
                <i class="fa-solid fa-plus"></i>Save Movie
            </button>
            <a href="{{ route('movies.index') }}" class="text-sm text-slate-600 hover:text-slate-900">Cancel</a>
        </div>
    </form>
@endsection
