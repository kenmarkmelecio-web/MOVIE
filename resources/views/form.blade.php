<!doctype html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Info</title>
    <style>
        body { font-family: Arial, sans-serif; margin: 24px; }
        form { max-width: 600px; padding: 16px; border: 1px solid #ccc; border-radius: 8px; }
        label { display: block; margin-top: 12px; font-weight: 600; }
        input { width: 100%; padding: 8px; margin-top: 6px; }
        button { margin-top: 16px; padding: 10px 16px; }
        .grid { display: grid; grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); gap: 16px; margin-top: 24px; }
        .card { border: 1px solid #ddd; border-radius: 8px; padding: 12px; }
        .card img { width: 100%; height: 200px; object-fit: cover; border-radius: 6px; }
        .status { margin: 12px 0; color: #0a6; }
        .error { color: #b00; margin-top: 8px; }
    </style>
</head>
<body>
    <h1>Personal Information</h1>

    @if (session('status'))
        <div class="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
        <div class="error">
            {{ $errors->first() }}
        </div>
    @endif

    <form action="{{ route('student-info.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <label for="name">Name</label>
        <input id="name" name="name" type="text" value="{{ old('name') }}" required>

        <label for="id_2x2">2x2 Id</label>
        <input id="id_2x2" name="id_2x2" type="text" value="{{ old('id_2x2') }}" required>

        <label for="birthdate">Birthdate</label>
        <input id="birthdate" name="birthdate" type="date" value="{{ old('birthdate') }}" required>

        <label for="email">Email Address</label>
        <input id="email" name="email" type="email" value="{{ old('email') }}" required>

        <label for="image">Image</label>
        <input id="image" name="image" type="file" accept="image/*" required>

        <button type="submit">Save</button>
    </form>

    <div class="grid">
        @foreach ($students as $student)
            <div class="card">
                <img src="{{ asset('images/' . $student->image) }}" alt="{{ $student->name }}">
                <p><strong>Name:</strong> {{ $student->name }}</p>
                <p><strong>2x2 Id:</strong> {{ $student->id_2x2 }}</p>
                <p><strong>Birthdate:</strong> {{ $student->birthdate }}</p>
                <p><strong>Email:</strong> {{ $student->email }}</p>
            </div>
        @endforeach
    </div>
</body>
</html>
