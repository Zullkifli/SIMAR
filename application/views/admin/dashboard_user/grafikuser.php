<?php if (empty($this->session->userdata("nip"))): ?>
  <?php redirect('admin'); ?>
<?php endif ?>
<?php $databulan = $this->db->query("SELECT * FROM bulan order by id")->result_array();
$str_bulan = array("Bulan", "January", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");
$this->load->model('model_bulanan_admin'); ?>
<?php $datatahun = $this->db->query("SELECT * FROM tahun")->result_array();
$dataprovinsi = $this->db->query("SELECT * FROM m_provinsi")->result_array();

foreach ($laporan as $jumlah) {
}
foreach ($laporanterkirim as $jumlahterkirim) {
}
?>
<div id="content-wrapper" class="d-flex flex-column">

  <!-- Main Content -->
  <div id="content">
    <form action="" method="post">
      <!-- Begin Page Content -->
      <div class="container-fluid">

        <!-- Page Heading -->
        <div class="d-sm-flex align-items-center justify-content-between mb-4 ml-5 mt-2">
          <h1 class="h1 mb-0 text-gray-800">Dashboard</h1>
        </div>

        <!-- Content Row -->
        <div class="row">

          <!-- Earnings (Monthly) Card Example -->
          <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
              <div class="card-body">
                <div class="row no-gutters align-items-center">
                  <div class="col mr-2">
                    <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                      Total Laporan</div>
                    <div class="h5 mb-0 font-weight-bold text-gray-800"><?php echo $jumlahterkirim['laporan'] ?></div>
                  </div>
                  <div class="col-auto">
                    <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                  </div>
                </div>
              </div>
            </div>
          </div>

          <!-- Earnings (Monthly) Card Example -->
          <div class="col-xl-6 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
              <div class="card-body">
                <div class="row no-gutters align-items-center">
                  <select class="list-dt form-control  ml-4 contont-text fa-search" name="tahun" id="tahun" onkeyup="myFunction()">
                    <option selected value=''>Pilih Tahun</option>
                    <?php
                    $sel2020 = "";
                    $sel2021 = "selected";
                    $sel2022 = "";
                    $sel2023 = "";
                    $sel2024 = "";
                    $sel2025 = "";

                    if ($tahun == '2020') {
                      $sel2020 = "selected";
                      $sel2021 = "";
                      $sel2022 = "";
                      $sel2023 = "";
                      $sel2024 = "";
                      $sel2025 = "";
                    }
                    if ($tahun == '2021') {
                      $sel2020 = "";
                      $sel2021 = "selected";
                      $sel2022 = "";
                      $sel2023 = "";
                      $sel2024 = "";
                      $sel2025 = "";
                    }
                    if ($tahun == '2022') {
                      $sel2020 = "";
                      $sel2021 = "";
                      $sel2022 = "selected";
                      $sel2023 = "";
                      $sel2024 = "";
                      $sel2025 = "";
                    }
                    if ($tahun == '2023') {
                      $sel2020 = "";
                      $sel2021 = "";
                      $sel2022 = "";
                      $sel2023 = "selected";
                      $sel2024 = "";
                      $sel2025 = "";
                    }
                    if ($tahun == '2024') {
                      $sel2020 = "";
                      $sel2021 = "";
                      $sel2022 = "";
                      $sel2023 = "";
                      $sel2024 = "selected";
                      $sel2025 = "";
                    }
                    if ($tahun == '2025') {
                      $sel2020 = "";
                      $sel2021 = "";
                      $sel2022 = "";
                      $sel2023 = "";
                      $sel2024 = "";
                      $sel2025 = "selected";
                    }
                    ?>
                    <option value="2020" <?php echo $sel2020 ?>>2020</option>
                    <option value="2021" <?php echo $sel2021 ?>>2021</option>
                    <option value="2022" <?php echo $sel2022 ?>>2022</option>
                    <option value="2023" <?php echo $sel2023 ?>>2023</option>
                    <option value="2024" <?php echo $sel2024 ?>>2024</option>
                    <option value="2025" <?php echo $sel2025 ?>>2025</option>
                  </select>
                  </br>
                  <button type="submit" class="btn btn-primary btn-form ml-4" id="carigrafik">Cari</button>
                </div>
              </div>
            </div>
          </div>


        </div>


        <!-- KKT -->

        <div class="row">

          <!-- Area Chart -->
          <div class="col-xl-12 col-lg-20">
            <div class="card shadow mb-4">
              <!-- Card Header - Dropdown -->
              <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Kepatuhan Kebersihan Tangan</h6>
                <div class="dropdown no-arrow">
                  <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Dropdown Header:</div>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Something else here</a>
                  </div>
                </div>
              </div>
              <!-- Card Body -->
              <div class="card-body">
                <div class="chart-area" style="height: 450px;">
                  <canvas id="kkt_chart"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- KKT -->

        <div class="row">

          <!-- Area Chart -->
          <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
              <!-- Card Header - Dropdown -->
              <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Kepatuhan penggunaan Alat Pelindung Diri (APD)</h6>
                <div class="dropdown no-arrow">
                  <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Dropdown Header:</div>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Something else here</a>
                  </div>
                </div>
              </div>
              <!-- Card Body -->
              <div class="card-body">
                <div class="chart-area" style="height: 450px;">
                  <canvas id="kpapd"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- KKT -->

        <div class="row">

          <!-- Area Chart -->
          <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
              <!-- Card Header - Dropdown -->
              <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Kepatuhan identifikasi pasien</h6>
                <div class="dropdown no-arrow">
                  <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Dropdown Header:</div>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Something else here</a>
                  </div>
                </div>
              </div>
              <!-- Card Body -->
              <div class="card-body">
                <div class="chart-area" style="height: 450px;">
                  <canvas id="kip"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div><!-- KKT -->

        <div class="row">

          <!-- Area Chart -->
          <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
              <!-- Card Header - Dropdown -->
              <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Waktu Tanggap Operasi Seksio Sesarea Emergensi</h6>
                <div class="dropdown no-arrow">
                  <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Dropdown Header:</div>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Something else here</a>
                  </div>
                </div>
              </div>
              <!-- Card Body -->
              <div class="card-body">
                <div class="chart-area" style="height: 450px;">
                  <canvas id="wtsse"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div><!-- KKT -->

        <div class="row">

          <!-- Area Chart -->
          <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
              <!-- Card Header - Dropdown -->
              <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Waktu tunggu rawat jalan</h6>
                <div class="dropdown no-arrow">
                  <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Dropdown Header:</div>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Something else here</a>
                  </div>
                </div>
              </div>
              <!-- Card Body -->
              <div class="card-body">
                <div class="chart-area" style="height: 450px;">
                  <canvas id="wtrj"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- KKT -->

        <div class="row">

          <!-- Area Chart -->
          <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
              <!-- Card Header - Dropdown -->
              <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Penundaan operasi elektif</h6>
                <div class="dropdown no-arrow">
                  <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Dropdown Header:</div>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Something else here</a>
                  </div>
                </div>
              </div>
              <!-- Card Body -->
              <div class="card-body">
                <div class="chart-area" style="height: 450px;">
                  <canvas id="poe"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- KKT -->

        <div class="row">

          <!-- Area Chart -->
          <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
              <!-- Card Header - Dropdown -->
              <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Kepatuhan Waktu Visite Dokter</h6>
                <div class="dropdown no-arrow">
                  <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Dropdown Header:</div>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Something else here</a>
                  </div>
                </div>
              </div>
              <!-- Card Body -->
              <div class="card-body">
                <div class="chart-area" style="height: 450px;">
                  <canvas id="kwv"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- KKT -->

        <div class="row">

          <!-- Area Chart -->
          <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
              <!-- Card Header - Dropdown -->
              <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Pelaporan hasil Kritis Laboratorium</h6>
                <div class="dropdown no-arrow">
                  <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Dropdown Header:</div>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Something else here</a>
                  </div>
                </div>
              </div>
              <!-- Card Body -->
              <div class="card-body">
                <div class="chart-area" style="height: 450px;">
                  <canvas id="phkl"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div><!-- KKT -->

        <div class="row">

          <!-- Area Chart -->
          <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
              <!-- Card Header - Dropdown -->
              <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Kepatuhan Penggunaan Formularium Nasional</h6>
                <div class="dropdown no-arrow">
                  <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Dropdown Header:</div>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Something else here</a>
                  </div>
                </div>
              </div>
              <!-- Card Body -->
              <div class="card-body">
                <div class="chart-area" style="height: 450px;">
                  <canvas id="kpfn"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div><!-- KKT -->

        <div class="row">

          <!-- Area Chart -->
          <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
              <!-- Card Header - Dropdown -->
              <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary"> Kepatuhan Terhadap Alur klinis (Clinical Pathway)</h6>
                <div class="dropdown no-arrow">
                  <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Dropdown Header:</div>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Something else here</a>
                  </div>
                </div>
              </div>
              <!-- Card Body -->
              <div class="card-body">
                <div class="chart-area" style="height: 450px;">
                  <canvas id="ktcp"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div><!-- KKT -->

        <div class="row">

          <!-- Area Chart -->
          <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
              <!-- Card Header - Dropdown -->
              <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Kepatuhan Upaya Pencegahan Risiko Pasien Jatuh</h6>
                <div class="dropdown no-arrow">
                  <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Dropdown Header:</div>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Something else here</a>
                  </div>
                </div>
              </div>
              <!-- Card Body -->
              <div class="card-body">
                <div class="chart-area" style="height: 450px;">
                  <canvas id="kupr"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div><!-- KKT -->

        <div class="row">

          <!-- Area Chart -->
          <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
              <!-- Card Header - Dropdown -->
              <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Kecepatan Waktu Tanggap Komplain</h6>
                <div class="dropdown no-arrow">
                  <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Dropdown Header:</div>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Something else here</a>
                  </div>
                </div>
              </div>
              <!-- Card Body -->
              <div class="card-body">
                <div class="chart-area" style="height: 450px;">
                  <canvas id="kwt"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div><!-- KKT -->

        <div class="row">

          <!-- Area Chart -->
          <div class="col-xl-12 col-lg-12">
            <div class="card shadow mb-4">
              <!-- Card Header - Dropdown -->
              <div
                class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                <h6 class="m-0 font-weight-bold text-primary">Kepuasan pasien</h6>
                <div class="dropdown no-arrow">
                  <a class="dropdown-toggle" href="#" role="button" id="dropdownMenuLink"
                    data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                    <i class="fas fa-ellipsis-v fa-sm fa-fw text-gray-400"></i>
                  </a>
                  <div class="dropdown-menu dropdown-menu-right shadow animated--fade-in"
                    aria-labelledby="dropdownMenuLink">
                    <div class="dropdown-header">Dropdown Header:</div>
                    <a class="dropdown-item" href="#">Action</a>
                    <a class="dropdown-item" href="#">Another action</a>
                    <div class="dropdown-divider"></div>
                    <a class="dropdown-item" href="#">Something else here</a>
                  </div>
                </div>
              </div>
              <!-- Card Body -->
              <div class="card-body">
                <div class="chart-area" style="height: 450px;">
                  <canvas id="kpk"></canvas>
                </div>
              </div>
            </div>
          </div>
        </div>

      </div>
      <!-- /.container-fluid -->
    </form>
  </div>
  <!-- End of Main Content -->
</div>
<?php
$nama_jurusan = "";
$kkt = 0;
foreach ($januari as $item) {
  $kkt++;
  //$jum=sprintf("%.2f",$item['kkt_jan']);
  //$jumlah .= "$jum". ", ";
}
$febr = 0;
foreach ($februari as $feb) {
  $febr++;
}
$mart = 0;
foreach ($maret as $mar) {
  $mart++;
}
$mart = 0;
foreach ($april as $apr) {
  $mart++;
}
$mart = 0;
foreach ($mei as $mei) {
  $mart++;
}
$mart = 0;
foreach ($juni as $jun) {
  $mart++;
}
$mart = 0;
foreach ($juli as $jul) {
  $mart++;
}
$mart = 0;
foreach ($agustus as $ags) {
  $mart++;
}
$mart = 0;
foreach ($september as $sep) {
  $mart++;
}
$mart = 0;
foreach ($oktober as $okt) {
  $mart++;
}
$mart = 0;
foreach ($november as $nov) {
  $mart++;
}
$mart = 0;
foreach ($desember as $des) {
  $mart++;
}


$kkt = 0;
foreach ($januariuser as $itemuser) {
  $kkt++;
  //$jum=sprintf("%.2f",$item['kkt_jan']);
  //$jumlah .= "$jum". ", ";
}
$febr = 0;
foreach ($februariuser as $febuser) {
  $febr++;
}
$mart = 0;
foreach ($maretuser as $maruser) {
  $mart++;
}
$mart = 0;
foreach ($apriluser as $apruser) {
  $mart++;
}
$mart = 0;
foreach ($meiuser as $meiuser) {
  $mart++;
}
$mart = 0;
foreach ($juniuser as $junuser) {
  $mart++;
}
$mart = 0;
foreach ($juliuser as $juluser) {
  $mart++;
}
$mart = 0;
foreach ($agustususer as $agsuser) {
  $mart++;
}
$mart = 0;
foreach ($septemberuser as $sepuser) {
  $mart++;
}
$mart = 0;
foreach ($oktoberuser as $oktuser) {
  $mart++;
}
$mart = 0;
foreach ($novemberuser as $novuser) {
  $mart++;
}
$mart = 0;
foreach ($desemberuser as $desuser) {
  $mart++;
}
$mart = 0;
foreach ($propinsi as $prov) {
  $mart++;
}
?>

<script type="text/javascript">
  // Set new default font family and font color to mimic Bootstrap's default styling
  Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
  Chart.defaults.global.defaultFontColor = '#858796';

  function number_format(number, decimals, dec_point, thousands_sep) {
    // *     example: number_format(1234.56, 2, ',', ' ');
    // *     return: '1 234,56'
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
      prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
      sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
      dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
      s = '',
      toFixedFix = function(n, prec) {
        var k = Math.pow(10, prec);
        return '' + ((n * k) / k).toFixed(2);
      };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(2) : '' + (n)).split('.');
    if (s[0].length > 3) {
      s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
      s[1] = s[1] || '';
      s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
  }
  //var prov = <?php echo ($prov['NAMA_PROPINSI']) ?>;
  // Area Chart Example
  var ctx = document.getElementById("kkt_chart");
  var myLineChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
      datasets: [{
          label: "Capaian Provinsi ",
          lineTension: 0.1,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(78, 115, 223, 1)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(78, 115, 223, 1)",
          pointBorderColor: "rgba(78, 115, 223, 1)",
          pointHoverRadius: 3,
          pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
          pointHoverBorderColor: "rgba(78, 115, 223, 1)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $item['kkt_jan']); ?>, <?php echo sprintf("%.2f", $feb['kkt_feb']); ?>, <?php echo sprintf("%.2f", $mar['kkt_mar']); ?>, <?php echo sprintf("%.2f", $apr['kkt_apr']); ?>, <?php echo sprintf("%.2f", $mei['kkt_mei']); ?>, <?php echo sprintf("%.2f", $jun['kkt_jun']); ?>, <?php echo sprintf("%.2f", $jul['kkt_jul']); ?>, <?php echo sprintf("%.2f", $ags['kkt_ags']); ?>, <?php echo sprintf("%.2f", $sep['kkt_sep']); ?>, <?php echo sprintf("%.2f", $okt['kkt_okt']); ?>, <?php echo sprintf("%.2f", $nov['kkt_nov']); ?>, <?php echo sprintf("%.2f", $des['kkt_des']); ?>, ]
        },
        {
          label: "Target ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(223, 104, 108)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(223, 104, 108)",
          pointBorderColor: "rgba(223, 104, 108)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [85, 85, 85, 85, 85, 85, 85, 85, 85, 85, 85, 85]
        },
        {
          label: "Capaian RS ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(99, 212, 113)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(99, 212, 113)",
          pointBorderColor: "rgba(99, 212, 113)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $itemuser['kkt_jan_user']); ?>, <?php echo sprintf("%.2f", $febuser['kkt_feb_user']); ?>, <?php echo sprintf("%.2f", $maruser['kkt_mar_user']); ?>, <?php echo sprintf("%.2f", $apruser['kkt_apr_user']); ?>, <?php echo sprintf("%.2f", $meiuser['kkt_mei_user']); ?>, <?php echo sprintf("%.2f", $junuser['kkt_jun_user']); ?>, <?php echo sprintf("%.2f", $juluser['kkt_jul_user']); ?>, <?php echo sprintf("%.2f", $agsuser['kkt_ags_user']); ?>, <?php echo sprintf("%.2f", $sepuser['kkt_sep_user']); ?>, <?php echo sprintf("%.2f", $oktuser['kkt_okt_user']); ?>, <?php echo sprintf("%.2f", $novuser['kkt_nov_user']); ?>, <?php echo sprintf("%.2f", $desuser['kkt_des_user']); ?>, ]
        }
      ],
    },
    options: {
      maintainAspectRatio: false,
      layout: {
        padding: {
          left: 10,
          right: 25,
          top: 25,
          bottom: 0
        }
      },
      scales: {
        xAxes: [{
          time: {
            unit: 'date'
          },
          gridLines: {
            display: false,
            drawBorder: false
          },
          ticks: {
            maxTicksLimit: 100
          }
        }],
        yAxes: [{
          ticks: {
            maxTicksLimit: 100,
            padding: 10,
            beginAtZero: true,
            // Include a dollar sign in the ticks
            callback: function(value, index, values) {
              return number_format(value);
            }
          },
          gridLines: {
            color: "rgb(234, 236, 244)",
            zeroLineColor: "rgb(234, 236, 244)",
            drawBorder: false,
            borderDash: [2],
            zeroLineBorderDash: [2]
          },

        }],
      },
      legend: {
        display: true
      },
      tooltips: {
        backgroundColor: "rgb(255,255,255)",
        bodyFontColor: "#858796",
        titleMarginBottom: 10,
        titleFontColor: '#6e707e',
        titleFontSize: 14,
        borderColor: '#dddfeb',
        borderWidth: 1,
        xPadding: 15,
        yPadding: 15,
        displayColors: false,
        intersect: false,
        mode: 'index',
        caretPadding: 10,
        callbacks: {
          label: function(tooltipItem, chart) {
            var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
            return datasetLabel + number_format(tooltipItem.yLabel);
          }
        }
      }
    }
  });
</script>
<!--kpapd-->
<script type="text/javascript">
  // Set new default font family and font color to mimic Bootstrap's default styling
  Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
  Chart.defaults.global.defaultFontColor = '#858796';

  function number_format(number, decimals, dec_point, thousands_sep) {
    // *     example: number_format(1234.56, 2, ',', ' ');
    // *     return: '1 234,56'
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
      prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
      sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
      dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
      s = '',
      toFixedFix = function(n, prec) {
        var k = Math.pow(10, prec);
        return '' + ((n * k) / k).toFixed(2);
      };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(2) : '' + (n)).split('.');
    if (s[0].length > 3) {
      s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
      s[1] = s[1] || '';
      s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
  }

  // Area Chart Example
  var ctx = document.getElementById("kpapd");
  var myLineChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
      datasets: [{
          label: "Capaian Provinsi ",
          lineTension: 0.1,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(78, 115, 223, 1)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(78, 115, 223, 1)",
          pointBorderColor: "rgba(78, 115, 223, 1)",
          pointHoverRadius: 3,
          pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
          pointHoverBorderColor: "rgba(78, 115, 223, 1)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $item['kpapd_jan']); ?>, <?php echo sprintf("%.2f", $feb['kpapd_feb']); ?>, <?php echo sprintf("%.2f", $mar['kpapd_mar']); ?>, <?php echo sprintf("%.2f", $apr['kpapd_apr']); ?>, <?php echo sprintf("%.2f", $mei['kpapd_mei']); ?>, <?php echo sprintf("%.2f", $jun['kpapd_jun']); ?>, <?php echo sprintf("%.2f", $jul['kpapd_jul']); ?>, <?php echo sprintf("%.2f", $ags['kpapd_ags']); ?>, <?php echo sprintf("%.2f", $sep['kpapd_sep']); ?>, <?php echo sprintf("%.2f", $okt['kpapd_okt']); ?>, <?php echo sprintf("%.2f", $nov['kpapd_nov']); ?>, <?php echo sprintf("%.2f", $des['kpapd_des']); ?>, ]
        },
        {
          label: "Target ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(223, 104, 108)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(223, 104, 108)",
          pointBorderColor: "rgba(223, 104, 108)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100]
        },
        {
          label: "Capaian RS ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(99, 212, 113)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(99, 212, 113)",
          pointBorderColor: "rgba(99, 212, 113)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $itemuser['kpapd_jan_user']); ?>, <?php echo sprintf("%.2f", $febuser['kpapd_feb_user']); ?>, <?php echo sprintf("%.2f", $maruser['kpapd_mar_user']); ?>, <?php echo sprintf("%.2f", $apruser['kpapd_apr_user']); ?>, <?php echo sprintf("%.2f", $meiuser['kpapd_mei_user']); ?>, <?php echo sprintf("%.2f", $junuser['kpapd_jun_user']); ?>, <?php echo sprintf("%.2f", $juluser['kpapd_jul_user']); ?>, <?php echo sprintf("%.2f", $agsuser['kpapd_ags_user']); ?>, <?php echo sprintf("%.2f", $sepuser['kpapd_sep_user']); ?>, <?php echo sprintf("%.2f", $oktuser['kpapd_okt_user']); ?>, <?php echo sprintf("%.2f", $novuser['kpapd_nov_user']); ?>, <?php echo sprintf("%.2f", $desuser['kpapd_des_user']); ?>, ]
        }
      ],
    },
    options: {
      maintainAspectRatio: false,
      layout: {
        padding: {
          left: 10,
          right: 25,
          top: 25,
          bottom: 0
        }
      },
      scales: {
        xAxes: [{
          time: {
            unit: 'date'
          },
          gridLines: {
            display: false,
            drawBorder: false
          },
          ticks: {
            maxTicksLimit: 100
          }
        }],
        yAxes: [{
          ticks: {
            maxTicksLimit: 100,
            padding: 10,
            beginAtZero: true,
            // Include a dollar sign in the ticks
            callback: function(value, index, values) {
              return number_format(value);
            }
          },
          gridLines: {
            color: "rgb(234, 236, 244)",
            zeroLineColor: "rgb(234, 236, 244)",
            drawBorder: false,
            borderDash: [2],
            zeroLineBorderDash: [2]
          },

        }],
      },
      legend: {
        display: true
      },
      tooltips: {
        backgroundColor: "rgb(255,255,255)",
        bodyFontColor: "#858796",
        titleMarginBottom: 10,
        titleFontColor: '#6e707e',
        titleFontSize: 14,
        borderColor: '#dddfeb',
        borderWidth: 1,
        xPadding: 15,
        yPadding: 15,
        displayColors: false,
        intersect: false,
        mode: 'index',
        caretPadding: 10,
        callbacks: {
          label: function(tooltipItem, chart) {
            var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
            return datasetLabel + number_format(tooltipItem.yLabel);
          }
        }
      }
    }
  });
</script>
<!--KIP-->
<script type="text/javascript">
  // Set new default font family and font color to mimic Bootstrap's default styling
  Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
  Chart.defaults.global.defaultFontColor = '#858796';

  function number_format(number, decimals, dec_point, thousands_sep) {
    // *     example: number_format(1234.56, 2, ',', ' ');
    // *     return: '1 234,56'
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
      prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
      sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
      dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
      s = '',
      toFixedFix = function(n, prec) {
        var k = Math.pow(10, prec);
        return '' + ((n * k) / k).toFixed(2);
      };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(2) : '' + (n)).split('.');
    if (s[0].length > 3) {
      s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
      s[1] = s[1] || '';
      s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
  }

  // Area Chart Example
  var ctx = document.getElementById("kip");
  var myLineChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
      datasets: [{
          label: "Capaian Provinsi ",
          lineTension: 0.1,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(78, 115, 223, 1)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(78, 115, 223, 1)",
          pointBorderColor: "rgba(78, 115, 223, 1)",
          pointHoverRadius: 3,
          pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
          pointHoverBorderColor: "rgba(78, 115, 223, 1)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $item['kip_jan']); ?>, <?php echo sprintf("%.2f", $feb['kip_feb']); ?>, <?php echo sprintf("%.2f", $mar['kip_mar']); ?>, <?php echo sprintf("%.2f", $apr['kip_apr']); ?>, <?php echo sprintf("%.2f", $mei['kip_mei']); ?>, <?php echo sprintf("%.2f", $jun['kip_jun']); ?>, <?php echo sprintf("%.2f", $jul['kip_jul']); ?>, <?php echo sprintf("%.2f", $ags['kip_ags']); ?>, <?php echo sprintf("%.2f", $sep['kip_sep']); ?>, <?php echo sprintf("%.2f", $okt['kip_okt']); ?>, <?php echo sprintf("%.2f", $nov['kip_nov']); ?>, <?php echo sprintf("%.2f", $des['kip_des']); ?>, ]
        },
        {
          label: "Target ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(223, 104, 108)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(223, 104, 108)",
          pointBorderColor: "rgba(223, 104, 108)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100]
        },
        {
          label: "Capaian RS ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(99, 212, 113)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(99, 212, 113)",
          pointBorderColor: "rgba(99, 212, 113)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $itemuser['kip_jan_user']); ?>, <?php echo sprintf("%.2f", $febuser['kip_feb_user']); ?>, <?php echo sprintf("%.2f", $maruser['kip_mar_user']); ?>, <?php echo sprintf("%.2f", $apruser['kip_apr_user']); ?>, <?php echo sprintf("%.2f", $meiuser['kip_mei_user']); ?>, <?php echo sprintf("%.2f", $junuser['kip_jun_user']); ?>, <?php echo sprintf("%.2f", $juluser['kip_jul_user']); ?>, <?php echo sprintf("%.2f", $agsuser['kip_ags_user']); ?>, <?php echo sprintf("%.2f", $sepuser['kip_sep_user']); ?>, <?php echo sprintf("%.2f", $oktuser['kip_okt_user']); ?>, <?php echo sprintf("%.2f", $novuser['kip_nov_user']); ?>, <?php echo sprintf("%.2f", $desuser['kip_des_user']); ?>, ]
        }
      ],
    },
    options: {
      maintainAspectRatio: false,
      layout: {
        padding: {
          left: 10,
          right: 25,
          top: 25,
          bottom: 0
        }
      },
      scales: {
        xAxes: [{
          time: {
            unit: 'date'
          },
          gridLines: {
            display: false,
            drawBorder: false
          },
          ticks: {
            maxTicksLimit: 100
          }
        }],
        yAxes: [{
          ticks: {
            maxTicksLimit: 100,
            padding: 10,
            beginAtZero: true,
            // Include a dollar sign in the ticks
            callback: function(value, index, values) {
              return number_format(value);
            }
          },
          gridLines: {
            color: "rgb(234, 236, 244)",
            zeroLineColor: "rgb(234, 236, 244)",
            drawBorder: false,
            borderDash: [2],
            zeroLineBorderDash: [2]
          },

        }],
      },
      legend: {
        display: true
      },
      tooltips: {
        backgroundColor: "rgb(255,255,255)",
        bodyFontColor: "#858796",
        titleMarginBottom: 10,
        titleFontColor: '#6e707e',
        titleFontSize: 14,
        borderColor: '#dddfeb',
        borderWidth: 1,
        xPadding: 15,
        yPadding: 15,
        displayColors: false,
        intersect: false,
        mode: 'index',
        caretPadding: 10,
        callbacks: {
          label: function(tooltipItem, chart) {
            var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
            return datasetLabel + number_format(tooltipItem.yLabel);
          }
        }
      }
    }
  });
</script>
<!--WTSSE-->
<script type="text/javascript">
  // Set new default font family and font color to mimic Bootstrap's default styling
  Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
  Chart.defaults.global.defaultFontColor = '#858796';

  function number_format(number, decimals, dec_point, thousands_sep) {
    // *     example: number_format(1234.56, 2, ',', ' ');
    // *     return: '1 234,56'
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
      prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
      sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
      dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
      s = '',
      toFixedFix = function(n, prec) {
        var k = Math.pow(10, prec);
        return '' + ((n * k) / k).toFixed(2);
      };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(2) : '' + (n)).split('.');
    if (s[0].length > 3) {
      s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
      s[1] = s[1] || '';
      s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
  }

  // Area Chart Example
  var ctx = document.getElementById("wtsse");
  var myLineChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
      datasets: [{
          label: "Capaian Provinsi ",
          lineTension: 0.1,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(78, 115, 223, 1)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(78, 115, 223, 1)",
          pointBorderColor: "rgba(78, 115, 223, 1)",
          pointHoverRadius: 3,
          pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
          pointHoverBorderColor: "rgba(78, 115, 223, 1)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $item['wtsse_jan']); ?>, <?php echo sprintf("%.2f", $feb['wtsse_feb']); ?>, <?php echo sprintf("%.2f", $mar['wtsse_mar']); ?>, <?php echo sprintf("%.2f", $apr['wtsse_apr']); ?>, <?php echo sprintf("%.2f", $mei['wtsse_mei']); ?>, <?php echo sprintf("%.2f", $jun['wtsse_jun']); ?>, <?php echo sprintf("%.2f", $jul['wtsse_jul']); ?>, <?php echo sprintf("%.2f", $ags['wtsse_ags']); ?>, <?php echo sprintf("%.2f", $sep['wtsse_sep']); ?>, <?php echo sprintf("%.2f", $okt['wtsse_okt']); ?>, <?php echo sprintf("%.2f", $nov['wtsse_nov']); ?>, <?php echo sprintf("%.2f", $des['wtsse_des']); ?>, ]
        },
        {
          label: "Target ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(223, 104, 108)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(223, 104, 108)",
          pointBorderColor: "rgba(223, 104, 108)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [80, 80, 80, 80, 80, 80, 80, 80, 80, 80, 80, 80]
        },
        {
          label: "Capaian RS ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(99, 212, 113)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(99, 212, 113)",
          pointBorderColor: "rgba(99, 212, 113)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $itemuser['wtsse_jan_user']); ?>, <?php echo sprintf("%.2f", $febuser['wtsse_feb_user']); ?>, <?php echo sprintf("%.2f", $maruser['wtsse_mar_user']); ?>, <?php echo sprintf("%.2f", $apruser['wtsse_apr_user']); ?>, <?php echo sprintf("%.2f", $meiuser['wtsse_mei_user']); ?>, <?php echo sprintf("%.2f", $junuser['wtsse_jun_user']); ?>, <?php echo sprintf("%.2f", $juluser['wtsse_jul_user']); ?>, <?php echo sprintf("%.2f", $agsuser['wtsse_ags_user']); ?>, <?php echo sprintf("%.2f", $sepuser['wtsse_sep_user']); ?>, <?php echo sprintf("%.2f", $oktuser['wtsse_okt_user']); ?>, <?php echo sprintf("%.2f", $novuser['wtsse_nov_user']); ?>, <?php echo sprintf("%.2f", $desuser['wtsse_des_user']); ?>, ]
        }
      ],
    },
    options: {
      maintainAspectRatio: false,
      layout: {
        padding: {
          left: 10,
          right: 25,
          top: 25,
          bottom: 0
        }
      },
      scales: {
        xAxes: [{
          time: {
            unit: 'date'
          },
          gridLines: {
            display: false,
            drawBorder: false
          },
          ticks: {
            maxTicksLimit: 100
          }
        }],
        yAxes: [{
          ticks: {
            maxTicksLimit: 100,
            padding: 10,
            beginAtZero: true,
            // Include a dollar sign in the ticks
            callback: function(value, index, values) {
              return number_format(value);
            }
          },
          gridLines: {
            color: "rgb(234, 236, 244)",
            zeroLineColor: "rgb(234, 236, 244)",
            drawBorder: false,
            borderDash: [2],
            zeroLineBorderDash: [2]
          },

        }],
      },
      legend: {
        display: true
      },
      tooltips: {
        backgroundColor: "rgb(255,255,255)",
        bodyFontColor: "#858796",
        titleMarginBottom: 10,
        titleFontColor: '#6e707e',
        titleFontSize: 14,
        borderColor: '#dddfeb',
        borderWidth: 1,
        xPadding: 15,
        yPadding: 15,
        displayColors: false,
        intersect: false,
        mode: 'index',
        caretPadding: 10,
        callbacks: {
          label: function(tooltipItem, chart) {
            var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
            return datasetLabel + number_format(tooltipItem.yLabel);
          }
        }
      }
    }
  });
</script>
<!--WTRJ-->
<script type="text/javascript">
  // Set new default font family and font color to mimic Bootstrap's default styling
  Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
  Chart.defaults.global.defaultFontColor = '#858796';

  function number_format(number, decimals, dec_point, thousands_sep) {
    // *     example: number_format(1234.56, 2, ',', ' ');
    // *     return: '1 234,56'
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
      prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
      sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
      dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
      s = '',
      toFixedFix = function(n, prec) {
        var k = Math.pow(10, prec);
        return '' + ((n * k) / k).toFixed(2);
      };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(2) : '' + (n)).split('.');
    if (s[0].length > 3) {
      s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
      s[1] = s[1] || '';
      s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
  }

  // Area Chart Example
  var ctx = document.getElementById("wtrj");
  var myLineChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
      datasets: [{
          label: "Capaian Provinsi ",
          lineTension: 0.1,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(78, 115, 223, 1)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(78, 115, 223, 1)",
          pointBorderColor: "rgba(78, 115, 223, 1)",
          pointHoverRadius: 3,
          pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
          pointHoverBorderColor: "rgba(78, 115, 223, 1)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $item['wtrj_jan']); ?>, <?php echo sprintf("%.2f", $feb['wtrj_feb']); ?>, <?php echo sprintf("%.2f", $mar['wtrj_mar']); ?>, <?php echo sprintf("%.2f", $apr['wtrj_apr']); ?>, <?php echo sprintf("%.2f", $mei['wtrj_mei']); ?>, <?php echo sprintf("%.2f", $jun['wtrj_jun']); ?>, <?php echo sprintf("%.2f", $jul['wtrj_jul']); ?>, <?php echo sprintf("%.2f", $ags['wtrj_ags']); ?>, <?php echo sprintf("%.2f", $sep['wtrj_sep']); ?>, <?php echo sprintf("%.2f", $okt['wtrj_okt']); ?>, <?php echo sprintf("%.2f", $nov['wtrj_nov']); ?>, <?php echo sprintf("%.2f", $des['wtrj_des']); ?>, ]
        },
        {
          label: "Target ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(223, 104, 108)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(223, 104, 108)",
          pointBorderColor: "rgba(223, 104, 108)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [80, 80, 80, 80, 80, 80, 80, 80, 80, 80, 80, 80]
        },
        {
          label: "Capaian RS ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(99, 212, 113)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(99, 212, 113)",
          pointBorderColor: "rgba(99, 212, 113)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $itemuser['wtrj_jan_user']); ?>, <?php echo sprintf("%.2f", $febuser['wtrj_feb_user']); ?>, <?php echo sprintf("%.2f", $maruser['wtrj_mar_user']); ?>, <?php echo sprintf("%.2f", $apruser['wtrj_apr_user']); ?>, <?php echo sprintf("%.2f", $meiuser['wtrj_mei_user']); ?>, <?php echo sprintf("%.2f", $junuser['wtrj_jun_user']); ?>, <?php echo sprintf("%.2f", $juluser['wtrj_jul_user']); ?>, <?php echo sprintf("%.2f", $agsuser['wtrj_ags_user']); ?>, <?php echo sprintf("%.2f", $sepuser['wtrj_sep_user']); ?>, <?php echo sprintf("%.2f", $oktuser['wtrj_okt_user']); ?>, <?php echo sprintf("%.2f", $novuser['wtrj_nov_user']); ?>, <?php echo sprintf("%.2f", $desuser['wtrj_des_user']); ?>, ]
        }
      ],
    },
    options: {
      maintainAspectRatio: false,
      layout: {
        padding: {
          left: 10,
          right: 25,
          top: 25,
          bottom: 0
        }
      },
      scales: {
        xAxes: [{
          time: {
            unit: 'date'
          },
          gridLines: {
            display: false,
            drawBorder: false
          },
          ticks: {
            maxTicksLimit: 100
          }
        }],
        yAxes: [{
          ticks: {
            maxTicksLimit: 100,
            padding: 10,
            beginAtZero: true,
            // Include a dollar sign in the ticks
            callback: function(value, index, values) {
              return number_format(value);
            }
          },
          gridLines: {
            color: "rgb(234, 236, 244)",
            zeroLineColor: "rgb(234, 236, 244)",
            drawBorder: false,
            borderDash: [2],
            zeroLineBorderDash: [2]
          },

        }],
      },
      legend: {
        display: true
      },
      tooltips: {
        backgroundColor: "rgb(255,255,255)",
        bodyFontColor: "#858796",
        titleMarginBottom: 10,
        titleFontColor: '#6e707e',
        titleFontSize: 14,
        borderColor: '#dddfeb',
        borderWidth: 1,
        xPadding: 15,
        yPadding: 15,
        displayColors: false,
        intersect: false,
        mode: 'index',
        caretPadding: 10,
        callbacks: {
          label: function(tooltipItem, chart) {
            var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
            return datasetLabel + number_format(tooltipItem.yLabel);
          }
        }
      }
    }
  });
</script>
<!--POE-->
<script type="text/javascript">
  // Set new default font family and font color to mimic Bootstrap's default styling
  Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
  Chart.defaults.global.defaultFontColor = '#858796';

  function number_format(number, decimals, dec_point, thousands_sep) {
    // *     example: number_format(1234.56, 2, ',', ' ');
    // *     return: '1 234,56'
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
      prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
      sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
      dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
      s = '',
      toFixedFix = function(n, prec) {
        var k = Math.pow(10, prec);
        return '' + ((n * k) / k).toFixed(2);
      };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(2) : '' + (n)).split('.');
    if (s[0].length > 3) {
      s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
      s[1] = s[1] || '';
      s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
  }

  // Area Chart Example
  var ctx = document.getElementById("poe");
  var myLineChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
      datasets: [{
          label: "Capaian Provinsi ",
          lineTension: 0.1,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(78, 115, 223, 1)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(78, 115, 223, 1)",
          pointBorderColor: "rgba(78, 115, 223, 1)",
          pointHoverRadius: 3,
          pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
          pointHoverBorderColor: "rgba(78, 115, 223, 1)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $item['poe_jan']); ?>, <?php echo sprintf("%.2f", $feb['poe_feb']); ?>, <?php echo sprintf("%.2f", $mar['poe_mar']); ?>, <?php echo sprintf("%.2f", $apr['poe_apr']); ?>, <?php echo sprintf("%.2f", $mei['poe_mei']); ?>, <?php echo sprintf("%.2f", $jun['poe_jun']); ?>, <?php echo sprintf("%.2f", $jul['poe_jul']); ?>, <?php echo sprintf("%.2f", $ags['poe_ags']); ?>, <?php echo sprintf("%.2f", $sep['poe_sep']); ?>, <?php echo sprintf("%.2f", $okt['poe_okt']); ?>, <?php echo sprintf("%.2f", $nov['poe_nov']); ?>, <?php echo sprintf("%.2f", $des['poe_des']); ?>, ]
        },
        {
          label: "Target ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(223, 104, 108)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(223, 104, 108)",
          pointBorderColor: "rgba(223, 104, 108)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [5, 5, 5, 5, 5, 5, 5, 5, 5, 5, 5, 5]
        },
        {
          label: "Capaian RS ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(99, 212, 113)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(99, 212, 113)",
          pointBorderColor: "rgba(99, 212, 113)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $itemuser['poe_jan_user']); ?>, <?php echo sprintf("%.2f", $febuser['poe_feb_user']); ?>, <?php echo sprintf("%.2f", $maruser['poe_mar_user']); ?>, <?php echo sprintf("%.2f", $apruser['poe_apr_user']); ?>, <?php echo sprintf("%.2f", $meiuser['poe_mei_user']); ?>, <?php echo sprintf("%.2f", $junuser['poe_jun_user']); ?>, <?php echo sprintf("%.2f", $juluser['poe_jul_user']); ?>, <?php echo sprintf("%.2f", $agsuser['poe_ags_user']); ?>, <?php echo sprintf("%.2f", $sepuser['poe_sep_user']); ?>, <?php echo sprintf("%.2f", $oktuser['poe_okt_user']); ?>, <?php echo sprintf("%.2f", $novuser['poe_nov_user']); ?>, <?php echo sprintf("%.2f", $desuser['poe_des_user']); ?>, ]
        }
      ],
    },
    options: {
      maintainAspectRatio: false,
      layout: {
        padding: {
          left: 10,
          right: 25,
          top: 25,
          bottom: 0
        }
      },
      scales: {
        xAxes: [{
          time: {
            unit: 'date'
          },
          gridLines: {
            display: false,
            drawBorder: false
          },
          ticks: {
            maxTicksLimit: 100
          }
        }],
        yAxes: [{
          ticks: {
            maxTicksLimit: 100,
            padding: 10,
            beginAtZero: true,
            // Include a dollar sign in the ticks
            callback: function(value, index, values) {
              return number_format(value);
            }
          },
          gridLines: {
            color: "rgb(234, 236, 244)",
            zeroLineColor: "rgb(234, 236, 244)",
            drawBorder: false,
            borderDash: [2],
            zeroLineBorderDash: [2]
          },

        }],
      },
      legend: {
        display: true
      },
      tooltips: {
        backgroundColor: "rgb(255,255,255)",
        bodyFontColor: "#858796",
        titleMarginBottom: 10,
        titleFontColor: '#6e707e',
        titleFontSize: 14,
        borderColor: '#dddfeb',
        borderWidth: 1,
        xPadding: 15,
        yPadding: 15,
        displayColors: false,
        intersect: false,
        mode: 'index',
        caretPadding: 10,
        callbacks: {
          label: function(tooltipItem, chart) {
            var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
            return datasetLabel + number_format(tooltipItem.yLabel);
          }
        }
      }
    }
  });
</script>
<!--KWV-->
<script type="text/javascript">
  // Set new default font family and font color to mimic Bootstrap's default styling
  Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
  Chart.defaults.global.defaultFontColor = '#858796';

  function number_format(number, decimals, dec_point, thousands_sep) {
    // *     example: number_format(1234.56, 2, ',', ' ');
    // *     return: '1 234,56'
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
      prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
      sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
      dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
      s = '',
      toFixedFix = function(n, prec) {
        var k = Math.pow(10, prec);
        return '' + ((n * k) / k).toFixed(2);
      };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(2) : '' + (n)).split('.');
    if (s[0].length > 3) {
      s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
      s[1] = s[1] || '';
      s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
  }

  // Area Chart Example
  var ctx = document.getElementById("kwv");
  var myLineChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
      datasets: [{
          label: "Capaian Provinsi ",
          lineTension: 0.1,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(78, 115, 223, 1)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(78, 115, 223, 1)",
          pointBorderColor: "rgba(78, 115, 223, 1)",
          pointHoverRadius: 3,
          pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
          pointHoverBorderColor: "rgba(78, 115, 223, 1)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $item['kwv_jan']); ?>, <?php echo sprintf("%.2f", $feb['kwv_feb']); ?>, <?php echo sprintf("%.2f", $mar['kwv_mar']); ?>, <?php echo sprintf("%.2f", $apr['kwv_apr']); ?>, <?php echo sprintf("%.2f", $mei['kwv_mei']); ?>, <?php echo sprintf("%.2f", $jun['kwv_jun']); ?>, <?php echo sprintf("%.2f", $jul['kwv_jul']); ?>, <?php echo sprintf("%.2f", $ags['kwv_ags']); ?>, <?php echo sprintf("%.2f", $sep['kwv_sep']); ?>, <?php echo sprintf("%.2f", $okt['kwv_okt']); ?>, <?php echo sprintf("%.2f", $nov['kwv_nov']); ?>, <?php echo sprintf("%.2f", $des['kwv_des']); ?>, ]
        },
        {
          label: "Target ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(223, 104, 108)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(223, 104, 108)",
          pointBorderColor: "rgba(223, 104, 108)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [80, 80, 80, 80, 80, 80, 80, 80, 80, 80, 80, 80]
        },
        {
          label: "Capaian RS ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(99, 212, 113)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(99, 212, 113)",
          pointBorderColor: "rgba(99, 212, 113)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $itemuser['kwv_jan_user']); ?>, <?php echo sprintf("%.2f", $febuser['kwv_feb_user']); ?>, <?php echo sprintf("%.2f", $maruser['kwv_mar_user']); ?>, <?php echo sprintf("%.2f", $apruser['kwv_apr_user']); ?>, <?php echo sprintf("%.2f", $meiuser['kwv_mei_user']); ?>, <?php echo sprintf("%.2f", $junuser['kwv_jun_user']); ?>, <?php echo sprintf("%.2f", $juluser['kwv_jul_user']); ?>, <?php echo sprintf("%.2f", $agsuser['kwv_ags_user']); ?>, <?php echo sprintf("%.2f", $sepuser['kwv_sep_user']); ?>, <?php echo sprintf("%.2f", $oktuser['kwv_okt_user']); ?>, <?php echo sprintf("%.2f", $novuser['kwv_nov_user']); ?>, <?php echo sprintf("%.2f", $desuser['kwv_des_user']); ?>, ]
        }
      ],
    },
    options: {
      maintainAspectRatio: false,
      layout: {
        padding: {
          left: 10,
          right: 25,
          top: 25,
          bottom: 0
        }
      },
      scales: {
        xAxes: [{
          time: {
            unit: 'date'
          },
          gridLines: {
            display: false,
            drawBorder: false
          },
          ticks: {
            maxTicksLimit: 100
          }
        }],
        yAxes: [{
          ticks: {
            maxTicksLimit: 100,
            padding: 10,
            beginAtZero: true,
            // Include a dollar sign in the ticks
            callback: function(value, index, values) {
              return number_format(value);
            }
          },
          gridLines: {
            color: "rgb(234, 236, 244)",
            zeroLineColor: "rgb(234, 236, 244)",
            drawBorder: false,
            borderDash: [2],
            zeroLineBorderDash: [2]
          },

        }],
      },
      legend: {
        display: true
      },
      tooltips: {
        backgroundColor: "rgb(255,255,255)",
        bodyFontColor: "#858796",
        titleMarginBottom: 10,
        titleFontColor: '#6e707e',
        titleFontSize: 14,
        borderColor: '#dddfeb',
        borderWidth: 1,
        xPadding: 15,
        yPadding: 15,
        displayColors: false,
        intersect: false,
        mode: 'index',
        caretPadding: 10,
        callbacks: {
          label: function(tooltipItem, chart) {
            var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
            return datasetLabel + number_format(tooltipItem.yLabel);
          }
        }
      }
    }
  });
</script>
<!--PHKL-->
<script type="text/javascript">
  // Set new default font family and font color to mimic Bootstrap's default styling
  Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
  Chart.defaults.global.defaultFontColor = '#858796';

  function number_format(number, decimals, dec_point, thousands_sep) {
    // *     example: number_format(1234.56, 2, ',', ' ');
    // *     return: '1 234,56'
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
      prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
      sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
      dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
      s = '',
      toFixedFix = function(n, prec) {
        var k = Math.pow(10, prec);
        return '' + ((n * k) / k).toFixed(2);
      };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(2) : '' + (n)).split('.');
    if (s[0].length > 3) {
      s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
      s[1] = s[1] || '';
      s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
  }

  // Area Chart Example
  var ctx = document.getElementById("phkl");
  var myLineChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
      datasets: [{
          label: "Capaian Provinsi ",
          lineTension: 0.1,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(78, 115, 223, 1)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(78, 115, 223, 1)",
          pointBorderColor: "rgba(78, 115, 223, 1)",
          pointHoverRadius: 3,
          pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
          pointHoverBorderColor: "rgba(78, 115, 223, 1)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $item['phkl_jan']); ?>, <?php echo sprintf("%.2f", $feb['phkl_feb']); ?>, <?php echo sprintf("%.2f", $mar['phkl_mar']); ?>, <?php echo sprintf("%.2f", $apr['phkl_apr']); ?>, <?php echo sprintf("%.2f", $mei['phkl_mei']); ?>, <?php echo sprintf("%.2f", $jun['phkl_jun']); ?>, <?php echo sprintf("%.2f", $jul['phkl_jul']); ?>, <?php echo sprintf("%.2f", $ags['phkl_ags']); ?>, <?php echo sprintf("%.2f", $sep['phkl_sep']); ?>, <?php echo sprintf("%.2f", $okt['phkl_okt']); ?>, <?php echo sprintf("%.2f", $nov['phkl_nov']); ?>, <?php echo sprintf("%.2f", $des['phkl_des']); ?>, ]
        },
        {
          label: "Target ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(223, 104, 108)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(223, 104, 108)",
          pointBorderColor: "rgba(223, 104, 108)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100]
        },
        {
          label: "Capaian RS ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(99, 212, 113)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(99, 212, 113)",
          pointBorderColor: "rgba(99, 212, 113)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $itemuser['phkl_jan_user']); ?>, <?php echo sprintf("%.2f", $febuser['phkl_feb_user']); ?>, <?php echo sprintf("%.2f", $maruser['phkl_mar_user']); ?>, <?php echo sprintf("%.2f", $apruser['phkl_apr_user']); ?>, <?php echo sprintf("%.2f", $meiuser['phkl_mei_user']); ?>, <?php echo sprintf("%.2f", $junuser['phkl_jun_user']); ?>, <?php echo sprintf("%.2f", $juluser['phkl_jul_user']); ?>, <?php echo sprintf("%.2f", $agsuser['phkl_ags_user']); ?>, <?php echo sprintf("%.2f", $sepuser['phkl_sep_user']); ?>, <?php echo sprintf("%.2f", $oktuser['phkl_okt_user']); ?>, <?php echo sprintf("%.2f", $novuser['phkl_nov_user']); ?>, <?php echo sprintf("%.2f", $desuser['phkl_des_user']); ?>, ]
        }
      ],
    },
    options: {
      maintainAspectRatio: false,
      layout: {
        padding: {
          left: 10,
          right: 25,
          top: 25,
          bottom: 0
        }
      },
      scales: {
        xAxes: [{
          time: {
            unit: 'date'
          },
          gridLines: {
            display: false,
            drawBorder: false
          },
          ticks: {
            maxTicksLimit: 100
          }
        }],
        yAxes: [{
          ticks: {
            maxTicksLimit: 100,
            padding: 10,
            beginAtZero: true,
            // Include a dollar sign in the ticks
            callback: function(value, index, values) {
              return number_format(value);
            }
          },
          gridLines: {
            color: "rgb(234, 236, 244)",
            zeroLineColor: "rgb(234, 236, 244)",
            drawBorder: false,
            borderDash: [2],
            zeroLineBorderDash: [2]
          },

        }],
      },
      legend: {
        display: true
      },
      tooltips: {
        backgroundColor: "rgb(255,255,255)",
        bodyFontColor: "#858796",
        titleMarginBottom: 10,
        titleFontColor: '#6e707e',
        titleFontSize: 14,
        borderColor: '#dddfeb',
        borderWidth: 1,
        xPadding: 15,
        yPadding: 15,
        displayColors: false,
        intersect: false,
        mode: 'index',
        caretPadding: 10,
        callbacks: {
          label: function(tooltipItem, chart) {
            var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
            return datasetLabel + number_format(tooltipItem.yLabel);
          }
        }
      }
    }
  });
</script>
<!--KPFN-->
<script type="text/javascript">
  // Set new default font family and font color to mimic Bootstrap's default styling
  Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
  Chart.defaults.global.defaultFontColor = '#858796';

  function number_format(number, decimals, dec_point, thousands_sep) {
    // *     example: number_format(1234.56, 2, ',', ' ');
    // *     return: '1 234,56'
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
      prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
      sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
      dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
      s = '',
      toFixedFix = function(n, prec) {
        var k = Math.pow(10, prec);
        return '' + ((n * k) / k).toFixed(2);
      };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(2) : '' + (n)).split('.');
    if (s[0].length > 3) {
      s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
      s[1] = s[1] || '';
      s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
  }

  // Area Chart Example
  var ctx = document.getElementById("kpfn");
  var myLineChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
      datasets: [{
          label: "Capaian Provinsi ",
          lineTension: 0.1,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(78, 115, 223, 1)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(78, 115, 223, 1)",
          pointBorderColor: "rgba(78, 115, 223, 1)",
          pointHoverRadius: 3,
          pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
          pointHoverBorderColor: "rgba(78, 115, 223, 1)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $item['kpfn_kpf_jan']); ?>, <?php echo sprintf("%.2f", $feb['kpfn_kpf_feb']); ?>, <?php echo sprintf("%.2f", $mar['kpfn_kpf_mar']); ?>, <?php echo sprintf("%.2f", $apr['kpfn_kpf_apr']); ?>, <?php echo sprintf("%.2f", $mei['kpfn_kpf_mei']); ?>, <?php echo sprintf("%.2f", $jun['kpfn_kpf_jun']); ?>, <?php echo sprintf("%.2f", $jul['kpfn_kpf_jul']); ?>, <?php echo sprintf("%.2f", $ags['kpfn_kpf_ags']); ?>, <?php echo sprintf("%.2f", $sep['kpfn_kpf_sep']); ?>, <?php echo sprintf("%.2f", $okt['kpfn_kpf_okt']); ?>, <?php echo sprintf("%.2f", $nov['kpfn_kpf_nov']); ?>, <?php echo sprintf("%.2f", $des['kpfn_kpf_des']); ?>, ]
        },
        {
          label: "Target ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(223, 104, 108)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(223, 104, 108)",
          pointBorderColor: "rgba(223, 104, 108)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [80, 80, 80, 80, 80, 80, 80, 80, 80, 80, 80, 80]
        },
        {
          label: "Capaian RS ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(99, 212, 113)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(99, 212, 113)",
          pointBorderColor: "rgba(99, 212, 113)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $itemuser['kpfn_kpf_jan_user']); ?>, <?php echo sprintf("%.2f", $febuser['kpfn_kpf_feb_user']); ?>, <?php echo sprintf("%.2f", $maruser['kpfn_kpf_mar_user']); ?>, <?php echo sprintf("%.2f", $apruser['kpfn_kpf_apr_user']); ?>, <?php echo sprintf("%.2f", $meiuser['kpfn_kpf_mei_user']); ?>, <?php echo sprintf("%.2f", $junuser['kpfn_kpf_jun_user']); ?>, <?php echo sprintf("%.2f", $juluser['kpfn_kpf_jul_user']); ?>, <?php echo sprintf("%.2f", $agsuser['kpfn_kpf_ags_user']); ?>, <?php echo sprintf("%.2f", $sepuser['kpfn_kpf_sep_user']); ?>, <?php echo sprintf("%.2f", $oktuser['kpfn_kpf_okt_user']); ?>, <?php echo sprintf("%.2f", $novuser['kpfn_kpf_nov_user']); ?>, <?php echo sprintf("%.2f", $desuser['kpfn_kpf_des_user']); ?>, ]
        }
      ],
    },
    options: {
      maintainAspectRatio: false,
      layout: {
        padding: {
          left: 10,
          right: 25,
          top: 25,
          bottom: 0
        }
      },
      scales: {
        xAxes: [{
          time: {
            unit: 'date'
          },
          gridLines: {
            display: false,
            drawBorder: false
          },
          ticks: {
            maxTicksLimit: 100
          }
        }],
        yAxes: [{
          ticks: {
            maxTicksLimit: 100,
            padding: 10,
            beginAtZero: true,
            // Include a dollar sign in the ticks
            callback: function(value, index, values) {
              return number_format(value);
            }
          },
          gridLines: {
            color: "rgb(234, 236, 244)",
            zeroLineColor: "rgb(234, 236, 244)",
            drawBorder: false,
            borderDash: [2],
            zeroLineBorderDash: [2]
          },

        }],
      },
      legend: {
        display: true
      },
      tooltips: {
        backgroundColor: "rgb(255,255,255)",
        bodyFontColor: "#858796",
        titleMarginBottom: 10,
        titleFontColor: '#6e707e',
        titleFontSize: 14,
        borderColor: '#dddfeb',
        borderWidth: 1,
        xPadding: 15,
        yPadding: 15,
        displayColors: false,
        intersect: false,
        mode: 'index',
        caretPadding: 10,
        callbacks: {
          label: function(tooltipItem, chart) {
            var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
            return datasetLabel + number_format(tooltipItem.yLabel);
          }
        }
      }
    }
  });
</script>
<!--ktcp-->
<script type="text/javascript">
  // Set new default font family and font color to mimic Bootstrap's default styling
  Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
  Chart.defaults.global.defaultFontColor = '#858796';

  function number_format(number, decimals, dec_point, thousands_sep) {
    // *     example: number_format(1234.56, 2, ',', ' ');
    // *     return: '1 234,56'
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
      prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
      sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
      dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
      s = '',
      toFixedFix = function(n, prec) {
        var k = Math.pow(10, prec);
        return '' + ((n * k) / k).toFixed(2);
      };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(2) : '' + (n)).split('.');
    if (s[0].length > 3) {
      s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
      s[1] = s[1] || '';
      s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
  }

  // Area Chart Example
  var ctx = document.getElementById("ktcp");
  var myLineChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
      datasets: [{
          label: "Capaian Provinsi ",
          lineTension: 0.1,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(78, 115, 223, 1)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(78, 115, 223, 1)",
          pointBorderColor: "rgba(78, 115, 223, 1)",
          pointHoverRadius: 3,
          pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
          pointHoverBorderColor: "rgba(78, 115, 223, 1)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $item['ktcp_jan']); ?>, <?php echo sprintf("%.2f", $feb['ktcp_feb']); ?>, <?php echo sprintf("%.2f", $mar['ktcp_mar']); ?>, <?php echo sprintf("%.2f", $apr['ktcp_apr']); ?>, <?php echo sprintf("%.2f", $mei['ktcp_mei']); ?>, <?php echo sprintf("%.2f", $jun['ktcp_jun']); ?>, <?php echo sprintf("%.2f", $jul['ktcp_jul']); ?>, <?php echo sprintf("%.2f", $ags['ktcp_ags']); ?>, <?php echo sprintf("%.2f", $sep['ktcp_sep']); ?>, <?php echo sprintf("%.2f", $okt['ktcp_okt']); ?>, <?php echo sprintf("%.2f", $nov['ktcp_nov']); ?>, <?php echo sprintf("%.2f", $des['ktcp_des']); ?>, ]
        },
        {
          label: "Target ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(223, 104, 108)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(223, 104, 108)",
          pointBorderColor: "rgba(223, 104, 108)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [80, 80, 80, 80, 80, 80, 80, 80, 80, 80, 80, 80]
        },
        {
          label: "Capaian RS ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(99, 212, 113)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(99, 212, 113)",
          pointBorderColor: "rgba(99, 212, 113)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $itemuser['ktcp_jan_user']); ?>, <?php echo sprintf("%.2f", $febuser['ktcp_feb_user']); ?>, <?php echo sprintf("%.2f", $maruser['ktcp_mar_user']); ?>, <?php echo sprintf("%.2f", $apruser['ktcp_apr_user']); ?>, <?php echo sprintf("%.2f", $meiuser['ktcp_mei_user']); ?>, <?php echo sprintf("%.2f", $junuser['ktcp_jun_user']); ?>, <?php echo sprintf("%.2f", $juluser['ktcp_jul_user']); ?>, <?php echo sprintf("%.2f", $agsuser['ktcp_ags_user']); ?>, <?php echo sprintf("%.2f", $sepuser['ktcp_sep_user']); ?>, <?php echo sprintf("%.2f", $oktuser['ktcp_okt_user']); ?>, <?php echo sprintf("%.2f", $novuser['ktcp_nov_user']); ?>, <?php echo sprintf("%.2f", $desuser['ktcp_des_user']); ?>, ]
        }
      ],
    },
    options: {
      maintainAspectRatio: false,
      layout: {
        padding: {
          left: 10,
          right: 25,
          top: 25,
          bottom: 0
        }
      },
      scales: {
        xAxes: [{
          time: {
            unit: 'date'
          },
          gridLines: {
            display: false,
            drawBorder: false
          },
          ticks: {
            maxTicksLimit: 100
          }
        }],
        yAxes: [{
          ticks: {
            maxTicksLimit: 100,
            padding: 10,
            beginAtZero: true,
            // Include a dollar sign in the ticks
            callback: function(value, index, values) {
              return number_format(value);
            }
          },
          gridLines: {
            color: "rgb(234, 236, 244)",
            zeroLineColor: "rgb(234, 236, 244)",
            drawBorder: false,
            borderDash: [2],
            zeroLineBorderDash: [2]
          },

        }],
      },
      legend: {
        display: true
      },
      tooltips: {
        backgroundColor: "rgb(255,255,255)",
        bodyFontColor: "#858796",
        titleMarginBottom: 10,
        titleFontColor: '#6e707e',
        titleFontSize: 14,
        borderColor: '#dddfeb',
        borderWidth: 1,
        xPadding: 15,
        yPadding: 15,
        displayColors: false,
        intersect: false,
        mode: 'index',
        caretPadding: 10,
        callbacks: {
          label: function(tooltipItem, chart) {
            var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
            return datasetLabel + number_format(tooltipItem.yLabel);
          }
        }
      }
    }
  });
</script>
<!--KUPR-->
<script type="text/javascript">
  // Set new default font family and font color to mimic Bootstrap's default styling
  Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
  Chart.defaults.global.defaultFontColor = '#858796';

  function number_format(number, decimals, dec_point, thousands_sep) {
    // *     example: number_format(1234.56, 2, ',', ' ');
    // *     return: '1 234,56'
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
      prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
      sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
      dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
      s = '',
      toFixedFix = function(n, prec) {
        var k = Math.pow(10, prec);
        return '' + ((n * k) / k).toFixed(2);
      };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(2) : '' + (n)).split('.');
    if (s[0].length > 3) {
      s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
      s[1] = s[1] || '';
      s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
  }

  // Area Chart Example
  var ctx = document.getElementById("kupr");
  var myLineChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
      datasets: [{
          label: "Capaian Provinsi ",
          lineTension: 0.1,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(78, 115, 223, 1)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(78, 115, 223, 1)",
          pointBorderColor: "rgba(78, 115, 223, 1)",
          pointHoverRadius: 3,
          pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
          pointHoverBorderColor: "rgba(78, 115, 223, 1)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $item['kupr_jan']); ?>, <?php echo sprintf("%.2f", $feb['kupr_feb']); ?>, <?php echo sprintf("%.2f", $mar['kupr_mar']); ?>, <?php echo sprintf("%.2f", $apr['kupr_apr']); ?>, <?php echo sprintf("%.2f", $mei['kupr_mei']); ?>, <?php echo sprintf("%.2f", $jun['kupr_jun']); ?>, <?php echo sprintf("%.2f", $jul['kupr_jul']); ?>, <?php echo sprintf("%.2f", $ags['kupr_ags']); ?>, <?php echo sprintf("%.2f", $sep['kupr_sep']); ?>, <?php echo sprintf("%.2f", $okt['kupr_okt']); ?>, <?php echo sprintf("%.2f", $nov['kupr_nov']); ?>, <?php echo sprintf("%.2f", $des['kupr_des']); ?>, ]
        },
        {
          label: "Target ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(223, 104, 108)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(223, 104, 108)",
          pointBorderColor: "rgba(223, 104, 108)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100, 100]
        },
        {
          label: "Capaian RS ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(99, 212, 113)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(99, 212, 113)",
          pointBorderColor: "rgba(99, 212, 113)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $itemuser['kupr_jan_user']); ?>, <?php echo sprintf("%.2f", $febuser['kupr_feb_user']); ?>, <?php echo sprintf("%.2f", $maruser['kupr_mar_user']); ?>, <?php echo sprintf("%.2f", $apruser['kupr_apr_user']); ?>, <?php echo sprintf("%.2f", $meiuser['kupr_mei_user']); ?>, <?php echo sprintf("%.2f", $junuser['kupr_jun_user']); ?>, <?php echo sprintf("%.2f", $juluser['kupr_jul_user']); ?>, <?php echo sprintf("%.2f", $agsuser['kupr_ags_user']); ?>, <?php echo sprintf("%.2f", $sepuser['kupr_sep_user']); ?>, <?php echo sprintf("%.2f", $oktuser['kupr_okt_user']); ?>, <?php echo sprintf("%.2f", $novuser['kupr_nov_user']); ?>, <?php echo sprintf("%.2f", $desuser['kupr_des_user']); ?>, ]
        }
      ],
    },
    options: {
      maintainAspectRatio: false,
      layout: {
        padding: {
          left: 10,
          right: 25,
          top: 25,
          bottom: 0
        }
      },
      scales: {
        xAxes: [{
          time: {
            unit: 'date'
          },
          gridLines: {
            display: false,
            drawBorder: false
          },
          ticks: {
            maxTicksLimit: 100
          }
        }],
        yAxes: [{
          ticks: {
            maxTicksLimit: 100,
            padding: 10,
            beginAtZero: true,
            // Include a dollar sign in the ticks
            callback: function(value, index, values) {
              return number_format(value);
            }
          },
          gridLines: {
            color: "rgb(234, 236, 244)",
            zeroLineColor: "rgb(234, 236, 244)",
            drawBorder: false,
            borderDash: [2],
            zeroLineBorderDash: [2]
          },

        }],
      },
      legend: {
        display: true
      },
      tooltips: {
        backgroundColor: "rgb(255,255,255)",
        bodyFontColor: "#858796",
        titleMarginBottom: 10,
        titleFontColor: '#6e707e',
        titleFontSize: 14,
        borderColor: '#dddfeb',
        borderWidth: 1,
        xPadding: 15,
        yPadding: 15,
        displayColors: false,
        intersect: false,
        mode: 'index',
        caretPadding: 10,
        callbacks: {
          label: function(tooltipItem, chart) {
            var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
            return datasetLabel + number_format(tooltipItem.yLabel);
          }
        }
      }
    }
  });
</script>

<!--KWT-->
<script type="text/javascript">
  // Set new default font family and font color to mimic Bootstrap's default styling
  Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
  Chart.defaults.global.defaultFontColor = '#858796';

  function number_format(number, decimals, dec_point, thousands_sep) {
    // *     example: number_format(1234.56, 2, ',', ' ');
    // *     return: '1 234,56'
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
      prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
      sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
      dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
      s = '',
      toFixedFix = function(n, prec) {
        var k = Math.pow(10, prec);
        return '' + ((n * k) / k).toFixed(2);
      };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(2) : '' + (n)).split('.');
    if (s[0].length > 3) {
      s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
      s[1] = s[1] || '';
      s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
  }

  // Area Chart Example
  var ctx = document.getElementById("kwt");
  var myLineChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
      datasets: [{
          label: "Capaian Provinsi ",
          lineTension: 0.1,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(78, 115, 223, 1)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(78, 115, 223, 1)",
          pointBorderColor: "rgba(78, 115, 223, 1)",
          pointHoverRadius: 3,
          pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
          pointHoverBorderColor: "rgba(78, 115, 223, 1)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $item['kwt_jan']); ?>, <?php echo sprintf("%.2f", $feb['kwt_feb']); ?>, <?php echo sprintf("%.2f", $mar['kwt_mar']); ?>, <?php echo sprintf("%.2f", $apr['kwt_apr']); ?>, <?php echo sprintf("%.2f", $mei['kwt_mei']); ?>, <?php echo sprintf("%.2f", $jun['kwt_jun']); ?>, <?php echo sprintf("%.2f", $jul['kwt_jul']); ?>, <?php echo sprintf("%.2f", $ags['kwt_ags']); ?>, <?php echo sprintf("%.2f", $sep['kwt_sep']); ?>, <?php echo sprintf("%.2f", $okt['kwt_okt']); ?>, <?php echo sprintf("%.2f", $nov['kwt_nov']); ?>, <?php echo sprintf("%.2f", $des['kwt_des']); ?>, ]
        },
        {
          label: "Target ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(223, 104, 108)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(223, 104, 108)",
          pointBorderColor: "rgba(223, 104, 108)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [80, 80, 80, 80, 80, 80, 80, 80, 80, 80, 80, 80]
        },
        {
          label: "Capaian RS ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(99, 212, 113)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(99, 212, 113)",
          pointBorderColor: "rgba(99, 212, 113)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $itemuser['kwt_jan_user']); ?>, <?php echo sprintf("%.2f", $febuser['kwt_feb_user']); ?>, <?php echo sprintf("%.2f", $maruser['kwt_mar_user']); ?>, <?php echo sprintf("%.2f", $apruser['kwt_apr_user']); ?>, <?php echo sprintf("%.2f", $meiuser['kwt_mei_user']); ?>, <?php echo sprintf("%.2f", $junuser['kwt_jun_user']); ?>, <?php echo sprintf("%.2f", $juluser['kwt_jul_user']); ?>, <?php echo sprintf("%.2f", $agsuser['kwt_ags_user']); ?>, <?php echo sprintf("%.2f", $sepuser['kwt_sep_user']); ?>, <?php echo sprintf("%.2f", $oktuser['kwt_okt_user']); ?>, <?php echo sprintf("%.2f", $novuser['kwt_nov_user']); ?>, <?php echo sprintf("%.2f", $desuser['kwt_des_user']); ?>, ]
        }
      ],
    },
    options: {
      maintainAspectRatio: false,
      layout: {
        padding: {
          left: 10,
          right: 25,
          top: 25,
          bottom: 0
        }
      },
      scales: {
        xAxes: [{
          time: {
            unit: 'date'
          },
          gridLines: {
            display: false,
            drawBorder: false
          },
          ticks: {
            maxTicksLimit: 100
          }
        }],
        yAxes: [{
          ticks: {
            maxTicksLimit: 100,
            padding: 10,
            beginAtZero: true,
            // Include a dollar sign in the ticks
            callback: function(value, index, values) {
              return number_format(value);
            }
          },
          gridLines: {
            color: "rgb(234, 236, 244)",
            zeroLineColor: "rgb(234, 236, 244)",
            drawBorder: false,
            borderDash: [2],
            zeroLineBorderDash: [2]
          },

        }],
      },
      legend: {
        display: true
      },
      tooltips: {
        backgroundColor: "rgb(255,255,255)",
        bodyFontColor: "#858796",
        titleMarginBottom: 10,
        titleFontColor: '#6e707e',
        titleFontSize: 14,
        borderColor: '#dddfeb',
        borderWidth: 1,
        xPadding: 15,
        yPadding: 15,
        displayColors: false,
        intersect: false,
        mode: 'index',
        caretPadding: 10,
        callbacks: {
          label: function(tooltipItem, chart) {
            var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
            return datasetLabel + number_format(tooltipItem.yLabel);
          }
        }
      }
    }
  });
</script>
<!--kpk-->
<script type="text/javascript">
  // Set new default font family and font color to mimic Bootstrap's default styling
  Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
  Chart.defaults.global.defaultFontColor = '#858796';

  function number_format(number, decimals, dec_point, thousands_sep) {
    // *     example: number_format(1234.56, 2, ',', ' ');
    // *     return: '1 234,56'
    number = (number + '').replace(',', '').replace(' ', '');
    var n = !isFinite(+number) ? 0 : +number,
      prec = !isFinite(+decimals) ? 0 : Math.abs(decimals),
      sep = (typeof thousands_sep === 'undefined') ? ',' : thousands_sep,
      dec = (typeof dec_point === 'undefined') ? '.' : dec_point,
      s = '',
      toFixedFix = function(n, prec) {
        var k = Math.pow(10, prec);
        return '' + ((n * k) / k).toFixed(2);
      };
    // Fix for IE parseFloat(0.55).toFixed(0) = 0;
    s = (prec ? toFixedFix(2) : '' + (n)).split('.');
    if (s[0].length > 3) {
      s[0] = s[0].replace(/\B(?=(?:\d{3})+(?!\d))/g, sep);
    }
    if ((s[1] || '').length < prec) {
      s[1] = s[1] || '';
      s[1] += new Array(prec - s[1].length + 1).join('0');
    }
    return s.join(dec);
  }

  // Area Chart Example
  var ctx = document.getElementById("kpk");
  var myLineChart = new Chart(ctx, {
    type: 'line',
    data: {
      labels: ["Jan", "Feb", "Mar", "Apr", "May", "Jun", "Jul", "Aug", "Sep", "Oct", "Nov", "Dec"],
      datasets: [{
          label: "Capaian Provinsi ",
          lineTension: 0.1,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(78, 115, 223, 1)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(78, 115, 223, 1)",
          pointBorderColor: "rgba(78, 115, 223, 1)",
          pointHoverRadius: 3,
          pointHoverBackgroundColor: "rgba(78, 115, 223, 1)",
          pointHoverBorderColor: "rgba(78, 115, 223, 1)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $item['kpk_jan']); ?>, <?php echo sprintf("%.2f", $feb['kpk_feb']); ?>, <?php echo sprintf("%.2f", $mar['kpk_mar']); ?>, <?php echo sprintf("%.2f", $apr['kpk_apr']); ?>, <?php echo sprintf("%.2f", $mei['kpk_mei']); ?>, <?php echo sprintf("%.2f", $jun['kpk_jun']); ?>, <?php echo sprintf("%.2f", $jul['kpk_jul']); ?>, <?php echo sprintf("%.2f", $ags['kpk_ags']); ?>, <?php echo sprintf("%.2f", $sep['kpk_sep']); ?>, <?php echo sprintf("%.2f", $okt['kpk_okt']); ?>, <?php echo sprintf("%.2f", $nov['kpk_nov']); ?>, <?php echo sprintf("%.2f", $des['kpk_des']); ?>, ]
        },
        {
          label: "Target ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(223, 104, 108)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(223, 104, 108)",
          pointBorderColor: "rgba(223, 104, 108)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [76.61, 76.61, 76.61, 76.61, 76.61, 76.61, 76.61, 76.61, 76.61, 76.61, 76.61, 76.61]
        },
        {
          label: "Capaian RS ",
          lineTension: 0.3,
          backgroundColor: "rgba(255, 255, 255)",
          borderColor: "rgba(99, 212, 113)",
          pointRadius: 3,
          pointBackgroundColor: "rgba(99, 212, 113)",
          pointBorderColor: "rgba(99, 212, 113)",
          //pointHoverRadius: 3,
          //pointHoverBackgroundColor: "rgba(218, 209, 220)",
          //pointHoverBorderColor: "rgba(218, 209, 220)",
          pointHitRadius: 10,
          pointBorderWidth: 2,
          data: [<?php echo sprintf("%.2f", $itemuser['kpk_jan_user']); ?>, <?php echo sprintf("%.2f", $febuser['kpk_feb_user']); ?>, <?php echo sprintf("%.2f", $maruser['kpk_mar_user']); ?>, <?php echo sprintf("%.2f", $apruser['kpk_apr_user']); ?>, <?php echo sprintf("%.2f", $meiuser['kkt_mei_user']); ?>, <?php echo sprintf("%.2f", $junuser['kkt_jun_user']); ?>, <?php echo sprintf("%.2f", $juluser['kpk_jul_user']); ?>, <?php echo sprintf("%.2f", $agsuser['kpk_ags_user']); ?>, <?php echo sprintf("%.2f", $sepuser['kpk_sep_user']); ?>, <?php echo sprintf("%.2f", $oktuser['kpk_okt_user']); ?>, <?php echo sprintf("%.2f", $novuser['kpk_nov_user']); ?>, <?php echo sprintf("%.2f", $desuser['kpk_des_user']); ?>, ]
        }
      ],
    },
    options: {
      maintainAspectRatio: false,
      layout: {
        padding: {
          left: 10,
          right: 25,
          top: 25,
          bottom: 0
        }
      },
      scales: {
        xAxes: [{
          time: {
            unit: 'date'
          },
          gridLines: {
            display: false,
            drawBorder: false
          },
          ticks: {
            maxTicksLimit: 100
          }
        }],
        yAxes: [{
          ticks: {
            maxTicksLimit: 100,
            padding: 10,
            beginAtZero: true,
            // Include a dollar sign in the ticks
            callback: function(value, index, values) {
              return number_format(value);
            }
          },
          gridLines: {
            color: "rgb(234, 236, 244)",
            zeroLineColor: "rgb(234, 236, 244)",
            drawBorder: false,
            borderDash: [2],
            zeroLineBorderDash: [2]
          },

        }],
      },
      legend: {
        display: true
      },
      tooltips: {
        backgroundColor: "rgb(255,255,255)",
        bodyFontColor: "#858796",
        titleMarginBottom: 10,
        titleFontColor: '#6e707e',
        titleFontSize: 14,
        borderColor: '#dddfeb',
        borderWidth: 1,
        xPadding: 15,
        yPadding: 15,
        displayColors: false,
        intersect: false,
        mode: 'index',
        caretPadding: 10,
        callbacks: {
          label: function(tooltipItem, chart) {
            var datasetLabel = chart.datasets[tooltipItem.datasetIndex].label || '';
            return datasetLabel + number_format(tooltipItem.yLabel);
          }
        }
      }
    }
  });
</script>
<script type="text/javascript">
  // Set new default font family and font color to mimic Bootstrap's default styling
  Chart.defaults.global.defaultFontFamily = 'Nunito', '-apple-system,system-ui,BlinkMacSystemFont,"Segoe UI",Roboto,"Helvetica Neue",Arial,sans-serif';
  Chart.defaults.global.defaultFontColor = '#858796';

  // Pie Chart Example
  var ctx = document.getElementById("myPieChart");
  var myPieChart = new Chart(ctx, {
    type: 'doughnut',
    data: {
      labels: ["Direct", "Referral", "Social"],
      datasets: [{
        data: [55, 30, 15],
        backgroundColor: ['#4e73df', '#1cc88a', '#36b9cc'],
        hoverBackgroundColor: ['#2e59d9', '#17a673', '#2c9faf'],
        hoverBorderColor: "rgba(234, 236, 244, 1)",
      }],
    },
    options: {
      maintainAspectRatio: false,
      tooltips: {
        backgroundColor: "rgb(255,255,255)",
        bodyFontColor: "#858796",
        borderColor: '#dddfeb',
        borderWidth: 1,
        xPadding: 15,
        yPadding: 15,
        displayColors: false,
        caretPadding: 10,
      },
      legend: {
        display: false
      },
      cutoutPercentage: 80,
    },
  });
</script>