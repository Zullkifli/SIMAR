<?php if (empty($this->session->userdata("nip"))): redirect('admin');
endif; ?>

<?php
$data = $this->db->query("SELECT * FROM user where kode_rs='" . $this->session->userdata("kdrs") . "'")->result_array();
$i = 0;
foreach ($biodata as $value) {
    $i++;
}

$datakota = $this->db->query("SELECT nama_kota FROM m_kota where kode_kabupaten= LEFT('" . $this->session->userdata("kdrs") . "',4)")->result_array();
$k = 0;
foreach ($datakota as $valuekota) {
    $k++;
}

$dataprovinsi = $this->db->query("SELECT nama_provinsi FROM m_provinsi where LEFT(kode_provinsi,2)= LEFT('" . $this->session->userdata("kdrs") . "',2)")->result_array();
$p = 0;
foreach ($dataprovinsi as $valueprovinsi) {
    $p++;
}

$datars = $this->db->query("SELECT * FROM data_rs where KODE_RS='" . $this->session->userdata("kdrs") . "'")->result_array();
$r = 0;
foreach ($datars as $valuers) {
    $r++;
}
?>

<style>
    .card {
        transition: transform 0.2s;
    }

    .card:hover {
        transform: scale(1.05);
    }

    .img-fluid {
        max-width: 900px;
        margin: 0 auto;
    }

    .maskot {
        position: fixed;
        bottom: 30px;
        right: 20px;
        width: 100px;
        /* Sesuaikan ukuran sesuai kebutuhan Anda */
        height: auto;
        z-index: 1000;
        /* Pastikan maskot berada di atas elemen lain */
        animation: bounce 2s infinite;
    }
</style>

<section class="content mt-4">
    <form action="" method="post">
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header">
                        <h2 class="box-title content-text ml-3">Feedback Triwulan</h2>
                    </div>

                    <div class="box-body">
                        <div class="row">
                            <!-- TW 1 -->
                            <div class="col-xl-3 col-md-3 mb-4">
                                <div class="card border-left-success shadow h-100 py-2">
                                    <div class="card-body" style="padding: 1rem;">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Triwulan I Tahun 2025</div>
                                            </div>

                                            <div class="col-auto">
                                                <?php
                                                $exist = "/var/www/html/inm/simar/asset/feedback_inm/2025/triwulan1 2025.pdf";
                                                if (file_exists($exist)) { ?>
                                                    <a class="fa fa-download fa-2x text-gray-300" href='<?php echo base_url() . "/asset/feedback_inm/2025/triwulan1 2025.pdf"; ?>'></a>
                                                <?php } else { ?>
                                                    <!-- <button class="fa fa-download fa-2x text-gray-300" disabled></button> -->
                                                    <a class="fa fa-download fa-2x text-gray-300" href='<?php echo base_url() . "/asset/feedback_inm/2025/triwulan1 2025.pdf"; ?>'></a>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TW 2 -->
                            <div class="col-xl-3 col-md-3 mb-4">
                                <div class="card border-left-success shadow h-100 py-2">
                                    <div class="card-body" style="padding: 1rem;">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Triwulan II Tahun 2024</div>
                                            </div>

                                            <div class="col-auto">
                                                <?php
                                                $exist = "/var/www/html/inm/simar/asset/feedback_inm/2024/Surat Evaluasi INM TW II 2024.pdf";
                                                if (file_exists($exist)) { ?>
                                                    <a class="fa fa-download fa-2x text-gray-300" href='<?php echo base_url() . "/asset/feedback_inm/2024/Surat Evaluasi INM TW II 2024.pdf"; ?>'></a>
                                                <?php } else { ?>
                                                    <button class="fa fa-download fa-2x text-gray-300" disabled></button>
                                                    <!-- <a class="fa fa-download fa-2x text-gray-300" href='<?php echo base_url() . "/asset/feedback_inm/2024/Surat Evaluasi INM TW II 2024.pdf"; ?>'></a> -->
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TW 3 -->
                            <div class="col-xl-3 col-md-3 mb-4">
                                <div class="card border-left-success shadow h-100 py-2">
                                    <div class="card-body" style="padding: 1rem;">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Triwulan III Tahun 2025</div>
                                            </div>

                                            <div class="col-auto">
                                                <?php
                                                $exist = "/var/www/html/inm/simar/asset/feedback_inm/2025/INM TW III 2025.pdf";
                                                if (file_exists($exist)) { ?>
                                                    <a class="fa fa-download fa-2x text-gray-300" href='<?php echo base_url() . "/asset/feedback_inm/2025/INM TW III 2025.pdf"; ?>'></a>
                                                <?php } else { ?>
                                                    <!-- <button class="fa fa-download fa-2x text-gray-300" disabled></button> -->
                                                    <a class="fa fa-download fa-2x text-gray-300" href='<?php echo base_url() . "/asset/feedback_inm/2025/INM TW III 2025.pdf"; ?>'></a>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <!-- TW 4 -->
                            <div class="col-xl-3 col-md-3 mb-4">
                                <div class="card border-left-success shadow h-100 py-2">
                                    <div class="card-body" style="padding: 1rem;">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Triwulan IV Tahun 2024</div>
                                            </div>

                                            <div class="col-auto">
                                                <?php
                                                $exist = "/var/www/html/inm/simar/asset/feedback_inm/2023/Evaluasi INM RS Tahun 2023 (TW IV).pdf";
                                                if (file_exists($exist)) { ?>
                                                    <a class="fa fa-download fa-2x text-gray-300" href='<?php echo base_url() . "/asset/feedback_inm/2024/Surat Evaluasi INM Thn 2024.pdf"; ?>'></a>
                                                <?php } else { ?>
                                                    <button class="fa fa-download fa-2x text-gray-300" disabled></button>
                                                <?php } ?>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Data Pasien-->
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <div class="box-header text-center">
                        <h2 class="box-title content-text">PROFIL RUMAH SAKIT</h2>
                    </div>
                    <div class="box-body text-center">
                        <img src="<?= $data_rs['gambar'][0]['urlFoto'] ?>" alt="" class="img-fluid center">
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-md-12">
                <div class="box box-primary">
                    <!-- <div class="box-header">
            	        <h2 class="box-title content-text">PROFIL RUMAH SAKIT</h2>
          	        </div> -->

                    <div class="box-body">
                        <div class="column">
                            <div class="content-text">
                                <h4>Kode RS</h4>
                                <p><?= $data_rs['kode'] ?></p>
                            </div>

                            <div class="content-text">
                                <h4>Nama Rumah Sakit</h4>
                                <p><?= $data_rs["nama"] ?></p>
                            </div>

                            <div class="content-text">
                                <h4>Alamat Rumah Sakit</h4>
                                <p><?= $data_rs['alamat'] ?></p>
                            </div>

                            <div class="content-text">
                                <h4>Provinsi</h4>
                                <p><?= $data_rs['provinsiNama'] ?></p>
                            </div>

                            <div class="content-text">
                                <h4>Kota / Kabupaten</h4>
                                <p><?= $data_rs['kabKotaNama'] ?></p>
                            </div>
                        </div>

                        <div class="column">
                            <div class="content-text">
                                <h4>Telepon</h4>
                                <p><?= $data_rs['telepon'] ?></p>
                            </div>

                            <div class="content-text">
                                <h4>Telepon Humas</h4>
                                <p>-</p>
                            </div>

                            <div class="content-text">
                                <h4>Website</h4>
                                <p><?= $data_rs['website'] ?></p>
                            </div>

                            <div class="content-text">
                                <h4>Kelas</h4>
                                <p><?= $data_rs['kelas'] ?></p>
                            </div>

                            <div class="content-text">
                                <h4>Jenis</h4>
                                <p><?= $data_rs['jenis'] ?></p>
                            </div>

                            <div class="content-text">
                                <h4>Kepemilikan</h4>
                                <p><?= $data_rs['kepemilikan'] ?></p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</section>

<!-- <img src="<?php echo base_url('asset/images/maskot.png'); ?>" class="maskot" alt="Maskot"> -->