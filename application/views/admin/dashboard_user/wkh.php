<section class="content">
	<div class="row">
		<div class="col-md-12">

			<div class="row mb-3">
				<div class="col-md-6 col-sm-12 float-left">
					<h2 class="mt-1 content-text">Workload, Kepegawaian dan Hunian Tempat Tidur <h4>(Periode Lap. Tahun <?= $tahun ?> Sem. <?= $semester ?>)</h4></h2>
				</div>
                <div class="col-md-6 col-sm-12 float-right">
                    <?php if (empty($final_skor)) { ?>
                        <a href="<?= base_url('ipcaf/form_wkh') ?>" class="btn btn-primary btn-form mt-1 float-right">Isi Data Workload, Kepegawaian dan Hunian Tempat Tidur</a>
                    <?php } else { ?>
                        <a href="<?= base_url('ipcaf/edit_wkh/' . $tahun . $semester) ?>" class="btn btn-primary btn-form mt-1 float-right">Edit Data Workload, Kepegawaian dan Hunian Tempat Tidur</a>
                    <?php } ?>
                    <a href="<?= base_url('ipcaf') ?>" class="btn btn-secondary btn-form mt-1 float-right mr-2">Kembali ke Halaman IPCAF</a>
                </div>
			</div>
        </div>
    </div>

    <div class="row">
		<div class="col">
			<table class="table table-striped mb-4" id="table_data" style="width: 100%;">
                <thead>
                    <tr align="center">
                        <th class="border" style="width: 5%;">No.</th>
                        <th class="border">Komponen</th>
                        <th class="border" style="width: 20%;">Jawaban</th>
                        <!-- <th class="border" style="width: 8%;">Skor</th> -->
                        <th class="border" style="width: 20%;">Komen</th>
                    </tr>
                </thead>
                <tbody>
                    <?php foreach ($komponen as $data) { ?>
                        <tr>
                            <td class="border align-middle text-center" rowspan="<?= $data->no_sub >= 1 ? (int)$data->no_sub + 1  : '' ?>"><?= $data->no ?></td>
                            <td class="border align-middle" colspan="<?= $data->no_sub >= 1 ? "7"  : '' ?>"><?= $data->komponen ?></td>
                            <?php if ($data->no_sub < 1) { ?>
                                <?php $data_skor = $this->Models_ipcaf->getSkor($this->session->userdata('nip'), $tahun, $semester, $data->id); ?>
                                <td class="border align-middle"><?= $data_skor ? $data_skor->jawaban_1 : '-' ?></td>
                                <!-- <td class="border align-middle"><?= $data_skor ? $data_skor->skor_1 : '-' ?></td> -->
                                <td class="border align-middle"><?= $data_skor ? $data_skor->komentar_1 : '-' ?></td>
                            <?php } ?>
                        </tr>
                        <?php if ($data->no_sub >= 1) { ?>
                            <?php $sub_komponen = $this->Models_ipcaf->getIpcafSubKomponen($data->id) ?>
                            <?php foreach ($sub_komponen as $data_sub) { ?>
                                <tr>
                                    <?php $data_skor = $this->Models_ipcaf->getSkor($this->session->userdata('nip'), $tahun, $semester, $data->id, $data_sub->id); ?>
                                    <td class="border align-middle"><?= $data_sub->no_sub ?>. <?= $data_sub->komponen_sub ?></td>
                                    <td class="border align-middle"><?= $data_skor ? $data_skor->jawaban_1 : '-' ?></td>
                                    <!-- <td class="border align-middle"><?= $data_skor ? $data_skor->skor_1 : '-' ?></td> -->
                                    <td class="border align-middle"><?= $data_skor ? $data_skor->komentar_1 : '-' ?></td>
                                </tr>
                            <?php } ?>
                        <?php } ?>
                    <?php } ?>
                    <tr>
                        <th class="text-center border" colspan="3">Subtotal Skor</th>
                        <td class="border"><?= $final_skor->capaian_1 ?></td>
                    </tr>
                    <!-- <tr>
                        <th class="text-center border" colspan="3">Persentase</th>
                        <td class="border"><?= $final_skor->persentase_1 ?> %</td>
                    </tr> -->
                </tbody>
            </table>
        </div>
    </div>
</section>