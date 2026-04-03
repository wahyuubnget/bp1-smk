<x-app-layouts title="Tabel Matapelajaran">
    <x-search action="{{ route('mapels.index') }}" />

    <div class="card">
        <div class="card-header d-flex justify-content-between">
            <h4>Table Matapelajaran</h4>
            <a href="{{ route('mapels.create') }}" class="btn btn-success btn-sm"><i class="fas fa-plus"></i> Tambah
                Matapelajaran</a>
        </div>
        <div class="card-body">
            <x-alert />
            <div class="table-responsive">
                <table class="table table-hover">
                    <tr>
                        <th>#</th>
                        <th>Kode Matapelajaran</th>
                        <th>Nama Matapelajaran</th>
                        <th>Action</th>
                    </tr>
                    @forelse ($mapels as $index => $mapel)
                    <tr>
                        <td>{{ $mapels->firstItem() + $index }}</td>
                        <td>{{ $mapel->kd_mapel }}</td>
                        <td>{{ $mapel->nm_mapel }}</td>
                        <td>
                            <form action="{{ route('mapels.destroy',$mapel) }}" method="post"
                                style="float:left;margin-right:5px;">
                                @csrf
                                @method('delete')
                                <button type="submit" class="btn btn-icon icon-left btn-danger btn-sm" onclick="return confirm('Yakin ingin menghapus mapel ini ?')"><i class="fas fa-trash"></i> Delete</button>
                            </form>
                            <a href="{{ route('mapels.edit',$mapel->id) }}" class="btn btn-icon icon-left btn-primary btn-sm"><i class="fas fa-edit"></i> Edit</a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center text-secondary">Tidak ada Matapelajaran</td>
                    </tr>
                    @endforelse
                </table>
            </div>
            <div>
                {{ $mapels->links() }}
            </div>
        </div>
    </div>
</x-app-layouts>