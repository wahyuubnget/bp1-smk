<x-app-layouts title="Tabel Matapelajaran">

<style>

/* ===================== CARD ===================== */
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

/* ===================== SEARCH ===================== */
.search-box {
    margin-bottom: 15px;
}

/* ===================== TABLE ===================== */
.table-wrapper {
    overflow-x: auto;
}

.table-custom {
    width: 100%;
    min-width: 700px;
    border-collapse: collapse;
}

.table-custom thead {
    background: #0f172a;
}

.table-custom th {
    color: #94a3b8;
    font-weight: 600;
    padding: 14px 12px;
    text-align: left;
    white-space: nowrap;
}

.table-custom td {
    padding: 14px 12px;
    color: #e2e8f0;
    vertical-align: middle;
}

.table-custom tbody tr {
    border-bottom: 1px solid rgba(255,255,255,0.04);
}

.table-custom tbody tr:hover {
    background: rgba(255,255,255,0.04);
}

/* ===================== BUTTON SYSTEM ===================== */

.btn-action {
    font-size: 13px;
    padding: 7px 16px;
    border-radius: 12px;
    font-weight: 500;
    border: none;
    transition: 0.2s ease;
    display: inline-flex;
    align-items: center;
    gap: 6px;
    text-decoration: none;
    cursor: pointer;
}

/* ===================== BUTTON TAMBAH (SESUAI GAMBAR) ===================== */

.btn-add {
    background: #334155;
    color: #e2e8f0;
}

.btn-add:hover {
    background: #3b4a61;
}

/* ===================== EDIT ===================== */

.btn-edit {
    background: #3b82f6;
    color: #fff;
}

.btn-edit:hover {
    background: #2563eb;
}

/* ===================== DELETE ===================== */

.btn-delete {
    background: #ef4444;
    color: #fff;
}

.btn-delete:hover {
    background: #dc2626;
}

/* ===================== GROUP BUTTON ===================== */

.btn-group-action {
    display: flex;
    gap: 8px;
    align-items: center;
    justify-content: center;
}

</style>

<!-- SEARCH -->
<div class="search-box">
    <x-search action="{{ route('mapels.index') }}" />
</div>

<div class="card">

    <!-- HEADER -->
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Tabel Matapelajaran</h4>

        <a href="{{ route('mapels.create') }}" class="btn-action btn-add">
            + Tambah Matapelajaran
        </a>
    </div>

    <div class="card-body">

        <x-alert />

        <div class="table-wrapper">

            <table class="table-custom">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode Mapel</th>
                        <th>Nama Matapelajaran</th>
                        <th style="text-align:center;">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($mapels as $index => $mapel)
                    <tr>

                        <td>{{ $mapels->firstItem() + $index }}</td>
                        <td>{{ strtoupper($mapel->kd_mapel) }}</td>
                        <td>{{ $mapel->nm_mapel }}</td>

                        <td>
                            <div class="btn-group-action">

                                <form action="{{ route('mapels.destroy', $mapel) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus mapel ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-action btn-delete">
                                        Hapus
                                    </button>
                                </form>

                                <a href="{{ route('mapels.edit', $mapel->id) }}"
                                   class="btn-action btn-edit">
                                    Edit
                                </a>

                            </div>
                        </td>

                    </tr>

                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-secondary">
                            Tidak ada Matapelajaran
                        </td>
                    </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- PAGINATION -->
        <div class="mt-3">
            {{ $mapels->links() }}
        </div>

    </div>
</div>

</x-app-layouts>