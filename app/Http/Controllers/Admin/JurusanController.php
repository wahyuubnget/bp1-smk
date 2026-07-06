<?php

namespace App\Http\Controllers\Admin;

use App\Models\Jurusan;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\JurusanRequest;
use App\Traits\Search;

class JurusanController extends Controller
{
    use Search;
    
    public function index()
    {
        if(request('q')) {
            return $this->search(Jurusan::class, 'backend.jurusan.index', 'jurusan', 'nama');
        }

        $jurusan = Jurusan::get();
        return view('backend.jurusan.index', compact('jurusan'));
    }

    public function create()
    {
        return view('backend.jurusan.create');
    }

    public function store(JurusanRequest $request)
    {   
        $nm_jr = $request->nama;
        $arr = explode(' ', $nm_jr);
        $singkatan = '';

        foreach($arr as $kata) {
            $singkatan .= substr($kata, 0, 1);
        }

        Jurusan::create([
            'kd_jr' => strtoupper($singkatan),
            'nama' => $nm_jr
        ]);

        return redirect(route('jurusan.index'))
            ->with('success','Berhasil menyimpan data jurusan');
    }

    // 🔥 FIX DI SINI
    public function edit(Jurusan $jurusan)
    {
        return view('backend.jurusan.edit', compact('jurusan'));
    }

    // 🔥 FIX DI SINI
    public function update(JurusanRequest $request, Jurusan $jurusan)
    {
        $nm_jr = $request->nama;
        $arr = explode(' ', $nm_jr);
        $singkatan = '';

        foreach($arr as $kata) {
            $singkatan .= substr($kata, 0, 1);
        }

        $jurusan->update([
            'kd_jr' => strtoupper($singkatan),
            'nama' => $nm_jr
        ]);

        return redirect(route('jurusan.index'))
            ->with('success', 'Berhasil update data jurusan');
    }

    // 🔥 FIX DI SINI
    public function destroy(Jurusan $jurusan)
    {
        $jurusan->delete();

        return back()->with('success', 'Berhasil hapus data jurusan');
    }
}