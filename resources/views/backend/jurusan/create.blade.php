<x-app-layouts title="Buat Jurusan">
    @push('styles')
    @endpush
    <div class="card">
        <div class="card-header">
            <h4>Form Create Jurusan</h4>
        </div>
        <div class="card-body col-md-8 col-sm">
            <form action="{{ route('jurusan.store') }}" method="post">
                @csrf
                <x-input type="text" attr="nama" label="Nama Jurusan" autofocus="autofocus"/>
                <x-button>Simpan</x-button>
            </form>
        </div>
    </div>
    @push('scrips')
    @endpush
</x-app-layouts>