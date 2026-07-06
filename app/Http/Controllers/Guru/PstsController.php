<?php

namespace App\Http\Controllers\Guru;

use App\Http\Controllers\Controller;
use App\Models\NilaiRapor;
use App\Models\Siswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class PstsController extends Controller
{
    /**
     * Menampilkan halaman input PSTS
     */
    public function index()
    {
        $guru = Auth::user();

        // Kelas yang diajar guru
        $kelas = $guru->kelas;

        // Siswa hanya dari kelas yang diajar guru
        $siswa = Siswa::with('nilaiRapor')
            ->whereIn('kelas_id', $kelas->pluck('id'))
            ->orderBy('kelas_id')
            ->orderBy('nama')
            ->get();

        return view('frontend.guru.nilai.psts', compact(
            'kelas',
            'siswa'
        ));
    }

    /**
     * Simpan nilai PSTS
     */
    public function store(Request $request)
    {
        $request->validate([
            'nilai' => 'required|array',
        ]);

        $guru = Auth::user();

        foreach ($request->nilai as $siswaId => $nilai) {

            $siswa = Siswa::find($siswaId);

            if (!$siswa) {
                continue;
            }

            /*
            |--------------------------------------------------------------------------
            | Cari mapel guru pada kelas siswa
            |--------------------------------------------------------------------------
            */

            $kelasGuru = $guru->kelas
                ->where('id', $siswa->kelas_id)
                ->first();

            if (!$kelasGuru) {
                continue;
            }

            $mapelId = $kelasGuru->pivot->mapel_id;

            /*
            |--------------------------------------------------------------------------
            | Simpan / Update nilai rapor
            |--------------------------------------------------------------------------
            */

            NilaiRapor::updateOrCreate(

                [
                    'siswa_id' => $siswa->id,
                    'kelas_id' => $siswa->kelas_id,
                    'mapel_id' => $mapelId,
                ],

                [
                    'guru_id' => $guru->id,
                    'psts'    => $nilai,
                ]

            );
        }

        return back()->with(
            'success',
            'Nilai PSTS berhasil disimpan.'
        );
    }
}