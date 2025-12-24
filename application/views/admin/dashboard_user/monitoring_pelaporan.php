<?php if (empty($this->session->userdata("nip"))) redirect('admin'); ?>
<?php $str_bulan = array("Bulan", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember"); ?>

<style>
    .footer {
        position: fixed;
        bottom: 20px;
        /* Sesuaikan dengan jarak dari bawah layar */
        width: 100%;
        text-align: center;
        color: #fff;
        background: linear-gradient(135deg, #16b3ab, #d2dc03);
        padding: 10px 0;
        font-family: 'Arial', sans-serif;
        z-index: 1000;
        /* Pastikan footer berada di atas konten lain */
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
        bottom: 60px;
        right: 20px;
        width: 100px;
        height: auto;
        z-index: 1000;
        animation: bounce 2s infinite;
    }

    .row-table {
        margin-bottom: 80px;
    }
</style>


<div class="box box-primary" style="border: 1px solid #ddd; border-radius: 10px; box-shadow: 0 2px 10px rgba(0,0,0,0.1);">
    <div class="box-header with-border" style="background-color: white; padding: 10px; border-top-left-radius: 10px; border-top-right-radius: 10px;">
        <div style="text-align: center; color: black;">
            <h3>Indikator Nasional Mutu</h3>
        </div>
    </div>
    <div class="box-body" style="padding: 20px;">
        <div class="row mb-2" style="margin-bottom: 10px;">
            <div class="col-md-12 col-sm-12" style="margin-bottom: 10px;">
                <a href="<?= base_url('admin/nilai') ?>" style="display: block; width: 100%; height: 100%; background-color: #3c8dbc; color: white; padding: 10px; text-align: center; border-radius: 5px; text-decoration: none;">
                    Input Laporan INM</a>
            </div>
        </div>
        <div class="row mb-2" style="margin-bottom: 10px;">
            <div class="col-md-6 col-sm-12" style="margin-bottom: 10px;">
                <a href="<?= base_url('admin/rekap_bulanan_user') ?>" style="display: block; width: 100%; background-color: #00a65a; color: white; padding: 10px; text-align: center; border-radius: 5px; text-decoration: none;">
                    Rekap INM Bulanan</a>
            </div>
            <div class="col-md-6 col-sm-12" style="margin-bottom: 10px;">
                <a href="<?= base_url('admin/rekap_triwulan_user') ?>" style="display: block; width: 100%; background-color: #00a65a; color: white; padding: 10px; text-align: center; border-radius: 5px; text-decoration: none;">
                    Rekap INM Triwulan</a>
            </div>
        </div>
        <div class="row mb-2" style="margin-bottom: 10px;">
            <div class="col-md-6 col-sm-12" style="margin-bottom: 10px;">
                <a href="<?= base_url('admin/rekap_semester_user') ?>" style="display: block; width: 100%; background-color: #00a65a; color: white; padding: 10px; text-align: center; border-radius: 5px; text-decoration: none;">
                    Rekap INM Semester</a>
            </div>
            <div class="col-md-6 col-sm-12" style="margin-bottom: 10px;">
                <a href="<?= base_url('admin/rekap_tahunan_user') ?>" style="display: block; width: 100%; background-color: #00a65a; color: white; padding: 10px; text-align: center; border-radius: 5px; text-decoration: none;">
                    Rekap INM Tahunan</a>
            </div>
        </div>
        <div class="row mb-2" style="margin-bottom: 10px;">
            <div class="col-md-12 col-sm-12" style="margin-bottom: 10px;">
                <a href="<?= base_url('admin/grafikchartuser') ?>" style="display: block; width: 100%; height: 100%; background-color: #dd4b39; color: white; padding: 10px; text-align: center; border-radius: 5px; text-decoration: none;">
                    Rekap Grafik Tahunan</a>
            </div>
        </div>
    </div>
</div>


<div class="container-fluid">
    <div class="row mb-3">
        <div class="col-md float-left">
            <h2 class="mt-1 content-text">Monitoring Pelaporan INM</h2>
        </div>

        <div class="col-md float-right">
            <form action="" method="post" accept-charset="utf-8">
                <div class="input-group mt-4">
                    <select class="list-dt form-control ml-4 contont-text fa-search" name="tahun" id="tahun" onkeyup="myFunction()">
                        <option selected value="0">Pilih Tahun</option>
                        <?php foreach ($datatahun as $thn) : ?>
                            <option value="<?= $thn['tahun'] ?>" <?= $tahun == $thn['tahun'] ? 'selected' : ''; ?>><?= $thn['tahun'] ?></option>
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
            <table class="table table-striped" id="table_bln" style="height:200px;" width="100%">
                <thead>
                    <tr align="center">
                        <th width="3%" class="align-middle border-right border-left">No</th>
                        <th width="10%" class="align-middle border-right">Kode RS</th>
                        <th width="15%" class="align-middle border-right">Nama RS</th>
                        <th width="10%" class="align-middle border-right">Kab / Kota</th>
                        <th width="10%" class="align-middle border-right">Provinsi</th>
                        <th width="4%" class="align-middle border-right">Tahun</th>
                        <th width="4%" class="align-middle border-right">Januari</th>
                        <th width="4%" class="align-middle border-right">Februari</th>
                        <th width="4%" class="align-middle border-right">Maret</th>
                        <th width="4%" class="align-middle border-right">April</th>
                        <th width="4%" class="align-middle border-right">Mei</th>
                        <th width="4%" class="align-middle border-right">Juni</th>
                        <th width="4%" class="align-middle border-right">Juli</th>
                        <th width="4%" class="align-middle border-right">Agustus</th>
                        <th width="4%" class="align-middle border-right">September</th>
                        <th width="4%" class="align-middle border-right">Oktober</th>
                        <th width="4%" class="align-middle border-right">November</th>
                        <th width="4%" class="align-middle border-right">Desember</th>

                    </tr>
                </thead>

                <tbody>
                    <?php if (empty($monitoring_pelaporan)): ?>
                        <tr align="center">
                            <td colspan="18">
                                <strong>Silahkan pilih tahun dan klik tombol cari</strong>
                            </td>
                        </tr>
                    <?php endif ?>

                    <?php foreach ($monitoring_pelaporan as $mp): ?>
                        <?php
                        $januari = $this->models_admin->cekPelaporan($mp['data_tahun'], 1, str_replace(" ", "", $this->session->userdata("kdrs")))->num_rows();
                        $februari = $this->models_admin->cekPelaporan($mp['data_tahun'], 2, str_replace(" ", "", $this->session->userdata("kdrs")))->num_rows();
                        $maret = $this->models_admin->cekPelaporan($mp['data_tahun'], 3, str_replace(" ", "", $this->session->userdata("kdrs")))->num_rows();
                        $april = $this->models_admin->cekPelaporan($mp['data_tahun'], 4, str_replace(" ", "", $this->session->userdata("kdrs")))->num_rows();
                        $mei = $this->models_admin->cekPelaporan($mp['data_tahun'], 5, str_replace(" ", "", $this->session->userdata("kdrs")))->num_rows();
                        $juni = $this->models_admin->cekPelaporan($mp['data_tahun'], 6, str_replace(" ", "", $this->session->userdata("kdrs")))->num_rows();
                        $juli = $this->models_admin->cekPelaporan($mp['data_tahun'], 7, str_replace(" ", "", $this->session->userdata("kdrs")))->num_rows();
                        $agustus = $this->models_admin->cekPelaporan($mp['data_tahun'], 8, str_replace(" ", "", $this->session->userdata("kdrs")))->num_rows();
                        $september = $this->models_admin->cekPelaporan($mp['data_tahun'], 9, str_replace(" ", "", $this->session->userdata("kdrs")))->num_rows();
                        $oktober = $this->models_admin->cekPelaporan($mp['data_tahun'], 10, str_replace(" ", "", $this->session->userdata("kdrs")))->num_rows();
                        $november = $this->models_admin->cekPelaporan($mp['data_tahun'], 11, str_replace(" ", "", $this->session->userdata("kdrs")))->num_rows();
                        $desember = $this->models_admin->cekPelaporan($mp['data_tahun'], 12, str_replace(" ", "", $this->session->userdata("kdrs")))->num_rows();
                        ?>

                        <tr align="center">
                            <th><?= ++$start ?></th>
                            <td><?= $mp['rekap_koders'] ?></td>
                            <td><?= $mp['data_NAMARS'] ?></td>
                            <td><?= $mp['data_KABUPATENRS'] ?></td>
                            <td><?= $mp['data_propinsi'] ?></td>
                            <td><?= $mp['data_tahun'] ?></td>
                            <td><?= $januari != 0 ? '<span class="text-success">v</span>' : '<span class="text-danger">x</span>'; ?></td>
                            <td><?= $februari > 0 ? '<span class="text-success">v</span>' : '<span class="text-danger">x</span>'; ?></td>
                            <td><?= $maret > 0 ? '<span class="text-success">v</span>' : '<span class="text-danger">x</span>'; ?></td>
                            <td><?= $april > 0 ? '<span class="text-success">v</span>' : '<span class="text-danger">x</span>'; ?></td>
                            <td><?= $mei > 0 ? '<span class="text-success">v</span>' : '<span class="text-danger">x</span>'; ?></td>
                            <td><?= $juni > 0 ? '<span class="text-success">v</span>' : '<span class="text-danger">x</span>'; ?></td>
                            <td><?= $juli > 0 ? '<span class="text-success">v</span>' : '<span class="text-danger">x</span>'; ?></td>
                            <td><?= $agustus > 0 ? '<span class="text-success">v</span>' : '<span class="text-danger">x</span>'; ?></td>
                            <td><?= $september > 0 ? '<span class="text-success">v</span>' : '<span class="text-danger">x</span>'; ?></td>
                            <td><?= $oktober > 0 ? '<span class="text-success">v</span>' : '<span class="text-danger">x</span>'; ?></td>
                            <td><?= $november > 0 ? '<span class="text-success">v</span>' : '<span class="text-danger">x</span>'; ?></td>
                            <td><?= $desember > 0 ? '<span class="text-success">v</span>' : '<span class="text-danger">x</span>'; ?></td>
                            <!-- <td><?= $januari != 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>'; ?></td>
                            <td><?= $februari > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>'; ?></td>
                            <td><?= $maret > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>'; ?></td>
                            <td><?= $april > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>'; ?></td>
                            <td><?= $mei > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>'; ?></td>
                            <td><?= $juni > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>'; ?></td>
                            <td><?= $juli > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>'; ?></td>
                            <td><?= $agustus > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>'; ?></td>
                            <td><?= $september > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>'; ?></td>
                            <td><?= $oktober > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>'; ?></td>
                            <td><?= $november > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>'; ?></td>
                            <td><?= $desember > 0 ? '<i class="fas fa-fw fa-check text-success"></i>' : '<i class="fas fa-fw fa-times text-danger"></i>'; ?></td> -->
                        </tr>
                    <?php endforeach ?>
                </tbody>
            </table>
            <?= $this->pagination->create_links(); ?>
        </div>

        <div class="row mb-3">
            <div class="col-md float-right">
                <button type="download" name="download" onclick="tableToExcel('table_bln', 'Monitoring Pelaporan INM')" class="btn btn-success btn-form btn-lg mt-2" id="download">Download Excel</button>
            </div>
        </div>
    </div>
</div>

<!-- -------------------------------------------------------------------------------------------------------------- -->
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
                    <strong>Pelaporan akan berakhir pada tanggal 10 September 2025.</strong>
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
<!-- ------------------------------------------------------------------------------------------- -->

<div class="footer">
    <marquee>
        <p>Pelaporan data INM yang diisikan adalah benar dan Rumah Sakit bertanggung jawab atas data tersebut. waktu penginputan data bulanan, terhitung sejak tanggal 11 sampai tanggal 10 bulan berikutnya.</p>
    </marquee>
    <!-- <img src="<?php echo base_url('asset/images/maskot.png'); ?>" class="maskot" alt="Maskot"> -->
</div>

<script type="text/javascript">
    $(document).ready(function() {
        $("#announcementModal").modal('show');
    });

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
                $("#kab_kota").append("<option value='0'>Pilih Kab/Kota</option>")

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