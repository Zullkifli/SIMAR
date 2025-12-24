<?php
	if (empty($this->session->userdata("nip"))) redirect('admin');

	$i = 0;

	foreach($rekapbulananuser as $value) {
		$i++;
	}
?>

<section class="content">
	<form action="" method="post">
		<?php if ($this->session->flashdata('pesan') == "gagal"):?>
			<div class= "alert alert-failed content-text" role="alert">DATA BULAN SUDAH ADA, SILAHKAN MASUKKAN DATA PADA BULAN LAINNYA</div>
		<?php endif; ?>

		<input  type="hidden" class="form-control" id="id" name="id" value="<?php echo $value['rekap_id']; ?>">
		
		<div class="row">
			<?php if (empty($value['terkirim'])): ?>
				<select class="list-dt form-control mt-2 mb-2 ml-4 contont-text" name="bulan" id="bulan" style="width: 30%">
			<?php else : ?>
				<input type="hidden" name="bulan" value="<?=$value['data_bulan']?>" />
				<select class="list-dt form-control mt-2 mb-2 ml-4 contont-text" name="bulan" id="bulan" style="width: 30%" disabled>
			<?php endif; ?>

				<option selected value=''>Pilih Bulan</option>
				<?php foreach ($databulan as $bln) { ?>
					<option value="<?=$bln['id']?>"<?= $value['data_bulan']==$bln['id'] ? 'selected' : ''; ?>><?=$bln['bulan']?></option>
				<?php } ?>
			</select>
		
			<?php if (empty($value['terkirim'])) :?>
				<select class="list-dt form-control mt-2 mb-2 ml-4 contont-text" name="tahun" id="tahun" style="width: 30%">
			<?php else : ?>
				<input type="hidden" name="tahun" value="<?=$value['data_tahun']?>" />
				<select class="list-dt form-control mt-2 mb-2 ml-4 contont-text" name="tahun" id="tahun" style="width: 30%" disabled>
			<?php endif; ?>
				<option selected value=''>Pilih Tahun</option>
				<?php foreach ($datatahun as $thn) { ?>
					<option value="<?=$thn['tahun']?>" <?= $value['data_tahun']==$thn['tahun'] ? 'selected' : ''; ?>><?=$thn['tahun']?></option>
				<?php } ?>
			</select>
		
			<?php if ($value['terkirim'] == 'ya'):?>
				<a href="<?php echo site_url('admin/nilai/')?>" class="btn btn-primary mt-2 mb-2 ml-5" target="_self" title="Tambah Data"> Tambah Data Baru</a>
			<?php else:?>
				<button class="btn btn-primary mt-2 mb-2 ml-5" id="buatdata" name="buatdata" target="_self" title="Buat Data Baru"> Buat Data Baru</button>
			<?php endif; ?>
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
							<label for="exampleInputEmail1">Jumlah tindakan kebersihan tangan yang dilakukan  (Num)</label>
							<input type="number" min="0" class="form-control" id="numerator-kkt" name="numerator-kkt"aaaa onchange="numkkt(this.value)" value="<?php echo isset($value['num_kkt']) ? $value['num_kkt']:""; ?>" >
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah total peluang kebersihan tangan yang seharusnya dilakukan dalam periode observasi (Denum)</label>
							<input type="number" class="form-control" id="denumerator-kkt" name="denumerator-kkt" onchange="denumkkt(this.value)" min="200" value="<?php echo isset($value['denum_kkt']) ? $value['denum_kkt']:"200"; ?>">
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-kkt" name="capaian-kkt" value="<?php echo isset($value['capaian_kkt']) ? $value['capaian_kkt']:""; ?>" disabled>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis Capaian</label>
							<textarea type="text" class="form-control" id="analisis-kkt" name="analisis-kkt" onkeyup="textCounter('analisis-kkt','analisis-kkt-limit');"  ><?php echo $value['analisis_kkt']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kkt-limit' name="analisis-kkt-limit" size="3" maxlength="3" value="500" />1000</label>
							<?= form_error('analisis-kkt', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana Tindak Lanjut</label>
							<textarea type="text" class="form-control" id="rtl-kkt" name="rtl-kkt" onkeyup="textCounter('rtl-kkt','rtl-kkt-limit');"  ><?php echo $value['rtl_kkt']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kkt-limit' name="rtl-kkt-limit" size="3" maxlength="3" value="500" />1000</label>
							<?= form_error('rtl-kkt', '<small class="text-danger pl-3">', '</small>');?>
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
							<input type="number" min="0" class="form-control" id="numerator-kpad" name="numerator-kpad" onchange="ceknum(this.value, 'kpad')"  value="<?php echo isset($value['num_kpapd']) ? $value['num_kpapd']:""; ?>">
							<?= form_error('numerator-kpad', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah seluruh petugas yang terindikasi menggunakan APD dalam periode observasi (Denum)</label>
							<input type="number" min="0" class="form-control" id="denumerator-kpad" name="denumerator-kpad" onchange="cekdenum(this.value, 'kpad')" value="<?php echo isset($value['denum_kpapd']) ? $value['denum_kpapd']:""; ?>">
							<?= form_error('denumerator-kpad', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-kpad" name="capaian-kpad" value="<?php echo isset($value['capaian_kpapd']) ? $value['capaian_kpapd']:""; ?>"disabled>
							<?= form_error('capaian-kpapd', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-kpad" name="analisis-kpad" onkeyup="textCounter('analisis-kpad','analisis-kpad-limit');"  ><?php echo $value['analisis_kpapd']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kpad-limit' name="analisis-kpad-limit" size="3" maxlength="3" value="1000">1000</label>
							<?= form_error('analisis-kpad', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-kpad" name="rtl-kpad" onkeyup="textCounter('rtl-kpad','rtl-kpad-limit');"  ><?php echo $value['rtl_kpapd']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kpad-limit' name="rtl-kpad-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('rtl-kkt', '<small class="text-danger pl-3">', '</small>');?>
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
							<input type="number" min="0" class="form-control" id="numerator-kip" name="numerator-kip"onchange="ceknum(this.value, 'kip')" value="<?php echo isset($value['num_kip']) ? $value['num_kip']:""; ?>" >
							<?= form_error('numerator-kip', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah pemberi pelayanan yang diobservasi dalam periode observasi (Denum)</label>
							<input type="number" min="0" class="form-control" id="denumerator-kip" name="denumerator-kip"onchange="cekdenum(this.value, 'kip')" value="<?php echo isset($value['denum_kip']) ? $value['denum_kip']:""; ?>">
							<?= form_error('denumerator-kip', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-kip" name="capaian-kip" disabled value="<?php echo isset($value['capaian_kip']) ? $value['capaian_kip']:""; ?>">
							<?= form_error('capaian-kip', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-kip" name="analisis-kip" onkeyup="textCounter('analisis-kip','analisis-kip-limit');"  > <?php echo $value['analisis_kip']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kip-limit' name="analisis-kip-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('analisis-kip', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-kip" name="rtl-kip" onkeyup="textCounter('rtl-kip','rtl-kip-limit');"  > <?php echo $value['rtl_kip']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kip-limit' name="rtl-kip-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('rtl-kip', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>

					<div class="box-footer">
						<!--<button type="submit" class="btn btn-primary">Submit</button>-->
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
								<input type="number" min="0" class="form-control" id="numerator-wtsse" name="numerator-wtsse" onchange="ceknum(this.value, 'wtsse')" value="<?php echo isset($value['num_wtsse']) ? $value['num_wtsse']:""; ?>">
								<?= form_error('numerator-wtsse', '<small class="text-danger pl-3">', '</small>');?>
							</div>

							<div class="form-group col-md-5 offset-md-1">
								<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
								<label for="exampleInputEmail1">Jumlah pasien yang diputuskan tindakan seksio sesarea emergensi kategori I (Denum)</label>
								<input type="number" min="0" class="form-control" id="denumerator-wtsse" name="denumerator-wtsse" onchange="cekdenum(this.value, 'wtsse')" value="<?php echo isset($value['denum_wtsse']) ? $value['denum_wtsse']:""; ?>">
								<?= form_error('denumerator-wtsse', '<small class="text-danger pl-3">', '</small>');?>
							</div>
						</div>
						<!--Akhir dari bagian row 1-->

						<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
						<div class="form-row ">
							<div class="form-group col-md-5">
								<label for="exampleInputEmail1">Capaian (%)</label>
								<input type="text" class="form-control" id="capaian-wtsse" name="capaian-wtsse" disabled value="<?php echo isset($value['capaian_wtsse']) ? $value['capaian_wtsse']:""; ?>">
								<?= form_error('capaian-wtsse', '<small class="text-danger pl-3">', '</small>');?>
							</div>

							<div class="form-group col-md-5 offset-md-1">
								<label for="exampleInputEmail1">Analisis Capaian</label>
								<textarea type="text" class="form-control" id="analisis-wtsse" name="analisis-wtsse" onkeyup="textCounter('analisis-wtsse','analisis-wtsse-limit');"><?php echo $value['analisis_wtsse']; ?></textarea>
								<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-wtsse-limit' name="analisis-wtsse-limit" size="3" maxlength="3" value="1000">1000</label>
								<?= form_error('analisis-wtsse', '<small class="text-danger pl-3">', '</small>');?>
							</div>

						</div>
						<!--Akhir dari bagian row 1-->

						<div class="form-row">
							<div class="form-group col-md-5">
								<label for="exampleInputEmail1">Rencana tindak lanjut</label>
								<textarea type="text" class="form-control" id="rtl-wtsse" name="rtl-wtsse" onkeyup="textCounter('rtl-wtsse','rtl-wtsse-limit');"> <?php echo $value['rtl_wtsse']; ?> </textarea>
								<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-wtsse-limit' name="rtl-wtsse-limit" size="3" maxlength="3" value="1000">1000</label>
								<?= form_error('rencana-wtsse', '<small class="text-danger pl-3">', '</small>');?>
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
							<label for="exampleInputEmail1">Jumlah pasien rawat jalan dengan waktu tunggu <= 60 menit  (Num)</label>
							<input type="number" min="0" class="form-control" id="numerator-wtrj" name="numerator-wtrj" onchange="ceknum(this.value, 'wtrj')" value="<?php echo isset($value['num_wtrj']) ? $value['num_wtrj']:""; ?>" >
							<?= form_error('numerator-wtrj', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah pasien rawat jalan yang diamati (Denum)</label>
							<input type="number" min="0" class="form-control" id="denumerator-wtrj" name="denumerator-wtrj" onchange="cekdenum(this.value, 'wtrj')" value="<?php echo isset($value['denum_wtrj']) ? $value['denum_wtrj']:""; ?>">
							<?= form_error('denumerator-wtrj', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-wtrj" name="capaian-wtrj" disabled value="<?php echo isset($value['capaian_wtrj']) ? $value['capaian_wtrj']:""; ?>">
							<?= form_error('capaian-wtrj', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-wtrj" name="analisis-wtrj" onkeyup="textCounter('analisis-wtrj','analisis-wtrj-limit');"  ><?php echo $value['analisis_wtrj']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-wtrj-limit' name="analisis-wtrj-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('analisis-wtrj', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-wtrj" name="rtl-wtrj" onkeyup="textCounter('rtl-wtrj','rtl-wtrj-limit');"  ><?php echo $value['rtl_wtrj']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-wtrj-limit' name="rtl-wtrj-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('rtl-wtrj', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>

					<div class="box-footer">
						<!--<button type="submit" class="btn btn-primary">Submit</button>-->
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
								<input type="number" min="0" class="form-control" id="numerator-poe" name="numerator-poe"onchange="ceknum(this.value, 'poe')" value="<?php echo isset($value['num_poe']) ? $value['num_poe']:""; ?>">
								<?= form_error('numerator-poe', '<small class="text-danger pl-3">', '</small>');?>
							</div>

							<div class="form-group col-md-5 offset-md-1">
								<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
								<label for="exampleInputEmail1">Jumlah pasien operasi elektif (Denum)</label>
								<input type="number" min="0" class="form-control" id="denumerator-poe" name="denumerator-poe" onchange="cekdenum(this.value, 'poe')" value="<?php echo isset($value['denum_poe']) ? $value['denum_poe']:""; ?>">
								<?= form_error('denumerator-poe', '<small class="text-danger pl-3">', '</small>');?>
							</div>
						</div>
						<!--Akhir dari bagian row 1-->

						<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
						<div class="form-row ">
							<div class="form-group col-md-5">
								<label for="exampleInputEmail1">Capaian (%)</label>
								<input type="text" class="form-control" id="capaian-poe" name="capaian-poe" disabled value="<?php echo isset($value['capaian_poe']) ? $value['capaian_poe']:""; ?>">
								<?= form_error('capaian-poe', '<small class="text-danger pl-3">', '</small>');?>
							</div>

							<div class="form-group col-md-5 offset-md-1">
								<label for="exampleInputEmail1">Analisis capaian</label>
								<textarea type="text" class="form-control" id="analisis-poe" name="analisis-poe" onkeyup="textCounter('analisis-poe','analisis-poe-limit');"><?php echo $value['analisis_poe']; ?></textarea>
								<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-poe-limit' name="analisis-poe-limit" size="3" maxlength="3" value="1000">1000</label>
								<?= form_error('analisis-poe', '<small class="text-danger pl-3">', '</small>');?>
							</div>
						</div>
						<!--Akhir dari bagian row 1-->

						<div class="form-row">
							<div class="form-group col-md-5">
								<label for="exampleInputEmail1">Rencana tindak lanjut</label>
								<textarea type="text" class="form-control" id="rtl-poe" name="rtl-poe" onkeyup="textCounter('rtl-poe','rtl-poe-limit');"><?php echo $value['rtl_poe']; ?></textarea>
								<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-poe-limit' name="rtl-poe-limit" size="3" maxlength="3" value="1000">1000</label>
								<?= form_error('rtl-poe', '<small class="text-danger pl-3">', '</small>');?>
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
							<input type="number" min="0" class="form-control" id="numerator-kwv" name="numerator-kwv" onchange="ceknum(this.value, 'kwv')" value="<?php echo isset($value['num_kwv']) ? $value['num_kwv']:""; ?>" >
							<?= form_error('numerator-kwv', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah pasien yang diamati (Denum)</label>
							<input type="number" min="0" class="form-control" id="denumerator-kwv" name="denumerator-kwv" onchange="cekdenum(this.value, 'kwv')" value="<?php echo isset($value['denum_kwv']) ? $value['denum_kwv']:""; ?>" >
							<?= form_error('denumerator-kwv', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-kwv" name="capaian-kwv" disabled value="<?php echo isset($value['capaian_kwv']) ? $value['capaian_kwv']:""; ?>" >
							<?= form_error('capaian-kwv', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-kwv" name="analisis-kwv" onkeyup="textCounter('analisis-kwv','analisis-kwv-limit');"  ><?php echo $value['analisis_kwv']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kwv-limit' name="analisis-kwv-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('analisis-kwv', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-kwv" name="rtl-kwv" onkeyup="textCounter('rtl-kwv','rtl-kwv-limit');"  ><?php echo $value['rtl_kwv']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kwv-limit' name="rtl-kwv-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('rtl-kwv', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>

					<div class="box-footer">
						<!--<button type="submit" class="btn btn-primary">Submit</button>-->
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
							<input type="number" min="0" class="form-control" id="numerator-phkl" name="numerator-phkl" onchange="ceknum(this.value, 'phkl')" value="<?php echo isset($value['num_phkl']) ? $value['num_phkl']:""; ?>">
							<?= form_error('numerator-phkl', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah hasil kritis laboratorium yang diobservasi (Denum)</label>
							<input type="number" min="0" class="form-control" id="denumerator-phkl" name="denumerator-phkl" onchange="cekdenum(this.value, 'phkl')" value="<?php echo isset($value['denum_phkl']) ? $value['denum_phkl']:""; ?>">
							<?= form_error('denumerator-phkl', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-phkl" name="capaian-phkl" disabled value="<?php echo isset($value['capaian_phkl']) ? $value['capaian_phkl']:""; ?>">
							<?= form_error('denumerator-kwv', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-phkl" name="analisis-phkl" onkeyup="textCounter('analisis-phkl','analisis-phkl-limit');"  ><?php echo $value['analisis_phkl']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-phkl-limit' name="analisis-phkl-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('denumerator-phkl', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-phkl" name="rtl-phkl" onkeyup="textCounter('rtl-phkl','rtl-phkl-limit');"  ><?php echo $value['rtl_phkl']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-phkl-limit' name="rtl-phkl-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('rtl-phkl', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>

					<div class="box-footer">
						<!--<button type="submit" class="btn btn-primary">Submit</button>-->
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
							<input type="number" min="0" class="form-control" id="numerator-kpfn_kpf" name="numerator-kpfn_kpf" onchange="ceknum(this.value, 'kpfn_kpf')" value="<?php echo isset($value['num_kpfn_kpf']) ? $value['num_kpfn_kpf']:""; ?>">
							<?= form_error('numerator-kpfn_kpf', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah R/ recipe dalam lembar resep yang diobservasi (Denum)</label>
							<input type="number" min="0" class="form-control" id="denumerator-kpfn_kpf" name="denumerator-kpfn_kpf" onchange="cekdenum(this.value, 'kpfn_kpf')" value="<?php echo isset($value['denum_kpfn_kpf']) ? $value['denum_kpfn_kpf']:""; ?>">
							<?= form_error('denumerator-kpfn_kpf', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-kpfn_kpf" name="capaian-kpfn_kpf" disabled value="<?php echo isset($value['capaian_kpfn_kpf']) ? $value['capaian_kpfn_kpf']:""; ?>">
							<?= form_error('capaian-kpfn_kpf', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-kpfn_kpf" name="analisis-kpfn_kpf" onkeyup="textCounter('analisis-kpfn_kpf','analisis-kpfn_kpf-limit');"  ><?php echo $value['analisis_kpfn_kpf']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kpfn_kpf-limit' name="analisis-kpfn_kpf-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('analisis-kpfn_kpf', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-kpfn_kpf" name="rtl-kpfn_kpf" onkeyup="textCounter('rtl-kpfn_kpf','rtl-kpfn_kpf-limit');"  ><?php echo $value['rtl_kpfn_kpf']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kpfn_kpf-limit' name="rtl-kpfn_kpf-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('rtl-kpfn_kpf', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>

					<div class="box-footer">
						<!--<button type="submit" class="btn btn-primary">Submit</button>-->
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
							<input type="number" min="0" class="form-control" id="numerator-ktcp" name="numerator-ktcp" onchange="ceknum(this.value, 'ktcp')" value="<?php echo isset($value['num_ktcp']) ? $value['num_ktcp']:""; ?>" >
							<?= form_error('numerator-ktcp', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah seluruh pelayanan oleh PPA pada clinical pathway yang diobservasi (Denum)</label>
							<input type="number" min="0" class="form-control" id="denumerator-ktcp" name="denumerator-ktcp" onchange="cekdenum(this.value, 'ktcp')" value="<?php echo isset($value['denum_ktcp']) ? $value['denum_ktcp']:""; ?>">
							<?= form_error('denumerator-ktcp', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana tindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-ktcp" name="capaian-ktcp" disabled value="<?php echo isset($value['capaian_ktcp']) ? $value['capaian_ktcp']:""; ?>">
							<?= form_error('capaian-ktcp', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-ktcp" name="analisis-ktcp" onkeyup="textCounter('analisis-ktcp','analisis-ktcp-limit');"  ><?php echo $value['analisis_ktcp']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-ktcp-limit' name="analisis-ktcp-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('analisis-ktcp', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-ktcp" name="rtl-ktcp" onkeyup="textCounter('rtl-ktcp','rtl-ktcp-limit');"  ><?php echo $value['rtl_ktcp']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-ktcp-limit' name="rtl-ktcp-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('rtl-ktcp', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>

					<div class="box-footer">
						<!--<button type="submit" class="btn btn-primary">Submit</button>-->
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
							<input type="number" min="0" class="form-control" id="numerator-kupr" name="numerator-kupr" onchange="ceknum(this.value, 'kupr')" value="<?php echo isset($value['num_kupr']) ? $value['num_kupr']:""; ?>" >
							<?= form_error('numerator-kupr', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah pasien rawat inap berisiko tinggi jatuh yang diobservasi (Denum)</label>
							<input type="number" class="form-control" id="denumerator-kupr" name="denumerator-kupr" onchange="cekdenum(this.value, 'kupr')"  value="<?php echo isset($value['denum_kupr']) ? $value['denum_kupr']:""; ?>" >
							<?= form_error('denumerator-kupr', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" min="0" class="form-control" id="capaian-kupr" name="capaian-kupr" disabled  value="<?php echo isset($value['capaian_kupr']) ? $value['capaian_kupr']:""; ?>">
							<?= form_error('capaian-kupr', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-kupr" name="analisis-kupr" onkeyup="textCounter('analisis-kupr','analisis-kupr-limit');"  ><?php echo $value['analisis_kupr']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kupr-limit' name="analisis-kupr-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('analisis-kupr', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-kupr" name="rtl-kupr" onkeyup="textCounter('rtl-kupr','rtl-kupr-limit');"  ><?php echo $value['rtl_kupr']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kupr-limit' name="rtl-kupr-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('rtl-kupr', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>

					<div class="box-footer">
						<!--<button type="submit" class="btn btn-primary">Submit</button>-->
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
							<input type="number" min="0" class="form-control" id="numerator-kwt" name="numerator-kwt" onchange="ceknum(this.value, 'kwt')" value="<?php echo isset($value['num_kwt']) ? $value['num_kwt']:""; ?>" >
							<?= form_error('numerator-kwt', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<!--dibagian sini di tambahkan offset, karena yang mau dikasi offset bagian sebelah kanan. ref :https://getbootstrap.com/docs/4.1/layout/grid/#offsetting-columns-->
							<label for="exampleInputEmail1">Jumlah komplain yang disurvei (Denum)</label>
							<input type="number" class="form-control" id="denumerator-kwt" name="denumerator-kwt" onchange="cekdenum(this.value, 'kwt')" value="<?php echo isset($value['denum_kwt']) ? $value['denum_kwt']:""; ?>" >
							<?= form_error('denumerator-kwt', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
					<div class="form-row ">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Capaian (%)</label>
							<input type="text" class="form-control" id="capaian-kwt" name="capaian-kwt" disabled  value="<?php echo isset($value['capaian_kwt']) ? $value['capaian_kwt']:""; ?>">
							<?= form_error('capaian-kwt', '<small class="text-danger pl-3">', '</small>');?>
						</div>

						<div class="form-group col-md-5 offset-md-1">
							<label for="exampleInputEmail1">Analisis capaian</label>
							<textarea type="text" class="form-control" id="analisis-kwt" name="analisis-kwt" onkeyup="textCounter('analisis-kwt','analisis-kwt-limit');"  ><?php echo $value['analisis_kwt']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kwt-limit' name="analisis-kwt-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('analisis-kwt', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>
					<!--Akhir dari bagian row 1-->

					<div class="form-row">
						<div class="form-group col-md-5">
							<label for="exampleInputEmail1">Rencana tindak lanjut</label>
							<textarea type="text" class="form-control" id="rtl-kwt" name="rtl-kwt" onkeyup="textCounter('rtl-kwt','rtl-kwt-limit');"  ><?php echo $value['rtl_kwt']; ?></textarea>
							<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kwt-limit' name="rtl-kwt-limit" size="3" maxlength="3" value="1000" />1000</label>
							<?= form_error('rtl-kwt', '<small class="text-danger pl-3">', '</small>');?>
						</div>
					</div>

					<div class="box-footer">
						<!--<button type="submit" class="btn btn-primary">Submit</button>-->
					</div>
				</div>
			</div>
		</div>

		<div class="row" style="display:<?= $monthNow == 6 || $monthNow == 12 ? 'block' : 'none';?>;">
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
								<label for="exampleInputEmail1">Capaian</label>
								<input type="number" step="0.01" min="0" class="form-control" id="capaian-kpk" name="capaian-kpk"  max="100" value="<?php echo isset($value['capaian_kpk']) ? $value['capaian_kpk']:""; ?>">
								<?= form_error('capaian-kpk', '<small class="text-danger pl-3">', '</small>');?>
							</div>

							<div class="form-group col-md-5 offset-md-1">
								<label for="exampleInputEmail1">Analisis capaian</label>
								<textarea type="text" class="form-control" id="analisis-kpk" name="analisis-kpk" onkeyup="textCounter('analisis-kpk','analisis-kpk-limit');"><?php echo $value['analisis_kpk']; ?></textarea>
								<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='analisis-kpk-limit' name="analisis-kpk-limit" size="3" maxlength="3" value="1000">1000</label>
								<?= form_error('analisis-kpk', '<small class="text-danger pl-3">', '</small>');?>
							</div>
						</div>

						<!--Denominator sama Rencana ttindak lanjut di jadiin 1 karena 1 row-->
						<div class="form-row ">
							<!--Akhir dari bagian row 1-->
							<div class="form-group col-md-5">
								<label for="exampleInputEmail1">Rencana tindak lanjut</label>
								<textarea type="text" class="form-control" id="rtl-kpk" name="rtl-kpk" onkeyup="textCounter('rtl-kpk','rtl-kpk-limit');"><?php echo $value['rtl_kpk']; ?></textarea>
								<label style="color:red;font-size:12pt;font-style:italic;" readonly="readonly" type="text" id='rtl-kpk-limit' name="rtl-kpk-limit" size="3" maxlength="3" value="1000">1000</label>
								<?= form_error('rtl-kpk', '<small class="text-danger pl-3">', '</small>');?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
		
		<!-- Button trigger modal -->
		<div class="row" style="width: 100%;">
			<?php if($value['terkirim'] == 'ya'){ ?>
					<button type="button" class="btn btn-secondary btn-form btn-lg mt-2 savePopUpButton" disabled>Simpan</button>
			<?php } else { ?>
				<button type="button" class="btn btn-primary btn-form btn-lg mt-2 savePopUpButton">Simpan</button>
			<?php } ?>
		</div>
		
		<!-- Modal Simpan -->
		<div class="modal fade" id="modalsimpan" tabindex="-1" role="dialog">
		  	<div class="modal-dialog modal-dialog-centered">
		    	<div class="modal-content">
		      		<div class="modal-header">
		        		<h4 class="modal-title">Data akan disimpan</h4>
		         		<button type="button" class="close" data-dismiss="modal">&times;</button>
		      		</div>
		      		<div class="modal-body" id="showdata">
		        		<h4>Apakah Anda Yakin?</h4>
		      		</div>
		      		<div class="modal-footer">
		        		<button type="simpan" class="btn btn-primary" id="simpan" name="simpan" value="simpan">Simpan</button>
		      		</div>
		    	</div>
		  	</div>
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

<script type='text/javascript'>
	function numkkt(id) {
		if ($("#denumerator-kkt").val().length ===0) {
			document.getElementById('denumerator-kkt').focus();
		} else if (parseInt(id)> $("#denumerator-kkt").val()) {
			alert("Num harus lebih kecil dari Denum");
			document.getElementById('numerator-kkt').value="0";
			document.getElementById('numerator-kkt').focus();
			return false;
		} else {
			capaian = $("#numerator-kkt").val() / $("#denumerator-kkt").val()* 100;
			document.getElementById('capaian-kkt').value = capaian.toFixed(2);
		}
	}

	function denumkkt(id) {
		if (parseInt(id)==0) {
			if ($("#numerator-kkt").val()>0) {
				alert("Denum harus lebih besar dari Num");
				document.getElementById('numerator-kkt').value="0";
				document.getElementById('numerator-kkt').focus();
			} else {
				document.getElementById('denumerator-kkt').value="0";
			}

			document.getElementById('capaian-kkt').value="0";
		} else if (parseInt(id)< $("#numerator-kkt").val()) {
			alert("Denum harus lebih besar dari Num");
			document.getElementById('denumerator-kkt').value="0";
			document.getElementById('denumerator-kkt').focus();
			return false;
		} else if (parseInt(id)< 200) {
			alert("Minimal Denum KKT harus lebih dari 200");
			document.getElementById('denumerator-kkt').value="200";
			document.getElementById('denumerator-kkt').focus();
			return false;
		} else {
			capaian = $("#numerator-kkt").val() / $("#denumerator-kkt").val()* 100;
			document.getElementById('capaian-kkt').value = capaian.toFixed(2);
		}
	}
</script>

<script>
	// Check selected month and year
	var now = new Date();

	$("#bulan").on('change', function() {
		var date = now.getDate();
		let month = this.value;
		let monthNow = now.getMonth();
		let yearNow = now.getFullYear();

		let lateDate = new Date(`${yearNow}-${month}-10`);
		let newDate = new Date(`${yearNow}-${monthNow + 1}-${date}`);

		const months = ["Januari","Februari","Maret","April","Mei","Juni","Juli","Agustus","September","Oktober","November","Desember"];

		let monthName = months[month - 1];
		let difference = newDate - lateDate;
		let totalDays = Math.ceil(difference / (1000 * 3600 * 24));
		
		if (totalDays > 31) {
			$("#lateStatus").text('Bulan ' + monthName);
			$("#popUpLate").modal();
		}


	});

	$("#tahun").on('change', function() {
		let year = this.value;
		let yearNow = now.getFullYear();

		if (year < yearNow) {
			$("#lateStatus").text('Tahun ' + year);
			$("#popUpLate").modal();
		}
	});
	// End check selected month and year

	function changedKPK() {
        if($('#checkedKPK').is(":checked")) {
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
        if($('#checkedPOE').is(":checked")) {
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

	$("#confirmPopUpButton").click(function() {
		var bulan = document.getElementById('bulan').value;
		var tahun = document.getElementById('tahun').value;
	
		var num_kkt = document.getElementById("numerator-kkt").value;
		var denum_kkt = document.getElementById("denumerator-kkt").value;
		var analisa_kkt = document.getElementById("analisis-kkt").value;
		var rtl_kkt = document.getElementById("rtl-kkt").value;

		var num_kpad = document.getElementById("numerator-kpad").value;
		var denum_kpad = document.getElementById("denumerator-kpad").value;
		var analisa_kpad = document.getElementById("analisis-kpad").value;
		var rtl_kpad = document.getElementById("rtl-kpad").value;

		var num_kip = document.getElementById("numerator-kip").value;
		var denum_kip = document.getElementById("denumerator-kip").value;
		var analisa_kip = document.getElementById("analisis-kip").value;
		var rtl_kip = document.getElementById("rtl-kip").value;

		if ($('#checkedWTSSE').is(":checked")) {
			var num_wtsse = document.getElementById("numerator-wtsse").value;
			var denum_wtsse = document.getElementById("denumerator-wtsse").value;
			var analisa_wtsse = document.getElementById("analisis-wtsse").value;
			var rtl_wtsse = document.getElementById("rtl-wtsse").value;
		}

		var num_wtrj = document.getElementById("numerator-wtrj").value;
		var denum_wtrj = document.getElementById("denumerator-wtrj").value;
		var analisa_wtrj = document.getElementById("analisis-wtrj").value;
		var rtl_wtrj = document.getElementById("rtl-wtrj").value;

		if ($('#checkedPOE').is(":checked")) {
			var num_poe = document.getElementById("numerator-poe").value;
			var denum_poe = document.getElementById("denumerator-poe").value;
			var analisa_poe = document.getElementById("analisis-poe").value;
			var rtl_poe = document.getElementById("rtl-poe").value;
		}

		var num_kwv = document.getElementById("numerator-kwv").value;
		var denum_kwv = document.getElementById("denumerator-kwv").value;
		var analisa_kwv = document.getElementById("analisis-kwv").value;
		var rtl_kwv = document.getElementById("rtl-kwv").value;

		var num_phkl = document.getElementById("numerator-phkl").value;
		var denum_phkl = document.getElementById("denumerator-phkl").value;
		var analisa_phkl = document.getElementById("analisis-phkl").value;
		var rtl_phkl = document.getElementById("rtl-phkl").value;

		var num_kpfn_kpf = document.getElementById("numerator-kpfn_kpf").value;
		var denum_kpfn_kpf = document.getElementById("denumerator-kpfn_kpf").value;
		var analisa_kpfn_kpf = document.getElementById("analisis-kpfn_kpf").value;
		var rtl_kpfn_kpf = document.getElementById("rtl-kpfn_kpf").value;

		var num_ktcp = document.getElementById("numerator-ktcp").value;
		var denum_ktcp = document.getElementById("denumerator-ktcp").value;
		var analisa_ktcp = document.getElementById("analisis-ktcp").value;
		var rtl_ktcp = document.getElementById("rtl-ktcp").value;

		var num_kupr = document.getElementById("numerator-kupr").value;
		var denum_kupr = document.getElementById("denumerator-kupr").value;
		var analisa_kupr = document.getElementById("analisis-kupr").value;
		var rtl_kupr = document.getElementById("rtl-kupr").value;

		var num_kwt = document.getElementById("numerator-kwt").value;
		var denum_kwt = document.getElementById("denumerator-kwt").value;
		var analisa_kwt = document.getElementById("analisis-kwt").value;
		var rtl_kwt = document.getElementById("rtl-kwt").value;

		if ($('#checkedKPK').is(":checked")) {
			var cap_kpk = document.getElementById("capaian-kpk").value;
			var analisa_kpk = document.getElementById("analisis-kpk").value;
			var rtl_kpk = document.getElementById("rtl-kpk").value;
		}

		if (bulan == "") {
			document.getElementById('bulan').focus();
		} else if (tahun == "") {
			document.getElementById('tahun').focus();
		} else if (num_kkt == "") {
			document.getElementById('numerator-kkt').focus();
		} else if (denum_kkt == "") {
			document.getElementById('denumerator-kkt').focus();
		} else if (analisa_kkt == "") {
			document.getElementById('analisis-kkt').focus();
		} else if (rtl_kkt == "") {
			document.getElementById('rtl-kkt').focus();
		} else if (num_kpad == "") {
			document.getElementById('numerator-kpad').focus();
		} else if (denum_kpad == "") {
			document.getElementById('denumerator-kpad').focus();
		} else if (analisa_kpad == "") {
			document.getElementById('analisis-kpad').focus();
		} else if (rtl_kpad == "") {
			document.getElementById('rtl-kpad').focus();
		} else if (num_kip == "") {
			document.getElementById('numerator-kip').focus();
		} else if (denum_kip == "") {
			document.getElementById('denumerator-kip').focus();
		} else if (analisa_kip == "") {
			document.getElementById('analisis-kip').focus();
		} else if (rtl_kip == "") {
			document.getElementById('rtl-kip').focus();
		} else if (num_wtsse == "" && !$('#checkedWTSSE').is(":checked")) {
			document.getElementById('numerator-wtsse').focus();
		} else if (denum_wtsse == "" && !$('#checkedWTSSE').is(":checked")) {
			document.getElementById('denumerator-wtsse').focus();
		} else if (analisa_wtsse == "" && !$('#checkedWTSSE').is(":checked")) {
			document.getElementById('analisis-wtsse').focus();
		} else if (rtl_wtsse == "" && !$('#checkedWTSSE').is(":checked")) {
			document.getElementById('rtl-wtsse').focus();
		} else if (num_wtrj == "") {
			document.getElementById('numerator-wtrj').focus();
		} else if (denum_wtrj == "") {
			document.getElementById('denumerator-wtrj').focus();
		} else if (analisa_wtrj == "") {
			document.getElementById('analisis-wtrj').focus();
		} else if (rtl_wtrj == "") {
			document.getElementById('rtl-wtrj').focus();
		} else if (num_poe == "" && !$('#checkedPOE').is(":checked")) {
			document.getElementById('numerator-poe').focus();
		} else if (denum_poe == "" && !$('#checkedPOE').is(":checked")) {
			document.getElementById('denumerator-poe').focus();
		} else if (analisa_poe == "" && !$('#checkedPOE').is(":checked")) {
			document.getElementById('analisis-poe').focus();
		} else if (rtl_poe == "" && !$('#checkedPOE').is(":checked")) {
			document.getElementById('rtl-poe').focus();
		} else if (num_kwv == "") {
			document.getElementById('numerator-kwv').focus();
		} else if (denum_kwv == "") {
			document.getElementById('denumerator-kwv').focus();
		} else if (analisa_kwv == "") {
			document.getElementById('analisis-kwv').focus();
		} else if (rtl_kwv == "") {
			document.getElementById('rtl-kwv').focus();
		} else if (num_phkl == "") {
			document.getElementById('numerator-phkl').focus();
		} else if (denum_phkl == "") {
			document.getElementById('denumerator-phkl').focus();
		} else if (analisa_phkl == "") {
			document.getElementById('analisis-phkl').focus();
		} else if (rtl_phkl== "") {
			document.getElementById('rtl-phkl').focus();
		} else if (num_kpfn_kpf == "") {
			document.getElementById('numerator-kpfn_kpf').focus();
		} else if (denum_kpfn_kpf == "") {
			document.getElementById('denumerator-kpfn_kpf').focus();
		} else if (analisa_kpfn_kpf == "") {
			document.getElementById('analisis-kpfn_kpf').focus();
		} else if (rtl_kpfn_kpf == "") {
			document.getElementById('rtl-kpfn_kpf').focus();
		} else if (num_ktcp == "") {
			document.getElementById('numerator-ktcp').focus();
		} else if (denum_ktcp == "") {
			document.getElementById('denumerator-ktcp').focus();
		} else if (analisa_ktcp == "") {
			document.getElementById('analisis-ktcp').focus();
		} else if (rtl_ktcp == "") {
			document.getElementById('rtl-ktcp').focus();
		} else if (num_kupr == "") {
			document.getElementById('numerator-kupr').focus();
		} else if (denum_kupr == "") {
			document.getElementById('denumerator-kupr').focus();
		} else if (analisa_kupr == "") {
			document.getElementById('analisis-kupr').focus();
		} else if (rtl_kupr == "") {
			document.getElementById('rtl-kupr').focus();
		} else if (num_kwt == "") {
			document.getElementById('numerator-kwt').focus();
		} else if (denum_kwt == "") {
			document.getElementById('denumerator-kwt').focus();
		} else if (analisa_kwt == "") {
			document.getElementById('analisis-kwt').focus();
		} else if (rtl_kwt == "") {
			document.getElementById('rtl-kwt').focus();
		} else if (cap_kpk == "" && !$('#checkedKPK').is(":checked")) {
			document.getElementById('capaian-kpk').focus();
		} else if (analisa_kpk == "" && !$('#checkedKPK').is(":checked")) {
			document.getElementById('analisis-kpk').focus();
		} else if (rtl_kpk == "" && !$('#checkedKPK').is(":checked")) {
			document.getElementById('rtl-kpk').focus();
		} else {
			popupmodal();
			return false;
		}
 	});
	
	function ceknum(id, mutu){
		if ($('#denumerator-'+ mutu).val().length ==0) {
			document.getElementById('denumerator-'+ mutu).focus();
		} else if (parseInt(id)> $('#denumerator-'+ mutu).val()) {
			alert("Num harus lebih kecil dari Denum");
			document.getElementById('numerator-'+ mutu).value="0";
			document.getElementById('numerator-'+ mutu).focus();
			return false;
		} else { 
			capaian = $("#numerator-"+ mutu).val() / $("#denumerator-"+ mutu).val()* 100;
			document.getElementById('capaian-'+ mutu).value = capaian.toFixed(2);
		}
	}

	function cekdenum(id, mutu) {
		if (parseInt(id)==0) {
			document.getElementById('numerator-'+ mutu).value="0";
			document.getElementById('capaian-'+ mutu).value="0";
		} else if (parseInt(id)< $("#numerator-"+ mutu).val()) {
			alert("Denum harus lebih besar dari Num");
			document.getElementById('denumerator-'+ mutu).value="0";
			document.getElementById('denumerator-'+ mutu).focus();
			return false;
		} else if (parseInt(id) > 0) {
			if ($('#numerator-'+ mutu).val() === "") {
				document.getElementById('numerator-'+ mutu).focus();
			} else {
				capaian = $("#numerator-"+ mutu).val() / $("#denumerator-"+ mutu).val()* 100;
				document.getElementById('capaian-'+ mutu).value = capaian.toFixed(2);
			}
		} else {
			capaian = $("#numerator-"+ mutu).val() / $("#denumerator-"+ mutu).val()* 100;
			document.getElementById('capaian-'+ mutu).value = capaian.toFixed(2);
		}
	}

	function popupmodal(){
		$( "#numerator-kkt-confirm" ).val($( "#numerator-kkt" ).val());
		$( "#denumerator-kkt-confirm" ).val($( "#denumerator-kkt" ).val());
		$( "#capaian-kkt-confirm" ).val($( "#capaian-kkt" ).val());
		$( "#analisis-kkt-confirm" ).val($( "#analisis-kkt" ).val());
		$( "#rtl-kkt-confirm" ).val($( "#rtl-kkt" ).val());

		$( "#numerator-kpad-confirm" ).val($( "#numerator-kpad" ).val());
		$( "#denumerator-kpad-confirm" ).val($( "#denumerator-kpad" ).val());
		$( "#capaian-kpad-confirm" ).val($( "#capaian-kpad" ).val());
		$( "#analisis-kpad-confirm" ).val($( "#analisis-kpad" ).val());
		$( "#rtl-kpad-confirm" ).val($( "#rtl-kpad" ).val());

		$( "#numerator-kip-confirm" ).val($( "#numerator-kip" ).val());
		$( "#denumerator-kip-confirm" ).val($( "#denumerator-kip" ).val());
		$( "#capaian-kip-confirm" ).val($( "#capaian-kip" ).val());
		$( "#analisis-kip-confirm" ).val($( "#analisis-kip" ).val());
		$( "#rtl-kip-confirm" ).val($( "#rtl-kip" ).val());

		$( "#numerator-wtsse-confirm" ).val($( "#numerator-wtsse" ).val());
		$( "#denumerator-wtsse-confirm" ).val($( "#denumerator-wtsse" ).val());
		$( "#capaian-wtsse-confirm" ).val($( "#capaian-wtsse" ).val());
		$( "#analisis-wtsse-confirm" ).val($( "#analisis-wtsse" ).val());
		$( "#rtl-wtsse-confirm" ).val($( "#rtl-wtsse" ).val());

		$( "#numerator-wtrj-confirm" ).val($( "#numerator-wtrj" ).val());
		$( "#denumerator-wtrj-confirm" ).val($( "#denumerator-wtrj" ).val());
		$( "#capaian-wtrj-confirm" ).val($( "#capaian-wtrj" ).val());
		$( "#analisis-wtrj-confirm" ).val($( "#analisis-wtrj" ).val());
		$( "#rtl-wtrj-confirm" ).val($( "#rtl-wtrj" ).val());

		$( "#numerator-poe-confirm" ).val($( "#numerator-poe" ).val());
		$( "#denumerator-poe-confirm" ).val($( "#denumerator-poe" ).val());
		$( "#capaian-poe-confirm" ).val($( "#capaian-poe" ).val());
		$( "#analisis-poe-confirm" ).val($( "#analisis-poe" ).val());
		$( "#rtl-poe-confirm" ).val($( "#rtl-poe" ).val());

		$( "#numerator-kwv-confirm" ).val($( "#numerator-kwv" ).val());
		$( "#denumerator-kwv-confirm" ).val($( "#denumerator-kwv" ).val());
		$( "#capaian-kwv-confirm" ).val($( "#capaian-kwv" ).val());
		$( "#analisis-kwv-confirm" ).val($( "#analisis-kwv" ).val());
		$( "#rtl-kwv-confirm" ).val($( "#rtl-kwv" ).val());

		$( "#numerator-phkl-confirm" ).val($( "#numerator-phkl" ).val());
		$( "#denumerator-phkl-confirm" ).val($( "#denumerator-phkl" ).val());
		$( "#capaian-phkl-confirm" ).val($( "#capaian-phkl" ).val());
		$( "#analisis-phkl-confirm" ).val($( "#analisis-phkl" ).val());
		$( "#rtl-phkl-confirm" ).val($( "#rtl-phkl" ).val());

		$( "#numerator-kpfn_kpf-confirm" ).val($( "#numerator-kpfn_kpf" ).val());
		$( "#denumerator-kpfn_kpf-confirm" ).val($( "#denumerator-kpfn_kpf" ).val());
		$( "#capaian-kpfn_kpf-confirm" ).val($( "#capaian-kpfn_kpf" ).val());
		$( "#analisis-kpfn_kpf-confirm" ).val($( "#analisis-kpfn_kpf" ).val());
		$( "#rtl-kpfn_kpf-confirm" ).val($( "#rtl-kpfn_kpf" ).val());

		$( "#numerator-ktcp-confirm" ).val($( "#numerator-ktcp" ).val());
		$( "#denumerator-ktcp-confirm" ).val($( "#denumerator-ktcp" ).val());
		$( "#capaian-ktcp-confirm" ).val($( "#capaian-ktcp" ).val());
		$( "#analisis-ktcp-confirm" ).val($( "#analisis-ktcp" ).val());
		$( "#rtl-ktcp-confirm" ).val($( "#rtl-ktcp" ).val());

		$( "#numerator-kupr-confirm" ).val($( "#numerator-kupr" ).val());
		$( "#denumerator-kupr-confirm" ).val($( "#denumerator-kupr" ).val());
		$( "#capaian-kupr-confirm" ).val($( "#capaian-kupr" ).val());
		$( "#analisis-kupr-confirm" ).val($( "#analisis-kupr" ).val());
		$( "#rtl-kupr-confirm" ).val($( "#rtl-kupr" ).val());

		$( "#numerator-kwt-confirm" ).val($( "#numerator-kwt" ).val());
		$( "#denumerator-kwt-confirm" ).val($( "#denumerator-kwt" ).val());
		$( "#capaian-kwt-confirm" ).val($( "#capaian-kwt" ).val());
		$( "#analisis-kwt-confirm" ).val($( "#analisis-kwt" ).val());
		$( "#rtl-kwt-confirm" ).val($( "#rtl-kwt" ).val());
	
		$( "#capaian-kpk-confirm" ).val($( "#capaian-kpk" ).val());
		$( "#analisis-kpk-confirm" ).val($( "#analisis-kpk" ).val());
		$( "#rtl-kpk-confirm" ).val($( "#rtl-kpk" ).val());
		$("#confirmPopUp").modal();
	}

	function textCounter(field, cnt) {         
	  	var cntfield = document.getElementById(field);
	  	if (cntfield.value.length > 1000) {// if too long...trim it!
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
			// console.log('bulan: ' + bulan);
			// console.log('tahun: ' + tahun);
		}		
    });	

	$(document).keypress(function(event) {
		if (event.which == '13') {
			event.preventDefault();
		}
	});

	
</script>