<?php

defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Helper\Sample;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Hais extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('login_model');
        $this->load->model('model_form');
        $this->load->model('model_biodata');
        $this->load->model('models_admin');
        $this->load->model('models_hais');
        $this->load->helper('date');
        $this->load->helper('string');
        $this->load->helper('captcha');
        $this->load->helper('url');
        date_default_timezone_set('Asia/Jakarta');
    }

    public function index()
    {
        $bulan = $this->input->post('bulan', true);
        $tahun = $this->input->post('tahun', true);

        $data['start'] = 0;

        $bln = date('m');
        $thnDefault = date('Y');

        switch ($bln) {
            case 1:
                $blnDefault = 'Januari';
                break;
            case 2:
                $blnDefault = 'Februari';
                break;
            case 3:
                $blnDefault = 'Maret';
                break;
            case 4:
                $blnDefault = 'April';
                break;
            case 5:
                $blnDefault = 'Mei';
                break;
            case 6:
                $blnDefault = 'Juni';
                break;
            case 7:
                $blnDefault = 'Juli';
                break;
            case 8:
                $blnDefault = 'Agustus';
                break;
            case 9:
                $blnDefault = 'September';
                break;
            case 10:
                $blnDefault = 'Oktober';
                break;
            case 11:
                $blnDefault = 'November';
                break;
            case 12:
                $blnDefault = 'Desember';
                break;
        }

        if (isset($_POST['filter_data'])) {
            if ($bulan && !$tahun) {
                $data['bulan'] = $bulan;
                $data['tahun'] = $thnDefault;
            } else if ($tahun && !$bulan) {
                $data['bulan'] = $blnDefault;
                $data['tahun'] = $tahun;
            } else if ($bulan && $tahun) {
                $data['bulan'] = $bulan;
                $data['tahun'] = $tahun;
            }

            if ($bulan === '' && $tahun === '') {
                $data['bulan'] = $blnDefault;
                $data['tahun'] = $thnDefault;
            }
        } else {
            $data['bulan'] = $blnDefault;
            $data['tahun'] = $thnDefault;
        }

        $data['data_rs'] = $this->models_hais->getDataRs();
        $data['provinsi'] = $this->models_hais->getProvinsi();

        // config & init pagination
        $this->load->library('pagination');
        $config['base_url'] = base_url('hais/index');
        $this->pagination->initialize($config);

        $this->load->view('admin/dashboard_admin/header');
        $this->load->view('admin/dashboard_admin/sidebar_hais');
        $this->load->view('admin/dashboard_admin/laporan_hais', $data);
        $this->load->view('admin/dashboard_admin/footer');
    }

    public function download_laporan_user()
    {
        $periode = $this->input->post('periode', true);
        $idData = $this->input->post('id', true);

        $data = [
            'periode' => $periode,
            'hais' => $this->models_hais->getPelaporanByIdData($idData),
            'data_icu' => $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 6),
            'data_hcu' => $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 7),
            'data_picu' => $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 11),
            'data_nicu' => $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 10),
            'data_apendektomi' => $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 3),
            'data_cabg' => $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 6),
            'data_tjp' => $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 7),
            'data_herniotomi' => $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 4),
            'data_katarak' => $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 5),
            'data_orthopedi' => $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 1),
            'data_seksio_sesaria' => $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 2),
        ];

        // echo '<pre>';
        // print_r($data);
        // echo '</pre>';
        // exit;

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/excel_laporan_hais', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    // public function download_laporan_user() {
    // 	$spreadsheet = new Spreadsheet();
    // 	$data = $this->models_hais->getDataRs();
    // 	$dataRs = $data[0];
    // 	$periode = $this->input->post('periode', true);
    // 	$idData = $this->input->post('id', true);
    // 	$dataHais = $this->models_hais->getPelaporanByIdData($idData);

    // 	echo '<pre>';
    // 	print_r($dataHais);
    // 	echo '</pre>';
    // 	exit;

    // 	if ($dataRs->KLS_RS == 1) {
    // 		$kelas = 'A';
    // 	} else if ($dataRs->KLS_RS == 2) {
    // 		$kelas = 'B';
    // 	} else if ($dataRs->KLS_RS == 3) {
    // 		$kelas = 'C';
    // 	} else if ($dataRs->KLS_RS == 4) {
    // 		$kelas = 'D';
    // 	} else if ($dataRs->KLS_RS == 5) {
    // 		$kelas = 'D Pratama';
    // 	} else if ($dataRs->KLS_RS == 6) {
    // 		$kelas = 'Belum Ditetapkan';
    // 	}

    // 	$borderStyle = [
    // 		'borders' => [
    // 			'top' 		=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
    // 			'bottom' 	=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
    // 			'left' 		=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
    // 			'right' 	=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]
    // 		],
    // 	];

    // 	$spreadsheet->setActiveSheetIndex(0)->setCellValue('A1', 'Data Rumah Sakit')
    // 										->setCellValue('A2', 'Kode RS')
    // 										->setCellValue('B2', 'Nama RS')
    // 										->setCellValue('C2', 'Alamat')
    // 										->setCellValue('D2', 'Kab/Kota')
    // 										->setCellValue('E2', 'Provinsi')
    // 										->setCellValue('F2', 'Kelas')
    // 										->setCellValue('G2', 'Jenis')
    // 										->setCellValue('H2', 'Kepemilikan')
    // 										// ->setCellValue('I2', 'Penyelenggara')
    // 										->setCellValue('I2', 'Telepon');

    // 	$spreadsheet->getActiveSheet()->mergeCells('A1:I1');
    // 	$spreadsheet->getActiveSheet()->getStyle('A1:I1')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('A1:I1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80b8b8b8');
    // 	$spreadsheet->getActiveSheet()->getStyle('A2')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('B2')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('C2')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('D2')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('E2')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('F2')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('G2')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('H2')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('I2')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('A3')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('D3')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('E3')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('F3')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('G3')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('H3')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('I3')->applyFromArray($borderStyle);

    // 	$spreadsheet->getActiveSheet()->getStyle('A1:I3')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
    // 	$spreadsheet->getActiveSheet()->getStyle('A1:I3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

    // 	$spreadsheet->getActiveSheet()->getCell('A3')->setValue($dataRs->Propinsi);
    // 	$spreadsheet->getActiveSheet()->getCell('B3')->setValue($dataRs->RUMAH_SAKIT);
    // 	$spreadsheet->getActiveSheet()->getCell('C3')->setValue($dataRs->ALAMAT);
    // 	$spreadsheet->getActiveSheet()->getCell('D3')->setValue($dataRs->nama_kota);
    // 	$spreadsheet->getActiveSheet()->getCell('E3')->setValue($dataRs->nama_provinsi);
    // 	$spreadsheet->getActiveSheet()->getCell('F3')->setValue($kelas);
    // 	$spreadsheet->getActiveSheet()->getCell('G3')->setValue($dataRs->jenis);
    // 	$spreadsheet->getActiveSheet()->getCell('H3')->setValue($dataRs->kepemilikan);
    // 	$spreadsheet->getActiveSheet()->getCell('I3')->setValue($dataRs->TELEPON);

    // 	$spreadsheet->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
    // 	$spreadsheet->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
    // 	$spreadsheet->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
    // 	$spreadsheet->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
    // 	$spreadsheet->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
    // 	$spreadsheet->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
    // 	$spreadsheet->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
    // 	$spreadsheet->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
    // 	$spreadsheet->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
    // 	$spreadsheet->getActiveSheet()->getStyle('A1:A22')->getAlignment()->setWrapText(true);

    // 	$spreadsheet->setActiveSheetIndex(0)->setCellValue('A5', 'Data Ruangan');
    // 	$spreadsheet->getActiveSheet()->mergeCells('A5:J5');
    // 	$spreadsheet->getActiveSheet()->getStyle('A5:J5')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('A5:J5')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80b8b8b8');

    // 	$spreadsheet->setActiveSheetIndex(0)->setCellValue('A6', 'Ruang')
    // 										->setCellValue('B6', 'CAUTI')
    // 										->setCellValue('E6', 'VAP')
    // 										->setCellValue('H6', 'CLABSI')
    // 										->setCellValue('B7', 'Jumlah Kasus')
    // 										->setCellValue('C7', 'Jumlah lama hari pemakaian kateter urin menetap')
    // 										->setCellValue('D7', 'Insiden')
    // 										->setCellValue('E7', 'Jumlah Kasus')
    // 										->setCellValue('F7', 'Jumlah lama hari pemakaian ventilator')
    // 										->setCellValue('G7', 'Insiden')
    // 										->setCellValue('H7', 'Jumlah Kasus')
    // 										->setCellValue('I7', 'Jumlah lama hari pemakaian kateter vena sentral')
    // 										->setCellValue('J7', 'Insiden');

    // 	$spreadsheet->getActiveSheet()->mergeCells('A6:A7');
    // 	$spreadsheet->getActiveSheet()->mergeCells('B6:D6');
    // 	$spreadsheet->getActiveSheet()->mergeCells('E6:G6');
    // 	$spreadsheet->getActiveSheet()->mergeCells('H6:J6');
    // 	$spreadsheet->getActiveSheet()->getStyle('A6:A7')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('B6:D6')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('E6:G6')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('H6:J6')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('B7')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('C7')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('D7')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('E7')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('F7')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('G7')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('H7')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('I7')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('J7')->applyFromArray($borderStyle);

    // 	$data_icu = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 6);
    // 	$data_hcu = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 7);
    // 	$data_picu = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 11);
    // 	$data_nicu = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 10);

    // 	if ($dataHais->ruangan_icu == 1) {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A8', 'ICU')
    // 											->setCellValue('B8', $data_icu->kasus_cauti)
    // 											->setCellValue('C8', $data_icu->pemakaian_cauti)
    // 											->setCellValue('D8', $data_icu->insiden_cauti == 0.00 ? 0 : $data_icu->insiden_vap)
    // 											->setCellValue('E8', $data_icu->kasus_vap)
    // 											->setCellValue('F8', $data_icu->pemakaian_vap)
    // 											->setCellValue('G8', $data_icu->insiden_vap == 0.00 ? 0 : $data_icu->insiden_vap)
    // 											->setCellValue('H8', $data_icu->kasus_clabsi)
    // 											->setCellValue('I8', $data_icu->pemakaian_clabsi)
    // 											->setCellValue('J8', $data_icu->insiden_clabsi == 0.00 ? 0 : $data_icu->insiden_clabsi);

    // 		$spreadsheet->getActiveSheet()->getStyle('B8:D8')->applyFromArray($borderStyle);
    // 		$spreadsheet->getActiveSheet()->getStyle('E8:G8')->applyFromArray($borderStyle);
    // 		$spreadsheet->getActiveSheet()->getStyle('H8:J8')->applyFromArray($borderStyle);
    // 	} else {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A8', 'ICU')->setCellValue('B8', 'N/A');
    // 		$spreadsheet->getActiveSheet()->mergeCells('B8:J8');
    // 		$spreadsheet->getActiveSheet()->getStyle('B8:J8')->applyFromArray($borderStyle);
    // 	}

    // 	if ($dataHais->ruangan_hcu == 1) {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A9', 'HCU')
    // 											->setCellValue('B9', $data_hcu->kasus_cauti)
    // 											->setCellValue('C9', $data_hcu->pemakaian_cauti)
    // 											->setCellValue('D9', $data_hcu->insiden_cauti == 0.00 ? 0 : $data_hcu->insiden_vap)
    // 											->setCellValue('E9', $data_hcu->kasus_vap)
    // 											->setCellValue('F9', $data_hcu->pemakaian_vap)
    // 											->setCellValue('G9', $data_hcu->insiden_vap == 0.00 ? 0 : $data_hcu->insiden_vap)
    // 											->setCellValue('H9', $data_hcu->kasus_clabsi)
    // 											->setCellValue('I9', $data_hcu->pemakaian_clabsi)
    // 											->setCellValue('J9', $data_hcu->insiden_clabsi == 0.00 ? 0 : $data_hcu->insiden_clabsi);

    // 		$spreadsheet->getActiveSheet()->getStyle('B9:D9')->applyFromArray($borderStyle);
    // 		$spreadsheet->getActiveSheet()->getStyle('E9:G9')->applyFromArray($borderStyle);
    // 		$spreadsheet->getActiveSheet()->getStyle('H9:J9')->applyFromArray($borderStyle);
    // 	} else {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A9', 'HCU')->setCellValue('B9', 'N/A');
    // 		$spreadsheet->getActiveSheet()->mergeCells('B9:J9');
    // 		$spreadsheet->getActiveSheet()->getStyle('B9:J9')->applyFromArray($borderStyle);
    // 	}									

    // 	if ($dataHais->ruangan_picu == 1) {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A10', 'PICU')
    // 											->setCellValue('B10', $data_picu->kasus_cauti)
    // 											->setCellValue('C10', $data_picu->pemakaian_cauti)
    // 											->setCellValue('D10', $data_picu->insiden_cauti == 0.00 ? 0 : $data_picu->insiden_vap)
    // 											->setCellValue('E10', $data_picu->kasus_vap)
    // 											->setCellValue('F10', $data_picu->pemakaian_vap)
    // 											->setCellValue('G10', $data_picu->insiden_vap == 0.00 ? 0 : $data_picu->insiden_vap)
    // 											->setCellValue('H10', $data_picu->kasus_clabsi)
    // 											->setCellValue('I10', $data_picu->pemakaian_clabsi)
    // 											->setCellValue('J10', $data_picu->insiden_clabsi == 0.00 ? 0 : $data_picu->insiden_clabsi);

    // 		$spreadsheet->getActiveSheet()->getStyle('B10:D10')->applyFromArray($borderStyle);
    // 		$spreadsheet->getActiveSheet()->getStyle('E10:G10')->applyFromArray($borderStyle);
    // 		$spreadsheet->getActiveSheet()->getStyle('H10:J10')->applyFromArray($borderStyle);
    // 	} else {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A10', 'PICU')->setCellValue('B10', 'N/A');
    // 		$spreadsheet->getActiveSheet()->mergeCells('B10:J10');
    // 		$spreadsheet->getActiveSheet()->getStyle('B10:J10')->applyFromArray($borderStyle);
    // 	}

    // 	if ($dataHais->ruangan_nicu == 1) {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A11', 'NICU')
    // 											->setCellValue('B11', $data_nicu->kasus_cauti)
    // 											->setCellValue('C11', $data_nicu->pemakaian_cauti)
    // 											->setCellValue('D11', $data_nicu->insiden_cauti == 0.00 ? 0 : $data_nicu->insiden_vap)
    // 											->setCellValue('E11', $data_nicu->kasus_vap)
    // 											->setCellValue('F11', $data_nicu->pemakaian_vap)
    // 											->setCellValue('G11', $data_nicu->insiden_vap == 0.00 ? 0 : $data_nicu->insiden_vap)
    // 											->setCellValue('H11', $data_nicu->kasus_clabsi)
    // 											->setCellValue('I11', $data_nicu->pemakaian_clabsi)
    // 											->setCellValue('J11', $data_nicu->insiden_clabsi == 0.00 ? 0 : $data_nicu->insiden_clabsi);

    // 		$spreadsheet->getActiveSheet()->getStyle('B11:D11')->applyFromArray($borderStyle);
    // 		$spreadsheet->getActiveSheet()->getStyle('E11:G11')->applyFromArray($borderStyle);
    // 		$spreadsheet->getActiveSheet()->getStyle('H11:J11')->applyFromArray($borderStyle);
    // 	} else {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A11', 'ICU')->setCellValue('B11', 'N/A');
    // 		$spreadsheet->getActiveSheet()->mergeCells('B11:J11');
    // 		$spreadsheet->getActiveSheet()->getStyle('B11:J11')->applyFromArray($borderStyle);
    // 	}

    // 	$spreadsheet->getActiveSheet()->getStyle('A8')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('A9')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('A10')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('A11')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('A5:J11')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
    // 	$spreadsheet->getActiveSheet()->getStyle('A5:J11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

    // 	$spreadsheet->setActiveSheetIndex(0)->setCellValue('A13', 'Data SSI');
    // 	$spreadsheet->getActiveSheet()->mergeCells('A13:D13');
    // 	$spreadsheet->getActiveSheet()->getStyle('A13:D13')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('A13:D13')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80b8b8b8');

    // 	$data_apendektomi = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 3);
    // 	$data_cabg = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 6);
    // 	$data_tjp = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 7);
    // 	$data_herniotomi = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 4);
    // 	$data_katarak = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 5);
    // 	$data_orthopedi = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 1);
    // 	$data_seksio_sesaria = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 2);

    // 	$spreadsheet->setActiveSheetIndex(0)->setCellValue('A14', 'Jenis Tindakan Operasi')
    // 										->setCellValue('B14', 'SSI')
    // 										->setCellValue('B15', 'Jumlah Kasus')
    // 										->setCellValue('C15', 'Jumlah Tindakan Operasi')
    // 										->setCellValue('D15', 'Insiden (%)');

    // 	$spreadsheet->getActiveSheet()->mergeCells('A14:A15');
    // 	$spreadsheet->getActiveSheet()->mergeCells('B14:D14');
    // 	$spreadsheet->getActiveSheet()->getStyle('A14:A15')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('B14:D14')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('B15')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('C15')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('D15')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('A13:D22')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
    // 	$spreadsheet->getActiveSheet()->getStyle('A13:D22')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

    // 	$spreadsheet->getActiveSheet()->getStyle('A16')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('B16:D16')->applyFromArray($borderStyle);
    // 	if ($dataHais->orthopedi == 1) {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A16', 'Orthopedi')
    // 											->setCellValue('B16', $data_orthopedi->kasus_ssi)
    // 											->setCellValue('C16', $data_orthopedi->tidak_operasi)
    // 											->setCellValue('D16', $data_orthopedi->insiden_ssi == 0.00 ? 0 : $data_orthopedi->insiden_ssi . '%');
    // 	} else {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A16', 'Orthopedi')->setCellValue('B16', 'N/A');
    // 		$spreadsheet->getActiveSheet()->mergeCells('B16:D16');
    // 	}

    // 	$spreadsheet->getActiveSheet()->getStyle('A17')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('B17:D17')->applyFromArray($borderStyle);
    // 	if ($dataHais->seksio_sesaria == 1) {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A17', 'Seksio Sesaria')
    // 											->setCellValue('B17', $data_seksio_sesaria->kasus_ssi)
    // 											->setCellValue('C17', $data_seksio_sesaria->tidak_operasi)
    // 											->setCellValue('D17', $data_seksio_sesaria->insiden_ssi == 0.00 ? 0 : $data_seksio_sesaria->insiden_ssi . '%');
    // 	} else {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A17', 'Seksio Sesaria')->setCellValue('B17', 'N/A');
    // 		$spreadsheet->getActiveSheet()->mergeCells('B17:D17');
    // 	}

    // 	$spreadsheet->getActiveSheet()->getStyle('A18')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('B18:D18')->applyFromArray($borderStyle);
    // 	if ($dataHais->apendektomi == 1) {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A18', 'Apendektomi')
    // 											->setCellValue('B18', $data_apendektomi->kasus_ssi)
    // 											->setCellValue('C18', $data_apendektomi->tidak_operasi)
    // 											->setCellValue('D18', $data_apendektomi->insiden_ssi == 0.00 ? 0 : $data_apendektomi->insiden_ssi . '%');
    // 	} else {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A18', 'Apendektomi')->setCellValue('B18', 'N/A');
    // 		$spreadsheet->getActiveSheet()->mergeCells('B18:D18');
    // 	}

    // 	$spreadsheet->getActiveSheet()->getStyle('A19')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('B19:D19')->applyFromArray($borderStyle);
    // 	if ($dataHais->herniotomi == 1) {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A19', 'Herniotomi')
    // 											->setCellValue('B19', $data_herniotomi->kasus_ssi)
    // 											->setCellValue('C19', $data_herniotomi->tidak_operasi)
    // 											->setCellValue('D19', $data_herniotomi->insiden_ssi == 0.00 ? 0 : $data_herniotomi->insiden_ssi . '%');
    // 	} else {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A19', 'Herniotomi')->setCellValue('B19', 'N/A');
    // 		$spreadsheet->getActiveSheet()->mergeCells('B19:D19');
    // 	}

    // 	$spreadsheet->getActiveSheet()->getStyle('B20:D20')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('A20')->applyFromArray($borderStyle);
    // 	if ($dataHais->katarak == 1) {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A20', 'Katarak')
    // 											->setCellValue('B20', $data_katarak->kasus_ssi)
    // 											->setCellValue('C20', $data_katarak->tidak_operasi)
    // 											->setCellValue('D20', $data_katarak->insiden_ssi == 0.00 ? 0 : $data_katarak->insiden_ssi . '%');
    // 	} else {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A20', 'Katarak')->setCellValue('B20', 'N/A');
    // 		$spreadsheet->getActiveSheet()->mergeCells('B20:D20');
    // 	}

    // 	$spreadsheet->getActiveSheet()->getStyle('B21:D21')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('A21')->applyFromArray($borderStyle);
    // 	if ($dataHais->cabg == 1) {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A21', 'Cabg')
    // 											->setCellValue('B21', $data_cabg->kasus_ssi)
    // 											->setCellValue('C21', $data_cabg->tidak_operasi)
    // 											->setCellValue('D21', $data_cabg->insiden_ssi == 0.00 ? 0 : $data_cabg->insiden_ssi . '%');
    // 	} else {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A21', 'Cabg')->setCellValue('B21', 'N/A');
    // 		$spreadsheet->getActiveSheet()->mergeCells('B21:D21');
    // 	}

    // 	$spreadsheet->getActiveSheet()->getStyle('B22:D22')->applyFromArray($borderStyle);
    // 	$spreadsheet->getActiveSheet()->getStyle('A22')->applyFromArray($borderStyle);
    // 	if ($dataHais->tjp == 1) {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A22', 'Tumor Jinak Payudara')
    // 											->setCellValue('B22', $data_tjp->kasus_ssi)
    // 											->setCellValue('C22', $data_tjp->tidak_operasi)
    // 											->setCellValue('D22', $data_tjp->insiden_ssi == 0.00 ? 0 : $data_tjp->insiden_ssi . '%');
    // 	} else {
    // 		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A22', 'Tumor Jinak Payudara')->setCellValue('B22', 'N/A');
    // 		$spreadsheet->getActiveSheet()->mergeCells('B22:D22');
    // 	}

    // 	$filename = 'Data Laporan HAIs Periode ' . $filter;
    // 	header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
    // 	header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
    // 	header('Cache-Control: max-age=0');
    // 	ob_end_clean();
    // 	$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
    // 	$writer->save('php://output');
    // 	die;
    // }

    public function download_rekap_laporan_admin()
    {
        $periode = $this->input->post('filter_bulan') . " " . $this->input->post('filter_tahun');
        if ($this->input->post('filter_prov') === '-') {
            $data['data_rs'] = $this->models_hais->getDataRs();
        } else {
            $data['data_rs'] = $this->models_hais->getDataRs($this->input->post('filter_prov'));
        }

        $data['bulan'] = $this->input->post('filter_bulan');
        $data['tahun'] = $this->input->post('filter_tahun');

        $this->load->view('admin/dashboard_admin/header');
        $this->load->view('admin/dashboard_admin/sidebar');
        $this->load->view('admin/dashboard_admin/excel_rekap_laporan_hais', $data);
        $this->load->view('admin/dashboard_admin/footer');
    }

    public function download_data_ruangan_admin()
    {
        $periode = $this->input->post('filter_bulan') . " " . $this->input->post('filter_tahun');
        if ($this->input->post('filter_prov') === '-') {
            $data['data_rs'] = $this->models_hais->excelHais($periode);
        } else {
            $data['data_rs'] = $this->models_hais->excelHais($periode, $this->input->post('filter_prov'));
        }

        $data['bulan'] = $this->input->post('filter_bulan');
        $data['tahun'] = $this->input->post('filter_tahun');

        $this->load->view('admin/dashboard_admin/header');
        $this->load->view('admin/dashboard_admin/sidebar');
        $this->load->view('admin/dashboard_admin/excel_data_ruangan_hais', $data);
        $this->load->view('admin/dashboard_admin/footer');
    }

    public function download_data_operasi_admin()
    {
        $periode = $this->input->post('filter_bulan') . " " . $this->input->post('filter_tahun');
        if ($this->input->post('filter_prov') === '-') {
            $data['data_rs'] = $this->models_hais->excelHais($periode);
        } else {
            $data['data_rs'] = $this->models_hais->excelHais($periode, $this->input->post('filter_prov'));
        }

        $data['bulan'] = $this->input->post('filter_bulan');
        $data['tahun'] = $this->input->post('filter_tahun');

        $this->load->view('admin/dashboard_admin/header');
        $this->load->view('admin/dashboard_admin/sidebar');
        $this->load->view('admin/dashboard_admin/excel_data_operasi_hais', $data);
        $this->load->view('admin/dashboard_admin/footer');
    }
}
