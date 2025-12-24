<?php
if (empty($this->session->userdata("nip"))) redirect('admin');

function tgl_indo($tanggal)
{
	$bulan = array(
		1 =>   'Januari',
		'Februari',
		'Maret',
		'April',
		'Mei',
		'Juni',
		'Juli',
		'Agustus',
		'September',
		'Oktober',
		'November',
		'Desember'
	);

	$pecahkan = explode('-', $tanggal);

	return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
}
?>

<!-- Bootstrap Datepicker -->
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/css/bootstrap-datepicker.min.css" />
<script src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.9.0/js/bootstrap-datepicker.min.js"></script>
<script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/bootstrap-datepicker/1.6.4/locales/bootstrap-datepicker.id.min.js" charset="UTF-8"></script>

<section class="content">
	<form id="form-laporan" class="my-2" action="<?= base_url('admin/simpan_laporan_hais') ?>" method="POST">
		<?php if ($this->session->flashdata('pesan') == "gagal"): ?>
			<div class="alert alert-failed content-text" role="alert">DATA BULAN SUDAH ADA, SILAHKAN MASUKKAN DATA PADA BULAN LAINNYA</div>
		<?php endif; ?>

		<!-- Periode input -->
		<div class="row">
			<div class="col-md-12">
				<div class="card" style="border-top: 3px solid #17a2b8">
					<div class="card-header">
						<h5 style="font-size: 1.1rem; font-weight: 400;" class="float-left m-0">Waktu Pengisian Laporan HAIs</h5>
					</div>
					<div class="card-body px-0">
						<div class="row mx-0 pl-0">
							<div class="col-md-6 col-sm-12">
								<div class="form-group">
									<label for="periode" class="form-label">Periode Pelaporan</label>
									<?php if ($laporan_hais) : ?>
										<div class="input-group date">
											<input type="text" class="form-control" value="<?= $laporan_hais->periode ?>" name="periode" autocomplete="off" readonly>
											<div class="input-group-append">
												<div class="input-group-text"><i class="fa fa-calendar"></i></div>
											</div>
										</div>
									<?php else : ?>
										<div class="input-group">
											<!-- <div class="input-group date" data-target-input="nearest"> -->
											<input type="text" class="form-control" data-target="#periode" name="periode" autocomplete="off" readonly value="<?= $periode ?>">
											<div class="input-group-append" data-target="#periode" data-toggle="datepicker">
												<div class="input-group-append">
													<div class="input-group-text"><i class="fa fa-calendar"></i></div>
												</div>
											</div>
										</div>
									<?php endif; ?>
								</div>
							</div>
							<div class="col-md-6 col-sm-12 pr-0">
								<div class="form-group">
									<label for="today" class="form-label">Tanggal Pengisian</label>
									<input type="text" class="form-control" value="<?= $laporan_hais ? tgl_indo(date('Y-m-d', strtotime($laporan_hais->tanggal))) : $today; ?>" id="today" readonly>
									<input type="hidden" class="form-control" value="<?= $laporan_hais ? $laporan_hais->id : '' ?>" name="id">
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Data RS -->
		<div class="row">
			<div class="col-md-12">
				<div class="card" style="border-top: 3px solid #17a2b8">
					<div class="card-header">
						<h5 style="font-size: 1.1rem; font-weight: 400;" class="float-left m-0">Data Rumah Sakit</h5>
					</div>
					<div class="card-body px-0">
						<div class="form-group row mx-0 pl-0">
							<label for="nama_rs" class="col-md-3 col-sm-12 col-form-label">Nama RS</label>
							<input type="text" class="col-md-9 col-sm-12 form-control" value="<?= $data_rs['nama'] ?>" id="nama_rs" name="nama_rs" readonly>
						</div>
						<div class="form-group row mx-0 pl-0">
							<label for="alamat_rs" class="col-md-3 col-sm-12 col-form-label">Alamat RS</label>
							<input type="text" class="col-md-9 col-sm-12 form-control" value="<?= $data_rs['alamat'] ?>" id="alamat_rs" name="alamat_rs" readonly>
						</div>
						<div class="form-group row mx-0 pl-0">
							<label for="kelas_rs" class="col-md-3 col-sm-12 col-form-label">Klasifikasi/Kelas RS</label>
							<input type="text" class="col-md-9 col-sm-12 form-control" value="<?= $data_rs['kelas'] ?>" id="kelas_rs" name="kelas_rs" readonly>
						</div>
						<!-- <div class="form-group row mx-0 pl-0">
							<label for="akreditasi_rs" class="col-md-3 col-sm-12 col-form-label">Status Akreditasi RS</label>
							<select name="akreditasi_rs" id="akreditasi_rs" required class="col-md-9 col-sm-12 form-control">
								<option value="">Pilih Jenis Akreditasi</option>
								<option value="Paripurna">Paripurna</option>
								<option value="Utama">Utama</option>
								<option value="Madya">Madya</option>
								<option value="Belum Akreditasi">Belum Akreditasi</option>
							</select>
								<input type="text" class="col-md-9 col-sm-12 form-control" id="akreditasi_rs" name="akreditasi_rs" value="<?= $laporan_hais ? $laporan_hais->akreditasi : '' ?>">
							</div> -->
						<!-- <div class="form-group row mx-0 pl-0">
							<label for="jumlah_tt" class="col-md-3 col-sm-12 col-form-label">Jumlah TT</label>
							<input type="number" min="0" class="col-md-9 col-sm-12 form-control" name="jumlah_tt" id="jumlah_tt" value="<?= $laporan_hais ? $laporan_hais->jumlah_tt : '' ?>">
						</div> -->
					</div>
				</div>
			</div>
		</div>

		<!-- Data Laporan Tabel 1-->
		<div class="row">
			<div class="col-md-12">
				<div class="card" style="border-top: 3px solid #17a2b8">
					<div class="card-header">
						<h5 style="font-size: 1.1rem; font-weight: 400;" class="float-left m-0">Tabel 1 Laporan Health Care Associated Infections (HAIs)</h5>
						<button type="button" class="btn btn-sm btn-primary float-right panduanTabel1 m-0"><i class="fas fa-fw fa-eye"></i> Baca Panduan</button>
					</div>
					<div class="card-body px-0">
						<div class="card">
							<div class="card-header" id="headingIcu">
								<h5 class="m-0 float-left">Ruangan ICU (Intensive Care Unit)</h5>
								<div class="form-check float-right m-0">
									<input class="form-check-input" type="checkbox" name="checkedIcu" value="0" id="checkedIcu" onchange="changedIcu()" checked>
									<label class="form-check-label" for="checkedIcu">Tidak Ada Ruangan</label>
								</div>
							</div>

							<div class="card-body icu-body">
								<h5 style="font-size: 1.1rem; font-weight: 400;" class="text-center text-bold m-0">CAUTI</h5>
								<hr>
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusCautiIcu" class="form-label">Jumlah Kasus CAUTI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_cauti_icu : '' ?>" class="form-control" id="kasusCautiIcu" name="kasusCautiIcu" onchange="cekKasus(this.value, 'CautiIcu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="jmlhHariCautiIcu" class="form-label">Jumlah lama hari pemakaian kateter urin menetap</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->pemakaian_cauti_icu : '' ?>" class="form-control" id="jmlhHariCautiIcu" name="jmlhHariCautiIcu" onchange="cekLamaHari(this.value, 'CautiIcu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenCautiIcu" class="form-label">Insiden CAUTI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_cauti_icu : '' ?>" class="form-control" id="insidenCautiIcu" name="insidenCautiIcu" readonly>
										</div>
									</div>
								</div>

								<h5 style="font-size: 1.1rem; font-weight: 400;" class="text-center text-bold m-0">VAP</h5>
								<hr>
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusVapIcu" class="form-label">Jumlah Kasus VAP</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_vap_icu : '' ?>" class="form-control" id="kasusVapIcu" name="kasusVapIcu" onchange="cekKasus(this.value, 'VapIcu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="jmlhHariVapIcu" class="form-label">Jumlah lama hari pemakaian ventilator</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->pemakaian_vap_icu : '' ?>" class="form-control" id="jmlhHariVapIcu" name="jmlhHariVapIcu" onchange="cekLamaHari(this.value, 'VapIcu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenVapIcu" class="form-label">Insiden VAP</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_vap_icu : '' ?>" class="form-control" id="insidenVapIcu" name="insidenVapIcu" readonly>
										</div>
									</div>
								</div>

								<h5 style="font-size: 1.1rem; font-weight: 400;" class="text-center text-bold m-0">CLABSI</h5>
								<hr>
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusClabsiIcu" class="form-label">Jumlah Kasus CLABSI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_clabsi_icu : '' ?>" class="form-control" id="kasusClabsiIcu" name="kasusClabsiIcu" onchange="cekKasus(this.value, 'ClabsiIcu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="jmlhHariClabsiIcu" class="form-label">Jumlah lama hari pemakaian kateter vena sentral</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->pemakaian_clabsi_icu : '' ?>" class="form-control" id="jmlhHariClabsiIcu" name="jmlhHariClabsiIcu" onchange="cekLamaHari(this.value, 'ClabsiIcu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenClabsiIcu" class="form-label">Insiden CLABSI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_clabsi_icu : '' ?>" class="form-control" id="insidenClabsiIcu" name="insidenClabsiIcu" readonly>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="card">
							<div class="card-header" id="headingHcu">
								<h5 class="m-0 float-left">Ruangan HCU (High Care Unit)</h5>
								<div class="form-check float-right m-0">
									<input class="form-check-input" type="checkbox" name="checkedHcu" value="0" id="checkedHcu" onchange="changedHcu()" checked>
									<label class="form-check-label" for="checkedHcu">Tidak Ada Ruangan</label>
								</div>
							</div>

							<div class="card-body hcu-body">
								<h5 style="font-size: 1.1rem; font-weight: 400;" class="text-center text-bold m-0">CAUTI</h5>
								<hr>
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusCautiHcu" class="form-label">Jumlah Kasus CAUTI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_cauti_hcu : '' ?>" class="form-control" id="kasusCautiHcu" name="kasusCautiHcu" onchange="cekKasus(this.value, 'CautiHcu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="jmlhHariCautiHcu" class="form-label">Jumlah lama hari pemakaian kateter urin menetap</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->pemakaian_cauti_hcu : '' ?>" class="form-control" id="jmlhHariCautiHcu" name="jmlhHariCautiHcu" onchange="cekLamaHari(this.value, 'CautiHcu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenCautiHcu" class="form-label">Insiden CAUTI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_cauti_hcu : '' ?>" class="form-control" id="insidenCautiHcu" name="insidenCautiHcu" readonly>
										</div>
									</div>
								</div>

								<h5 style="font-size: 1.1rem; font-weight: 400;" class="text-center text-bold m-0">VAP</h5>
								<hr>
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusVapHcu" class="form-label">Jumlah Kasus VAP</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_vap_hcu : '' ?>" class="form-control" id="kasusVapHcu" name="kasusVapHcu" onchange="cekKasus(this.value, 'VapHcu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="jmlhHariVapHcu" class="form-label">Jumlah lama hari pemakaian ventilator</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->pemakaian_vap_hcu : '' ?>" class="form-control" id="jmlhHariVapHcu" name="jmlhHariVapHcu" onchange="cekLamaHari(this.value, 'VapHcu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenVapHcu" class="form-label">Insiden VAP</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_vap_hcu : '' ?>" class="form-control" id="insidenVapHcu" name="insidenVapHcu" readonly>
										</div>
									</div>
								</div>

								<h5 style="font-size: 1.1rem; font-weight: 400;" class="text-center text-bold m-0">CLABSI</h5>
								<hr>
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusClabsiHcu" class="form-label">Jumlah Kasus CLABSI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_clabsi_hcu : '' ?>" class="form-control" id="kasusClabsiHcu" name="kasusClabsiHcu" onchange="cekKasus(this.value, 'ClabsiHcu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="jmlhHariClabsiHcu" class="form-label">Jumlah lama hari pemakaian kateter vena sentral</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->pemakaian_clabsi_hcu : '' ?>" class="form-control" id="jmlhHariClabsiHcu" name="jmlhHariClabsiHcu" onchange="cekLamaHari(this.value, 'ClabsiHcu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenClabsiHcu" class="form-label">Insiden CLABSI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_clabsi_hcu : '' ?>" class="form-control" id="insidenClabsiHcu" name="insidenClabsiHcu" readonly>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="card">
							<div class="card-header" id="headingNicu">
								<h5 class="m-0 float-left">Ruangan NICU (Neonatal Intensive Care Unit)/Perinatology</h5>
								<div class="form-check float-right m-0">
									<input class="form-check-input" type="checkbox" name="checkedNicu" value="0" id="checkedNicu" onchange="changedNicu()" checked>
									<label class="form-check-label" for="checkedNicu">Tidak Ada Ruangan</label>
								</div>
							</div>

							<div class="card-body nicu-body">
								<h5 style="font-size: 1.1rem; font-weight: 400;" class="text-center text-bold m-0">CAUTI</h5>
								<hr>
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusCautiNicu" class="form-label">Jumlah Kasus CAUTI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_cauti_nicu : '' ?>" class="form-control" id="kasusCautiNicu" name="kasusCautiNicu" onchange="cekKasus(this.value, 'CautiNicu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="jmlhHariCautiNicu" class="form-label">Jumlah lama hari pemakaian kateter urin menetap</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->pemakaian_cauti_nicu : '' ?>" class="form-control" id="jmlhHariCautiNicu" name="jmlhHariCautiNicu" onchange="cekLamaHari(this.value, 'CautiNicu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenCautiNicu" class="form-label">Insiden CAUTI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_cauti_nicu : '' ?>" class="form-control" id="insidenCautiNicu" name="insidenCautiNicu" readonly>
										</div>
									</div>
								</div>

								<h5 style="font-size: 1.1rem; font-weight: 400;" class="text-center text-bold m-0">VAP</h5>
								<hr>
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusVapNicu" class="form-label">Jumlah Kasus VAP</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_vap_nicu : '' ?>" class="form-control" id="kasusVapNicu" name="kasusVapNicu" onchange="cekKasus(this.value, 'VapNicu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="jmlhHariVapNicu" class="form-label">Jumlah lama hari pemakaian ventilator</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->pemakaian_vap_nicu : '' ?>" class="form-control" id="jmlhHariVapNicu" name="jmlhHariVapNicu" onchange="cekLamaHari(this.value, 'VapNicu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenVapNicu" class="form-label">Insiden VAP</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_vap_nicu : '' ?>" class="form-control" id="insidenVapNicu" name="insidenVapNicu" readonly>
										</div>
									</div>
								</div>

								<h5 style="font-size: 1.1rem; font-weight: 400;" class="text-center text-bold m-0">CLABSI</h5>
								<hr>
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusClabsiNicu" class="form-label">Jumlah Kasus CLABSI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_clabsi_nicu : '' ?>" class="form-control" id="kasusClabsiNicu" name="kasusClabsiNicu" onchange="cekKasus(this.value, 'ClabsiNicu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="jmlhHariClabsiNicu" class="form-label">Jumlah lama hari pemakaian kateter vena sentral</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->pemakaian_clabsi_nicu : '' ?>" class="form-control" id="jmlhHariClabsiNicu" name="jmlhHariClabsiNicu" onchange="cekLamaHari(this.value, 'ClabsiNicu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenClabsiNicu" class="form-label">Insiden CLABSI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_clabsi_nicu : '' ?>" class="form-control" id="insidenClabsiNicu" name="insidenClabsiNicu" readonly>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="card">
							<div class="card-header" id="headingPicu">
								<h5 class="m-0 float-left">Ruangan PICU (Pediatric Intensive Care Unit)</h5>
								<div class="form-check float-right m-0">
									<input class="form-check-input" type="checkbox" name="checkedPicu" value="0" id="checkedPicu" onchange="changedPicu()" checked>
									<label class="form-check-label" for="checkedPicu">Tidak Ada Ruangan</label>
								</div>
							</div>

							<div class="card-body picu-body">
								<h5 style="font-size: 1.1rem; font-weight: 400;" class="text-center text-bold m-0">CAUTI</h5>
								<hr>
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusCautiPicu" class="form-label">Jumlah Kasus CAUTI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_cauti_picu : '' ?>" class="form-control" id="kasusCautiPicu" name="kasusCautiPicu" onchange="cekKasus(this.value, 'CautiPicu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="jmlhHariCautiPicu" class="form-label">Jumlah lama hari pemakaian kateter urin menetap</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->pemakaian_cauti_picu : '' ?>" class="form-control" id="jmlhHariCautiPicu" name="jmlhHariCautiPicu" onchange="cekLamaHari(this.value, 'CautiPicu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenCautiPicu" class="form-label">Insiden CAUTI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_cauti_picu : '' ?>" class="form-control" id="insidenCautiPicu" name="insidenCautiPicu" readonly>
										</div>
									</div>
								</div>

								<h5 style="font-size: 1.1rem; font-weight: 400;" class="text-center text-bold m-0">VAP</h5>
								<hr>
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusVapPicu" class="form-label">Jumlah Kasus VAP</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_vap_picu : '' ?>" class="form-control" id="kasusVapPicu" name="kasusVapPicu" onchange="cekKasus(this.value, 'VapPicu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="jmlhHariVapPicu" class="form-label">Jumlah lama hari pemakaian ventilator</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->pemakaian_vap_picu : '' ?>" class="form-control" id="jmlhHariVapPicu" name="jmlhHariVapPicu" onchange="cekLamaHari(this.value, 'VapPicu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenVapPicu" class="form-label">Insiden VAP</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_vap_picu : '' ?>" class="form-control" id="insidenVapPicu" name="insidenVapPicu" readonly>
										</div>
									</div>
								</div>

								<h5 style="font-size: 1.1rem; font-weight: 400;" class="text-center text-bold m-0">CLABSI</h5>
								<hr>
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusClabsiPicu" class="form-label">Jumlah Kasus CLABSI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_clabsi_picu : '' ?>" class="form-control" id="kasusClabsiPicu" name="kasusClabsiPicu" onchange="cekKasus(this.value, 'ClabsiPicu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="jmlhHariClabsiPicu" class="form-label">Jumlah lama hari pemakaian kateter vena sentral</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->pemakaian_clabsi_picu : '' ?>" class="form-control" id="jmlhHariClabsiPicu" name="jmlhHariClabsiPicu" onchange="cekLamaHari(this.value, 'ClabsiPicu')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenClabsiPicu" class="form-label">Insiden CLABSI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_clabsi_picu : '' ?>" class="form-control" id="insidenClabsiPicu" name="insidenClabsiPicu" readonly>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Data Laporan Tabel 2 -->
		<div class="row">
			<div class="col-md-12">
				<div class="card" style="border-top: 3px solid #17a2b8">
					<div class="card-header">
						<h5 style="font-size: 1.1rem; font-weight: 400;" class="float-left m-0">Tabel 2 Laporan Health Care Associated Infections (HAIs)</h5>
						<button type="button" class="btn btn-sm btn-primary float-right panduanTabel2 m-0"><i class="fas fa-fw fa-eye"></i> Baca Panduan</button>
					</div>
					<div class="card-body px-0">
						<div class="card">
							<div class="card-header" id="headingOrthopedi">
								<h5 class="m-0 float-left">Tindakan Operasi Bedah Orthopedi (ORIF atau Total Hip Replacement)</h5>
								<div class="form-check float-right m-0">
									<input class="form-check-input" type="checkbox" name="checkedOrthopedi" value="0" id="checkedOrthopedi" onchange="changedOrthopedi()" checked>
									<label class="form-check-label" for="checkedOrthopedi">Tidak Ada Layanan</label>
								</div>
							</div>
							<div class="card-body orthopedi-body">
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusOrthopedi" class="form-label">Jumlah Kasus SSI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_ssi_orthopedi : '' ?>" class="form-control" id="kasusOrthopedi" name="kasusOrthopedi" onchange="cekKasusSSI(this.value, 'Orthopedi')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="tindakanOrthopedi" class="form-label">Jumlah Tindakan Operasi</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->tidak_operasi_orthopedi : '' ?>" class="form-control" id="tindakanOrthopedi" name="tindakanOrthopedi" onchange="cekTindakanSSI(this.value, 'Orthopedi')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenOrthopedi" class="form-label">Insiden SSI (%)</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_ssi_orthopedi : '' ?>" class="form-control" id="insidenOrthopedi" name="insidenOrthopedi" readonly>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="card">
							<div class="card-header" id="headingSeksioSesaria">
								<h5 class="m-0 float-left">Tindakan Operasi Seksio Sesaria</h5>
								<div class="form-check float-right m-0">
									<input class="form-check-input" type="checkbox" name="checkedSeksioSesaria" value="0" id="checkedSeksioSesaria" onchange="changedSeksioSesaria()" checked>
									<label class="form-check-label" for="checkedSeksioSesaria">Tidak Ada Layanan</label>
								</div>
							</div>
							<div class="card-body seksiosesaria-body">
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusSeksioSesaria" class="form-label">Jumlah Kasus SSI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_ssi_seksio_sesaria : '' ?>" class="form-control" id="kasusSeksioSesaria" name="kasusSeksioSesaria" onchange="cekKasusSSI(this.value, 'SeksioSesaria')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="tindakanSeksioSesaria" class="form-label">Jumlah Tindakan Operasi</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->tidak_operasi_seksio_sesaria : '' ?>" class="form-control" id="tindakanSeksioSesaria" name="tindakanSeksioSesaria" onchange="cekTindakanSSI(this.value, 'SeksioSesaria')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenSeksioSesaria" class="form-label">Insiden SSI (%)</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_ssi_seksio_sesaria : '' ?>" class="form-control" id="insidenSeksioSesaria" name="insidenSeksioSesaria" readonly>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="card">
							<div class="card-header" id="headingApendektomi">
								<h5 class="m-0 float-left">Tindakan Operasi Apendektomi</h5>
								<div class="form-check float-right m-0">
									<input class="form-check-input" type="checkbox" name="checkedApendektomi" value="0" id="checkedApendektomi" onchange="changedApendektomi()" checked>
									<label class="form-check-label" for="checkedApendektomi">Tidak Ada Layanan</label>
								</div>
							</div>
							<div class="card-body apendektomi-body">
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusApendektomi" class="form-label">Jumlah Kasus SSI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_ssi_apendektomi : '' ?>" class="form-control" id="kasusApendektomi" name="kasusApendektomi" onchange="cekKasusSSI(this.value, 'Apendektomi')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="tindakanApendektomi" class="form-label">Jumlah Tindakan Operasi</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->tidak_operasi_apendektomi : '' ?>" class="form-control" id="tindakanApendektomi" name="tindakanApendektomi" onchange="cekTindakanSSI(this.value, 'Apendektomi')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenApendektomi" class="form-label">Insiden SSI (%)</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_ssi_apendektomi : '' ?>" class="form-control" id="insidenApendektomi" name="insidenApendektomi" readonly>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="card">
							<div class="card-header" id="headingHerniotomi">
								<h5 class="m-0 float-left">Tindakan Operasi Herniotomi</h5>
								<div class="form-check float-right m-0">
									<input class="form-check-input" type="checkbox" name="checkedHerniotomi" value="0" id="checkedHerniotomi" onchange="changedHerniotomi()" checked>
									<label class="form-check-label" for="checkedHerniotomi">Tidak Ada Layanan</label>
								</div>
							</div>
							<div class="card-body herniotomi-body">
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusHerniotomi" class="form-label">Jumlah Kasus SSI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_ssi_herniotomi : '' ?>" class="form-control" id="kasusHerniotomi" name="kasusHerniotomi" onchange="cekKasusSSI(this.value, 'Herniotomi')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="tindakanHerniotomi" class="form-label">Jumlah Tindakan Operasi</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->tidak_operasi_herniotomi : '' ?>" class="form-control" id="tindakanHerniotomi" name="tindakanHerniotomi" onchange="cekTindakanSSI(this.value, 'Herniotomi')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenHerniotomi" class="form-label">Insiden SSI (%)</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_ssi_herniotomi : '' ?>" class="form-control" id="insidenHerniotomi" name="insidenHerniotomi" readonly>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="card">
							<div class="card-header" id="headingKatarak">
								<h5 class="m-0 float-left">Tindakan Operasi Katarak</h5>
								<div class="form-check float-right m-0">
									<input class="form-check-input" type="checkbox" name="checkedKatarak" value="0" id="checkedKatarak" onchange="changedKatarak()" checked>
									<label class="form-check-label" for="checkedKatarak">Tidak Ada Layanan</label>
								</div>
							</div>
							<div class="card-body katarak-body">
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusKatarak" class="form-label">Jumlah Kasus SSI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_ssi_katarak : '' ?>" class="form-control" id="kasusKatarak" name="kasusKatarak" onchange="cekKasusSSI(this.value, 'Katarak')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="tindakanKatarak" class="form-label">Jumlah Tindakan Operasi</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->tidak_operasi_katarak : '' ?>" class="form-control" id="tindakanKatarak" name="tindakanKatarak" onchange="cekTindakanSSI(this.value, 'Katarak')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenKatarak" class="form-label">Insiden SSI (%)</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_ssi_katarak : '' ?>" class="form-control" id="insidenKatarak" name="insidenKatarak" readonly>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="card">
							<div class="card-header" id="headingCabg">
								<h5 class="m-0 float-left">Tindakan Operasi CABG (Coronary Artery Bypass Surgery)</h5>
								<div class="form-check float-right m-0">
									<input class="form-check-input" type="checkbox" name="checkedCabg" value="0" id="checkedCabg" onchange="changedCabg()" checked>
									<label class="form-check-label" for="checkedCabg">Tidak Ada Layanan</label>
								</div>
							</div>
							<div class="card-body cabg-body">
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusCabg" class="form-label">Jumlah Kasus SSI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_ssi_cabg : '' ?>" class="form-control" id="kasusCabg" name="kasusCabg" onchange="cekKasusSSI(this.value, 'Cabg')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="tindakanCabg" class="form-label">Jumlah Tindakan Operasi</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->tidak_operasi_cabg : '' ?>" class="form-control" id="tindakanCabg" name="tindakanCabg" onchange="cekTindakanSSI(this.value, 'Cabg')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenCabg" class="form-label">Insiden SSI (%)</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_ssi_cabg : '' ?>" class="form-control" id="insidenCabg" name="insidenCabg" readonly>
										</div>
									</div>
								</div>
							</div>
						</div>

						<div class="card">
							<div class="card-header" id="headingTjp">
								<h5 class="m-0 float-left">Tindakan Operasi Tumor Jinak Payudara</h5>
								<div class="form-check float-right m-0">
									<input class="form-check-input" type="checkbox" name="checkedTjp" value="0" id="checkedTjp" onchange="changedTjp()" checked>
									<label class="form-check-label" for="checkedTjp">Tidak Ada Layanan</label>
								</div>
							</div>
							<div class="card-body tjp-body">
								<div class="row mx-0 px-0">
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="kasusTjp" class="form-label">Jumlah Kasus SSI</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->kasus_ssi_tjp : '' ?>" class="form-control" id="kasusTjp" name="kasusTjp" onchange="cekKasusSSI(this.value, 'Tjp')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="tindakanTjp" class="form-label">Jumlah Tindakan Operasi</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->tidak_operasi_tjp : '' ?>" class="form-control" id="tindakanTjp" name="tindakanTjp" onchange="cekTindakanSSI(this.value, 'Tjp')">
										</div>
									</div>
									<div class="col-md-4 col-sm-12">
										<div class="form-group">
											<label for="insidenTjp" class="form-label">Insiden SSI (%)</label>
											<input type="number" min="0" value="<?= $laporan_hais ? $laporan_hais->insiden_ssi_tjp : '' ?>" class="form-control" id="insidenTjp" name="insidenTjp" readonly>
										</div>
									</div>
								</div>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Button trigger modal -->
		<div class="row">
			<div class="col">
				<button type="button" class="btn btn-primary btn-form savePopUpButton">Simpan</button>
			</div>
		</div>
	</form>
</section>

<div class="modal fade" id="modalPanduanTabel1" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLongTitle">Keterangan & Definisi Operasional Form Tabel 1</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>

			<div class="modal-body">
				<table class="table" width="100%">
					<thead>
						<tr>
							<th colspan="3">Keterangan Form:</th>
						</tr>
					</thead>
					<tbody>
						<tr>
							<th class="align-middle" width="25%">CAUTI</th>
							<td class="align-middle" width="3%">:</td>
							<td class="align-middle" width="72%"><i>Catheter Associated Urinary Tract Infection</i></td>
						</tr>
						<tr>
							<th class="align-middle" width="25%">VAP</th>
							<td class="align-middle" width="3%">:</td>
							<td class="align-middle" width="72%"><i>Ventilator Associated Pneumonia</i></td>
						</tr>
						<tr>
							<th class="align-middle" width="25%">CLABSI</th>
							<td class="align-middle" width="3%">:</td>
							<td class="align-middle" width="72%"><i>Central Line Associated Blood Stream Infection</i></td>
						</tr>
						<tr>
							<th class="align-middle" width="25%">Rumus Insiden CAUTI</th>
							<td class="align-middle" width="3%">:</td>
							<td class="align-middle" width="72%">Insiden = Jumlah Kasus/Jumlah Lama Hari Pemakaian * 1000 <i>catheter urinary-days</i></td>
						</tr>
						<tr>
							<th class="align-middle" width="25%">Rumus Insiden VAP</th>
							<td class="align-middle" width="3%">:</td>
							<td class="align-middle" width="72%">Insiden = Jumlah Kasus/Jumlah Lama Hari Pemakaian * 1000 <i>ventilator-days</i></td>
						</tr>
						<tr>
							<th class="align-middle" width="25%">Rumus Insiden CLABSI</th>
							<td class="align-middle" width="3%">:</td>
							<td class="align-middle" width="72%">Insiden = Jumlah Kasus/Jumlah Lama Hari Pemakaian * 1000 <i>central lines-days</i></td>
						</tr>
						<tr>
							<th class="align-middle" width="25%">ICU</th>
							<td class="align-middle" width="3%">:</td>
							<td class="align-middle" width="72%"><i>Intensive Care Unit</i></td>
						</tr>
						<tr>
							<th class="align-middle" width="25%">HCU</th>
							<td class="align-middle" width="3%">:</td>
							<td class="align-middle" width="72%"><i>High Care Unit</i></td>
						</tr>
						<tr>
							<th class="align-middle" width="25%">NICU</th>
							<td class="align-middle" width="3%">:</td>
							<td class="align-middle" width="72%"><i>Neonatal Intensive Care Unit/Perinatology</i></td>
						</tr>
						<tr>
							<th class="align-middle" width="25%">PICU</th>
							<td class="align-middle" width="3%">:</td>
							<td class="align-middle" width="72%"><i>Pediatric Intensive Care Unit</i></td>
						</tr>
					</tbody>
				</table>

				<table class="table" width="100%">
					<thead>
						<tr>
							<th colspan="3">Definisi Operasional:</th>
						</tr>
					</thead>
					<tbody class="text-justify">
						<tr>
							<th width="12%">CAUTI</th>
							<td width="3%">:</td>
							<td width="85%">
								Catheter Urinary Tract Infection (CAUTI) adalah Infeksi Saluran Kemih (ISK) yang terjadi pada pasien, dimana pada pasien tersebut telah terpasang kateter urin selama lebih dari 2 hari berturut-turut dimana hari saat pemasangan kateter dihitung sebagai hari pertama DAN pada saat terjadi ISK kateter masih terpasang atau telah dilepas 1 hari sebelumnya. Jika kateter urin sudah terpasang sejak sebelum pasien masuk RS, maka hari pertama pemasangan kateter urin dihitung pada saat pasien masuk RS. Diagnosis CAUTI harus memenuhi kriteria 1,2 DAN 3 berikut ini:
								<ol>
									<li>Kateter urin telah terpasang selama lebih dari 2 hari berturut-turut</li>
									<li>Pasien memiliki minimal 1 dari gejala berikut ini : demam (>38℃), nyeri suprapubik, nyeri pada sudut costovertebrae, sering berkemih, rasa tak dapat menahan berkemih, disuria</li>
									<li>Kultur urin positif dan ditemukan tidak lebih dari 2 jenis koloni, dengan jumlah salah satu jenis koloni ≥10^5 CFU/ml.</li>
								</ol>
							</td>
						</tr>
						<tr>
							<th width="12%">VAP</th>
							<td width="3%">:</td>
							<td width="85%">
								Ventilator Associated Pneumonia (VAP) adalah Infeksi saluran nafas yang terjadi setelah pemasangan ventilator selama minimal 4 hari berturut-turut (hari saat pemasangan dihitung sebagai hari ke-1), dimana telah mulai terjadi penurunan status respiratory pada hari ke-3 pemasangan ventilator dan sebelumnya pasien telah mengalami fase stabil/perbaikan dengan menggunakan ventilator.
								Diagnosis VAP harus memenuhi kriteria Suhu > 38 °C atau < 36°C ATAU jumlah lekosit ≥ 12,000 cells/mm3 atau ≤ 4,000 cells/mm3 DAN memenuhi salah satu kriteria di berikut:
									<ol>
									<li>Hasil kultur positif dengan ditemukannya bakteri patogen yang memenuhi cut off point kultur kuantitatif atau semi kuantitatif tanpa harus disertai adanya sekret purulen dari saluran nafas</li>
									<li>Terdapat sekret purulen dari saluran nafas DAN hasil kultur positif namun tidak mencapai cut off point atau didapatkan kultur positif melalui metode kultur kualitatif</li>
									<li>
										Terdapat hasil positif dari salah satu uji berikut:
										<ul>
											<li>Teridentifikasi organisme dari cairan pleura yang diambil saat prosedur throsentesis atau diambil dalam waktu 24 jam setelah pemasangan chest tube</li>
											<li>Hasil uji histopatologi mendukung ke arah infeksi paru</li>
											<li>Uji Legionella sp positif</li>
											<li>Ditemukan influenzae influenzae, resporatory syncytial virus, adenovirus, parainfluenzae virus, rhinovirus, humanmetapneumovirus, coronavirus</li>
										</ul>
									</li>
									</ol>
							</td>
						</tr>
						<tr>
							<th width="12%">VAP</th>
							<td width="3%">:</td>
							<td width="85%">
								Central Line Associated Blood Stream Infection (CLABSI ) adalah infeksi yang terjadi setelah penggunaan kateter vena sentral selama lebih dari 2 hari berturut-turut (hari saat pemasangan dihitung sebagai hari pertama) DAN infeksi terjadi saat kateter vena sentral masih terpasang atau sudah dilepas 1 hari sebelumnya. Diagnosis CLABSI ditegakkan berdasarkan adanya hasil kultur darah positif, yaitu ditemukannya bakteri patogen yang tidak berhubungan dengan infeksi pada organ tubuh yang lain dan bukan merupakan infeksi sekunder.
							</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<div class="modal fade" id="modalPanduanTabel2" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title" id="exampleModalLongTitle">Keterangan & Definisi Operasional Form Tabel 2</h5>
				<button type="button" class="close" data-dismiss="modal" aria-label="Close">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>

			<div class="modal-body">
				<table class="table" width="100%">
					<thead>
						<tr>
							<th colspan="3">Keterangan Form:</th>
						</tr>
					</thead>
					<tbody class="text-justify">
						<tr>
							<th width="17%">SSI</th>
							<td width="3%">:</td>
							<td width="80%"><i>Surgical Site Infection</i></td>
						</tr>
						<tr>
							<th width="17%">Rumus Insiden SSI</th>
							<td width="3%">:</td>
							<td width="80%">Insiden = Jumlah Kasus/Jumlah Tindakan Operasi * 100</td>
						</tr>
						<tr>
							<th width="17%">ORIF</th>
							<td width="3%">:</td>
							<td width="80%"><i>Open Reduction and Internal Fixation</i></td>
						</tr>
						<tr>
							<th width="17%">CABG</th>
							<td width="3%">:</td>
							<td width="80%"><i>Coronary artery bypass surgery</i></td>
						</tr>
						<tr>
							<th width="17%">Catatan</th>
							<td width="3%">:</td>
							<td width="80%">Surveilans SSI hanya dilakukan terhadap jenis operasi bersih, yaitu operasi yang tidak terinfeksi dan tidak ada tanda-tanda inflamasi serta tidak menembus saluran nafas, saluran cerna dan saluran urogenital.</td>
						</tr>
					</tbody>
				</table>

				<table class="table" width="100%">
					<thead>
						<tr>
							<th colspan="3">Definisi Operasional:</th>
						</tr>
					</thead>
					<tbody class="text-justify">
						<tr>
							<th width="17%">SSI Superfisial</th>
							<td width="3%">:</td>
							<td width="80%">
								<i>Surgical Site Infection</i> (SSI) superfisial adalah infeksi yang terjadi pada daerah insisi dalam waktu 30 hari pasca pembedahan (hari saaat operasi dihitung sebagai hari ke-1) dan hanya meliputi kulit dan subkutan pada daerah insisi dan pasien memenuhi minimal 1 dari kriteria berikut:
								<ul>
									<li>Pus keluar dari luka operasi atau drain yang dipasang diatas fascia</li>
									<li>Hasil kultur cairan yang keluar dari luka atau jaringan yang diambil secara aseptik menunjukkan adanya pertumbuhan mikroorganisme</li>
									<li>Insisi superfisial yang dilakukan oleh dokter tanpa dilakukan uji kultur pus/jaringan DAN terdapat minimal 1 tanda–tanda berikut: nyeri lokal, bengkak lokal, kemerahan dan hangat lokal</li>
									<li>Diagnosis SSI superfisial oleh dokter.</li>
								</ul>
							</td>
						</tr>
						<tr>
							<th width="17%">SSI Profunda/Deep</th>
							<td width="3%">:</td>
							<td width="80%">
								<i>Surgical Site Infection</i> (SSI) profunda/deep adalah infeksi yang terjadi pada daerah insisi dalam waktu 30 atau 90 hari pasca pembedahan (hari saat operasi dihitung sebagai hari ke-1) DAN meliputi jaringan lunak yang dalam pada daerah incisi (misal fascia dan otot) DAN pasien memenuhi minimal 1 dari kriteria berikut:
								<ul>
									<li>Pus keluar dari luka operasi jaringan lunak yang dalam</li>
									<li>Insisi dalam mengalami dehisensi spontan, atau dibuka secara sengaja atau dilakukan aspirasi pus oleh dokter DAN ditemukan mikroorganisme pada hasil kultur ATAU tidak dilakukan kultur. Hasil kultur negatif tidak mendukung ke arah SSI DAN terdapat minimal 1 tanda–tanda berikut: demam (>38℃), nyeri lokal</li>
									<li>Adanya abses atau bukti infeksi lain dari area insisi dalam.</li>
								</ul>
							</td>
						</tr>
						<tr>
							<th width="17%">SSI Organ/Rongga</th>
							<td width="3%">:</td>
							<td width="80%">
								<i>Surgical Site Infection</i> (SSI) organ/rongga harus memenuhi kriteria sebagai berikut: <br>
								Infeksi timbul dalam waktu 30 atau 90 hari setelah prosedur pembedahan (hari saat pembedahan dihitung sebagai hari ke-1) DAN pembedahan dilakukan pada lapisan yang lebih dalam daripada fascia dan otot DAN pasien memenuhi minimal 1 kriteria berikut:
								<ul>
									<li>Drainase purulen dari drain yang dimasukkan ke dalam organ/rongga</li>
									<li>Ditemukan pertumbuhan mikroorganisme dari kultur cairan atau jaringan pada organ/rongga</li>
									<li>Adanya abses atau bukti infeksi yang mengenai organ/rongga.</li>
								</ul>
							</td>
						</tr>
					</tbody>
				</table>
			</div>
		</div>
	</div>
</div>

<!-- Modal Pemberitahuan -->
<div class="modal" tabindex="-1" role="dialog" id="popUpLate">
	<div class="modal-dialog modal-dialog-centered" role="document">
		<div class="modal-content">
			<div class="modal-header">
				<h5 class="modal-title mx-auto">Pemberitahuan</h5>
			</div>
			<div class="modal-body">
				Maaf, penginputan data untuk <span id="lateStatus"></span> telah ditutup.
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-secondary" data-dismiss="modal">Tutup</button>
			</div>
		</div>
	</div>
</div>

<!-- Modal Simpan -->
<div class="modal fade" id="modalsimpan" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-dialog-centered">
		<div class="modal-content">
			<div class="modal-header">
				<h4 class="modal-title">Data akan <?= $laporan_hais ? 'diperbaharui' : 'disimpan' ?></h4>
				<button type="button" class="close" data-dismiss="modal">&times;</button>
			</div>
			<div class="modal-body text-center" id="showdata">
				<p>Harap pastikan data yang diisi pada form telah benar sebelum klik tombol Lanjutkan.</p>
			</div>
			<div class="modal-footer">
				<button type="button" class="btn btn-sm btn-primary mx-auto" id="btn-submit">Lanjutkan</button>
			</div>
		</div>
	</div>
</div>

<script type='text/javascript'>
	$(".panduanTabel1").click(function() {
		$("#modalPanduanTabel1").modal();
	})

	$(".panduanTabel2").click(function() {
		$("#modalPanduanTabel2").modal();
	})

	// $('#periode').datepicker({
	// 	autoclose: true,
	// 	format: 'MM yyyy',
	// 	startView: "months", 
	// 	minViewMode: "months",
	// 	orientation: "left",
	// 	language: "id",
	// 	locale: "id",
	// });

	function changedIcu() {
		if ($('#checkedIcu').is(":checked")) {
			$(".icu-body").hide();
			document.getElementById("kasusCautiIcu").disabled = true;
			document.getElementById("jmlhHariCautiIcu").disabled = true;
			document.getElementById("insidenCautiIcu").disabled = true;
			document.getElementById("kasusVapIcu").disabled = true;
			document.getElementById("jmlhHariVapIcu").disabled = true;
			document.getElementById("insidenVapIcu").disabled = true;
			document.getElementById("kasusClabsiIcu").disabled = true;
			document.getElementById("jmlhHariClabsiIcu").disabled = true;
			document.getElementById("insidenClabsiIcu").disabled = true;
		} else {
			$(".icu-body").show();
			document.getElementById("kasusCautiIcu").disabled = false;
			document.getElementById("jmlhHariCautiIcu").disabled = false;
			document.getElementById("insidenCautiIcu").disabled = false;
			document.getElementById("kasusVapIcu").disabled = false;
			document.getElementById("jmlhHariVapIcu").disabled = false;
			document.getElementById("insidenVapIcu").disabled = false;
			document.getElementById("kasusClabsiIcu").disabled = false;
			document.getElementById("jmlhHariClabsiIcu").disabled = false;
			document.getElementById("insidenClabsiIcu").disabled = false;
		}
	}

	function changedHcu() {
		if ($('#checkedHcu').is(":checked")) {
			$(".hcu-body").hide();
			document.getElementById("kasusCautiHcu").disabled = true;
			document.getElementById("jmlhHariCautiHcu").disabled = true;
			document.getElementById("insidenCautiHcu").disabled = true;
			document.getElementById("kasusVapHcu").disabled = true;
			document.getElementById("jmlhHariVapHcu").disabled = true;
			document.getElementById("insidenVapHcu").disabled = true;
			document.getElementById("kasusClabsiHcu").disabled = true;
			document.getElementById("jmlhHariClabsiHcu").disabled = true;
			document.getElementById("insidenClabsiHcu").disabled = true;
		} else {
			$(".hcu-body").show();
			document.getElementById("kasusCautiHcu").disabled = false;
			document.getElementById("jmlhHariCautiHcu").disabled = false;
			document.getElementById("insidenCautiHcu").disabled = false;
			document.getElementById("kasusVapHcu").disabled = false;
			document.getElementById("jmlhHariVapHcu").disabled = false;
			document.getElementById("insidenVapHcu").disabled = false;
			document.getElementById("kasusClabsiHcu").disabled = false;
			document.getElementById("jmlhHariClabsiHcu").disabled = false;
			document.getElementById("insidenClabsiHcu").disabled = false;
		}
	}

	function changedNicu() {
		if ($('#checkedNicu').is(":checked")) {
			$(".nicu-body").hide();
			document.getElementById("kasusCautiNicu").disabled = true;
			document.getElementById("jmlhHariCautiNicu").disabled = true;
			document.getElementById("insidenCautiNicu").disabled = true;
			document.getElementById("kasusVapNicu").disabled = true;
			document.getElementById("jmlhHariVapNicu").disabled = true;
			document.getElementById("insidenVapNicu").disabled = true;
			document.getElementById("kasusClabsiNicu").disabled = true;
			document.getElementById("jmlhHariClabsiNicu").disabled = true;
			document.getElementById("insidenClabsiNicu").disabled = true;
		} else {
			$(".nicu-body").show();
			document.getElementById("kasusCautiNicu").disabled = false;
			document.getElementById("jmlhHariCautiNicu").disabled = false;
			document.getElementById("insidenCautiNicu").disabled = false;
			document.getElementById("kasusVapNicu").disabled = false;
			document.getElementById("jmlhHariVapNicu").disabled = false;
			document.getElementById("insidenVapNicu").disabled = false;
			document.getElementById("kasusClabsiNicu").disabled = false;
			document.getElementById("jmlhHariClabsiNicu").disabled = false;
			document.getElementById("insidenClabsiNicu").disabled = false;
		}
	}

	function changedPicu() {
		if ($('#checkedPicu').is(":checked")) {
			$(".picu-body").hide();
			document.getElementById("kasusCautiPicu").disabled = true;
			document.getElementById("jmlhHariCautiPicu").disabled = true;
			document.getElementById("insidenCautiPicu").disabled = true;
			document.getElementById("kasusVapPicu").disabled = true;
			document.getElementById("jmlhHariVapPicu").disabled = true;
			document.getElementById("insidenVapPicu").disabled = true;
			document.getElementById("kasusClabsiPicu").disabled = true;
			document.getElementById("jmlhHariClabsiPicu").disabled = true;
			document.getElementById("insidenClabsiPicu").disabled = true;
		} else {
			$(".picu-body").show();
			document.getElementById("kasusCautiPicu").disabled = false;
			document.getElementById("jmlhHariCautiPicu").disabled = false;
			document.getElementById("insidenCautiPicu").disabled = false;
			document.getElementById("kasusVapPicu").disabled = false;
			document.getElementById("jmlhHariVapPicu").disabled = false;
			document.getElementById("insidenVapPicu").disabled = false;
			document.getElementById("kasusClabsiPicu").disabled = false;
			document.getElementById("jmlhHariClabsiPicu").disabled = false;
			document.getElementById("insidenClabsiPicu").disabled = false;
		}
	}

	function changedTjp() {
		if ($('#checkedTjp').is(":checked")) {
			$(".tjp-body").hide();
			document.getElementById("kasusTjp").disabled = true;
			document.getElementById("tindakanTjp").disabled = true;
			document.getElementById("insidenTjp").disabled = true;
		} else {
			$(".tjp-body").show();
			document.getElementById("kasusTjp").disabled = false;
			document.getElementById("tindakanTjp").disabled = false;
			document.getElementById("insidenTjp").disabled = false;
		}
	}

	function changedCabg() {
		if ($('#checkedCabg').is(":checked")) {
			$(".cabg-body").hide();
			document.getElementById("kasusCabg").disabled = true;
			document.getElementById("tindakanCabg").disabled = true;
			document.getElementById("insidenCabg").disabled = true;
		} else {
			$(".cabg-body").show();
			document.getElementById("kasusCabg").disabled = false;
			document.getElementById("tindakanCabg").disabled = false;
			document.getElementById("insidenCabg").disabled = false;
		}
	}

	function changedKatarak() {
		if ($('#checkedKatarak').is(":checked")) {
			$(".katarak-body").hide();
			document.getElementById("kasusKatarak").disabled = true;
			document.getElementById("tindakanKatarak").disabled = true;
			document.getElementById("insidenKatarak").disabled = true;
		} else {
			$(".katarak-body").show();
			document.getElementById("kasusKatarak").disabled = false;
			document.getElementById("tindakanKatarak").disabled = false;
			document.getElementById("insidenKatarak").disabled = false;
		}
	}

	function changedHerniotomi() {
		if ($('#checkedHerniotomi').is(":checked")) {
			$(".herniotomi-body").hide();
			document.getElementById("kasusHerniotomi").disabled = true;
			document.getElementById("tindakanHerniotomi").disabled = true;
			document.getElementById("insidenHerniotomi").disabled = true;
		} else {
			$(".herniotomi-body").show();
			document.getElementById("kasusHerniotomi").disabled = false;
			document.getElementById("tindakanHerniotomi").disabled = false;
			document.getElementById("insidenHerniotomi").disabled = false;
		}
	}

	function changedApendektomi() {
		if ($('#checkedApendektomi').is(":checked")) {
			$(".apendektomi-body").hide();
			document.getElementById("kasusApendektomi").disabled = true;
			document.getElementById("tindakanApendektomi").disabled = true;
			document.getElementById("insidenApendektomi").disabled = true;
		} else {
			$(".apendektomi-body").show();
			document.getElementById("kasusApendektomi").disabled = false;
			document.getElementById("tindakanApendektomi").disabled = false;
			document.getElementById("insidenApendektomi").disabled = false;
		}
	}

	function changedOrthopedi() {
		if ($('#checkedOrthopedi').is(":checked")) {
			$(".orthopedi-body").hide();
			document.getElementById("kasusOrthopedi").disabled = true;
			document.getElementById("tindakanOrthopedi").disabled = true;
			document.getElementById("insidenOrthopedi").disabled = true;
		} else {
			$(".orthopedi-body").show();
			document.getElementById("kasusOrthopedi").disabled = false;
			document.getElementById("tindakanOrthopedi").disabled = false;
			document.getElementById("insidenOrthopedi").disabled = false;
		}
	}

	function changedSeksioSesaria() {
		if ($('#checkedSeksioSesaria').is(":checked")) {
			$(".seksiosesaria-body").hide();
			document.getElementById("kasusSeksioSesaria").disabled = true;
			document.getElementById("tindakanSeksioSesaria").disabled = true;
			document.getElementById("insidenSeksioSesaria").disabled = true;
		} else {
			$(".seksiosesaria-body").show();
			document.getElementById("kasusSeksioSesaria").disabled = false;
			document.getElementById("tindakanSeksioSesaria").disabled = false;
			document.getElementById("insidenSeksioSesaria").disabled = false;
		}
	}

	function cekKasus(value, selector) {
		if ($('#jmlhHari' + selector).val().length == 0) {
			document.getElementById('jmlhHari' + selector).focus()
		} else {
			insiden = parseInt(value) / $('#jmlhHari' + selector).val() * 1000
			document.getElementById('insiden' + selector).value = insiden.toFixed(2);
		}
	}

	function cekLamaHari(value, selector) {
		if (parseInt(value) == 0) {
			document.getElementById('kasus' + selector).value = "0";
			document.getElementById('insiden' + selector).value = "0";
		} else if (parseInt(value) > 0) {
			if ($('#kasus' + selector).val() === "") {
				document.getElementById('kasus' + selector).focus();
			} else {
				insiden = $("#kasus" + selector).val() / parseInt(value) * 1000;
				document.getElementById('insiden' + selector).value = insiden.toFixed(2);
			}
		} else {
			insiden = $("#kasus" + selector).val() / $("#jmlhHari" + selector).val() * 1000;
			document.getElementById('insiden' + selector).value = insiden.toFixed(2);
		}
	}

	function cekKasusSSI(value, selector) {
		if ($('#tindakan' + selector).val().length == 0) {
			document.getElementById('tindakan' + selector).focus()
		} else {
			insiden = parseInt(value) / $('#tindakan' + selector).val() * 100
			document.getElementById('insiden' + selector).value = insiden.toFixed(2);
		}
	}

	function cekTindakanSSI(value, selector) {
		if (parseInt(value) == 0) {
			document.getElementById('kasus' + selector).value = "0";
			document.getElementById('insiden' + selector).value = "0";
		} else if (parseInt(value) > 0) {
			if ($('#kasus' + selector).val() === "") {
				document.getElementById('kasus' + selector).focus();
			} else {
				insiden = $("#kasus" + selector).val() / parseInt(value) * 100;
				document.getElementById('insiden' + selector).value = insiden.toFixed(2);
			}
		} else {
			insiden = $("#kasus" + selector).val() / $("#tindakan" + selector).val() * 100;
			document.getElementById('insiden' + selector).value = insiden.toFixed(2);
		}
	}

	// Submit Form
	$("#btn-submit").on('click', function() {
		$("#form-laporan").submit();
	})

	$(document).ready(function() {
		changedIcu()
		changedHcu()
		changedNicu()
		changedPicu()
		changedApendektomi()
		changedCabg()
		changedHerniotomi()
		changedKatarak()
		changedOrthopedi()
		changedSeksioSesaria()
		changedTjp()
	})
</script>

<script>
	// Check selected month and year
	var now = new Date();
	let dateNow = now.getDate();
	let monthNow = now.getMonth();
	let yearNow = now.getFullYear();

	document.querySelectorAll("#bulan option").forEach(opt => {
		if (monthNow == 0) {
			if (opt.value == 12) {
				opt.disabled = false;
			} else {
				opt.disabled = true;
			}
		} else {
			if (dateNow > 0 && dateNow < 11) {
				if (opt.value < monthNow) opt.disabled = true;
				if (opt.value > monthNow) opt.disabled = true;
			} else {
				if (opt.value > monthNow + 1) opt.disabled = true;
				if (opt.value < monthNow + 1) opt.disabled = true;
			}
		}
	})

	document.querySelectorAll("#tahun option").forEach(opt => {
		if (monthNow + 1 == 1) {
			if (opt.value < yearNow - 1) opt.disabled = true;
		} else {
			if (opt.value < yearNow) opt.disabled = true;
		}
	})

	$("#bulan").on('change', function() {
		let month = this.value;

		let lateDate = new Date(`${yearNow}-${month}-10`);
		let newDate = new Date(`${yearNow}-${monthNow + 1}-${dateNow}`);

		const months = ["Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"];

		let monthName = months[month - 1];
		let difference = newDate - lateDate;
		let totalDays = Math.ceil(difference / (1000 * 3600 * 24));

		// if (totalDays > 31) {
		// 	$("#lateStatus").text('Bulan ' + monthName);
		// 	$("#popUpLate").modal();
		// }
	});

	$("#tahun").on('change', function() {
		let year = this.value;

		// if (year < yearNow) {
		// 	$("#lateStatus").text('Tahun ' + year);
		// 	$("#popUpLate").modal();
		// }
	});

	function textCounter(field, cnt) {
		var cntfield = document.getElementById(field);
		if (cntfield.value.length > 1000) { // if too long...trim it!
			fielechar = cntfield.value.substring(0, 1000);
			document.getElementById(field).value = fielechar;
		} else {
			karakter = 1000 - cntfield.value.length;
			document.getElementById(cnt).innerHTML = karakter;
		}
	}

	$(".savePopUpButton").click(function() {
		var bulan = $('#bulan').val();
		var tahun = $('#tahun').val();

		if (bulan == "") {
			document.getElementById('bulan').focus();
		} else if (tahun == "") {
			document.getElementById('tahun').focus();
		} else {
			$("#modalsimpan").modal();
		}
	});

	$(document).keypress(function(event) {
		if (event.which == '13') {
			event.preventDefault();
		}
	});
</script>