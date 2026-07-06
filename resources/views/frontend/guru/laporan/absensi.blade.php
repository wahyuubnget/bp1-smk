<x-app-layouts title="Seluruh absensi siswa">

@push('styles')
<style>
td:nth-child(1){
    width:8em;
    min-width:23em;
    word-break:break-all;
}

/* ================= STATUS STYLE ================= */
.status-badge{
    cursor:pointer;
    display:inline-block;
    min-width:35px;
    text-align:center;
    font-weight:bold;
    padding:6px 10px;
    border-radius:6px;
}

/* H = Hijau */
.status-H{
    background:#28a745;
    color:white;
}

/* I = Kuning */
.status-I{
    background:#ffc107;
    color:black;
}

/* A = Merah */
.status-A{
    background:#dc3545;
    color:white;
}

/* kosong */
.status--{
    background:#6c757d;
    color:white;
}
</style>
@endpush

<div class="card">
<div class="card-body">

{{-- TAB KELAS --}}
<ul class="nav nav-tabs" role="tablist">

@foreach ($kelas as $key => $kls)
<li class="nav-item">
<a class="nav-link {{ $loop->first ? 'active' : '' }}"
data-toggle="tab"
href="#content-{{ $key }}">
{{ $kls->kd_kelas }}
</a>
</li>
@endforeach

</ul>

<div class="tab-content">

@foreach ($kelas as $key => $kls)

<div class="tab-pane fade {{ $loop->first ? 'show active' : '' }}" id="content-{{ $key }}">

<hr>

<h5>
{{ auth()->user()->mapels->find($kls->pivot->mapel_id)->nm_mapel ?? '' }}
</h5>

<hr>

<a href="{{ route('laporan.absensi.export_excel', [$kls->id,$kls->pivot->mapel_id ?? '-']) }}"
class="btn btn-success mb-3">
<i class="fas fa-file-excel"></i> Export Excel
</a>

<div class="table-responsive">

<table class="table table-bordered">

<thead>
<tr>
<th class="bg-secondary text-white text-center">SISWA</th>

@for ($i = 1; $i <= 16; $i++)
<th class="bg-secondary text-white text-center">P {{ $i }}</th>
@endfor

</tr>
</thead>

<tbody>

@foreach ($siswa as $key => $sw)

@if ($sw->kelas_id == $kls->id)

<tr>

{{-- SISWA --}}
<td style="background:{{ $key % 2 == 0 ? '#6FB2D2' : '' }}">

<li class="media">

<img class="mr-3 rounded-circle" width="50"
src="{{ $sw->foto == 'default.png' ? $sw->pictureDefault : $sw->picture }}">

<div class="media-body">
<div class="media-title">{{ $sw->nama }}</div>
<div class="text-job">{{ $sw->nim }}</div>
</div>

</li>

</td>

{{-- ABSENSI P1 - P16 --}}
@for ($i = 1; $i <= 16; $i++)

@php
$status = '-';
$absenId = null;

foreach ($sw->absens as $absen) {
    if (
        $absen->pertemuan == $i &&
        optional($absen->jadwal)->mapel_id == $kls->pivot->mapel_id
    ) {
        $status = $absen->status ?? '-';
        $absenId = $absen->id;
        break;
    }
}
@endphp

<td class="text-center font-weight-bold"
style="background:{{ $key % 2 == 0 ? '#6FB2D2' : '' }}">

@php
$mapClass = [
    'H' => 'status-H',
    'I' => 'status-I',
    'A' => 'status-A',
    '-' => 'status--'
];

$cls = $mapClass[$status] ?? 'status--';
@endphp

<span class="status-badge {{ $cls }}"
      data-id="{{ $absenId }}"
      data-status="{{ $status }}">
    {{ $status }}
</span>

</td>

@endfor

</tr>

@endif

@endforeach

</tbody>

</table>

</div>

</div>

@endforeach

</div>

</div>
</div>

{{-- AJAX CLICK UPDATE --}}
@push('scripts')
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<script>
$(document).on('click', '.status-badge', function () {

    let el = $(this);
    let id = el.data('id');

    if (!id) return;

    $.ajax({
        url: "/absensi/update-status",
        type: "POST",
        data: {
            _token: "{{ csrf_token() }}",
            id: id
        },
        success: function (res) {

            let mapClass = ['status-H','status-I','status-A','status--'];

            el.removeClass(mapClass.join(' '));

            let newClass = 'status-' + res.status;

            el.addClass(newClass);
            el.text(res.status);

        }
    });

});
</script>
@endpush

</x-app-layouts>