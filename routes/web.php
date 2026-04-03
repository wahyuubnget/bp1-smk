<?php

use App\Http\Controllers\Auth\ForgotPasswordController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Siswa\DashboardController;
use App\Http\Controllers\Siswa\JadwalController;
use App\Http\Controllers\Siswa\KelasController;
use Illuminate\Support\Facades\Auth;

Auth::routes(['register' => false, 'reset' => false, 'verify' => false, 'confirm' => false, 'forgot' => false]);

Route::get('/',fn () => redirect(route('login')));

Route::get('forgot-password', [ForgotPasswordController::class, 'showPageForgotPassword'])->name('forgot.password');
Route::post('forgot-password', [ForgotPasswordController::class, 'sendEmail']);
Route::get('riset-password', [ForgotPasswordController::class, 'showPageRisetPassword'])->name('riset.password');
Route::patch('riset-password', [ForgotPasswordController::class, 'updatePassword']);

Route::middleware('auth:siswa', 'disable.back')->group(function () {
    Route::prefix('user')->get('dashboard', [DashboardController::class, 'dashboard'])->name('dashboard.siswa');
    Route::prefix('user')->post('dashboard/update-profile', [DashboardController::class, 'updateProfile'])->name('dashboard.siswa_updateProfile');

    Route::get('jadwal-pelajaran', [JadwalController::class, 'jadwalPelajaran'])->name('jadwalPelajaran');
    // Route::get('jadwal-pengganti', [JadwalController::class, 'jadwalPengganti'])->name('jadwalPengganti');

    Route::get('masuk/kelas/{jadwal}', [KelasController::class, 'masuk'])->name('siswa.masukKelas');
    Route::post('kelas/absen', [KelasController::class, 'absen'])->name('absen');
    Route::get('materi/{jadwal}', [KelasController::class, 'materi'])->name('materi.sw');
    Route::get('assignment/{jadwal}', [KelasController::class, 'tugas'])->name('tugas.sw');
    Route::get('send-assignment/{jadwal}/{tugas}', [KelasController::class, 'sendTugas'])->name('sendTugas');
    Route::post('send-assignment/{jadwal}/{tugas}', [KelasController::class, 'store']);
});
