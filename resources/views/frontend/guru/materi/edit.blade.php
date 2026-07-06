<x-app-layouts title="Upload Materi">

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/bundles/select2/dist/css/select2.min.css') }}">

<style>

.select2-container--default .select2-selection--multiple{
border:1px solid #e4e6fc;
}

.select2-container--default .select2-selection--multiple .select2-selection__choice{
background:#6777ef;
color:#fff;
}

#formLink,#formFile{
transition:all .2s ease;
}

</style>
@endpush


<div class="card">

<div class="card-header">
<h4>Form Edit Materi</h4>
</div>


<div class="card-body col-md-8 col-sm">

<x-alert/>

<form action="{{ route('materis.update', encrypt($materi->id)) }}" method="POST" enctype="multipart/form-data">

@csrf
@method('PUT')


<div class="form-group">
<label>Kelas</label>

<select name="kelas_id" class="form-control">

<option value="{{ $materi->kelas_id }}">
{{ $materi->kelas->kd_kelas }}
</option>

</select>
</div>


<div class="form-group">
<label>Matapelajaran</label>

<select name="mapel_id" class="form-control">

<option value="{{ $materi->mapel_id }}">
{{ $materi->mapel->nm_mapel }}
</option>

</select>

</div>


<div class="form-group">
<label>Judul</label>

<input
type="text"
name="judul"
class="form-control"
value="{{ $materi->judul }}"
>

</div>


<div class="form-group">

<label>Pertemuan</label>

<input
type="number"
name="pertemuan"
class="form-control"
value="{{ $materi->pertemuan }}"
>

</div>


<div class="form-group">

<label>Tipe</label>

<select class="form-control" name="tipe" id="tipe">

<option disabled>Pilih Tipe</option>

<option value="pdf" {{ $materi->tipe == 'pdf' ? 'selected' : '' }}>
PDF
</option>

<option value="youtube" {{ $materi->tipe == 'youtube' ? 'selected' : '' }}>
YouTube
</option>

</select>

</div>


<div class="form-group" id="formLink">

<label>
Link
<code>https://www.youtube.com/watch?v=xxxxx</code>
</label>

<input
type="text"
name="youtube_link"
class="form-control"
value="{{ $materi->tipe == 'youtube' ? $materi->file_or_link : '' }}"
>

</div>


<div class="form-group" id="formFile">

<label>File PDF</label>

<input
type="file"
name="file_or_link"
class="form-control"
>

<small class="text-muted">
Jika file sama seperti sebelumnya biarkan kosong
</small>

</div>


<div class="form-group">

<label>Deskripsi</label>

<textarea name="deskripsi" class="form-control">
{{ $materi->deskripsi }}
</textarea>

</div>


<div class="form-group">

<x-button>Simpan</x-button>

</div>

</form>

</div>
</div>


@push('lastScripts')

<script src="{{ asset('assets/bundles/select2/dist/js/select2.full.min.js') }}"></script>

<script>

$(document).ready(function(){

function toggleForm(){

let tipe = $("#tipe").val();

if(tipe == "pdf"){

$("#formLink").hide();
$("#formFile").show();

}else{

$("#formFile").hide();
$("#formLink").show();

}

}

toggleForm();

$("#tipe").change(function(){
toggleForm();
});

});

</script>

@endpush

</x-app-layouts>