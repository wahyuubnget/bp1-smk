<x-app-layouts>

    <div class="card">
        <div class="card-header">
            <h4>Absensi Hari Ini</h4>
        </div>

        <div class="card-body">
            <div class="table-responsive">

                <table class="table table-hover">
                    <thead>
                        <tr>
                            <th>No</th>
                            <th>Kelas</th>
                            <th>Mapel</th>
                            <th>Pertemuan</th>
                            <th>Berita Acara</th>
                            <th>Rangkuman</th>
                            <th>Action</th>
                        </tr>
                    </thead>

                    <tbody>
                        @forelse ($absensi as $i => $absen)
                            <tr>
                                <td>{{ $i + 1 }}</td>

                                <td>{{ $absen->jadwal->kelas->kd_kelas ?? '-' }}</td>

                                <td>{{ $absen->jadwal->mapel->nm_mapel ?? '-' }}</td>

                                <td>{{ $absen->pertemuan }}</td>

                                <td>{{ $absen->berita_acara ?? '-' }}</td>

                                <td>{{ $absen->rangkuman ?? '-' }}</td>

                                <td class="d-flex gap-1">

                                    <form action="{{ route('absensi.delete', Crypt::encryptString($absen->id)) }}"
                                          method="POST"
                                          onsubmit="return confirm('Yakin ingin menghapus absensi?')">

                                        @csrf
                                        @method('DELETE')

                                        <button class="btn btn-danger btn-sm">
                                            Delete
                                        </button>
                                    </form>

                                    <a href="{{ route('absensi.edit', Crypt::encryptString($absen->id)) }}"
                                       class="btn btn-primary btn-sm">
                                        Edit
                                    </a>

                                    <a href="{{ route('kelas.masuk', Crypt::encryptString($absen->jadwal_id)) }}"
                                       class="btn btn-success btn-sm">
                                        Detail
                                    </a>

                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center text-muted">
                                    Tidak ada data absensi hari ini
                                </td>
                            </tr>
                        @endforelse
                    </tbody>

                </table>

            </div>
        </div>
    </div>
</x-app-layouts>