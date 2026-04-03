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
        $kelas = Auth::user()->kelas;
        $siswa = Siswa::with(['absens', 'absens.jadwal'])->whereIn('kelas_id', $kelas->pluck('id'))->orderBy('kelas_id', 'asc')->get();
        return view('frontend.guru.laporan.absensi', compact('kelas', 'siswa'));
    }
}
