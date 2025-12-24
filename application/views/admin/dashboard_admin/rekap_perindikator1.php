<?php if (empty($this->session->userdata("nip"))) redirect('admin');?>
<?php $str_bulan = array("Bulan","Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");?>

<div class="container-fluid">
	<div class="row mb-3">
		<div class="col-md float-left">
			<h2 class="mt-1 content-text">Rekap Perindikator</h2>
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
			<table class="table table-striped mb-4 maintable thtable" id="table_bln" style="height:600px;">
				<thead >
					<tr align="center">
						<th class="align-middle border-right border-left" rowspan="2">No</th>
						<th class="align-middle border-right" rowspan="2">Kode RS</th>
            			<th class="align-middle border-right" rowspan="2">Kab/Kota</th>
            			<th class="align-middle border-right" rowspan="2">Provinsi</th>
						<th class="align-middle border-right" rowspan="2">Tahun</th>
						<th class="align-middle border-right" colspan="12">Januari</th>
						<th class="align-middle border-right" colspan="12">Februari</th>
						<th class="align-middle border-right" colspan="12">Maret</th>
						<th class="align-middle border-right" colspan="12">April</th>
						<th class="align-middle border-right" colspan="12">Mei</th>
						<th class="align-middle border-right" colspan="13">Juni</th>
						<th class="align-middle border-right" colspan="12">Juli</th>
						<th class="align-middle border-right" colspan="12">Agustus</th>
						<th class="align-middle border-right" colspan="12">September</th>
						<th class="align-middle border-right" colspan="12">Oktober</th>
						<th class="align-middle border-right" colspan="12">November</th>
						<th class="align-middle border-right" colspan="13">Desember</th>
					</tr>
                    <tr>
                        <!-- Januari -->
                        <td class="align-middle border-right">1</td>
                        <td class="align-middle border-right">2</td>
                        <td class="align-middle border-right">3</td>
                        <td class="align-middle border-right">4</td>
                        <td class="align-middle border-right">5</td>
                        <td class="align-middle border-right">6</td>
                        <td class="align-middle border-right">7</td>
                        <td class="align-middle border-right">8</td>
                        <td class="align-middle border-right">9</td>
                        <td class="align-middle border-right">10</td>
                        <td class="align-middle border-right">11</td>
                        <td class="align-middle border-right">12</td>
                        <!-- Februari -->
                        <td class="align-middle border-right">1</td>
                        <td class="align-middle border-right">2</td>
                        <td class="align-middle border-right">3</td>
                        <td class="align-middle border-right">4</td>
                        <td class="align-middle border-right">5</td>
                        <td class="align-middle border-right">6</td>
                        <td class="align-middle border-right">7</td>
                        <td class="align-middle border-right">8</td>
                        <td class="align-middle border-right">9</td>
                        <td class="align-middle border-right">10</td>
                        <td class="align-middle border-right">11</td>
                        <td class="align-middle border-right">12</td>
                        <!-- Maret -->
                        <td class="align-middle border-right">1</td>
                        <td class="align-middle border-right">2</td>
                        <td class="align-middle border-right">3</td>
                        <td class="align-middle border-right">4</td>
                        <td class="align-middle border-right">5</td>
                        <td class="align-middle border-right">6</td>
                        <td class="align-middle border-right">7</td>
                        <td class="align-middle border-right">8</td>
                        <td class="align-middle border-right">9</td>
                        <td class="align-middle border-right">10</td>
                        <td class="align-middle border-right">11</td>
                        <td class="align-middle border-right">12</td>
                        <!-- April -->
                        <td class="align-middle border-right">1</td>
                        <td class="align-middle border-right">2</td>
                        <td class="align-middle border-right">3</td>
                        <td class="align-middle border-right">4</td>
                        <td class="align-middle border-right">5</td>
                        <td class="align-middle border-right">6</td>
                        <td class="align-middle border-right">7</td>
                        <td class="align-middle border-right">8</td>
                        <td class="align-middle border-right">9</td>
                        <td class="align-middle border-right">10</td>
                        <td class="align-middle border-right">11</td>
                        <td class="align-middle border-right">12</td>
                        <!-- Mei -->
                        <td class="align-middle border-right">1</td>
                        <td class="align-middle border-right">2</td>
                        <td class="align-middle border-right">3</td>
                        <td class="align-middle border-right">4</td>
                        <td class="align-middle border-right">5</td>
                        <td class="align-middle border-right">6</td>
                        <td class="align-middle border-right">7</td>
                        <td class="align-middle border-right">8</td>
                        <td class="align-middle border-right">9</td>
                        <td class="align-middle border-right">10</td>
                        <td class="align-middle border-right">11</td>
                        <td class="align-middle border-right">12</td>
                        <!-- Juni -->
                        <td class="align-middle border-right">1</td>
                        <td class="align-middle border-right">2</td>
                        <td class="align-middle border-right">3</td>
                        <td class="align-middle border-right">4</td>
                        <td class="align-middle border-right">5</td>
                        <td class="align-middle border-right">6</td>
                        <td class="align-middle border-right">7</td>
                        <td class="align-middle border-right">8</td>
                        <td class="align-middle border-right">9</td>
                        <td class="align-middle border-right">10</td>
                        <td class="align-middle border-right">11</td>
                        <td class="align-middle border-right">12</td>
                        <td class="align-middle border-right">13</td>
                        <!-- Juli -->
                        <td class="align-middle border-right">1</td>
                        <td class="align-middle border-right">2</td>
                        <td class="align-middle border-right">3</td>
                        <td class="align-middle border-right">4</td>
                        <td class="align-middle border-right">5</td>
                        <td class="align-middle border-right">6</td>
                        <td class="align-middle border-right">7</td>
                        <td class="align-middle border-right">8</td>
                        <td class="align-middle border-right">9</td>
                        <td class="align-middle border-right">10</td>
                        <td class="align-middle border-right">11</td>
                        <td class="align-middle border-right">12</td>
                        <!-- Agustus -->
                        <td class="align-middle border-right">1</td>
                        <td class="align-middle border-right">2</td>
                        <td class="align-middle border-right">3</td>
                        <td class="align-middle border-right">4</td>
                        <td class="align-middle border-right">5</td>
                        <td class="align-middle border-right">6</td>
                        <td class="align-middle border-right">7</td>
                        <td class="align-middle border-right">8</td>
                        <td class="align-middle border-right">9</td>
                        <td class="align-middle border-right">10</td>
                        <td class="align-middle border-right">11</td>
                        <td class="align-middle border-right">12</td>
                        <!-- September -->
                        <td class="align-middle border-right">1</td>
                        <td class="align-middle border-right">2</td>
                        <td class="align-middle border-right">3</td>
                        <td class="align-middle border-right">4</td>
                        <td class="align-middle border-right">5</td>
                        <td class="align-middle border-right">6</td>
                        <td class="align-middle border-right">7</td>
                        <td class="align-middle border-right">8</td>
                        <td class="align-middle border-right">9</td>
                        <td class="align-middle border-right">10</td>
                        <td class="align-middle border-right">11</td>
                        <td class="align-middle border-right">12</td>
                        <!-- Oktober -->
                        <td class="align-middle border-right">1</td>
                        <td class="align-middle border-right">2</td>
                        <td class="align-middle border-right">3</td>
                        <td class="align-middle border-right">4</td>
                        <td class="align-middle border-right">5</td>
                        <td class="align-middle border-right">6</td>
                        <td class="align-middle border-right">7</td>
                        <td class="align-middle border-right">8</td>
                        <td class="align-middle border-right">9</td>
                        <td class="align-middle border-right">10</td>
                        <td class="align-middle border-right">11</td>
                        <td class="align-middle border-right">12</td>
                        <!-- November -->
                        <td class="align-middle border-right">1</td>
                        <td class="align-middle border-right">2</td>
                        <td class="align-middle border-right">3</td>
                        <td class="align-middle border-right">4</td>
                        <td class="align-middle border-right">5</td>
                        <td class="align-middle border-right">6</td>
                        <td class="align-middle border-right">7</td>
                        <td class="align-middle border-right">8</td>
                        <td class="align-middle border-right">9</td>
                        <td class="align-middle border-right">10</td>
                        <td class="align-middle border-right">11</td>
                        <td class="align-middle border-right">12</td>
                        <!-- Desember -->
                        <td class="align-middle border-right">1</td>
                        <td class="align-middle border-right">2</td>
                        <td class="align-middle border-right">3</td>
                        <td class="align-middle border-right">4</td>
                        <td class="align-middle border-right">5</td>
                        <td class="align-middle border-right">6</td>
                        <td class="align-middle border-right">7</td>
                        <td class="align-middle border-right">8</td>
                        <td class="align-middle border-right">9</td>
                        <td class="align-middle border-right">10</td>
                        <td class="align-middle border-right">11</td>
                        <td class="align-middle border-right">12</td>
                        <td class="align-middle border-right">13</td>
                    </tr>
				</thead>

				<tbody>
					<?php if (empty($rekap_perindikator)):?>
						<tr align="center">
							<td colspan="18">
								<strong>Silahkan pilih tahun dan klik tombol cari</strong>
							</td>
						</tr>
					<?php endif ?>

					<?php foreach ($rekap_perindikator as $rp):?>
                        <?php
                            $rekapJanuari = $this->models_admin->getRekap($rp['data_tahun'], 1);
                            $rekapFebruari = $this->models_admin->getRekap($rp['data_tahun'], 2);
                            $rekapMaret = $this->models_admin->getRekap($rp['data_tahun'], 3);
                            $rekapApril = $this->models_admin->getRekap($rp['data_tahun'], 4);
                            $rekapMei = $this->models_admin->getRekap($rp['data_tahun'], 5);
                            $rekapJuni = $this->models_admin->getRekap($rp['data_tahun'], 6);
                            $rekapJuli = $this->models_admin->getRekap($rp['data_tahun'], 7);
                            $rekapAgustus = $this->models_admin->getRekap($rp['data_tahun'], 8);
                            $rekapSeptember = $this->models_admin->getRekap($rp['data_tahun'], 9);
                            $rekapOktober = $this->models_admin->getRekap($rp['data_tahun'], 10);
                            $rekapNovember = $this->models_admin->getRekap($rp['data_tahun'], 11);
                            $rekapDesember = $this->models_admin->getRekap($rp['data_tahun'], 12);
                        ?>
						<tr align="center">
							<th><?=++$start?></th>
                            <td><?= $rp['rekap_koders'] ?></td>
                            <td><?= $rp['data_KABUPATENRS'] ?></td>
                            <td><?= $rp['data_propinsi'] ?></td>
                            <td><?= $rp['data_tahun'] ?></td>
                            <!-- Januari -->
                            <td><?= $rekapJanuari['kkt'] . '%'; ?></td>
                            <td><?= $rekapJanuari['kpapd'] . '%'; ?></td>
                            <td><?= $rekapJanuari['kip'] . '%'; ?></td>
                            <td><?= $rekapJanuari['wtsse'] . '%'; ?></td>
                            <td><?= $rekapJanuari['wtrj'] . '%'; ?></td>
                            <td><?= $rekapJanuari['poe'] . '%'; ?></td>
                            <td><?= $rekapJanuari['kwv'] . '%'; ?></td>
                            <td><?= $rekapJanuari['phkl'] . '%'; ?></td>
                            <td><?= $rekapJanuari['kpfn'] . '%'; ?></td>
                            <td><?= $rekapJanuari['ktcp'] . '%'; ?></td>
                            <td><?= $rekapJanuari['kupr'] . '%'; ?></td>
                            <td><?= $rekapJanuari['kwt'] . '%'; ?></td>
                            <!-- Februari -->
                            <td><?= $rekapFebruari['kkt'] . '%'; ?></td>
                            <td><?= $rekapFebruari['kpapd'] . '%'; ?></td>
                            <td><?= $rekapFebruari['kip'] . '%'; ?></td>
                            <td><?= $rekapFebruari['wtsse'] . '%'; ?></td>
                            <td><?= $rekapFebruari['wtrj'] . '%'; ?></td>
                            <td><?= $rekapFebruari['poe'] . '%'; ?></td>
                            <td><?= $rekapFebruari['kwv'] . '%'; ?></td>
                            <td><?= $rekapFebruari['phkl'] . '%'; ?></td>
                            <td><?= $rekapFebruari['kpfn'] . '%'; ?></td>
                            <td><?= $rekapFebruari['ktcp'] . '%'; ?></td>
                            <td><?= $rekapFebruari['kupr'] . '%'; ?></td>
                            <td><?= $rekapFebruari['kwt'] . '%'; ?></td>
                            <!-- Maret -->
                            <td><?= $rekapMaret['kkt'] . '%'; ?></td>
                            <td><?= $rekapMaret['kpapd'] . '%'; ?></td>
                            <td><?= $rekapMaret['kip'] . '%'; ?></td>
                            <td><?= $rekapMaret['wtsse'] . '%'; ?></td>
                            <td><?= $rekapMaret['wtrj'] . '%'; ?></td>
                            <td><?= $rekapMaret['poe'] . '%'; ?></td>
                            <td><?= $rekapMaret['kwv'] . '%'; ?></td>
                            <td><?= $rekapMaret['phkl'] . '%'; ?></td>
                            <td><?= $rekapMaret['kpfn'] . '%'; ?></td>
                            <td><?= $rekapMaret['ktcp'] . '%'; ?></td>
                            <td><?= $rekapMaret['kupr'] . '%'; ?></td>
                            <td><?= $rekapMaret['kwt'] . '%'; ?></td>
                            <!-- April -->
                            <td><?= $rekapApril['kkt'] . '%'; ?></td>
                            <td><?= $rekapApril['kpapd'] . '%'; ?></td>
                            <td><?= $rekapApril['kip'] . '%'; ?></td>
                            <td><?= $rekapApril['wtsse'] . '%'; ?></td>
                            <td><?= $rekapApril['wtrj'] . '%'; ?></td>
                            <td><?= $rekapApril['poe'] . '%'; ?></td>
                            <td><?= $rekapApril['kwv'] . '%'; ?></td>
                            <td><?= $rekapApril['phkl'] . '%'; ?></td>
                            <td><?= $rekapApril['kpfn'] . '%'; ?></td>
                            <td><?= $rekapApril['ktcp'] . '%'; ?></td>
                            <td><?= $rekapApril['kupr'] . '%'; ?></td>
                            <td><?= $rekapApril['kwt'] . '%'; ?></td>
                            <!-- Mei -->
                            <td><?= $rekapMei['kkt'] . '%'; ?></td>
                            <td><?= $rekapMei['kpapd'] . '%'; ?></td>
                            <td><?= $rekapMei['kip'] . '%'; ?></td>
                            <td><?= $rekapMei['wtsse'] . '%'; ?></td>
                            <td><?= $rekapMei['wtrj'] . '%'; ?></td>
                            <td><?= $rekapMei['poe'] . '%'; ?></td>
                            <td><?= $rekapMei['kwv'] . '%'; ?></td>
                            <td><?= $rekapMei['phkl'] . '%'; ?></td>
                            <td><?= $rekapMei['kpfn'] . '%'; ?></td>
                            <td><?= $rekapMei['ktcp'] . '%'; ?></td>
                            <td><?= $rekapMei['kupr'] . '%'; ?></td>
                            <td><?= $rekapMei['kwt'] . '%'; ?></td>
                            <!-- Juni -->
                            <td><?= $rekapJuni['kkt'] . '%' ; ?></td>
                            <td><?= $rekapJuni['kpapd'] . '%' ; ?></td>
                            <td><?= $rekapJuni['kip'] . '%' ; ?></td>
                            <td><?= $rekapJuni['wtsse'] . '%' ; ?></td>
                            <td><?= $rekapJuni['wtrj'] . '%' ; ?></td>
                            <td><?= $rekapJuni['poe'] . '%' ; ?></td>
                            <td><?= $rekapJuni['kwv'] . '%' ; ?></td>
                            <td><?= $rekapJuni['phkl'] . '%' ; ?></td>
                            <td><?= $rekapJuni['kpfn'] . '%' ; ?></td>
                            <td><?= $rekapJuni['ktcp'] . '%' ; ?></td>
                            <td><?= $rekapJuni['kupr'] . '%' ; ?></td>
                            <td><?= $rekapJuni['kwt'] . '%' ; ?></td>
                            <td><?= $rekapJuni['kpk'] . '%' ; ?></td>
                            <!-- Juli -->
                            <td><?= $rekapJuli['kkt'] . '%' ; ?></td>
                            <td><?= $rekapJuli['kpapd'] . '%' ; ?></td>
                            <td><?= $rekapJuli['kip'] . '%' ; ?></td>
                            <td><?= $rekapJuli['wtsse'] . '%' ; ?></td>
                            <td><?= $rekapJuli['wtrj'] . '%' ; ?></td>
                            <td><?= $rekapJuli['poe'] . '%' ; ?></td>
                            <td><?= $rekapJuli['kwv'] . '%' ; ?></td>
                            <td><?= $rekapJuli['phkl'] . '%' ; ?></td>
                            <td><?= $rekapJuli['kpfn'] . '%' ; ?></td>
                            <td><?= $rekapJuli['ktcp'] . '%' ; ?></td>
                            <td><?= $rekapJuli['kupr'] . '%' ; ?></td>
                            <td><?= $rekapJuli['kwt'] . '%' ; ?></td>
                            <!-- Agustus -->
                            <td><?= $rekapAgustus['kkt'] . '%' ; ?></td>
                            <td><?= $rekapAgustus['kpapd'] . '%' ; ?></td>
                            <td><?= $rekapAgustus['kip'] . '%' ; ?></td>
                            <td><?= $rekapAgustus['wtsse'] . '%' ; ?></td>
                            <td><?= $rekapAgustus['wtrj'] . '%' ; ?></td>
                            <td><?= $rekapAgustus['poe'] . '%' ; ?></td>
                            <td><?= $rekapAgustus['kwv'] . '%' ; ?></td>
                            <td><?= $rekapAgustus['phkl'] . '%' ; ?></td>
                            <td><?= $rekapAgustus['kpfn'] . '%' ; ?></td>
                            <td><?= $rekapAgustus['ktcp'] . '%' ; ?></td>
                            <td><?= $rekapAgustus['kupr'] . '%' ; ?></td>
                            <td><?= $rekapAgustus['kwt'] . '%' ; ?></td>
                            <!-- September -->
                            <td><?= $rekapSeptember['kkt'] . '%' ; ?></td>
                            <td><?= $rekapSeptember['kpapd'] . '%' ; ?></td>
                            <td><?= $rekapSeptember['kip'] . '%' ; ?></td>
                            <td><?= $rekapSeptember['wtsse'] . '%' ; ?></td>
                            <td><?= $rekapSeptember['wtrj'] . '%' ; ?></td>
                            <td><?= $rekapSeptember['poe'] . '%' ; ?></td>
                            <td><?= $rekapSeptember['kwv'] . '%' ; ?></td>
                            <td><?= $rekapSeptember['phkl'] . '%' ; ?></td>
                            <td><?= $rekapSeptember['kpfn'] . '%' ; ?></td>
                            <td><?= $rekapSeptember['ktcp'] . '%' ; ?></td>
                            <td><?= $rekapSeptember['kupr'] . '%' ; ?></td>
                            <td><?= $rekapSeptember['kwt'] . '%' ; ?></td>
                            <!-- Oktober -->
                            <td><?= $rekapOktober['kkt'] . '%' ; ?></td>
                            <td><?= $rekapOktober['kpapd'] . '%' ; ?></td>
                            <td><?= $rekapOktober['kip'] . '%' ; ?></td>
                            <td><?= $rekapOktober['wtsse'] . '%' ; ?></td>
                            <td><?= $rekapOktober['wtrj'] . '%' ; ?></td>
                            <td><?= $rekapOktober['poe'] . '%' ; ?></td>
                            <td><?= $rekapOktober['kwv'] . '%' ; ?></td>
                            <td><?= $rekapOktober['phkl'] . '%' ; ?></td>
                            <td><?= $rekapOktober['kpfn'] . '%' ; ?></td>
                            <td><?= $rekapOktober['ktcp'] . '%' ; ?></td>
                            <td><?= $rekapOktober['kupr'] . '%' ; ?></td>
                            <td><?= $rekapOktober['kwt'] . '%' ; ?></td>
                            <!-- November -->
                            <td><?= $rekapNovember['kkt'] . '%' ; ?></td>
                            <td><?= $rekapNovember['kpapd'] . '%' ; ?></td>
                            <td><?= $rekapNovember['kip'] . '%' ; ?></td>
                            <td><?= $rekapNovember['wtsse'] . '%' ; ?></td>
                            <td><?= $rekapNovember['wtrj'] . '%' ; ?></td>
                            <td><?= $rekapNovember['poe'] . '%' ; ?></td>
                            <td><?= $rekapNovember['kwv'] . '%' ; ?></td>
                            <td><?= $rekapNovember['phkl'] . '%' ; ?></td>
                            <td><?= $rekapNovember['kpfn'] . '%' ; ?></td>
                            <td><?= $rekapNovember['ktcp'] . '%' ; ?></td>
                            <td><?= $rekapNovember['kupr'] . '%' ; ?></td>
                            <td><?= $rekapNovember['kwt'] . '%' ; ?></td>
                            <!-- Desember -->
                            <td><?= $rekapDesember['kkt'] . '%' ; ?></td>
                            <td><?= $rekapDesember['kpapd'] . '%' ; ?></td>
                            <td><?= $rekapDesember['kip'] . '%' ; ?></td>
                            <td><?= $rekapDesember['wtsse'] . '%' ; ?></td>
                            <td><?= $rekapDesember['wtrj'] . '%' ; ?></td>
                            <td><?= $rekapDesember['poe'] . '%' ; ?></td>
                            <td><?= $rekapDesember['kwv'] . '%' ; ?></td>
                            <td><?= $rekapDesember['phkl'] . '%' ; ?></td>
                            <td><?= $rekapDesember['kpfn'] . '%' ; ?></td>
                            <td><?= $rekapDesember['ktcp'] . '%' ; ?></td>
                            <td><?= $rekapDesember['kupr'] . '%' ; ?></td>
                            <td><?= $rekapDesember['kwt'] . '%' ; ?></td>
                            <td><?= $rekapDesember['kpk'] . '%' ; ?></td>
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