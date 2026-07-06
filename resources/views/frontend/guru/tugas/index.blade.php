<x-app-layouts>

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
            @if ($newtsPertemuan)
            <a href="{{ route('tugas.create', encrypt($jadwal->id)) }}" class="btn btn-dark btn-sm"><i
                    class="fas fa-plus"></i> Buat Tugas</a>
            @else
            <a href="{{ route('absensi.create', encrypt($jadwal->id)) }}" class="btn btn-dark btn-sm"><i
                    class="fas fa-plus"></i> Buat absen terlebih dahulu</a>
            @endif
        </div>
        <div class="card-body">
            <x-alert />
            <table class="table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Judul</th>
                        <th>Pertemuan</th>
                        <th>Deskripsi</th>
                        <th>Pengumpulan</th>
                        <th>Diupload pada</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($tugas as $i => $tgs)
                    <tr>
                        <td>{{ $tugas->firstItem() + $i }}</td>
                        <td><a href="{{ route('tugas.show', $tgs) }}">{{ $tgs->judul }}</a></td>
                        <td>
                            <div class="badge badge-dark">{{ $tgs->pertemuan }}</div>
                        </td>
                        <td>{{ $tgs->deskripsi }}</td>
                        <td>{{ date('d F Y ~ H:s', strtotime($tgs->pengumpulan)) }}</td>
                        <td>{{ date('d F Y ~ H:s', strtotime($tgs->created_at)) }}</td>
                        <td>
                            <div class="dropdown d-inline">
                                <button class="btn btn-info dropdown-toggle" type="button" data-toggle="dropdown"
                                    aria-haspopup="true" aria-expanded="false">
                                    Action
                                </button>
                                <div class="dropdown-menu">
                                    <a class="dropdown-item has-icon" href="{{ route('tugas.edit', $tgs) }}"><i class="fas fa-edit"></i>
                                        Edit</a>
                                    <form action="{{ route('tugas.destroy', $tgs) }}" method="post">
                                        @method('delete')
                                        @csrf
                                        <button onclick="return confirm('Anda yakin ingin menghapus tugas ini ?')" type="submit" style="font-size:13px" class="dropdown-item has-icon font-sm"><i
                                                class="fas fa-trash"></i>
                                            Hapus</button>

                                    </form>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        <div class="card-footer">
            {{ $tugas->links() }}
        </div>
    </div>

</x-app-layouts>