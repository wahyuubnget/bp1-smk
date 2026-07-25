<x-app-layouts title="Tabel Jadwal">

<style>
/* CARD */
.card {
    background: #1e293b !important;
    border-radius: 16px;
    border: 1px solid rgba(255,255,255,0.05);
}

/* HEADER */
.card-header {
    background: transparent !important;
    border-bottom: 1px solid rgba(255,255,255,0.05);
}

.card-header h4 {
    color: #e2e8f0;
    font-weight: 600;
}

/* TABLE WRAPPER */
.table-wrapper {
    overflow-x: auto;
}

/* TABLE */
.table-custom {
    width: 100%;
    min-width: 800px;
    border-collapse: collapse;
}

.table-custom thead {
    background: #0f172a;
}

.table-custom th {
    color: #94a3b8;
    font-weight: 600;
    padding: 12px;
}

.table-custom td {
    padding: 12px;
    color: #e2e8f0;
}

.table-custom tbody tr:hover {
    background: rgba(255,255,255,0.04);
}

/* BADGE JAM */
.badge {
    padding: 6px 10px;
    border-radius: 8px;
}

/* ===================================================
   BUTTON TAMBAH (SAMA SEPERTI TOMBOL TAMBAH KELAS)
=================================================== */

.btn-add {
    background: #334155;
    color: #e2e8f0;
    padding: 7px 16px;
    border-radius: 12px;
    font-size: 13px;
    font-weight: 500;
    text-decoration: none;
    transition: 0.2s;
}

.btn-add:hover {
    background: #3b4a61;
}

/* ===================================================
   BUTTON MODERN (EDIT & DELETE)
=================================================== */

.btn-action {
    font-size: 12px;
    padding: 6px 12px;
    border-radius: 10px;
    font-weight: 500;
    border: none;
    transition: 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 5px;
}

/* EDIT */
.btn-edit {
    background: linear-gradient(135deg, #2563eb, #1d4ed8);
    color: #fff;
}

.btn-edit:hover {
    background: linear-gradient(135deg, #1d4ed8, #1e40af);
    transform: translateY(-1px);
}

/* DELETE */
.btn-delete {
    background: linear-gradient(135deg, #ef4444, #dc2626);
    color: #fff;
}

.btn-delete:hover {
    background: linear-gradient(135deg, #dc2626, #b91c1c);
    transform: translateY(-1px);
}

.btn-group-action {
    display: flex;
    gap: 8px;
    justify-content: center;
}
</style>

<div class="card">

    <!-- HEADER -->
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Table Jadwal</h4>

        <a href="{{ route('jadwals.create') }}" class="btn-add">
            + Tambah Jadwal
        </a>
    </div>

    <div class="card-body">

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="table-wrapper">

            <table class="table-custom">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Hari</th>
                        <th>Kelas</th>
                        <th>Guru Pengajar</th>
                        <th>Matapelajaran</th>
                        <th>Jam</th>
                        <th>Action</th>
                    </tr>
                </thead>

                <tbody>
                    @forelse ($jadwals as $i => $jadwal)
                    <tr>

                        <td>{{ $i + 1 }}</td>
                        <td>{{ $jadwal->hari }}</td>
                        <td>{{ $jadwal->kelas->kd_kelas ?? '-' }}</td>
                        <td>{{ $jadwal->guru->nama ?? '-' }}</td>
                        <td>{{ $jadwal->mapel->nm_mapel ?? '-' }}</td>

                        <td>
                            <span class="badge bg-info">
                                {{ $jadwal->jam_masuk }} - {{ $jadwal->jam_keluar }}
                            </span>
                        </td>

                        <td>

                            <div class="btn-group-action">

                                <!-- EDIT -->
                                <a href="{{ route('jadwals.edit', $jadwal->id) }}"
                                   class="btn-action btn-edit">
                                    Edit
                                </a>

                                <!-- DELETE -->
                                <form action="{{ route('jadwals.destroy', $jadwal->id) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin hapus data ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button class="btn-action btn-delete">
                                        Hapus
                                    </button>
                                </form>

                            </div>

                        </td>

                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center text-secondary">
                            Data kosong
                        </td>
                    </tr>
                    @endforelse
                </tbody>

            </table>

        </div>

    </div>
</div>

</x-app-layouts>



C:\xampp81\php\php artisan serve