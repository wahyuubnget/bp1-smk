<x-app-layouts title="Buat Matapelajaran">

    @push('styles')
    <style>
    /* ===== GLOBAL BUTTON TEMPLATE (JANGAN DIUBAH) ===== */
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

    /* ===== CARD STYLE (SAMAKAN FOTO) ===== */
    .card {
        background: #1e293b !important;
        border-radius: 20px;
        border: 1px solid rgba(255,255,255,0.05);
        max-width: 720px;
        margin: auto;
        margin-top: 40px;
        padding-bottom: 10px;
    }

    .card-header {
        background: transparent !important;
        border-bottom: 1px solid rgba(255,255,255,0.05);
        padding: 22px 28px;
        display:flex;
        justify-content:space-between;
        align-items:center;
    }

    .card-header h4 {
        color: #e2e8f0;
        font-weight:600;
        margin:0;
    }

    /* tombol kembali */
    .btn-back{
        color:#cbd5e1;
        text-decoration:none;
        font-size:14px;
    }
    .btn-back:hover{ color:white; }

    .card-body{
        padding:28px;
    }

    /* INPUT DARK seperti foto */
    .form-control {
        background: #020617 !important;
        color: #e2e8f0 !important;
        border-radius: 12px;
        border: 2px solid #1d4ed8;
        height: 50px;
    }

    /* tombol simpan ke kanan */
    .form-footer{
        display:flex;
        justify-content:flex-end;
        margin-top:25px;
    }
    </style>
    @endpush


    <div class="card">
        <div class="card-header">
            <h4>Form Create Matapelajaran</h4>
            <a href="{{ route('mapels.index') }}" class="btn-back">← Kembali</a>
        </div>

        <div class="card-body">
            <form action="{{ route('mapels.store') }}" method="post">
                @csrf

                <x-input type="text" attr="nm_mapel" label="Matapelajaran" autofocus="autofocus" />
                <x-input type="text" attr="sks" label="SKS" />

                <div class="form-footer">
                    <x-button class="btn-glow">
                        Simpan
                    </x-button>
                </div>

            </form>
        </div>
    </div>

</x-app-layouts>