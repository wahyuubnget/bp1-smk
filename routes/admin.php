<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\Users\{GuruController, SiswaController};
use App\Http\Controllers\Admin\{DashboardController, KelasController, JadwalController, MapelController, JurusanController};

Route::middleware('auth:admin')->group(function () {

    Route::prefix('admin')->get('dashboard', DashboardController::class)->name('dashboard.admin');

    Route::prefix('management-user')->group(function () {
        // ** Guru **
        Route::delete('gurus', [GuruController::class, 'delete_checkbox']);
        Route::resource('gurus', GuruController::class);

        // ** SISWA **
        Route::delete('siswa', [SiswaController::class, 'delete_checkbox']);
        Route::resource('siswa', SiswaController::class);

    });

    
    // ** KELAS **
    Route::resource('kelas', KelasController::class)->except('show');

    // ** MATAPELAJARAN **
    // Route::get('mapels/search', [MapelController::class, 'search'])->name('mapels.search');
    Route::resource('mapels', MapelController::class)->except('show');

    // ** JURUSAN **
    Route::resource('jurusan', JurusanController::class)->except('show');

    // ** JADWAL **
    Route::prefix('jadwals')->group(function () {
        Route::get('jadwal-pengganti', [JadwalController::class, 'index'])->name('jadwals.pengganti');
        Route::get('get-guru-by-{kelas}', [JadwalController::class, 'getGuruByKelasId']);
        Route::get('get-mapel-by-{guru}', [JadwalController::class, 'getMapelByGuruId']);
    });
    Route::resource('jadwals', JadwalController::class)->except('show');
});
