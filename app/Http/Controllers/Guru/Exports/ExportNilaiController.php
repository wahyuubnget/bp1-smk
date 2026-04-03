<?php

namespace App\Http\Controllers\Guru\Exports;

use Illuminate\Support\Str;
use App\Exports\Report\Nilai;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;
use App\Models\{Kelas, Mapel, Siswa};

class ExportNilaiController extends Controller
{
    public function __invoke(Kelas $kelas, mapel $mapel)
    {
        $siswa = Siswa::with(['tugas' => function($query) {
            $query->whereIn('parent', Auth::user()->tugas->pluck('id'))->select('id','mapel_id','siswa_id','pertemuan');
        }, 'tugas.mapel:id,nm_mapel', 'tugas.nilai:tugas_id,nilai', 'kelas'])->where('kelas_id', $kelas->id)->get(['id', 'kelas_id', 'nis', 'nama']);
        $lastPertemuan = Auth::user()->tugas->where('mapel_id', $mapel->id)->max('pertemuan');
        foreach($siswa as $i => $sw){
            $formatsw[$i] = [
                'kelas' => $sw->kelas->kd_kelas,
                'nis' => $sw->nis,
                'nama' => $sw->nama,
                'mapel' => Str::lower($mapel->nm_mapel),
            ];

            for($j = 1; $j <= $lastPertemuan; $j++){
                $formatsw[$i]["p$j"] = '-';
                if($sw->tugas->where('pertemuan', $j)->count() > 0){
                    $formatsw[$i]["p$j"] = $sw->tugas->where('pertemuan', $j)->first()->nilai->nilai ?? '-';
                }
            }
        }
        return Excel::download(new Nilai(collect($formatsw)), "Laporan_Nilai_Kelas_{$formatsw[0]['kelas']}.xlsx");
    }
}