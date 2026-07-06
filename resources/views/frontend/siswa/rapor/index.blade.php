<x-app-layouts title="Rapor">

<style>
    /* ==========================
       TABLE RAPOR
    ========================== */
    .table-rapor{
        width:100%;
        border-collapse:collapse !important;
        margin-bottom:0;
    }

    /* HEADER */
    .table-rapor thead th{
        background:#081329 !important;
        color:#8fb4e8 !important;
        border:1px solid rgba(255,255,255,.05) !important;
        padding:16px 12px !important;
        font-weight:700 !important;
        text-transform:uppercase;
        text-align:center;
    }

    /* Paksa kolom mapel header */
    .table-rapor thead th:nth-child(2){
        background:#081329 !important;
        color:#8fb4e8 !important;
    }

    /* BODY */
    .table-rapor tbody td{
        background:#1a2740 !important;
        color:#ffffff !important;
        border:1px solid rgba(255,255,255,.05) !important;
        padding:16px 12px !important;
        vertical-align:middle;
        text-align:center;
    }

    /* Paksa kolom mapel body */
    .table-rapor tbody td:nth-child(2){
        background:#1a2740 !important;
        color:#ffffff !important;
        text-align:left;
        font-weight:500;
    }

    /* Hilangkan efek striped template */
    .table-rapor tbody tr:nth-child(odd) td,
    .table-rapor tbody tr:nth-child(even) td{
        background:#1a2740 !important;
    }

    /* Hover */
    .table-rapor tbody tr:hover td{
        background:#22314f !important;
    }

    /* Lebar kolom */
    .table-rapor th:first-child,
    .table-rapor td:first-child{
        width:60px;
        text-align:center;
    }

    .table-rapor th:nth-child(2),
    .table-rapor td:nth-child(2){
        min-width:350px;
        text-align:left;
    }

    .table-rapor th:last-child,
    .table-rapor td:last-child{
        font-weight:700;
    }
</style>

<div class="card">

    <div class="card-header d-flex justify-content-between align-items-center">

        <h4>Rapor Siswa</h4>

        <a href="{{ route('siswa.rapor.cetak') }}"
           class="btn btn-primary">
            Cetak Rapor
        </a>

    </div>

    <div class="card-body">

        <div class="table-responsive">

            <table class="table table-bordered table-rapor">

                <thead>
                    <tr>
                        <th>NO</th>
                        <th>MATA PELAJARAN</th>
                        <th>S1</th>
                        <th>S2</th>
                        <th>S3</th>
                        <th>PSTS</th>
                        <th>PSAT</th>
                        <th>RATA-RATA</th>
                    </tr>
                </thead>

                <tbody>

                    @forelse($rapor as $r)

                    <tr>

                        <td>{{ $loop->iteration }}</td>

                        <td>
                            {{ $r->mapel->nm_mapel }}
                        </td>

                        <td>{{ $r->sumatif1 ?? 0 }}</td>
                        <td>{{ $r->sumatif2 ?? 0 }}</td>
                        <td>{{ $r->sumatif3 ?? 0 }}</td>
                        <td>{{ $r->psts ?? 0 }}</td>
                        <td>{{ $r->psat ?? 0 }}</td>

                        <td>
                            {{
                                round(
                                    (
                                        ($r->sumatif1 ?? 0)+
                                        ($r->sumatif2 ?? 0)+
                                        ($r->sumatif3 ?? 0)+
                                        ($r->psts ?? 0)+
                                        ($r->psat ?? 0)
                                    )/5
                                )
                            }}
                        </td>

                    </tr>

                    @empty

                    <tr>
                        <td colspan="8" class="text-center">
                            Belum ada data rapor
                        </td>
                    </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

    </div>

</div>

</x-app-layouts>