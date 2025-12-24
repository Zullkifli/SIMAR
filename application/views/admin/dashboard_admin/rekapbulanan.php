<?php if (empty($this->session->userdata("nip"))) redirect('admin');?>

<div class="container-fluid">
	<div class="row mb-3">
		<div class="col-md-4 col-sm-12 float-left">
			<a><h3 class="mt-4 content-text">Rekap Bulan INM</h3></a>
		</div>
		<div class="col-md-8 col-sm-12 float-right">
			<form id="form-filter">
				<div class="input-group mt-4">
					<select class="list-dt form-control contont-text fa-search" name="bulan" id="bulan" onkeyup="myFunction()" >
						<option selected>Pilih Bulan</option>
						<?php foreach ($databulan as $bln) : ?>
							<option value="<?=$bln['id']?>"<?= $bulan == $bln['id'] ? 'selected' : ''; ?>><?=$bln['bulan']?></option>
						<?php endforeach; ?>
					</select>
					
					<select class="list-dt form-control ml-4 contont-text fa-search" name="tahun" id="tahun" onkeyup="myFunction()" >
						<option selected value=''>Pilih Tahun</option>
						<?php foreach ($datatahun as $thn) : ?>
							<option value="<?=$thn['tahun']?>"<?= $tahun == $thn['tahun'] ? 'selected' : ''; ?>><?=$thn['tahun']?></option>
						<?php endforeach; ?>
					</select>

					<!-- <input type="text" class="form-control ml-4" placeholder="Cari Berdasarkan Kode RS / Nama RS / Provinsi / Kab-Kota..." name="keyword" id="keyword" autocomplete="off" style="width:40%;"> -->

					<div class="input-group-append ml-4" style="width:10%;">
						<button class="btn btn-info" type="button" id="btn-filter"><i class="fas fa-fw fa-search"></i></button>
						<button type="button" class="btn btn-secondary" id="btn-reset"><i class="fas fa-recycle"></i></button>
					</div>
				</div>
			</form>
		</div>
	</div>

	<!-- <div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<?php
						// echo '<pre>';
						// print_r($this->session->userdata());
						// echo '</pre>';
					?>
				</div>
			</div>
		</div>
	</div> -->

	<table class="table table-striped mb-3 table-bordered display" id="table_bln_admin" width="100%">
		<thead class="thead-themed">
			<tr class="text-center">
				<th class="align-middle" rowspan="2">No</th>
				<th class="align-middle" rowspan="2">Kode RS</th>
				<th class="align-middle" rowspan="2">Nama RS</th>
				<th class="align-middle" rowspan="2">Terkirim Pada</th>
				<th class="align-middle" rowspan="2">Alamat</th>
				<th class="align-middle" rowspan="2">Kab/Kota</th>
				<th class="align-middle" rowspan="2">Provinsi</th>
				<th class="align-middle" rowspan="2">Kelas</th>
				<th class="align-middle" rowspan="2">Jenis</th>
				<th class="align-middle" rowspan="2">Penyelenggara</th>
				<th class="align-middle" rowspan="2">Telepon</th>
				<th class="align-middle" rowspan="2">Bulan</th>
				<th class="align-middle" rowspan="2">Tahun</th>
				<th class="align-middle text-center" colspan="5">Kepatuhan Kebersihan Tangan (>=85%)</th>
				<th class="align-middle text-center" colspan="5">Kepatuhan penggunaan Alat Pelindung Diri (100%)</th>
				<th class="align-middle text-center" colspan="5">Kepatuhan identifikasi pasien (100%)</th>
				<th class="align-middle text-center" colspan="5">Waktu tanggap seksio sesarea emergensi (>80%)</th>
				<th class="align-middle text-center" colspan="5">Waktu tunggu rawat jalan (>=80%)</th>
				<th class="align-middle text-center" colspan="5">Penundaan operasi elektif (<5%)</th>
				<th class="align-middle text-center" colspan="5">Kepatuhan waktu visite dokter (>=80%)</th>
				<th class="align-middle text-center" colspan="5">Pelaporan hasil kritis laboratorium (100%)</th>
				<th class="align-middle text-center" colspan="5">Kepatuhan penggunaan Formularium Nasional/Formularium RS (>= 80%)</th>
				<th class="align-middle text-center" colspan="5">Kepatuhan terhadap clinical pathway (>=80%)</th>
				<th class="align-middle text-center" colspan="5">Kepatuhan upaya pencegahan risiko pasien jatuh (100%)</th>
				<th class="align-middle text-center" colspan="5">Kecepatan waktu tanggap terhadap Komplain (>=80%)</th>
				<th class="align-middle text-center" colspan="3">Kepuasan pasien(>76.61%)</th>
			</tr>
			<tr class="text-center">
				<!-- KKT -->
				<th class="align-middle">Num</th>
				<th class="align-middle">Denum</th>
				<th class="align-middle">Capaian</th>
				<th class="align-middle">Analisa</th>
				<th class="align-middle">Rencana Tindak Lanjut</th>
				<!-- KPAPD -->
				<th class="align-middle">Num</th>
				<th class="align-middle">Denum</th>
				<th class="align-middle">Capaian</th>
				<th class="align-middle">Analisa</th>
				<th class="align-middle">Rencana Tindak Lanjut</th>
				<!-- KIP -->
				<th class="align-middle">Num</th>
				<th class="align-middle">Denum</th>
				<th class="align-middle">Capaian</th>
				<th class="align-middle">Analisa</th>
				<th class="align-middle">Rencana Tindak Lanjut</th>
				<!-- WTSSE -->
				<th class="align-middle">Num</th>
				<th class="align-middle">Denum</th>
				<th class="align-middle">Capaian</th>
				<th class="align-middle">Analisa</th>
				<th class="align-middle">Rencana Tindak Lanjut</th>
				<!-- WTRJ -->
				<th class="align-middle">Num</th>
				<th class="align-middle">Denum</th>
				<th class="align-middle">Capaian</th>
				<th class="align-middle">Analisa</th>
				<th class="align-middle">Rencana Tindak Lanjut</th>
				<!-- POE -->
				<th class="align-middle">Num</th>
				<th class="align-middle">Denum</th>
				<th class="align-middle">Capaian</th>
				<th class="align-middle">Analisa</th>
				<th class="align-middle">Rencana Tindak Lanjut</th>
				<!-- KWVT -->
				<th class="align-middle">Num</th>
				<th class="align-middle">Denum</th>
				<th class="align-middle">Capaian</th>
				<th class="align-middle">Analisa</th>
				<th class="align-middle">Rencana Tindak Lanjut</th>
				<!-- PHKL -->
				<th class="align-middle">Num</th>
				<th class="align-middle">Denum</th>
				<th class="align-middle">Capaian</th>
				<th class="align-middle">Analisa</th>
				<th class="align-middle">Rencana Tindak Lanjut</th>
				<!-- KPFN -->
				<th class="align-middle">Num</th>
				<th class="align-middle">Denum</th>
				<th class="align-middle">Capaian</th>
				<th class="align-middle">Analisa</th>
				<th class="align-middle">Rencana Tindak Lanjut</th>
				<!-- KTCP -->
				<th class="align-middle">Num</th>
				<th class="align-middle">Denum</th>
				<th class="align-middle">Capaian</th>
				<th class="align-middle">Analisa</th>
				<th class="align-middle">Rencana Tindak Lanjut</th>
				<!-- KUPRPJ -->
				<th class="align-middle">Num</th>
				<th class="align-middle">Denum</th>
				<th class="align-middle">Capaian</th>
				<th class="align-middle">Analisa</th>
				<th class="align-middle">Rencana Tindak Lanjut</th>
				<!-- KWTTK -->
				<th class="align-middle">Num</th>
				<th class="align-middle">Denum</th>
				<th class="align-middle">Capaian</th>
				<th class="align-middle">Analisa</th>
				<th class="align-middle">Rencana Tindak Lanjut</th>
				<!-- KP -->
				<th class="align-middle">Capaian</th>
				<th class="align-middle">Analisa</th>
				<th class="align-middle">Rencana Tindak Lanjut</th>
			</tr>
		</thead>
	</table>
	

	<div class="row mb-3">
		<div class="col-md float-right">
			<button type="download" name="download" onclick="tableToExcel('table_bln_admin', 'Rekap Bulanan')"class="btn btn-success btn-form btn-lg mt-2" id="download">Download Excel</button>
		</div>
	</div>
</div>
  <link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
  <link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">
 <script src="https://code.jquery.com/jquery-3.5.1.js"></script>
 <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
 <script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
 <script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
 <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
 <script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
 <script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>
    
    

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
			dom: 'Bfrtip',
			buttons: [{
                extend : 'excel',
                exportOptions : {
                        order : 'current',  
                        page : 'all',    
                        search : 'none' 
                }
            }],
			iDisplayLength: 100000,
            lengthMenu: [[10,25,50,100, 100000], [10,25,50, 100, "All"]],
        	scrollX: true,
            scrollXInner: "100%",
			scrollCollapse: true,
			"paging":   false,
			"bLengthChange" : false,
            ajax: {
                url: "<?= site_url('admin/ajax_rekap_bulanan')?>",
                type: "POST",
                data: function(data) {
                    data.bulan = $('#bulan').val()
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

