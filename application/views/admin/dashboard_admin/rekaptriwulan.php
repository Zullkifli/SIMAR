<?php if (empty($this->session->userdata("nip"))) redirect('admin');?>

<div class="container-fluid">
	<div class="row mb-3">
		<div class="col-md-4 col-sm-12 float-left">
			<a><h2 class="mt-4 content-text">Rekap Triwulan INM</h2></a>
		</div>
		<div class="col-md-8 col-sm-12 float-right">
			<form id="form-filter">
				<div class="input-group mt-4">
					<select class="list-dt form-control mr-4 contont-text fa-search" name="tahun" id="tahun" onkeyup="myFunction()" >
						<option selected value=''>Pilih Tahun</option>
						<?php foreach ($datatahun as $thn) : ?>
							<option value="<?=$thn['tahun']?>"<?= $tahun == $thn['tahun'] ? 'selected' : ''; ?>><?=$thn['tahun']?></option>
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
	
	<table class="table table-striped mb-3 table-bordered display" id="table_bln_admin" width="100%">
		<thead class="thead-themed">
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
				<th class="align-middle text-center" colspan="4">Kepatuhan Kebersihan Tangan (>=85%)</th>
				<th class="align-middle text-center" colspan="4">Kepatuhan penggunaan Alat Pelindung Diri (100%)</th>
				<th class="align-middle text-center" colspan="4">Kepatuhan identifikasi pasien (100%)</th>
				<th class="align-middle text-center" colspan="4"> Waktu tanggap seksio sesarea emergensi (>=80%)</th>
				<th class="align-middle text-center" colspan="4">Waktu tunggu rawat jalan(>=80%)</th>
				<th class="align-middle text-center" colspan="4">Penundaan operasi elektif (<5%)</th>
				<th class="align-middle text-center" colspan="4">Kepatuhan waktu visite dokter (>=80%)</th>
				<th class="align-middle text-center" colspan="4">Pelaporan hasil kritis laboratorium (100%)</th>
				<th class="align-middle text-center" colspan="4">Kepatuhan penggunaan Formularium Nasional/Formularium RS (>=80%)</th>
				<th class="align-middle text-center" colspan="4">Kepatuhan terhadap clinical pathway (>=80%)</th>
				<th class="align-middle text-center" colspan="4">Kepatuhan upaya pencegahan risiko pasien jatuh (100%)</th>
				<th class="align-middle text-center" colspan="4">Kecepatan waktu tanggap terhadap Komplain (>=80%)</th>
				<th class="align-middle text-center" colspan="4">Kepuasan pasien (>=76.61%)</th>
			</tr>
			<tr class="text-center">
				<th class="align-middle">TW1</th>
				<th class="align-middle">TW2</th>
				<th class="align-middle">TW3</th>
				<th class="align-middle">TW4</th>
				<th class="align-middle">TW1</th>
				<th class="align-middle">TW2</th>
				<th class="align-middle">TW3</th>
				<th class="align-middle">TW4</th>
				<th class="align-middle">TW1</th>
				<th class="align-middle">TW2</th>
				<th class="align-middle">TW3</th>
				<th class="align-middle">TW4</th>
				<th class="align-middle">TW1</th>
				<th class="align-middle">TW2</th>
				<th class="align-middle">TW3</th>
				<th class="align-middle">TW4</th>
				<th class="align-middle">TW1</th>
				<th class="align-middle">TW2</th>
				<th class="align-middle">TW3</th>
				<th class="align-middle">TW4</th>
				<th class="align-middle">TW1</th>
				<th class="align-middle">TW2</th>
				<th class="align-middle">TW3</th>
				<th class="align-middle">TW4</th>
				<th class="align-middle">TW1</th>
				<th class="align-middle">TW2</th>
				<th class="align-middle">TW3</th>
				<th class="align-middle">TW4</th>
				<th class="align-middle">TW1</th>
				<th class="align-middle">TW2</th>
				<th class="align-middle">TW3</th>
				<th class="align-middle">TW4</th>
				<th class="align-middle">TW1</th>
				<th class="align-middle">TW2</th>
				<th class="align-middle">TW3</th>
				<th class="align-middle">TW4</th>
				<th class="align-middle">TW1</th>
				<th class="align-middle">TW2</th>
				<th class="align-middle">TW3</th>
				<th class="align-middle">TW4</th>
				<th class="align-middle">TW1</th>
				<th class="align-middle">TW2</th>
				<th class="align-middle">TW3</th>
				<th class="align-middle">TW4</th>
				<th class="align-middle">TW1</th>
				<th class="align-middle">TW2</th>
				<th class="align-middle">TW3</th>
				<th class="align-middle">TW4</th>
				<th class="align-middle">TW1</th>
				<th class="align-middle">TW2</th>
				<th class="align-middle">TW3</th>
				<th class="align-middle">TW4</th>
				
			</tr>
		</thead>
	</table>

	<div class="row mb-3">
		<div class="col-md float-right">
			<button type="download" name="download" onclick="tableToExcel('table_bln_admin', 'Rekap Bulanan')"class="btn btn-success btn-form btn-lg mt-2" id="download">Download Excel</button>
		</div>
	</div>
</div>

<script>
	$(document).ready(function () {
		var dataTable = $('#table_bln_admin').DataTable({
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
			"bLengthChange" : false,
			"paging":   false,
			"bLengthChange" : false,
            ajax: {
                url: "<?= site_url('admin/ajax_rekap_triwulan')?>",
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
  		var uri = 'data:application/vnd.ms-excel;base64,'
    	, template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>'
    	, base64 = function(s) { return window.btoa(unescape(encodeURIComponent(s))) }
    	, format = function(s, c) { return s.replace(/{(\w+)}/g, function(m, p) { return c[p]; }) }
  
		return function(table, name) {
    	
			if (!table.nodeType) table = document.getElementById(table)
    		var ctx = {worksheet: name || 'Worksheet', table: table.innerHTML}
    		window.location.href = uri + base64(format(template, ctx))
  		}
	})()
</script>