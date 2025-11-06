<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\CareerController;
use App\Http\Controllers\StudentController;

Route::redirect('/', '/students'); // Home -> listado de estudiantes

Route::resource('careers', CareerController::class)->except(['show']);
Route::resource('students', StudentController::class)->except(['show']);

