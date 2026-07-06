<x-app-layouts title="Input Nilai PSAT">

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


<div class="card">

    <div class="card-header">

        <h4>
            Input Nilai PSAT
        </h4>

    </div>

    <div class="card-body">

        @if(session('success'))

            <div class="alert alert-success">

                {{ session('success') }}

            </div>

        @endif


        <ul class="nav nav-tabs" role="tablist">

            @foreach($kelas as $key => $kls)

            <li class="nav-item">

                <a
                    class="nav-link {{ $loop->first ? 'active' : '' }}"
                    data-toggle="tab"
                    href="#kelas-{{ $key }}"
                >

                    {{ $kls->kd_kelas }}

                </a>

            </li>

            @endforeach

        </ul>


        <div class="tab-content">

            @foreach($kelas as $key => $kls)

            <div
                class="tab-pane fade {{ $loop->first ? 'show active' : '' }}"
                id="kelas-{{ $key }}"
            >

                <hr>

                <h5>

                    {{ auth()->user()->mapels->find($kls->pivot->mapel_id)->nm_mapel ?? '-' }}

                </h5>

                <hr>

                <form
                    action="{{ route('guru.nilai.psat.store') }}"
                    method="POST"
                >

                    @csrf

                    <div class="table-responsive">

                        <table class="table table-bordered">

                            <thead>

                            <tr>

                                <th width="60">
                                    No
                                </th>

                                <th>
                                    NIS
                                </th>

                                <th>
                                    Nama Siswa
                                </th>

                                <th width="180">
                                    Nilai PSAT
                                </th>

                            </tr>

                            </thead>

                            <tbody>
                                @foreach($siswa as $no => $sw)

@if($sw->kelas_id == $kls->id)

@php

$rapor = $sw->nilaiRapor
    ->where('kelas_id', $kls->id)
    ->where('mapel_id', $kls->pivot->mapel_id)
    ->first();

@endphp

<tr>

    <td class="text-center">

        {{ $loop->iteration }}

    </td>

    <td class="text-center">

        {{ $sw->nis }}

    </td>

    <td>

        {{ $sw->nama }}

    </td>

    <td>

        <input
            type="number"
            class="form-control text-center"
            name="nilai[{{ $sw->id }}]"
            value="{{ $rapor->psat ?? '' }}"
            min="0"
            max="100"
            required
        >

    </td>

</tr>

@endif

@endforeach

</tbody>

</table>

</div>

<input
    type="hidden"
    name="kelas_id"
    value="{{ $kls->id }}"
>

<input
    type="hidden"
    name="mapel_id"
    value="{{ $kls->pivot->mapel_id }}"
>

<div class="text-right mt-4">

    <button
        type="submit"
        class="btn btn-primary btn-lg"
    >

        <i class="fas fa-save"></i>

        Simpan Nilai PSAT

    </button>

</div>

</form>

</div>

@endforeach

        </div>

    </div>

</div>

</x-app-layouts>