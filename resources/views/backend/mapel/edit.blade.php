<x-app-layouts>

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

                <x-button class="btn-glow">
                    Simpan
                </x-button>

            </form>
        </div>
    </div>

</x-app-layouts>