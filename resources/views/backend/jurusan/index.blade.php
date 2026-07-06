<x-app-layouts title="Tabel Jurusan">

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
    min-width: 600px;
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

/* ===================== BUTTON ===================== */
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
    text-decoration: none;
    cursor: pointer;
}

/* ADD */
.btn-add {
    background: #334155;
    color: #e2e8f0;
}

.btn-add:hover {
    background: #475569;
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

/* GROUP */
.btn-group-action {
    display: flex;
    gap: 8px;
    align-items: center;
}

</style>

<!-- SEARCH -->
<div class="search-box">
    <x-search action="{{ route('jurusan.index') }}" />
</div>

<div class="card">

    <!-- HEADER -->
    <div class="card-header d-flex justify-content-between align-items-center">
        <h4>Tabel Jurusan</h4>

        <a href="{{ route('jurusan.create') }}" class="btn-action btn-add">
            + Tambah Jurusan
        </a>
    </div>

    <div class="card-body">

        <x-alert />

        <div class="table-wrapper">

            <table class="table-custom">

                <thead>
                    <tr>
                        <th>No</th>
                        <th>Kode</th>
                        <th>Jurusan</th>
                        <th style="text-align:center;">Action</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse ($jurusan as $index => $jr)
                    <tr>

                        <td>{{ $index + 1 }}</td>
                        <td>{{ strtoupper($jr->kd_jr) }}</td>
                        <td>{{ $jr->nama }}</td>

                        <td>
                            <div class="btn-group-action">

                                <a href="{{ route('jurusan.edit', $jr) }}"
                                   class="btn-action btn-edit">
                                    Edit
                                </a>

                                <form action="{{ route('jurusan.destroy', $jr) }}"
                                      method="POST"
                                      onsubmit="return confirm('Yakin ingin menghapus jurusan ini?')">
                                    @csrf
                                    @method('DELETE')

                                    <button type="submit" class="btn-action btn-delete">
                                        Hapus
                                    </button>
                                </form>

                            </div>
                        </td>

                    </tr>
                    @empty

                    <tr>
                        <td colspan="4" class="text-center text-secondary">
                            Tidak ada Jurusan
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>
</div>

</x-app-layouts>