<x-app-layouts>

    @push('styles')
    <link rel="stylesheet" href="{{ asset('assets/bundles/select2/dist/css/select2.min.css') }}">
    <link rel="stylesheet" href="{{ asset('assets/css/custom.css') }}">

    <style>
    /* ===== GLOBAL BUTTON TEMPLATE (PERMANENT) ===== */
    .btn-glow{
        background: linear-gradient(145deg,#0f172a,#1e293b);
        color: #e2e8f0;
        border: 1px solid rgba(148,163,184,0.2);
        border-radius: 10px;
        padding: 10px 22px;
        font-weight: 600;
        letter-spacing: 1px;
        box-shadow:
            inset 0 0 10px rgba(59,130,246,0.35),
            0 4px 12px rgba(0,0,0,0.35);
        transition: all .25s ease;
        text-align:center;
        text-decoration:none;
        display:inline-block;
        margin-top:10px;
    }

    .btn-glow:hover{
        color: #fff;
        box-shadow:
            inset 0 0 14px rgba(59,130,246,0.55),
            0 6px 16px rgba(0,0,0,0.45);
        transform: translateY(-1px);
    }
    </style>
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

                <x-button class="btn-glow">
                    Update
                </x-button>

            </form>
        </div>
    </div>

    @push('lastScripts')
    <script src="{{ asset('assets/bundles/select2/dist/js/select2.full.min.js') }}"></script>
    @endpush

</x-app-layouts>