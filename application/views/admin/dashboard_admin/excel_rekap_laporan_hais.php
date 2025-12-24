<?php 
	if (empty($this->session->userdata("nip"))):
		redirect('admin');
	endif;
?>
<div class="container-fluid">
	<div class="row my-3">
		<div class="col-md float-left">
			<a><h2 class=" content-text">Data Excel Rekap Pelaporan HAIs</h2></a>
		</div>
	</div>

<table class="table table-striped mb-3 table-bordered display" id="table_rekap_laporan" width="100%">
    <thead>
        <tr>
            <th>No.</th>
            <th>Id HAIs</th>
            <th>Periode</th>
            <th>Tanggal Lapor</th>
            <th>Kode RS</th>
            <th>Nama RS</th>
            <th>Alamat RS</th>
            <th>Telepon</th>
            <th>Penyelenggara</th>
            <th>Kelas RS</th>
            <th>Jenis RS</th>
            <th>Kab/Kota</th>
            <th>Provinsi</th>
            <th>Kepemilikan</th>
        </tr>
    </thead>
    <tbody>
        <?php $index = 1; ?>
        <?php foreach($data_rs as $data) : ?>
            <tr>
                <td><?= $index++; ?></td>
                <!-- <td><?= $data->id_data_hais ?></td>
                <td><?= $data->periode ?></td>
                <td><?= $data->tanggal ?></td> -->
                <?php $data_laporan = $this->models_hais->getLaporanAdmin($data->Propinsi, $bulan, $tahun); ?>
                <?php if (!empty($data_laporan)): ?>
                    <?php $data_laporan = $data_laporan[0]; ?>
                    <td><?= $data_laporan->id ?></td>
                    <td><?= $data_laporan->periode ?></td>
                    <td><?= $data_laporan->tanggal ?></td>
                <?php else: ?>
                    <td colspan="3">Tidak Lapor</td>
                <?php endif; ?>
                <td><?= $data->Propinsi ?></td>
                <td><?= $data->RUMAH_SAKIT ?></td>
                <td><?= $data->ALAMAT ?></td>
                <td><?= $data->TELEPON ?></td>
                <td><?= $data->NAMA_PENYELENGGARA ?></td>
                <td><?= $data->KLS_RS ?></td>
                <td><?= $data->jenis ?></td>
                <td><?= $data->nama_kota ?></td>
                <td><?= $data->nama_provinsi ?></td>
                <td><?= $data->kepemilikan ?></td>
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
        tableToExcel('table_rekap_laporan', 'Rekap Pelaporan HAIs')
    })
</script>