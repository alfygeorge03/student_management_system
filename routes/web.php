<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\AttendanceController;

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('auth.login');
});

// Route::get('/dashboard', function () {
//     return view('admin.dashboard');
// })->middleware(['auth', 'verified'])->name('dashboard');
Route::get('/dashboard', function () {

    if(auth()->user()->role == 'admin'){

        return view('admin.dashboard');

    }
    elseif(auth()->user()->role == 'teacher'){

        return view('teachers.dashboard');

    }
    else{

        return view('students.dashboard');

    }

})->middleware(['auth'])->name('dashboard');

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


Route::resource('students', StudentController::class);

Route::get('/attendance', [AttendanceController::class, 'index'])
    ->name('attendance');
Route::post('/attendance/toggle', [AttendanceController::class, 'toggle']);
Route::post('/attendance/toggle', [AttendanceController::class, 'toggle'])
    ->name('attendance.toggle');

require __DIR__.'/auth.php';
