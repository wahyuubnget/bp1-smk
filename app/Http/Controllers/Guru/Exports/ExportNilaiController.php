<?php

namespace App\Http\Controllers\Guru\Exports;

use App\Exports\Report\Nilai;
use App\Http\Controllers\Controller;
use App\Models\Kelas;
use App\Models\Mapel;
use App\Models\Siswa;
use App\Models\NilaiRapor;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Str;

class ExportNilaiController extends Controller
{
    public function __invoke(Kelas $kelas, Mapel $mapel)
    {
        $siswa = Siswa::where('kelas_id', $kelas->id)
            ->orderBy('nama')
            ->get();

        $data = [];

        foreach ($siswa as $i => $sw) {

            $rapor = NilaiRapor::where('siswa_id', $sw->id)
                ->where('kelas_id', $kelas->id)
                ->where('mapel_id', $mapel->id)
                ->first();

            $s1 = $rapor->sumatif1 ?? 0;
            $s2 = $rapor->sumatif2 ?? 0;
            $s3 = $rapor->sumatif3 ?? 0;

            $psts = $rapor->psts ?? 0;
            $psat = $rapor->psat ?? 0;

            /*
            |--------------------------------------------------------------------------
            | Hitung NA Sumatif
            |--------------------------------------------------------------------------
            */

            $nilai = array_filter([
                $s1,
                $s2,
                $s3
            ], function ($v) {
                return $v > 0;
            });

            $naSumatif = count($nilai)
                ? round(array_sum($nilai) / count($nilai))
                : 0;

            /*
            |--------------------------------------------------------------------------
            | Hitung Nilai Rapor
            |--------------------------------------------------------------------------
            */

            if ($psts > 0 && $psat > 0) {

                $nr = round(
                    ($naSumatif * 0.25)
                    + ($psts * 0.30)
                    + ($psat * 0.45)
                );

            } else {

                $nr = 0;

            }

            $data[] = [

                'kelas' => $kelas->kd_kelas,

                'nis' => $sw->nis,

                'nama' => $sw->nama,

                'mapel' => Str::title($mapel->nm_mapel),

                's1' => $s1,

                's2' => $s2,

                's3' => $s3,

                'na_sumatif' => $naSumatif,

                'psts' => $psts,

                'psat' => $psat,

                'nr' => $nr,

            ];
        }

        return Excel::download(
            new Nilai(collect($data)),
            'Laporan_Nilai_Kelas_' . $kelas->kd_kelas . '.xlsx'
        );
    }
}