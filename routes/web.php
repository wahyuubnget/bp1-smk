<?php

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\Auth\ForgotPasswordController;

use App\Http\Controllers\Guru\NilaiController;
use App\Http\Controllers\Guru\PstsController;
use App\Http\Controllers\Guru\PsatController;
use App\Http\Controllers\Guru\AbsenController;

use App\Http\Controllers\Siswa\DashboardController;
use App\Http\Controllers\Siswa\JadwalController;
use App\Http\Controllers\Siswa\KelasController;

Auth::routes([
    'register' => false,
    'reset' => false,
    'verify' => false,
    'confirm' => false,
    'forgot' => false
]);

Route::get('/', fn () => redirect(route('login')));


/*
|--------------------------------------------------------------------------
| AUTH RESET PASSWORD
|--------------------------------------------------------------------------
*/
Route::get('forgot-password', [ForgotPasswordController::class, 'showPageForgotPassword'])
    ->name('forgot.password');

Route::post('forgot-password', [ForgotPasswordController::class, 'sendEmail']);

Route::get('riset-password', [ForgotPasswordController::class, 'showPageRisetPassword'])
    ->name('riset.password');

Route::patch('riset-password', [ForgotPasswordController::class, 'updatePassword']);


/*
|--------------------------------------------------------------------------
| SISWA ROUTES
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:siswa', 'disable.back'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD SISWA
    |--------------------------------------------------------------------------
    */
    Route::prefix('user')->group(function () {

        Route::get('dashboard', [DashboardController::class, 'dashboard'])
            ->name('dashboard.siswa');

        Route::post('dashboard/update-profile', [DashboardController::class, 'updateProfile'])
            ->name('dashboard.siswa_updateProfile');
    });

    /*
    |--------------------------------------------------------------------------
    | JADWAL
    |--------------------------------------------------------------------------
    */
    Route::get('jadwal-pelajaran', [JadwalController::class, 'jadwalPelajaran'])
        ->name('jadwalPelajaran');

    /*
    |--------------------------------------------------------------------------
    | KELAS
    |--------------------------------------------------------------------------
    */
    Route::get('masuk/kelas/{jadwal}', [KelasController::class, 'masuk'])
        ->name('siswa.masukKelas');

    Route::post('kelas/absen', [KelasController::class, 'absen'])
        ->name('absen');

    Route::get('materi/{jadwal}', [KelasController::class, 'materi'])
        ->name('materi.sw');

    Route::get('assignment/{jadwal}', [KelasController::class, 'tugas'])
        ->name('tugas.sw');

    Route::get('send-assignment/{jadwal}/{tugas}', [KelasController::class, 'sendTugas'])
        ->name('sendTugas');

    Route::post('send-assignment/{jadwal}/{tugas}', [KelasController::class, 'store']);

    /*
    |--------------------------------------------------------------------------
    | NILAI SISWA
    |--------------------------------------------------------------------------
    */
    Route::get(
        'siswa/nilai',
        [App\Http\Controllers\Siswa\NilaiController::class, 'index']
    )->name('siswa.nilai');

    /*
    |--------------------------------------------------------------------------
    | RAPOR SISWA
    |--------------------------------------------------------------------------
    */
    Route::get(
        'siswa/rapor',
        [App\Http\Controllers\Siswa\RaporController::class, 'index']
    )->name('siswa.rapor');

    Route::get(
        'siswa/rapor/cetak',
        [App\Http\Controllers\Siswa\RaporController::class, 'cetak']
    )->name('siswa.rapor.cetak');
});


/*
|--------------------------------------------------------------------------
| GURU ROUTES (NILAI + ABSENSI)
|--------------------------------------------------------------------------
*/
Route::middleware(['auth:guru'])
    ->prefix('guru')
    ->group(function () {

    /*
    |--------------------------------------------------------------------------
    | NILAI PSTS
    |--------------------------------------------------------------------------
    */
    Route::get('nilai/psts', [PstsController::class, 'index'])
        ->name('guru.nilai.psts');

    Route::post('nilai/psts', [PstsController::class, 'store'])
        ->name('guru.nilai.psts.store');

    /*
    |--------------------------------------------------------------------------
    | NILAI PSAT
    |--------------------------------------------------------------------------
    */
    Route::get('nilai/psat', [PsatController::class, 'index'])
        ->name('guru.nilai.psat');

    Route::post('nilai/psat', [PsatController::class, 'store'])
        ->name('guru.nilai.psat.store');

    /*
    |--------------------------------------------------------------------------
    | ABSENSI
    |--------------------------------------------------------------------------
    */
    Route::get('absensi', [AbsenController::class, 'index'])
        ->name('absensi.index');

    Route::get('absensi/create/{jadwal}', [AbsenController::class, 'create'])
        ->name('absensi.create');

    Route::post('absensi/store', [AbsenController::class, 'store'])
        ->name('absensi.store');

    Route::get('absensi/edit/{id}', [AbsenController::class, 'edit'])
        ->name('absensi.edit');

    Route::post('absensi/update/{id}', [AbsenController::class, 'update'])
        ->name('absensi.update');

    Route::delete('absensi/delete/{id}', [AbsenController::class, 'destroy'])
        ->name('absensi.delete');

    Route::post('absensi/status/{id}', [AbsenController::class, 'updateStatus'])
        ->name('absensi.status');
});