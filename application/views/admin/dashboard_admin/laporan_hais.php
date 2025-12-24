<?php
if (empty($this->session->userdata("nip"))):
	redirect('admin');
endif;

$databulan = $this->db->query("SELECT * FROM bulan order by id")->result_array();
$datatahun = $this->db->query("SELECT * FROM tahun")->result_array();
?>

<div class="container-fluid">
	<div class="row my-3">
		<div class="col-md float-left">
			<a>
				<h2 class=" content-text">Rekap Laporan HAIs</h2>
			</a>
		</div>
		<div class="col-md float-right">
			<form action="" method="post" accept-charset="utf-8">
				<div class="input-group">
					<select class="list-dt form-control contont-text fa-search" name="bulan" id="bulan" onkeyup="myFunction()" onchange="checkFilterBulan(this.value)">
						<option selected value="">Pilih Bulan</option>
						<?php foreach ($databulan as $bln) : ?>
							<option value="<?= $bln['bulan'] ?>" <?= $bulan == $bln['bulan'] ? 'selected' : ''; ?>><?= $bln['bulan'] ?></option>
						<?php endforeach; ?>
					</select>

					<select class="list-dt form-control mx-4 contont-text fa-search" name="tahun" id="tahun" onkeyup="myFunction()" onchange="checkFilterTahun(this.value)">
						<option selected value=''>Pilih Tahun</option>
						<?php foreach ($datatahun as $thn) : ?>
							<option value="<?= $thn['tahun'] ?>" <?= $tahun == $thn['tahun'] ? 'selected' : ''; ?>><?= $thn['tahun'] ?></option>
						<?php endforeach; ?>
					</select>

					<div class="input-group-append">
						<button class="btn btn-info" type="submit" name="filter_data"><i class="fas fa-fw fa-search"></i></button>
					</div>
				</div>
			</form>
		</div>
	</div>

	<!-- <div class="row mb-3">
		<?php
		echo '<pre>';
		print_r($this->session->userdata());
		echo '</pre>';
		?>
	</div> -->

	<div class="row mb-3">
		<div class="col-md">
			<!-- <button type="download" name="download" onclick="alert('Fitur Download Excel Laporan HAIs masih dalam tahap pengembangan.')" class="btn btn-success btn-form float-right ml-2" id="download">Download Excel</button> -->
			<button type="button" class="btn btn-success float-right downloadExcelDataOperasi"><i class="fas fa-fw fa-file-excel"></i> Download Excel Data Tindakan Operasi</button>
			<button type="button" class="btn btn-success mr-3 float-right downloadExcelDataRuangan"><i class="fas fa-fw fa-file-excel"></i> Download Excel Data Ruangan</button>
			<button type="button" class="btn btn-success mr-3 float-right downloadExcelRekapLaporan"><i class="fas fa-fw fa-file-excel"></i> Download Excel Pelaporan</button>
			<!-- <a class="btn btn-success btn-form float-right ml-2" href="<?= base_url('admin/download_excel_laporan_hais') ?>">Download Excel</a> -->
		</div>
	</div>

	<div class="row">
		<div class="col">
			<table class="table table-bordered mb-4" id="tbl_laporan_hais">
				<thead>
					<tr align="center">
						<th class="align-middle border-right border-left">No</th>
						<th class="align-middle border-right">Kode RS</th>
						<th class="align-middle border-right">Nama RS</th>
						<th class="align-middle border-right">Periode Laporan</th>
						<!-- <th class="align-middle border-right">Akreditasi</th>
						<th class="align-middle border-right">Jumlah TT</th> -->
						<th class="align-middle border-right">Data Ruangan</th>
						<th class="align-middle border-right">Data SSI</th>
					</tr>
				</thead>
				<tbody>
					<?php $x = 1; ?>
					<?php foreach ($data_rs as $data): ?>
						<tr align="center">
							<td><?= $x++ ?></td>
							<td><?= $data->Propinsi ?></td>
							<td><?= $data->RUMAH_SAKIT ?></td>

							<?php $data_laporan = $this->models_hais->getLaporanAdmin($data->Propinsi, $bulan, $tahun); ?>
							<?php if (!empty($data_laporan)): ?>
								<?php $data_laporan = $data_laporan[0]; ?>
								<td><?= $data_laporan->periode ?></td>
								<!-- <td><?= $data_laporan->akreditasi ?></td>
								<td><?= $data_laporan->jumlah_tt ?></td> -->
								<td><button type="button" class="btn btn-sm btn-secondary dataRuangan" data-id="<?= $data_laporan->id ?>" data-periode="<?= $data_laporan->periode ?>"><i class="fas fa-fw fa-eye"></i> Detail Data Ruangan</button></td>
								<td><button type="button" class="btn btn-sm btn-secondary dataSSI" data-id="<?= $data_laporan->id ?>" data-periode="<?= $data_laporan->periode ?>"><i class="fas fa-fw fa-eye"></i> Detail Data SSI</button></td>
							<?php else: ?>
								<td>-</td>
								<td>-</td>
								<td>-</td>
								<!-- <td>-</td>
								<td>-</td> -->
								<!-- <td colspan="5">Belum ada Laporan HAIs yang diinput.</td> -->
							<?php endif; ?>
						</tr>
					<?php endforeach; ?>
				</tbody>
			</table>

			<?= $this->pagination->create_links(); ?>
		</div>
	</div>

	<div class="modal fade" id="downloadExcelRekapLaporan" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLongTitle">Download Excel Rekap Laporan</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>

				<div class="modal-body">
					<form action="<?= site_url('hais/download_rekap_laporan_admin') ?>" method="post" accept-charset="utf-8">
						<input type="hidden" name="filter_prov_nama" id="filter_prov_nama">
						<div class="form-group">
							<div class="row m-0 p-0">
								<div class="col-md-4 col-sm-12">
									<label for="filter_prov">Provinsi</label>
								</div>
								<div class="col-md-8 col-sm-12">
									<select name="filter_prov" id="filter_prov" class="form-control form-select" onchange="checkNamaProv()">
										<?php if ($this->session->userdata('jenis') == 'admin') { ?>
											<option value="-">Semua Provinsi</option>
											<?php foreach ($provinsi as $p): ?>
												<option value="<?= $p->kode_provinsi ?>"><?= $p->nama_provinsi ?></option>
											<?php endforeach; ?>
										<?php } else if ($this->session->userdata('jenis') == 'dinkes prov') { ?>
											<option>Pilih Provinsi</option>
											<?php foreach ($provinsi as $p): ?>
												<option value="<?= $p->kode_provinsi ?>" <?= $this->session->userdata('user') . 'prop' == $p->kode_provinsi ? '' : 'disabled' ?>><?= $p->nama_provinsi ?></option>
											<?php endforeach; ?>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="row m-0 p-0">
								<div class="col-md-12 mt-3">
									<label for="filter_periode">Periode Laporan</label>
								</div>
								<!-- <div class="col-md-4 col-sm-12">
									<label for="filter_bulan">Pilih Bulan</label>
								</div> -->
								<div class="col-md-6 col-sm-12">
									<select name="filter_bulan" id="filter_bulan" class="form-control form-select">
										<?php foreach ($databulan as $p): ?>
											<option value="<?= $p['bulan'] ?>" <?= $bulan == $p['bulan'] ? 'selected' : ''; ?>><?= $p["bulan"] ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<!-- <div class="col-md-4 col-sm-12">
									<label for="filter_tahun">Pilih Tahun</label>
								</div> -->
								<div class="col-md-6 col-sm-12">
									<select name="filter_tahun" id="filter_tahun" class="form-control form-select">
										<?php foreach ($datatahun as $p): ?>
											<option value="<?= $p['tahun'] ?>" <?= $tahun == $p['tahun'] ? 'selected' : ''; ?>><?= $p["tahun"] ?></option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
						</div>
						<button class="btn btn-success btn-form float-right ml-2" type="submit" name="filter_data">Download</button>
					</form>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="downloadExcelDataRuangan" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLongTitle">Download Excel Data Ruangan</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>

				<div class="modal-body">
					<form action="<?= site_url('hais/download_data_ruangan_admin') ?>" method="post" accept-charset="utf-8">
						<div class="form-group">
							<div class="row m-0 p-0">
								<div class="col-md-4 col-sm-12">
									<label for="filter_prov">Provinsi</label>
								</div>
								<div class="col-md-8 col-sm-12">
									<select name="filter_prov" id="filter_prov" class="form-control form-select" onchange="checkNamaProv()">
										<?php if ($this->session->userdata('jenis') == 'admin') { ?>
											<option value="-">Semua Provinsi</option>
											<?php foreach ($provinsi as $p): ?>
												<option value="<?= $p->kode_provinsi ?>"><?= $p->nama_provinsi ?></option>
											<?php endforeach; ?>
										<?php } else if ($this->session->userdata('jenis') == 'dinkes prov') { ?>
											<option>Pilih Provinsi</option>
											<?php foreach ($provinsi as $p): ?>
												<option value="<?= $p->kode_provinsi ?>" <?= $this->session->userdata('user') . 'prop' == $p->kode_provinsi ? '' : 'disabled' ?>><?= $p->nama_provinsi ?></option>
											<?php endforeach; ?>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="row m-0 p-0">
								<div class="col-md-12 mt-3">
									<label for="filter_periode">Periode Laporan</label>
								</div>
								<div class="col-md-6 col-sm-12">
									<select name="filter_bulan" id="filter_bulan" class="form-control form-select">
										<?php foreach ($databulan as $p): ?>
											<option value="<?= $p['bulan'] ?>" <?= $bulan == $p['bulan'] ? 'selected' : ''; ?>><?= $p["bulan"] ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="col-md-6 col-sm-12">
									<select name="filter_tahun" id="filter_tahun" class="form-control form-select">
										<?php foreach ($datatahun as $p): ?>
											<option value="<?= $p['tahun'] ?>" <?= $tahun == $p['tahun'] ? 'selected' : ''; ?>><?= $p["tahun"] ?></option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
						</div>
						<button class="btn btn-success btn-form float-right ml-2" type="submit" name="filter_data">Download</button>
					</form>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="downloadExcelDataOperasi" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLongTitle">Download Excel Data Tindakan Operasi</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>

				<div class="modal-body">
					<form action="<?= site_url('hais/download_data_operasi_admin') ?>" method="post" accept-charset="utf-8">
						<div class="form-group">
							<div class="row m-0 p-0">
								<div class="col-md-4 col-sm-12">
									<label for="filter_prov">Provinsi</label>
								</div>
								<div class="col-md-8 col-sm-12">
									<select name="filter_prov" id="filter_prov" class="form-control form-select" onchange="checkNamaProv()">
										<?php if ($this->session->userdata('jenis') == 'admin') { ?>
											<option value="-">Semua Provinsi</option>
											<?php foreach ($provinsi as $p): ?>
												<option value="<?= $p->kode_provinsi ?>"><?= $p->nama_provinsi ?></option>
											<?php endforeach; ?>
										<?php } else if ($this->session->userdata('jenis') == 'dinkes prov') { ?>
											<option>Pilih Provinsi</option>
											<?php foreach ($provinsi as $p): ?>
												<option value="<?= $p->kode_provinsi ?>" <?= $this->session->userdata('user') . 'prop' == $p->kode_provinsi ? '' : 'disabled' ?>><?= $p->nama_provinsi ?></option>
											<?php endforeach; ?>
										<?php } ?>
									</select>
								</div>
							</div>
							<div class="row m-0 p-0">
								<div class="col-md-12 mt-3">
									<label for="filter_periode">Periode Laporan</label>
								</div>
								<div class="col-md-6 col-sm-12">
									<select name="filter_bulan" id="filter_bulan" class="form-control form-select">
										<?php foreach ($databulan as $p): ?>
											<option value="<?= $p['bulan'] ?>" <?= $bulan == $p['bulan'] ? 'selected' : ''; ?>><?= $p["bulan"] ?></option>
										<?php endforeach; ?>
									</select>
								</div>
								<div class="col-md-6 col-sm-12">
									<select name="filter_tahun" id="filter_tahun" class="form-control form-select">
										<?php foreach ($datatahun as $p): ?>
											<option value="<?= $p['tahun'] ?>" <?= $tahun == $p['tahun'] ? 'selected' : ''; ?>><?= $p["tahun"] ?></option>
										<?php endforeach; ?>
									</select>
								</div>
							</div>
						</div>
						<button class="btn btn-success btn-form float-right ml-2" type="submit" name="filter_data">Download</button>
					</form>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="detailDataSSI" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLongTitle">Detail Data Tindakan Operasi RS - Periode <span id="periodeLaporanSSI"></span></h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>

				<div class="modal-body">
					<table class="table table-bordered table-hover">
						<thead>
							<tr class="text-center">
								<th class="align-middle border-right border-left" rowspan="2">Jenis Tindakan Operasi di RS</th>
								<th class="align-middle border-right" colspan="3">SSI</th>
							</tr>
							<tr class="text-center">
								<th class="align-middle border-right">Jumlah Kasus</th>
								<th class="align-middle border-right">Jumlah Tindakan Operasi</th>
								<th class="align-middle border-right">Insiden (%)</th>
							</tr>
						</thead>
						<tbody id="tbodySSI">
							<tr class="text-center">
								<td class="align-middle border-right border-left" colspan="4">Sedang mengambil data...</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>

	<div class="modal fade" id="detailDataRuangan" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-dialog-centered modal-xl" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLongTitle">Detail Data Ruangan - Periode <span id="periodeLaporan"></span></h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>

				<div class="modal-body">
					<table class="table table-bordered table-hover">
						<thead>
							<tr class="text-center">
								<th class="align-middle border-right border-left" rowspan="2">Ruang</th>
								<th class="align-middle border-right" colspan="3">CAUTI</th>
								<th class="align-middle border-right" colspan="3">VAP</th>
								<th class="align-middle border-right" colspan="3">CLABSI</th>
							</tr>
							<tr class="text-center">
								<th class="align-middle border-right">Jumlah Kasus</th>
								<th class="align-middle border-right">Jumlah lama hari pemakaian kateter urin menetap</th>
								<th class="align-middle border-right">Insiden</th>
								<th class="align-middle border-right">Jumlah Kasus</th>
								<th class="align-middle border-right">Jumlah lama hari pemakaian ventilator</th>
								<th class="align-middle border-right">Insiden</th>
								<th class="align-middle border-right">Jumlah Kasus</th>
								<th class="align-middle border-right">Jumlah lama hari pemakaian kateter vena sentral</th>
								<th class="align-middle border-right">Insiden</th>
							</tr>
						</thead>
						<tbody id="tbodyRuangan">
							<tr class="text-center">
								<td class="align-middle border-right border-left" colspan="10">Sedang mengambil data...</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
</div>
</div>

<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
<script>
	$(document).ready(function() {
		var dataTable = $('#tbl_laporan_hais').DataTable({
			order: [
				[3, 'desc']
			],
			language: {
				"lengthMenu": "Tampilkan _MENU_ data",
				"search": "",
				"searchPlaceholder": "Cari data...",
				"zeroRecords": "Belum ada Data Rekap yang terdaftar.",
				"info": "Menampilkan _START_ s/d _END_ dari _TOTAL_ data",
				"infoEmpty": "Tidak ada data yang ditemukan.",
				"infoFiltered": "(di filter dari _MAX_ total data)",
				"processing": "Sedang mengambil data...",
				"paginate": {
					"sPrevious": "<<",
					"sNext": ">>"
				}
			},
			columnDefs: [{
				targets: [0],
				orderable: false
			}],
			searching: false,
			scrollY: 600,
			iDisplayLength: 100000,
			lengthMenu: [
				[10, 25, 50, 100, 100000],
				[10, 25, 50, 100, "All"]
			],
			scrollX: true,
			scrollXInner: "100%",
			scrollCollapse: true,
			"paging": false,
			"bLengthChange": false
		});
	})
</script>
<script type="text/javascript">
	function checkFilterBulan(value) {
		$("#filter_bulan").val(value)
	}

	function checkFilterTahun(value) {
		$("#filter_tahun").val(value)
	}

	function checkNamaProv(value) {
		let namaProp = $("#filter_prov option:selected").text()

		$("#filter_prov_nama").val(namaProp)
	}

	$(".dataSSI").click(function() {
		var id = $(this).attr('data-id');
		var periode = $(this).attr('data-periode');

		$('#periodeLaporanSSI').text(periode)

		$.post('<?php echo site_url('admin/get_detail_laporan_hais') ?>', {
			idData: id,
			tabel: 'ssi'
		}, function(data) {
			const datas = JSON.parse(data);
			const dataApendektomi = datas.data_apendektomi;
			const dataCabg = datas.data_cabg;
			const dataHerniotomi = datas.data_herniotomi;
			const dataKatarak = datas.data_katarak;
			const dataOrthopedi = datas.data_orthopedi;
			const dataSeksioSesaria = datas.data_seksio_sesaria;
			const dataTjp = datas.data_tjp;
			let tbodyHTML = '';

			if (data) {
				if (dataOrthopedi != 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Bedah Orthopedi (ORIF atau Total Hip Replacement)</th>
							<td class="align-middle border-right">${dataOrthopedi.kasus_ssi}</td>
							<td class="align-middle border-right">${dataOrthopedi.tidak_operasi}</td>
							<td class="align-middle border-right">${dataOrthopedi.insiden_ssi == 0.00 ? 0 : dataOrthopedi.insiden_ssi} %</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Bedah Orthopedi (ORIF atau Total Hip Replacement)</th>
							<td class="align-middle border-right border-left" colspan="3">N/A</td>
						</tr>
					`;
				}

				if (dataSeksioSesaria != 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Seksio Sesaria</th>
							<td class="align-middle border-right">${dataSeksioSesaria.kasus_ssi}</td>
							<td class="align-middle border-right">${dataSeksioSesaria.tidak_operasi}</td>
							<td class="align-middle border-right">${dataSeksioSesaria.insiden_ssi == 0.00 ? 0 : dataSeksioSesaria.insiden_ssi} %</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Seksio Sesaria</th>
							<td class="align-middle border-right border-left" colspan="3">N/A</td>
						</tr>
					`;
				}

				if (dataApendektomi != 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Apendektomi</th>
							<td class="align-middle border-right">${dataApendektomi.kasus_ssi}</td>
							<td class="align-middle border-right">${dataApendektomi.tidak_operasi}</td>
							<td class="align-middle border-right">${dataApendektomi.insiden_ssi == 0.00 ? 0 : dataApendektomi.insiden_ssi} %</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Apendektomi</th>
							<td class="align-middle border-right border-left" colspan="3">N/A</td>
						</tr>
					`;
				}

				if (dataHerniotomi != 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Herniotomi</th>
							<td class="align-middle border-right">${dataHerniotomi.kasus_ssi}</td>
							<td class="align-middle border-right">${dataHerniotomi.tidak_operasi}</td>
							<td class="align-middle border-right">${dataHerniotomi.insiden_ssi == 0.00 ? 0 : dataHerniotomi.insiden_ssi} %</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Herniotomi</th>
							<td class="align-middle border-right border-left" colspan="3">N/A</td>
						</tr>
					`;
				}

				if (dataKatarak != 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Katarak</th>
							<td class="align-middle border-right">${dataKatarak.kasus_ssi}</td>
							<td class="align-middle border-right">${dataKatarak.tidak_operasi}</td>
							<td class="align-middle border-right">${dataKatarak.insiden_ssi == 0.00 ? 0 : dataKatarak.insiden_ssi} %</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Katarak</th>
							<td class="align-middle border-right border-left" colspan="3">N/A</td>
						</tr>
					`;
				}

				if (dataCabg != 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">CABG</th>
							<td class="align-middle border-right">${dataCabg.kasus_ssi}</td>
							<td class="align-middle border-right">${dataCabg.tidak_operasi}</td>
							<td class="align-middle border-right">${dataCabg.insiden_ssi == 0.00 ? 0 : dataCabg.insiden_ssi} %</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">CABG</th>
							<td class="align-middle border-right border-left" colspan="3">N/A</td>
						</tr>
					`;
				}

				if (dataTjp != 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Tumor Jinak Payudara</th>
							<td class="align-middle border-right">${dataTjp.kasus_ssi}</td>
							<td class="align-middle border-right">${dataTjp.tidak_operasi}</td>
							<td class="align-middle border-right">${dataTjp.insiden_ssi == 0.00 ? 0 : dataTjp.insiden_ssi} %</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Tumor Jinak Payudara</th>
							<td class="align-middle border-right border-left" colspan="3">N/A</td>
						</tr>
					`;
				}

				setTimeout(function() {
					$('#tbodySSI').empty();
					$('#tbodySSI').html(tbodyHTML);
				}, 2500)
			} else {
				setTimeout(function() {
					tbodyHTML += '<tr class="text-center"><td class="align-middle border-right border-left" colspan="10">Maaf, terjadi kesalahan dalam pengambilan data.</td></tr>'
					$('#tbodySSI').empty();
					$('#tbodySSI').html(tbodyHTML);
				}, 2500)
			}
		});

		$("#detailDataSSI").modal();
	})

	$(".dataRuangan").click(function() {
		var id = $(this).attr('data-id');
		var periode = $(this).attr('data-periode');

		$('#periodeLaporan').text(periode)

		$.post('<?php echo site_url('admin/get_detail_laporan_hais') ?>', {
			idData: id,
			tabel: 'ruangan'
		}, function(data) {
			const datas = JSON.parse(data);
			const dataIcu = datas.data_icu;
			const dataHcu = datas.data_hcu;
			const dataNicu = datas.data_nicu;
			const dataPicu = datas.data_picu;
			let tbodyHTML = '';

			if (data) {
				if (dataIcu == 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">ICU</th>
							<td class="align-middle border-right" colspan="9">N/A</td>
						</tr>
					`
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">ICU</th>
							<td class="align-middle border-right">${dataIcu.kasus_cauti}</td>
							<td class="align-middle border-right">${dataIcu.pemakaian_cauti}</td>
							<td class="align-middle border-right">${dataIcu.insiden_cauti == 0.00 ? 0 : dataIcu.insiden_cauti} %</td>
							<td class="align-middle border-right">${dataIcu.kasus_vap}</td>
							<td class="align-middle border-right">${dataIcu.pemakaian_vap}</td>
							<td class="align-middle border-right">${dataIcu.insiden_vap == 0.00 ? 0 : dataIcu.insiden_vap} %</td>
							<td class="align-middle border-right">${dataIcu.kasus_clabsi}</td>
							<td class="align-middle border-right">${dataIcu.pemakaian_clabsi}</td>
							<td class="align-middle border-right">${dataIcu.insiden_clabsi == 0.00 ? 0 : dataIcu.insiden_clabsi} %</td>
						</tr>
					`
				}

				if (dataHcu == 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">HCU</th>
							<td class="align-middle border-right" colspan="9">N/A</td>
						</tr>
					`
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">HCU</th>
							<td class="align-middle border-right">${dataHcu.kasus_cauti}</td>
							<td class="align-middle border-right">${dataHcu.pemakaian_cauti}</td>
							<td class="align-middle border-right">${dataHcu.insiden_cauti == 0.00 ? 0 : dataHcu.insiden_cauti} %</td>
							<td class="align-middle border-right">${dataHcu.kasus_vap}</td>
							<td class="align-middle border-right">${dataHcu.pemakaian_vap}</td>
							<td class="align-middle border-right">${dataHcu.insiden_vap == 0.00 ? 0 : dataHcu.insiden_vap} %</td>
							<td class="align-middle border-right">${dataHcu.kasus_clabsi}</td>
							<td class="align-middle border-right">${dataHcu.pemakaian_clabsi}</td>
							<td class="align-middle border-right">${dataHcu.insiden_clabsi == 0.00 ? 0 : dataHcu.insiden_clabsi} %</td>
						</tr>
					`
				}

				if (dataNicu == 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">NICU</th>
							<td class="align-middle border-right" colspan="9">N/A</td>
						</tr>
					`
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">NICU</th>
							<td class="align-middle border-right">${dataNicu.kasus_cauti}</td>
							<td class="align-middle border-right">${dataNicu.pemakaian_cauti}</td>
							<td class="align-middle border-right">${dataNicu.insiden_cauti == 0.00 ? 0 : dataNicu.insiden_cauti} %</td>
							<td class="align-middle border-right">${dataNicu.kasus_vap}</td>
							<td class="align-middle border-right">${dataNicu.pemakaian_vap}</td>
							<td class="align-middle border-right">${dataNicu.insiden_vap == 0.00 ? 0 : dataNicu.insiden_vap} %</td>
							<td class="align-middle border-right">${dataNicu.kasus_clabsi}</td>
							<td class="align-middle border-right">${dataNicu.pemakaian_clabsi}</td>
							<td class="align-middle border-right">${dataNicu.insiden_clabsi == 0.00 ? 0 : dataNicu.insiden_clabsi} %</td>
						</tr>
					`
				}

				if (dataPicu == 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">PICU</th>
							<td class="align-middle border-right" colspan="9">N/A</td>
						</tr>
					`
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">PICU</th>
							<td class="align-middle border-right">${dataPicu.kasus_cauti}</td>
							<td class="align-middle border-right">${dataPicu.pemakaian_cauti}</td>
							<td class="align-middle border-right">${dataPicu.insiden_cauti == 0.00 ? 0 : dataPicu.insiden_cauti} %</td>
							<td class="align-middle border-right">${dataPicu.kasus_vap}</td>
							<td class="align-middle border-right">${dataPicu.pemakaian_vap}</td>
							<td class="align-middle border-right">${dataPicu.insiden_vap == 0.00 ? 0 : dataPicu.insiden_vap} %</td>
							<td class="align-middle border-right">${dataPicu.kasus_clabsi}</td>
							<td class="align-middle border-right">${dataPicu.pemakaian_clabsi}</td>
							<td class="align-middle border-right">${dataPicu.insiden_clabsi == 0.00 ? 0 : dataPicu.insiden_clabsi} %</td>
						</tr>
					`
				}

				setTimeout(function() {
					$('#tbodyRuangan').empty();
					$('#tbodyRuangan').html(tbodyHTML);
				}, 2500)
			} else {
				setTimeout(function() {
					tbodyHTML += '<tr class="text-center"><td class="align-middle border-right border-left" colspan="10">Maaf, terjadi kesalahan dalam pengambilan data.</td></tr>'
					$('#tbodyRuangan').empty();
					$('#tbodyRuangan').html(tbodyHTML);
				}, 2500)
			}
		});

		$("#detailDataRuangan").modal();
	})

	$(".downloadExcelRekapLaporan").click(function() {
		$("#downloadExcelRekapLaporan").modal();
	})

	$("#downloadExcelRekapLaporan").on("hidden.bs.modal", function() {
		$("#filter_prov").val("-")
		$("#filter_prov_nama").val("-")
	});

	$(".downloadExcelDataRuangan").click(function() {
		$("#downloadExcelDataRuangan").modal();
	})

	$("#downloadExcelDataRuangan").on("hidden.bs.modal", function() {
		$("#filter_prov").val("-")
	});

	$(".downloadExcelDataOperasi").click(function() {
		$("#downloadExcelDataOperasi").modal();
	})

	$("#downloadExcelDataOperasi").on("hidden.bs.modal", function() {
		$("#filter_prov").val("-")
	});

	$("#detailDataRuangan").on("hidden.bs.modal", function() {
		$('#periodeLaporan').text('')
		var tbodyHTML = '<tr class="text-center"><td class="align-middle border-right border-left" colspan="10">Sedang mengambil data...</td></tr>'
		$('#tbodyRuangan').empty();
		$('#tbodyRuangan').html(tbodyHTML);
	});

	$("#detailDataSSI").on("hidden.bs.modal", function() {
		$('#periodeLaporanSSI').text('')
		var tbodyHTML = '<tr class="text-center"><td class="align-middle border-right border-left" colspan="10">Sedang mengambil data...</td></tr>'
		$('#tbodySSI').empty();
		$('#tbodySSI').html(tbodyHTML);
	});
</script>