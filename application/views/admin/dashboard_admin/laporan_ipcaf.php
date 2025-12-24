<?php
if (empty($this->session->userdata("nip"))):
	redirect('admin');
endif;

$databulan = $this->db->query("SELECT * FROM bulan ORDER BY id")->result_array();
$datatahun = $this->db->query("SELECT * FROM tahun")->result_array();
?>

<div class="container-fluid">
	<div class="row my-3">
		<div class="col-md float-left">
			<h2 class="content-text">Rekap Laporan IPCAF</h2>
		</div>
		<div class="col-md float-right">
			<form id="form-filter" accept-charset="utf-8">
				<div class="input-group">
					<!-- Filter Semester -->
					<select class="list-dt form-control contont-text fa-search"
						name="semester" id="semester"
						onchange="checkFilterSemester(this.value)">
						<option selected value="">Pilih Semester</option>
						<option value="1" <?= $semester == 1 ? 'selected' : ''; ?>>Semester 1</option>
						<option value="2" <?= $semester == 2 ? 'selected' : ''; ?>>Semester 2</option>
					</select>

					<!-- Filter Tahun -->
					<select class="list-dt form-control mx-4 contont-text fa-search"
						name="tahun" id="tahun"
						onchange="checkFilterTahun(this.value)">
						<option selected value="">Pilih Tahun</option>
						<?php foreach ($datatahun as $thn): ?>
							<option value="<?= $thn['tahun'] ?>"
								<?= $tahun == $thn['tahun'] ? 'selected' : ''; ?>>
								<?= $thn['tahun'] ?>
							</option>
						<?php endforeach; ?>
					</select>

					<div class="input-group-append">
						<button class="btn btn-info" id="btn-filter">
							<i class="fas fa-fw fa-search"></i>
						</button>
						<button class="btn btn-secondary" id="btn-reset">
							<i class="fas fa-fw fa-trash"></i>
						</button>
					</div>
				</div>
			</form>
		</div>
	</div>

	<!-- Tombol Download -->
	<div class="row mb-3">
		<div class="col-md">
			<button type="button"
				onclick="tableToExcel('tbl_laporan_ipcaf', 'Rekap Laporan Ipcaf')"
				class="btn btn-success float-right downloadExcelDataOperasi">
				<i class="fas fa-fw fa-file-excel"></i> Download Excel
			</button>
		</div>
	</div>

	<!-- Tabel Data -->
	<div class="row">
		<div class="col">
			<table class="table table-bordered mb-4" id="tbl_laporan_ipcaf">
				<thead>
					<tr align="center">
						<th>No</th>
						<th>Kode RS</th>
						<th>Nama RS</th>
						<th>Nama Ketua PPI RS</th>
						<th>Jumlah Tempat Tidur</th>
						<th>Jumlah IPCN</th>
						<th>Program PPI</th>
						<th>Pedoman PPI</th>
						<th>Diklat</th>
						<th>Surveilans HAIs</th>
						<th>Strategi Multimodal</th>
						<th>Monev & Feedback</th>
						<th>Workload, Kepegawaian, dan Hunian Tempat Tidur</th>
						<th>Lingkungan</th>
						<th>Total</th>
					</tr>
				</thead>
				<tbody></tbody>
			</table>

			<?= $this->pagination->create_links(); ?>
		</div>
	</div>
</div>

<!-- Modal Pengembangan -->
<div class="modal fade" id="modalPengembangan" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-dialog-centered modal-md" role="document">
		<div class="modal-content" style="border-radius:15px; border:none;">
			<div class="modal-header bg-warning text-white" style="border-radius:15px 15px 0 0;">
				<h5 class="modal-title font-weight-bold">Mohon Perhatian!</h5>
				<button type="button" class="close text-white" data-dismiss="modal" aria-label="Tutup">
					<span aria-hidden="true">&times;</span>
				</button>
			</div>
			<div class="modal-body text-center">
				<p>Fitur ini masih dalam tahap pengembangan.</p>
				<p>Apabila terdapat kendala atau pertanyaan, silakan menghubungi Tim Informasi dan Humas Setditjen Keslan.</p>
				<p>Terima kasih.</p>
			</div>
			<h8 style="text-align:center; font-style:italic; color:#555;">
				~ Tim Informasi dan Humas Setditjen Keslan ~
			</h8>
		</div>
	</div>
</div>

<!-- Datatables CSS -->
<link rel="stylesheet" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css">
<link rel="stylesheet" href="https://cdn.datatables.net/buttons/2.2.3/css/buttons.dataTables.min.css">

<!-- Datatables & Plugin JS -->
<script src="https://cdn.datatables.net/1.12.1/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/dataTables.buttons.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.print.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/pdfmake/0.1.53/pdfmake.min.js"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jszip/3.1.3/jszip.min.js"></script>
<script src="https://cdn.datatables.net/buttons/2.2.3/js/buttons.html5.min.js"></script>

<script>
	$(document).ready(function() {
		// Tampilkan modal saat halaman dibuka
		$('#modalPengembangan').modal('show');

		var dataTable = $('#tbl_laporan_ipcaf').DataTable({
			order: [
				[14, 'desc']
			],
			language: {
				lengthMenu: "Tampilkan _MENU_ data",
				search: "",
				searchPlaceholder: "Cari data...",
				zeroRecords: "Belum ada Data Rekap yang terdaftar.",
				info: "Menampilkan _START_ s/d _END_ dari _TOTAL_ data",
				infoEmpty: "Tidak ada data yang ditemukan.",
				infoFiltered: "(di filter dari _MAX_ total data)",
				processing: "Sedang mengambil data...",
				paginate: {
					sPrevious: "<<",
					sNext: ">>"
				}
			},
			columnDefs: [{
				targets: [0],
				orderable: false
			}],
			iDisplayLength: 100000,
			lengthMenu: [
				[10, 25, 50, 100, 100000],
				[10, 25, 50, 100, "All"]
			],
			paging: false,
			processing: true,
			serverSide: true,
			stateSave: true,
			deferRender: true,
			searching: false,
			scrollY: 600,
			scrollX: true,
			scrollXInner: "100%",
			scrollCollapse: true,
			bLengthChange: false,
			ajax: {
				url: "<?= site_url('admin/ajax_laporan_ipcaf') ?>",
				type: "POST",
				data: function(data) {
					data.tahun = $('#tahun').val();
					data.semester = $('#semester').val();
				},
				error: function(xhr, ajaxOptions, thrownError) {
					console.log(xhr.status, xhr.responseText, thrownError);
				}
			}
		});

		$('#btn-filter').click(function(e) {
			e.preventDefault();
			dataTable.ajax.reload();
		});

		$('#btn-reset').click(function(e) {
			e.preventDefault();
			$('#form-filter')[0].reset();
			dataTable.ajax.reload();
		});
	});

	// Filter Helpers
	function checkFilterSemester(value) {
		$("#filter_semester").val(value);
	}

	function checkFilterTahun(value) {
		$("#filter_tahun").val(value);
	}

	function checkNamaProv(value) {
		let namaProp = $("#filter_prov option:selected").text();
		$("#filter_prov_nama").val(namaProp);
	}

	// Export to Excel
	var tableToExcel = (function() {
		var uri = 'data:application/vnd.ms-excel;base64,',
			template = '<html xmlns:o="urn:schemas-microsoft-com:office:office" ' +
			'xmlns:x="urn:schemas-microsoft-com:office:excel" ' +
			'xmlns="http://www.w3.org/TR/REC-html40">' +
			'<head><!--[if gte mso 9]><xml><x:ExcelWorkbook>' +
			'<x:ExcelWorksheets><x:ExcelWorksheet>' +
			'<x:Name>{worksheet}</x:Name>' +
			'<x:WorksheetOptions><x:DisplayGridlines/>' +
			'</x:WorksheetOptions></x:ExcelWorksheet>' +
			'</x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]-->' +
			'</head><body><table>{table}</table></body></html>',
			base64 = function(s) {
				return window.btoa(unescape(encodeURIComponent(s)))
			},
			format = function(s, c) {
				return s.replace(/{(\w+)}/g, function(m, p) {
					return c[p];
				})
			};

		return function(table, name) {
			if (!table.nodeType) table = document.getElementById(table);
			var ctx = {
				worksheet: name || 'Worksheet',
				table: table.innerHTML
			};
			window.location.href = uri + base64(format(template, ctx));
		}
	})();
</script>