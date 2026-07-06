<?php

namespace App\Http\Controllers\Guru;

use App\Models\{Tugas, Siswa, NilaiRapor, NilaiPsts, NilaiPsat};
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\Guru\NilaiRequest;
use Illuminate\Http\Request;

class NilaiController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | NILAI TUGAS (SUDAH ADA)
    |--------------------------------------------------------------------------
    */
    public function create(Tugas $tugas)
    {
        $tugasParent = Tugas::where('id', $tugas->parent)->first();

        return view(
            'frontend.guru.tugas.nilai.create',
            compact('tugas', 'tugasParent')
        );
    }

    public function store(NilaiRequest $request, Tugas $tugas)
    {
        $tugasParent = Tugas::whereParent($tugas->parent)->firstOrFail();

        Auth::user()->nilais()->updateOrCreate(
            [
                'tugas_id' => $tugas->id,
            ],
            [
                'nilai' => $request->nilai,
                'komentar_guru' => $request->komentar_guru,
            ]
        );

        $siswa = Siswa::findOrFail($tugas->siswa_id);

        $rapor = NilaiRapor::firstOrNew([
            'siswa_id' => $siswa->id,
            'kelas_id' => $siswa->kelas_id,
            'mapel_id' => $tugas->mapel_id,
        ]);

        $rapor->guru_id = Auth::user()->id;

        switch ((string)$tugas->pertemuan) {
            case '1':
                $rapor->sumatif1 = $request->nilai;
                break;

            case '2':
                $rapor->sumatif2 = $request->nilai;
                break;

            case '3':
                $rapor->sumatif3 = $request->nilai;
                break;

            default:
                $rapor->sumatif1 = $request->nilai;
                break;
        }

        $rapor->save();

        session()->flash('success', 'Nilai tugas berhasil ditambahkan');

        return redirect()->route('tugas.show', $tugasParent->parent);
    }

    /*
    |--------------------------------------------------------------------------
    | NILAI PSTS
    |--------------------------------------------------------------------------
    */
    public function psts()
    {
        $siswa = Siswa::with('kelas')->get();

        return view('frontend.guru.nilai.psts', compact('siswa'));
    }

    /*
    |--------------------------------------------------------------------------
    | NILAI PSAT
    |--------------------------------------------------------------------------
    */
    public function psat()
    {
        $siswa = Siswa::with('kelas')->get();

        return view('frontend.guru.nilai.psat', compact('siswa'));
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PSTS
    |--------------------------------------------------------------------------
    */
    public function storePsts(Request $request)
    {
        foreach ($request->nilai as $siswa_id => $nilai) {

            NilaiPsts::updateOrCreate(
                [
                    'siswa_id' => $siswa_id,
                ],
                [
                    'nilai' => $nilai,
                    'guru_id' => Auth::id(),
                ]
            );
        }

        return redirect()->back()->with('success', 'Nilai PSTS berhasil disimpan');
    }

    /*
    |--------------------------------------------------------------------------
    | SIMPAN PSAT
    |--------------------------------------------------------------------------
    */
    public function storePsat(Request $request)
    {
        foreach ($request->nilai as $siswa_id => $nilai) {

            NilaiPsat::updateOrCreate(
                [
                    'siswa_id' => $siswa_id,
                ],
                [
                    'nilai' => $nilai,
                    'guru_id' => Auth::id(),
                ]
            );
        }

        return redirect()->back()->with('success', 'Nilai PSAT berhasil disimpan');
    }
}