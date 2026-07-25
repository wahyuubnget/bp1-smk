<?php

namespace App\Http\Controllers\Guru\Exports;

use App\Exports\Report\Absensi;
use App\Models\Kelas;
use App\Models\Mapel;
use Illuminate\Support\Str;
use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ExportAbsensiController extends Controller
{
    public function __invoke(Kelas $kelas, Mapel $mapel)
    {
        $siswa = Siswa::with([
            'absens' => function($query) {

                $query->whereIn(
                        'parent',
                        Auth::user()->absens->pluck('id')
                    )
                    ->select(
                        'id',
                        'siswa_id',
                        'pertemuan',
                        'status'
                    );

            },
            'kelas'
        ])
        ->where('kelas_id', $kelas->id)
        ->get([
            'id',
            'kelas_id',
            'nis',
            'nama'
        ]);


        $lastPertemuan = Auth::user()
            ->tugas
            ->where('mapel_id', $mapel->id)
            ->load('mapel')
            ->max('pertemuan');


        $formatsw = [];


        foreach($siswa as $i => $sw){

            $formatsw[$i] = [

                'kelas' => $sw->kelas->kd_kelas,

                'nis' => $sw->nis,

                'nama' => $sw->nama,

                'mapel' => Str::lower($mapel->nm_mapel),

            ];


            for($j = 1; $j <= $lastPertemuan; $j++){


                // default jika belum ada absensi
                $formatsw[$i]["p$j"] = '-';


                $absen = $sw->absens
                    ->where('pertemuan', $j)
                    ->first();


                if($absen){

                    // tampilkan langsung H / I / A
                    $formatsw[$i]["p$j"] = $absen->status;

                }

            }

        }


        return Excel::download(
            new Absensi(collect($formatsw)),
            "Laporan_Absensi_Kelas_{$kelas->kd_kelas}.xlsx"
        );
    }
}