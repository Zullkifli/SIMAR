<?php if (empty($this->session->userdata("nip"))) redirect('admin'); ?>
<?php $str_bulan = array("Bulan", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"); ?>

<div class="container-fluid">
	<?php if ($this->session->flashdata('pesan') == "dikirim"): ?>
		<div class="alert alert-success content-text" role="alert">DATA BERHASIL DIKIRIM</div>
	<?php endif ?>

	<div class="row mb-3">
		<div class="col-md float-left">
			<h2 class="mt-1 content-text">Rekap Bulan INM</h2>
		</div>

		<div class="col-md float-right">
			<form action="" method="post" accept-charset="utf-8">
				<div class="input-group mt-4">
					<!-- <select class="list-dt form-control contont-text fa-search" name="bulan" id="bulan" onkeyup="myFunction()" >
						<option selected>Pilih Bulan</option>
						<?php foreach ($databulan as $bln) : ?>
							<option value="<?= $bln['id'] ?>"<?= $bulan == $bln['id'] ? 'selected' : ''; ?>><?= $bln['bulan'] ?></option>
						<?php endforeach; ?>
					</select> -->

					<select class="list-dt form-control ml-4 contont-text fa-search" name="tahun" id="tahun" onkeyup="myFunction()">
						<option selected value=''>Pilih Tahun</option>
						<?php foreach ($datatahun as $thn) : ?>
							<option value="<?= $thn['tahun'] ?>" <?= $tahun == $thn['tahun'] ? 'selected' : ''; ?>><?= $thn['tahun'] ?></option>
						<?php endforeach; ?>
					</select>

					<div class="input-group-append">
						<button class="btn btn-info" type="submit" name="search_tahun"><i class="fas fa-fw fa-search"></i></button>
						<a href="<?= base_url('admin/monitoring_pelaporan_user'); ?>" class="btn btn-secondary ml-2">
							<i class="fas fa-fw fa-undo"></i> Kembali
						</a>
					</div>
				</div>
			</form>
		</div>
	</div>

	<div class="row-table slideout-table h-auto">
		<div class="col">
			<table class="table table-striped mb-4 maintable thtable" id="table_bln" style="height:600px;">
				<thead>
					<tr align="center">
						<th class="align-middle border-right border-left" scope="col" rowspan="2">No</th>
						<th class="align-middle border-right" scope="col" rowspan="2">Aksi</th>
						<th class="align-middle border-right" scope="col" rowspan="2">Kode RS</th>
						<th class="align-middle border-right" scope="col" rowspan="2">Nama RS</th>
						<th class="align-middle border-right" scope="col" rowspan="2">Bulan</th>
						<th class="align-middle border-right" scope="col" rowspan="2">Tahun</th>
						<th class="align-middle border-right" scope="col" colspan="5">Kepatuhan Kebersihan Tangan (>=85%)</th>
						<th class="align-middle border-right" scope="col" colspan="5">Kepatuhan penggunaan Alat Pelindung Diri (100%)</th>
						<th class="align-middle border-right" scope="col" colspan="5">Kepatuhan identifikasi pasien (100%)</th>
						<th class="align-middle border-right" scope="col" colspan="5">Waktu tanggap seksio sesarea emergensi (>80%)</th>
						<th class="align-middle border-right" scope="col" colspan="5">Waktu tunggu rawat jalan (>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="5">Penundaan operasi elektif (<5%)< /th>
						<th class="align-middle border-right" scope="col" colspan="5">Kepatuhan waktu visite dokter (>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="5">Pelaporan hasil kritis laboratorium (100%)</th>
						<th class="align-middle border-right" scope="col" colspan="5">Kepatuhan penggunaan Formularium Nasional/Formularium RS (>= 80%)</th>
						<th class="align-middle border-right" scope="col" colspan="5">Kepatuhan terhadap clinical pathway (>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="5">Kepatuhan upaya pencegahan risiko pasien jatuh (100%)</th>
						<th class="align-middle border-right" scope="col" colspan="5">Kecepatan waktu tanggap terhadap Komplain (>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="5">Kepuasan pasien(>76.61%)</th>

					</tr>
					<tr align="center">
						<th class="align-middle border-right" scope="col">Num</th>
						<th class="align-middle border-right" scope="col">Denum</th>
						<th class="align-middle border-right" scope="col">Capaian</th>
						<th class="align-middle border-right" scope="col">Analisa</th>
						<th class="align-middle border-right" scope="col">Rencana Tindak Lanjut</th>
						<th class="align-middle border-right" scope="col">Num</th>
						<th class="align-middle border-right" scope="col">Denum</th>
						<th class="align-middle border-right" scope="col">Capaian</th>
						<th class="align-middle border-right" scope="col">Analisa</th>
						<th class="align-middle border-right" scope="col">Rencana Tindak Lanjut</th>
						<th class="align-middle border-right" scope="col">Num</th>
						<th class="align-middle border-right" scope="col">Denum</th>
						<th class="align-middle border-right" scope="col">Capaian</th>
						<th class="align-middle border-right" scope="col">Analisa</th>
						<th class="align-middle border-right" scope="col">Rencana Tindak Lanjut</th>
						<th class="align-middle border-right" scope="col">Num</th>
						<th class="align-middle border-right" scope="col">Denum</th>
						<th class="align-middle border-right" scope="col">Capaian</th>
						<th class="align-middle border-right" scope="col">Analisa</th>
						<th class="align-middle border-right" scope="col">Rencana Tindak Lanjut</th>
						<th class="align-middle border-right" scope="col">Num</th>
						<th class="align-middle border-right" scope="col">Denum</th>
						<th class="align-middle border-right" scope="col">Capaian</th>
						<th class="align-middle border-right" scope="col">Analisa</th>
						<th class="align-middle border-right" scope="col">Rencana Tindak Lanjut</th>
						<th class="align-middle border-right" scope="col">Num</th>
						<th class="align-middle border-right" scope="col">Denum</th>
						<th class="align-middle border-right" scope="col">Capaian</th>
						<th class="align-middle border-right" scope="col">Analisa</th>
						<th class="align-middle border-right" scope="col">Rencana Tindak Lanjut</th>
						<th class="align-middle border-right" scope="col">Num</th>
						<th class="align-middle border-right" scope="col">Denum</th>
						<th class="align-middle border-right" scope="col">Capaian</th>
						<th class="align-middle border-right" scope="col">Analisa</th>
						<th class="align-middle border-right" scope="col">Rencana Tindak Lanjut</th>
						<th class="align-middle border-right" scope="col">Num</th>
						<th class="align-middle border-right" scope="col">Denum</th>
						<th class="align-middle border-right" scope="col">Capaian</th>
						<th class="align-middle border-right" scope="col">Analisa</th>
						<th class="align-middle border-right" scope="col">Rencana Tindak Lanjut</th>
						<th class="align-middle border-right" scope="col">Num</th>
						<th class="align-middle border-right" scope="col">Denum</th>
						<th class="align-middle border-right" scope="col">Capaian</th>
						<th class="align-middle border-right" scope="col">Analisa</th>
						<th class="align-middle border-right" scope="col">Rencana Tindak Lanjut</th>
						<th class="align-middle border-right" scope="col">Num</th>
						<th class="align-middle border-right" scope="col">Denum</th>
						<th class="align-middle border-right" scope="col">Capaian</th>
						<th class="align-middle border-right" scope="col">Analisa</th>
						<th class="align-middle border-right" scope="col">Rencana Tindak Lanjut</th>
						<th class="align-middle border-right" scope="col">Num</th>
						<th class="align-middle border-right" scope="col">Denum</th>
						<th class="align-middle border-right" scope="col">Capaian</th>
						<th class="align-middle border-right" scope="col">Analisa</th>
						<th class="align-middle border-right" scope="col">Rencana Tindak Lanjut</th>
						<th class="align-middle border-right" scope="col">Num</th>
						<th class="align-middle border-right" scope="col">Denum</th>
						<th class="align-middle border-right" scope="col">Capaian</th>
						<th class="align-middle border-right" scope="col">Analisa</th>
						<th class="align-middle border-right" scope="col">Rencana Tindak Lanjut</th>
						<th class="align-middle border-right" scope="col">Capaian</th>
						<th class="align-middle border-right" scope="col">Analisa</th>
						<th class="align-middle border-right" scope="col">Rencana Tindak Lanjut</th>
					</tr>
				</thead>

				<tbody>
					<?php if (empty($rekapbulananuser)): ?>
						<tr align="center">
							<td colspan="6">
								<strong>Silahkan pilih bulan dan klik tombol cari</strong>
							</td>
						</tr>
					<?php endif ?>

					<?php foreach ($rekapbulananuser as $blnan): ?>
						<tr>
							<th scope="row"><?= ++$start ?></th>
							<td width="20%">
								<?php if ($blnan['status'] == 'tidak') { ?>
									<div class="d-flex justify-content-between">
										<button class="btn btn-sm btn-success mr-2 fa fa-paper-plane text-white confirmPopUpButton" data-id="<?php echo str_replace(" ", "", $blnan['rekap_id']) ?>"></button>
										<a href="<?php echo site_url('admin/nilai/' . $blnan['rekap_id']) ?>" class="btn btn-sm btn-primary fa fa-edit mr-2" target="_self" title="Edit"></a>
										<a class="btn btn-sm btn-danger fa fa-trash text-white" target="_self" title="Hapus" onClick="hapus_rekap('<?php echo $blnan['rekap_id'] ?>')"></a>

										<div class="modal fade" id="confirmPopUp-<?php echo str_replace(" ", "", $blnan['rekap_id']) ?>" tabindex="-1" role="dialog">
											<div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
												<div class="modal-content">
													<div class="modal-header">
														<h5 class="modal-title" id="exampleModalLongTitle">Konfirmasi Data Yang Akan Dikirim</h5>
														<button type="button" class="close" data-dismiss="modal" aria-label="Close">
															<span aria-hidden="true">&times;</span>
														</button>
													</div>

													<form action="" method="post">
														<input type="hidden" class="form-control" id="id" name="id" value="<?php echo $blnan['rekap_id']; ?>">

														<div class="modal-body" style="overflow-y: scroll; height:600px;">
															<div class="row">
																<div class="col-md-12">
																	<div class="box box-primary">
																		<div class="box-header with-border">
																			<h5 class="box-title">1. Kepatuhan kebersihan tangan</h5> <br>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Jumlah tindakan kebersihan tangan yang dilakukan (Num)</label>
																				<input type="text" class="form-control" id="numerator-kkt" name="numerator-kkt" readonly value="<?= $blnan['num_kkt'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Jumlah total peluang kebersihan tangan yang seharusnya dilakukan dalam periode observasi (Denum)</label>
																				<input type="text" class="form-control" id="denumerator-kkt" name="denumerator-kkt" readonly value="<?= $blnan['denum_kkt'] ?>">
																			</div>
																		</div>

																		<div class="form-row ">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Capaian (%)</label>
																				<input type="text" class="form-control" id="capaian-kkt" name="capaian-kkt" readonly value="<?= $blnan['capaian_kkt'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Analisis Capaian</label>
																				<input type="text" class="form-control" id="analisis-kkt" name="analisis-kkt" readonly value="<?= $blnan['analisis_kkt'] ?>">
																			</div>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Rencana Tindak Lanjut</label>
																				<input type="text" class="form-control" id="rtl-kkt" name="rtl-kkt" readonly value="<?= $blnan['rtl_kkt'] ?>">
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

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Jumlah petugas yang patuh menggunakan APD sesuai indikasi dalam periode observasi (Num)</label>
																				<input type="text" class="form-control" id="numerator-kpad" name="numerator-kpad" readonly value="<?= $blnan['num_kpapd'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Jumlah seluruh petugas yang terindikasi menggunakan APD dalam periode observasi (Denum)</label>
																				<input type="text" class="form-control" id="denumerator-kpad" name="denumerator-kpad" readonly value="<?= $blnan['denum_kpapd'] ?>">
																			</div>
																		</div>

																		<div class="form-row ">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Capaian (%)</label>
																				<input type="text" class="form-control" id="capaian-kpad" name="capaian-kpad" readonly value="<?= $blnan['capaian_kpapd'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Analisis capaian</label>
																				<input type="text" class="form-control" id="analisis-kpad" name="analisis-kpad" readonly value="<?= $blnan['analisis_kpapd'] ?>">
																			</div>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Rencana tindak lanjut</label>
																				<input type="text" class="form-control" id="rtl-kpad" name="rtl-kpad" readonly value="<?= $blnan['rtl_kpapd'] ?>">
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

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Jumlah pemberi pelayanan yang melakukan identifikasi pasien secara benar dalam periode observasi (Num)</label>
																				<input type="text" class="form-control" id="numerator-kip" name="numerator-kip" readonly value="<?= $blnan['num_kip'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Jumlah pemberi pelayanan yang diobservasi dalam periode observasi (Denum)</label>
																				<input type="text" class="form-control" id="denumerator-kip" name="denumerator-kip" readonly value="<?= $blnan['denum_kip'] ?>">
																			</div>
																		</div>

																		<div class="form-row ">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Capaian (%)</label>
																				<input type="text" class="form-control" id="capaian-kip" name="capaian-kip" readonly value="<?= $blnan['capaian_kip'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Analisis capaian</label>
																				<input type="text" class="form-control" id="analisis-kip" name="analisis-kip" readonly value="<?= $blnan['analisis_kip'] ?>">
																			</div>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Rencana tindak lanjut</label>
																				<input type="text" class="form-control" id="rtl-kip" name="rtl-kip" readonly value="<?= $blnan['rtl_kip'] ?>">
																			</div>
																		</div>
																	</div>
																</div>
															</div>

															<div class="row">
																<div class="col-md-12">
																	<div class="box box-primary">
																		<div class="box-header with-border">
																			<h5 class="box-title">4. Waktu Tanggap Operasi Seksio Sesarea Emergensi</h5> <br>
																		</div>

																		<div class="box-body wtsse-body" style="display: <?= isset($blnan['num_wtsse']) && isset($blnan['denum_wtsse']) && isset($blnan['capaian_wtsse']) && isset($blnan['analisis_wtsse']) && isset($blnan['rtl_wtsse']) ? 'block' : 'none'; ?> ;">
																			<div class="form-row">
																				<div class="form-group col-md-5">
																					<label for="exampleInputEmail1">Jumlah pasien yang diputuskan tindakan seksio sesarea emergensi kategori I (satu) yang mendapatkan tindakan seksio sesarea emergensi <= 30 menit (Num)</label>
																							<input type="text" class="form-control" id="numerator-wtsse" name="numerator-wtsse" value="<?= $blnan['num_wtsse'] ?>" <?= isset($blnan['num_wtsse']) && isset($blnan['denum_wtsse']) && isset($blnan['capaian_wtsse']) && isset($blnan['analisis_wtsse']) && isset($blnan['rtl_wtsse']) ? 'readonly' : 'disabled'; ?>>
																				</div>

																				<div class="form-group col-md-5 offset-md-1">
																					<label for="exampleInputEmail1">Jumlah pasien yang diputuskan tindakan seksio sesarea emergensi kategori I (Denum)</label>
																					<input type="text" class="form-control" id="denumerator-wtsse" name="denumerator-wtsse" value="<?= $blnan['denum_wtsse'] ?>" <?= isset($blnan['num_wtsse']) && isset($blnan['denum_wtsse']) && isset($blnan['capaian_wtsse']) && isset($blnan['analisis_wtsse']) && isset($blnan['rtl_wtsse']) ? 'readonly' : 'disabled'; ?>>
																				</div>
																			</div>

																			<div class="form-row ">
																				<div class="form-group col-md-5">
																					<label for="exampleInputEmail1">Capaian (%)</label>
																					<input type="text" class="form-control" id="capaian-wtsse" name="capaian-wtsse" value="<?= $blnan['capaian_wtsse'] ?>" <?= isset($blnan['num_wtsse']) && isset($blnan['denum_wtsse']) && isset($blnan['capaian_wtsse']) && isset($blnan['analisis_wtsse']) && isset($blnan['rtl_wtsse']) ? 'readonly' : 'disabled'; ?>>
																				</div>

																				<div class="form-group col-md-5 offset-md-1">
																					<label for="exampleInputEmail1">Analisis Capaian</label>
																					<input type="text" class="form-control" id="analisis-wtsse" name="analisis-wtsse" value="<?= $blnan['analisis_wtsse'] ?>" <?= isset($blnan['num_wtsse']) && isset($blnan['denum_wtsse']) && isset($blnan['capaian_wtsse']) && isset($blnan['analisis_wtsse']) && isset($blnan['rtl_wtsse']) ? 'readonly' : 'disabled'; ?>>
																				</div>
																			</div>

																			<div class="form-row">
																				<div class="form-group col-md-5">
																					<label for="exampleInputEmail1">Rencana tindak lanjut</label>
																					<input type="text" class="form-control" id="rtl-wtsse" name="rtl-wtsse" value="<?= $blnan['rtl_wtsse'] ?>" <?= isset($blnan['num_wtsse']) && isset($blnan['denum_wtsse']) && isset($blnan['capaian_wtsse']) && isset($blnan['analisis_wtsse']) && isset($blnan['rtl_wtsse']) ? 'readonly' : 'disabled'; ?>>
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

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Jumlah pasien rawat jalan dengan waktu tunggu <= 60 menit (Num)</label>
																						<input type="text" class="form-control" id="numerator-wtrj" name="numerator-wtrj" readonly value="<?= $blnan['num_wtrj'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Jumlah pasien rawat jalan yang diobservasi (Denum)</label>
																				<input type="text" class="form-control" id="denumerator-wtrj" name="denumerator-wtrj" readonly value="<?= $blnan['denum_wtrj'] ?>">
																			</div>
																		</div>

																		<div class="form-row ">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Capaian (%)</label>
																				<input type="text" class="form-control" id="capaian-wtrj" name="capaian-wtrj" readonly value="<?= $blnan['capaian_wtrj'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Analisis capaian</label>
																				<input type="text" class="form-control" id="analisis-wtrj" name="analisis-wtrj" readonly value="<?= $blnan['analisis_wtrj'] ?>">
																			</div>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Rencana tindak lanjut</label>
																				<input type="text" class="form-control" id="rtl-wtrj" name="rtl-wtrj" readonly value="<?= $blnan['rtl_wtrj'] ?>">
																			</div>
																		</div>
																	</div>
																</div>
															</div>

															<div class="row">
																<div class="col-md-12">
																	<div class="box box-primary">
																		<div class="box-header with-border">
																			<h5 class="box-title">6. Penundaan operasi elektif</h5> <br>
																		</div>

																		<div class="box-body poe-body" style="display: <?= isset($blnan['num_poe']) && isset($blnan['denum_poe']) && isset($blnan['capaian_poe']) && isset($blnan['analisis_poe']) && isset($blnan['rtl_poe']) ? 'block' : 'none'; ?> ;">
																			<div class="form-row">
																				<div class="form-group col-md-5">
																					<label for="exampleInputEmail1">Jumlah pasien yang jadwal operasinya tertunda lebih dari 1 jam (Num)</label>
																					<input type="text" class="form-control" id="numerator-poe" name="numerator-poe" value="<?= $blnan['num_poe'] ?>" <?= isset($blnan['num_poe']) && isset($blnan['denum_poe']) && isset($blnan['capaian_poe']) && isset($blnan['analisis_poe']) && isset($blnan['rtl_poe']) ? 'readonly' : 'disabled'; ?>>
																				</div>

																				<div class="form-group col-md-5 offset-md-1">
																					<label for="exampleInputEmail1">Jumlah pasien operasi elektif (Denum)</label>
																					<input type="text" class="form-control" id="denumerator-poe" name="denumerator-poe" value="<?= $blnan['denum_poe'] ?>" <?= isset($blnan['num_poe']) && isset($blnan['denum_poe']) && isset($blnan['capaian_poe']) && isset($blnan['analisis_poe']) && isset($blnan['rtl_poe']) ? 'readonly' : 'disabled'; ?>>
																				</div>
																			</div>

																			<div class="form-row ">
																				<div class="form-group col-md-5">
																					<label for="exampleInputEmail1">Capaian (%)</label>
																					<input type="text" class="form-control" id="capaian-poe" name="capaian-poe" value="<?= $blnan['capaian_poe'] ?>" <?= isset($blnan['num_poe']) && isset($blnan['denum_poe']) && isset($blnan['capaian_poe']) && isset($blnan['analisis_poe']) && isset($blnan['rtl_poe']) ? 'readonly' : 'disabled'; ?>>
																				</div>

																				<div class="form-group col-md-5 offset-md-1">
																					<label for="exampleInputEmail1">Analisis capaian</label>
																					<input type="text" class="form-control" id="analisis-poe" name="analisis-poe" value="<?= $blnan['analisis_poe'] ?>" <?= isset($blnan['num_poe']) && isset($blnan['denum_poe']) && isset($blnan['capaian_poe']) && isset($blnan['analisis_poe']) && isset($blnan['rtl_poe']) ? 'readonly' : 'disabled'; ?>>
																				</div>
																			</div>

																			<div class="form-row">
																				<div class="form-group col-md-5">
																					<label for="exampleInputEmail1">Rencana tindak lanjut</label>
																					<input type="text" class="form-control" id="rtl-poe" name="rtl-poe" value="<?= $blnan['rtl_poe'] ?>" <?= isset($blnan['num_poe']) && isset($blnan['denum_poe']) && isset($blnan['capaian_poe']) && isset($blnan['analisis_poe']) && isset($blnan['rtl_poe']) ? 'readonly' : 'disabled'; ?>>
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
																			<h5 class="box-title">7. Kepatuhan waktu visite dokter</h5> <br>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Jumlah pasien yang di-visite Dokter pada pukul 06.00 - 14.00 (Num)</label>
																				<input type="text" class="form-control" id="numerator-kwv" name="numerator-kwv" readonly value="<?= $blnan['num_kwv'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Jumlah pasien yang diobservasi (Denum)</label>
																				<input type="text" class="form-control" id="denumerator-kwv" name="denumerator-kwv" readonly value="<?= $blnan['denum_kwv'] ?>">
																			</div>
																		</div>

																		<div class="form-row ">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Capaian (%)</label>
																				<input type="text" class="form-control" id="capaian-kwv" name="capaian-kwv" readonly value="<?= $blnan['capaian_kwv'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Analisis capaian</label>
																				<input type="text" class="form-control" id="analisis-kwv" name="analisis-kwv" readonly value="<?= $blnan['analisis_kwv'] ?>">
																			</div>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Rencana tindak lanjut</label>
																				<input type="text" class="form-control" id="rtl-kwv" name="rtl-kwv" readonly value="<?= $blnan['rtl_kwv'] ?>">
																			</div>
																		</div>
																	</div>
																</div>
															</div>

															<div class="row">
																<div class="col-md-12">
																	<div class="box box-primary">
																		<div class="box-header with-border">
																			<h5 class="box-title">8. Pelaporan hasil kritis laboratorium</h5> <br>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Jumlah hasil kritis laboratorium yang dilaporkan <= 30 menit (Num)</label>
																						<input type="text" class="form-control" id="numerator-phkl" name="numerator-phkl" readonly value="<?= $blnan['num_phkl'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Jumlah hasil kritis laboratorium yang diobservasi (Denum)</label>
																				<input type="text" class="form-control" id="denumerator-phkl" name="denumerator-phkl" readonly value="<?= $blnan['denum_phkl'] ?>">
																			</div>
																		</div>

																		<div class="form-row ">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Capaian (%)</label>
																				<input type="text" class="form-control" id="capaian-phkl" name="capaian-phkl" readonly value="<?= $blnan['capaian_phkl'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Analisis capaian</label>
																				<input type="text" class="form-control" id="analisis-phkl" name="analisis-phkl" readonly value="<?= $blnan['analisis_phkl'] ?>">
																			</div>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Rencana tindak lanjut</label>
																				<input type="text" class="form-control" id="rtl-phkl" name="rtl-phkl" readonly value="<?= $blnan['rtl_phkl'] ?>">
																			</div>
																		</div>
																	</div>
																</div>
															</div>

															<div class="row">
																<div class="col-md-12">
																	<div class="box box-primary">
																		<div class="box-header with-border">
																			<h5 class="box-title">9. Kepatuhan Penggunaan Formularium Nasional / Formularium Rumah Sakit</h5> <br>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Jumlah R/ recipe dalam lembar resep yang sesuai dengan formularium nasional/ formularium nasional (Num)</label>
																				<input type="text" class="form-control" id="numerator-kpfn_kpf" name="numerator-kpfn_kpf" readonly value="<?= $blnan['num_kpfn_kpf'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Jumlah R/ recipe dalam lembar resep yang diobservasi (Denum)</label>
																				<input type="text" class="form-control" id="denumerator-kpfn_kpf" name="denumerator-kpfn_kpf" readonly value="<?= $blnan['denum_kpfn_kpf'] ?>">
																			</div>
																		</div>

																		<div class="form-row ">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Capaian (%)</label>
																				<input type="text" class="form-control" id="capaian-kpfn_kpf" name="capaian-kpfn_kpf" readonly value="<?= $blnan['capaian_kpfn_kpf'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Analisis capaian</label>
																				<input type="text" class="form-control" id="analisis-kpfn_kpf" name="analisis-kpfn_kpf" readonly value="<?= $blnan['analisis_kpfn_kpf'] ?>">
																			</div>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Rencana tindak lanjut</label>
																				<input type="text" class="form-control" id="rtl-kpfn_kpf" name="rtl-kpfn_kpf" readonly value="<?= $blnan['rtl_kpfn_kpf'] ?>">
																			</div>
																		</div>
																	</div>
																</div>
															</div>

															<div class="row">
																<div class="col-md-12">
																	<div class="box box-primary">
																		<div class="box-header with-border">
																			<h5 class="box-title">10. Kepatuhan Terhadap Alur klinis (Clinical Pathway) </h5> <br>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Jumlah pelayanan oleh PPA yang sesuai dengan clinical pathway
																					Alt :
																					Jumlah pasien yang diberi pelayanan oleh PPA sesuai dengan CP (Num)</label>
																				<input type="text" class="form-control" id="numerator-ktcp" name="numerator-ktcp" readonly value="<?= $blnan['num_ktcp'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Jumlah seluruh pelayanan oleh PPA pada clinical pathway yang diobservasi (Denum)</label>
																				<input type="text" class="form-control" id="denumerator-ktcp" name="denumerator-ktcp" readonly value="<?= $blnan['denum_ktcp'] ?>">
																			</div>
																		</div>

																		<div class="form-row ">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Capaian (%)</label>
																				<input type="text" class="form-control" id="capaian-ktcp" name="capaian-ktcp" readonly value="<?= $blnan['capaian_ktcp'] ?>">
																				<?= form_error('capaian-ktcp', '<small class="text-danger pl-3">', '</small>'); ?>
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Analisis capaian</label>
																				<input type="text" class="form-control" id="analisis-ktcp" name="analisis-ktcp" readonly value="<?= $blnan['analisis_ktcp'] ?>">
																			</div>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Rencana tindak lanjut</label>
																				<input type="text" class="form-control" id="rtl-ktcp" name="rtl-ktcp" readonly value="<?= $blnan['rtl_ktcp'] ?>">
																			</div>
																		</div>
																	</div>
																</div>
															</div>

															<div class="row">
																<div class="col-md-12">
																	<div class="box box-primary">
																		<div class="box-header with-border">
																			<h5 class="box-title">11.Kepatuhan upaya pencegahan risiko pasien jatuh</h5> <br>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Jumlah pasien rawat inap berisiko tinggi jatuh yang mendapatkan ketiga upaya pencegahan risiko jatuh (Num)</label>
																				<input type="text" class="form-control" id="numerator-kupr" name="numerator-kupr" readonly value="<?= $blnan['num_kupr'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Jumlah pasien rawat inap berisiko tinggi jatuh yang diobservasi (Denum)</label>
																				<input type="text" class="form-control" id="denumerator-kupr" name="denumerator-kupr" readonly value="<?= $blnan['denum_kupr'] ?>">
																			</div>
																		</div>

																		<div class="form-row ">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Capaian (%)</label>
																				<input type="text" class="form-control" id="capaian-kupr" name="capaian-kupr" readonly value="<?= $blnan['capaian_kupr'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Analisis capaian</label>
																				<input type="text" class="form-control" id="analisis-kupr" name="analisis-kupr" readonly value="<?= $blnan['analisis_kupr'] ?>">
																			</div>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Rencana tindak lanjut</label>
																				<input type="text" class="form-control" id="rtl-kupr" name="rtl-kupr" readonly value="<?= $blnan['rtl_kupr'] ?>">
																			</div>
																		</div>
																	</div>
																</div>
															</div>

															<div class="row">
																<div class="col-md-12">
																	<div class="box box-primary">
																		<div class="box-header with-border">
																			<h5 class="box-title">12. Kecepatan Waktu Tanggap Terhadap Komplain</h5> <br>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Jumlah komplain yang ditanggapi dan ditindaklanjuti sesuai waktu yang ditetapkan berdasarkan grading (Num)</label>
																				<input type="text" class="form-control" id="numerator-kwt" name="numerator-kwt" readonly value="<?= $blnan['num_kwt'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">

																				<label for="exampleInputEmail1">Jumlah komplain yang disurvei (Denum)</label>
																				<input type="text" class="form-control" id="denumerator-kwt" name="denumerator-kwt" readonly value="<?= $blnan['denum_kwt'] ?>">
																			</div>
																		</div>

																		<div class="form-row ">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Capaian (%)</label>
																				<input type="text" class="form-control" id="capaian-kwt" name="capaian-kwt" readonly value="<?= $blnan['capaian_kwt'] ?>">
																			</div>

																			<div class="form-group col-md-5 offset-md-1">
																				<label for="exampleInputEmail1">Analisis capaian</label>
																				<input type="text" class="form-control" id="analisis-kwt" name="analisis-kwt" readonly value="<?= $blnan['analisis_kwt'] ?>">
																			</div>
																		</div>

																		<div class="form-row">
																			<div class="form-group col-md-5">
																				<label for="exampleInputEmail1">Rencana tindak lanjut</label>
																				<input type="text" class="form-control" id="rtl-kwt" name="rtl-kwt" readonly value="<?= $blnan['rtl_kwt'] ?>">
																			</div>
																		</div>
																	</div>
																</div>
															</div>
															<?php
															$displayStyleKpk = $blnan['data_bulan'] == 6 || $blnan['data_bulan'] == 12 ? 'block' : 'none';
															?>
															<div class="row" style="display: <?= $displayStyleKpk; ?>">
																<div class="col-md-12">
																	<div class="box box-primary">
																		<div class="box-header with-border">
																			<h5 class="box-title">13. Kepuasan pasien</h5> <br>
																		</div>

																		<div class="box-body kpk-body">
																			<div class="form-row">
																				<div class="form-group col-md-5">
																					<label for="exampleInputEmail1">Capaian (%)</label>
																					<input type="text" class="form-control" id="capaian-kpk" name="capaian-kpk" <?= isset($blnan['capaian_kpk']) && isset($blnan['analisis_kpk']) && isset($blnan['rtl_kpk']) ? 'readonly' : 'disabled'; ?> value="<?= $blnan['capaian_kpk'] ?>">
																				</div>

																				<div class="form-group col-md-5 offset-md-1">
																					<label for="exampleInputEmail1">Analisis capaian</label>
																					<input type="text" class="form-control" id="analisis-kpk" name="analisis-kpk" <?= isset($blnan['capaian_kpk']) && isset($blnan['analisis_kpk']) && isset($blnan['rtl_kpk']) ? 'readonly' : 'disabled'; ?> value="<?= $blnan['analisis_kpk'] ?>">
																				</div>
																			</div>

																			<div class="form-row">
																				<div class="form-group col-md-5">
																					<label for="exampleInputEmail1">Rencana tindak lanjut</label>
																					<input type="text" class="form-control" id="rtl-kpk" name="rtl-kpk" <?= isset($blnan['capaian_kpk']) && isset($blnan['analisis_kpk']) && isset($blnan['rtl_kpk']) ? 'readonly' : 'disabled'; ?> value="<?= $blnan['rtl_kpk'] ?>">
																				</div>
																			</div>
																		</div>
																	</div>
																</div>
															</div>
														</div>

														<div class="modal-footer">
															<button type="close" class="btn btn-secondary" data-dismiss="modal">Kembali</button>
															<button type="kirim" class="btn btn-primary" name="kirim" id="kirim">Kirim</button>
														</div>
													</form>
												</div>
											</div>
										</div>
									</div>
								<?php } else { ?>
									<span class="badge badge-success text-center">Terkirim <?= $blnan['tgl_kirim'] != null ? ' - ' . date('j M Y H:i', strtotime($blnan['tgl_kirim'])) : '' ?></span>
								<?php } ?>
							</td>
							<td><?= $blnan['rekap_koders'] ?></td>
							<td><?= $this->session->userdata('nama') ?></td>
							<td><?= $str_bulan[$blnan['data_bulan']] ?></td>
							<td><?= $blnan['data_tahun'] ?></td>
							<td><?= $blnan['num_kkt'] ?></td>
							<td><?= $blnan['denum_kkt'] ?></td>
							<td><?= $blnan['capaian_kkt'] ?></td>
							<td><?= $blnan['analisis_kkt'] ?></td>
							<td><?= $blnan['rtl_kkt'] ?></td>
							<td><?= $blnan['num_kpapd'] ?></td>
							<td><?= $blnan['denum_kpapd'] ?></td>
							<td><?= $blnan['capaian_kpapd'] ?></td>
							<td><?= $blnan['analisis_kpapd'] ?></td>
							<td><?= $blnan['rtl_kpapd'] ?></td>
							<td><?= $blnan['num_kip'] ?></td>
							<td><?= $blnan['denum_kip'] ?></td>
							<td><?= $blnan['capaian_kip'] ?></td>
							<td><?= $blnan['analisis_kip'] ?></td>
							<td><?= $blnan['rtl_kip'] ?></td>
							<td><?= isset($blnan['num_wtsse']) ? $blnan['num_wtsse'] : '-'; ?></td>
							<td><?= isset($blnan['denum_wtsse']) ? $blnan['denum_wtsse'] : '-'; ?></td>
							<td><?= isset($blnan['capaian_wtsse']) ? $blnan['capaian_wtsse'] : '-'; ?></td>
							<td><?= isset($blnan['analisis_wtsse']) ? $blnan['analisis_wtsse'] : '-'; ?></td>
							<td><?= isset($blnan['rtl_wtsse']) ? $blnan['rtl_wtsse'] : '-'; ?></td>
							<td><?= $blnan['num_wtrj'] ?></td>
							<td><?= $blnan['denum_wtrj'] ?></td>
							<td><?= $blnan['capaian_wtrj'] ?></td>
							<td><?= $blnan['analisis_wtrj'] ?></td>
							<td><?= $blnan['rtl_wtrj'] ?></td>
							<td><?= isset($blnan['num_poe']) ? $blnan['num_poe'] : '-'; ?></td>
							<td><?= isset($blnan['denum_poe']) ? $blnan['denum_poe'] : '-'; ?></td>
							<td><?= isset($blnan['capaian_poe']) ? $blnan['capaian_poe'] : '-'; ?></td>
							<td><?= isset($blnan['analisis_poe']) ? $blnan['analisis_poe'] : '-'; ?></td>
							<td><?= isset($blnan['rtl_poe']) ? $blnan['rtl_poe'] : '-'; ?></td>
							<td><?= $blnan['num_kwv'] ?></td>
							<td><?= $blnan['denum_kwv'] ?></td>
							<td><?= $blnan['capaian_kwv'] ?></td>
							<td><?= $blnan['analisis_kwv'] ?></td>
							<td><?= $blnan['rtl_kwv'] ?></td>
							<td><?= $blnan['num_phkl'] ?></td>
							<td><?= $blnan['denum_phkl'] ?></td>
							<td><?= $blnan['capaian_phkl'] ?></td>
							<td><?= $blnan['analisis_phkl'] ?></td>
							<td><?= $blnan['rtl_phkl'] ?></td>
							<td><?= $blnan['num_kpfn_kpf'] ?></td>
							<td><?= $blnan['denum_kpfn_kpf'] ?></td>
							<td><?= $blnan['capaian_kpfn_kpf'] ?></td>
							<td><?= $blnan['analisis_kpfn_kpf'] ?></td>
							<td><?= $blnan['rtl_kpfn_kpf'] ?></td>
							<td><?= $blnan['num_ktcp'] ?></td>
							<td><?= $blnan['denum_ktcp'] ?></td>
							<td><?= $blnan['capaian_ktcp'] ?></td>
							<td><?= $blnan['analisis_ktcp'] ?></td>
							<td><?= $blnan['rtl_ktcp'] ?></td>
							<td><?= $blnan['num_kupr'] ?></td>
							<td><?= $blnan['denum_kupr'] ?></td>
							<td><?= $blnan['capaian_kupr'] ?></td>
							<td><?= $blnan['analisis_kupr'] ?></td>
							<td><?= $blnan['rtl_kupr'] ?></td>
							<td><?= $blnan['num_kwt'] ?></td>
							<td><?= $blnan['denum_kwt'] ?></td>
							<td><?= $blnan['capaian_kwt'] ?></td>
							<td><?= $blnan['analisis_kwt'] ?></td>
							<td><?= $blnan['rtl_kwt'] ?></td>
							<td><?= $blnan['capaian_kpk'] > 0 ? $blnan['capaian_kpk'] : ($str_bulan[$blnan['data_bulan']] == 6 || $str_bulan[$blnan['data_bulan']] == 12 ? '0' : '-'); ?></td>
							<td><?= isset($blnan['analisis_kpk']) ? $blnan['analisis_kpk'] : '-'; ?></td>
							<td><?= isset($blnan['rtl_kpk']) ? $blnan['rtl_kpk'] : '-'; ?></td>
						</tr>
					<?php endforeach ?>
				</tbody>
			</table>
			<?= $this->pagination->create_links(); ?>
		</div>

		<div class="row mb-3">
			<div class="col-md float-right">
				<button type="download" name="download" onclick="tableToExcel('table_bln', 'Rekap Bulanan')" class="btn btn-success btn-form btn-lg mt-2" id="download">Download Excel</button>
			</div>
		</div>
	</div>
</div>

<script type="text/javascript">
	var tableToExcel = (function() {
		var uri = 'data:application/vnd.ms-excel;base64,',
			template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>',
			base64 = function(s) {
				return window.btoa(unescape(encodeURIComponent(s)))
			},
			format = function(s, c) {
				return s.replace(/{(\w+)}/g, function(m, p) {
					return c[p];
				})
			}

		return function(table, name) {
			if (!table.nodeType) table = document.getElementById(table)
			var ctx = {
				worksheet: name || 'Worksheet',
				table: table.innerHTML
			}
			window.location.href = uri + base64(format(template, ctx))
		}
	})();
</script>

<script type="text/javascript">
	function hapus_rekap(id) {
		swal({
			title: "Apakah yakin ?",
			text: "Data akan dihapus",
			type: "warning",
			showCancelButton: true,
			confirmButtonClass: "btn-danger",
			confirmButtonText: "Ya, Hapus!"
		}, function() {
			$.post('<?php echo site_url('admin/hapus_rekap') ?>', {
				id: id
			}, function(data) {
				swal("Data sudah dihapus.!!");
				window.location.href = '<?php echo site_url('admin/rekap_bulanan_user') ?>';
			});
		});
	}

	<?php if ($this->session->flashdata('pesan') == "ditambah"): ?>
		swal({
			title: "Sukses",
			text: "Data berhasil ditambahkan.",
			type: "success",
			showCancelButton: false,
			confirmButtonText: "OK"
		})
	<?php endif ?>

	<?php if ($this->session->flashdata('pesan') == "diupdate"): ?>
		swal({
			title: "Sukses",
			text: "Data berhasil diperbaharui.",
			type: "success",
			showCancelButton: false,
			confirmButtonText: "OK"
		})
	<?php endif ?>

	function edit_rekap(id) {
		$.post('<?php echo site_url('admin/nilai') ?>', {
			id: id
		});
	}

	$(".confirmPopUpButton").click(function() {
		var id = $(this).attr('data-id');

		$("#confirmPopUp-" + id).modal();
	})
</script>