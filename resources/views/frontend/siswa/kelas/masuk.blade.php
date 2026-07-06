<x-app-layouts title="Masuk kelas">

@push('styles')
<style>

/* FIX PRICING BIAR GA KEPOTONG */
.pricing {
    height: auto !important;
    overflow: visible !important;
}

.pricing-padding {
    height: auto !important;
}

/* DETAIL FLEX */
.detail-item {
    display: flex;
    align-items: flex-start;
    justify-content: space-between;
    margin-bottom: 14px;
    gap: 15px;
}

.detail-item .label {
    width: 130px;
    font-weight: 600;
}

.detail-item .value {
    flex: 1;
    text-align: right;
    color: #9ca3af;
    word-break: break-word;
}

/* ============================= */
/* FIX STATUS BIAR 1 BARIS */
/* ============================= */
.status-wrapper {
    display: flex;
    align-items: center;
    gap: 6px;
    flex-wrap: nowrap;
}

.badge {
    padding: 4px 8px !important;
    font-size: 11px !important;
    border-radius: 6px;
    white-space: nowrap;
}

/* ============================= */
/* REKAP ABSEN */
/* ============================= */
.table-rekap {
    width: 100%;
    border-collapse: collapse !important;
}

.table-rekap thead th {
    background: #081329 !important;
    color: #8fb4e8 !important;
    border: 1px solid rgba(255,255,255,.05) !important;
    padding: 16px 12px !important;
    font-weight: 700 !important;
    text-transform: uppercase;
    text-align: center;
}

/* PAKSA SEMUA HEADER SAMA */
.table-rekap thead th:nth-child(1),
.table-rekap thead th:nth-child(2),
.table-rekap thead th:nth-child(3),
.table-rekap thead th:nth-child(4),
.table-rekap thead th:nth-child(5) {
    background: #081329 !important;
    color: #8fb4e8 !important;
}

/* kalau template memakai pseudo element */
.table-rekap thead th:nth-child(2)::before,
.table-rekap thead th:nth-child(2)::after {
    background: #081329 !important;
    box-shadow: none !important;
}

.table-rekap tbody th,
.table-rekap tbody td {
    background: #1a2740 !important;
    color: #ffffff !important;
    border: 1px solid rgba(255,255,255,.05) !important;
    padding: 16px 12px !important;
    vertical-align: middle;
}

/* paksa seluruh kolom sama */
.table-rekap tbody td:nth-child(2),
.table-rekap tbody td:nth-child(3),
.table-rekap tbody td:nth-child(4),
.table-rekap tbody td:nth-child(5),
.table-rekap tbody th {
    background: #1a2740 !important;
    color: #ffffff !important;
}

/* hilangkan striped bawaan template */
.table-rekap tbody tr:nth-child(odd) td,
.table-rekap tbody tr:nth-child(even) td,
.table-rekap tbody tr:nth-child(odd) th,
.table-rekap tbody tr:nth-child(even) th {
    background: #1a2740 !important;
}

/* hover */
.table-rekap tbody tr:hover td,
.table-rekap tbody tr:hover th {
    background: #22314f !important;
}

.table-rekap th:first-child,
.table-rekap td:first-child {
    width: 70px;
    text-align: center;
}

.table-rekap th:nth-child(2),
.table-rekap td:nth-child(2) {
    width: 140px;
}

.table-rekap th:nth-child(4),
.table-rekap td:nth-child(4),
.table-rekap th:nth-child(5),
.table-rekap td:nth-child(5) {
    text-align: center;
    width: 120px;
}

</style>
@endpush

<div class="row">

    <!-- KIRI -->
    <div class="col-md-5 col-lg-4">
        <div class="pricing">

            <div class="pricing-title">
                Presensi
            </div>

            <div class="pricing-padding">

                <div class="pricing-price text-center">
                    <h2>{{ $jadwal->hari }}</h2>

                    <h5>
                        {{ $jadwal->jam_masuk }} - {{ $jadwal->jam_keluar }}
                    </h5>

                    <div class="text-muted">
                        Jam masuk - Jam keluar | {{ $jadwal->kelas->kd_kelas ?? '-' }}
                    </div>
                </div>

                <div class="py-3">

                    <div class="detail-item">
                        <span class="label">Guru</span>
                        <span class="value">{{ $jadwal->guru->nama }}</span>
                    </div>

                    <div class="detail-item">
                        <span class="label">Matapelajaran</span>
                        <span class="value">{{ $jadwal->mapel->nm_mapel }}</span>
                    </div>

                    <div class="detail-item">
                        <span class="label">SKS</span>
                        <span class="value">{{ $jadwal->mapel->sks }}</span>
                    </div>

                </div>

            </div>

            @if ($waktuAbsen && $allowSwAbsen)
            <div class="pricing-cta bg-primary">
                <form action="{{ route('absen') }}" method="post">
                    @csrf
                    <input type="hidden"
                           name="jadwal"
                           value="{{ encrypt($jadwal->id) }}">

                    <button class="btn btn-primary form-control">
                        {{ $isAbsen ? 'Sudah Absen' : 'Absen' }}
                        <i class="fas fa-arrow-right"></i>
                    </button>
                </form>
            </div>
            @else
            <div class="pricing-cta bg-primary">
                <button class="btn btn-primary form-control disabled">
                    Absen
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
            @endif

        </div>
    </div>

    <!-- KANAN -->
    <div class="col-md-7 col-lg-8">

        <div class="row">

            <!-- MENU -->
            <div class="card w-100">
                <div class="card-body">

                    <div class="row text-center">

                        <div class="col">
                            <a href="{{ route('materi.sw', encrypt($jadwal->id)) }}">
                                <i data-feather="book-open"></i>
                                <div class="mt-2 font-weight-bold">
                                    Materi
                                </div>
                            </a>
                        </div>

                        <div class="col">
                            <a href="{{ route('tugas.sw', encrypt($jadwal->id)) }}">
                                <i data-feather="clipboard"></i>
                                <div class="mt-2 font-weight-bold">
                                    Tugas
                                </div>
                            </a>
                        </div>

                    </div>

                </div>
            </div>

            <!-- REKAP ABSEN -->
            <div class="card w-100">

                <div class="card-header">
                    <h4>Rekap Absen</h4>
                </div>

                <div class="card-body">

                    <div class="table-responsive">

                        <table class="table table-bordered table-rekap">

                            <thead>
                                <tr>
                                    <th>NO</th>
                                    <th>STATUS</th>
                                    <th>MATA PELAJARAN</th>
                                    <th>PERTEMUAN</th>
                                    <th>TANGGAL</th>
                                </tr>
                            </thead>

                            <tbody>

                                @forelse ($absens as $i => $absen)

                                <tr>

                                    <th>
                                        {{ $absens->firstItem() + $i }}
                                    </th>

                                    <td>
                                        <div class="status-wrapper">

                                            @if($absen->status == 1)
                                                <span class="badge badge-success">
                                                    Hadir
                                                </span>
                                            @elseif($absen->status == 2)
                                                <span class="badge badge-warning">
                                                    Izin
                                                </span>
                                            @else
                                                <span class="badge badge-danger">
                                                    Tidak Hadir
                                                </span>
                                            @endif

                                        </div>
                                    </td>

                                    <td>
                                        {{ $jadwal->mapel->nm_mapel }}
                                    </td>

                                    <td>
                                        {{ $absen->pertemuan }}
                                    </td>

                                    <td>
                                        {{ $absen->tanggal }}
                                    </td>

                                </tr>

                                @empty

                                <tr>
                                    <td colspan="5" class="text-center text-secondary">
                                        Tidak ada rekap absen
                                    </td>
                                </tr>

                                @endforelse

                            </tbody>

                        </table>

                        {{ $absens->links() }}

                    </div>

                </div>

            </div>

        </div>

    </div>

</div>

</x-app-layouts>