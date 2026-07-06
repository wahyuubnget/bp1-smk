<x-app-layouts title="Nilai Siswa">

<style>
    /* ==========================
       TABLE NILAI SISWA
    ========================== */
    .table-nilai{
        width:100%;
        border-collapse:collapse !important;
        margin-bottom:0;
    }

    /* HEADER */
    .table-nilai thead tr th{
        background:#081329 !important;
        color:#8fb4e8 !important;
        border:1px solid rgba(255,255,255,.05) !important;
        padding:18px 12px !important;
        font-weight:700 !important;
        text-transform:uppercase;
    }

    /* PAKSA HEADER MATA PELAJARAN */
    .table-nilai thead tr th:nth-child(2){
        background:#081329 !important;
        color:#8fb4e8 !important;
    }

    /* BODY */
    .table-nilai tbody tr td{
        background:#1a2740 !important;
        color:#ffffff !important;
        border:1px solid rgba(255,255,255,.05) !important;
        padding:18px 12px !important;
        vertical-align:middle;
    }

    /* PAKSA KOLOM MATA PELAJARAN */
    .table-nilai tbody tr td:nth-child(2){
        background:#1a2740 !important;
        color:#ffffff !important;
    }

    /* HAPUS EFEK STRIPED TEMPLATE */
    .table-nilai tbody tr:nth-child(odd) td,
    .table-nilai tbody tr:nth-child(even) td{
        background:#1a2740 !important;
    }

    /* HOVER */
    .table-nilai tbody tr:hover td{
        background:#22314f !important;
    }

    /* UKURAN KOLOM */
    .table-nilai th:first-child,
    .table-nilai td:first-child{
        width:60px;
        text-align:center;
    }

    .table-nilai th:nth-child(2),
    .table-nilai td:nth-child(2){
        min-width:420px;
        text-align:left;
    }

    .table-nilai th:not(:nth-child(2)):not(:first-child),
    .table-nilai td:not(:nth-child(2)):not(:first-child){
        text-align:center;
        width:100px;
    }

    /* PAKSA SUPER PRIORITAS */
    .table-nilai thead th:nth-child(2),
    .table-nilai tbody td:nth-child(2),
    .table-nilai thead th:nth-child(2)::before,
    .table-nilai tbody td:nth-child(2)::before,
    .table-nilai thead th:nth-child(2)::after,
    .table-nilai tbody td:nth-child(2)::after{
        background:inherit !important;
        box-shadow:none !important;
    }
</style>

<div class="card">

    <div class="card-header">
        <h4>Daftar Nilai</h4>
    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-nilai">

                <thead>
                    <tr>
                        <th>NO</th>
                        <th>MATA PELAJARAN</th>
                        <th>SUMATIF 1</th>
                        <th>SUMATIF 2</th>
                        <th>SUMATIF 3</th>
                        <th>PSTS</th>
                        <th>PSAT</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($nilai as $n)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $n->mapel->nm_mapel }}</td>
                        <td>{{ $n->sumatif1 ?? 0 }}</td>
                        <td>{{ $n->sumatif2 ?? 0 }}</td>
                        <td>{{ $n->sumatif3 ?? 0 }}</td>
                        <td>{{ $n->psts ?? 0 }}</td>
                        <td>{{ $n->psat ?? 0 }}</td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center">
                            Belum ada data nilai
                        </td>
                    </tr>
                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</x-app-layouts>