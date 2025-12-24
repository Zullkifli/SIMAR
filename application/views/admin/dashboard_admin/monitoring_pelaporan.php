<style>
	.card {
		transition: transform 0.2s;
	}

	.card:hover {
		transform: scale(1.05);
	}

	.img-fluid {
		max-width: 900px;
		margin: 0 auto;
	}

	.maskot {
		position: fixed;
		bottom: 30px;
		right: 20px;
		width: 100px;
		/* Sesuaikan ukuran sesuai kebutuhan Anda */
		height: auto;
		z-index: 1000;
		/* Pastikan maskot berada di atas elemen lain */
		animation: bounce 2s infinite;
	}
</style>

<?php if (empty($this->session->userdata("nip"))) redirect('admin'); ?>
<?php $str_bulan = array("Bulan", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"); ?>

<div class="box box-primary" style="border: 1px solid #ddd; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
	<div class="box-header with-border" style="background-color: white; padding: 10px; border-top-left-radius: 10px; border-top-right-radius: 10px;">
		<div style="text-align: center; color: black;">
			<h3>Dashboard Indikator Nasional Mutu</h3>
		</div>
	</div>

	<div class="box-body">
		<div class="row">
			<!-- TW 1 -->
			<div class="col-xl-3 col-md-3 mb-4">
				<div class="card border-left-success shadow h-100 py-2">
					<div class="card-body" style="padding: 1rem;">
						<div class="row no-gutters align-items-center">
							<div class="col mr-2">
								<div class="text-xs font-weight-bold text-success text-uppercase mb-1">Triwulan I Tahun 2025</div>
							</div>

							<div class="col-auto">
								<?php
								$exist = "/var/www/html/inm/simar/asset/feedback_inm/2025/triwulan1 2025.pdf";
								if (file_exists($exist)) { ?>
									<a class="fa fa-download fa-2x text-gray-300" href='<?php echo base_url() . "/asset/feedback_inm/2025/triwulan1 2025.pdf"; ?>'></a>
								<?php } else { ?>
									<!-- <button class="fa fa-download fa-2x text-gray-300" disabled></button> -->
									<a class="fa fa-download fa-2x text-gray-300" href='<?php echo base_url() . "/asset/feedback_inm/2025/triwulan1 2025.pdf"; ?>'></a>
								<?php } ?>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- TW 2 -->
			<div class="col-xl-3 col-md-3 mb-4">
				<div class="card border-left-success shadow h-100 py-2">
					<div class="card-body" style="padding: 1rem;">
						<div class="row no-gutters align-items-center">
							<div class="col mr-2">
								<div class="text-xs font-weight-bold text-success text-uppercase mb-1">Triwulan II Tahun 2024</div>
							</div>

							<div class="col-auto">
								<?php
								$exist = "/var/www/html/inm/simar/asset/feedback_inm/2024/Surat Evaluasi INM TW II 2024.pdf";
								if (file_exists($exist)) { ?>
									<a class="fa fa-download fa-2x text-gray-300" href='<?php echo base_url() . "/asset/feedback_inm/2024/Surat Evaluasi INM TW II 2024.pdf"; ?>'></a>
								<?php } else { ?>
									<button class="fa fa-download fa-2x text-gray-300" disabled></button>
									<!-- <a class="fa fa-download fa-2x text-gray-300" href='<?php echo base_url() . "/asset/feedback_inm/2024/Surat Evaluasi INM TW II 2024.pdf"; ?>'></a> -->
								<?php } ?>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- TW 3 -->
			<div class="col-xl-3 col-md-3 mb-4">
				<div class="card border-left-success shadow h-100 py-2">
					<div class="card-body" style="padding: 1rem;">
						<div class="row no-gutters align-items-center">
							<div class="col mr-2">
								<div class="text-xs font-weight-bold text-success text-uppercase mb-1">Triwulan III Tahun 2025</div>
							</div>

							<div class="col-auto">
								<?php
								$exist = "/var/www/html/inm/simar/asset/feedback_inm/2025/INM TW III 2025.pdf";
								if (file_exists($exist)) { ?>
									<a class="fa fa-download fa-2x text-gray-300" href='<?php echo base_url() . "/asset/feedback_inm/2025/INM TW III 2025.pdf"; ?>'></a>
								<?php } else { ?>
									<!-- <button class="fa fa-download fa-2x text-gray-300" disabled></button> -->
									<a class="fa fa-download fa-2x text-gray-300" href='<?php echo base_url() . "/asset/feedback_inm/2025/INM TW III 2025.pdf"; ?>'></a>
								<?php } ?>
							</div>
						</div>
					</div>
				</div>
			</div>

			<!-- TW 4 -->
			<div class="col-xl-3 col-md-3 mb-4">
				<div class="card border-left-success shadow h-100 py-2">
					<div class="card-body" style="padding: 1rem;">
						<div class="row no-gutters align-items-center">
							<div class="col mr-2">
								<div class="text-xs font-weight-bold text-success text-uppercase mb-1">Triwulan IV Tahun 2024</div>
							</div>

							<div class="col-auto">
								<?php
								$exist = "/var/www/html/inm/simar/asset/feedback_inm/2023/Evaluasi INM RS Tahun 2023 (TW IV).pdf";
								if (file_exists($exist)) { ?>
									<a class="fa fa-download fa-2x text-gray-300" href='<?php echo base_url() . "/asset/feedback_inm/2024/Surat Evaluasi INM Thn 2024.pdf"; ?>'></a>
								<?php } else { ?>
									<button class="fa fa-download fa-2x text-gray-300" disabled></button>
								<?php } ?>
							</div>
						</div>
					</div>
				</div>
			</div>
		</div>
	</div>

	<div class="box-body" style="padding: 20px;">
		<div class="row mb-2" style="margin-bottom: 10px;">
			<div class="col-md-6 col-sm-12" style="margin-bottom: 10px;">
				<a href="<?= base_url('admin/dashboard_admin') ?>" style="display: block; width: 100%; background-color: #00a65a; color: white; padding: 10px; text-align: center; border-radius: 5px; text-decoration: none;">
					Rekap INM Bulanan</a>
			</div>
			<div class="col-md-6 col-sm-12" style="margin-bottom: 10px;">
				<a href="<?= base_url('admin/rekap_triwulan') ?>" style="display: block; width: 100%; background-color: #00a65a; color: white; padding: 10px; text-align: center; border-radius: 5px; text-decoration: none;">
					Rekap INM Triwulan</a>
			</div>
		</div>
		<div class="row mb-2" style="margin-bottom: 10px;">
			<div class="col-md-6 col-sm-12" style="margin-bottom: 10px;">
				<a href="<?= base_url('admin/rekap_semester') ?>" style="display: block; width: 100%; background-color: #00a65a; color: white; padding: 10px; text-align: center; border-radius: 5px; text-decoration: none;">
					Rekap INM Semester</a>
			</div>
			<div class="col-md-6 col-sm-12" style="margin-bottom: 10px;">
				<a href="<?= base_url('admin/rekap_tahunan') ?>" style="display: block; width: 100%; background-color: #00a65a; color: white; padding: 10px; text-align: center; border-radius: 5px; text-decoration: none;">
					Rekap INM Tahunan</a>
			</div>
		</div>
		<div class="row mb-2" style="margin-bottom: 10px;">
			<div class="col-md-6 col-sm-12" style="margin-bottom: 10px;">
				<a href="<?= base_url('admin/grafikchart') ?>" style="display: block; width: 100%; background-color: #00a65a; color: white; padding: 10px; text-align: center; border-radius: 5px; text-decoration: none;">
					Rekap Grafik Tahunan</a>
			</div>
			<div class="col-md-6 col-sm-12" style="margin-bottom: 10px;">
				<a href="<?= base_url('admin/rekap_perindikator') ?>" style="display: block; width: 100%; background-color: #00a65a; color: white; padding: 10px; text-align: center; border-radius: 5px; text-decoration: none;">
					Rekap Perindikator</a>
			</div>
		</div>
		<!-- <div class="row mb-2" style="margin-bottom: 10px;">
			<div class="col-md-6 col-sm-12" style="margin-bottom: 10px;">
				<a href="<?= base_url('admin/grafikchart') ?>" style="display: block; width: 100%; height: 100%; background-color: #dd4b39; color: white; padding: 10px; text-align: center; border-radius: 5px; text-decoration: none;">
					Rekap Grafik Tahunan</a>
			</div>
		</div> -->
	</div>
</div>

<div class="container-fluid">

	<div class="row mb-3">
		<div class="col-md float-left">
			<h2 class="mt-1 content-text">Monitoring Pelaporan INM</h2>
		</div>

		<div class="col-md float-right">
			<form action="" method="post" accept-charset="utf-8">
				<div class="input-group mt-4">
					<?php if ($this->session->userdata('jenis') == 'admin') : ?>
						<select class="list-dt form-control contont-text fa-search" name="prov" id="prov" onkeyup="myFunction()" onchange="checkKabkota(this.value)">
							<option selected value="0">Pilih Provinsi</option>
							<?php foreach ($dataprov as $prov) : ?>
								<option value="<?= $prov['id_provinsi'] ?>" <?= $prov == $prov['id_provinsi'] ? 'selected' : ''; ?>><?= $prov['nama_provinsi'] ?></option>
							<?php endforeach; ?>
						</select>
					<?php endif; ?>

					<?php if ($this->session->userdata('jenis') == 'dinkes prov') : ?>
						<select class="list-dt form-control contont-text fa-search" name="kab_kota" id="kab_kota" onkeyup="myFunction()">
							<option selected value="0">Pilih Kabupaten/Kota</option>
						</select>
					<?php endif; ?>

					<select class="list-dt form-control ml-4 contont-text fa-search" name="tahun" id="tahun" onkeyup="myFunction()">
						<option selected value="0">Pilih Tahun</option>
						<?php foreach ($datatahun as $thn) : ?>
							<option value="<?= $thn['tahun'] ?>" <?= $tahun == $thn['tahun'] ? 'selected' : ''; ?>><?= $thn['tahun'] ?></option>
						<?php endforeach; ?>
					</select>

					<div class="input-group-append">
						<button class="btn btn-info" type="submit" name="search_tahun"><i class="fas fa-fw fa-search"></i></button>
					</div>
				</div>
			</form>
		</div>
	</div>
	<!-- <div class="row">
		<div class="col-sm-12">
			<div class="card">
				<div class="card-body">
					<?php
					echo '<pre>';
					print_r($this->session->userdata());
					echo '</pre>';
					?>
				</div>
			</div>
		</div>
	</div> -->
	<div class="row-table slideout-table h-auto">
		<div class="col">
			<table class="table table-striped mb-4 maintable thtable" id="table_bln" style="height:600px;" width="100%">
				<thead>
					<tr align="center">
						<th width="3%" class="align-middle border-right border-left">No</th>
						<th width="10%" class="align-middle border-right">Kode RS</th>
						<th width="15%" class="align-middle border-right">Nama RS</th>
						<th width="10%" class="align-middle border-right">Kab / Kota</th>
						<th width="10%" class="align-middle border-right">Provinsi</th>
						<th width="4%" class="align-middle border-right">Tahun</th>
						<th width="4%" class="align-middle border-right">Januari</th>
						<th width="4%" class="align-middle border-right">Februari</th>
						<th width="4%" class="align-middle border-right">Maret</th>
						<th width="4%" class="align-middle border-right">April</th>
						<th width="4%" class="align-middle border-right">Mei</th>
						<th width="4%" class="align-middle border-right">Juni</th>
						<th width="4%" class="align-middle border-right">Juli</th>
						<th width="4%" class="align-middle border-right">Agustus</th>
						<th width="4%" class="align-middle border-right">September</th>
						<th width="4%" class="align-middle border-right">Oktober</th>
						<th width="4%" class="align-middle border-right">November</th>
						<th width="4%" class="align-middle border-right">Desember</th>

					</tr>
				</thead>

				<tbody>
					<?php if (empty($monitoring_pelaporan)): ?>
						<tr align="center">
							<td colspan="18">
								<strong>Silahkan pilih tahun dan klik tombol cari</strong>
							</td>
						</tr>
					<?php endif ?>

					<?php foreach ($monitoring_pelaporan as $mp): ?>
						<?php
						$januari = $this->models_admin->cekPelaporan($tahun, 1, $mp['rekap_koders'])->num_rows();
						$februari = $this->models_admin->cekPelaporan($tahun, 2, $mp['rekap_koders'])->num_rows();
						$maret = $this->models_admin->cekPelaporan($tahun, 3, $mp['rekap_koders'])->num_rows();
						$april = $this->models_admin->cekPelaporan($tahun, 4, $mp['rekap_koders'])->num_rows();
						$mei = $this->models_admin->cekPelaporan($tahun, 5, $mp['rekap_koders'])->num_rows();
						$juni = $this->models_admin->cekPelaporan($tahun, 6, $mp['rekap_koders'])->num_rows();
						$juli = $this->models_admin->cekPelaporan($tahun, 7, $mp['rekap_koders'])->num_rows();
						$agustus = $this->models_admin->cekPelaporan($tahun, 8, $mp['rekap_koders'])->num_rows();
						$september = $this->models_admin->cekPelaporan($tahun, 9, $mp['rekap_koders'])->num_rows();
						$oktober = $this->models_admin->cekPelaporan($tahun, 10, $mp['rekap_koders'])->num_rows();
						$november = $this->models_admin->cekPelaporan($tahun, 11, $mp['rekap_koders'])->num_rows();
						$desember = $this->models_admin->cekPelaporan($tahun, 12, $mp['rekap_koders'])->num_rows();
						?>

						<tr align="center">
							<th><?= ++$start ?></th>
							<td><?= $mp['rekap_koders'] ?></td>
							<td><?= $mp['data_NAMARS'] ?></td>
							<td><?= $mp['data_KABUPATENRS'] ?></td>
							<td><?= $mp['data_propinsi'] ?></td>
							<td><?= $tahun ?></td>
							<td><?= $januari != 0 ? '<i class="fas fa-fw" style="color: green;">&#x2713;</i>' : '<i class="fas fa-fw" style="color: red;">&#x10102;</i>'; ?></td>
							<td><?= $februari > 0 ? '<i class="fas fa-fw" style="color: green;">&#x2713;</i>' : '<i class="fas fa-fw" style="color: red;">&#x10102;</i>'; ?></td>
							<td><?= $maret > 0 ? '<i class="fas fa-fw" style="color: green;">&#x2713;</i>' : '<i class="fas fa-fw" style="color: red;">&#x10102;</i>'; ?></td>
							<td><?= $april > 0 ? '<i class="fas fa-fw" style="color: green;">&#x2713;</i>' : '<i class="fas fa-fw" style="color: red;">&#x10102;</i>'; ?></td>
							<td><?= $mei > 0 ? '<i class="fas fa-fw" style="color: green;">&#x2713;</i>' : '<i class="fas fa-fw" style="color: red;">&#x10102;</i>'; ?></td>
							<td><?= $juni > 0 ? '<i class="fas fa-fw" style="color: green;">&#x2713;</i>' : '<i class="fas fa-fw" style="color: red;">&#x10102;</i>'; ?></td>
							<td><?= $juli > 0 ? '<i class="fas fa-fw" style="color: green;">&#x2713;</i>' : '<i class="fas fa-fw" style="color: red;">&#x10102;</i>'; ?></td>
							<td><?= $agustus > 0 ? '<i class="fas fa-fw" style="color: green;">&#x2713;</i>' : '<i class="fas fa-fw" style="color: red;">&#x10102;</i>'; ?></td>
							<td><?= $september > 0 ? '<i class="fas fa-fw" style="color: green;">&#x2713;</i>' : '<i class="fas fa-fw" style="color: red;">&#x10102;</i>'; ?></td>
							<td><?= $oktober > 0 ? '<i class="fas fa-fw" style="color: green;">&#x2713;</i>' : '<i class="fas fa-fw" style="color: red;">&#x10102;</i>'; ?></td>
							<td><?= $november > 0 ? '<i class="fas fa-fw" style="color: green;">&#x2713;</i>' : '<i class="fas fa-fw" style="color: red;">&#x10102;</i>'; ?></td>
							<td><?= $desember > 0 ? '<i class="fas fa-fw" style="color: green;">&#x2713;</i>' : '<i class="fas fa-fw" style="color: red;">&#x10102;</i>'; ?></td>
						</tr>
					<?php endforeach ?>
				</tbody>
			</table>
			<?= $this->pagination->create_links(); ?>
		</div>

		<div class="row mb-3">
			<div class="col-md float-right">
				<button type="download" name="download" onclick="tableToExcel('table_bln', 'Monitoring Pelaporan INM')" class="btn btn-success btn-form btn-lg mt-2" id="download">Download Excel</button>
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
	function checkKabkota(id) {
		$.ajax({
			type: "POST",
			url: "<?= base_url('admin/get_kab_kota_opt/') ?>" + id,
			success: function(result) {
				var res = JSON.parse(result)
				console.log(res)
				$("#kab_kota").empty()
				$("#kab_kota").append("<option value='0'>Pilih Kab/Kota</option>")

				for (var i = 0; i < res.length; i++) {
					// if (kro == res[i].no_kro) {
					//     $("#kab_kota").append(`<option value='${res[i].no_kro}' selected> ${res[i].kode_kro} - ${res[i].nama_kro} </option>`)
					// } else {
					$("#kab_kota").append(`<option value='${res[i].id_kota}'> ${res[i].nama_kota}</option>`)
					// }
				}
			}
		})
	}
</script>