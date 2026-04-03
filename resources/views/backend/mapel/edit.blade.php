<x-app-layouts>
    <div class="card">
        <div class="card-header">
            <h4>Form Edit Matapelajaran &raquo; {{ $mapel->nm_mapel }}</h4>
        </div>
        <div class="card-body col-md-8 col-sm">
            <form action="{{ route('mapels.update',$mapel->id) }}" method="post">
                @csrf
                @method('put')
                <x-input type="text" attr="nm_mapel" label="Matapelajaran" value="{{ $mapel->nm_mapel }}" />
                <x-input type="text" attr="sks" label="SKS" value="{{ $mapel->sks }}" />
                <x-button>Simpan</x-button>
            </form>
        </div>
    </div>
</x-app-layouts>