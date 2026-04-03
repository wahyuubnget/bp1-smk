<?php

namespace App\Http\Controllers\guru;

use App\Models\{Guru, Jadwal};
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;

class JadwalController extends Controller
{
    public function jadwalMengajar()
    {
        $jadwals = Jadwal::with('guru', 'mapel','kelas')->where('guru_id', Auth::Id())->get();

        return view('frontend.guru.jadwal.jadwal_mengajar', [
            'jadwals' => $jadwals,
        ]);
    }

    public function jadwalMengajarPengganti()
    {
        $gurus = Guru::get()->load(['mapels', 'kelas']);

        $jadwals = Jadwal::with(['mapel', 'kelas'])
            ->where('kelas_id', Auth::user()->kelas_id)->get();


        return view('frontend.guru.jadwal.jadwal_pengganti', compact('gurus', 'jadwals'));
    }
}
