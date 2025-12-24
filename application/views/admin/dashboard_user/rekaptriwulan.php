<?php if (empty($this->session->userdata("nip"))): ?>
	<?php redirect('admin'); ?>
<?php endif ?>
<?php $databulan = $this->db->query("SELECT * FROM bulan order by id")->result_array(); ?>
<?php $datatahun = $this->db->query("SELECT * FROM tahun")->result_array(); ?>
<div class="container-fluid">
	<div class="row mb-3">
		<div class="col-md float-left">
			<a>
				<h2 class="mt-4 content-text">Rekap Triwulan INM</h2>
			</a>
		</div>
		<div class="col-md float-right">
			<form action="" method="post" accept-charset="utf-8">
				<div class="input-group mt-4">
					<select class="&nbsp;&nbsp; list-dt form-control  ml-2 contont-text fa-search" name="tahun" id="tahun" style="width: 30%" onkeyup="myFunction()">
						<option selected value=''>Pilih Tahun</option>
						<?php foreach ($datatahun as $thn) :
							$sel = "";
							if ($tahun == $thn['tahun']) {
								$sel = "selected";
							} ?>
							<option value="<?= $thn['tahun'] ?>" <?php echo $sel; ?>><?= $thn['tahun'] ?></option>
						<?php endforeach ?>
					</select>
					<div class="input-group-append">
						<button class="btn btn-info" type="submit" name="search_tahun"><i class="fas fa-fw fa-search"></i></button>
						<a href="<?= base_url('admin/monitoring_pelaporan_user'); ?>" class="btn btn-secondary ml-2">
							<i class="fas fa-fw fa-undo"></i>Kembali
						</a>
					</div>
				</div>
			</form>
		</div>
	</div>
	<div class="row-table slideout-table h-auto">
		<div class="col">
			<table class="table table-striped mb-4 maintable thtable" id="table_bln_admin" style="height:600px;">
				<thead>
					<tr align="center">
						<th class="align-middle border-right border-left" scope="col" rowspan="2">No</th>
						<th class="align-middle border-right" scope="col" rowspan="2">Kode RS</th>
						<th class="align-middle border-right" scope="col" rowspan="2">Nama RS</th>
						<!-- <th class="align-middle border-right" scope="col" rowspan="2">Alamat</th>
            			<th class="align-middle border-right" scope="col" rowspan="2">Kab / Kota</th>
            			<th class="align-middle border-right" scope="col" rowspan="2">Provinsi</th>
            			<th class="align-middle border-right" scope="col" rowspan="2">Kelas</th>
            			<th class="align-middle border-right" scope="col" rowspan="2">Jenis</th>
           				<th class="align-middle border-right" scope="col" rowspan="2">Penyelenggara</th>
            			<th class="align-middle border-right" scope="col" rowspan="2">Telepon</th> -->
						<th class="align-middle border-right" scope="col" rowspan="2">Tahun</th>
						<th class="align-middle border-right" scope="col" colspan="4">Kepatuhan Kebersihan Tangan (>=85%)</th>
						<th class="align-middle border-right" scope="col" colspan="4">Kepatuhan penggunaan Alat Pelindung Diri (100%)</th>
						<th class="align-middle border-right" scope="col" colspan="4">Kepatuhan identifikasi pasien (100%)</th>
						<th class="align-middle border-right" scope="col" colspan="4"> Waktu tanggap seksio sesarea emergensi (>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="4">Waktu tunggu rawat jalan(>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="4">Penundaan operasi elektif (<5%)< /th>
						<th class="align-middle border-right" scope="col" colspan="4">Kepatuhan waktu visite dokter (>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="4">Pelaporan hasil kritis laboratorium (100%)</th>
						<th class="align-middle border-right" scope="col" colspan="4">Kepatuhan Penggunaan Formularium Nasional/Formularium RS (>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="4">Kepatuhan terhadap clinical pathway (>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="4">Kepatuhan upaya pencegahan risiko pasien jatuh (100%)</th>
						<th class="align-middle border-right" scope="col" colspan="4">Kecepatan waktu tanggap Komplain (>=80%)</th>
						<th class="align-middle border-right" scope="col" colspan="4">Kepuasan pasien (>76.61%)</th>
					</tr>
					<tr align="center">
						<th class="align-middle border-right" scope="col">TW1</th>
						<th class="align-middle border-right" scope="col">TW2</th>
						<th class="align-middle border-right" scope="col">TW3</th>
						<th class="align-middle border-right" scope="col">TW4</th>
						<th class="align-middle border-right" scope="col">TW1</th>
						<th class="align-middle border-right" scope="col">TW2</th>
						<th class="align-middle border-right" scope="col">TW3</th>
						<th class="align-middle border-right" scope="col">TW4</th>
						<th class="align-middle border-right" scope="col">TW1</th>
						<th class="align-middle border-right" scope="col">TW2</th>
						<th class="align-middle border-right" scope="col">TW3</th>
						<th class="align-middle border-right" scope="col">TW4</th>
						<th class="align-middle border-right" scope="col">TW1</th>
						<th class="align-middle border-right" scope="col">TW2</th>
						<th class="align-middle border-right" scope="col">TW3</th>
						<th class="align-middle border-right" scope="col">TW4</th>
						<th class="align-middle border-right" scope="col">TW1</th>
						<th class="align-middle border-right" scope="col">TW2</th>
						<th class="align-middle border-right" scope="col">TW3</th>
						<th class="align-middle border-right" scope="col">TW4</th>
						<th class="align-middle border-right" scope="col">TW1</th>
						<th class="align-middle border-right" scope="col">TW2</th>
						<th class="align-middle border-right" scope="col">TW3</th>
						<th class="align-middle border-right" scope="col">TW4</th>
						<th class="align-middle border-right" scope="col">TW1</th>
						<th class="align-middle border-right" scope="col">TW2</th>
						<th class="align-middle border-right" scope="col">TW3</th>
						<th class="align-middle border-right" scope="col">TW4</th>
						<th class="align-middle border-right" scope="col">TW1</th>
						<th class="align-middle border-right" scope="col">TW2</th>
						<th class="align-middle border-right" scope="col">TW3</th>
						<th class="align-middle border-right" scope="col">TW4</th>
						<th class="align-middle border-right" scope="col">TW1</th>
						<th class="align-middle border-right" scope="col">TW2</th>
						<th class="align-middle border-right" scope="col">TW3</th>
						<th class="align-middle border-right" scope="col">TW4</th>
						<th class="align-middle border-right" scope="col">TW1</th>
						<th class="align-middle border-right" scope="col">TW2</th>
						<th class="align-middle border-right" scope="col">TW3</th>
						<th class="align-middle border-right" scope="col">TW4</th>
						<th class="align-middle border-right" scope="col">TW1</th>
						<th class="align-middle border-right" scope="col">TW2</th>
						<th class="align-middle border-right" scope="col">TW3</th>
						<th class="align-middle border-right" scope="col">TW4</th>
						<th class="align-middle border-right" scope="col">TW1</th>
						<th class="align-middle border-right" scope="col">TW2</th>
						<th class="align-middle border-right" scope="col">TW3</th>
						<th class="align-middle border-right" scope="col">TW4</th>
						<th class="align-middle border-right" scope="col">TW1</th>
						<th class="align-middle border-right" scope="col">TW2</th>
						<th class="align-middle border-right" scope="col">TW3</th>
						<th class="align-middle border-right" scope="col">TW4</th>

					</tr>
				</thead>
				<tbody>
					<?php $index = 0;
					foreach ($data_rs as $rekap_rs) { ?>
						<tr align="center">
							<th scope="row"><?= ++$start ?></th>
							<td><?= $rekap_rs['rekap_koders'] ?></td>
							<td><?= $rekap_rs['data_NAMARS'] ?></td>
							<!-- <td><?= $rekap_rs['data_ALAMATRS'] ?></td>
						<td><?= $rekap_rs['data_KABUPATENRS'] ?></td>
						<td><?= $rekap_rs['data_propinsi'] ?></td>
						<td><?= $rekap_rs['data_kelas'] ?></td>
						<td><?= $rekap_rs['data_jenis'] ?></td>
						<td><?= $rekap_rs['data_penyelenggara'] ?></td>                        
						<td><?= $rekap_rs['data_telepon'] ?></td> -->
							<td><?= $rekap_rs['rekap_tahun'] ?></td>
							<!-- KKT -->
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kkt WHERE bulan = 1 AND kkt.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kkt WHERE bulan = 2  AND kkt.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kkt WHERE bulan = 3  AND kkt.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kkt WHERE bulan = 4  AND kkt.tahun = " . $rekap_rs['rekap_tahun'] . " AND kkt.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kkt WHERE bulan = 5  AND kkt.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kkt WHERE bulan = 6  AND kkt.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kkt WHERE bulan = 7  AND kkt.tahun = " . $rekap_rs['rekap_tahun'] . " AND kkt.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kkt WHERE bulan = 8  AND kkt.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kkt WHERE bulan = 9  AND kkt.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kkt WHERE bulan = 10  AND kkt.tahun = " . $rekap_rs['rekap_tahun'] . " AND kkt.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kkt WHERE bulan = 11  AND kkt.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kkt WHERE bulan = 12  AND kkt.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<!-- KPADP -->
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kpapd WHERE bulan = 1 AND kpapd.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kpapd WHERE bulan = 2  AND kpapd.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kpapd WHERE bulan = 3  AND kpapd.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kpapd WHERE bulan = 4  AND kpapd.tahun = " . $rekap_rs['rekap_tahun'] . " AND kpapd.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kpapd WHERE bulan = 5  AND kpapd.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kpapd WHERE bulan = 6  AND kpapd.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kpapd WHERE bulan = 7  AND kpapd.tahun = " . $rekap_rs['rekap_tahun'] . " AND kpapd.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kpapd WHERE bulan = 8  AND kpapd.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kpapd WHERE bulan = 9  AND kpapd.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kpapd WHERE bulan = 10  AND kpapd.tahun = " . $rekap_rs['rekap_tahun'] . " AND kpapd.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kpapd WHERE bulan = 11  AND kpapd.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kpapd WHERE bulan = 12  AND kpapd.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<!-- KIP -->
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kip WHERE bulan = 1 AND kip.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kip WHERE bulan = 2  AND kip.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kip WHERE bulan = 3  AND kip.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kip WHERE bulan = 4  AND kip.tahun = " . $rekap_rs['rekap_tahun'] . " AND kip.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kip WHERE bulan = 5  AND kip.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kip WHERE bulan = 6  AND kip.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kip WHERE bulan = 7  AND kip.tahun = " . $rekap_rs['rekap_tahun'] . " AND kip.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kip WHERE bulan = 8  AND kip.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kip WHERE bulan = 9  AND kip.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kip WHERE bulan = 10  AND kip.tahun = " . $rekap_rs['rekap_tahun'] . " AND kip.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kip WHERE bulan = 11  AND kip.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kip WHERE bulan = 12  AND kip.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<!-- WTSSE -->
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM wtsse WHERE bulan = 1 AND wtsse.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM wtsse WHERE bulan = 2  AND wtsse.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM wtsse WHERE bulan = 3  AND wtsse.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM wtsse WHERE bulan = 4  AND wtsse.tahun = " . $rekap_rs['rekap_tahun'] . " AND wtsse.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM wtsse WHERE bulan = 5  AND wtsse.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM wtsse WHERE bulan = 6  AND wtsse.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM wtsse WHERE bulan = 7  AND wtsse.tahun = " . $rekap_rs['rekap_tahun'] . " AND wtsse.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM wtsse WHERE bulan = 8  AND wtsse.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM wtsse WHERE bulan = 9  AND wtsse.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM wtsse WHERE bulan = 10  AND wtsse.tahun = " . $rekap_rs['rekap_tahun'] . " AND wtsse.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM wtsse WHERE bulan = 11  AND wtsse.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM wtsse WHERE bulan = 12  AND wtsse.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<!-- WTRJ -->
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM wtrj WHERE bulan = 1 AND wtrj.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM wtrj WHERE bulan = 2  AND wtrj.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM wtrj WHERE bulan = 3  AND wtrj.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM wtrj WHERE bulan = 4  AND wtrj.tahun = " . $rekap_rs['rekap_tahun'] . " AND wtrj.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM wtrj WHERE bulan = 5  AND wtrj.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM wtrj WHERE bulan = 6  AND wtrj.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM wtrj WHERE bulan = 7  AND wtrj.tahun = " . $rekap_rs['rekap_tahun'] . " AND wtrj.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM wtrj WHERE bulan = 8  AND wtrj.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM wtrj WHERE bulan = 9  AND wtrj.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM wtrj WHERE bulan = 10  AND wtrj.tahun = " . $rekap_rs['rekap_tahun'] . " AND wtrj.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM wtrj WHERE bulan = 11  AND wtrj.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM wtrj WHERE bulan = 12  AND wtrj.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<!-- POE -->
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM poe WHERE bulan = 1 AND poe.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM poe WHERE bulan = 2  AND poe.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM poe WHERE bulan = 3  AND poe.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM poe WHERE bulan = 4  AND poe.tahun = " . $rekap_rs['rekap_tahun'] . " AND poe.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM poe WHERE bulan = 5  AND poe.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM poe WHERE bulan = 6  AND poe.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM poe WHERE bulan = 7  AND poe.tahun = " . $rekap_rs['rekap_tahun'] . " AND poe.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM poe WHERE bulan = 8  AND poe.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM poe WHERE bulan = 9  AND poe.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM poe WHERE bulan = 10  AND poe.tahun = " . $rekap_rs['rekap_tahun'] . " AND poe.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM poe WHERE bulan = 11  AND poe.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM poe WHERE bulan = 12  AND poe.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<!-- KWV -->
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kwv WHERE bulan = 1 AND kwv.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kwv WHERE bulan = 2  AND kwv.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kwv WHERE bulan = 3  AND kwv.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kwv WHERE bulan = 4  AND kwv.tahun = " . $rekap_rs['rekap_tahun'] . " AND kwv.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kwv WHERE bulan = 5  AND kwv.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kwv WHERE bulan = 6  AND kwv.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kwv WHERE bulan = 7  AND kwv.tahun = " . $rekap_rs['rekap_tahun'] . " AND kwv.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kwv WHERE bulan = 8  AND kwv.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kwv WHERE bulan = 9  AND kwv.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kwv WHERE bulan = 10  AND kwv.tahun = " . $rekap_rs['rekap_tahun'] . " AND kwv.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kwv WHERE bulan = 11  AND kwv.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kwv WHERE bulan = 12  AND kwv.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<!-- PHKL -->
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM phkl WHERE bulan = 1 AND phkl.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM phkl WHERE bulan = 2  AND phkl.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM phkl WHERE bulan = 3  AND phkl.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM phkl WHERE bulan = 4  AND phkl.tahun = " . $rekap_rs['rekap_tahun'] . " AND phkl.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM phkl WHERE bulan = 5  AND phkl.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM phkl WHERE bulan = 6  AND phkl.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM phkl WHERE bulan = 7  AND phkl.tahun = " . $rekap_rs['rekap_tahun'] . " AND phkl.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM phkl WHERE bulan = 8  AND phkl.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM phkl WHERE bulan = 9  AND phkl.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM phkl WHERE bulan = 10  AND phkl.tahun = " . $rekap_rs['rekap_tahun'] . " AND phkl.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM phkl WHERE bulan = 11  AND phkl.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM phkl WHERE bulan = 12  AND phkl.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<!-- KPFN -->
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kpfn_kpf WHERE bulan = 1 AND kpfn_kpf.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kpfn_kpf WHERE bulan = 2  AND kpfn_kpf.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kpfn_kpf WHERE bulan = 3  AND kpfn_kpf.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kpfn_kpf WHERE bulan = 4  AND kpfn_kpf.tahun = " . $rekap_rs['rekap_tahun'] . " AND kpfn_kpf.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kpfn_kpf WHERE bulan = 5  AND kpfn_kpf.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kpfn_kpf WHERE bulan = 6  AND kpfn_kpf.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kpfn_kpf WHERE bulan = 7  AND kpfn_kpf.tahun = " . $rekap_rs['rekap_tahun'] . " AND kpfn_kpf.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kpfn_kpf WHERE bulan = 8  AND kpfn_kpf.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kpfn_kpf WHERE bulan = 9  AND kpfn_kpf.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kpfn_kpf WHERE bulan = 10  AND kpfn_kpf.tahun = " . $rekap_rs['rekap_tahun'] . " AND kpfn_kpf.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kpfn_kpf WHERE bulan = 11  AND kpfn_kpf.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kpfn_kpf WHERE bulan = 12  AND kpfn_kpf.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<!-- KTCP -->
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM ktcp WHERE bulan = 1 AND ktcp.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM ktcp WHERE bulan = 2  AND ktcp.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM ktcp WHERE bulan = 3  AND ktcp.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM ktcp WHERE bulan = 4  AND ktcp.tahun = " . $rekap_rs['rekap_tahun'] . " AND ktcp.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM ktcp WHERE bulan = 5  AND ktcp.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM ktcp WHERE bulan = 6  AND ktcp.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM ktcp WHERE bulan = 7  AND ktcp.tahun = " . $rekap_rs['rekap_tahun'] . " AND ktcp.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM ktcp WHERE bulan = 8  AND ktcp.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM ktcp WHERE bulan = 9  AND ktcp.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM ktcp WHERE bulan = 10  AND ktcp.tahun = " . $rekap_rs['rekap_tahun'] . " AND ktcp.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM ktcp WHERE bulan = 11  AND ktcp.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM ktcp WHERE bulan = 12  AND ktcp.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<!-- KUPR -->
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kupr WHERE bulan = 1 AND kupr.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kupr WHERE bulan = 2  AND kupr.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kupr WHERE bulan = 3  AND kupr.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kupr WHERE bulan = 4  AND kupr.tahun = " . $rekap_rs['rekap_tahun'] . " AND kupr.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kupr WHERE bulan = 5  AND kupr.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kupr WHERE bulan = 6  AND kupr.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kupr WHERE bulan = 7  AND kupr.tahun = " . $rekap_rs['rekap_tahun'] . " AND kupr.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kupr WHERE bulan = 8  AND kupr.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kupr WHERE bulan = 9  AND kupr.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kupr WHERE bulan = 10  AND kupr.tahun = " . $rekap_rs['rekap_tahun'] . " AND kupr.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kupr WHERE bulan = 11  AND kupr.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kupr WHERE bulan = 12  AND kupr.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<!-- KWT -->
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kwt WHERE bulan = 1 AND kwt.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kwt WHERE bulan = 2  AND kwt.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kwt WHERE bulan = 3  AND kwt.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kwt WHERE bulan = 4  AND kwt.tahun = " . $rekap_rs['rekap_tahun'] . " AND kwt.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kwt WHERE bulan = 5  AND kwt.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kwt WHERE bulan = 6  AND kwt.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kwt WHERE bulan = 7  AND kwt.tahun = " . $rekap_rs['rekap_tahun'] . " AND kwt.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kwt WHERE bulan = 8  AND kwt.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kwt WHERE bulan = 9  AND kwt.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
							a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar'
						FROM ((SELECT * FROM kwt WHERE bulan = 10  AND kwt.tahun = " . $rekap_rs['rekap_tahun'] . " AND kwt.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kwt WHERE bulan = 11  AND kwt.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kwt WHERE bulan = 12  AND kwt.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = (($cap['numerator_jan'] + $cap['numerator_feb'] + $cap['numerator_mar']) /
										($cap['denumerator_jan'] + $cap['denumerator_feb'] + $cap['denumerator_mar'])) * 100;

									if (empty($cap_kw1)) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<!-- KPK -->
							<?php
							$data_cap = $this->db->query("SELECT a.capaian AS 'capaian_jan', b.capaian AS 'capaian_feb',  c.capaian AS 'capaian_mar'
						FROM ((SELECT * FROM kpk WHERE bulan = 1 AND kpk.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kpk WHERE bulan = 2  AND kpk.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kpk WHERE bulan = 3  AND kpk.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = ($cap['capaian_jan'] + $cap['capaian_feb'] + $cap['capaian_mar']) / 3;

									if (empty($cap['capaian_jan']) || empty($cap['capaian_feb'])) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.capaian AS 'capaian_jan', b.capaian AS 'capaian_feb',  c.capaian AS 'capaian_mar'
						FROM ((SELECT * FROM kpk WHERE bulan = 4  AND kpk.tahun = " . $rekap_rs['rekap_tahun'] . " AND kpk.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kpk WHERE bulan = 5  AND kpk.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kpk WHERE bulan = 6  AND kpk.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = ($cap['capaian_jan'] + $cap['capaian_feb'] + $cap['capaian_mar']) / 3;

									if (empty($cap['capaian_jan']) || empty($cap['capaian_feb'])) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.capaian AS 'capaian_jan', b.capaian AS 'capaian_feb',  c.capaian AS 'capaian_mar'
						FROM ((SELECT * FROM kpk WHERE bulan = 7  AND kpk.tahun = " . $rekap_rs['rekap_tahun'] . " AND kpk.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kpk WHERE bulan = 8  AND kpk.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kpk WHERE bulan = 9  AND kpk.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = ($cap['capaian_jan'] + $cap['capaian_feb'] + $cap['capaian_mar']) / 3;

									if (empty($cap['capaian_jan']) || empty($cap['capaian_feb'])) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>
							<?php
							$data_cap = $this->db->query("SELECT a.capaian AS 'capaian_jan', b.capaian AS 'capaian_feb',  c.capaian AS 'capaian_mar'
						FROM ((SELECT * FROM kpk WHERE bulan = 10  AND kpk.tahun = " . $rekap_rs['rekap_tahun'] . " AND kpk.kode_rs = " . $rekap_rs['rekap_koders'] . ") a, 
						(SELECT * FROM kpk WHERE bulan = 11  AND kpk.tahun = " . $rekap_rs['rekap_tahun'] . ") b,
						(SELECT * FROM kpk WHERE bulan = 12  AND kpk.tahun = " . $rekap_rs['rekap_tahun'] . ") c) 
						WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result_array(); ?>
							<td><?php foreach ($data_cap as $cap):
									$cap_kw1 = ($cap['capaian_jan'] + $cap['capaian_feb'] + $cap['capaian_mar']) / 3;

									if (empty($cap['capaian_jan']) || empty($cap['capaian_feb'])) {
										echo ('0');
									} else {
										echo (number_format($cap_kw1, ((int) $cap_kw1 == $cap_kw1 ? 0 : 0), '.', ','));
									}
								endforeach; ?></td>

						</tr>
					<?php } ?>
				</tbody>
			</table>

			<?= $this->pagination->create_links(); ?>
		</div>
	</div>
	<div class="row mb-3">
		<div class="col-md float-right">
			<button type="download" name="download" onclick="tableToExcel('table_bln_admin', 'Rekap Bulanan')" class="btn btn-success btn-form btn-lg mt-2" id="download">Download Excel</button>
		</div>
	</div>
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
	})()
</script>

<!-- Modal Detail-->
<div class="modal fade" id="searchInfo" tabindex="-1" role="dialog" aria-labelledby="modalDetailTitle" aria-hidden="true">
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
						<input class="form-control" type="text" name="detail_token" id="detail_token" placeholder="Kelas" />
					</div>
					<div class="row">
						<div class="form-group col-md-6">
							<small class="form-text text-muted">Nama</small>
							<input class="form-control" type="text" name="detail_nama" id="detail_nama" placeholder="Nama Lengkap" />
						</div>
						<div class="form-group col-md-6">
							<small class="form-text text-muted">Kelas</small>
							<input class="form-control" type="text" name="detail_kelas" id="detail_kelas" placeholder="Kelas" />
						</div>
					</div>
					<div class="form-group">
						<small class="form-text text-muted">Tanggal Daftar</small>
						<input class="form-control" type="text" name="detail_tanggal_daftar" id="detail_tanggal_daftar" placeholder="Kelas" />
					</div>
					<div class="form-group">
						<small class="form-text text-muted">Jenis Kelamin</small>
						<input class="form-control" type="text" name="detail_jk" id="detail_jk" placeholder="Kelas" />
					</div>
					<div class="form-group">
						<small class="form-text text-muted">Tempat dan Tanggal Lahir</small>
						<input class="form-control" type="text" name="detail_ttl" id="detail_ttl" placeholder="Tempat Lahir" />
					</div>
					<div class="form-group">
						<small class="form-text text-muted">No. Handphone</small>
						<input class="form-control" type="text" name="detail_no_hp" id="detail_no_hp" placeholder="Nomor Handphone" />
					</div>
					<div class="form-group">
						<small class="form-text text-muted">Email</small>
						<input class="form-control" type="text" name="detail_email" id="detail_email" placeholder="Email" />
					</div>
					<div class="form-group">
						<small class="form-text text-muted">Semester</small>
						<input class="form-control" type="text" name="detail_semester" id="detail_semester" placeholder="Semester" />
					</div>
					<div class="form-group">
						<small class="form-text text-muted">IPK</small>
						<input type="text" name="detail_ipk" id="detail_ipk" class="mb-0 form-control" placeholder="IPK" />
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