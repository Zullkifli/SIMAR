<section class="content">
	<div class="row">
		<div class="col-md-12">

			<div class="row mb-3">
				<div class="col-md-6 col-sm-12 float-left">
					<h2 class="mt-1 content-text">Form Strategi Multimodal</h2>
				</div>
                <div class="col-md-6 col-sm-12 float-right">
                    <a href="<?= base_url('ipcaf/strategi_multimodal') ?>" class="btn btn-secondary btn-form mt-1 float-right">Kembali</a>
                </div>
			</div>
        </div>
    </div>

    <div class="row">
		<div class="col">
            <form action="<?= base_url('ipcaf/submit_strategi_multimodal') ?>" method="post" class="needs-validation" id="formIpcaf" novalidate>
                <input type="hidden" name="kode_faskes" value="<?= $this->session->userdata('nip') ?>">
                <input type="hidden" name="semester" value="<?= $semester ?>">
                <input type="hidden" name="tahun" value="<?= $tahun ?>">
                <input type="hidden" name="state" value="<?= $state ?>">
                <table class="table table-striped mb-4" id="table_data" style="width: 100%;">
                    <thead>
                        <tr align="center">
                            <th class="border" style="width: 5%;">No.</th>
                            <th class="border">Komponen</th>
                            <th class="border" style="width: 10%;">Jawaban</th>
                            <th class="border" style="width: 25%;">Komen</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($komponen as $data) { ?>
                            <tr>
                                <td class="border align-middle text-center" rowspan="<?= $data->no_sub >= 1 ? (int)$data->no_sub + 1  : '' ?>"><?= $data->no ?></td>
                                <td class="border" colspan="<?= $data->no_sub >= 1 ? "5"  : '' ?>"><?= $data->komponen ?></td>
                                <?php if ($data->no_sub < 1) { ?>
                                    <td class="border">
                                        <?php $data_skor = $this->Models_ipcaf->getSkor($this->session->userdata('nip'), $tahun, $semester, $data->id); ?>
                                        <input type="hidden" name="komponen[]" value="<?= $data->id ?>">
                                        <input type="hidden" name="sub_komponen[]" value="">
                                        <?php $option = $this->Models_ipcaf->getIpcafKomponenOption($data->id); ?>
                                        <select class="list-dt form-control selectJawaban" name="jawab1[]" id="jawab1" required>
                                            <?php foreach ($option as $opt) : ?>
                                                <option value="<?= $opt->id ?>" <?= !empty($data_skor) && $opt->skor == $data_skor->skor_1 ? 'selected' : '' ?> data-skor="<?= $opt->skor ?>" data-kom="<?= $data->id ?>" data-subkom=""><?= $opt->jawaban ?></option>
                                            <?php endforeach; ?>
                                        </select>
                                    </td>
                                    <td class="border">
                                        <textarea class="form-control komenTextarea" id="komen<?= $data->id ?>" name="komen1[]"><?= !empty($data_skor) ? $data_skor->komentar_1 : '' ?></textarea>
                                        <div class="invalid-feedback">Harap isi komentar ini.</div>
                                    </td>
                                <?php } ?>
                            </tr>
                            <?php if ($data->no_sub >= 1) { ?>
                                <?php $sub_komponen = $this->Models_ipcaf->getIpcafSubKomponen($data->id) ?>
                                <?php foreach ($sub_komponen as $data_sub) { ?>
                                    <tr>
                                        <?php $data_skor = $this->Models_ipcaf->getSkor($this->session->userdata('nip'), $tahun, $semester, $data->id, $data_sub->id); ?>
                                        <td class="border"><?= $data_sub->no_sub ?>. <?= $data_sub->komponen_sub ?></td>
                                        <td class="border">
                                            <input type="hidden" name="komponen[]" value="<?= $data->id ?>">
                                            <input type="hidden" name="sub_komponen[]" value="<?= $data_sub->id ?>">
                                            <?php $option = $this->Models_ipcaf->getIpcafKomponenOption($data->id, $data_sub->id); ?>
                                            <select class="list-dt form-control selectJawaban" name="jawab1[]" id="jawab1" required>
                                                <?php foreach ($option as $opt) : ?>
                                                    <option value="<?= $opt->id ?>" <?= !empty($data_skor) && $opt->skor == $data_skor->skor_1 ? 'selected' : '' ?> data-skor="<?= $opt->skor ?>"  data-kom="<?= $data->id ?>" data-subkom="<?= $data_sub->id ?>"><?= $opt->jawaban ?></option>
                                                <?php endforeach; ?>
                                            </select>
                                        </td>
                                        <td class="border">
                                            <textarea class="form-control komenTextarea" id="komen<?= $data->id ?><?= $data_sub->id ?>" name="komen1[]"><?= !empty($data_skor) ? $data_skor->komentar_1 : '' ?></textarea>
                                            <div class="invalid-feedback">Harap isi komentar ini.</div>
                                        </td>
                                    </tr>
                                <?php } ?>
                            <?php } ?>
                        <?php } ?>
                    </tbody>
                </table>
                <div class="row" style="width: 100%;">
                    <div class="col-sm-12">
                        <button type="submit" id="btn-submit" class="btn btn-success btn-form float-right"><?= $state == 'create' ? 'Simpan' : 'Update'; ?></button>
                    </div>
                </div>
            </form>
        </div>
    </div>
</section>

<script>
    $(document).ready(function() {
        function updateRequiredKomen(elem) {
            var selectedOpt = $(elem).find(":selected");

            var skor = selectedOpt.data("skor");
            var kom = selectedOpt.data("kom");
            var subkom = selectedOpt.data("subkom");

            if (skor == '0.0') {
                $(`#komen${kom}${subkom}`).attr('required', true)
            } else {
                $(`#komen${kom}${subkom}`).removeAttr('required')   
            }
        }

        $('.selectJawaban').each(function() {
            $(this).change(function() {
                updateRequiredKomen(this)
            })

            updateRequiredKomen(this)
        })
        
        var forms = document.querySelectorAll('.needs-validation');
        var isValid = "<?= $state == 'create' ? true : false ?>";

        Array.prototype.slice.call(forms).forEach(function (form) {
            form.addEventListener('submit', function (event) {
                if (!form.checkValidity()) {
                    event.preventDefault();
                    event.stopPropagation();
                    isValid = false; // Set isValid to false if any form is invalid
                }

                form.classList.add('was-validated');
            }, false);
        });

        forms.forEach(function (form) {
            if (!form.checkValidity()) {
                isValid = false; // If any form is invalid, set isValid to false
            }
            form.classList.add('was-validated');
        });

        if (isValid) {
            $("#formIpcaf").submit();
        }
    })
</script>