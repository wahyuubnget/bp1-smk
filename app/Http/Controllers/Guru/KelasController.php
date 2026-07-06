<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\{Absen, Jadwal, Materi, Siswa};

class KelasController extends Controller
{

    public function masuk($jadwalId)
    {
        $jadwal = Jadwal::where('id', decrypt($jadwalId))->first();

        if (waktuSekarang() >= $jadwal->jam_masuk && waktuSekarang() <= $jadwal->jam_keluar) {

            $siswa = Siswa::with(['siswaAbsenHariIni' => function ($q) use ($jadwal) {
                $q->where('jadwal_id', $jadwal->id);
            }])->where('kelas_id', $jadwal->kelas_id)->get();

            // =========================
            // HITUNG ABSENSI
            // =========================

            $siswaHadir = $siswa->filter(function ($s) {
                return optional($s->siswaAbsenHariIni)->status == 1;
            })->count();

            $siswaIzin = $siswa->filter(function ($s) {
                return optional($s->siswaAbsenHariIni)->status == 2;
            })->count();

            $siswaTidakHadir = $siswa->filter(function ($s) {
                return optional($s->siswaAbsenHariIni)->status == 0;
            })->count();

            // =========================

            $absen = Absen::where('guru_id', Auth::Id())
                ->where('jadwal_id', $jadwal->id)
                ->whereDate('created_at', now())
                ->first();

            return view('frontend.guru.kelas.masuk', compact(
                'siswa',
                'jadwal',
                'absen',
                'siswaHadir',
                'siswaIzin',
                'siswaTidakHadir'
            ));
        }

        return back();
    }

    public function storeAbsen()
    {
        $absen = collect(Absen::where('guru_id', Auth::Id())
            ->where('jadwal_id', request('jadwal'))
            ->whereDate('created_at', date('Y-m-d'))
            ->first());

        if ($absen->isNotEmpty()) {
            for ($i = 0; $i < count(request('siswa')); $i++) {

                Absen::updateOrCreate(
                    [
                        'siswa_id' => request('siswa')[$i],
                        'parent' => $absen['id']
                    ],
                    [
                        'parent' => request('parent'),
                        'status' => request('status')[$i],
                        'jadwal_id' => request('jadwal'),
                        'pertemuan' => request('pertemuan'),
                    ]
                );

            }

            return back()->with('success', 'Berhasil menyimpan data absen');
        }

        return back()->with('error', 'Ups!! Sepertinya anda belum membuat absen untuk hari ini');
    }

    public function materi($jadwalId)
    {

        $jadwal = Jadwal::where('id', decrypt($jadwalId))->firstOrFail();

        $materis = Materi::with(['mapel', 'kelas'])
            ->where('mapel_id', $jadwal->mapel_id)
            ->where('guru_id', $jadwal->guru_id)
            ->where('kelas_id', $jadwal->kelas_id)
            ->latest()->get();

        return view('frontend.guru.kelas.materi', compact('materis', 'jadwal'));
    }
}