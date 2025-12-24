<section class="content">
	<div class="row">
		<div class="col-md-12">

			<div class="row mb-3">
				<div class="col-sm-12 text-center">
					<h3 class="mt-1 content-text">PELAKSANAAN PENGENDALIAN PENYAKIT INFEKSI DI FASILITAS PELAYANAN KESEHATAN</h3>
					<P>(IPCAF: INFECTION PREVENTION AND CONTROL ASSESSMENT FRAMEWORK AT THE FACILITY LEVEL)</P>
				</div>
			</div>
		
			<div class="box box-primary">
				<div class="box-header with-border">
					<h5 class="box-title">Data Dasar RS</h5>
					<div class="box-tools pull-right">
						<button class="btn btn-sm btn-primary" id="show-update-form" onclick="handleShowUpdateForm('show')">Update Data</button>
						<div id="on-show-update-form" style="display: none;">
							<button class="btn btn-sm btn-success" onclick="saveFormData()">Simpan</button>
							<button class="btn btn-sm btn-secondary" onclick="handleShowUpdateForm('hide')">Batal</button>
						</div>
					</div>
				</div>
				<div class="box-body" id="body-data">
					<div class="column">
						<div class="content-text">
							<h4>Kode RS</h4>
							<p><?= empty($profil_db) ? $profil_api['kode'] : $profil_db->kode_rs ?></p>
						</div>
						<div class="content-text">
							<h4>Nama RS</h4>
							<p><?= empty($profil_db) ? $profil_api['nama'] : $profil_db->nama_rs ?></p>
						</div>
						<div class="content-text">
							<h4>Tipe RS</h4>
							<p><?= empty($profil_db) ? $profil_api['kelas']  : $profil_db->tipe_rs ?></p>
						</div>
						<div class="content-text">
							<h4>No. Telp</h4>
							<p><?= empty($profil_db) ? $profil_api['telepon'] : $profil_db->telepon ?></p>
						</div>
						<div class="content-text">
							<h4>Alamat RS</h4>
							<p><?= empty($profil_db) ? $profil_api['alamat'] . "<br>" . $profil_api['kabKotaNama'] . ', ' . $profil_api['provinsiNama'] : $profil_db->alamat_rs ?></p>
						</div>
					</div>
					<div class="column">
						<div class="content-text">
							<h4>Nama Ketua PPI RS</h4>
							<p><?= empty($profil_db) ? '-' : $profil_db->ketua_ppi_rs ?></p>
						</div>
						<!-- <div class="content-text">
							<h4>Nama IPCN RS</h4>
							<p><?= empty($profil_db) ? '-' : $profil_db->ipcn_rs ?></p>
						</div> -->
						<div class="content-text">
							<h4>Jumlah Tempat Tidur</h4>
							<p><?= empty($profil_db) ? '-' : $profil_db->jumlah_bed ?></p>
						</div>
						<div class="content-text">
							<h4>Jumlah IPCN</h4>
							<p><?= empty($profil_db) ? '-' : $profil_db->jumlah_ipcn ?></p>
						</div>
						<!-- <div class="content-text">
							<h4>Capaian dari Rasio (100 bed = 1 IPCN)</h4>
							<p><?= empty($profil_db) ? '-' : $profil_db->capaian_rasio ?></p>
						</div> -->
					</div>
				</div>
				<div class="box-body" id="body-form" style="display: none;">
					<form action="<?= base_url('ipcaf/update_profil') ?>" id="form-profil" method="POST">
						<?php if (!empty($profil_db)) { ?>
							<input type="hidden" name="id" value="<?= $profil_db->id ?>">
						<?php } ?>
						<div class="row m-0 p-0">
							<div class="col-md-6 col-sm-12 pl-0">
								<div class="content-text">
									<h4>Kode RS</h4>
									<input type="text" name="kode_rs" id="kode_rs" value="<?= $profil_api['kode'] ?>" class="form-control" readonly>
								</div>
								<div class="content-text">
									<h4>Nama RS</h4>
									<input type="text" name="nama_rs" id="nama_rs" value="<?= $profil_api['nama'] ?>" class="form-control" readonly>
								</div>
								<div class="content-text">
									<h4>Tipe RS</h4>
									<input type="text" name="kelas" id="kelas" value="<?= $profil_api['kelas'] ?>" class="form-control" readonly>
								</div>
								<div class="content-text">
									<h4>No. Telp</h4>
									<input type="text" name="telepon" id="telepon" value="<?= $profil_api['telepon'] ?>" class="form-control" readonly>
								</div>
								<div class="content-text">
									<h4>Alamat RS</h4>
									<textarea name="alamat_rs" id="alamat_rs" class="form-control" readonly><?= $profil_api['alamat'] . "," . $profil_api['kabKotaNama'] . ', ' . $profil_api['provinsiNama'] ?></textarea>
								</div>
							</div>
							<div class="col-md-6 col-sm-12 pr-0">
								<div class="content-text">
									<h4>Nama Ketua PPI RS</h4>
									<input type="text" name="ketua_ppi_rs" id="ketua_ppi_rs" class="form-control" value="<?= empty($profil_db) ? '' : $profil_db->ketua_ppi_rs ?>">
								</div>
								<!-- <div class="content-text">
									<h4>Nama IPCN RS</h4>
									<input type="text" name="ipcn_rs" id="ipcn_rs" class="form-control" value="<?= empty($profil_db) ? '' : $profil_db->ipcn_rs ?>">
								</div> -->
								<div class="content-text">
									<h4>Jumlah Tempat Tidur</h4>
									<input type="number" name="jumlah_bed" id="jumlah_bed" class="form-control" value="<?= empty($profil_db) ? '0' : $profil_db->jumlah_bed ?>" onchange="calcuateRasioCapaian(this.value, 'bed')">
								</div>
								<div class="content-text">
									<h4>Jumlah IPCN</h4>
									<input type="number" name="jumlah_ipcn" id="jumlah_ipcn" class="form-control" value="<?= empty($profil_db) ? '0' : $profil_db->jumlah_ipcn ?>" onchange="calcuateRasioCapaian(this.value, 'ipcn')">
								</div>
								<!-- <div class="content-text">
									<h4>Capaian dari Rasio (100 bed = 1 IPCN)</h4>
									<input type="text" name="capaian_rasio" id="capaian_rasio" class="form-control" value="<?= empty($profil_db) ? '' : $profil_db->capaian_rasio ?>" readonly>
								</div> -->
							</div>
						</div>
					</form>
				</div>
			</div>

			<div class="box box-primary">
				<div class="box-header with-border">
					<div class="box-title">Aspek Penilaian</div>
				</div>
				<div class="box-body">
					<div class="row mb-2">
						<div class="col-md-6 col-sm-12">
							<div class="row mb-2" style="margin: 0; padding: 0;">
								<div class="col-md-6 col-sm-12" style="padding-left: 0;">
									<a href="<?= base_url('ipcaf/program_ppi') ?>" style="width: 100%;" class="btn btn-sm btn-danger">Program PPI</a>
								</div>
								<div class="col-md-6 col-sm-12" style="padding-right: 0;">
									<a href="<?= base_url('ipcaf/surveilans_hais') ?>" style="width: 100%;" class="btn btn-sm btn-danger">Surveilans HAIs</a>
								</div>
							</div>
							<div class="row" style="margin: 0; padding: 0;">
								<div class="col-md-6 col-sm-12" style="padding-left: 0;">
									<a href="<?= base_url('ipcaf/pedoman_ppi') ?>" style="width: 100%;" class="btn btn-sm btn-danger">Pedoman PPI</a>
								</div>
								<div class="col-md-6 col-sm-12" style="padding-right: 0;">
									<a href="<?= base_url('ipcaf/strategi_multimodal') ?>" style="width: 100%;" class="btn btn-sm btn-danger">Strategi Multimodal</a>
								</div>
							</div>
						</div>
						<div class="col-md-6 col-sm-12">
							<a href="<?= base_url('ipcaf/wkh') ?>" style="width: 100%; height: 100%;" class="btn btn-sm btn-danger">Workload, Kepegawaian dan Hunian Tempat Tidur</a>
						</div>
					</div>
					<div class="row mb-2">
						<div class="col-md-6 col-sm-12">
							<div class="row" style="margin: 0; padding: 0;">
								<div class="col-md-6 col-sm-12" style="padding-left: 0;">
									<a href="<?= base_url('ipcaf/diklat') ?>" style="width: 100%;" class="btn btn-sm btn-danger">Diklat</a>
								</div>
								<div class="col-md-6 col-sm-12" style="padding-right: 0;">
									<a href="<?= base_url('ipcaf/monev_dan_feedback') ?>" style="width: 100%;" class="btn btn-sm btn-danger">Monev & Feedback</a>
								</div>
							</div>
						</div>
						<div class="col-md-6 col-sm-12">
							<a href="<?= base_url('ipcaf/lingkungan') ?>" style="width: 100%;" class="btn btn-sm btn-danger">Lingkungan</a>
						</div>
					</div>
					<div class="row mb-2">
						<!-- <div class="col-md-6 col-sm-12">
							<a href="<?= base_url('ipcaf/') ?>" style="width: 100%;" class="btn btn-sm btn-success">Rekap Nilai</a>
						</div> -->
						<div class="col-md-12 col-sm-12">
							<a href="<?= base_url('ipcaf/') ?>" style="width: 100%;" class="btn btn-sm btn-success">Definisi Operasional dan Cara</a>
						</div>
					</div>
				</div>
			</div>

			<div class="box box-primary">
				<div class="box-header with-border">
					<h5 class="box-title">Form Filter Tabel dan Grafik</h5>
				</div>
				<div class="box-body">
					<form id="formFilter">
						<div class="row m-0 p-0">
							<div class="col-md-4 col-sm-12 pl-0">
								<select class="form-control" name="filter_tahun" id="filter_tahun">
									<?php foreach ($filter_opt as $opt) { ?>
										<option value="<?= $opt->tahun ?>" <?= $tahun == $opt->tahun ? 'selected': '' ?>>Tahun <?= $opt->tahun ?></option>
									<?php } ?>
								</select>
							</div>
							<div class="col-md-4 col-sm-12 pl-0">
								<select class="form-control" name="filter_semester" id="filter_semester">
									<option value="1" <?= $semester == '1' ? 'selected': '' ?>>Semester 1</option>
									<option value="2" <?= $semester == '2' ? 'selected': '' ?>>Semester 2</option>
								</select>
							</div>
							<div class="col-md-2 col-sm-12 pl-0">
								<button type="submit" id="btn_filter" style="width: inherit;" class="btn btn-primary">Filter Data</button>
							</div>
							<div class="col-md-2 col-sm-12 pl-0">
								<button type="button" id="dlt_filter" style="width: inherit;" class="btn btn-secondary">Hapus Filter</button>
							</div>
						</div>
					</form>
				</div>
			</div>
			
			<div class="row m-0 p-0">
				<div class="col-md-6 col-sm-12 pl-0">
					<div class="box box-primary">
						<div class="box-header with-border">
							<h5 class="box-title">Tabel Rekapitulasi Program</h5>
						</div>
						<div class="box-body">
							<table class="table table-bordered">
								<thead>
									<tr>
										<th class="border text-center">Aspek</th>
										<th class="border text-center">Capaian</th>
										<!-- <th class="border text-center">%</th> -->
									</tr>
								</thead>
								<tbody id="tblData">
									<?php
										$total_capaian_jwb_1 = 0;
										$total_persentase_jwb_1 = 0;
									?>
									<?php foreach($ipcaf as $data) { ?>
										<?php
											$skor = $this->Models_ipcaf->getFinalSkor($this->session->userdata('nip'), $data->no_komponen, date('Y'), $semester);

											$total_capaian_jwb_1 += (float)$skor->capaian_1;
											// $total_persentase_jwb_1 += (float)$skor->persentase_1;
										?>
										<tr>
											<td class="border text-center"><?= $data->aspek_penilaian ?></td>
											<td class="border text-center"><?= !empty($skor) ? $skor->capaian_1 : 0 ?></td>
											<!-- <td class="border text-center"><?= !empty($skor) ? $skor->persentase_1 . "%" : 0 ?></td> -->
										</tr>
									<?php } ?>
									<tr>
										<th class="border text-center">Total</th>
										<td class="border text-center"><?= $total_capaian_jwb_1 ?></td>
										<!-- <td class="border text-center"><?= $total_persentase_jwb_1 ?>%</td> -->
									</tr>
								</tbody>
							</table>
						</div>
					</div>
				</div>
				<div class="col-md-6 col-sm-12 pr-0">
					<div class="box box-primary">
						<div class="box-header with-border">
							<h5 class="box-title">Grafik Pemantauan Program</h5>
						</div>
						<div class="box-body">
							<div class="chart-area" style="height: 450px;">
								<canvas id="chart_pemantauan"></canvas>
							</div>
						</div>
					</div>
				</div>
			</div>				
		</div>
	</div>
</section>

<script>
	function handleShowUpdateForm(state) {
		if (state === 'show') {
			$("#body-form").show()
			$("#body-data").hide()
			$("#show-update-form").hide()
			$("#on-show-update-form").show()
		} else {
			$("#body-form").hide()
			$("#body-data").show()
			$("#show-update-form").show()
			$("#on-show-update-form").hide()
		}
	}

	function calcuateRasioCapaian(value, from) {
		let capaian_rasio = 0;

		if (from === 'bed') {
			capaian_rasio = value / $("#jumlah_ipcn").val()
		} else if (from === 'ipcn') {
			capaian_rasio = $("#jumlah_bed").val() / value
		}

		if (capaian_rasio != 'Infinity') {
			$("#capaian_rasio").val(capaian_rasio)
		}
	}

	function saveFormData() {
		$("#form-profil").submit();
	}
</script>

<script>
	Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
	Chart.defaults.global.defaultFontColor = '#858796';
	const label = [];
	const capaian_1 = [];

	<?php for ($i = 0; $i < count($ipcaf); $i++) { ?>
		<?php 
			$skor = $this->Models_ipcaf->getFinalSkor($this->session->userdata('nip'), $ipcaf[$i]->no_komponen, $tahun, $semester);
		?>

		label.push('<?= $ipcaf[$i]->aspek_penilaian ?>')
		capaian_1.push('<?= !empty($skor->capaian_1) ? $skor->capaian_1 : 0 ?>')
	<?php } ?>

	const data = {
		labels: label,
		datasets: [{
			label: 'Capaian',
			data: capaian_1,
			backgroundColor: 'rgba(255, 99, 132, 0.2)',
			borderColor: 'rgb(255, 99, 132)',
			borderWidth: 1
		}]
	};
	const config = {
		type: 'bar',
		data: data,
		options: {
			scales: {
				y: {
					beginAtZero: true
				}
			}
		},
	};

	var ctx = document.getElementById("chart_pemantauan");
	var pemantauanChart = new Chart(ctx, config)

	$("#formFilter").on('submit', function(e) {
		e.preventDefault()

		$.ajax({
			url: "<?= base_url('ipcaf/get_dashboard_data'); ?>",
			method: "POST",
			data: $(this).serialize(),
			dataType: 'json',
			success: function(data) {
				let trHTML = '';
				let totalCapaian = 0;
				let totalPersentase = 0;

				var labels = [];
				var capaian = [];
				
				data.forEach(function(item) {
					labels.push(item.ipcaf)
					capaian.push(item.capaian)

					trHTML += `
						<tr>
							<td class="border text-center">${item.ipcaf}</td>
							<td class="border text-center">${item.capaian}</td>
							<td class="border text-center">${item.persentase > 0 ? item.persentase + '%' : 0}</td>
						</tr>
					`

					totalPersentase = totalPersentase + parseFloat(item.persentase)
					totalCapaian = totalCapaian + parseFloat(item.capaian)
				})

				trHTML += `
					<tr>
						<th class="border text-center">Total</th>
						<td class="border text-center">${totalCapaian}</td>
						<td class="border text-center">${totalPersentase > 0 ? totalPersentase + '%' : 0}</td>
					</tr>
				`

				// Table Data
				$("#tblData").empty()
				$("#tblData").append(trHTML)
				// End of Table Data
				
				// Chart Data
				pemantauanChart.data.labels = []
				pemantauanChart.data.datasets[0].data = []

				pemantauanChart.data.labels = labels
				pemantauanChart.data.datasets[0].data = capaian
				pemantauanChart.update()
				// End of Chart Data
			}
		})
	})

	$("#dlt_filter").on("click", function() {
		$("#filter_tahun").val("<?= $tahun ?>")
		$("#filter_semester").val("<?= $semester ?>")

		$("#formFilter").submit()
	})
</script>