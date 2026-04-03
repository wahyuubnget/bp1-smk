<x-app-layouts title="{{ $tugas->judul }}">
    <x-alert />

    <div class="card">
        <div class="card-header">
            <h4 class="text-uppercase text-muted">Tugas yang dibuat guru</h4>
        </div>
        <div class="card-body">
            <div class="table table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Judul</th>
                            <th>Pertemuan</th>
                            <th>Deskripsi</th>
                            <th>Pengumpulan</th>
                            <th>Diupload pada</th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>{{ $tugas->judul }}</td>
                            <td>
                                <div class="badge badge-dark">{{ $tugas->pertemuan }}</div>
                            </td>
                            <td>{{ $tugas->deskripsi }}</td>
                            <td>{{ date('d F Y ~ H:s', strtotime($tugas->pengumpulan)) }}</td>
                            <td>{{ date('d F Y ~ H:s', strtotime($tugas->created_at)) }}</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="card card-statistic-2">
                <div class="card-icon shadow-primary bg-cyan">
                    <i class="fas fa-users"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4 class="pull-right">Total Siswa kelas {{ $siswa[0]->kelas->kd_kelas
                            ?? '' }}</h4>
                    </div>
                    <div class="card-body pull-right">
                        {{ $siswa->count() }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="card card-statistic-2">
                <div class="card-icon shadow-primary bg-purple">
                    <i class="fas fa-file-export"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4 class="pull-right">Siswa yang mengumpulkan</h4>
                    </div>
                    <div class="card-body pull-right">
                        {{ $tugasSiswa->count() }}
                    </div>
                </div>
            </div>
        </div>
        <div class="col-lg-4 col-md-4 col-sm-12">
            <div class="card card-statistic-2">
                <div class="card-icon shadow-primary bg-danger">
                    <i class="fas fa-file-excel"></i>
                </div>
                <div class="card-wrap">
                    <div class="card-header">
                        <h4 class="pull-right">Siswa yang tidak mengumpulkan</h4>
                    </div>
                    <div class="card-body pull-right">
                        {{ $siswa->count() - $tugasSiswa->count() }}
                    </div>
                </div>
            </div>
        </div>
    </div>


    <div class="card">
        <div class="card-header">
            <h4 class="text-uppercase text-muted">Tugas yang dikumpulkan Siswa</h4>
        </div>
        <div class="card-body">
            <div class="table table-responsive">
                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>Siswa</th>
                            <th>Nilai</th>
                            <th>Komentar guru</th>
                            <th>Dikumpulkan pada</th>
                            <th>Diubah pada</th>
                            <th>Link tugas</th>
                            <th>Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($tugasSiswa as $tgsSw)
                        <tr class="{{ $tgsSw->id % 2 == 0 ? 'border-top' : '' }}">
                            <td>
                                <li class="media">
                                    <img alt="image" class="mr-3 rounded-circle" width="50"
                                        src="{{ $tgsSw->siswa->foto == 'default.png' ?  $tgsSw->siswa->pictureDefault : $tgsSw->siswa->picture }}">
                                    <div class="media-body">
                                        <div class="media-title">{{ $tgsSw->siswa->nama }}</div>
                                        <div class="text-job text-muted">{{ $tgsSw->siswa->nis }}</div>
                                    </div>
                                </li>
                            </td>
                            <td>
                                <h5>{{ $tgsSw->nilai->nilai ?? '' }}</h5>
                            </td>
                            <td>{{ $tgsSw->nilai->komentar_dosen ?? '' }}</td>
                            <td>{{ date('d F Y ~ H:i', strtotime($tgsSw->created_at)) }}</td>
                            <td>{{ date('d F Y ~ H:i', strtotime($tgsSw->updated_at)) }}</td>
                            <td><a href="{{ $tgsSw->file_or_link }}" target="_blank">{{ $tgsSw->file_or_link }}</a></td>
                            <td>
                                <a href="{{ route('nilai.create', $tgsSw) }}" class="btn btn-primary btn-sm"><i
                                        class="fas fa-balance-scale"></i> Tanggapi</a>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
        <div class="card-footer">
            {{ $tugassiswa->links() }}
        </div>
    </div>
</x-app-layouts>