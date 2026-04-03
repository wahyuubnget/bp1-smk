<x-app-layouts title="Buat Matapelajaran">
    @push('styles')
    @endpush
    <div class="card">
        <div class="card-header">
            <h4>Form Create Matapelajaran</h4>
        </div>
        <div class="card-body col-md-8 col-sm">
            <form action="{{ route('mapels.store') }}" method="post">
                @csrf
                <x-input type="text" attr="nm_mapel" label="Matapelajaran" autofocus="autofocus" />
                <x-input type="text" attr="sks" label="SKS" />
                <x-button>Simpan</x-button>
            </form>
        </div>
    </div>
    @push('scrips')
    @endpush
</x-app-layouts>