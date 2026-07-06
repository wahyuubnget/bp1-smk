<?php

namespace App\Http\Controllers\Guru;

use Illuminate\Http\Request;
use Yajra\DataTables\DataTables;
use App\Models\{Jadwal, Materi};
use App\Http\Controllers\Controller;
use App\Http\Requests\MateriRequest;
use Illuminate\Support\Facades\{Auth, Storage};

class MateriController extends Controller
{

public function create($id)
{
$jadwalId = decrypt($id);

$jadwal = Jadwal::where('id',$jadwalId)
->where('guru_id',Auth::id())
->firstOrFail();

return view('frontend.guru.materi.create',compact('jadwal'));
}

public function store(MateriRequest $request)
{

$data = $request->only([
'kelas_id',
'mapel_id',
'judul',
'pertemuan',
'tipe',
'deskripsi',
'jadwal'
]);

if($request->tipe == 'pdf'){

if($request->hasFile('file_or_link')){

$file = $request->file('file_or_link');

$fileName = time().'.'.$file->extension();

$data['file_or_link'] = $file->storeAs('materials',$fileName);

}

}

else{

$data['file_or_link'] = $request->youtube_link;

}

Auth::user()->materis()->create($data);

return redirect(route('kelas.materi',$data['jadwal']))
->with('success','Berhasil membuat materi');

}

public function edit($materiId)
{

$materi = Materi::findOrFail(decrypt($materiId));

return view('frontend.guru.materi.edit',compact('materi'));

}

public function update($materiId,MateriRequest $request)
{

$materi = Materi::findOrFail(decrypt($materiId));

$data = $request->only([
'kelas_id',
'mapel_id',
'judul',
'pertemuan',
'tipe',
'deskripsi',
'jadwal'
]);

if($request->tipe == 'pdf'){

if($request->hasFile('file_or_link')){

if($materi->file_or_link){
Storage::delete($materi->file_or_link);
}

$file = $request->file('file_or_link');

$fileName = time().'.'.$file->extension();

$data['file_or_link'] = $file->storeAs('materials',$fileName);

}

}

else{

if($materi->file_or_link){
Storage::delete($materi->file_or_link);
}

$data['file_or_link'] = $request->youtube_link;

}

$materi->update($data);

return back()->with('success','Berhasil mengedit materi');

}

public function destroy($materiId)
{

$materi = Materi::findOrFail($materiId);

if($materi->tipe == 'pdf'){
Storage::delete($materi->file_or_link);
}

$materi->delete();

return back()->with('success','Berhasil menghapus materi');

}

}