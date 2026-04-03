<?php

namespace App\Http\Controllers\Guru\Exports;

use App\Exports\Report\Absensi;
use App\Models\Kelas;
use App\Models\Nilai;
use App\Models\Mapel;
use Illuminate\Support\Str;
use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Siswa;
use Illuminate\Support\Facades\Auth;
use Maatwebsite\Excel\Facades\Excel;

class ExportAbsensiController extends Controller
{
    public function __invoke(Kelas $kelas, Mapel $mapel)
    {
        $siswa = Siswa::with(['absens' => function($query) {
            $query->whereIn('parent', Auth::user()->absens->pluck('id'))->select('id','siswa_id','pertemuan', 'status');
        }, 'kelas'])->where('kelas_id', $kelas->id)->get(['id', 'kelas_id', 'nis', 'nama']);

        $lastPertemuan = Auth::user()->tugas->where('mapel_id', $mapel->id)->load('mapel')->max('pertemuan');

        foreach($siswa as $i => $sw){
            $formatsw[$i] = [
                'kelas' => $sw->kelas->kd_kelas,
                'nis' => $sw->nis,
                'nama' => $sw->nama,
                'mapel' => Str::lower($mapel->nm_mapel),
            ];
            for($j = 1; $j <= $lastPertemuan; $j++){
                $formatsw[$i]["p$j"] = '-';
                if($sw->absens->where('pertemuan', $j)->count() > 0){
                    $formatsw[$i]["p$j"] = $sw->absens->where('pertemuan', $j)->first()->status ? 'v' : '-';
                }
            }
        }

        return Excel::download(new Absensi(collect($formatsw)), "Laporan_Absensi_Kelas_{$formatsw[0]['kelas']}.xlsx");
    }
}
