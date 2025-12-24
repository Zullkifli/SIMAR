<?php 
	if (empty($this->session->userdata("nip"))):
		redirect('admin');
	endif;
	
	$databulan=$this->db->query("SELECT * FROM bulan order by id")->result_array();
	$datatahun=$this->db->query("SELECT * FROM tahun")->result_array();
?>

<div class="container-fluid">
	<!-- <div class="row">
		<div class="col-md-12">
			<div class="card">
				<div class="card-body">
					<?php echo '<pre>';
						print_r($this->session->userdata());
					echo '<pre>'; ?>
				</div>
			</div>
		</div>
	</div> -->

	<div class="row my-3">
		<div class="col-md float-left">
			<a><h2 class=" content-text">Rekap Laporan HAIs</h2></a>
		</div>
		<div class="col-md float-right">
			<form action="" method="post" accept-charset="utf-8">
				<div class="input-group">
					<select class="list-dt form-control contont-text fa-search" name="bulan" id="bulan" onkeyup="myFunction()" onchange="checkFilterBulan(this.value)">
						<option selected value="">Pilih Bulan</option>
						<?php foreach ($databulan as $bln) : ?>
							<option value="<?=$bln['bulan']?>"<?= $bulan == $bln['bulan'] ? 'selected' : ''; ?>><?=$bln['bulan']?></option>
						<?php endforeach; ?>
					</select>
					
					<select class="list-dt form-control mx-4 contont-text fa-search" name="tahun" id="tahun" onkeyup="myFunction()" onchange="checkFilterTahun(this.value)">
						<option selected value=''>Pilih Tahun</option>
						<?php foreach ($datatahun as $thn) : ?>
							<option value="<?=$thn['tahun']?>"<?= $tahun == $thn['tahun'] ? 'selected' : ''; ?>><?=$thn['tahun']?></option>
						<?php endforeach; ?>
					</select>

					<div class="input-group-append">
						<button class="btn btn-info" type="submit" name="filter_data"><i class="fas fa-fw fa-search"></i></button>
					</div>
				</div>
			</form>
		</div>
	</div>

	<div class="row mb-3">
		<div class="col-md">
			<!-- <button type="download" name="download" onclick="alert('Fitur Download Excel Laporan HAIs masih dalam tahap pengembangan.')" class="btn btn-success btn-form float-right ml-2" id="download">Download Excel</button> -->
			<form action="<?= site_url('admin/download_excel_laporan_hais')?>" method="post" accept-charset="utf-8">
				<input type="hidden" name="filter_bulan" id="filter_bulan" value="<?= $bulan ?>">
				<input type="hidden" name="filter_tahun" id="filter_tahun" value="<?= $tahun ?>">
				<button class="btn btn-success btn-form float-right ml-2" type="submit" name="filter_data">Download Excel</button>
			</form>
			<!-- <a class="btn btn-success btn-form float-right ml-2" href="<?= base_url('admin/download_excel_laporan_hais') ?>">Download Excel</a> -->
		</div>
	</div>

	<div class="row">
		<div class="col">
			<table class="table table-bordered mb-4" id="tbl_laporan_hais" style="max-height:600px;">
				<thead >
					<tr align="center">
						<th class="align-middle border-right border-left">No</th>
						<th class="align-middle border-right">Kode RS</th>
						<th class="align-middle border-right">Nama RS</th>
						<th class="align-middle border-right">Periode Laporan</th>
						<th class="align-middle border-right">Akreditasi</th>
						<th class="align-middle border-right">Jumlah TT</th>
						<th class="align-middle border-right">Data Ruangan</th>
						<th class="align-middle border-right">Data SSI</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($data_laporan)): ?>
						<?php $x = 1; ?>
						<?php foreach ($data_laporan as $data): ?>
							<tr align="center">
								<td><?= $x++ ?></td>
								<td><?= $data->kode_rs ?></td>
								<td><?= $data->nama_rs ?></td>
								<td><?= $data->periode ?></td>
								<td><?= $data->akreditasi ?></td>
								<td><?= $data->jumlah_tt ?></td>
								<td><button type="button" class="btn btn-sm btn-secondary dataRuangan" data-id="<?= $data->id ?>" data-periode="<?= $data->periode ?>"><i class="fas fa-fw fa-eye"></i> Detail Data Ruangan</button></td>
								<td><button type="button" class="btn btn-sm btn-secondary dataSSI" data-id="<?= $data->id ?>" data-periode="<?= $data->periode ?>"><i class="fas fa-fw fa-eye"></i> Detail Data SSI</button></td>
							</tr>
						<?php endforeach; ?>
					<?php else: ?>
						<tr align="center">
							<td colspan="7">Belum ada Laporan HAIs yang diinput.</td>
						</tr>
					<?php endif; ?>
				</tbody>
			</table>
			
			<?= $this->pagination->create_links(); ?>
		</div>
	</div>

	<div class="modal fade" id="detailDataSSI" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-dialog-centered  modal-lg" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLongTitle">Detail Data Tindakan Operasi RS - Periode <span id="periodeLaporanSSI"></span></h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				
				<div class="modal-body">
					<table class="table table-bordered table-hover">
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
						<tbody id="tbodySSI">
							<tr class="text-center">
								<td class="align-middle border-right border-left" colspan="4">Sedang mengambil data...</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
	
	<div class="modal fade" id="detailDataRuangan" tabindex="-1" role="dialog">
		<div class="modal-dialog modal-dialog-centered modal-xl" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="exampleModalLongTitle">Detail Data Ruangan - Periode <span id="periodeLaporan"></span></h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				
				<div class="modal-body">
					<table class="table table-bordered table-hover">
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
								<th class="align-middle border-right">Insiden</th>
								<th class="align-middle border-right">Jumlah Kasus</th>
								<th class="align-middle border-right">Jumlah lama hari pemakaian ventilator</th>
								<th class="align-middle border-right">Insiden</th>
								<th class="align-middle border-right">Jumlah Kasus</th>
								<th class="align-middle border-right">Jumlah lama hari pemakaian kateter vena sentral</th>
								<th class="align-middle border-right">Insiden</th>
							</tr>
						</thead>
						<tbody id="tbodyRuangan">
							<tr class="text-center">
								<td class="align-middle border-right border-left" colspan="10">Sedang mengambil data...</td>
							</tr>
						</tbody>
					</table>
				</div>
			</div>
		</div>
	</div>
</div>
</div>
</div>
</div>

<script type="text/javascript">
	function checkFilterBulan(value) {
		$("#filter_bulan").val(value)
	}

	function checkFilterTahun(value) {
		$("#filter_tahun").val(value)
	}

	$(".dataSSI").click(function() {
		var id = $(this).attr('data-id');
		var periode = $(this).attr('data-periode');

		$('#periodeLaporanSSI').text(periode)

		$.post('<?php echo site_url('admin/get_detail_laporan_hais')?>', {idData:id, tabel: 'ssi'}, function(data) {
			const datas = JSON.parse(data);
			const dataApendektomi = datas.data_apendektomi;
			const dataCabg = datas.data_cabg;
			const dataHerniotomi = datas.data_herniotomi;
			const dataKatarak = datas.data_katarak;
			const dataOrthopedi = datas.data_orthopedi;
			const dataSeksioSesaria = datas.data_seksio_sesaria;
			const dataTjp = datas.data_tjp;
			let tbodyHTML = '';
			
			if (data) {
				if (dataOrthopedi) {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Bedah Orthopedi (ORIF atau Total Hip Replacement)</th>
							<td class="align-middle border-right">${dataOrthopedi.kasus_ssi == 0 && dataOrthopedi.tidak_operasi == 0 ? 'Nihil' : dataOrthopedi.kasus_ssi}</td>
							<td class="align-middle border-right">${dataOrthopedi.kasus_ssi == 0 && dataOrthopedi.tidak_operasi == 0 ? 'Nihil' : dataOrthopedi.tidak_operasi}</td>
							<td class="align-middle border-right">${dataOrthopedi.kasus_ssi == 0 && dataOrthopedi.tidak_operasi == 0 ? 'Nihil' : dataOrthopedi.insiden_ssi + '%'}</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Bedah Orthopedi (ORIF atau Total Hip Replacement)</th>
							<td class="align-middle border-right border-left" colspan="3">Data tidak ditemukan.</td>
						</tr>
					`;
				}
					
				if (dataSeksioSesaria) {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Seksio Sesaria</th>
							<td class="align-middle border-right">${dataSeksioSesaria.kasus_ssi == 0 && dataSeksioSesaria.tidak_operasi == 0 ? 'Nihil' : dataSeksioSesaria.kasus_ssi}</td>
							<td class="align-middle border-right">${dataSeksioSesaria.kasus_ssi == 0 && dataSeksioSesaria.tidak_operasi == 0 ? 'Nihil' : dataSeksioSesaria.tidak_operasi}</td>
							<td class="align-middle border-right">${dataSeksioSesaria.kasus_ssi == 0 && dataSeksioSesaria.tidak_operasi == 0 ? 'Nihil' : dataSeksioSesaria.insiden_ssi + '%'}</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Seksio Sesaria</th>
							<td class="align-middle border-right border-left" colspan="3">Data tidak ditemukan.</td>
						</tr>
					`;
				}

				if (dataApendektomi) {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Apendektomi</th>
							<td class="align-middle border-right">${dataApendektomi.kasus_ssi == 0 && dataApendektomi.tidak_operasi == 0 ? 'Nihil' : dataApendektomi.kasus_ssi}</td>
							<td class="align-middle border-right">${dataApendektomi.kasus_ssi == 0 && dataApendektomi.tidak_operasi == 0 ? 'Nihil' : dataApendektomi.tidak_operasi}</td>
							<td class="align-middle border-right">${dataApendektomi.kasus_ssi == 0 && dataApendektomi.tidak_operasi == 0 ? 'Nihil' : dataApendektomi.insiden_ssi + '%'}</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Apendektomi</th>
							<td class="align-middle border-right border-left" colspan="3">Data tidak ditemukan.</td>
						</tr>
					`;
				}

				if (dataHerniotomi) {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Herniotomi</th>
							<td class="align-middle border-right">${dataHerniotomi.kasus_ssi == 0 && dataHerniotomi.tidak_operasi == 0 ? 'Nihil' : dataHerniotomi.kasus_ssi}</td>
							<td class="align-middle border-right">${dataHerniotomi.kasus_ssi == 0 && dataHerniotomi.tidak_operasi == 0 ? 'Nihil' : dataHerniotomi.tidak_operasi}</td>
							<td class="align-middle border-right">${dataHerniotomi.kasus_ssi == 0 && dataHerniotomi.tidak_operasi == 0 ? 'Nihil' : dataHerniotomi.insiden_ssi + '%'}</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Herniotomi</th>
							<td class="align-middle border-right border-left" colspan="3">Data tidak ditemukan.</td>
						</tr>
					`;
				}
					
				if (dataKatarak) {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Katarak</th>
							<td class="align-middle border-right">${dataKatarak.kasus_ssi == 0 && dataKatarak.tidak_operasi == 0 ? 'Nihil' : dataKatarak.kasus_ssi}</td>
							<td class="align-middle border-right">${dataKatarak.kasus_ssi == 0 && dataKatarak.tidak_operasi == 0 ? 'Nihil' : dataKatarak.tidak_operasi}</td>
							<td class="align-middle border-right">${dataKatarak.kasus_ssi == 0 && dataKatarak.tidak_operasi == 0 ? 'Nihil' : dataKatarak.insiden_ssi + '%'}</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Katarak</th>
							<td class="align-middle border-right border-left" colspan="3">Data tidak ditemukan.</td>
						</tr>
					`;
				}

				if (dataCabg) {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">CABG</th>
							<td class="align-middle border-right">${dataCabg.kasus_ssi == 0 && dataCabg.tidak_operasi == 0 ? 'Nihil' : dataCabg.kasus_ssi}</td>
							<td class="align-middle border-right">${dataCabg.kasus_ssi == 0 && dataCabg.tidak_operasi == 0 ? 'Nihil' : dataCabg.tidak_operasi}</td>
							<td class="align-middle border-right">${dataCabg.kasus_ssi == 0 && dataCabg.tidak_operasi == 0 ? 'Nihil' : dataCabg.insiden_ssi + '%'}</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">CABG</th>
							<td class="align-middle border-right border-left" colspan="3">Data tidak ditemukan.</td>
						</tr>
					`;
				}
				
				if (dataTjp) {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Tumor Jinak Payudara</th>
							<td class="align-middle border-right">${dataTjp.kasus_ssi == 0 && dataTjp.tidak_operasi == 0 ? 'Nihil' : dataTjp.kasus_ssi}</td>
							<td class="align-middle border-right">${dataTjp.kasus_ssi == 0 && dataTjp.tidak_operasi == 0 ? 'Nihil' : dataTjp.tidak_operasi}</td>
							<td class="align-middle border-right">${dataTjp.kasus_ssi == 0 && dataTjp.tidak_operasi == 0 ? 'Nihil' : dataTjp.insiden_ssi + '%'}</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Tumor Jinak Payudara</th>
							<td class="align-middle border-right border-left" colspan="3">Data tidak ditemukan.</td>
						</tr>
					`;
				}

				setTimeout(function() {
					$('#tbodySSI').empty();
					$('#tbodySSI').html(tbodyHTML);
				}, 2500)
			} else {
				setTimeout(function() {
					tbodyHTML += '<tr class="text-center"><td class="align-middle border-right border-left" colspan="10">Maaf, terjadi kesalahan dalam pengambilan data.</td></tr>'
					$('#tbodySSI').empty();
					$('#tbodySSI').html(tbodyHTML);
				}, 2500)
			}
		});

		$("#detailDataSSI").modal();
	})
	
	$(".dataRuangan").click(function() {
		var id = $(this).attr('data-id');
		var periode = $(this).attr('data-periode');

		$('#periodeLaporan').text(periode)

		$.post('<?php echo site_url('admin/get_detail_laporan_hais')?>', {idData:id, tabel: 'ruangan'}, function(data) {
			const datas = JSON.parse(data);
			const dataIcu = datas.data_icu;
			const dataHcu = datas.data_hcu;
			const dataNicu = datas.data_nicu;
			const dataPicu = datas.data_picu;
			let tbodyHTML = '';

			if (data) {
				tbodyHTML += `
					<tr class="text-center">
						<th class="align-middle border-right border-left">ICU</th>
						<td class="align-middle border-right">${dataIcu.kasus_cauti == 0 && dataIcu.pemakaian_cauti == 0 ? 'Nihil' : dataIcu.kasus_cauti}</td>
						<td class="align-middle border-right">${dataIcu.pemakaian_cauti == 0 && dataIcu.kasus_cauti == 0 ? 'Nihil' : dataIcu.pemakaian_cauti}</td>
						<td class="align-middle border-right">${dataIcu.kasus_cauti == 0 && dataIcu.pemakaian_cauti == 0 ? 'Nihil' : dataIcu.insiden_cauti}</td>
						<td class="align-middle border-right">${dataIcu.kasus_vap == 0 && dataIcu.pemakaian_vap == 0 ? 'Nihil' : dataIcu.kasus_vap}</td>
						<td class="align-middle border-right">${dataIcu.pemakaian_vap == 0 && dataIcu.kasus_vap == 0 ? 'Nihil' : dataIcu.pemakaian_vap}</td>
						<td class="align-middle border-right">${dataIcu.pemakaian_vap == 0 && dataIcu.kasus_vap == 0 ? 'Nihil' : dataIcu.insiden_vap}</td>
						<td class="align-middle border-right">${dataIcu.kasus_clabsi == 0 && dataIcu.pemakaian_clabsi == 0 ? 'Nihil' : dataIcu.kasus_clabsi}</td>
						<td class="align-middle border-right">${dataIcu.pemakaian_clabsi == 0 && dataIcu.kasus_clabsi == 0 ? 'Nihil' : dataIcu.pemakaian_clabsi}</td>
						<td class="align-middle border-right">${dataIcu.kasus_clabsi == 0 && dataIcu.pemakaian_clabsi == 0 ? 'Nihil' : dataIcu.insiden_clabsi}</td>
					</tr>
					<tr class="text-center">
						<th class="align-middle border-right border-left">HCU</th>
						<td class="align-middle border-right">${dataHcu.kasus_cauti == 0 && dataHcu.pemakaian_cauti == 0 ? 'Nihil' : dataHcu.kasus_cauti}</td>
						<td class="align-middle border-right">${dataHcu.pemakaian_cauti == 0 && dataHcu.kasus_cauti == 0 ? 'Nihil' : dataHcu.pemakaian_cauti}</td>
						<td class="align-middle border-right">${dataHcu.kasus_cauti == 0 && dataHcu.pemakaian_cauti == 0 ? 'Nihil' : dataHcu.insiden_cauti}</td>
						<td class="align-middle border-right">${dataHcu.kasus_vap == 0 && dataHcu.pemakaian_vap == 0 ? 'Nihil' : dataHcu.kasus_vap}</td>
						<td class="align-middle border-right">${dataHcu.pemakaian_vap == 0 && dataHcu.kasus_vap == 0 ? 'Nihil' : dataHcu.pemakaian_vap}</td>
						<td class="align-middle border-right">${dataHcu.pemakaian_vap == 0 && dataHcu.kasus_vap == 0 ? 'Nihil' : dataHcu.insiden_vap}</td>
						<td class="align-middle border-right">${dataHcu.kasus_clabsi == 0 && dataHcu.pemakaian_clabsi == 0 ? 'Nihil' : dataHcu.kasus_clabsi}</td>
						<td class="align-middle border-right">${dataHcu.pemakaian_clabsi == 0 && dataHcu.kasus_clabsi == 0 ? 'Nihil' : dataHcu.pemakaian_clabsi}</td>
						<td class="align-middle border-right">${dataHcu.kasus_clabsi == 0 && dataHcu.pemakaian_clabsi == 0 ? 'Nihil' : dataHcu.insiden_clabsi}</td>
					</tr>
					<tr class="text-center">
						<th class="align-middle border-right border-left">NICU</th>
						<td class="align-middle border-right">${dataNicu.kasus_cauti == 0 && dataNicu.pemakaian_cauti == 0 ? 'Nihil' : dataNicu.kasus_cauti}</td>
						<td class="align-middle border-right">${dataNicu.pemakaian_cauti == 0 && dataNicu.kasus_cauti == 0 ? 'Nihil' : dataNicu.pemakaian_cauti}</td>
						<td class="align-middle border-right">${dataNicu.kasus_cauti == 0 && dataNicu.pemakaian_cauti == 0 ? 'Nihil' : dataNicu.insiden_cauti}</td>
						<td class="align-middle border-right">${dataNicu.kasus_vap == 0 && dataNicu.pemakaian_vap == 0 ? 'Nihil' : dataNicu.kasus_vap}</td>
						<td class="align-middle border-right">${dataNicu.pemakaian_vap == 0 && dataNicu.kasus_vap == 0 ? 'Nihil' : dataNicu.pemakaian_vap}</td>
						<td class="align-middle border-right">${dataNicu.pemakaian_vap == 0 && dataNicu.kasus_vap == 0 ? 'Nihil' : dataNicu.insiden_vap}</td>
						<td class="align-middle border-right">${dataNicu.kasus_clabsi == 0 && dataNicu.pemakaian_clabsi == 0 ? 'Nihil' : dataNicu.kasus_clabsi}</td>
						<td class="align-middle border-right">${dataNicu.pemakaian_clabsi == 0 && dataNicu.kasus_clabsi == 0 ? 'Nihil' : dataNicu.pemakaian_clabsi}</td>
						<td class="align-middle border-right">${dataNicu.kasus_clabsi == 0 && dataNicu.pemakaian_clabsi == 0 ? 'Nihil' : dataNicu.insiden_clabsi}</td>
					</tr>
					<tr class="text-center">
						<th class="align-middle border-right border-left">PICU</th>
						<td class="align-middle border-right">${dataPicu.kasus_cauti == 0 && dataPicu.pemakaian_cauti == 0 ? 'Nihil' : dataPicu.kasus_cauti}</td>
						<td class="align-middle border-right">${dataPicu.pemakaian_cauti == 0 && dataPicu.kasus_cauti == 0 ? 'Nihil' : dataPicu.pemakaian_cauti}</td>
						<td class="align-middle border-right">${dataPicu.kasus_cauti == 0 && dataPicu.pemakaian_cauti == 0 ? 'Nihil' : dataPicu.insiden_cauti}</td>
						<td class="align-middle border-right">${dataPicu.kasus_vap == 0 && dataPicu.pemakaian_vap == 0 ? 'Nihil' : dataPicu.kasus_vap}</td>
						<td class="align-middle border-right">${dataPicu.pemakaian_vap == 0 && dataPicu.kasus_vap == 0 ? 'Nihil' : dataPicu.pemakaian_vap}</td>
						<td class="align-middle border-right">${dataPicu.pemakaian_vap == 0 && dataPicu.kasus_vap == 0 ? 'Nihil' : dataPicu.insiden_vap}</td>
						<td class="align-middle border-right">${dataPicu.kasus_clabsi == 0 && dataPicu.pemakaian_clabsi == 0 ? 'Nihil' : dataPicu.kasus_clabsi}</td>
						<td class="align-middle border-right">${dataPicu.pemakaian_clabsi == 0 && dataPicu.kasus_clabsi == 0 ? 'Nihil' : dataPicu.pemakaian_clabsi}</td>
						<td class="align-middle border-right">${dataPicu.kasus_clabsi == 0 && dataPicu.pemakaian_clabsi == 0 ? 'Nihil' : dataPicu.insiden_clabsi}</td>
					</tr>
				`;

				setTimeout(function() {
					$('#tbodyRuangan').empty();
					$('#tbodyRuangan').html(tbodyHTML);
				}, 2500)
			} else {
				setTimeout(function() {
					tbodyHTML += '<tr class="text-center"><td class="align-middle border-right border-left" colspan="10">Maaf, terjadi kesalahan dalam pengambilan data.</td></tr>'
					$('#tbodyRuangan').empty();
					$('#tbodyRuangan').html(tbodyHTML);
				}, 2500)
			}
		});

		$("#detailDataRuangan").modal();
	})

	$("#detailDataRuangan").on("hidden.bs.modal", function () {
		$('#periodeLaporan').text('')
		var tbodyHTML = '<tr class="text-center"><td class="align-middle border-right border-left" colspan="10">Sedang mengambil data...</td></tr>'
		$('#tbodyRuangan').empty();
		$('#tbodyRuangan').html(tbodyHTML);
	});
	
	$("#detailDataSSI").on("hidden.bs.modal", function () {
		$('#periodeLaporanSSI').text('')
		var tbodyHTML = '<tr class="text-center"><td class="align-middle border-right border-left" colspan="10">Sedang mengambil data...</td></tr>'
		$('#tbodySSI').empty();
		$('#tbodySSI').html(tbodyHTML);
	});
</script>