<?php 
	if (empty($this->session->userdata("nip"))):
		redirect('admin');
	endif;
?>
<div class="container-fluid">
	<div class="row my-3">
		<div class="col-md float-left">
			<a><h2 class=" content-text">Rekap Data Tindakan Operasi HAIs</h2></a>
		</div>
	</div>

<table class="table table-striped mb-3 table-bordered display" id="table_rekap_laporan" width="100%">
    <thead>
        <tr>
            <th class="align-middle" rowspan="2">No.</th>
            <th class="align-middle" rowspan="2">Id Data HAIs</th>
            <th class="align-middle" rowspan="2">Kode RS</th>
            <th class="align-middle" rowspan="2">Nama RS</th>
            <th class="align-middle" rowspan="3">Provinsi</th>
            <th class="align-middle" rowspan="3">Kab/Kota</th>
            <th class="text-center" colspan="3">Bedah Orthopedi (ORIF atau Total Hip Replacement)</th>
            <th class="text-center" colspan="3">Seksio Sesaria</th>
            <th class="text-center" colspan="3">Apendektomi</th>
            <th class="text-center" colspan="3">Herniotomi</th>
            <th class="text-center" colspan="3">Katarak</th>
            <th class="text-center" colspan="3">CABG</th>
            <th class="text-center" colspan="3">Tumor Jinak Payudara</th>
        </tr>
        <tr>
            <th class="text-center align-middle">Jumlah Kasus</th>
            <th class="text-center align-middle">Jumlah Tindakan Operasi</th>
            <th class="text-center align-middle">Insiden</th>
            <th class="text-center align-middle">Jumlah Kasus</th>
            <th class="text-center align-middle">Jumlah Tindakan Operasi</th>
            <th class="text-center align-middle">Insiden</th>
            <th class="text-center align-middle">Jumlah Kasus</th>
            <th class="text-center align-middle">Jumlah Tindakan Operasi</th>
            <th class="text-center align-middle">Insiden</th>
            <th class="text-center align-middle">Jumlah Kasus</th>
            <th class="text-center align-middle">Jumlah Tindakan Operasi</th>
            <th class="text-center align-middle">Insiden</th>
            <th class="text-center align-middle">Jumlah Kasus</th>
            <th class="text-center align-middle">Jumlah Tindakan Operasi</th>
            <th class="text-center align-middle">Insiden</th>
            <th class="text-center align-middle">Jumlah Kasus</th>
            <th class="text-center align-middle">Jumlah Tindakan Operasi</th>
            <th class="text-center align-middle">Insiden</th>
            <th class="text-center align-middle">Jumlah Kasus</th>
            <th class="text-center align-middle">Jumlah Tindakan Operasi</th>
            <th class="text-center align-middle">Insiden</th>
        </tr>
    </thead>
    <tbody>
        <?php $index = 1; ?>
        <?php foreach($data_rs as $data) : ?>
            <tr>
                <td><?= $index++ ?></td>
                <td><?= $data->id_data_hais ?></td>
                <td><?= $data->Propinsi ?></td>
                <td><?= $data->RUMAH_SAKIT ?></td>
                <td><?= $data->nama_provinsi ?></td>
                <td><?= $data->nama_kota ?></td>
                <?php
                    $data_laporan = $this->models_hais->getLaporanAdmin($data->Propinsi, $bulan, $tahun);
                    $data_orthopedi = $this->models_hais->getDetailLaporan($data->id_data_hais, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 1);
                    $data_seksio_sesaria = $this->models_hais->getDetailLaporan($data->id_data_hais, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 2);
                    $data_apendektomi = $this->models_hais->getDetailLaporan($data->id_data_hais, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 3);
                    $data_herniotomi = $this->models_hais->getDetailLaporan($data->id_data_hais, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 4);
                    $data_katarak = $this->models_hais->getDetailLaporan($data->id_data_hais, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 5);
                    $data_cabg = $this->models_hais->getDetailLaporan($data->id_data_hais, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 6);
                    $data_tjp = $this->models_hais->getDetailLaporan($data->id_data_hais, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 7);
                ?>
                <!-- Data Orthopedi -->
                <?php if ($data_laporan[0]->orthopedi == 1) { ?>
                    <td><?= $data_orthopedi->kasus_ssi ?></td>
                    <td><?= $data_orthopedi->tidak_operasi ?></td>
                    <td><?= $data_orthopedi->insiden_ssi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="3">N/A</td>
                <?php } ?>
                <!-- Data Seksio Sesaria -->
                <?php if ($data_laporan[0]->seksio_sesaria == 1) { ?>
                    <td><?= $data_seksio_sesaria->kasus_ssi ?></td>
                    <td><?= $data_seksio_sesaria->tidak_operasi ?></td>
                    <td><?= $data_seksio_sesaria->insiden_ssi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="3">N/A</td>
                <?php } ?>
                <!-- Data Apendektomi -->
                <?php if ($data_laporan[0]->apendektomi == 1) { ?>
                    <td><?= $data_apendektomi->kasus_ssi ?></td>
                    <td><?= $data_apendektomi->tidak_operasi ?></td>
                    <td><?= $data_apendektomi->insiden_ssi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="3">N/A</td>
                <?php } ?>
                <!-- Data Herniotomi -->
                <?php if ($data_laporan[0]->herniotomi == 1) { ?>
                    <td><?= $data_herniotomi->kasus_ssi ?></td>
                    <td><?= $data_herniotomi->tidak_operasi ?></td>
                    <td><?= $data_herniotomi->insiden_ssi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="3">N/A</td>
                <?php } ?>
                <!-- Data Katarak -->
                <?php if ($data_laporan[0]->katarak == 1) { ?>
                    <td><?= $data_katarak->kasus_ssi ?></td>
                    <td><?= $data_katarak->tidak_operasi ?></td>
                    <td><?= $data_katarak->insiden_ssi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="3">N/A</td>
                <?php } ?>
                <!-- Data CABG -->
                <?php if ($data_laporan[0]->cabg == 1) { ?>
                    <td><?= $data_cabg->kasus_ssi ?></td>
                    <td><?= $data_cabg->tidak_operasi ?></td>
                    <td><?= $data_cabg->insiden_ssi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="3">N/A</td>
                <?php } ?>
                <!-- Data TJP -->
                <?php if ($data_laporan[0]->tjp == 1) { ?>
                    <td><?= $data_tjp->kasus_ssi ?></td>
                    <td><?= $data_tjp->tidak_operasi ?></td>
                    <td><?= $data_tjp->insiden_ssi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="3">N/A</td>
                <?php } ?>
            </tr>
        <?php endforeach; ?>
    </tbody>
</table>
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
	})()

    $(document).ready(function () {
        tableToExcel('table_rekap_laporan', 'Rekap Data Tindakan Operasi HAIs')
    })
</script>