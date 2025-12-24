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
