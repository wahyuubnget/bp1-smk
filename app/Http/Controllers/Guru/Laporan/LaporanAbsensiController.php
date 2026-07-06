<?php

namespace App\Http\Controllers\Guru\Laporan;

use App\Models\Siswa;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LaporanAbsensiController extends Controller
{
    public function __invoke(Request $request)
    {
        // ambil kelas yang dimiliki guru login
        $kelas = Auth::user()->kelas ?? collect();

        // ambil ID kelas biar query lebih ringan
        $kelasIds = $kelas->pluck('id');

        // ambil siswa + relasi absensi + jadwal
        $siswa = Siswa::with([
                'absens',
                'absens.jadwal'
            ])
            ->whereIn('kelas_id', $kelasIds)
            ->orderBy('kelas_id', 'asc')
            ->orderBy('nama', 'asc')
            ->get();

        return view('frontend.guru.laporan.absensi', [
            'kelas' => $kelas,
            'siswa' => $siswa
        ]);
    }
}