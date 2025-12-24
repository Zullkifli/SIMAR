<?php if (empty($this->session->userdata("nip"))): ?>
	<?php redirect('admin'); ?>
<?php endif ?>
<?php $this->load->model('model_tahunan_user'); ?>
<div class="container-fluid">
	<div class="row mb-3">
		<div class="col-md float-left">
			<a>
				<h2 class="mt-4 content-text">Rekap Tahunan INM</h2>
			</a>
		</div>

		<div class="col-md float-right">
			<form action="" method="post" accept-charset="utf-8">
				<div class="input-group mt-4">
					<select class="list-dt form-control ml-4 contont-text fa-search" name="tahun_awal" id="tahun_awal" onkeyup="myFunction()">
						<option selected value=''>Pilih Tahun Awal</option>
						<?php foreach ($datatahun as $thn) : ?>
							<option value="<?= $thn['tahun'] ?>" <?= $tahunAwal == $thn['tahun'] ? 'selected' : ''; ?>><?= $thn['tahun'] ?></option>
						<?php endforeach; ?>
					</select>

					<select class="list-dt form-control ml-4 contont-text fa-search" name="tahun_akhir" id="tahun_akhir" onkeyup="myFunction()">
						<option selected value=''>Pilih Tahun Akhir</option>
						<?php foreach ($datatahun as $thn) : ?>
							<option value="<?= $thn['tahun'] ?>" <?= $tahunAkhir == $thn['tahun'] ? 'selected' : ''; ?>><?= $thn['tahun'] ?></option>
						<?php endforeach; ?>
					</select>

					<div class="input-group-append">
						<button class="btn btn-info" type="submit" name="search_tahun"><i class="fas fa-fw fa-search"></i></button>
						<a href="<?= base_url('admin/monitoring_pelaporan_user'); ?>" class="btn btn-secondary ml-2">
							<i class="fas fa-fw fa-undo"></i> Kembali
						</a>
					</div>
				</div>
			</form>
		</div>
	</div>
	<div class="row-table slideout-table h-auto">
		<div class="col">

			<table class="table table-striped mb-4 maintable thtable" style="height:600px;" id="table_thn_user">
				<thead>
					<tr align="center">
						<th class="align-middle border-right border-left" scope="col" rowspan="2">No</th>
						<th class="align-middle border-right" scope="col" rowspan="2">Kode RS</th>
						<th class="align-middle border-right" scope="col" rowspan="2">Nama RS</th>
						<th class="align-middle border-right" scope="col" rowspan="2">Tahun</th>
						<th class="align-middle border-right" scope="col" colspan="13">Kepatuhan Kebersihan Tangan (>=85%)</th>
						<th class="align-middle border-right" scope="col" colspan="13">Kepatuhan penggunaan Alat Pelindung Diri (100%)</th>
						<th class="align-middle border-right" scope="col" colspan="13">Kepatuhan identifikasi pasien (100%)</th>
						<th class="align-middle border-right" scope="col" colspan="13"> Waktu tanggap seksio sesarea emergensi (>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="13">Waktu tunggu rawat jalan(>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="13">Penundaan operasi elektif (<5%)< /th>
						<th class="align-middle border-right" scope="col" colspan="13">Kepatuhan waktu visite dokter (>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="13">Pelaporan hasil kritis laboratorium (100%)</th>
						<th class="align-middle border-right" scope="col" colspan="13">Kepatuhan Penggunaan Formularium Nasional/Formularium Nasional (>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="13">Kepatuhan terhadap clinical pathway (>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="13">Kepatuhan upaya pencegahan risiko pasien jatuh (100%)</th>
						<th class="align-middle border-right" scope="col" colspan="13">Kecepatan waktu tanggap komplain (>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="13">Kepuasan pasien (>76.61%)</th>
					</tr>
					<tr align="center">
						<th class="align-middle border-right" scope="col">Jan</th>
						<th class="align-middle border-right" scope="col">Feb</th>
						<th class="align-middle border-right" scope="col">Mar</th>
						<th class="align-middle border-right" scope="col">Apr</th>
						<th class="align-middle border-right" scope="col">Mei</th>
						<th class="align-middle border-right" scope="col">Jun</th>
						<th class="align-middle border-right" scope="col">Jul</th>
						<th class="align-middle border-right" scope="col">Agt</th>
						<th class="align-middle border-right" scope="col">Sep</th>
						<th class="align-middle border-right" scope="col">Okt</th>
						<th class="align-middle border-right" scope="col">Nov</th>
						<th class="align-middle border-right" scope="col">Dec</th>
						<th class="align-middle border-right" scope="col">Tahunan</th>
						<th class="align-middle border-right" scope="col">Jan</th>
						<th class="align-middle border-right" scope="col">Feb</th>
						<th class="align-middle border-right" scope="col">Mar</th>
						<th class="align-middle border-right" scope="col">Apr</th>
						<th class="align-middle border-right" scope="col">Mei</th>
						<th class="align-middle border-right" scope="col">Jun</th>
						<th class="align-middle border-right" scope="col">Jul</th>
						<th class="align-middle border-right" scope="col">Agt</th>
						<th class="align-middle border-right" scope="col">Sep</th>
						<th class="align-middle border-right" scope="col">Okt</th>
						<th class="align-middle border-right" scope="col">Nov</th>
						<th class="align-middle border-right" scope="col">Dec</th>
						<th class="align-middle border-right" scope="col">Tahunan</th>
						<th class="align-middle border-right" scope="col">Jan</th>
						<th class="align-middle border-right" scope="col">Feb</th>
						<th class="align-middle border-right" scope="col">Mar</th>
						<th class="align-middle border-right" scope="col">Apr</th>
						<th class="align-middle border-right" scope="col">Mei</th>
						<th class="align-middle border-right" scope="col">Jun</th>
						<th class="align-middle border-right" scope="col">Jul</th>
						<th class="align-middle border-right" scope="col">Agt</th>
						<th class="align-middle border-right" scope="col">Sep</th>
						<th class="align-middle border-right" scope="col">Okt</th>
						<th class="align-middle border-right" scope="col">Nov</th>
						<th class="align-middle border-right" scope="col">Dec</th>
						<th class="align-middle border-right" scope="col">Tahunan</th>
						<th class="align-middle border-right" scope="col">Jan</th>
						<th class="align-middle border-right" scope="col">Feb</th>
						<th class="align-middle border-right" scope="col">Mar</th>
						<th class="align-middle border-right" scope="col">Apr</th>
						<th class="align-middle border-right" scope="col">Mei</th>
						<th class="align-middle border-right" scope="col">Jun</th>
						<th class="align-middle border-right" scope="col">Jul</th>
						<th class="align-middle border-right" scope="col">Agt</th>
						<th class="align-middle border-right" scope="col">Sep</th>
						<th class="align-middle border-right" scope="col">Okt</th>
						<th class="align-middle border-right" scope="col">Nov</th>
						<th class="align-middle border-right" scope="col">Dec</th>
						<th class="align-middle border-right" scope="col">Tahunan</th>
						<th class="align-middle border-right" scope="col">Jan</th>
						<th class="align-middle border-right" scope="col">Feb</th>
						<th class="align-middle border-right" scope="col">Mar</th>
						<th class="align-middle border-right" scope="col">Apr</th>
						<th class="align-middle border-right" scope="col">Mei</th>
						<th class="align-middle border-right" scope="col">Jun</th>
						<th class="align-middle border-right" scope="col">Jul</th>
						<th class="align-middle border-right" scope="col">Agt</th>
						<th class="align-middle border-right" scope="col">Sep</th>
						<th class="align-middle border-right" scope="col">Okt</th>
						<th class="align-middle border-right" scope="col">Nov</th>
						<th class="align-middle border-right" scope="col">Dec</th>
						<th class="align-middle border-right" scope="col">Tahunan</th>
						<th class="align-middle border-right" scope="col">Jan</th>
						<th class="align-middle border-right" scope="col">Feb</th>
						<th class="align-middle border-right" scope="col">Mar</th>
						<th class="align-middle border-right" scope="col">Apr</th>
						<th class="align-middle border-right" scope="col">Mei</th>
						<th class="align-middle border-right" scope="col">Jun</th>
						<th class="align-middle border-right" scope="col">Jul</th>
						<th class="align-middle border-right" scope="col">Agt</th>
						<th class="align-middle border-right" scope="col">Sep</th>
						<th class="align-middle border-right" scope="col">Okt</th>
						<th class="align-middle border-right" scope="col">Nov</th>
						<th class="align-middle border-right" scope="col">Dec</th>
						<th class="align-middle border-right" scope="col">Tahunan</th>
						<th class="align-middle border-right" scope="col">Jan</th>
						<th class="align-middle border-right" scope="col">Feb</th>
						<th class="align-middle border-right" scope="col">Mar</th>
						<th class="align-middle border-right" scope="col">Apr</th>
						<th class="align-middle border-right" scope="col">Mei</th>
						<th class="align-middle border-right" scope="col">Jun</th>
						<th class="align-middle border-right" scope="col">Jul</th>
						<th class="align-middle border-right" scope="col">Agt</th>
						<th class="align-middle border-right" scope="col">Sep</th>
						<th class="align-middle border-right" scope="col">Okt</th>
						<th class="align-middle border-right" scope="col">Nov</th>
						<th class="align-middle border-right" scope="col">Dec</th>
						<th class="align-middle border-right" scope="col">Tahunan</th>
						<th class="align-middle border-right" scope="col">Jan</th>
						<th class="align-middle border-right" scope="col">Feb</th>
						<th class="align-middle border-right" scope="col">Mar</th>
						<th class="align-middle border-right" scope="col">Apr</th>
						<th class="align-middle border-right" scope="col">Mei</th>
						<th class="align-middle border-right" scope="col">Jun</th>
						<th class="align-middle border-right" scope="col">Jul</th>
						<th class="align-middle border-right" scope="col">Agt</th>
						<th class="align-middle border-right" scope="col">Sep</th>
						<th class="align-middle border-right" scope="col">Okt</th>
						<th class="align-middle border-right" scope="col">Nov</th>
						<th class="align-middle border-right" scope="col">Dec</th>
						<th class="align-middle border-right" scope="col">Tahunan</th>
						<th class="align-middle border-right" scope="col">Jan</th>
						<th class="align-middle border-right" scope="col">Feb</th>
						<th class="align-middle border-right" scope="col">Mar</th>
						<th class="align-middle border-right" scope="col">Apr</th>
						<th class="align-middle border-right" scope="col">Mei</th>
						<th class="align-middle border-right" scope="col">Jun</th>
						<th class="align-middle border-right" scope="col">Jul</th>
						<th class="align-middle border-right" scope="col">Agt</th>
						<th class="align-middle border-right" scope="col">Sep</th>
						<th class="align-middle border-right" scope="col">Okt</th>
						<th class="align-middle border-right" scope="col">Nov</th>
						<th class="align-middle border-right" scope="col">Dec</th>
						<th class="align-middle border-right" scope="col">Tahunan</th>
						<th class="align-middle border-right" scope="col">Jan</th>
						<th class="align-middle border-right" scope="col">Feb</th>
						<th class="align-middle border-right" scope="col">Mar</th>
						<th class="align-middle border-right" scope="col">Apr</th>
						<th class="align-middle border-right" scope="col">Mei</th>
						<th class="align-middle border-right" scope="col">Jun</th>
						<th class="align-middle border-right" scope="col">Jul</th>
						<th class="align-middle border-right" scope="col">Agt</th>
						<th class="align-middle border-right" scope="col">Sep</th>
						<th class="align-middle border-right" scope="col">Okt</th>
						<th class="align-middle border-right" scope="col">Nov</th>
						<th class="align-middle border-right" scope="col">Dec</th>
						<th class="align-middle border-right" scope="col">Tahunan</th>
						<th class="align-middle border-right" scope="col">Jan</th>
						<th class="align-middle border-right" scope="col">Feb</th>
						<th class="align-middle border-right" scope="col">Mar</th>
						<th class="align-middle border-right" scope="col">Apr</th>
						<th class="align-middle border-right" scope="col">Mei</th>
						<th class="align-middle border-right" scope="col">Jun</th>
						<th class="align-middle border-right" scope="col">Jul</th>
						<th class="align-middle border-right" scope="col">Agt</th>
						<th class="align-middle border-right" scope="col">Sep</th>
						<th class="align-middle border-right" scope="col">Okt</th>
						<th class="align-middle border-right" scope="col">Nov</th>
						<th class="align-middle border-right" scope="col">Dec</th>
						<th class="align-middle border-right" scope="col">Tahunan</th>
						<th class="align-middle border-right" scope="col">Jan</th>
						<th class="align-middle border-right" scope="col">Feb</th>
						<th class="align-middle border-right" scope="col">Mar</th>
						<th class="align-middle border-right" scope="col">Apr</th>
						<th class="align-middle border-right" scope="col">Mei</th>
						<th class="align-middle border-right" scope="col">Jun</th>
						<th class="align-middle border-right" scope="col">Jul</th>
						<th class="align-middle border-right" scope="col">Agt</th>
						<th class="align-middle border-right" scope="col">Sep</th>
						<th class="align-middle border-right" scope="col">Okt</th>
						<th class="align-middle border-right" scope="col">Nov</th>
						<th class="align-middle border-right" scope="col">Dec</th>
						<th class="align-middle border-right" scope="col">Tahunan</th>
						<th class="align-middle border-right" scope="col">Jan</th>
						<th class="align-middle border-right" scope="col">Feb</th>
						<th class="align-middle border-right" scope="col">Mar</th>
						<th class="align-middle border-right" scope="col">Apr</th>
						<th class="align-middle border-right" scope="col">Mei</th>
						<th class="align-middle border-right" scope="col">Jun</th>
						<th class="align-middle border-right" scope="col">Jul</th>
						<th class="align-middle border-right" scope="col">Agt</th>
						<th class="align-middle border-right" scope="col">Sep</th>
						<th class="align-middle border-right" scope="col">Okt</th>
						<th class="align-middle border-right" scope="col">Nov</th>
						<th class="align-middle border-right" scope="col">Dec</th>
						<th class="align-middle border-right" scope="col">Tahunan</th>
					</tr>
					<thead>
					<tbody>
						<?php $index = 0;
						foreach ($data_rs as $rekap_rs) { ?>
							<tr align="center">
								<th scope="row"><?= ++$start ?></th>
								<td><?= $rekap_rs['rekap_koders'] ?></td>
								<td><?= $rekap_rs['data_NAMARS'] ?></td>
								<td><?= $rekap_rs['rekap_tahun'] ?></td>
								<?php
								$this->db->select('capaian');
								$this->db->from('kkt');
								$this->db->where('kkt.kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('kkt.bulan', '1');
								$this->db->where('kkt.tahun', $rekap_rs['rekap_tahun']);
								$data_januar = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_januar)) {
										echo ('0');
									} else {
										foreach ($data_januar as $data_jan):
											echo ($data_jan['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kkt');
								$this->db->where('kkt.kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('kkt.bulan', '2');
								$this->db->where('kkt.tahun', $rekap_rs['rekap_tahun']);
								$data_februari = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_februari)) {
										echo ('0');
									} else {
										foreach ($data_februari as $data_feb):
											echo ($data_feb['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kkt');
								$this->db->where('kkt.kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('kkt.bulan', '3');
								$this->db->where('kkt.tahun', $rekap_rs['rekap_tahun']);
								$data_maret = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_maret)) {
										echo ('0');
									} else {
										foreach ($data_maret as $data_mar):
											echo ($data_mar['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kkt');
								$this->db->where('kkt.kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('kkt.bulan', '4');
								$this->db->where('kkt.tahun', $rekap_rs['rekap_tahun']);
								$data_kkt = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kkt)) {
										echo ('0');
									} else {
										foreach ($data_kkt as $kkt):
											echo ($kkt['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kkt');
								$this->db->where('kkt.kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('kkt.bulan', '5');
								$this->db->where('kkt.tahun', $rekap_rs['rekap_tahun']);
								$data_kkt = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kkt)) {
										echo ('0');
									} else {
										foreach ($data_kkt as $kkt):
											echo ($kkt['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kkt');
								$this->db->where('kkt.kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('kkt.bulan', '6');
								$this->db->where('kkt.tahun', $rekap_rs['rekap_tahun']);
								$data_kkt = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kkt)) {
										echo ('0');
									} else {
										foreach ($data_kkt as $kkt):
											echo ($kkt['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kkt');
								$this->db->where('kkt.kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('kkt.bulan', '7');
								$this->db->where('kkt.tahun', $rekap_rs['rekap_tahun']);
								$data_kkt = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kkt)) {
										echo ('0');
									} else {
										foreach ($data_kkt as $kkt):
											echo ($kkt['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kkt');
								$this->db->where('kkt.kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('kkt.bulan', '8');
								$this->db->where('kkt.tahun', $rekap_rs['rekap_tahun']);
								$data_kkt = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kkt)) {
										echo ('0');
									} else {
										foreach ($data_kkt as $kkt):
											echo ($kkt['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kkt');
								$this->db->where('kkt.kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('kkt.bulan', '9');
								$this->db->where('kkt.tahun', $rekap_rs['rekap_tahun']);
								$data_kkt = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kkt)) {
										echo ('0');
									} else {
										foreach ($data_kkt as $kkt):
											echo ($kkt['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kkt');
								$this->db->where('kkt.kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('kkt.bulan', '10');
								$this->db->where('kkt.tahun', $rekap_rs['rekap_tahun']);
								$data_kkt = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kkt)) {
										echo ('0');
									} else {
										foreach ($data_kkt as $kkt):
											echo ($kkt['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kkt');
								$this->db->where('kkt.kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('kkt.bulan', '11');
								$this->db->where('kkt.tahun', $rekap_rs['rekap_tahun']);
								$data_kkt = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kkt)) {
										echo ('0');
									} else {
										foreach ($data_kkt as $kkt):
											echo ($kkt['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kkt');
								$this->db->where('kkt.kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('kkt.bulan', '12');
								$this->db->where('kkt.tahun', $rekap_rs['rekap_tahun']);
								$data_kkt = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kkt)) {
										echo ('0');
									} else {
										foreach ($data_kkt as $kkt):
											echo ($kkt['capaian']);
										endforeach;
									} ?></td>
								<!-- KKT -->
								<td><?php
									$data_cap = $this->model_tahunan_admin->getKKTTahunan($rekap_rs['rekap_koders'], $rekap_rs['rekap_tahun'], "kkt");
									foreach ($data_cap as $cap):
										$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar'] + $cap['numerator_apr'] + $cap['numerator_mei'] + $cap['numerator_jun'] + $cap['numerator_jul'] + $cap['numerator_aug'] + $cap['numerator_sep'] + $cap['numerator_okt'] + $cap['numerator_nov'] + $cap['numerator_dec']) / ($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'] + $cap['denumerator_apr'] + $cap['denumerator_mei'] + $cap['denumerator_jun'] + $cap['denumerator_jul'] + $cap['denumerator_aug'] + $cap['denumerator_sep'] + $cap['denumerator_okt'] + $cap['denumerator_nov'] + $cap['denumerator_dec'])) * 100;

										if (empty($cap['numerator_jan']) || empty($cap['numerator_feb'])) {
											echo ('0');
										} else {
											echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
										}
									endforeach; ?></td>
								<!-- KPAPD -->
								<?php $this->db->select('capaian');
								$this->db->from('kpapd');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '1');
								$this->db->where('kpapd.tahun', $rekap_rs['rekap_tahun']);
								$data_kpapd = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kpapd)) {
										echo ('0');
									} else {
										foreach ($data_kpapd as $kpapd):
											echo ($kpapd['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpapd');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '2');
								$this->db->where('kpapd.tahun', $rekap_rs['rekap_tahun']);
								$data_kpapd = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kpapd)) {
										echo ('0');
									} else {
										foreach ($data_kpapd as $kpapd):
											echo ($kpapd['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpapd');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '3');
								$this->db->where('kpapd.tahun', $rekap_rs['rekap_tahun']);
								$data_kpapd = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kpapd)) {
										echo ('0');
									} else {
										foreach ($data_kpapd as $kpapd):
											echo ($kpapd['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpapd');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '4');
								$this->db->where('kpapd.tahun', $rekap_rs['rekap_tahun']);
								$data_kpapd = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kpapd)) {
										echo ('0');
									} else {
										foreach ($data_kpapd as $kpapd):
											echo ($kpapd['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpapd');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '5');
								$this->db->where('kpapd.tahun', $rekap_rs['rekap_tahun']);
								$data_kpapd = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kpapd)) {
										echo ('0');
									} else {
										foreach ($data_kpapd as $kpapd):
											echo ($kpapd['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpapd');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '6');
								$this->db->where('kpapd.tahun', $rekap_rs['rekap_tahun']);
								$data_kpapd = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kpapd)) {
										echo ('0');
									} else {
										foreach ($data_kpapd as $kpapd):
											echo ($kpapd['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpapd');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '7');
								$this->db->where('kpapd.tahun', $rekap_rs['rekap_tahun']);
								$data_kpapd = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kpapd)) {
										echo ('0');
									} else {
										foreach ($data_kpapd as $kpapd):
											echo ($kpapd['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpapd');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '8');
								$this->db->where('kpapd.tahun', $rekap_rs['rekap_tahun']);
								$data_kpapd = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kpapd)) {
										echo ('0');
									} else {
										foreach ($data_kpapd as $kpapd):
											echo ($kpapd['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpapd');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '9');
								$this->db->where('kpapd.tahun', $rekap_rs['rekap_tahun']);
								$data_kpapd = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kpapd)) {
										echo ('0');
									} else {
										foreach ($data_kpapd as $kpapd):
											echo ($kpapd['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpapd');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '10');
								$this->db->where('kpapd.tahun', $rekap_rs['rekap_tahun']);
								$data_kpapd = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kpapd)) {
										echo ('0');
									} else {
										foreach ($data_kpapd as $kpapd):
											echo ($kpapd['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpapd');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '11');
								$this->db->where('kpapd.tahun', $rekap_rs['rekap_tahun']);
								$data_kpapd = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kpapd)) {
										echo ('0');
									} else {
										foreach ($data_kpapd as $kpapd):
											echo ($kpapd['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpapd');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '12');
								$this->db->where('kpapd.tahun', $rekap_rs['rekap_tahun']);
								$data_kpapd = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kpapd)) {
										echo ('0');
									} else {
										foreach ($data_kpapd as $kpapd):
											echo ($kpapd['capaian']);
										endforeach;
									} ?></td>
								<!-- KPAPD -->
								<td><?php
									$data_cap = $this->model_tahunan_admin->getKKTTahunan($rekap_rs['rekap_koders'], $rekap_rs['rekap_tahun'], "kpapd");
									foreach ($data_cap as $cap):
										$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar'] + $cap['numerator_apr'] + $cap['numerator_mei'] + $cap['numerator_jun'] + $cap['numerator_jul'] + $cap['numerator_aug'] + $cap['numerator_sep'] + $cap['numerator_okt'] + $cap['numerator_nov'] + $cap['numerator_dec']) / ($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'] + $cap['denumerator_apr'] + $cap['denumerator_mei'] + $cap['denumerator_jun'] + $cap['denumerator_jul'] + $cap['denumerator_aug'] + $cap['denumerator_sep'] + $cap['denumerator_okt'] + $cap['denumerator_nov'] + $cap['denumerator_dec'])) * 100;

										if (empty($cap['numerator_jan']) || empty($cap['numerator_feb'])) {
											echo ('0');
										} else {
											echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
										}
									endforeach; ?></td>
								<!-- KIP -->
								<?php $this->db->select('capaian');
								$this->db->from('kip');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '1');
								$this->db->where('kip.tahun', $rekap_rs['rekap_tahun']);
								$data_kip = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kip)) {
										echo ('0');
									} else {
										foreach ($data_kip as $kip):
											echo ($kip['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kip');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '2');
								$this->db->where('kip.tahun', $rekap_rs['rekap_tahun']);
								$data_kip = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kip)) {
										echo ('0');
									} else {
										foreach ($data_kip as $kip):
											echo ($kip['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kip');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '3');
								$this->db->where('kip.tahun', $rekap_rs['rekap_tahun']);
								$data_kip = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kip)) {
										echo ('0');
									} else {
										foreach ($data_kip as $kip):
											echo ($kip['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kip');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '4');
								$this->db->where('kip.tahun', $rekap_rs['rekap_tahun']);
								$data_kip = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kip)) {
										echo ('0');
									} else {
										foreach ($data_kip as $kip):
											echo ($kip['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kip');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '5');
								$this->db->where('kip.tahun', $rekap_rs['rekap_tahun']);
								$data_kip = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kip)) {
										echo ('0');
									} else {
										foreach ($data_kip as $kip):
											echo ($kip['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kip');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '6');
								$this->db->where('kip.tahun', $rekap_rs['rekap_tahun']);
								$data_kip = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kip)) {
										echo ('0');
									} else {
										foreach ($data_kip as $kip):
											echo ($kip['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kip');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '7');
								$this->db->where('kip.tahun', $rekap_rs['rekap_tahun']);
								$data_kip = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kip)) {
										echo ('0');
									} else {
										foreach ($data_kip as $kip):
											echo ($kip['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kip');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '8');
								$this->db->where('kip.tahun', $rekap_rs['rekap_tahun']);
								$data_kip = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kip)) {
										echo ('0');
									} else {
										foreach ($data_kip as $kip):
											echo ($kip['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kip');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '9');
								$this->db->where('kip.tahun', $rekap_rs['rekap_tahun']);
								$data_kip = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kip)) {
										echo ('0');
									} else {
										foreach ($data_kip as $kip):
											echo ($kip['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kip');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '10');
								$this->db->where('kip.tahun', $rekap_rs['rekap_tahun']);
								$data_kip = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kip)) {
										echo ('0');
									} else {
										foreach ($data_kip as $kip):
											echo ($kip['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kip');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '11');
								$this->db->where('kip.tahun', $rekap_rs['rekap_tahun']);
								$data_kip = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kip)) {
										echo ('0');
									} else {
										foreach ($data_kip as $kip):
											echo ($kip['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kip');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '12');
								$this->db->where('kip.tahun', $rekap_rs['rekap_tahun']);
								$data_kip = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_kip)) {
										echo ('0');
									} else {
										foreach ($data_kip as $kip):
											echo ($kip['capaian']);
										endforeach;
									} ?></td>
								<!-- KIP -->
								<td><?php
									$data_cap = $this->model_tahunan_admin->getKKTTahunan($rekap_rs['rekap_koders'], $rekap_rs['rekap_tahun'], "kip");
									foreach ($data_cap as $cap):
										$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar'] + $cap['numerator_apr'] + $cap['numerator_mei'] + $cap['numerator_jun'] + $cap['numerator_jul'] + $cap['numerator_aug'] + $cap['numerator_sep'] + $cap['numerator_okt'] + $cap['numerator_nov'] + $cap['numerator_dec']) / ($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'] + $cap['denumerator_apr'] + $cap['denumerator_mei'] + $cap['denumerator_jun'] + $cap['denumerator_jul'] + $cap['denumerator_aug'] + $cap['denumerator_sep'] + $cap['denumerator_okt'] + $cap['denumerator_nov'] + $cap['denumerator_dec'])) * 100;

										if (empty($cap['numerator_jan']) || empty($cap['numerator_feb'])) {
											echo ('0');
										} else {
											echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
										}
									endforeach; ?></td>
								<!-- WTSSE -->
								<?php $this->db->select('capaian');
								$this->db->from('wtsse');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '1');
								$this->db->where('wtsse.tahun', $rekap_rs['rekap_tahun']);
								$data_wtsse = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_wtsse)) {
										echo ('0');
									} else {
										foreach ($data_wtsse as $wtsse):
											echo ($wtsse['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtsse');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '2');
								$this->db->where('wtsse.tahun', $rekap_rs['rekap_tahun']);
								$data_wtsse = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_wtsse)) {
										echo ('0');
									} else {
										foreach ($data_wtsse as $wtsse):
											echo ($wtsse['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtsse');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '3');
								$this->db->where('wtsse.tahun', $rekap_rs['rekap_tahun']);
								$data_wtsse = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_wtsse)) {
										echo ('0');
									} else {
										foreach ($data_wtsse as $wtsse):
											echo ($wtsse['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtsse');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '4');
								$this->db->where('wtsse.tahun', $rekap_rs['rekap_tahun']);
								$data_wtsse = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_wtsse)) {
										echo ('0');
									} else {
										foreach ($data_wtsse as $wtsse):
											echo ($wtsse['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtsse');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '5');
								$this->db->where('wtsse.tahun', $rekap_rs['rekap_tahun']);
								$data_wtsse = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_wtsse)) {
										echo ('0');
									} else {
										foreach ($data_wtsse as $wtsse):
											echo ($wtsse['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtsse');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '6');
								$this->db->where('wtsse.tahun', $rekap_rs['rekap_tahun']);
								$data_wtsse = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_wtsse)) {
										echo ('0');
									} else {
										foreach ($data_wtsse as $wtsse):
											echo ($wtsse['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtsse');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '7');
								$this->db->where('wtsse.tahun', $rekap_rs['rekap_tahun']);
								$data_wtsse = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_wtsse)) {
										echo ('0');
									} else {
										foreach ($data_wtsse as $wtsse):
											echo ($wtsse['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtsse');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '8');
								$this->db->where('wtsse.tahun', $rekap_rs['rekap_tahun']);
								$data_wtsse = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_wtsse)) {
										echo ('0');
									} else {
										foreach ($data_wtsse as $wtsse):
											echo ($wtsse['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtsse');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '9');
								$this->db->where('wtsse.tahun', $rekap_rs['rekap_tahun']);
								$data_wtsse = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_wtsse)) {
										echo ('0');
									} else {
										foreach ($data_wtsse as $wtsse):
											echo ($wtsse['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtsse');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '10');
								$this->db->where('wtsse.tahun', $rekap_rs['rekap_tahun']);
								$data_wtsse = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_wtsse)) {
										echo ('0');
									} else {
										foreach ($data_wtsse as $wtsse):
											echo ($wtsse['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtsse');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '11');
								$this->db->where('wtsse.tahun', $rekap_rs['rekap_tahun']);
								$data_wtsse = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_wtsse)) {
										echo ('0');
									} else {
										foreach ($data_wtsse as $wtsse):
											echo ($wtsse['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtsse');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '12');
								$this->db->where('wtsse.tahun', $rekap_rs['rekap_tahun']);
								$data_wtsse = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_wtsse)) {
										echo ('0');
									} else {
										foreach ($data_wtsse as $wtsse):
											echo ($wtsse['capaian']);
										endforeach;
									} ?></td>
								<!-- WTSSE -->
								<td><?php
									$data_cap = $this->model_tahunan_admin->getKKTTahunan($rekap_rs['rekap_koders'], $rekap_rs['rekap_tahun'], "wtsse");
									foreach ($data_cap as $cap):
										$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar'] + $cap['numerator_apr'] + $cap['numerator_mei'] + $cap['numerator_jun'] + $cap['numerator_jul'] + $cap['numerator_aug'] + $cap['numerator_sep'] + $cap['numerator_okt'] + $cap['numerator_nov'] + $cap['numerator_dec']) / ($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'] + $cap['denumerator_apr'] + $cap['denumerator_mei'] + $cap['denumerator_jun'] + $cap['denumerator_jul'] + $cap['denumerator_aug'] + $cap['denumerator_sep'] + $cap['denumerator_okt'] + $cap['denumerator_nov'] + $cap['denumerator_dec'])) * 100;

										if (empty($cap['numerator_jan']) || empty($cap['numerator_feb'])) {
											echo ('0');
										} else {
											echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
										}
									endforeach; ?></td>
								<!-- WTRJ -->
								<?php $this->db->select('capaian');
								$this->db->from('wtrj');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '1');
								$this->db->where('wtrj.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtrj');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '2');
								$this->db->where('wtrj.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtrj');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '3');
								$this->db->where('wtrj.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtrj');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '4');
								$this->db->where('wtrj.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtrj');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '5');
								$this->db->where('wtrj.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtrj');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '6');
								$this->db->where('wtrj.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtrj');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '7');
								$this->db->where('wtrj.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtrj');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '8');
								$this->db->where('wtrj.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtrj');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '9');
								$this->db->where('wtrj.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtrj');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '10');
								$this->db->where('wtrj.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtrj');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '11');
								$this->db->where('wtrj.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('wtrj');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '12');
								$this->db->where('wtrj.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<!-- WTRJ -->
								<td><?php
									$data_cap = $this->model_tahunan_admin->getKKTTahunan($rekap_rs['rekap_koders'], $rekap_rs['rekap_tahun'], "wtrj");
									foreach ($data_cap as $cap):
										$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar'] + $cap['numerator_apr'] + $cap['numerator_mei'] + $cap['numerator_jun'] + $cap['numerator_jul'] + $cap['numerator_aug'] + $cap['numerator_sep'] + $cap['numerator_okt'] + $cap['numerator_nov'] + $cap['numerator_dec']) / ($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'] + $cap['denumerator_apr'] + $cap['denumerator_mei'] + $cap['denumerator_jun'] + $cap['denumerator_jul'] + $cap['denumerator_aug'] + $cap['denumerator_sep'] + $cap['denumerator_okt'] + $cap['denumerator_nov'] + $cap['denumerator_dec'])) * 100;

										if (empty($cap['numerator_jan']) || empty($cap['numerator_feb'])) {
											echo ('0');
										} else {
											echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
										}
									endforeach; ?></td>
								<!-- POE -->
								<?php $this->db->select('capaian');
								$this->db->from('poe');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '1');
								$this->db->where('poe.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('poe');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '2');
								$this->db->where('poe.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('poe');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '3');
								$this->db->where('poe.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('poe');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '4');
								$this->db->where('poe.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('poe');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '5');
								$this->db->where('poe.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('poe');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '6');
								$this->db->where('poe.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('poe');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '7');
								$this->db->where('poe.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('poe');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '8');
								$this->db->where('poe.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('poe');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '9');
								$this->db->where('poe.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('poe');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '10');
								$this->db->where('poe.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('poe');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '11');
								$this->db->where('poe.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('poe');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '12');
								$this->db->where('poe.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<!-- POE -->
								<td><?php
									$data_cap = $this->model_tahunan_admin->getKKTTahunan($rekap_rs['rekap_koders'], $rekap_rs['rekap_tahun'], "poe");
									foreach ($data_cap as $cap):
										$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar'] + $cap['numerator_apr'] + $cap['numerator_mei'] + $cap['numerator_jun'] + $cap['numerator_jul'] + $cap['numerator_aug'] + $cap['numerator_sep'] + $cap['numerator_okt'] + $cap['numerator_nov'] + $cap['numerator_dec']) / ($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'] + $cap['denumerator_apr'] + $cap['denumerator_mei'] + $cap['denumerator_jun'] + $cap['denumerator_jul'] + $cap['denumerator_aug'] + $cap['denumerator_sep'] + $cap['denumerator_okt'] + $cap['denumerator_nov'] + $cap['denumerator_dec'])) * 100;

										if (empty($cap['numerator_jan']) || empty($cap['numerator_feb'])) {
											echo ('0');
										} else {
											echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
										}
									endforeach; ?></td>
								<!-- KWV -->
								<?php $this->db->select('capaian');
								$this->db->from('kwv');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '1');
								$this->db->where('kwv.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwv');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '2');
								$this->db->where('kwv.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwv');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '3');
								$this->db->where('kwv.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwv');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '4');
								$this->db->where('kwv.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwv');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '5');
								$this->db->where('kwv.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwv');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '6');
								$this->db->where('kwv.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwv');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '7');
								$this->db->where('kwv.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwv');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '8');
								$this->db->where('kwv.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwv');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '9');
								$this->db->where('kwv.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwv');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '10');
								$this->db->where('kwv.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwv');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '11');
								$this->db->where('kwv.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwv');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '12');
								$this->db->where('kwv.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<!-- KWV -->
								<td><?php
									$data_cap = $this->model_tahunan_admin->getKKTTahunan($rekap_rs['rekap_koders'], $rekap_rs['rekap_tahun'], "kwv");
									foreach ($data_cap as $cap):
										$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar'] + $cap['numerator_apr'] + $cap['numerator_mei'] + $cap['numerator_jun'] + $cap['numerator_jul'] + $cap['numerator_aug'] + $cap['numerator_sep'] + $cap['numerator_okt'] + $cap['numerator_nov'] + $cap['numerator_dec']) / ($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'] + $cap['denumerator_apr'] + $cap['denumerator_mei'] + $cap['denumerator_jun'] + $cap['denumerator_jul'] + $cap['denumerator_aug'] + $cap['denumerator_sep'] + $cap['denumerator_okt'] + $cap['denumerator_nov'] + $cap['denumerator_dec'])) * 100;

										if (empty($cap['numerator_jan']) || empty($cap['numerator_feb'])) {
											echo ('0');
										} else {
											echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
										}
									endforeach; ?></td>
								<!-- PHKL -->
								<?php $this->db->select('capaian');
								$this->db->from('phkl');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '1');
								$this->db->where('phkl.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('phkl');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '2');
								$this->db->where('phkl.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('phkl');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '3');
								$this->db->where('phkl.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('phkl');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '4');
								$this->db->where('phkl.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('phkl');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '5');
								$this->db->where('phkl.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('phkl');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '6');
								$this->db->where('phkl.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('phkl');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '7');
								$this->db->where('phkl.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('phkl');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '8');
								$this->db->where('phkl.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('phkl');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '9');
								$this->db->where('phkl.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('phkl');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '10');
								$this->db->where('phkl.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('phkl');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '11');
								$this->db->where('phkl.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('phkl');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '12');
								$this->db->where('phkl.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<!-- PHKL -->
								<td><?php
									$data_cap = $this->model_tahunan_admin->getKKTTahunan($rekap_rs['rekap_koders'], $rekap_rs['rekap_tahun'], "phkl");
									foreach ($data_cap as $cap):
										$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar'] + $cap['numerator_apr'] + $cap['numerator_mei'] + $cap['numerator_jun'] + $cap['numerator_jul'] + $cap['numerator_aug'] + $cap['numerator_sep'] + $cap['numerator_okt'] + $cap['numerator_nov'] + $cap['numerator_dec']) / ($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'] + $cap['denumerator_apr'] + $cap['denumerator_mei'] + $cap['denumerator_jun'] + $cap['denumerator_jul'] + $cap['denumerator_aug'] + $cap['denumerator_sep'] + $cap['denumerator_okt'] + $cap['denumerator_nov'] + $cap['denumerator_dec'])) * 100;

										if (empty($cap['numerator_jan']) || empty($cap['numerator_feb'])) {
											echo ('0');
										} else {
											echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
										}
									endforeach; ?></td>
								<!-- KPFN -->
								<?php $this->db->select('capaian');
								$this->db->from('kpfn_kpf');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '1');
								$this->db->where('kpfn_kpf.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpfn_kpf');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '2');
								$this->db->where('kpfn_kpf.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpfn_kpf');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '3');
								$this->db->where('kpfn_kpf.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpfn_kpf');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '4');
								$this->db->where('kpfn_kpf.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpfn_kpf');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '5');
								$this->db->where('kpfn_kpf.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpfn_kpf');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '6');
								$this->db->where('kpfn_kpf.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpfn_kpf');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '7');
								$this->db->where('kpfn_kpf.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpfn_kpf');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '8');
								$this->db->where('kpfn_kpf.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpfn_kpf');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '9');
								$this->db->where('kpfn_kpf.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpfn_kpf');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '10');
								$this->db->where('kpfn_kpf.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpfn_kpf');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '11');
								$this->db->where('kpfn_kpf.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpfn_kpf');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '12');
								$this->db->where('kpfn_kpf.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<!-- KPFN -->
								<td><?php
									$data_cap = $this->model_tahunan_admin->getKKTTahunan($rekap_rs['rekap_koders'], $rekap_rs['rekap_tahun'], "kpfn_kpf");
									foreach ($data_cap as $cap):
										$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar'] + $cap['numerator_apr'] + $cap['numerator_mei'] + $cap['numerator_jun'] + $cap['numerator_jul'] + $cap['numerator_aug'] + $cap['numerator_sep'] + $cap['numerator_okt'] + $cap['numerator_nov'] + $cap['numerator_dec']) / ($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'] + $cap['denumerator_apr'] + $cap['denumerator_mei'] + $cap['denumerator_jun'] + $cap['denumerator_jul'] + $cap['denumerator_aug'] + $cap['denumerator_sep'] + $cap['denumerator_okt'] + $cap['denumerator_nov'] + $cap['denumerator_dec'])) * 100;

										if (empty($cap['numerator_jan']) || empty($cap['numerator_feb'])) {
											echo ('0');
										} else {
											echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
										}
									endforeach; ?></td>
								<!-- KTCP -->
								<?php $this->db->select('capaian');
								$this->db->from('ktcp');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '1');
								$this->db->where('ktcp.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('ktcp');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '2');
								$this->db->where('ktcp.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('ktcp');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '3');
								$this->db->where('ktcp.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('ktcp');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '4');
								$this->db->where('ktcp.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('ktcp');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '5');
								$this->db->where('ktcp.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('ktcp');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '6');
								$this->db->where('ktcp.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('ktcp');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '7');
								$this->db->where('ktcp.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('ktcp');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '8');
								$this->db->where('ktcp.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('ktcp');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '9');
								$this->db->where('ktcp.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('ktcp');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '10');
								$this->db->where('ktcp.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('ktcp');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '11');
								$this->db->where('ktcp.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('ktcp');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '12');
								$this->db->where('ktcp.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<!-- KTCP -->
								<td><?php
									$data_cap = $this->model_tahunan_admin->getKKTTahunan($rekap_rs['rekap_koders'], $rekap_rs['rekap_tahun'], "ktcp");
									foreach ($data_cap as $cap):
										$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar'] + $cap['numerator_apr'] + $cap['numerator_mei'] + $cap['numerator_jun'] + $cap['numerator_jul'] + $cap['numerator_aug'] + $cap['numerator_sep'] + $cap['numerator_okt'] + $cap['numerator_nov'] + $cap['numerator_dec']) / ($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'] + $cap['denumerator_apr'] + $cap['denumerator_mei'] + $cap['denumerator_jun'] + $cap['denumerator_jul'] + $cap['denumerator_aug'] + $cap['denumerator_sep'] + $cap['denumerator_okt'] + $cap['denumerator_nov'] + $cap['denumerator_dec'])) * 100;

										if (empty($cap['numerator_jan']) || empty($cap['numerator_feb'])) {
											echo ('0');
										} else {
											echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
										}
									endforeach; ?></td>
								<!-- KUPR -->
								<?php $this->db->select('capaian');
								$this->db->from('kupr');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '1');
								$this->db->where('kupr.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kupr');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '2');
								$this->db->where('kupr.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kupr');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '3');
								$this->db->where('kupr.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kupr');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '4');
								$this->db->where('kupr.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kupr');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '5');
								$this->db->where('kupr.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kupr');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '6');
								$this->db->where('kupr.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kupr');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '7');
								$this->db->where('kupr.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kupr');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '8');
								$this->db->where('kupr.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kupr');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '9');
								$this->db->where('kupr.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kupr');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '10');
								$this->db->where('kupr.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kupr');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '11');
								$this->db->where('kupr.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kupr');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '12');
								$this->db->where('kupr.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<!-- KUPR -->
								<td><?php
									$data_cap = $this->model_tahunan_admin->getKKTTahunan($rekap_rs['rekap_koders'], $rekap_rs['rekap_tahun'], "kupr");
									foreach ($data_cap as $cap):
										$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar'] + $cap['numerator_apr'] + $cap['numerator_mei'] + $cap['numerator_jun'] + $cap['numerator_jul'] + $cap['numerator_aug'] + $cap['numerator_sep'] + $cap['numerator_okt'] + $cap['numerator_nov'] + $cap['numerator_dec']) / ($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'] + $cap['denumerator_apr'] + $cap['denumerator_mei'] + $cap['denumerator_jun'] + $cap['denumerator_jul'] + $cap['denumerator_aug'] + $cap['denumerator_sep'] + $cap['denumerator_okt'] + $cap['denumerator_nov'] + $cap['denumerator_dec'])) * 100;

										if (empty($cap['numerator_jan']) || empty($cap['numerator_feb'])) {
											echo ('0');
										} else {
											echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
										}
									endforeach; ?></td>
								<!-- KWT -->
								<?php $this->db->select('capaian');
								$this->db->from('kwt');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '1');
								$this->db->where('kwt.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwt');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '2');
								$this->db->where('kwt.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwt');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '3');
								$this->db->where('kwt.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwt');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '4');
								$this->db->where('kwt.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwt');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '5');
								$this->db->where('kwt.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwt');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '6');
								$this->db->where('kwt.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwt');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '7');
								$this->db->where('kwt.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwt');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '8');
								$this->db->where('kwt.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwt');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '9');
								$this->db->where('kwt.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwt');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '10');
								$this->db->where('kwt.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwt');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '11');
								$this->db->where('kwt.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kwt');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '12');
								$this->db->where('kwt.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<!-- KWT -->
								<td><?php
									$data_cap = $this->model_tahunan_admin->getKKTTahunan($rekap_rs['rekap_koders'], $rekap_rs['rekap_tahun'], "kwt");
									foreach ($data_cap as $cap):
										$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar'] + $cap['numerator_apr'] + $cap['numerator_mei'] + $cap['numerator_jun'] + $cap['numerator_jul'] + $cap['numerator_aug'] + $cap['numerator_sep'] + $cap['numerator_okt'] + $cap['numerator_nov'] + $cap['numerator_dec']) / ($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'] + $cap['denumerator_apr'] + $cap['denumerator_mei'] + $cap['denumerator_jun'] + $cap['denumerator_jul'] + $cap['denumerator_aug'] + $cap['denumerator_sep'] + $cap['denumerator_okt'] + $cap['denumerator_nov'] + $cap['denumerator_dec'])) * 100;

										if (empty($cap['numerator_jan']) || empty($cap['numerator_feb'])) {
											echo ('0');
										} else {
											echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
										}
									endforeach; ?></td>
								<!-- KPK -->
								<?php $this->db->select('capaian');
								$this->db->from('kpk');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '1');
								$this->db->where('kpk.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpk');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '2');
								$this->db->where('kpk.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpk');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '3');
								$this->db->where('kpk.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpk');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '4');
								$this->db->where('kpk.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpk');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '5');
								$this->db->where('kpk.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpk');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '6');
								$this->db->where('kpk.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpk');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '7');
								$this->db->where('kpk.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpk');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '8');
								$this->db->where('kpk.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpk');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '9');
								$this->db->where('kpk.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpk');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '10');
								$this->db->where('kpk.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpk');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '11');
								$this->db->where('kpk.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<?php $this->db->select('capaian');
								$this->db->from('kpk');
								$this->db->where('kode_rs', $rekap_rs['rekap_koders']);
								$this->db->where('bulan', '12');
								$this->db->where('kpk.tahun', $rekap_rs['rekap_tahun']);
								$data_poe = $this->db->get()->result_array(); ?>
								<td><?php if (empty($data_poe)) {
										echo ('0');
									} else {
										foreach ($data_poe as $poe):
											echo ($poe['capaian']);
										endforeach;
									} ?></td>
								<!-- KPK -->
								<td><?php
									$data_cap = $this->model_tahunan_admin->getKPKTahunan($rekap_rs['rekap_koders'], $rekap_rs['rekap_tahun'], "kpk");
									foreach ($data_cap as $cap):
										$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar'] + $cap['numerator_apr'] + $cap['numerator_mei'] + $cap['numerator_jun'] + $cap['numerator_jul'] + $cap['numerator_aug'] + $cap['numerator_sep'] + $cap['numerator_okt'] + $cap['numerator_nov'] + $cap['numerator_dec']) / 12);

										if (empty($cap['numerator_jan']) || empty($cap['numerator_feb'])) {
											echo ('0');
										} else {
											echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
										}
									endforeach; ?></td>
							</tr>
						<?php ++$index;
						} ?>
					</tbody>
			</table>

			<?= $this->pagination->create_links(); ?>
		</div>
	</div>
	<div class="row mb-3">
		<div class="col-md float-right">
			<button type="download" name="download" onclick="tableToExcel('table_thn_user', 'Rekap Bulanan')" class="btn btn-success btn-form btn-lg mt-2" id="download">Download Excel</button>
		</div>
	</div>

	<script type="text/javascript">
		var tableToExcel = (function() {
			var uri = 'data:application/vnd.ms-excel;base64,',
				template =
				'<html xmlns:o="urn:schemas-microsoft-com:office:office" xmlns:x="urn:schemas-microsoft-com:office:excel" xmlns="http://www.w3.org/TR/REC-html40"><head><!--[if gte mso 9]><xml><x:ExcelWorkbook><x:ExcelWorksheets><x:ExcelWorksheet><x:Name>{worksheet}</x:Name><x:WorksheetOptions><x:DisplayGridlines/></x:WorksheetOptions></x:ExcelWorksheet></x:ExcelWorksheets></x:ExcelWorkbook></xml><![endif]--></head><body><table>{table}</table></body></html>',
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
		})()
	</script>
	<!-- Modal Detail-->
	<div class="modal fade" id="searchInfo" tabindex="-1" role="dialog" aria-labelledby="modalDetailTitle"
		aria-hidden="true">
		<div class="modal-dialog modal-dialog-centered" role="document">
			<div class="modal-content">
				<div class="modal-header">
					<h5 class="modal-title" id="modalDetailTitle">Detail Nama Peserta</h5>
					<button type="button" class="close" data-dismiss="modal" aria-label="Close">
						<span aria-hidden="true">&times;</span>
					</button>
				</div>
				<div class="modal-body">
					<div class="form-card">
						<div class="form-group">
							<small class="form-text text-muted">Kode Peserta</small>
							<input class="form-control" type="text" name="detail_token" id="detail_token"
								placeholder="Kelas" />
						</div>
						<div class="row">
							<div class="form-group col-md-6">
								<small class="form-text text-muted">Nama</small>
								<input class="form-control" type="text" name="detail_nama" id="detail_nama"
									placeholder="Nama Lengkap" />
							</div>
							<div class="form-group col-md-6">
								<small class="form-text text-muted">Kelas</small>
								<input class="form-control" type="text" name="detail_kelas" id="detail_kelas"
									placeholder="Kelas" />
							</div>
						</div>
						<div class="form-group">
							<small class="form-text text-muted">Tanggal Daftar</small>
							<input class="form-control" type="text" name="detail_tanggal_daftar" id="detail_tanggal_daftar"
								placeholder="Kelas" />
						</div>
						<div class="form-group">
							<small class="form-text text-muted">Jenis Kelamin</small>
							<input class="form-control" type="text" name="detail_jk" id="detail_jk" placeholder="Kelas" />
						</div>
						<div class="form-group">
							<small class="form-text text-muted">Tempat dan Tanggal Lahir</small>
							<input class="form-control" type="text" name="detail_ttl" id="detail_ttl"
								placeholder="Tempat Lahir" />
						</div>
						<div class="form-group">
							<small class="form-text text-muted">No. Handphone</small>
							<input class="form-control" type="text" name="detail_no_hp" id="detail_no_hp"
								placeholder="Nomor Handphone" />
						</div>
						<div class="form-group">
							<small class="form-text text-muted">Email</small>
							<input class="form-control" type="text" name="detail_email" id="detail_email"
								placeholder="Email" />
						</div>
						<div class="form-group">
							<small class="form-text text-muted">Semester</small>
							<input class="form-control" type="text" name="detail_semester" id="detail_semester"
								placeholder="Semester" />
						</div>
						<div class="form-group">
							<small class="form-text text-muted">IPK</small>
							<input type="text" name="detail_ipk" id="detail_ipk" class="mb-0 form-control"
								placeholder="IPK" />
						</div>
					</div>
				</div>
				<div class="modal-footer">
					<button type="button" id="detail_close" class="btn btn-secondary" data-dismiss="modal">Close</button>
					<a href="#" id="downloadBerkas" title="Download Berkas Calon Asisten">
						<button type="button" id="detail_download" class="btn btn-primary">Download Berkas</button>
					</a>
				</div>
			</div>
		</div>
	</div>