<?php 
	if (empty($this->session->userdata("nip"))):
		redirect('admin');
	endif;
?>
<div class="container-fluid">
	<div class="row my-3">
		<div class="col-md float-left">
			<a><h2 class=" content-text">Rekap Data HAIs Periode <?= $periode ?></h2></a>
		</div>
	</div>

    <table class="table table-striped mb-3 table-bordered display" id="table_rekap_laporan" width="100%">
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
                <th class="align-middle border-right">Insiden(%)</th>
                <th class="align-middle border-right">Jumlah Kasus</th>
                <th class="align-middle border-right">Jumlah lama hari pemakaian ventilator</th>
                <th class="align-middle border-right">Insiden(%)</th>
                <th class="align-middle border-right">Jumlah Kasus</th>
                <th class="align-middle border-right">Jumlah lama hari pemakaian kateter vena sentral</th>
                <th class="align-middle border-right">Insiden(%)</th>
            </tr>
        </thead>
        <tbody>
            <tr>
                <th>ICU</th>
                <?php if ($hais->ruangan_icu == 1) { ?>
                    <td class="text-center"><?= $data_icu->kasus_cauti ?></td>
                    <td class="text-center"><?= $data_icu->pemakaian_cauti ?></td>
                    <td class="text-center"><?= $data_icu->insiden_cauti ?></td>
                    <td class="text-center"><?= $data_icu->kasus_vap ?></td>
                    <td class="text-center"><?= $data_icu->pemakaian_vap ?></td>
                    <td class="text-center"><?= $data_icu->insiden_vap ?></td>
                    <td class="text-center"><?= $data_icu->kasus_clabsi ?></td>
                    <td class="text-center"><?= $data_icu->pemakaian_clabsi ?></td>
                    <td class="text-center"><?= $data_icu->insiden_clabsi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="9">N/A</td>
                <?php } ?>
            </tr>
            <tr>
                <th>HCU</th>
                <?php if ($hais->ruangan_hcu == 1) { ?>
                    <td class="text-center"><?= $data_hcu->kasus_cauti ?></td>
                    <td class="text-center"><?= $data_hcu->pemakaian_cauti ?></td>
                    <td class="text-center"><?= $data_hcu->insiden_cauti ?></td>
                    <td class="text-center"><?= $data_hcu->kasus_vap ?></td>
                    <td class="text-center"><?= $data_hcu->pemakaian_vap ?></td>
                    <td class="text-center"><?= $data_hcu->insiden_vap ?></td>
                    <td class="text-center"><?= $data_hcu->kasus_clabsi ?></td>
                    <td class="text-center"><?= $data_hcu->pemakaian_clabsi ?></td>
                    <td class="text-center"><?= $data_hcu->insiden_clabsi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="9">N/A</td>
                <?php } ?>
            </tr>
            <tr>
                <th>NICU</th>
                <?php if ($hais->ruangan_nicu == 1) { ?>
                    <td class="text-center"><?= $data_nicu->kasus_cauti ?></td>
                    <td class="text-center"><?= $data_nicu->pemakaian_cauti ?></td>
                    <td class="text-center"><?= $data_nicu->insiden_cauti ?></td>
                    <td class="text-center"><?= $data_nicu->kasus_vap ?></td>
                    <td class="text-center"><?= $data_nicu->pemakaian_vap ?></td>
                    <td class="text-center"><?= $data_nicu->insiden_vap ?></td>
                    <td class="text-center"><?= $data_nicu->kasus_clabsi ?></td>
                    <td class="text-center"><?= $data_nicu->pemakaian_clabsi ?></td>
                    <td class="text-center"><?= $data_nicu->insiden_clabsi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="9">N/A</td>
                <?php } ?>
            </tr>
            <tr>
                <th>PICU</th>
                <?php if ($hais->ruangan_picu == 1) { ?>
                    <td class="text-center"><?= $data_picu->kasus_cauti ?></td>
                    <td class="text-center"><?= $data_picu->pemakaian_cauti ?></td>
                    <td class="text-center"><?= $data_picu->insiden_cauti ?></td>
                    <td class="text-center"><?= $data_picu->kasus_vap ?></td>
                    <td class="text-center"><?= $data_picu->pemakaian_vap ?></td>
                    <td class="text-center"><?= $data_picu->insiden_vap ?></td>
                    <td class="text-center"><?= $data_picu->kasus_clabsi ?></td>
                    <td class="text-center"><?= $data_picu->pemakaian_clabsi ?></td>
                    <td class="text-center"><?= $data_picu->insiden_clabsi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="9">N/A</td>
                <?php } ?>
            </tr>
        </tbody>
        <tr><td colspan="10"></td></tr>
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
        <tbody>
            <tr>
                <th class="text-center">Bedah Orthopedi (ORIF atau Total Hip Replacement)</th>
                <?php if ($hais->orthopedi == 1) { ?>
                    <td class="text-center"><?= $data_orthopedi->kasus_ssi ?></td>
                    <td class="text-center"><?= $data_orthopedi->tidak_operasi ?></td>
                    <td class="text-center"><?= $data_orthopedi->insiden_ssi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="3">N/A</td>
                <?php } ?>
            </tr>
            <tr>
                <th class="text-center">Seksio Sesaria</th>
                <?php if ($hais->seksio_sesaria == 1) { ?>
                    <td class="text-center"><?= $data_seksio_sesaria->kasus_ssi ?></td>
                    <td class="text-center"><?= $data_seksio_sesaria->tidak_operasi ?></td>
                    <td class="text-center"><?= $data_seksio_sesaria->insiden_ssi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="3">N/A</td>
                <?php } ?>
            </tr>
            <tr>
                <th class="text-center">Apendektomi</th>
                <?php if ($hais->apendektomi == 1) { ?>
                    <td class="text-center"><?= $data_apendektomi->kasus_ssi ?></td>
                    <td class="text-center"><?= $data_apendektomi->tidak_operasi ?></td>
                    <td class="text-center"><?= $data_apendektomi->insiden_ssi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="3">N/A</td>
                <?php } ?>
            </tr>
            <tr>
                <th class="text-center">Herniotomi</th>
                <?php if ($hais->herniotomi == 1) { ?>
                    <td class="text-center"><?= $data_herniotomi->kasus_ssi ?></td>
                    <td class="text-center"><?= $data_herniotomi->tidak_operasi ?></td>
                    <td class="text-center"><?= $data_herniotomi->insiden_ssi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="3">N/A</td>
                <?php } ?>
            </tr>
            <tr>
                <th class="text-center">Katarak</th>
                <?php if ($hais->katarak == 1) { ?>
                    <td class="text-center"><?= $data_katarak->kasus_ssi ?></td>
                    <td class="text-center"><?= $data_katarak->tidak_operasi ?></td>
                    <td class="text-center"><?= $data_katarak->insiden_ssi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="3">N/A</td>
                <?php } ?>
            </tr>
            <tr>
                <th class="text-center">CABG</th>
                <?php if ($hais->cabg == 1) { ?>
                    <td class="text-center"><?= $data_cabg->kasus_ssi ?></td>
                    <td class="text-center"><?= $data_cabg->tidak_operasi ?></td>
                    <td class="text-center"><?= $data_cabg->insiden_ssi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="3">N/A</td>
                <?php } ?>
            </tr>
            <tr>
                <th class="text-center">Tumor Jinak Payudara</th>
                <?php if ($hais->tjp == 1) { ?>
                    <td class="text-center"><?= $data_tjp->kasus_ssi ?></td>
                    <td class="text-center"><?= $data_tjp->tidak_operasi ?></td>
                    <td class="text-center"><?= $data_tjp->insiden_ssi ?></td>
                <?php } else { ?>
                    <td class="text-center" colspan="3">N/A</td>
                <?php } ?>
            </tr>
        </tbody>
    </table>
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
        tableToExcel('table_rekap_laporan', 'Rekap Laporan HAIs Periode <?= $periode ?>')
    })
</script>