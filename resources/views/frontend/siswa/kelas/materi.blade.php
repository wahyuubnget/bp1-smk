<x-app-layouts title="Bahan Ajar">

@push('styles')
<style>

/* CARD DARK */
.card{
    background:#1e293b !important;
    border-radius:16px;
    border:1px solid rgba(255,255,255,0.05);
}

/* TAB */
.nav-tabs{
    border-bottom:1px solid rgba(255,255,255,0.08);
}

.nav-tabs .nav-link{
    color:#cbd5e1;
    border:none;
}

.nav-tabs .nav-link.active{
    background:#6366f1;
    color:white;
    border-radius:8px;
}

/* ===================================
   TABLE DARK
=================================== */
.table{
    width:100%;
    background:transparent !important;
    color:#e2e8f0;
    border-collapse:collapse !important;
}

/* HEADER */
.table thead th{
    background:#0f172a !important;
    border:1px solid rgba(255,255,255,0.05) !important;
    color:#94a3b8 !important;
    padding:16px 12px !important;
    font-weight:700 !important;
    vertical-align:middle;
}

/* PAKSA HEADER JUDUL */
.table thead th:nth-child(2){
    background:#0f172a !important;
    color:#94a3b8 !important;
}

/* BODY */
.table tbody tr{
    background:transparent !important;
}

.table tbody th,
.table tbody td{
    background:#1e293b !important;
    color:#e2e8f0 !important;
    border:1px solid rgba(255,255,255,0.05) !important;
    padding:16px 12px !important;
    vertical-align:middle;
    word-break:break-word;
}

/* PAKSA KOLOM JUDUL */
.table tbody td:nth-child(2){
    background:#1e293b !important;
    color:#e2e8f0 !important;
}

/* HILANGKAN STRIPED TEMPLATE */
.table tbody tr:nth-child(odd) td,
.table tbody tr:nth-child(even) td,
.table tbody tr:nth-child(odd) th,
.table tbody tr:nth-child(even) th{
    background:#1e293b !important;
}

/* HOVER */
.table tbody tr:hover td,
.table tbody tr:hover th{
    background:#273449 !important;
}

/* DESKRIPSI */
.table td{
    vertical-align:middle;
    word-break:break-word;
}

/* DOWNLOAD BUTTON */
.download-btn{
    padding:6px 12px;
    border-radius:6px;
    background:#3b82f6;
    color:white;
    text-decoration:none;
    font-size:13px;
}

.download-btn:hover{
    background:#2563eb;
    color:white;
}

/* VIDEO CARD */
.video-card{
    background:#1e293b;
    border-radius:14px;
    border:1px solid rgba(255,255,255,0.05);
}

.video-card .card-header{
    border-bottom:1px solid rgba(255,255,255,0.05);
}

</style>
@endpush


<div class="card">
<div class="card-body">

<ul class="nav nav-tabs" id="myTab" role="tablist">

<li class="nav-item">
<a class="nav-link active" id="materi-tab" data-toggle="tab" href="#materi">
Materi Tambahan
</a>
</li>

<li class="nav-item">
<a class="nav-link" id="vidio-tab" data-toggle="tab" href="#vidio">
Video Pembelajaran
</a>
</li>

<li class="nav-item">
<a class="nav-link" id="slide-tab" data-toggle="tab" href="#slide">
Slide Pembelajaran
</a>
</li>

</ul>


<div class="tab-content" id="myTabContent">

{{-- ================= MATERI PDF ================= --}}
<div class="tab-pane fade show active" id="materi">

<div class="table-responsive">

<h4 class="mt-3">
{{ $jadwal->mapel->nm_mapel .' - '. $jadwal->mapel->kd_mapel}}
</h4>

<hr>

<table class="table table-bordered">

<thead>
<tr>
<th>No</th>
<th>Judul</th>
<th>Pertemuan</th>
<th>Deskripsi</th>
<th>File</th>
<th>Diupload pada</th>
</tr>
</thead>

<tbody>

@forelse ($materis as $i => $materi)

@if ($materi->tipe == 'pdf')

<tr>

<th scope="row">
{{ $i + 1 }}
</th>

<td style="width:200px;">
{{ $materi->judul }}
</td>

<td>
{{ $materi->pertemuan }}
</td>

<td style="max-width:450px;">
{{ $materi->deskripsi }}
</td>

<td>

<a class="download-btn"
href="{{ asset("/storage/$materi->file_or_link") }}"
download>

<i class="fas fa-download"></i>
Download

</a>

</td>

<td>
{{ $materi->created_at }}
</td>

</tr>

@endif

@empty

<tr>
<td colspan="6" class="text-center text-secondary">
Tidak ada materi
</td>
</tr>

@endforelse

</tbody>
</table>

</div>
</div>



{{-- ================= VIDEO ================= --}}
<div class="tab-pane fade" id="vidio">

<div class="row mt-4">

@forelse ($materis as $materi)

@if ($materi->tipe == 'youtube')

<div class="col-12 col-md-7 col-lg-4">

<div class="card video-card">

<div class="card-header">
<h4>{{ $materi->judul }}</h4>
</div>

<div class="card-body">

<div class="mb-2 text-muted d-flex justify-content-between">

<small>
Pertemuan {{ $materi->pertemuan }}
</small>

<small>
Tanggal: {{ $materi->created_at }}
</small>

</div>

<div style="margin:0 -20px">

<div class="mb-3">

<iframe
frameborder="0"
allowfullscreen
class="w-100"
height="200"
style="object-fit:cover;"
src="https://www.youtube.com/embed/{{ $materi->file_or_link }}">

</iframe>

</div>

</div>

<p>
{{ Str::limit($materi->deskripsi,200) }}
</p>

</div>
</div>

</div>

@endif

@empty

<div class="col-4">

<div class="alert alert-info mt-3">
Tidak ada video materi
</div>

</div>

@endforelse

</div>
</div>



{{-- ================= SLIDE ================= --}}
<div class="tab-pane fade" id="slide">

<div class="mt-4 text-muted">
Mungkin berisi slide pelajaran
</div>

</div>

</div>
</div>
</div>

</x-app-layouts>