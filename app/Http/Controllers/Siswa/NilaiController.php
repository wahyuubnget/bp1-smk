<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use App\Models\NilaiRapor;
use Illuminate\Support\Facades\Auth;

class NilaiController extends Controller
{
    public function index()
    {
        $nilai = NilaiRapor::with('mapel')
                    ->where('siswa_id', Auth::user()->id)
                    ->get();

        return view(
            'frontend.siswa.nilai.index',
            compact('nilai')
        );
    }
}