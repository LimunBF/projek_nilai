<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\GoogleAuthController; // <-- Import controller Auth
use App\Livewire\ClassroomManager;           // <-- Import Livewire Classroom
use App\Livewire\SubjectManager;           // <-- Import Livewire Subject

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
|
| Di sinilah Anda dapat mendaftarkan rute web untuk aplikasi Anda. Rute-rute
| ini dimuat oleh RouteServiceProvider dan semuanya akan
| ditugaskan ke grup middleware "web". Buat sesuatu yang hebat!
|
*/

// --- Rute Halaman Awal & Autentikasi ---
// (Ini adalah rute publik)
Route::get('/', function () {
    return view('welcome');
});

Route::get('/auth/google', [GoogleAuthController::class, 'redirectToGoogle'])->name('google.login');
Route::get('/auth/google/callback', [GoogleAuthController::class, 'handleGoogleCallback']);

// --- RUTE UNTUK GURU (ANDA) ---
// (Ini adalah rute privat yang dilindungi login)
Route::middleware(['auth'])->group(function () {
    
    // Halaman Dashboard
    Route::get('/dashboard', function() {
        // Otomatis arahkan ke manajemen kelas
        return redirect()->route('classrooms.index'); 
    })->name('dashboard');

    // Rute untuk mengelola Kelas
    Route::get('/classrooms', ClassroomManager::class)->name('classrooms.index');
    
    // Rute untuk mengelola Mata Pelajaran
    Route::get('/subjects', SubjectManager::class)->name('subjects.index');

    // Nanti kita tambahkan rute lain (manajemen siswa, tugas) di sini
});