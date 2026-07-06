<x-app-layouts title="{{ $tugas->judul }}">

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

    <x-alert />

    <style>
        .card {
            border-radius: 16px;
        }

        .table th {
            white-space: nowrap;
        }

        .table td {
            vertical-align: middle;
        }

        .media {
            align-items: center;
        }

        .table-responsive {
            overflow-x: auto;
        }

        .link-tugas {
            max-width: 200px;
            display: inline-block;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }
    </style>

    {{-- ================= INFO TUGAS ================= --}}
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="text-uppercase text-muted mb-0">Tugas yang dibuat guru</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-bordered">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th>Judul</th>
                            <th>Pertemuan</th>
                            <th>Deskripsi</th>
                            <th>Pengumpulan</th>
                            <th>Diupload</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $tugas->judul }}</td>
                            <td>
                                <span class="badge badge-dark">{{ $tugas->pertemuan }}</span>
                            </td>
                            <td>{{ $tugas->deskripsi }}</td>
                            <td>{{ date('d M Y H:i', strtotime($tugas->pengumpulan)) }}</td>
                            <td>{{ date('d M Y H:i', strtotime($tugas->created_at)) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- ================= STATISTIK ================= --}}
    <div class="row mb-4">

        <div class="col-md-4">
            <div class="card shadow-sm text-center p-3">
                <i class="fas fa-users fa-2x text-info mb-2"></i>
                <h6>Total Siswa</h6>
                <h4>{{ $siswa->count() }}</h4>
                <small>{{ $siswa[0]->kelas->kd_kelas ?? '' }}</small>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm text-center p-3">
                <i class="fas fa-check fa-2x text-success mb-2"></i>
                <h6>Mengumpulkan</h6>
                <h4>{{ $tugasSiswa->count() }}</h4>
            </div>
        </div>

        <div class="col-md-4">
            <div class="card shadow-sm text-center p-3">
                <i class="fas fa-times fa-2x text-danger mb-2"></i>
                <h6>Tidak Mengumpulkan</h6>
                <h4>{{ $siswa->count() - $tugasSiswa->count() }}</h4>
            </div>
        </div>

    </div>

    {{-- ================= TABEL ================= --}}
    <div class="card">
        <div class="card-header">
            <h4 class="text-uppercase text-muted mb-0">Tugas yang dikumpulkan siswa</h4>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-hover table-bordered">
                    <thead class="bg-dark text-white">
                        <tr>
                            <th>Siswa</th>
                            <th>Nilai</th>
                            <th>Komentar</th>
                            <th>Dikumpulkan</th>
                            <th>Diubah</th>
                            <th>Link</th>
                            <th>Aksi</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($tugasSiswa as $tgsSw)
                        <tr>
                            <td>
                                <div class="d-flex align-items-center">
                                    <img class="rounded-circle mr-2" width="45"
                                        src="{{ $tgsSw->siswa->foto == 'default.png' ? $tgsSw->siswa->pictureDefault : $tgsSw->siswa->picture }}">
                                    <div>
                                        <div class="font-weight-bold">{{ $tgsSw->siswa->nama }}</div>
                                        <small class="text-muted">{{ $tgsSw->siswa->nis }}</small>
                                    </div>
                                </div>
                            </td>

                            <td>
                                <span class="badge badge-info">
                                    {{ $tgsSw->nilai->nilai ?? '-' }}
                                </span>
                            </td>

                            <td>
                                {{ $tgsSw->nilai->komentar_guru ?? '-' }}
                            </td>

                            <td>{{ date('d M Y H:i', strtotime($tgsSw->created_at)) }}</td>
                            <td>{{ date('d M Y H:i', strtotime($tgsSw->updated_at)) }}</td>

                            <td>
                                <a href="{{ $tgsSw->file_or_link }}" target="_blank" class="link-tugas">
                                    Lihat File
                                </a>
                            </td>

                            <td>
                                <a href="{{ route('nilai.create', $tgsSw) }}"
                                    class="btn btn-sm btn-primary">
                                    Nilai
                                </a>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted">
                                Belum ada siswa yang mengumpulkan
                            </td>
                        </tr>
                        @endforelse
                    </tbody>

                </table>
            </div>
        </div>

        <div class="card-footer">
            {{ $tugasSiswa->links() }}
        </div>
    </div>

</x-app-layouts>