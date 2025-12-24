<?php if (empty($this->session->userdata("nip"))) redirect('admin'); ?>

<div class="container-fluid">
	<div class="row mb-3">
		<div class="col-md-4 col-sm-12 float-left">
			<a>
				<h2 class="mt-4 content-text">Rekap Tahunan INM</h2>
			</a>
		</div>
		<div class="col-md-8 col-sm-12 float-right">
			<form id="form-filter">
				<div class="input-group mt-4">
					<select class="list-dt form-control mr-4 contont-text fa-search" name="tahun" id="tahun">
						<option selected value=''>Pilih Tahun</option>
						<?php foreach ($datatahun as $thn) : ?>
							<option value="<?= $thn['tahun'] ?>" <?= $tahun == $thn['tahun'] ? 'selected' : ''; ?>><?= $thn['tahun'] ?></option>
						<?php endforeach; ?>
					</select>

					<input type="text" class="form-control mr-4" placeholder="Cari Berdasarkan Kode RS / Nama RS / Provinsi / Kab-Kota..." name="keyword" id="keyword" autocomplete="off" style="width:40%;">

					<div class="input-group-append" style="width:10%;">
						<button class="btn btn-info" type="button" id="btn-filter"><i class="fas fa-fw fa-search"></i></button>
						<button type="button" class="btn btn-secondary" id="btn-reset"><i class="fas fa-recycle"></i></button>
					</div>
				</div>
			</form>
		</div>
	</div>

	<table class="table table-striped mb-3 table-bordered display" id="table_thn_admin" width="100%">
		<thead>
			<tr class="text-center">
				<th class="align-middle" rowspan="2">No</th>
				<th class="align-middle" rowspan="2">Kode RS</th>
				<th class="align-middle" rowspan="2">Nama RS</th>
				<th class="align-middle" rowspan="2">Alamat</th>
				<th class="align-middle" rowspan="2">Kab/Kota</th>
				<th class="align-middle" rowspan="2">Provinsi</th>
				<th class="align-middle" rowspan="2">Kelas</th>
				<th class="align-middle" rowspan="2">Jenis</th>
				<th class="align-middle" rowspan="2">Penyelenggara</th>
				<th class="align-middle" rowspan="2">Telepon</th>
				<th class="align-middle" rowspan="2">Tahun</th>
				<th class="align-middle text-center" colspan="13">Kepatuhan Kebersihan Tangan (>=85%)</th>
				<th class="align-middle text-center" colspan="13">Kepatuhan penggunaan Alat Pelindung Diri (100%)</th>
				<th class="align-middle text-center" colspan="13">Kepatuhan identifikasi pasien (100%)</th>
				<th class="align-middle text-center" colspan="13"> Waktu tanggap seksio sesarea emergensi (>=80%)</th>
				<th class="align-middle text-center" colspan="13">Waktu tunggu rawat jalan(>=80%)</th>
				<th class="align-middle text-center" colspan="13">Penundaan operasi elektif (<5%)< /th>
				<th class="align-middle text-center" colspan="13">Kepatuhan waktu visite dokter (>=80%)</th>
				<th class="align-middle text-center" colspan="13">Pelaporan hasil kritis laboratorium (100%)</th>
				<th class="align-middle text-center" colspan="13">Kepatuhan penggunaan Formularium Nasional/Formularium RS (>=80%)</th>
				<th class="align-middle text-center" colspan="13">Kepatuhan terhadap clinical pathway (>=80%)</th>
				<th class="align-middle text-center" colspan="13">Kepatuhan upaya pencegahan risiko pasien jatuh (100%)</th>
				<th class="align-middle text-center" colspan="13">Kecepatan waktu tanggap terhadap Komplain (>=80%)</th>
				<th class="align-middle text-center" colspan="13">Kepuasan pasien (>76.61%)</th>
			</tr>
			<tr class="text-center">
				<th class="align-middle">Jan</th>
				<th class="align-middle">Feb</th>
				<th class="align-middle">Mar</th>
				<th class="align-middle">Apr</th>
				<th class="align-middle">Mei</th>
				<th class="align-middle">Jun</th>
				<th class="align-middle">Jul</th>
				<th class="align-middle">Agt</th>
				<th class="align-middle">Sep</th>
				<th class="align-middle">Okt</th>
				<th class="align-middle">Nov</th>
				<th class="align-middle">Des</th>
				<th class="align-middle">Tahunan</th>

				<th class="align-middle">Jan</th>
				<th class="align-middle">Feb</th>
				<th class="align-middle">Mar</th>
				<th class="align-middle">Apr</th>
				<th class="align-middle">Mei</th>
				<th class="align-middle">Jun</th>
				<th class="align-middle">Jul</th>
				<th class="align-middle">Agt</th>
				<th class="align-middle">Sep</th>
				<th class="align-middle">Okt</th>
				<th class="align-middle">Nov</th>
				<th class="align-middle">Des</th>
				<th class="align-middle">Tahunan</th>

				<th class="align-middle">Jan</th>
				<th class="align-middle">Feb</th>
				<th class="align-middle">Mar</th>
				<th class="align-middle">Apr</th>
				<th class="align-middle">Mei</th>
				<th class="align-middle">Jun</th>
				<th class="align-middle">Jul</th>
				<th class="align-middle">Agt</th>
				<th class="align-middle">Sep</th>
				<th class="align-middle">Okt</th>
				<th class="align-middle">Nov</th>
				<th class="align-middle">Des</th>
				<th class="align-middle">Tahunan</th>

				<th class="align-middle">Jan</th>
				<th class="align-middle">Feb</th>
				<th class="align-middle">Mar</th>
				<th class="align-middle">Apr</th>
				<th class="align-middle">Mei</th>
				<th class="align-middle">Jun</th>
				<th class="align-middle">Jul</th>
				<th class="align-middle">Agt</th>
				<th class="align-middle">Sep</th>
				<th class="align-middle">Okt</th>
				<th class="align-middle">Nov</th>
				<th class="align-middle">Des</th>
				<th class="align-middle">Tahunan</th>

				<th class="align-middle">Jan</th>
				<th class="align-middle">Feb</th>
				<th class="align-middle">Mar</th>
				<th class="align-middle">Apr</th>
				<th class="align-middle">Mei</th>
				<th class="align-middle">Jun</th>
				<th class="align-middle">Jul</th>
				<th class="align-middle">Agt</th>
				<th class="align-middle">Sep</th>
				<th class="align-middle">Okt</th>
				<th class="align-middle">Nov</th>
				<th class="align-middle">Des</th>
				<th class="align-middle">Tahunan</th>

				<th class="align-middle">Jan</th>
				<th class="align-middle">Feb</th>
				<th class="align-middle">Mar</th>
				<th class="align-middle">Apr</th>
				<th class="align-middle">Mei</th>
				<th class="align-middle">Jun</th>
				<th class="align-middle">Jul</th>
				<th class="align-middle">Agt</th>
				<th class="align-middle">Sep</th>
				<th class="align-middle">Okt</th>
				<th class="align-middle">Nov</th>
				<th class="align-middle">Des</th>
				<th class="align-middle">Tahunan</th>

				<th class="align-middle">Jan</th>
				<th class="align-middle">Feb</th>
				<th class="align-middle">Mar</th>
				<th class="align-middle">Apr</th>
				<th class="align-middle">Mei</th>
				<th class="align-middle">Jun</th>
				<th class="align-middle">Jul</th>
				<th class="align-middle">Agt</th>
				<th class="align-middle">Sep</th>
				<th class="align-middle">Okt</th>
				<th class="align-middle">Nov</th>
				<th class="align-middle">Des</th>
				<th class="align-middle">Tahunan</th>

				<th class="align-middle">Jan</th>
				<th class="align-middle">Feb</th>
				<th class="align-middle">Mar</th>
				<th class="align-middle">Apr</th>
				<th class="align-middle">Mei</th>
				<th class="align-middle">Jun</th>
				<th class="align-middle">Jul</th>
				<th class="align-middle">Agt</th>
				<th class="align-middle">Sep</th>
				<th class="align-middle">Okt</th>
				<th class="align-middle">Nov</th>
				<th class="align-middle">Des</th>
				<th class="align-middle">Tahunan</th>

				<th class="align-middle">Jan</th>
				<th class="align-middle">Feb</th>
				<th class="align-middle">Mar</th>
				<th class="align-middle">Apr</th>
				<th class="align-middle">Mei</th>
				<th class="align-middle">Jun</th>
				<th class="align-middle">Jul</th>
				<th class="align-middle">Agt</th>
				<th class="align-middle">Sep</th>
				<th class="align-middle">Okt</th>
				<th class="align-middle">Nov</th>
				<th class="align-middle">Des</th>
				<th class="align-middle">Tahunan</th>

				<th class="align-middle">Jan</th>
				<th class="align-middle">Feb</th>
				<th class="align-middle">Mar</th>
				<th class="align-middle">Apr</th>
				<th class="align-middle">Mei</th>
				<th class="align-middle">Jun</th>
				<th class="align-middle">Jul</th>
				<th class="align-middle">Agt</th>
				<th class="align-middle">Sep</th>
				<th class="align-middle">Okt</th>
				<th class="align-middle">Nov</th>
				<th class="align-middle">Des</th>
				<th class="align-middle">Tahunan</th>

				<th class="align-middle">Jan</th>
				<th class="align-middle">Feb</th>
				<th class="align-middle">Mar</th>
				<th class="align-middle">Apr</th>
				<th class="align-middle">Mei</th>
				<th class="align-middle">Jun</th>
				<th class="align-middle">Jul</th>
				<th class="align-middle">Agt</th>
				<th class="align-middle">Sep</th>
				<th class="align-middle">Okt</th>
				<th class="align-middle">Nov</th>
				<th class="align-middle">Des</th>
				<th class="align-middle">Tahunan</th>

				<th class="align-middle">Jan</th>
				<th class="align-middle">Feb</th>
				<th class="align-middle">Mar</th>
				<th class="align-middle">Apr</th>
				<th class="align-middle">Mei</th>
				<th class="align-middle">Jun</th>
				<th class="align-middle">Jul</th>
				<th class="align-middle">Agt</th>
				<th class="align-middle">Sep</th>
				<th class="align-middle">Okt</th>
				<th class="align-middle">Nov</th>
				<th class="align-middle">Des</th>
				<th class="align-middle">Tahunan</th>

				<th class="align-middle">Jan</th>
				<th class="align-middle">Feb</th>
				<th class="align-middle">Mar</th>
				<th class="align-middle">Apr</th>
				<th class="align-middle">Mei</th>
				<th class="align-middle">Jun</th>
				<th class="align-middle">Jul</th>
				<th class="align-middle">Agt</th>
				<th class="align-middle">Sep</th>
				<th class="align-middle">Okt</th>
				<th class="align-middle">Nov</th>
				<th class="align-middle">Des</th>
				<th class="align-middle">Tahunan</th>

			</tr>
			<thead>
	</table>

	<div class="row mb-3">
		<div class="col-md float-right">
			<button type="download" name="download" onclick="tableToExcel('table_thn_admin', 'Rekap tahunan')" class="btn btn-success btn-form btn-lg mt-2" id="download">Download Excel</button>
		</div>
	</div>
</div>

<script>
	$(document).ready(function() {
		var dataTable = $('#table_thn_admin').DataTable({
			order: [],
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
			processing: true,
			serverSide: true,
			stateSave: true,
			deferRender: true,
			searching: false,
			scrollY: 600,
			scrollX: true,
			scrollXInner: "100%",
			scrollCollapse: true,
			"bLengthChange": false,
			ajax: {
				url: "<?= site_url('admin/ajax_rekap_tahunan') ?>",
				type: "POST",
				data: function(data) {
					data.tahun = $('#tahun').val()
					data.keyword = $('#keyword').val()
				},
				error: function(xhr, ajaxOptions, thrownError) {
					console.log(xhr.status)
					console.log(xhr.responseText)
					console.log(thrownError)
				}
			}
		});

		$('#btn-filter').click(function() {
			dataTable.ajax.reload()
		});

		$('#btn-reset').click(function() {
			$('#form-filter')[0].reset()

			dataTable.ajax.reload()
		});
	});
</script>

<script type="text/javascript">
	var tableToExcel = (function() {
		var uri = 'data:application/vnd.ms-excel;base64,',
			template =
			'<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>',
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
	})()
</script>