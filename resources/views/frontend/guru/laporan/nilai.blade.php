<x-app-layouts title="Seluruh nilai siswa">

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
.table tbody td:nth-child(4),
.table tbody td:nth-child(5),
.table tbody td:nth-child(6),
.table tbody td:nth-child(7),
.table tbody td:nth-child(8),
.table tbody td:nth-child(9){
    background:#1e293b !important;
    color:#e2e8f0 !important;
}

/* Header */
.table thead th:nth-child(1),
.table thead th:nth-child(2),
.table thead th:nth-child(3),
.table thead th:nth-child(4),
.table thead th:nth-child(5),
.table thead th:nth-child(6),
.table thead th:nth-child(7),
.table thead th:nth-child(8),
.table thead th:nth-child(9){
    background:#0f172a !important;
    color:#ffffff !important;
}

/* Lebar Nama */
.table tbody td:nth-child(2),
.table thead th:nth-child(2){
    min-width:220px;
}

/* Hilangkan warna dari template */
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

</style>
@endpush

<div class="card">
<div class="card-body">

<ul class="nav nav-tabs" role="tablist">

@foreach ($kelas as $key => $kls)

<li class="nav-item">
    <a class="nav-link {{ $loop->first ? 'active' : '' }}"
       data-toggle="tab"
       href="#content-{{ $key }}">

        {{ $kls->kd_kelas }}

    </a>
</li>

@endforeach

</ul>

<div class="tab-content">

@foreach ($kelas as $key => $kls)

<div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
     id="content-{{ $key }}">

<hr>

<h5>
    {{ auth()->user()->mapels->find($kls->pivot->mapel_id)->nm_mapel ?? '' }}
</h5>

<hr>

<a href="{{ route('laporan.nilai.export_excel', [$kls->id, $kls->pivot->mapel_id ?? '-']) }}"
   class="btn btn-success mb-3">

    <i class="fas fa-file-excel"></i>
    Export Excel

</a>

<div class="table-responsive">

<table class="table table-bordered">

<thead>

<tr>
    <th rowspan="2">No Induk</th>

    <th rowspan="2">Nama Siswa</th>

    <th colspan="3">
        SUMATIF
    </th>

    <th rowspan="2">
        NA Sumatif
    </th>

    <th rowspan="2">
        PSTS
    </th>

    <th rowspan="2">
        PSAT
    </th>

    <th rowspan="2">
        NR
    </th>
</tr>

<tr>
    <th>S1</th>
    <th>S2</th>
    <th>S3</th>
</tr>

</thead>

<tbody>

@foreach ($siswa as $sw)

@if ($sw->kelas_id == $kls->id)

@php

$rapor = \App\Models\NilaiRapor::query()
    ->where('siswa_id', $sw->id)
    ->where('kelas_id', $kls->id)
    ->where('mapel_id', $kls->pivot->mapel_id)
    ->first();

$s1 = $rapor->sumatif1 ?? 0;
$s2 = $rapor->sumatif2 ?? 0;
$s3 = $rapor->sumatif3 ?? 0;

$psts = $rapor->psts ?? 0;
$psat = $rapor->psat ?? 0;

/*
|--------------------------------------------------------------------------
| Perhitungan
|--------------------------------------------------------------------------
|
| NA Sumatif = (S1+S2+S3)/3
|
| NR = (NA Sumatif × 25%)
|    + (PSTS × 30%)
|    + (PSAT × 45%)
|
*/

/*
|--------------------------------------------------------------------------
| Hitung NA Sumatif
|--------------------------------------------------------------------------
| Hanya menghitung nilai yang sudah diisi (>0)
*/

/*
|--------------------------------------------------------------------------
| Hitung Nilai Sumatif
|--------------------------------------------------------------------------
| Hanya menghitung nilai yang sudah diinput
*/

$nilai = array_filter([$s1, $s2, $s3], function ($v) {
    return $v > 0;
});

$na_sumatif = count($nilai)
    ? array_sum($nilai) / count($nilai)
    : 0;

/*
|--------------------------------------------------------------------------
| Hitung Nilai Rapor
|--------------------------------------------------------------------------
| Nilai rapor baru dihitung jika PSTS & PSAT sudah diinput
*/

if ($psts > 0 && $psat > 0) {

    $nr =
        ($na_sumatif * 0.25)
        + ($psts * 0.30)
        + ($psat * 0.45);

} else {

    $nr = 0;

}

@endphp

<tr>

    <td class="text-center">
        {{ $sw->nis }}
    </td>

    <td>
        {{ $sw->nama }}
    </td>

    <td class="text-center">
        {{ $s1 }}
    </td>

    <td class="text-center">
        {{ $s2 }}
    </td>

    <td class="text-center">
        {{ $s3 }}
    </td>

    <td class="text-center">
        {{ number_format($na_sumatif, 0) }}
    </td>

    <td class="text-center">
        {{ $psts }}
    </td>

    <td class="text-center">
        {{ $psat }}
    </td>

    <td class="text-center font-weight-bold">
        {{ number_format($nr, 0) }}
    </td>

</tr>

@endif

@endforeach

</tbody>

</table>

</div>

</div>

@endforeach

</div>

</div>
</div>

</x-app-layouts>