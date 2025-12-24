<?php 
	if (empty($this->session->userdata("nip"))):
		redirect('admin');
	endif;
?>
<div class="container-fluid">
	<div class="row my-3">
		<div class="col-md float-left">
			<a><h2 class=" content-text">Rekap Data Ruangan HAIs</h2></a>
		</div>
	</div>

<table class="table table-striped mb-3 table-bordered display" id="table_rekap_laporan" width="100%">
    <thead>
        <tr>
            <th class="align-middle" rowspan="3">No.</th>
            <th class="align-middle" rowspan="3">Id Data HAIs</th>
            <th class="align-middle" rowspan="3">Kode RS</th>
            <th class="align-middle" rowspan="3">Nama RS</th>
            <th class="align-middle" rowspan="3">Provinsi</th>
            <th class="align-middle" rowspan="3">Kab/Kota</th>
            <th class="text-center" colspan="9">Ruang ICU</th>
            <th class="text-center" colspan="9">Ruang HCU</th>
            <th class="text-center" colspan="9">Ruang NICU</th>
            <th class="text-center" colspan="9">Ruang PICU</th>
        </tr>
        <tr>
            <th class="text-center" colspan="3">CAUTI</th>
            <th class="text-center" colspan="3">VAP</th>
            <th class="text-center" colspan="3">CLABSI</th>
            <th class="text-center" colspan="3">CAUTI</th>
            <th class="text-center" colspan="3">VAP</th>
            <th class="text-center" colspan="3">CLABSI</th>
            <th class="text-center" colspan="3">CAUTI</th>
            <th class="text-center" colspan="3">VAP</th>
            <th class="text-center" colspan="3">CLABSI</th>
            <th class="text-center" colspan="3">CAUTI</th>
            <th class="text-center" colspan="3">VAP</th>
            <th class="text-center" colspan="3">CLABSI</th>
        </tr>
        <tr>
            <td class="align-middle">Jumlah Kasus</td>
            <td class="align-middle">Jumlah lama hari pemakaian kateter urin menetap</td>
            <td class="align-middle">Insiden</td>
            <td class="align-middle">Jumlah Kasus</td>
            <td class="align-middle">Jumlah lama hari pemakaian ventilator</td>
            <td class="align-middle">Insiden</td>
            <td class="align-middle">Jumlah Kasus</td>
            <td class="align-middle">Jumlah lama hari pemakaian kateter vena sentral</td>
            <td class="align-middle">Insiden</td>
            <td class="align-middle">Jumlah Kasus</td>
            <td class="align-middle">Jumlah lama hari pemakaian kateter urin menetap</td>
            <td class="align-middle">Insiden</td>
            <td class="align-middle">Jumlah Kasus</td>
            <td class="align-middle">Jumlah lama hari pemakaian ventilator</td>
            <td class="align-middle">Insiden</td>
            <td class="align-middle">Jumlah Kasus</td>
            <td class="align-middle">Jumlah lama hari pemakaian kateter vena sentral</td>
            <td class="align-middle">Insiden</td>
            <td class="align-middle">Jumlah Kasus</td>
            <td class="align-middle">Jumlah lama hari pemakaian kateter urin menetap</td>
            <td class="align-middle">Insiden</td>
            <td class="align-middle">Jumlah Kasus</td>
            <td class="align-middle">Jumlah lama hari pemakaian ventilator</td>
            <td class="align-middle">Insiden</td>
            <td class="align-middle">Jumlah Kasus</td>
            <td class="align-middle">Jumlah lama hari pemakaian kateter vena sentral</td>
            <td class="align-middle">Insiden</td>
            <td class="align-middle">Jumlah Kasus</td>
            <td class="align-middle">Jumlah lama hari pemakaian kateter urin menetap</td>
            <td class="align-middle">Insiden</td>
            <td class="align-middle">Jumlah Kasus</td>
            <td class="align-middle">Jumlah lama hari pemakaian ventilator</td>
            <td class="align-middle">Insiden</td>
            <td class="align-middle">Jumlah Kasus</td>
            <td class="align-middle">Jumlah lama hari pemakaian kateter vena sentral</td>
            <td class="align-middle">Insiden</td>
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
                    $data_icu = $this->models_hais->getDetailLaporan($data->id_data_hais, 'data_hais_detail_ruangan', 'id_ruangan', 6);
                    $data_hcu = $this->models_hais->getDetailLaporan($data->id_data_hais, 'data_hais_detail_ruangan', 'id_ruangan', 7);
                    $data_picu = $this->models_hais->getDetailLaporan($data->id_data_hais, 'data_hais_detail_ruangan', 'id_ruangan', 11);
                    $data_nicu = $this->models_hais->getDetailLaporan($data->id_data_hais, 'data_hais_detail_ruangan', 'id_ruangan', 10);
                ?>
                <!-- Data Ruangan ICU -->
                <?php if ($data_laporan[0]->ruangan_icu == 1) { ?>
                    <td><?= $data_icu->kasus_cauti ?></td>
                    <td><?= $data_icu->pemakaian_cauti ?></td>
                    <td><?= $data_icu->insiden_cauti ?></td>
                    <td><?= $data_icu->kasus_vap ?></td>
                    <td><?= $data_icu->pemakaian_vap ?></td>
                    <td><?= $data_icu->insiden_vap ?></td>
                    <td><?= $data_icu->kasus_clabsi ?></td>
                    <td><?= $data_icu->pemakaian_clabsi ?></td>
                    <td><?= $data_icu->insiden_clabsi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="9">N/A</td>
                <?php } ?>
                <!-- Data Ruangan HCU -->
                <?php if ($data_laporan[0]->ruangan_hcu == 1) { ?>
                    <td><?= $data_hcu->kasus_cauti ?></td>
                    <td><?= $data_hcu->pemakaian_cauti ?></td>
                    <td><?= $data_hcu->insiden_cauti ?></td>
                    <td><?= $data_hcu->kasus_vap ?></td>
                    <td><?= $data_hcu->pemakaian_vap ?></td>
                    <td><?= $data_hcu->insiden_vap ?></td>
                    <td><?= $data_hcu->kasus_clabsi ?></td>
                    <td><?= $data_hcu->pemakaian_clabsi ?></td>
                    <td><?= $data_hcu->insiden_clabsi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="9">N/A</td>
                <?php } ?>
                <!-- Data Ruangan NICU -->
                <?php if ($data_laporan[0]->ruangan_nicu == 1) { ?>
                    <td><?= $data_nicu->kasus_cauti ?></td>
                    <td><?= $data_nicu->pemakaian_cauti ?></td>
                    <td><?= $data_nicu->insiden_cauti ?></td>
                    <td><?= $data_nicu->kasus_vap ?></td>
                    <td><?= $data_nicu->pemakaian_vap ?></td>
                    <td><?= $data_nicu->insiden_vap ?></td>
                    <td><?= $data_nicu->kasus_clabsi ?></td>
                    <td><?= $data_nicu->pemakaian_clabsi ?></td>
                    <td><?= $data_nicu->insiden_clabsi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="9">N/A</td>
                <?php } ?>
                <!-- Data Ruangan PICU -->
                <?php if ($data_laporan[0]->ruangan_picu == 1) { ?>
                    <td><?= $data_picu->kasus_cauti ?></td>
                    <td><?= $data_picu->pemakaian_cauti ?></td>
                    <td><?= $data_picu->insiden_cauti ?></td>
                    <td><?= $data_picu->kasus_vap ?></td>
                    <td><?= $data_picu->pemakaian_vap ?></td>
                    <td><?= $data_picu->insiden_vap ?></td>
                    <td><?= $data_picu->kasus_clabsi ?></td>
                    <td><?= $data_picu->pemakaian_clabsi ?></td>
                    <td><?= $data_picu->insiden_clabsi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="9">N/A</td>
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
        tableToExcel('table_rekap_laporan', 'Rekap Data Ruangan HAIs')
    })
</script>