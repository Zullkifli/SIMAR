<?php
if (empty($this->session->userdata("nip"))) redirect('admin');

$i = 0;

foreach ($rekapbulananuser as $value) {
	$i++;
}
?>

<section class="content">
	<form id="form-laporan" action="<?= base_url('admin/simpan_data') ?>" method="POST">
		<?php if ($this->session->flashdata('pesan') == "gagal"): ?>
			<div class="alert alert-failed content-text" role="alert">DATA BULAN SUDAH ADA, SILAHKAN MASUKKAN DATA PADA BULAN LAINNYA</div>
		<?php endif; ?>

		<input type="hidden" class="form-control" id="id" name="id" value="<?php echo $value['rekap_id']; ?>">

		<div class="row">
			<?php if (empty($value['terkirim'])): ?>
				<select class="list-dt form-control mt-2 mb-2 ml-4 contont-text" name="bulan" id="bulan" style="width: 30%">
				<?php else : ?>
					<input type="hidden" name="bulan" value="<?= $value['data_bulan'] ?>" />
					<select class="list-dt form-control mt-2 mb-2 ml-4 contont-text" name="bulan" id="bulan" style="width: 30%" disabled>
					<?php endif; ?>

					<option selected value=''>Pilih Bulan</option>
					<?php foreach ($databulan as $bln) { ?>
						<option value="<?= $bln['id'] ?>" <?= $value['data_bulan'] == $bln['id'] ? 'selected' : ''; ?>><?= $bln['bulan'] ?></option>
					<?php } ?>
					</select>

					<?php if (empty($value['terkirim'])) : ?>
						<select class="list-dt form-control mt-2 mb-2 ml-4 contont-text" name="tahun" id="tahun" style="width: 30%">
						<?php else : ?>
							<input type="hidden" name="tahun" value="<?= $value['data_tahun'] ?>" />
							<select class="list-dt form-control mt-2 mb-2 ml-4 contont-text" name="tahun" id="tahun" style="width: 30%" disabled>
							<?php endif; ?>
							<!-- <option selected value=''>Pilih Tahun</option>
							<?php foreach ($datatahun as $thn) { ?>
								<option value="<?= $thn['tahun'] ?>" <?= $value['data_tahun'] == $thn['tahun'] ? 'selected' : ''; ?>><?= $thn['tahun'] ?></option>
							<?php } ?> -->
							<option selected value='<?= $yearNow ?>'><?= $yearNow ?></option>
							</select>

							<?php if ($value['terkirim'] == 'ya'): ?>
								<a href="<?php echo site_url('admin/nilai/') ?>" class="btn btn-primary mt-2 mb-2 ml-5" target="_self" title="Tambah Data"> Tambah Data Baru</a>
							<?php else: ?>
								<!-- <button class="btn btn-primary mt-2 mb-2 ml-5" id="buatdata" name="buatdata" target="_self" title="Buat Data Baru"> Buat Data Baru</button> -->
							<?php endif; ?>
							<div class="col-md d-flex justify-content-end align-items-center">
								<a href="<?= base_url('admin/monitoring_pelaporan_user'); ?>" class="btn btn-secondary mt-2 mb-2">
									<i class="fas fa-fw fa-undo"></i> Kembali
								</a>
							</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h5 class="box-title">1. Kepatuhan kebersihan tangan</h5> <br>
					</div>

					<!--Numerator sama capaian analisis di jadiin 1 karena 1 row-->
					<div class="form-row">
						<!--setting kolom disini numpuk tadi makanya gabisa sama ukuranya-->
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Jumlah tindakan kebersihan tangan yang dilakukan (Num)</label>
							<input type="number" min="0" class="form-control" id="numerator-kkt" name="numerator-kkt" aaaa onchange="numkkt(this.value)" value="<?php echo isset($value['num_kkt']) ? $value['num_kkt'] : ""; ?>">
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah total peluang kebersihan tangan yang seharusnya dilakukan dalam periode observasi (Denum)</label>
							<input type="number" class="form-control" id="denumerator-kkt" name="denumerator-kkt" onchange="denumkkt(this.value)" min="200" value="<?php echo isset($value['denum_kkt']) ? $value['denum_kkt'] : "200"; ?>">
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-kkt" name="capaian-kkt" value="<?php echo isset($value['capaian_kkt']) ? $value['capaian_kkt'] : ""; ?>" disabled>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis Capaian</label>
							<textarea type="text" class="form-control" id="analisis-kkt" name="analisis-kkt" onkeyup="textCounter('analisis-kkt','analisis-kkt-limit');"><?php echo $value['analisis_kkt']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kkt-limit' name="analisis-kkt-limit" size="3" maxlength="3" value="500">1000</label>
							<?= form_error('analisis-kkt', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana Tindak Lanjut</label>
							<textarea type="text" class="form-control" id="rtl-kkt" name="rtl-kkt" onkeyup="textCounter('rtl-kkt','rtl-kkt-limit');"><?php echo $value['rtl_kkt']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kkt-limit' name="rtl-kkt-limit" size="3" maxlength="3" value="500">1000</label>
							<?= form_error('rtl-kkt', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h5 class="box-title">2. Kepatuhan penggunaan Alat Pelindung Diri (APD)</h5> <br>
					</div>

					<!--Numerator sama capaian analisis di jadiin 1 karena 1 row-->
					<div class="form-row">
						<!--setting kolom disini numpuk tadi makanya gabisa sama ukuranya-->
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Jumlah petugas yang patuh menggunakan APD sesuai indikasi dalam periode observasi (Num)</label>
							<input type="number" min="0" class="form-control" id="numerator-kpad" name="numerator-kpad" onchange="ceknum(this.value, 'kpad')" value="<?php echo isset($value['num_kpapd']) ? $value['num_kpapd'] : ""; ?>">
							<?= form_error('numerator-kpad', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah seluruh petugas yang terindikasi menggunakan APD dalam periode observasi (Denum)</label>
							<input type="number" min="0" class="form-control" id="denumerator-kpad" name="denumerator-kpad" onchange="cekdenum(this.value, 'kpad')" value="<?php echo isset($value['denum_kpapd']) ? $value['denum_kpapd'] : ""; ?>">
							<?= form_error('denumerator-kpad', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-kpad" name="capaian-kpad" value="<?php echo isset($value['capaian_kpapd']) ? $value['capaian_kpapd'] : ""; ?>" disabled>
							<?= form_error('capaian-kpapd', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-kpad" name="analisis-kpad" onkeyup="textCounter('analisis-kpad','analisis-kpad-limit');"><?php echo $value['analisis_kpapd']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kpad-limit' name="analisis-kpad-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('analisis-kpad', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-kpad" name="rtl-kpad" onkeyup="textCounter('rtl-kpad','rtl-kpad-limit');"><?php echo $value['rtl_kpapd']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kpad-limit' name="rtl-kpad-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('rtl-kkt', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h5 class="box-title">3. Kepatuhan identifikasi pasien</h5> <br>
					</div>

					<!--Numerator sama capaian analisis di jadiin 1 karena 1 row-->
					<div class="form-row">
						<!--setting kolom disini numpuk tadi makanya gabisa sama ukuranya-->
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Jumlah pemberi pelayanan yang melakukan identifikasi pasien secara benar dalam periode observasi (Num)</label>
							<input type="number" min="0" class="form-control" id="numerator-kip" name="numerator-kip" onchange="ceknum(this.value, 'kip')" value="<?php echo isset($value['num_kip']) ? $value['num_kip'] : ""; ?>">
							<?= form_error('numerator-kip', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah pemberi pelayanan yang diobservasi dalam periode observasi (Denum)</label>
							<input type="number" min="0" class="form-control" id="denumerator-kip" name="denumerator-kip" onchange="cekdenum(this.value, 'kip')" value="<?php echo isset($value['denum_kip']) ? $value['denum_kip'] : ""; ?>">
							<?= form_error('denumerator-kip', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-kip" name="capaian-kip" disabled value="<?php echo isset($value['capaian_kip']) ? $value['capaian_kip'] : ""; ?>">
							<?= form_error('capaian-kip', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-kip" name="analisis-kip" onkeyup="textCounter('analisis-kip','analisis-kip-limit');"><?php echo $value['analisis_kip']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kip-limit' name="analisis-kip-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('analisis-kip', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-kip" name="rtl-kip" onkeyup="textCounter('rtl-kip','rtl-kip-limit');"><?php echo $value['rtl_kip']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kip-limit' name="rtl-kip-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('rtl-kip', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h5 class="box-title">4. Waktu Tanggap Operasi Seksio Sesarea Emergensi</h5>
						<div class="box-tools pull-right">
							<div class="form-check">
								<input class="form-check-input" type="checkbox" name="checkedWTSSE" value="1" id="checkedWTSSE" onchange="changedWTSSE()">
								<label class="form-check-label" for="checkedWTSSE">Tutup</label>
							</div>
						</div>
					</div>

					<div class="box-body wtsse-body">
						<!--Numerator sama capaian analisis di jadiin 1 karena 1 row-->
						<div class="form-row">
							<!--setting kolom disini numpuk tadi makanya gabisa sama ukuranya-->
							<div class="form-group col-md-5">
								<label for="exampleInputEmail1">Jumlah pasien yang diputuskan tindakan seksio sesarea emergensi kategori I (satu) yang mendapatkan tindakan seksio sesarea emergensi <= 30 menit (Num)</label>
										<input type="number" min="0" class="form-control" id="numerator-wtsse" name="numerator-wtsse" onchange="ceknum(this.value, 'wtsse')" value="<?php echo isset($value['num_wtsse']) ? $value['num_wtsse'] : ""; ?>">
										<?= form_error('numerator-wtsse', '<small class="text-danger pl-3">', '</small>'); ?>
							</div>

							<div class="form-group col-md-5 offset-md-1">
								<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
								<label for="exampleInputEmail1">Jumlah pasien yang diputuskan tindakan seksio sesarea emergensi kategori I (Denum)</label>
								<input type="number" min="0" class="form-control" id="denumerator-wtsse" name="denumerator-wtsse" onchange="cekdenum(this.value, 'wtsse')" value="<?php echo isset($value['denum_wtsse']) ? $value['denum_wtsse'] : ""; ?>">
								<?= form_error('denumerator-wtsse', '<small class="text-danger pl-3">', '</small>'); ?>
							</div>
						</div>
						<!--Akhir dari bagian row 1-->

						<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
						<div class="form-row ">
							<div class="form-group col-md-5">
								<label for="exampleInputEmail1">Capaian (%)</label>
								<input type="text" class="form-control" id="capaian-wtsse" name="capaian-wtsse" disabled value="<?php echo isset($value['capaian_wtsse']) ? $value['capaian_wtsse'] : ""; ?>">
								<?= form_error('capaian-wtsse', '<small class="text-danger pl-3">', '</small>'); ?>
							</div>

							<div class="form-group col-md-5 offset-md-1">
								<label for="exampleInputEmail1">Analisis Capaian</label>
								<textarea type="text" class="form-control" id="analisis-wtsse" name="analisis-wtsse" onkeyup="textCounter('analisis-wtsse','analisis-wtsse-limit');"><?php echo $value['analisis_wtsse']; ?></textarea>
								<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-wtsse-limit' name="analisis-wtsse-limit" size="3" maxlength="3" value="1000">1000</label>
								<?= form_error('analisis-wtsse', '<small class="text-danger pl-3">', '</small>'); ?>
							</div>

						</div>
						<!--Akhir dari bagian row 1-->

						<div class="form-row">
							<div class="form-group col-md-5">
								<label for="exampleInputEmail1">Rencana tindak lanjut</label>
								<textarea type="text" class="form-control" id="rtl-wtsse" name="rtl-wtsse" onkeyup="textCounter('rtl-wtsse','rtl-wtsse-limit');"><?php echo $value['rtl_wtsse']; ?></textarea>
								<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-wtsse-limit' name="rtl-wtsse-limit" size="3" maxlength="3" value="1000">1000</label>
								<?= form_error('rencana-wtsse', '<small class="text-danger pl-3">', '</small>'); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h5 class="box-title">5. Waktu tunggu rawat jalan</h5> <br>
					</div>

					<!--Numerator sama capaian analisis di jadiin 1 karena 1 row-->
					<div class="form-row">
						<!--setting kolom disini numpuk tadi makanya gabisa sama ukuranya-->
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Jumlah pasien rawat jalan dengan waktu tunggu <= 60 menit (Num)</label>
									<input type="number" min="0" class="form-control" id="numerator-wtrj" name="numerator-wtrj" onchange="ceknum(this.value, 'wtrj')" value="<?php echo isset($value['num_wtrj']) ? $value['num_wtrj'] : ""; ?>">
									<?= form_error('numerator-wtrj', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah pasien rawat jalan yang diamati (Denum)</label>
							<input type="number" min="0" class="form-control" id="denumerator-wtrj" name="denumerator-wtrj" onchange="cekdenum(this.value, 'wtrj')" value="<?php echo isset($value['denum_wtrj']) ? $value['denum_wtrj'] : ""; ?>">
							<?= form_error('denumerator-wtrj', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-wtrj" name="capaian-wtrj" disabled value="<?php echo isset($value['capaian_wtrj']) ? $value['capaian_wtrj'] : ""; ?>">
							<?= form_error('capaian-wtrj', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-wtrj" name="analisis-wtrj" onkeyup="textCounter('analisis-wtrj','analisis-wtrj-limit');"><?php echo $value['analisis_wtrj']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-wtrj-limit' name="analisis-wtrj-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('analisis-wtrj', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-wtrj" name="rtl-wtrj" onkeyup="textCounter('rtl-wtrj','rtl-wtrj-limit');"><?php echo $value['rtl_wtrj']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-wtrj-limit' name="rtl-wtrj-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('rtl-wtrj', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h5 class="box-title">6. Penundaan operasi elektif</h5>
						<div class="box-tools pull-right">
							<div class="form-check">
								<input class="form-check-input" type="checkbox" name="checkedPOE" value="1" id="checkedPOE" onchange="changedPOE()">
								<label class="form-check-label" for="checkedPOE">Tutup</label>
							</div>
						</div>
					</div>

					<div class="box-body poe-body">
						<!--Numerator sama capaian analisis di jadiin 1 karena 1 row-->
						<div class="form-row">
							<!--setting kolom disini numpuk tadi makanya gabisa sama ukuranya-->
							<div class="form-group col-md-5">
								<label for="exampleInputEmail1">Jumlah pasien yang jadwal operasinya tertunda lebih dari 1 jam (Num)</label>
								<input type="number" min="0" class="form-control" id="numerator-poe" name="numerator-poe" onchange="ceknum(this.value, 'poe')" value="<?php echo isset($value['num_poe']) ? $value['num_poe'] : ""; ?>">
								<?= form_error('numerator-poe', '<small class="text-danger pl-3">', '</small>'); ?>
							</div>

							<div class="form-group col-md-5 offset-md-1">
								<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
								<label for="exampleInputEmail1">Jumlah pasien operasi elektif (Denum)</label>
								<input type="number" min="0" class="form-control" id="denumerator-poe" name="denumerator-poe" onchange="cekdenum(this.value, 'poe')" value="<?php echo isset($value['denum_poe']) ? $value['denum_poe'] : ""; ?>">
								<?= form_error('denumerator-poe', '<small class="text-danger pl-3">', '</small>'); ?>
							</div>
						</div>
						<!--Akhir dari bagian row 1-->

						<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
						<div class="form-row ">
							<div class="form-group col-md-5">
								<label for="exampleInputEmail1">Capaian (%)</label>
								<input type="text" class="form-control" id="capaian-poe" name="capaian-poe" disabled value="<?php echo isset($value['capaian_poe']) ? $value['capaian_poe'] : ""; ?>">
								<?= form_error('capaian-poe', '<small class="text-danger pl-3">', '</small>'); ?>
							</div>

							<div class="form-group col-md-5 offset-md-1">
								<label for="exampleInputEmail1">Analisis capaian</label>
								<textarea type="text" class="form-control" id="analisis-poe" name="analisis-poe" onkeyup="textCounter('analisis-poe','analisis-poe-limit');"><?php echo $value['analisis_poe']; ?></textarea>
								<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-poe-limit' name="analisis-poe-limit" size="3" maxlength="3" value="1000">1000</label>
								<?= form_error('analisis-poe', '<small class="text-danger pl-3">', '</small>'); ?>
							</div>
						</div>
						<!--Akhir dari bagian row 1-->

						<div class="form-row">
							<div class="form-group col-md-5">
								<label for="exampleInputEmail1">Rencana tindak lanjut</label>
								<textarea type="text" class="form-control" id="rtl-poe" name="rtl-poe" onkeyup="textCounter('rtl-poe','rtl-poe-limit');"><?php echo $value['rtl_poe']; ?></textarea>
								<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-poe-limit' name="rtl-poe-limit" size="3" maxlength="3" value="1000">1000</label>
								<?= form_error('rtl-poe', '<small class="text-danger pl-3">', '</small>'); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h5 class="box-title">7. Kepatuhan Waktu Visite Dokter </h5> <br>
					</div>

					<!--Numerator sama capaian analisis di jadiin 1 karena 1 row-->
					<div class="form-row">
						<!--setting kolom disini numpuk tadi makanya gabisa sama ukuranya-->
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Jumlah pasien yang di-visite Dokter pada pukul 06.00 - 14.00 (Num)</label>
							<input type="number" min="0" class="form-control" id="numerator-kwv" name="numerator-kwv" onchange="ceknum(this.value, 'kwv')" value="<?php echo isset($value['num_kwv']) ? $value['num_kwv'] : ""; ?>">
							<?= form_error('numerator-kwv', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah pasien yang diamati (Denum)</label>
							<input type="number" min="0" class="form-control" id="denumerator-kwv" name="denumerator-kwv" onchange="cekdenum(this.value, 'kwv')" value="<?php echo isset($value['denum_kwv']) ? $value['denum_kwv'] : ""; ?>">
							<?= form_error('denumerator-kwv', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-kwv" name="capaian-kwv" disabled value="<?php echo isset($value['capaian_kwv']) ? $value['capaian_kwv'] : ""; ?>">
							<?= form_error('capaian-kwv', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-kwv" name="analisis-kwv" onkeyup="textCounter('analisis-kwv','analisis-kwv-limit');"><?php echo $value['analisis_kwv']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kwv-limit' name="analisis-kwv-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('analisis-kwv', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-kwv" name="rtl-kwv" onkeyup="textCounter('rtl-kwv','rtl-kwv-limit');"><?php echo $value['rtl_kwv']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kwv-limit' name="rtl-kwv-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('rtl-kwv', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h5 class="box-title">8. Pelaporan hasil Kritis Laboratorium </h5> <br>
					</div>

					<!--Numerator sama capaian analisis di jadiin 1 karena 1 row-->
					<div class="form-row">
						<!--setting kolom disini numpuk tadi makanya gabisa sama ukuranya-->
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Jumlah hasil kritis laboratorium yang dilaporkan <= 30 menit (Num)</label>
									<input type="number" min="0" class="form-control" id="numerator-phkl" name="numerator-phkl" onchange="ceknum(this.value, 'phkl')" value="<?php echo isset($value['num_phkl']) ? $value['num_phkl'] : ""; ?>">
									<?= form_error('numerator-phkl', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah hasil kritis laboratorium yang diobservasi (Denum)</label>
							<input type="number" min="0" class="form-control" id="denumerator-phkl" name="denumerator-phkl" onchange="cekdenum(this.value, 'phkl')" value="<?php echo isset($value['denum_phkl']) ? $value['denum_phkl'] : ""; ?>">
							<?= form_error('denumerator-phkl', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-phkl" name="capaian-phkl" disabled value="<?php echo isset($value['capaian_phkl']) ? $value['capaian_phkl'] : ""; ?>">
							<?= form_error('denumerator-kwv', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-phkl" name="analisis-phkl" onkeyup="textCounter('analisis-phkl','analisis-phkl-limit');"><?php echo $value['analisis_phkl']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-phkl-limit' name="analisis-phkl-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('denumerator-phkl', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-phkl" name="rtl-phkl" onkeyup="textCounter('rtl-phkl','rtl-phkl-limit');"><?php echo $value['rtl_phkl']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-phkl-limit' name="rtl-phkl-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('rtl-phkl', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h5 class="box-title">9. Kepatuhan Penggunaan Formularium Nasional</h5> <br>
					</div>

					<!--Numerator sama capaian analisis di jadiin 1 karena 1 row-->
					<div class="form-row">
						<!--setting kolom disini numpuk tadi makanya gabisa sama ukuranya-->
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Jumlah R/ recipe dalam lembar resep yang sesuai dengan formularium nasional (Num)</label>
							<input type="number" min="0" class="form-control" id="numerator-kpfn_kpf" name="numerator-kpfn_kpf" onchange="ceknum(this.value, 'kpfn_kpf')" value="<?php echo isset($value['num_kpfn_kpf']) ? $value['num_kpfn_kpf'] : ""; ?>">
							<?= form_error('numerator-kpfn_kpf', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah R/ recipe dalam lembar resep yang diobservasi (Denum)</label>
							<input type="number" min="0" class="form-control" id="denumerator-kpfn_kpf" name="denumerator-kpfn_kpf" onchange="cekdenum(this.value, 'kpfn_kpf')" value="<?php echo isset($value['denum_kpfn_kpf']) ? $value['denum_kpfn_kpf'] : ""; ?>">
							<?= form_error('denumerator-kpfn_kpf', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-kpfn_kpf" name="capaian-kpfn_kpf" disabled value="<?php echo isset($value['capaian_kpfn_kpf']) ? $value['capaian_kpfn_kpf'] : ""; ?>">
							<?= form_error('capaian-kpfn_kpf', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-kpfn_kpf" name="analisis-kpfn_kpf" onkeyup="textCounter('analisis-kpfn_kpf','analisis-kpfn_kpf-limit');"><?php echo $value['analisis_kpfn_kpf']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kpfn_kpf-limit' name="analisis-kpfn_kpf-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('analisis-kpfn_kpf', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-kpfn_kpf" name="rtl-kpfn_kpf" onkeyup="textCounter('rtl-kpfn_kpf','rtl-kpfn_kpf-limit');"><?php echo $value['rtl_kpfn_kpf']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kpfn_kpf-limit' name="rtl-kpfn_kpf-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('rtl-kpfn_kpf', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h5 class="box-title">10. Kepatuhan Terhadap Alur klinis (Clinical Pathway)</h5> <br>
					</div>

					<!--Numerator sama capaian analisis di jadiin 1 karena 1 row-->
					<div class="form-row">
						<!--setting kolom disini numpuk tadi makanya gabisa sama ukuranya-->
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Jumlah pelayanan oleh PPA yang sesuai dengan clinical pathway (Num)</label>
							<input type="number" min="0" class="form-control" id="numerator-ktcp" name="numerator-ktcp" onchange="ceknum(this.value, 'ktcp')" value="<?php echo isset($value['num_ktcp']) ? $value['num_ktcp'] : ""; ?>">
							<?= form_error('numerator-ktcp', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah seluruh pelayanan oleh PPA pada clinical pathway yang diobservasi (Denum)</label>
							<input type="number" min="0" class="form-control" id="denumerator-ktcp" name="denumerator-ktcp" onchange="cekdenum(this.value, 'ktcp')" value="<?php echo isset($value['denum_ktcp']) ? $value['denum_ktcp'] : ""; ?>">
							<?= form_error('denumerator-ktcp', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana tindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-ktcp" name="capaian-ktcp" disabled value="<?php echo isset($value['capaian_ktcp']) ? $value['capaian_ktcp'] : ""; ?>">
							<?= form_error('capaian-ktcp', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-ktcp" name="analisis-ktcp" onkeyup="textCounter('analisis-ktcp','analisis-ktcp-limit');"><?php echo $value['analisis_ktcp']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-ktcp-limit' name="analisis-ktcp-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('analisis-ktcp', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-ktcp" name="rtl-ktcp" onkeyup="textCounter('rtl-ktcp','rtl-ktcp-limit');"><?php echo $value['rtl_ktcp']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-ktcp-limit' name="rtl-ktcp-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('rtl-ktcp', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h5 class="box-title">11. Kepatuhan Upaya Pencegahan Risiko Pasien Jatuh </h5> <br>
					</div>

					<!--Numerator sama capaian analisis di jadiin 1 karena 1 row-->
					<div class="form-row">
						<!--setting kolom disini numpuk tadi makanya gabisa sama ukuranya-->
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Jumlah pasien rawat inap berisiko tinggi jatuh yang mendapatkan ketiga upaya pencegahan risiko jatuh (Num)</label>
							<input type="number" min="0" class="form-control" id="numerator-kupr" name="numerator-kupr" onchange="ceknum(this.value, 'kupr')" value="<?php echo isset($value['num_kupr']) ? $value['num_kupr'] : ""; ?>">
							<?= form_error('numerator-kupr', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah pasien rawat inap berisiko tinggi jatuh yang diobservasi (Denum)</label>
							<input type="number" class="form-control" id="denumerator-kupr" name="denumerator-kupr" onchange="cekdenum(this.value, 'kupr')" value="<?php echo isset($value['denum_kupr']) ? $value['denum_kupr'] : ""; ?>">
							<?= form_error('denumerator-kupr', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" min="0" class="form-control" id="capaian-kupr" name="capaian-kupr" disabled value="<?php echo isset($value['capaian_kupr']) ? $value['capaian_kupr'] : ""; ?>">
							<?= form_error('capaian-kupr', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-kupr" name="analisis-kupr" onkeyup="textCounter('analisis-kupr','analisis-kupr-limit');"><?php echo $value['analisis_kupr']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kupr-limit' name="analisis-kupr-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('analisis-kupr', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-kupr" name="rtl-kupr" onkeyup="textCounter('rtl-kupr','rtl-kupr-limit');"><?php echo $value['rtl_kupr']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kupr-limit' name="rtl-kupr-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('rtl-kupr', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h5 class="box-title">12. Kecepatan Waktu Tanggap Komplain</h5> <br>
					</div>

					<!--Numerator sama capaian analisis di jadiin 1 karena 1 row-->
					<div class="form-row">
						<!--setting kolom disini numpuk tadi makanya gabisa sama ukuranya-->
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Jumlah komplain yang ditanggapi dan ditindaklanjuti sesuai waktu yang ditetapkan berdasarkan grading (Num)</label>
							<input type="number" min="0" class="form-control" id="numerator-kwt" name="numerator-kwt" onchange="ceknum(this.value, 'kwt')" value="<?php echo isset($value['num_kwt']) ? $value['num_kwt'] : ""; ?>">
							<?= form_error('numerator-kwt', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah komplain yang disurvei (Denum)</label>
							<input type="number" class="form-control" id="denumerator-kwt" name="denumerator-kwt" onchange="cekdenum(this.value, 'kwt')" value="<?php echo isset($value['denum_kwt']) ? $value['denum_kwt'] : ""; ?>">
							<?= form_error('denumerator-kwt', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-kwt" name="capaian-kwt" disabled value="<?php echo isset($value['capaian_kwt']) ? $value['capaian_kwt'] : ""; ?>">
							<?= form_error('capaian-kwt', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-kwt" name="analisis-kwt" onkeyup="textCounter('analisis-kwt','analisis-kwt-limit');"><?php echo $value['analisis_kwt']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kwt-limit' name="analisis-kwt-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('analisis-kwt', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-kwt" name="rtl-kwt" onkeyup="textCounter('rtl-kwt','rtl-kwt-limit');"><?php echo $value['rtl_kwt']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kwt-limit' name="rtl-kwt-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('rtl-kwt', '<small class="text-danger pl-3">', '</small>'); ?>
						</div>
					</div>
				</div>
			</div>
		</div>

		<div class="row" id="kpk">
			<div class="col-md-12">
				<div class="box box-primary">
					<div class="box-header with-border">
						<h5 class="box-title">13. Kepuasan pasien</h5>
						<div class="box-tools pull-right">
							<div class="form-check">
								<input class="form-check-input" type="checkbox" name="checkedKPK" value="1" id="checkedKPK" onchange="changedKPK()">
								<label class="form-check-label" for="checkedKPK">Tutup</label>
							</div>
						</div>
					</div>

					<div class="box-body kpk-body">
						<!--Numerator sama capaian analisis di jadiin 1 karena 1 row-->
						<div class="form-row">
							<!--setting kolom disini numpuk tadi makanya gabisa sama ukuranya-->
							<div class="form-group col-md-5">
								<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
								<label for="exampleInputEmail1">Capaian (%)</label>
								<input type="number" step="0.01" min="0" class="form-control" id="capaian-kpk" name="capaian-kpk" max="100" value="<?php echo isset($value['capaian_kpk']) ? $value['capaian_kpk'] : ""; ?>">
								<?= form_error('capaian-kpk', '<small class="text-danger pl-3">', '</small>'); ?>
							</div>

							<div class="form-group col-md-5 offset-md-1">
								<label for="exampleInputEmail1">Analisis capaian</label>
								<textarea type="text" class="form-control" id="analisis-kpk" name="analisis-kpk" onkeyup="textCounter('analisis-kpk','analisis-kpk-limit');"><?php echo $value['analisis_kpk']; ?></textarea>
								<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kpk-limit' name="analisis-kpk-limit" size="3" maxlength="3" value="1000">1000</label>
								<?= form_error('analisis-kpk', '<small class="text-danger pl-3">', '</small>'); ?>
							</div>
						</div>

						<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
						<div class="form-row ">
							<!--Akhir dari bagian row 1-->
							<div class="form-group col-md-5">
								<label for="exampleInputEmail1">Rencana tindak lanjut</label>
								<textarea type="text" class="form-control" id="rtl-kpk" name="rtl-kpk" onkeyup="textCounter('rtl-kpk','rtl-kpk-limit');"><?php echo $value['rtl_kpk']; ?></textarea>
								<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kpk-limit' name="rtl-kpk-limit" size="3" maxlength="3" value="1000">1000</label>
								<?= form_error('rtl-kpk', '<small class="text-danger pl-3">', '</small>'); ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>

		<!-- Button trigger modal -->
		<div class="row" style="width: 100%;">
			<?php if ($value['terkirim'] == 'ya') { ?>
				<button type="button" class="btn btn-secondary btn-form btn-lg mt-2 savePopUpButton" disabled>Simpan</button>
			<?php } else { ?>
				<button type="button" class="btn btn-primary btn-form btn-lg mt-2 savePopUpButton">Simpan</button>
			<?php } ?>
		</div>
	</form>
</section>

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
				<h4 class="modal-title">Data akan disimpan</h4>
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
	// Submit Form
	$("#btn-submit").on('click', function() {
		$("#form-laporan").submit();
	})

	function numkkt(id) {
		if ($("#denumerator-kkt").val().length === 0) {
			document.getElementById('denumerator-kkt').focus();
		} else if (parseInt(id) > $("#denumerator-kkt").val()) {
			alert("Num harus lebih kecil dari Denum");
			document.getElementById('numerator-kkt').value = "0";
			document.getElementById('numerator-kkt').focus();
			return false;
		} else {
			capaian = $("#numerator-kkt").val() / $("#denumerator-kkt").val() * 100;
			document.getElementById('capaian-kkt').value = capaian.toFixed(2);
		}

		if (id === 0) {
			document.getElementById('analisis-kkt').required = false;
		} else {
			document.getElementById('analisis-kkt').required = true;
		}
	}

	function denumkkt(id) {
		if (parseInt(id) == 0) {
			if ($("#numerator-kkt").val() > 0) {
				alert("Denum harus lebih besar dari Num");
				document.getElementById('numerator-kkt').value = "0";
				document.getElementById('numerator-kkt').focus();
			} else {
				document.getElementById('denumerator-kkt').value = "0";
			}

			document.getElementById('capaian-kkt').value = "0";
		} else if (parseInt(id) < $("#numerator-kkt").val()) {
			alert("Denum harus lebih besar dari Num");
			document.getElementById('denumerator-kkt').value = "0";
			document.getElementById('denumerator-kkt').focus();
			return false;
		} else if (parseInt(id) < 200) {
			alert("Minimal Denum KKT harus lebih dari 200");
			document.getElementById('denumerator-kkt').value = "200";
			document.getElementById('denumerator-kkt').focus();
			return false;
		} else {
			capaian = $("#numerator-kkt").val() / $("#denumerator-kkt").val() * 100;
			document.getElementById('capaian-kkt').value = capaian.toFixed(2);
		}
	}
</script>

<script>
	$(document).ready(function() {
		let month = now.getMonth();
		let monthNow = month + 1;
		let monthEdit = <?php echo isset($value['data_bulan']) ? $value['data_bulan'] : 0 ?>;

		$("#kpk").hide();

		if (monthEdit == 6 || monthEdit == 12) {
			$("#kpk").show();
		}

		if (monthNow == 6 || monthNow == 12) {
			$("#kpk").show();
		}
	})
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
		// opt.disabled = true; // Disable all options first
		// if (opt.value >= 5 && opt.value <= 8) {
		// 	opt.disabled = false;
		// }
	})
	const selectMonth = document.getElementById('bulan');
	if (monthNow == 0) {
		selectMonth.value = parseInt(monthNow)
	} else {
		// console.log("monthNow: ", monthNow)
		const month = monthNow + 1
		// console.log("month: ", month)
		selectMonth.value = month
	}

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
		// } .prop('checked', true);

		if (month == 6 || month == 12) {
			$("#kpk").show()
			$('#checkedKPK').prop('checked', false);
			changedKPK();
		} else {
			$("#kpk").hide();
			$('#checkedKPK').prop('checked', true);
		}
	});

	$("#tahun").on('change', function() {
		let year = this.value;

		// if (year < yearNow) {
		// 	$("#lateStatus").text('Tahun ' + year);
		// 	$("#popUpLate").modal();
		// }
	});

	function changedKPK() {
		if ($('#checkedKPK').is(":checked")) {
			$(".kpk-body").hide();
			$(".kpk-body-confirm").hide();
			document.getElementById("analisis-kpk").disabled = true;
			document.getElementById("capaian-kpk").disabled = true;
			document.getElementById("rtl-kpk").disabled = true;
		} else {
			$(".kpk-body").show();
			$(".kpk-body-confirm").show();
			document.getElementById("analisis-kpk").disabled = false;
			document.getElementById("capaian-kpk").disabled = false;
			document.getElementById("rtl-kpk").disabled = false;
		}
	}

	function changedPOE() {
		if ($('#checkedPOE').is(":checked")) {
			$(".poe-body").hide();
			$(".poe-body-confirm").hide();
			document.getElementById("numerator-poe").disabled = true;
			document.getElementById("denumerator-poe").disabled = true;
			document.getElementById("analisis-poe").disabled = true;
			document.getElementById("capaian-poe").disabled = true;
			document.getElementById("rtl-poe").disabled = true;
		} else {
			$(".poe-body").show();
			$(".poe-body-confirm").show();
			document.getElementById("numerator-poe").disabled = false;
			document.getElementById("denumerator-poe").disabled = false;
			document.getElementById("analisis-poe").disabled = false;
			document.getElementById("capaian-poe").disabled = false;
			document.getElementById("rtl-poe").disabled = false;
		}
	}

	function changedWTSSE() {
		if ($('#checkedWTSSE').is(":checked")) {
			$(".wtsse-body").hide();
			$(".wtsse-body-confirm").hide();
			document.getElementById("numerator-wtsse").disabled = true;
			document.getElementById("denumerator-wtsse").disabled = true;
			document.getElementById("analisis-wtsse").disabled = true;
			document.getElementById("capaian-wtsse").disabled = true;
			document.getElementById("rtl-wtsse").disabled = true;
		} else {
			$(".wtsse-body").show();
			$(".wtsse-body-confirm").show();
			document.getElementById("numerator-wtsse").disabled = false;
			document.getElementById("denumerator-wtsse").disabled = false;
			document.getElementById("analisis-wtsse").disabled = false;
			document.getElementById("capaian-wtsse").disabled = false;
			document.getElementById("rtl-wtsse").disabled = false;
		}
	}

	function ceknum(id, mutu) {
		if ($('#denumerator-' + mutu).val().length == 0) {
			document.getElementById('denumerator-' + mutu).focus();
		} else if (parseInt(id) > $('#denumerator-' + mutu).val()) {
			alert("Num harus lebih kecil dari Denum");
			document.getElementById('numerator-' + mutu).value = "0";
			document.getElementById('numerator-' + mutu).focus();
			return false;
		} else {
			capaian = $("#numerator-" + mutu).val() / $("#denumerator-" + mutu).val() * 100;
			document.getElementById('capaian-' + mutu).value = capaian.toFixed(2);
		}

		if (id === 0) {
			document.getElementById('analisis-' + mutu).required = false;
		} else {
			document.getElementById('analisis-' + mutu).required = true;
		}
	}

	function cekdenum(id, mutu) {
		if (parseInt(id) == 0) {
			document.getElementById('numerator-' + mutu).value = "0";
			document.getElementById('capaian-' + mutu).value = "0";
		} else if (parseInt(id) < $("#numerator-" + mutu).val()) {
			alert("Denum harus lebih besar dari Num");
			document.getElementById('denumerator-' + mutu).value = "0";
			document.getElementById('denumerator-' + mutu).focus();
			return false;
		} else if (parseInt(id) > 0) {
			if ($('#numerator-' + mutu).val() === "") {
				document.getElementById('numerator-' + mutu).focus();
			} else {
				capaian = $("#numerator-" + mutu).val() / $("#denumerator-" + mutu).val() * 100;
				document.getElementById('capaian-' + mutu).value = capaian.toFixed(2);
			}
		} else {
			capaian = $("#numerator-" + mutu).val() / $("#denumerator-" + mutu).val() * 100;
			document.getElementById('capaian-' + mutu).value = capaian.toFixed(2);
		}
	}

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