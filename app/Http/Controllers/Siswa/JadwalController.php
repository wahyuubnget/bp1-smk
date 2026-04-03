<?php

namespace App\Http\Controllers\Siswa;

use App\Models\Jadwal;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\Controller;

class JadwalController extends Controller
{
    public function jadwalPelajaran()
    {
        $jadwals = Jadwal::with('mapel','kelas','guru')->where('kelas_id', Auth::user()->kelas_id)->get();

        return view('frontend.siswa.jadwal.jadwal_pelajaran', [
            'jadwals' => $jadwals,
            'day' => hariIndo()
        ]);
    }

    public function jadwalPengganti()
    {
        $jadwals = Jadwal::with(['mapel', 'kelas'])
            ->where('kelas_id', Auth::user()->kelas_id)->get();


        return view('frontend.siswa.jadwal.jadwal_pengganti', compact('jadwals'));
    }
}
