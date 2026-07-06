<?php

namespace App\Http\Controllers\Guru\Laporan;

use App\Models\Siswa;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class LaporanNilaiController extends Controller
{
    public function __invoke()
    {
        $kelas = Auth::user()->kelas;

        $siswa = Siswa::with(['nilaiRapor'])
            ->whereIn('kelas_id', $kelas->pluck('id'))
            ->orderBy('kelas_id', 'asc')
            ->get();

        return view('frontend.guru.laporan.nilai', compact('kelas', 'siswa'));
    }
}