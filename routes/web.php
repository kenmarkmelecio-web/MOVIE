<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\StudentInfoController;

Route::get('/', function () {
    return view('welcome');
});

Route::resource('student-info', StudentInfoController::class)->only(['index', 'create', 'store']);
