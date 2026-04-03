<x-app-layouts title="Tabel Jurusan">
    <x-search action="{{ route('jurusan.index') }}" />
    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Table Kelas</h4>
            <a href="{{ route('jurusan.create') }}" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Tambah
                Jurusan</a>
        </div>
        <div class="card-body">
            <x-alert />
            <table class="table table-hover table-bordered">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Kode</th>
                        <th>Jurusan</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($jurusan as $index => $jr)
                        <tr>
                            <td>{{ $index + 1 }}</td>
                            <td>{{ $jr->kd_jr }}</td>
                            <td>{{ $jr->nama }}</td>
                            <td>
                                <form action="{{ route('jurusan.destroy', $jr) }}" method="post"
                                    style="float:left;margin-right:5px;">
                                    @csrf
                                    @method('delete')
                                    <button type="submit" class="btn btn-icon icon-left btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus jurusan ini ?')"><i class="fas fa-trash"></i> Delete</button>
                                </form>
                                <a href="{{ route('jurusan.edit', $jr) }}" class="btn btn-icon icon-left btn-primary btn-sm"><i class="fas fa-edit"></i> Edit</a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="text-center text-secondary">Tidak ada Jurusan</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</x-app-layouts>
