<?php

namespace App\Http\Controllers;

use App\Models\StudentInfo;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\File;

class StudentInfoController extends Controller
{
    public function index()
    {
        $students = StudentInfo::latest()->get();

        return view('form', [
            'students' => $students,
        ]);
    }

    public function create()
    {
        return redirect()->route('student-info.index');
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'id_2x2' => ['required', 'string', 'max:255'],
            'birthdate' => ['required', 'date'],
            'email' => ['required', 'email', 'max:255'],
            'image' => ['required', 'image', 'mimes:jpg,jpeg,png', 'max:2048'],
        ]);

        $imagesPath = public_path('images');
        File::ensureDirectoryExists($imagesPath);

        $imageName = time() . '_' . $request->file('image')->getClientOriginalName();
        $request->file('image')->move($imagesPath, $imageName);

        StudentInfo::create([
            'name' => $validated['name'],
            'id_2x2' => $validated['id_2x2'],
            'birthdate' => $validated['birthdate'],
            'email' => $validated['email'],
            'image' => $imageName,
        ]);

        return redirect()
            ->route('student-info.index')
            ->with('status', 'Student information saved.');
    }
}
