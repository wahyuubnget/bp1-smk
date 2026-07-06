<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\NilaiRapor;
use Illuminate\Support\Facades\Auth;

class RaporController extends Controller
{
    public function index()
    {
        $rapor = NilaiRapor::with('mapel')
                    ->where('siswa_id', Auth::user()->id)
                    ->get();

        return view(
            'frontend.siswa.rapor.index',
            compact('rapor')
        );
    }

    public function cetak()
    {
        $rapor = NilaiRapor::with('mapel')
                    ->where('siswa_id', Auth::user()->id)
                    ->get();

        return view(
            'frontend.siswa.rapor.pdf',
            compact('rapor')
        );
    }
}