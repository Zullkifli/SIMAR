<?php if (empty($this->session->userdata("nip"))) redirect('admin');?>
<?php $str_bulan = array("Bulan","Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");?>

<div class="container-fluid">
	<div class="row mb-3">
		<div class="col-md float-left">
			<h2 class="mt-1 content-text">Monitoring Pelaporan INM</h2>
		</div>

		<div class="col-md float-right">
			<form action="" method="post" accept-charset="utf-8">
				<div class="input-group mt-4">
					<select class="list-dt form-control contont-text fa-search" name="prov" id="prov" onkeyup="myFunction()" onchange="checkKabkota(this.value)">
						<option selected>Pilih Provinsi</option>
						<?php foreach ($dataprov as $prov) : ?>
							<option value="<?=$prov['id_provinsi']?>"><?=$prov['nama_provinsi']?></option>
						<?php endforeach; ?>
					</select>
					
                    <select class="list-dt form-control contont-text fa-search" name="kab_kota" id="kab_kota" onkeyup="myFunction()" >
						<option selected>Pilih Kabupaten/Kota</option>
					</select>
					
					<select class="list-dt form-control ml-4 contont-text fa-search" name="tahun" id="tahun" onkeyup="myFunction()" >
						<option selected value=''>Pilih Tahun</option>
						<?php foreach ($datatahun as $thn) : ?>
							<option value="<?=$thn['tahun']?>"<?= $tahun == $thn['tahun'] ? 'selected' : ''; ?>><?=$thn['tahun']?></option>
						<?php endforeach; ?>
					</select>

					<div class="input-group-append">
						<button class="btn btn-info" type="submit" name="search_tahun"><i class="fas fa-fw fa-search"></i></button>
					</div>
				</div>
			</form>
		</div>
	</div>
	
	<div class="row-table slideout-table h-auto">
		<div class="col">
			<table class="table table-striped mb-4 maintable thtable" id="table_bln" style="height:600px;" width="100%">
				<thead >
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
					<?php if (empty($monitoring_pelaporan)):?>
						<tr align="center">
							<td colspan="18">
								<strong>Silahkan pilih tahun dan klik tombol cari</strong>
							</td>
						</tr>
					<?php endif ?>

					<?php foreach ($monitoring_pelaporan as $mp):?>
                        <?php
                            $januari = $this->models_admin->cekPelaporan($mp['data_tahun'], 1)->num_rows();
                            $februari = $this->models_admin->cekPelaporan($mp['data_tahun'], 2)->num_rows();
                            $maret = $this->models_admin->cekPelaporan($mp['data_tahun'], 3)->num_rows();
                            $april = $this->models_admin->cekPelaporan($mp['data_tahun'], 4)->num_rows();
                            $mei = $this->models_admin->cekPelaporan($mp['data_tahun'], 5)->num_rows();
                            $juni = $this->models_admin->cekPelaporan($mp['data_tahun'], 6)->num_rows();
                            $juli = $this->models_admin->cekPelaporan($mp['data_tahun'], 7)->num_rows();
                            $agustus = $this->models_admin->cekPelaporan($mp['data_tahun'], 8)->num_rows();
                            $september = $this->models_admin->cekPelaporan($mp['data_tahun'], 9)->num_rows();
                            $oktober = $this->models_admin->cekPelaporan($mp['data_tahun'], 10)->num_rows();
                            $november = $this->models_admin->cekPelaporan($mp['data_tahun'], 11)->num_rows();
                            $desember = $this->models_admin->cekPelaporan($mp['data_tahun'], 12)->num_rows();
                        ?>

						<tr align="center">
							<th><?=++$start?></th>
                            <td><?= $mp['rekap_koders'] ?></td>
                            <td><?= $mp['data_NAMARS'] ?></td>
                            <td><?= $mp['data_KABUPATENRS'] ?></td>
                            <td><?= $mp['data_propinsi'] ?></td>
                            <td><?= $mp['data_tahun'] ?></td>
                            <td><?= $januari != 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>' ; ?></td>
                            <td><?= $februari > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>' ; ?></td>
                            <td><?= $maret > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>' ; ?></td>
                            <td><?= $april > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>' ; ?></td>
                            <td><?= $mei > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>' ; ?></td>
                            <td><?= $juni > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>' ; ?></td>
                            <td><?= $juli > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>' ; ?></td>
                            <td><?= $agustus > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>' ; ?></td>
                            <td><?= $september > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>' ; ?></td>
                            <td><?= $oktober > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>' ; ?></td>
                            <td><?= $november > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>' ; ?></td>
                            <td><?= $desember > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>' ; ?></td>
						</tr>
					<?php endforeach ?>
				</tbody>
			</table>
			<?= $this->pagination->create_links(); ?>
		</div>

		<div class="row mb-3">
			<div class="col-md float-right">
				<button type="download" name="download" onclick="tableToExcel('table_bln', 'Monitoring Pelaporan INM')"class="btn btn-success btn-form btn-lg mt-2" id="download">Download Excel</button>
			</div>
		</div>
	</div>
</div>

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
                $("#kab_kota").append("<option value=''>Pilih Kab/Kota</option>")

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