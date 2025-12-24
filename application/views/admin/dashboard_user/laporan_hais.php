<?php
if (empty($this->session->userdata("nip"))):
	redirect('admin');
endif;

$databulan = $this->db->query("SELECT * FROM bulan order by id")->result_array();
$datatahun = $this->db->query("SELECT * FROM tahun")->result_array();
?>

<style>
	.footer {
		position: absolute;
		bottom: 10px;
		width: 100%;
		text-align: center;
		color: #fff;
		background: linear-gradient(135deg, #16b3ab, #d2dc03);
		padding: 10px 0;
		box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
		font-family: 'Arial', sans-serif;
	}

	.footer p {
		margin: 0;
		font-size: 1rem;
		letter-spacing: 0.5px;
		animation: fadeIn 3s ease-in-out;
	}

	@keyframes fadeIn {
		0% {
			opacity: 0;
		}

		100% {
			opacity: 1;
		}
	}

	.maskot {
		position: fixed;
		bottom: 65px;
		right: 20px;
		width: 100px;
		/* Sesuaikan ukuran sesuai kebutuhan Anda */
		height: auto;
		z-index: 1000;
		/* Pastikan maskot berada di atas elemen lain */
		animation: bounce 2s infinite;
	}
</style>

<div class="container-fluid">
	<div class="row my-3">
		<div class="col-md float-left">
			<a>
				<h2 class=" content-text">Rekap Laporan HAIs</h2>
			</a>
		</div>
		<div class="col-md float-right">
			<form action="" method="post" accept-charset="utf-8">
				<div class="input-group">
					<select class="list-dt form-control mx-4 contont-text fa-search" name="tahun" id="tahun" onkeyup="myFunction()" onchange="checkFilterTahun(this.value)">
						<option selected value=''>Pilih Tahun</option>
						<?php foreach ($datatahun as $thn) : ?>
							<option value="<?= $thn['tahun'] ?>" <?= $tahun == $thn['tahun'] ? 'selected' : ''; ?>><?= $thn['tahun'] ?></option>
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
			<a href="<?= base_url('admin/form_laporan_hais') ?>" class="btn btn-primary btn-form float-right">Input Laporan</a>
		</div>
	</div>

	<div class="row">
		<div class="col">
			<table class="table table-bordered mb-4" id="tbl_laporan_hais" style="max-height:600px;">
				<thead>
					<tr align="center">
						<th class="align-middle border-right border-left">No</th>
						<th class="align-middle border-right">Periode Laporan</th>
						<!-- <th class="align-middle border-right">Akreditasi</th>
						<th class="align-middle border-right">Jumlah TT</th> -->
						<th class="align-middle border-right">Data Ruangan</th>
						<th class="align-middle border-right">Data SSI</th>
						<th class="align-middle border-right">Aksi</th>
					</tr>
				</thead>
				<tbody>
					<?php if (!empty($data_laporan)): ?>
						<?php $x = 1; ?>
						<?php foreach ($data_laporan as $data): ?>
							<tr align="center">
								<td><?= $x++ ?></td>
								<td><?= $data->periode ?></td>
								<!-- <td><?= $data->akreditasi ?></td>
								<td><?= $data->jumlah_tt ?></td> -->
								<td><button type="button" class="btn btn-sm btn-secondary dataRuangan" data-id="<?= $data->id ?>" data-periode="<?= $data->periode ?>"><i class="fas fa-fw fa-eye"></i> Detail Data Ruangan</button></td>
								<td><button type="button" class="btn btn-sm btn-secondary dataSSI" data-id="<?= $data->id ?>" data-periode="<?= $data->periode ?>"><i class="fas fa-fw fa-eye"></i> Detail Data SSI</button></td>
								<td>
									<!-- <form action="<?= site_url('admin/download_excel_laporan_hais_user') ?>" method="post" accept-charset="utf-8"> -->
									<form action="<?= site_url('hais/download_laporan_user') ?>" method="post" accept-charset="utf-8">
										<input type="hidden" name="periode" id="periode" value="<?= $data->periode ?>">
										<input type="hidden" name="id" id="id" value="<?= $data->id ?>">
										<button class="btn btn-success btn-sm" type="submit" name="filter_data"><i class="fas fa-fw fa-file-excel"></i> Excel</button>
										<?php
										$periodeArray = explode(' ', $data->periode);
										if ($periode != $periodeArray[0]) {
											// if ($data->periode != "Mei 2025" && $data->periode != "Juni 2025" && $data->periode != "Juli 2025") {
											echo '';
										} else {
										?>
											<a id="editData" href="<?= base_url('admin/form_laporan_hais/' . $data->id) ?>" class="btn btn-sm btn-warning text-white"><i class="fas fa-fw fa-pen"></i> Edit</a>
											<button type="button" class="btn btn-sm btn-danger deleteData" data-id="<?= $data->id ?>"><i class="fas fa-fw fa-trash"></i> Hapus</button>
										<?php } ?>
									</form>
								</td>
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
								<th class="align-middle border-right">Insiden(%)</th>
								<th class="align-middle border-right">Jumlah Kasus</th>
								<th class="align-middle border-right">Jumlah lama hari pemakaian ventilator</th>
								<th class="align-middle border-right">Insiden(%)</th>
								<th class="align-middle border-right">Jumlah Kasus</th>
								<th class="align-middle border-right">Jumlah lama hari pemakaian kateter vena sentral</th>
								<th class="align-middle border-right">Insiden(%)</th>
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

	<!-- <div class="modal fade" id="announcementModal" tabindex="-1" role="dialog">
	<div class="modal-dialog modal-dialog-centered modal-lg" role="document">
		<div class="modal-content" style="
		border-radius:15px;
		border:none;
		background:#f9f9f9;
		box-shadow: 0 10px 25px rgba(0,0,0,0.3);
		-webkit-box-shadow: 0 10px 25px rgba(0,0,0,0.3);
		-moz-box-shadow: 0 10px 25px rgba(0,0,0,0.3);
		">
		
		<div class="modal-header" style="
			background:#28a745;
			color:white;
			border-top-left-radius:15px;
			border-top-right-radius:15px;
			padding:20px;
			position:relative;
		">
			<h5 class="modal-title" id="exampleModalLongTitle" style="margin:0; font-weight:bold;">
			📢 Pengumuman
			</h5>
			<button type="button" class="close" data-dismiss="modal" aria-label="Tutup" style="
			color:white;
			opacity:0.8;
			font-size:1.5rem;
			">
			<span aria-hidden="true">&times;</span>
			</button>
		</div>
		
		<div class="modal-body" style="padding:25px; font-size:16px; color:#333;">
			<p style="margin-bottom:1rem;">
			Mohon maaf atas ketidaknyamanan yang terjadi. Sebelumnya, aplikasi sempat tidak dapat diakses.
			</p>
			<p style="margin-bottom:1rem;">
			Saat ini, pelaporan <strong>INM</strong> dan <strong>HAIs</strong> sudah dapat dilakukan kembali untuk periode <strong>Mei hingga Juni 2025</strong>.
			</p>
			<p style="margin-bottom:1rem;">
			Silakan segera melengkapi laporan yang tertunda.
			</p>
			<p style="margin-bottom:1rem;">
			<strong>Pelaporan akan berakhir pada tanggal 10 Agustus 2025.</strong>
			</p>
			<p style="margin-bottom:2rem;">
			Terima kasih atas pengertian dan kerjasamanya.
			</p>
			<h5 style="text-align:center; font-style:italic; color:#555;">
			~ Tim Informasi dan Humas Setditjen Keslan ~
			</h5>
		</div>

		</div>
	</div>
	</div> -->

</div>
</div>
</div>
</div>

<!-- <div class="footer">
    <marquee>
        <p>Pelaporan data HAIs yang diisikan adalah benar dan Rumah Sakit bertanggung jawab atas data tersebut. waktu penginputan data bulanan, terhitung sejak tanggal 11 sampai tanggal 10 bulan berikutnya.</p>
    </marquee>
	<img src="<?php echo base_url('asset/images/maskot.png'); ?>" class="maskot" alt="Maskot">
</div> -->

<script type="text/javascript">
	$(document).ready(function() {
		$("#announcementModal").modal('show');
	});

	function checkFilterTahun(value) {
		$("#filter_tahun").val(value)
	}

	<?php if ($this->session->flashdata('pesan') == "ditambah"): ?>
		swal({
			title: "Sukses",
			text: "Data berhasil ditambahkan.",
			type: "success",
			showCancelButton: false,
			confirmButtonText: "OK"
		})
	<?php endif ?>

	<?php if ($this->session->flashdata('pesan') == "diupdate"): ?>
		swal({
			title: "Sukses",
			text: "Data berhasil diperbaharui.",
			type: "success",
			showCancelButton: false,
			confirmButtonText: "OK"
		})
	<?php endif ?>

	$(".dataSSI").click(function() {
		var id = $(this).attr('data-id');
		var periode = $(this).attr('data-periode');

		$('#periodeLaporanSSI').text(periode)

		$.post('<?php echo site_url('admin/get_detail_laporan_hais') ?>', {
			idData: id,
			tabel: 'ssi'
		}, function(data) {
			const datas = JSON.parse(data);
			const dataApendektomi = datas.data_apendektomi;
			const dataCabg = datas.data_cabg;
			const dataTjp = datas.data_tjp;
			const dataHerniotomi = datas.data_herniotomi;
			const dataKatarak = datas.data_katarak;
			const dataOrthopedi = datas.data_orthopedi;
			const dataSeksioSesaria = datas.data_seksio_sesaria;
			let tbodyHTML = '';

			if (data) {
				if (dataOrthopedi != 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Bedah Orthopedi (ORIF atau Total Hip Replacement)</th>
							<td class="align-middle border-right">${dataOrthopedi.kasus_ssi}</td>
							<td class="align-middle border-right">${dataOrthopedi.tidak_operasi}</td>
							<td class="align-middle border-right">${dataOrthopedi.insiden_ssi == 0.00 ? 0 : dataOrthopedi.insiden_ssi} %</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Bedah Orthopedi (ORIF atau Total Hip Replacement)</th>
							<td class="align-middle border-right border-left" colspan="3">N/A</td>
						</tr>
					`;
				}

				if (dataSeksioSesaria != 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Seksio Sesaria</th>
							<td class="align-middle border-right">${dataSeksioSesaria.kasus_ssi}</td>
							<td class="align-middle border-right">${dataSeksioSesaria.tidak_operasi}</td>
							<td class="align-middle border-right">${dataSeksioSesaria.insiden_ssi == 0.00 ? 0 : dataSeksioSesaria.insiden_ssi} %</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Seksio Sesaria</th>
							<td class="align-middle border-right border-left" colspan="3">N/A</td>
						</tr>
					`;
				}

				if (dataApendektomi != 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Apendektomi</th>
							<td class="align-middle border-right">${dataApendektomi.kasus_ssi}</td>
							<td class="align-middle border-right">${dataApendektomi.tidak_operasi}</td>
							<td class="align-middle border-right">${dataApendektomi.insiden_ssi == 0.00 ? 0 : dataApendektomi.insiden_ssi} %</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Apendektomi</th>
							<td class="align-middle border-right border-left" colspan="3">N/A</td>
						</tr>
					`;
				}

				if (dataHerniotomi != 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Herniotomi</th>
							<td class="align-middle border-right">${dataHerniotomi.kasus_ssi}</td>
							<td class="align-middle border-right">${dataHerniotomi.tidak_operasi}</td>
							<td class="align-middle border-right">${dataHerniotomi.insiden_ssi == 0.00 ? 0 : dataHerniotomi.insiden_ssi} %</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Herniotomi</th>
							<td class="align-middle border-right border-left" colspan="3">N/A</td>
						</tr>
					`;
				}

				if (dataKatarak != 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Katarak</th>
							<td class="align-middle border-right">${dataKatarak.kasus_ssi}</td>
							<td class="align-middle border-right">${dataKatarak.tidak_operasi}</td>
							<td class="align-middle border-right">${dataKatarak.insiden_ssi == 0.00 ? 0 : dataKatarak.insiden_ssi} %</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Katarak</th>
							<td class="align-middle border-right border-left" colspan="3">N/A</td>
						</tr>
					`;
				}

				if (dataCabg != 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">CABG</th>
							<td class="align-middle border-right">${dataCabg.kasus_ssi}</td>
							<td class="align-middle border-right">${dataCabg.tidak_operasi}</td>
							<td class="align-middle border-right">${dataCabg.insiden_ssi == 0.00 ? 0 : dataCabg.insiden_ssi} %</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">CABG</th>
							<td class="align-middle border-right border-left" colspan="3">N/A</td>
						</tr>
					`;
				}

				if (dataTjp != 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Tumor Jinak Payudara</th>
							<td class="align-middle border-right">${dataTjp.kasus_ssi}</td>
							<td class="align-middle border-right">${dataTjp.tidak_operasi}</td>
							<td class="align-middle border-right">${dataTjp.insiden_ssi == 0.00 ? 0 : dataTjp.insiden_ssi} %</td>
						</tr>
					`;
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">Tumor Jinak Payudara</th>
							<td class="align-middle border-right border-left" colspan="3">N/A</td>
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

		$.post('<?php echo site_url('admin/get_detail_laporan_hais') ?>', {
			idData: id,
			tabel: 'ruangan'
		}, function(data) {
			const datas = JSON.parse(data);
			const dataIcu = datas.data_icu;
			const dataHcu = datas.data_hcu;
			const dataNicu = datas.data_nicu;
			const dataPicu = datas.data_picu;
			let tbodyHTML = '';

			if (data) {
				if (dataIcu == 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">ICU</th>
							<td class="align-middle border-right" colspan="9">N/A</td>
						</tr>
					`
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">ICU</th>
							<td class="align-middle border-right">${dataIcu.kasus_cauti}</td>
							<td class="align-middle border-right">${dataIcu.pemakaian_cauti}</td>
							<td class="align-middle border-right">${dataIcu.insiden_cauti == 0.00 ? 0 : dataIcu.insiden_cauti} %</td>
							<td class="align-middle border-right">${dataIcu.kasus_vap}</td>
							<td class="align-middle border-right">${dataIcu.pemakaian_vap}</td>
							<td class="align-middle border-right">${dataIcu.insiden_vap == 0.00 ? 0 : dataIcu.insiden_vap} %</td>
							<td class="align-middle border-right">${dataIcu.kasus_clabsi}</td>
							<td class="align-middle border-right">${dataIcu.pemakaian_clabsi}</td>
							<td class="align-middle border-right">${dataIcu.insiden_clabsi == 0.00 ? 0 : dataIcu.insiden_clabsi} %</td>
						</tr>
					`
				}

				if (dataHcu == 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">HCU</th>
							<td class="align-middle border-right" colspan="9">N/A</td>
						</tr>
					`
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">HCU</th>
							<td class="align-middle border-right">${dataHcu.kasus_cauti}</td>
							<td class="align-middle border-right">${dataHcu.pemakaian_cauti}</td>
							<td class="align-middle border-right">${dataHcu.insiden_cauti == 0.00 ? 0 : dataHcu.insiden_cauti} %</td>
							<td class="align-middle border-right">${dataHcu.kasus_vap}</td>
							<td class="align-middle border-right">${dataHcu.pemakaian_vap}</td>
							<td class="align-middle border-right">${dataHcu.insiden_vap == 0.00 ? 0 : dataHcu.insiden_vap} %</td>
							<td class="align-middle border-right">${dataHcu.kasus_clabsi}</td>
							<td class="align-middle border-right">${dataHcu.pemakaian_clabsi}</td>
							<td class="align-middle border-right">${dataHcu.insiden_clabsi == 0.00 ? 0 : dataHcu.insiden_clabsi} %</td>
						</tr>
					`
				}

				if (dataNicu == 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">NICU</th>
							<td class="align-middle border-right" colspan="9">N/A</td>
						</tr>
					`
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">NICU</th>
							<td class="align-middle border-right">${dataNicu.kasus_cauti}</td>
							<td class="align-middle border-right">${dataNicu.pemakaian_cauti}</td>
							<td class="align-middle border-right">${dataNicu.insiden_cauti == 0.00 ? 0 : dataNicu.insiden_cauti} %</td>
							<td class="align-middle border-right">${dataNicu.kasus_vap}</td>
							<td class="align-middle border-right">${dataNicu.pemakaian_vap}</td>
							<td class="align-middle border-right">${dataNicu.insiden_vap == 0.00 ? 0 : dataNicu.insiden_vap} %</td>
							<td class="align-middle border-right">${dataNicu.kasus_clabsi}</td>
							<td class="align-middle border-right">${dataNicu.pemakaian_clabsi}</td>
							<td class="align-middle border-right">${dataNicu.insiden_clabsi == 0.00 ? 0 : dataNicu.insiden_clabsi} %</td>
						</tr>
					`
				}

				if (dataPicu == 'N/A') {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">PICU</th>
							<td class="align-middle border-right" colspan="9">N/A</td>
						</tr>
					`
				} else {
					tbodyHTML += `
						<tr class="text-center">
							<th class="align-middle border-right border-left">PICU</th>
							<td class="align-middle border-right">${dataPicu.kasus_cauti}</td>
							<td class="align-middle border-right">${dataPicu.pemakaian_cauti}</td>
							<td class="align-middle border-right">${dataPicu.insiden_cauti == 0.00 ? 0 : dataPicu.insiden_cauti} %</td>
							<td class="align-middle border-right">${dataPicu.kasus_vap}</td>
							<td class="align-middle border-right">${dataPicu.pemakaian_vap}</td>
							<td class="align-middle border-right">${dataPicu.insiden_vap == 0.00 ? 0 : dataPicu.insiden_vap} %</td>
							<td class="align-middle border-right">${dataPicu.kasus_clabsi}</td>
							<td class="align-middle border-right">${dataPicu.pemakaian_clabsi}</td>
							<td class="align-middle border-right">${dataPicu.insiden_clabsi == 0.00 ? 0 : dataPicu.insiden_clabsi} %</td>
						</tr>
					`
				}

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

	$("#detailDataRuangan").on("hidden.bs.modal", function() {
		$('#periodeLaporan').text('')
		var tbodyHTML = '<tr class="text-center"><td class="align-middle border-right border-left" colspan="10">Sedang mengambil data...</td></tr>'
		$('#tbodyRuangan').empty();
		$('#tbodyRuangan').html(tbodyHTML);
	});

	$("#detailDataSSI").on("hidden.bs.modal", function() {
		$('#periodeLaporanSSI').text('')
		var tbodyHTML = '<tr class="text-center"><td class="align-middle border-right border-left" colspan="10">Sedang mengambil data...</td></tr>'
		$('#tbodySSI').empty();
		$('#tbodySSI').html(tbodyHTML);
	});

	$(".deleteData").click(function() {
		var id = $(this).attr('data-id');

		swal({
			title: "Apakah Anda yakin?",
			text: "Data akan dihapus",
			type: "warning",
			showCancelButton: true,
			confirmButtonClass: "btn-danger",
			confirmButtonText: "Ya, Hapus!"
		}, function() {
			$.post('<?php echo site_url('admin/hapus_laporan_hais') ?>', {
				id: id
			}, function(data) {
				swal("Data berhasil dihapus.");
				window.location.href = '<?php echo site_url('admin/laporan_hais') ?>';
			});
		});
	})
</script>