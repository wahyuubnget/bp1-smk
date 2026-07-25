<x-app-layouts>

@push('styles')
<link rel="stylesheet" href="{{ asset('assets/bundles/pretty-checkbox/pretty-checkbox.min.css') }}">
@endpush

@push('styles')
<style>

/* =========================
   TABLE FORCE DARK
========================= */

.table{
    background:#1e293b !important;
    color:#e2e8f0 !important;
    border-collapse:collapse !important;
}

.table thead th{
    background:#0f172a !important;
    color:#ffffff !important;
    text-align:center !important;
    vertical-align:middle !important;
    border:1px solid rgba(255,255,255,.08) !important;
}

.table tbody td{
    background:#1e293b !important;
    color:#e2e8f0 !important;
    vertical-align:middle !important;
    border:1px solid rgba(255,255,255,.08) !important;
}

/* Hover */

.table tbody tr:hover td{
    background:#2b3650 !important;
}

/* Paksa semua kolom sama */

.table tbody td:nth-child(1),
.table tbody td:nth-child(2),
.table tbody td:nth-child(3),
.table tbody td:nth-child(4){
    background:#1e293b !important;
    color:#e2e8f0 !important;
}

/* Header */

.table thead th:nth-child(1),
.table thead th:nth-child(2),
.table thead th:nth-child(3),
.table thead th:nth-child(4){
    background:#0f172a !important;
    color:#ffffff !important;
}

/* Hilangkan warna bawaan template */

.table-striped tbody tr:nth-of-type(odd) td,
.table-striped tbody tr:nth-of-type(even) td,
.table-bordered td,
.table-bordered th,
.table-hover tbody tr:hover td,
.bg-white,
.table-light,
.thead-light{
    background:#1e293b !important;
    color:#e2e8f0 !important;
}

/* Paksa semua isi td */

.table td *,
.table th *{
    color:inherit !important;
}

/* Input */

.form-control{
    min-width:90px;
    background:#0f172a !important;
    color:#ffffff !important;
    border:1px solid #475569 !important;
}

.form-control:focus{
    background:#0f172a !important;
    color:#ffffff !important;
    border-color:#60a5fa !important;
    box-shadow:none !important;
}

.nav-tabs .nav-link.active{
    font-weight:bold;
}

</style>
@endpush

<div class="row justify-content-center">

<div class="card col-sm-12 col-lg-5">
<div class="card-body">

<div class="row">

<div class="col text-center">
<a href="{{ route('kelas.materi',encrypt($jadwal->id)) }}">
<i data-feather="book-open" style="width:80px;height:60px;color:#6c757d"></i>
<div class="mt-2 font-weight-bold" style="color:#6c757d;">Materi</div>
</a>
</div>

<div class="col text-center">
<a href="{{ route('tugas', encrypt($jadwal->id)) }}">
<i data-feather="file" style="width:80px;height:60px;color:#6c757d"></i>
<div class="mt-2 font-weight-bold" style="color:#6c757d;">Tugas</div>
</a>
</div>

<div class="col text-center">
<a href="{{ route('absensi.create', encrypt($jadwal->id)) }}">
<i data-feather="clipboard" style="width:80px;height:60px;color:#6c757d"></i>
<div class="mt-2 font-weight-bold" style="color:#6c757d;">Absensi</div>
</a>
</div>

</div>

</div>
</div>


<div class="card col-sm-12 col-lg-6 mx-1">
<div class="card-body">

<div class="row text-center">

<div class="col">
<i data-feather="users" style="width:100px;height:40px"></i>
<div class="mt-2 font-weight-bold mb-1">Total Siswa</div>
<h6 class="badge badge-dark">{{ $siswa->count() }}</h6>
</div>

<div class="col">
<i data-feather="user-check" style="width:100px;height:40px"></i>
<div class="mt-2 font-weight-bold mb-1">Hadir</div>
<h6 class="badge badge-info">{{ $siswaHadir }}</h6>
</div>

<div class="col">
<i data-feather="user-minus" style="width:100px;height:40px"></i>
<div class="mt-2 font-weight-bold mb-1">Izin</div>
<h6 class="badge badge-warning">{{ $siswaIzin }}</h6>
</div>

<div class="col">
<i data-feather="user-x" style="width:100px;height:40px"></i>
<div class="mt-2 font-weight-bold mb-1">Tidak Hadir</div>
<h6 class="badge badge-danger">{{ $siswaTidakHadir }}</h6>
</div>

</div>

</div>
</div>

</div>



<div class="row">
<div class="col-12">

<div class="card mt-2">
<div class="card-body">

<x-alert />

<form action="{{ route('kelas.store_absen') }}" method="post">
@csrf

<input type="hidden" value="{{ $jadwal->id }}" name="jadwal">
<input type="hidden" value="{{ $absen->id ?? '' }}" name="parent">
<input type="hidden" name="pertemuan" value="{{ $absen->pertemuan ?? '' }}">

<button type="submit" class="btn btn-primary btn-sm mb-3">
<i class="fas fa-save"></i> Simpan Absen
</button>

<code class="ml-3">
Note : Klik Simpan Absen jika ada perubahan Absensi dibawah
</code>


<div class="table-responsive mt-3">

<table class="table table-hover align-middle">

<thead>
<tr>
<th width="60">No</th>
<th>Siswa</th>
<th width="350">Keterangan</th>
</tr>
</thead>


<tbody>

@foreach ($siswa as $i => $sw)

<tr>

<td>{{ $i+1 }}</td>

<td>

<div class="d-flex align-items-center">

<img
src="{{ $sw->foto == 'default.png' ? $sw->pictureDefault : $sw->picture }}"
class="rounded-circle mr-3"
width="45"
height="45">

<div>

<div class="font-weight-bold">
{{ $sw->nama }}
</div>

<div class="text-muted small">
{{ $sw->nim }}
</div>

</div>

</div>

</td>


<td>

<input type="hidden" value="{{ $sw->id }}" name="siswa[]">

<div class="d-flex flex-wrap">

<div class="pretty p-default p-round p-thick mr-3">

<input type="radio"
name="status[{{ $i }}]"
value="H"
{{ optional($sw->siswaAbsenHariIni)->status == 'H' ? 'checked' : '' }}>

<div class="state p-primary-o">
<label>Hadir</label>
</div>

</div>


<div class="pretty p-default p-round p-thick mr-3">

<input type="radio"
name="status[{{ $i }}]"
value="I"
{{ optional($sw->siswaAbsenHariIni)->status == 'I' ? 'checked' : '' }}>

<div class="state p-warning-o">
<label>Izin</label>
</div>

</div>


<div class="pretty p-default p-round p-thick">

<input type="radio"
name="status[{{ $i }}]"
value="A"
{{ optional($sw->siswaAbsenHariIni)->status == 'A' ? 'checked' : '' }}>

<div class="state p-danger-o">
<label>Tidak Hadir</label>
</div>

</div>

</div>

</td>

</tr>

@endforeach

</tbody>

</table>

</div>

</form>

</div>
</div>

</div>
</div>

</x-app-layouts>