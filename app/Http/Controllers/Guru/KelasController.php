<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Models\{Absen, Jadwal, Materi, Siswa};

class KelasController extends Controller
{

    public function masuk($jadwalId)
    {
        //parameter $jadwalId adalah id dari jadwal yang sudah di encrypt
        //dan kode dibawah untuk mencari jadwal dari param $jadwalId sekalian di decrypt var $jadwalId nya
        $jadwal = Jadwal::where('id', decrypt($jadwalId))->first();

        // Jika waktu pada jadwal sesuai maka jalankan code dibawah
        if (waktuSekarang() >= $jadwal->jam_masuk && waktuSekarang() <= $jadwal->jam_keluar) {

            // Code dibawah untuk menampilkan seluruh siswa yang berada di kelas yang sama dan dijadwal yang sama
            // Beserta menampilkan  absensi hari ini
            $siswa = Siswa::with(['siswaAbsenHariIni' => function ($q) use ($jadwal) {
                $q->where('jadwal_id', $jadwal->id);
            }])->where('kelas_id', $jadwal->kelas_id)->get();

            $siswaHadir = $siswa->where('siswaAbsenHariIni', '!=', null)->count();
            $siswaTidakHadir = $siswa->where('siswaAbsenHariIni', '==', null)->count();

            // Code dibawah untuk menampilkan data absen yang telah dibuat oleh guru untuk hari ini
            // dan akan digunakan untuk simpan rekap absen
            $absen = Absen::where('guru_id', Auth::Id())
                ->where('jadwal_id', $jadwal->id)
                ->whereDate('created_at', now())
                ->first();


            return view('frontend.guru.kelas.masuk', compact('siswa', 'jadwal', 'absen', 'siswaHadir', 'siswaTidakHadir'));
        }

        // Jika waktu pada jadwal tidak sesuai return back
        return back();
    }

    public function storeAbsen()
    {
        $absen = collect(Absen::where('guru_id', Auth::Id())
            ->where('jadwal_id', request('jadwal'))
            ->whereDate('created_at', date('Y-m-d'))
            ->first());

        //Jika parent absen belom dibuat jangan kasih create absen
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

        // return siswa::get();
        //Setelah di decrypt cari. apakah id ada di dalam table jadwal
        //jika ada tampilkan hanya 1
        $jadwal = Jadwal::where('id', decrypt($jadwalId))->firstOrFail();
        $materis = Materi::with(['mapel', 'kelas'])
            ->where('mapel_id', $jadwal->mapel_id)
            ->where('guru_id', $jadwal->guru_id)
            ->where('kelas_id', $jadwal->kelas_id)
            ->latest()->get();

        return view('frontend.guru.kelas.materi', compact('materis', 'jadwal'));
    }
}
