<x-app-layouts title="Buat Jurusan">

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
    }

    .btn-glow:hover{
        color: #fff;
        box-shadow:
            inset 0 0 14px rgba(59,130,246,0.55),
            0 6px 16px rgba(0,0,0,0.45);
        transform: translateY(-1px);
    }
    </style>


    <!-- 🔥 WRAPPER SAMA SEPERTI HALAMAN EDIT -->
    <div class="row justify-content-center">
        <div class="col-lg-7 col-md-10 col-12">

            <div class="card shadow-sm">

                <!-- HEADER + TOMBOL KEMBALI -->
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h4 class="mb-0">Form Create Jurusan</h4>

                    <a href="{{ route('jurusan.index') }}" class="btn-back">
                        ← Kembali
                    </a>
                </div>

                <div class="card-body">

                    <!-- ALERT SUCCESS -->
                    <x-alert />

                    <!-- ERROR VALIDATION -->
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul style="margin:0;padding-left:18px;">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('jurusan.store') }}" method="post">
                        @csrf

                        <!-- INPUT -->
                        <x-input 
                            type="text" 
                            attr="nama" 
                            label="Nama Jurusan" 
                            value="{{ old('nama') }}" 
                            autofocus="autofocus"
                        />

                        <!-- BUTTON PINDAH KE KANAN BAWAH -->
                        <div class="d-flex justify-content-end mt-4">
                            <x-button class="btn-glow">
                                Simpan
                            </x-button>
                        </div>

                    </form>
                </div>

            </div>

        </div>
    </div>

</x-app-layouts>