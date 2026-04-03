<x-app-layouts title="Jadwal Pelajaran">
	@push('styles')
	<style>
		td:nth-child(2) {
			width: 20px;
			text-align: center
		}
	</style>
	@endpush
	<div class="row">
		@foreach ($jadwals as $jadwal)
		<div class="col-12 col-md-4 col-lg-4">
			<div class="pricing{{ $jadwal->hari == hariIndo() ? ' pricing-highlight' : '' }}">
				<div class="pricing-title">
					{{ $jadwal->jam_masuk .'-'.$jadwal->jam_keluar }}
				</div>
				<div class="pricing-padding">
					<div class="pricing-price">
						<div>{{ strtoupper($jadwal->hari) }}</div>
						<div>{{ $jadwal->mapel->nm_mapel }}</div>
					</div>
					<div>
						<div class="py-4">
							<p class="clearfix">
								<span class="float-left font-bold">
									Kelas
								</span>
								<span class="float-right text-muted">
									{{ $jadwal->kelas->kd_kelas }}
								</span>
							</p>
							<p class="clearfix">
								<span class="float-left font-bold">
									Nama guru
								</span>
								<span class="float-right text-muted">
									{{ $jadwal->guru->nama }}
								</span>
							</p>
							<p class="clearfix">
								<span class="float-left font-bold">
									Kode mapel
								</span>
								<span class="float-right text-muted">
									{{ $jadwal->mapel->kd_mapel }}
								</span>
							</p>
							<p>
								<span class="float-left font-bold">
									SKS
								</span>
								<span class="float-right text-muted">
									{{ $jadwal->mapel->sks }}
								</span>
							</p>
						</div>
					</div>
				</div>
				<div class="pricing-cta">
					@if (waktuSekarang() >= $jadwal->jam_masuk && waktuSekarang() <= $jadwal->jam_keluar && $jadwal->hari == hariIndo())
					<a href="{{ route('kelas.masuk',encrypt($jadwal->id)) }}">Masuk <i
						class="fas fa-arrow-right"></i></a>
					@else
					<a href="#" class="masuk">Masuk <i
						class="fas fa-arrow-right"></i></a>
					@endif
					
				</div>
			</div>
		</div>
		@endforeach
	</div>

	@push('lastScripts')
	<script>
		$(".masuk").click(function () {
			swal('Dapat masuk sesuai waktu yang ditentukan', 'Silahkan cek kembali', 'error');
		});
	</script>
	<!-- JS Libraies -->
	<script src="{{ asset('assets/bundles/sweetalert/sweetalert.min.js') }}"></script>
	<!-- Page Specific JS File -->
	<script src="{{ asset('assets/js/page/sweetalert.js') }}"></script>
	@endpush
</x-app-layouts>