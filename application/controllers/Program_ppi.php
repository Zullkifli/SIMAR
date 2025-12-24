<?php

defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Helper\Sample;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Program_ppi extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$this->load->model('login_model');
		$this->load->model('model_form');
		$this->load->model('model_biodata');
		$this->load->model('models_admin');
		$this->load->model('models_program_ppi');
		$this->load->helper('date');
		$this->load->helper('string');
		$this->load->helper('captcha');
		$this->load->helper('url');
		date_default_timezone_set('Asia/Jakarta');
		
	}

	public function index() {
		if ($this->session->userdata("jenis") == "admin") {
			$this->load->view('admin/dashboard_admin/header');
			$this->load->view('admin/dashboard_admin/sidebar');
			$this->load->view('admin/dashboard_admin/program_ppi');
			$this->load->view('admin/dashboard_admin/footer');
		} else {
			$data['data_rs'] = array();

			// Create Token
			$authCurl = curl_init();
			curl_setopt_array($authCurl, array(
				CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/login',
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 30,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'POST',
				CURLOPT_POSTFIELDS => json_encode(array(
					"userName" => "kifly997@gmail.com",
					"password" => "nDTC8ycC"
				)),
				CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json'
				),
				CURLOPT_SSL_VERIFYHOST => true,
				CURLOPT_SSL_VERIFYPEER => true
			));
			
			$authResponse = curl_exec($authCurl);
			curl_close($authCurl);
			$decodeAuthResponse = json_decode($authResponse, true);
			
			if ($decodeAuthResponse['status'] == 1) {
				$token = $decodeAuthResponse['data']['access_token'];

				// Get Data
				$dataCurl = curl_init();
				curl_setopt_array($dataCurl, array(
					CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/rumahsakit/' . $this->session->userdata('kdrs'),
					CURLOPT_RETURNTRANSFER => true,
					CURLOPT_ENCODING => '',
					CURLOPT_MAXREDIRS => 10,
					CURLOPT_TIMEOUT => 0,
					CURLOPT_FOLLOWLOCATION => true,
					CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
					CURLOPT_CUSTOMREQUEST => 'GET',
					CURLOPT_HTTPHEADER => array(
						'Content-Type: application/json',
						'Authorization: Bearer '. $token
					),
				));
				
				$dataResponse = curl_exec($dataCurl);

				curl_close($dataCurl);

				$decodeDataResponse = json_decode($dataResponse, true);
				
				if ($decodeDataResponse['status'] == 1) {
					$data['data_rs'] = $decodeDataResponse['data'];
				}
			}

			$this->load->view('admin/dashboard_user/header');
			$this->load->view('admin/dashboard_user/sidebar');
			$this->load->view('admin/dashboard_user/program_ppi', $data);
			$this->load->view('admin/dashboard_user/footer');
		}
    }
}