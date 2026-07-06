<?php

namespace App\Http\Controllers\Admin\Users;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\SiswaRequest;
use Illuminate\Support\Facades\Storage;
use Yajra\DataTables\Facades\DataTables;
use App\Models\{Jurusan, Kelas, Siswa};

class SiswaController extends Controller
{
    public function index(Request $request)
    {
        if($request->wantsJson()){
            return DataTables::of(Siswa::with('jurusan','kelas')->latest())
    ->addColumn('jurusan_nama', function($siswa){
        return $siswa->jurusan->nama ?? '-';
    })
            ->addColumn('action', function ($siswa) {
                $button = '
                        <div class="dropdown d-inline">
                            <button class="btn btn-info dropdown-toggle" type="button" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                            Action
                            </button>
                            <div class="dropdown-menu">
                                <a class="dropdown-item has-icon" href="'.route("siswa.edit",$siswa).'"><i class="
                                fas fa-edit"></i> Edit</a>
                                <form action="'.route("siswa.destroy",$siswa).'" method="post" style="font-size:13px">
                                    '.csrf_field().'
                                    '.method_field('delete').'
                                    <button type="submit" class="dropdown-item has-icon font-sm"><i class="fas fa-trash"></i> Delete</button>
                                </form>
                            </div>
                        </div>
                ';
                return $button;
            })
            ->make(true);
        }else{
            $siswas = Siswa::count();
        }

        return view('backend.manajemen_user.siswa.index',compact('siswas'));
    }

    public function create()
    {
        $kelas = Kelas::get();
        $jurusan = Jurusan::get();
        return view('backend.manajemen_user.siswa.create',compact('kelas','jurusan'));
    }

    public function store(SiswaRequest $request)
    {
        if(request('foto')) $img = request()->file('foto')->move('images/profile');
        
       $siswa = Siswa::create([
            'foto' => $img ?? 'default.png',
            'nis' => $request->nis,
            'nama' => $request->nama,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'jurusan_id' => $request->jurusan,
            'kelas_id' => $request->kelas,
        ]);
        $siswa->assignRole('siswa');

        return redirect(route('siswa.index'))->with('success','Berhasil membuat data siswa');
    }

    public function edit(Siswa $siswa)
    {
        return view('backend.manajemen_user.siswa.edit', [
            'siswa' => $siswa,
            'jurusan' => Jurusan::get(),
            'kelas' => Kelas::get()
        ]);
    }

    public function update(Siswa $siswa)
    {
        if(request('foto')){
            $img = request()->file('foto')->store('images/profile');
            Storage::delete($siswa->foto);
        }else{
            $img = $siswa->foto;
        }

        $siswa->update([
            'foto' => $img,
            'nama' => request('nama'),
            'email' => request('email'),
            'jurusan_id' => request('jurusan'),
            'kelas_id' => request('kelas'),
        ]);
        return redirect(route('siswa.index'))->with('success','Berhasil meng-update data');
    }

    public function destroy(Siswa $siswa)
    {
        $siswa->delete();
        Storage::delete($siswa->foto);
        return back();
    }

    public function delete_checkbox()
    {
        $niss = request('nis');
        // dd($niss);
        foreach($niss as $i => $nis){
            $sw[] = Siswa::where('nis',$nis)->get();
            foreach($sw[$i] as $m){
                $m->delete();
                if($m->foto != 'default.png'){
                    Storage::delete($m->foto); 
                }
            }
        }
    }
}
