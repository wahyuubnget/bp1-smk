<x-app-layouts>
    @push('styles')
    <link rel="stylesheet" href="{{ asset('assets/bundles/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">
    @endpush
    <div class="card">
        <div class="card-header">
            <h4>Form Update Guru</h4>
        </div>
        <div class="card-body col-md-8 col-sm">
            @if (session('success'))
            <div class="alert alert-success alert-dismissible show fade">
                <div class="alert-body">
                    <button class="close" data-dismiss="alert">
                        <span>×</span>
                    </button>
                    {!! session('success') !!}
                </div>
            </div>
            @endif

            @if ($errors->any())
            <div class="alert alert-danger">
                @foreach ($errors->all() as $message)
                <li>{{ $message }}</li>
                @endforeach
            </div>
            @endif
            <form action="{{ route('gurus.update',$guru) }}" method="post" enctype="multipart/form-data">
                @method('put')
                @csrf
                <div class="form-group">
                    <img src="{{ $guru->foto == 'default.png' ? $guru->pictureDefault : $guru->picture  }}"
                        alt="foto" style="width:100px;" class="mb-3 rounded">
                    <input type="file" name="foto" class="form-control" id="foto">
                </div>
                <x-input type="text" attr="nip" label="NIP" value="{{ $guru->nip }}" />
                <x-input type="text" attr="nama" label="Nama" value="{{ $guru->nama }}" />
                <x-input type="text" attr="email" label="Email" value="{{ $guru->email }}" />
                <x-select2 :isSelected="$guru->mapels" label="Mengajar Matapelajaran" attr="mapel" :dataArray="$mapels"
                    valueOption="id" labelOption="nm_mapel" />
                <x-select2 :isSelected="$guru->kelas" label="Mengajar Kelas" attr="kelas" :dataArray="$kelas"
                    valueOption="id" labelOption="kd_kelas" />
                <x-button>Update</x-button>
            </form>
        </div>
    </div>
    @push('lastScripts')
    <script src="{{ asset('assets/bundles/select2/dist/js/select2.full.min.js') }}"></script>
    @endpush
</x-app-layouts>