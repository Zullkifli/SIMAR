<?php

defined('BASEPATH') OR exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Helper\Sample;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Ipcaf extends CI_Controller {
	public function __construct()
	{
		parent::__construct();
		$this->load->model('login_model');
		$this->load->model('model_form');
		$this->load->model('model_biodata');
		$this->load->model('models_admin');
		$this->load->model('Models_ipcaf');
		$this->load->helper('date');
		$this->load->helper('string');
		$this->load->helper('captcha');
		$this->load->helper('url');
		date_default_timezone_set('Asia/Jakarta');
		
	}

	public function index() {
        // print_r($this->session->userdata());
        if (empty($this->session->userdata("nip"))) {
            redirect('admin');
        }

		if ($this->session->userdata("jenis") == "admin") {
			$this->load->view('admin/dashboard_admin/header');
			$this->load->view('admin/dashboard_admin/sidebar');
			$this->load->view('admin/dashboard_admin/ipcaf');
			$this->load->view('admin/dashboard_admin/footer');
		} else {
			$data['profil_api'] = array();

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
					$data['profil_api'] = $decodeDataResponse['data'];
				}
			}

			$data['profil_db'] = $this->Models_ipcaf->getProfilIpcaf($this->session->userdata('nip'));
            $data['ipcaf'] = $this->Models_ipcaf->getIpcaf();
            $data['semester'] = $this->getSemester();
            $data['tahun'] = date('Y');
            $data['filter_opt'] = $this->Models_ipcaf->getDashboardFilterOption($this->session->userdata('nip'));
            
			$this->load->view('admin/dashboard_user/header');
			$this->load->view('admin/dashboard_user/sidebar');
			$this->load->view('admin/dashboard_user/ipcaf', $data);
			$this->load->view('admin/dashboard_user/footer');
		}
    }

    public function get_dashboard_data() {
        $data = array();
        // $tahun = 2024;
        // $semester = 1;
        $tahun = $this->input->post('filter_tahun');
        $semester = $this->input->post('filter_semester');

        $ipcaf = $this->Models_ipcaf->getIpcaf();

        foreach ($ipcaf as $i) {
            $row = array();

            $skor = $this->Models_ipcaf->getFinalSkor($this->session->userdata('nip'), $i->no_komponen, $tahun, $semester);
            // $skor = $this->Models_ipcaf->getFinalSkor(3201230, $i->no_komponen, $tahun, $semester);

            $row['ipcaf'] = $i->aspek_penilaian;
            $row['capaian'] = $skor->capaian_1 ? $skor->capaian_1 : 0;
            $row['persentase'] = $skor->persentase_1 ? $skor->persentase_1 : 0;

            array_push($data, $row);
        }

        // echo '<pre>';
        // print_r($data);
        // echo '</pre>';
        echo json_encode($data);
    }

	public function update_profil() {
        if (empty($this->session->userdata("nip"))) {
            redirect('admin');
        }

		$id = $this->input->post('id');

		$data = [
			'kode_rs'			=> $this->input->post('kode_rs'),
			'nama_rs'			=> $this->input->post('nama_rs'),
			'tipe_rs'			=> $this->input->post('tipe_rs'),
			'telepon'			=> $this->input->post('telepon'),
			'alamat_rs'			=> $this->input->post('alamat_rs'),
			'ketua_ppi_rs'		=> $this->input->post('ketua_ppi_rs'),
			'ipcn_rs'			=> $this->input->post('ipcn_rs'),
			'jumlah_ipcn'		=> $this->input->post('jumlah_ipcn'),
			'jumlah_bed'		=> $this->input->post('jumlah_bed'),
			'capaian_rasio'		=> $this->input->post('capaian_rasio')
		];

		if ($id) {
			$this->Models_ipcaf->update('profil_ipcaf_rs', 'id', $id, $data);
		} else {
			$this->Models_ipcaf->insert('profil_ipcaf_rs', $data);
		}
		redirect(base_url('ipcaf'));
	}

    public function program_ppi() {
        if (empty($this->session->userdata("nip"))) {
            redirect('admin');
        }

        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(1);
        $data['final_skor'] = $this->Models_ipcaf->getFinalSkor($this->session->userdata('nip'), 1, $yearNow, $semester);
		$data['tahun'] = $yearNow;
		$data['semester'] = $semester;

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/program_ppi', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function form_program_ppi() {
        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(1);
        $data['tahun'] = $yearNow;
		$data['semester'] = $semester;
        $data['state'] = 'create';

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_program_ppi', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function edit_program_ppi($periode) {
        $split_periode = str_split($periode);
        $semester = $split_periode[4];
        $tahun = substr($periode, 0, -1);
        
        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(1);
        $data['tahun'] = $tahun;
		$data['semester'] = $semester;
        $data['state'] = 'edit';

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_program_ppi', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function submit_program_ppi() {
        $state = $this->input->post('state');
        $semester = $this->input->post('semester');
        $yearNow = $this->input->post('tahun');
        $array_jawab1 = $this->input->post('jawab1');
        $array_komen1 = $this->input->post('komen1');
        $array_komponen = $this->input->post('komponen');
        $array_sub_komponen = $this->input->post('sub_komponen');
        
        $data = array();
        $final_skor_1 = 0.0;
        $user_id = $this->input->post('kode_faskes');

        if ($state == 'edit') {
            $where = array(
                'user_id' => $user_id,
                'semester' => $semester,
                'tahun' => $yearNow
            );

	        $this->Models_ipcaf->delete($where, 'ipcaf_skor');
        }
        
        for ($i = 0; $i < count($array_jawab1); $i++) {
            $row = array();

            $row['user_id'] = $user_id;
			$row['tahun'] = $yearNow;
			$row['semester'] = $semester;
            $row['ipcaf_komponen_id'] = $array_komponen[$i];
            $row['ipcaf_sub_komponen_id'] = $array_sub_komponen[$i];
            $row['ipcaf_komponen_skor_id_1'] = $array_jawab1[$i];
            $row['komentar_1'] = $array_komen1[$i];

            $this->Models_ipcaf->insert('ipcaf_skor', $row);
            array_push($data, $row);
        }

        foreach ($data as $d) {
            $komponen_skor_1 = $this->Models_ipcaf->getIpcafKomponenSkorById($d['ipcaf_komponen_skor_id_1']);
            $final_skor_1 += (float)$komponen_skor_1->skor;
        }

        $data_final = [
            'capaian_1' => $final_skor_1,
            'persentase_1' => $final_skor_1 / 100,
        ];

        if ($state == 'create') {
            $data_final['user_id'] = $user_id;
            $data_final['semester'] = $semester;
            $data_final['tahun'] = $yearNow;
            $data_final['ipcaf_id'] = 1;

            $this->Models_ipcaf->insert('ipcaf_skor_final', $data_final);
        } else {
            $where = array(
                'user_id' => $user_id,
                'ipcaf_id' => 1,
                'semester' => $semester,
                'tahun' => $yearNow
            );

            $this->Models_ipcaf->updateMultipleWhere($where, 'ipcaf_skor_final', $data_final);
        }

        redirect(base_url('ipcaf/program_ppi'));
    }

	public function pedoman_ppi() {
		if (empty($this->session->userdata("nip"))) {
            redirect('admin');
        }

        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(2);
        $data['final_skor'] = $this->Models_ipcaf->getFinalSkor($this->session->userdata('nip'), 2, $yearNow, $semester);
		$data['tahun'] = $yearNow;
		$data['semester'] = $semester;

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/pedoman_ppi', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

	public function form_pedoman_ppi() {
        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(2);
        $data['tahun'] = $yearNow;
		$data['semester'] = $semester;
        $data['state'] = 'create';

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_pedoman_ppi', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function edit_pedoman_ppi($periode) {
        $split_periode = str_split($periode);
        $semester = $split_periode[4];
        $tahun = substr($periode, 0, -1);
        
        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(2);
        $data['tahun'] = $tahun;
		$data['semester'] = $semester;
        $data['state'] = 'edit';

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_pedoman_ppi', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function submit_pedoman_ppi() {
        $state = $this->input->post('state');
        $semester = $this->input->post('semester');
        $yearNow = $this->input->post('tahun');
        $array_jawab1 = $this->input->post('jawab1');
        $array_komen1 = $this->input->post('komen1');
        $array_komponen = $this->input->post('komponen');
        $array_sub_komponen = $this->input->post('sub_komponen');
        
        $data = array();
        $final_skor_1 = 0.0;
        $user_id = $this->input->post('kode_faskes');

        if ($state == 'edit') {
            $where = array(
                'user_id' => $user_id,
                'semester' => $semester,
                'tahun' => $yearNow
            );

	        $this->Models_ipcaf->delete($where, 'ipcaf_skor');
        }
        
        for ($i = 0; $i < count($array_jawab1); $i++) {
            $row = array();

            $row['user_id'] = $user_id;
			$row['tahun'] = $yearNow;
			$row['semester'] = $semester;
            $row['ipcaf_komponen_id'] = $array_komponen[$i];
            $row['ipcaf_sub_komponen_id'] = $array_sub_komponen[$i];
            $row['ipcaf_komponen_skor_id_1'] = $array_jawab1[$i];
            $row['komentar_1'] = $array_komen1[$i];

            $this->Models_ipcaf->insert('ipcaf_skor', $row);
            array_push($data, $row);
        }

        foreach ($data as $d) {
            $komponen_skor_1 = $this->Models_ipcaf->getIpcafKomponenSkorById($d['ipcaf_komponen_skor_id_1']);
            $final_skor_1 += (float)$komponen_skor_1->skor;
        }

        $data_final = [
            'capaian_1' => $final_skor_1,
            'persentase_1' => $final_skor_1 / 100,
        ];

        if ($state == 'create') {
            $data_final['user_id'] = $user_id;
            $data_final['semester'] = $semester;
            $data_final['tahun'] = $yearNow;
            $data_final['ipcaf_id'] = 2;

            $this->Models_ipcaf->insert('ipcaf_skor_final', $data_final);
        } else {
            $where = array(
                'user_id' => $user_id,
                'ipcaf_id' => 2,
                'semester' => $semester,
                'tahun' => $yearNow
            );

            $this->Models_ipcaf->updateMultipleWhere($where, 'ipcaf_skor_final', $data_final);
        }

        redirect(base_url('ipcaf/pedoman_ppi'));
    }

	public function diklat() {
		if (empty($this->session->userdata("nip"))) {
            redirect('admin');
        }

        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(3);
        $data['final_skor'] = $this->Models_ipcaf->getFinalSkor($this->session->userdata('nip'), 3, $yearNow, $semester);
		$data['tahun'] = $yearNow;
		$data['semester'] = $semester;

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/diklat', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

	public function form_diklat() {
        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(3);
        $data['tahun'] = $yearNow;
		$data['semester'] = $semester;
        $data['state'] = 'create';

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_diklat', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function edit_diklat($periode) {
        $split_periode = str_split($periode);
        $semester = $split_periode[4];
        $tahun = substr($periode, 0, -1);
        
        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(3);
        $data['tahun'] = $tahun;
		$data['semester'] = $semester;
        $data['state'] = 'edit';

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_diklat', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function submit_diklat() {        
        $state = $this->input->post('state');
        $semester = $this->input->post('semester');
        $yearNow = $this->input->post('tahun');
        $array_jawab1 = $this->input->post('jawab1');
        $array_komen1 = $this->input->post('komen1');
        $array_komponen = $this->input->post('komponen');
        $array_sub_komponen = $this->input->post('sub_komponen');
        
        $data = array();
        $final_skor_1 = 0.0;
        $user_id = $this->input->post('kode_faskes');

        if ($state == 'edit') {
            $where = array(
                'user_id' => $user_id,
                'semester' => $semester,
                'tahun' => $yearNow
            );

	        $this->Models_ipcaf->delete($where, 'ipcaf_skor');
        }
        
        for ($i = 0; $i < count($array_jawab1); $i++) {
            $row = array();

            $row['user_id'] = $user_id;
			$row['tahun'] = $yearNow;
			$row['semester'] = $semester;
            $row['ipcaf_komponen_id'] = $array_komponen[$i];
            $row['ipcaf_sub_komponen_id'] = $array_sub_komponen[$i];
            $row['ipcaf_komponen_skor_id_1'] = $array_jawab1[$i];
            $row['komentar_1'] = $array_komen1[$i];

            $this->Models_ipcaf->insert('ipcaf_skor', $row);
            array_push($data, $row);
        }

        foreach ($data as $d) {
            $komponen_skor_1 = $this->Models_ipcaf->getIpcafKomponenSkorById($d['ipcaf_komponen_skor_id_1']);
            $final_skor_1 += (float)$komponen_skor_1->skor;
        }

        $data_final = [
            'capaian_1' => $final_skor_1,
            'persentase_1' => $final_skor_1 / 100,
        ];

        if ($state == 'create') {
            $data_final['user_id'] = $user_id;
            $data_final['semester'] = $semester;
            $data_final['tahun'] = $yearNow;
            $data_final['ipcaf_id'] = 3;

            $this->Models_ipcaf->insert('ipcaf_skor_final', $data_final);
        } else {
            $where = array(
                'user_id' => $user_id,
                'ipcaf_id' => 3,
                'semester' => $semester,
                'tahun' => $yearNow
            );

            $this->Models_ipcaf->updateMultipleWhere($where, 'ipcaf_skor_final', $data_final);
        }

        redirect(base_url('ipcaf/diklat'));
    }

	public function surveilans_hais() {
		if (empty($this->session->userdata("nip"))) {
            redirect('admin');
        }

        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(4);
        $data['final_skor'] = $this->Models_ipcaf->getFinalSkor($this->session->userdata('nip'), 4, $yearNow, $semester);
		$data['tahun'] = $yearNow;
		$data['semester'] = $semester;

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/surveilans_hais', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

	public function form_surveilans_hais() {
        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['tahun'] = $yearNow;
		$data['semester'] = $semester;
        $data['state'] = 'create';
        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(4);

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_surveilans_hais', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function edit_surveilans_hais($periode) {
        $split_periode = str_split($periode);
        $semester = $split_periode[4];
        $tahun = substr($periode, 0, -1);
        
        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(4);
        $data['tahun'] = $tahun;
		$data['semester'] = $semester;
        $data['state'] = 'edit';

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_surveilans_hais', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function submit_surveilans_hais() {        
        $state = $this->input->post('state');
        $semester = $this->input->post('semester');
        $yearNow = $this->input->post('tahun');
        $array_jawab1 = $this->input->post('jawab1');
        $array_komen1 = $this->input->post('komen1');
        $array_komponen = $this->input->post('komponen');
        $array_sub_komponen = $this->input->post('sub_komponen');
        
        $data = array();
        $final_skor_1 = 0.0;
        $user_id = $this->input->post('kode_faskes');

        if ($state == 'edit') {
            $where = array(
                'user_id' => $user_id,
                'semester' => $semester,
                'tahun' => $yearNow
            );

	        $this->Models_ipcaf->delete($where, 'ipcaf_skor');
        }
        
        for ($i = 0; $i < count($array_jawab1); $i++) {
            $row = array();

            $row['user_id'] = $user_id;
			$row['tahun'] = $yearNow;
			$row['semester'] = $semester;
            $row['ipcaf_komponen_id'] = $array_komponen[$i];
            $row['ipcaf_sub_komponen_id'] = $array_sub_komponen[$i];
            $row['ipcaf_komponen_skor_id_1'] = $array_jawab1[$i];
            $row['komentar_1'] = $array_komen1[$i];

            $this->Models_ipcaf->insert('ipcaf_skor', $row);
            array_push($data, $row);
        }

        foreach ($data as $d) {
            $komponen_skor_1 = $this->Models_ipcaf->getIpcafKomponenSkorById($d['ipcaf_komponen_skor_id_1']);
            $final_skor_1 += (float)$komponen_skor_1->skor;
        }

        $data_final = [
            'capaian_1' => $final_skor_1,
            'persentase_1' => $final_skor_1 / 100,
        ];

        if ($state == 'create') {
            $data_final['user_id'] = $user_id;
            $data_final['semester'] = $semester;
            $data_final['tahun'] = $yearNow;
            $data_final['ipcaf_id'] = 4;

            $this->Models_ipcaf->insert('ipcaf_skor_final', $data_final);
        } else {
            $where = array(
                'user_id' => $user_id,
                'ipcaf_id' => 4,
                'semester' => $semester,
                'tahun' => $yearNow
            );

            $this->Models_ipcaf->updateMultipleWhere($where, 'ipcaf_skor_final', $data_final);
        }

        redirect(base_url('ipcaf/surveilans_hais'));
    }

	public function strategi_multimodal() {
		if (empty($this->session->userdata("nip"))) {
            redirect('admin');
        }

        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(5);
        $data['final_skor'] = $this->Models_ipcaf->getFinalSkor($this->session->userdata('nip'), 5, $yearNow, $semester);
		$data['tahun'] = $yearNow;
		$data['semester'] = $semester;

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/strategi_multimodal', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

	public function form_strategi_multimodal() {
        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['tahun'] = $yearNow;
		$data['semester'] = $semester;
        $data['state'] = 'create';
        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(5);

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_strategi_multimodal', $data);
        $this->load->view('admin/dashboard_user/footer');
    }
    
    public function edit_strategi_multimodal($periode) {
        $split_periode = str_split($periode);
        $semester = $split_periode[4];
        $tahun = substr($periode, 0, -1);
        
        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(5);
        $data['tahun'] = $tahun;
		$data['semester'] = $semester;
        $data['state'] = 'edit';

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_strategi_multimodal', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function submit_strategi_multimodal() {        
        $state = $this->input->post('state');
        $semester = $this->input->post('semester');
        $yearNow = $this->input->post('tahun');
        $array_jawab1 = $this->input->post('jawab1');
        $array_komen1 = $this->input->post('komen1');
        $array_komponen = $this->input->post('komponen');
        $array_sub_komponen = $this->input->post('sub_komponen');
        
        $data = array();
        $final_skor_1 = 0.0;
        $user_id = $this->input->post('kode_faskes');

        if ($state == 'edit') {
            $where = array(
                'user_id' => $user_id,
                'semester' => $semester,
                'tahun' => $yearNow
            );

	        $this->Models_ipcaf->delete($where, 'ipcaf_skor');
        }
        
        for ($i = 0; $i < count($array_jawab1); $i++) {
            $row = array();

            $row['user_id'] = $user_id;
			$row['tahun'] = $yearNow;
			$row['semester'] = $semester;
            $row['ipcaf_komponen_id'] = $array_komponen[$i];
            $row['ipcaf_sub_komponen_id'] = $array_sub_komponen[$i];
            $row['ipcaf_komponen_skor_id_1'] = $array_jawab1[$i];
            $row['komentar_1'] = $array_komen1[$i];

            $this->Models_ipcaf->insert('ipcaf_skor', $row);
            array_push($data, $row);
        }

        foreach ($data as $d) {
            $komponen_skor_1 = $this->Models_ipcaf->getIpcafKomponenSkorById($d['ipcaf_komponen_skor_id_1']);
            $final_skor_1 += (float)$komponen_skor_1->skor;
        }

        $data_final = [
            'capaian_1' => $final_skor_1,
            'persentase_1' => $final_skor_1 / 100,
        ];

        if ($state == 'create') {
            $data_final['user_id'] = $user_id;
            $data_final['semester'] = $semester;
            $data_final['tahun'] = $yearNow;
            $data_final['ipcaf_id'] = 5;

            $this->Models_ipcaf->insert('ipcaf_skor_final', $data_final);
        } else {
            $where = array(
                'user_id' => $user_id,
                'ipcaf_id' => 5,
                'semester' => $semester,
                'tahun' => $yearNow
            );

            $this->Models_ipcaf->updateMultipleWhere($where, 'ipcaf_skor_final', $data_final);
        }

        redirect(base_url('ipcaf/strategi_multimodal'));
    }

	public function monev_dan_feedback() {
		if (empty($this->session->userdata("nip"))) {
            redirect('admin');
        }

        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(6);
        $data['final_skor'] = $this->Models_ipcaf->getFinalSkor($this->session->userdata('nip'), 6, $yearNow, $semester);
		$data['tahun'] = $yearNow;
		$data['semester'] = $semester;

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/monev_dan_feedback', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

	public function form_monev_dan_feedback() {
        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['tahun'] = $yearNow;
		$data['semester'] = $semester;
        $data['state'] = 'create';
        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(6);

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_monev_dan_feedback', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function edit_monev_dan_feedback($periode) {
        $split_periode = str_split($periode);
        $semester = $split_periode[4];
        $tahun = substr($periode, 0, -1);
        
        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(6);
        $data['tahun'] = $tahun;
		$data['semester'] = $semester;
        $data['state'] = 'edit';

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_monev_dan_feedback', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function submit_monev_dan_feedback() {        
        $state = $this->input->post('state');
        $semester = $this->input->post('semester');
        $yearNow = $this->input->post('tahun');
        $array_jawab1 = $this->input->post('jawab1');
        $array_komen1 = $this->input->post('komen1');
        $array_komponen = $this->input->post('komponen');
        $array_sub_komponen = $this->input->post('sub_komponen');
        
        $data = array();
        $final_skor_1 = 0.0;
        $user_id = $this->input->post('kode_faskes');

        if ($state == 'edit') {
            $where = array(
                'user_id' => $user_id,
                'semester' => $semester,
                'tahun' => $yearNow
            );

	        $this->Models_ipcaf->delete($where, 'ipcaf_skor');
        }
        
        for ($i = 0; $i < count($array_jawab1); $i++) {
            $row = array();

            $row['user_id'] = $user_id;
			$row['tahun'] = $yearNow;
			$row['semester'] = $semester;
            $row['ipcaf_komponen_id'] = $array_komponen[$i];
            $row['ipcaf_sub_komponen_id'] = $array_sub_komponen[$i];
            $row['ipcaf_komponen_skor_id_1'] = $array_jawab1[$i];
            $row['komentar_1'] = $array_komen1[$i];

            $this->Models_ipcaf->insert('ipcaf_skor', $row);
            array_push($data, $row);
        }

        foreach ($data as $d) {
            $komponen_skor_1 = $this->Models_ipcaf->getIpcafKomponenSkorById($d['ipcaf_komponen_skor_id_1']);
            $final_skor_1 += (float)$komponen_skor_1->skor;
        }

        $data_final = [
            'capaian_1' => $final_skor_1,
            'persentase_1' => $final_skor_1 / 100,
        ];

        if ($state == 'create') {
            $data_final['user_id'] = $user_id;
            $data_final['semester'] = $semester;
            $data_final['tahun'] = $yearNow;
            $data_final['ipcaf_id'] = 6;

            $this->Models_ipcaf->insert('ipcaf_skor_final', $data_final);
        } else {
            $where = array(
                'user_id' => $user_id,
                'ipcaf_id' => 6,
                'semester' => $semester,
                'tahun' => $yearNow
            );

            $this->Models_ipcaf->updateMultipleWhere($where, 'ipcaf_skor_final', $data_final);
        }

        redirect(base_url('ipcaf/monev_dan_feedback'));
    }

	public function wkh() {
		if (empty($this->session->userdata("nip"))) {
            redirect('admin');
        }

        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(7);
        $data['final_skor'] = $this->Models_ipcaf->getFinalSkor($this->session->userdata('nip'), 7, $yearNow, $semester);
		$data['tahun'] = $yearNow;
		$data['semester'] = $semester;

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/wkh', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

	public function form_wkh() {
        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['tahun'] = $yearNow;
		$data['semester'] = $semester;
        $data['state'] = 'create';
        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(7);

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_wkh', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function edit_wkh($periode) {
        $split_periode = str_split($periode);
        $semester = $split_periode[4];
        $tahun = substr($periode, 0, -1);
        
        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(7);
        $data['tahun'] = $tahun;
		$data['semester'] = $semester;
        $data['state'] = 'edit';

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_wkh', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function submit_wkh() {        
        $state = $this->input->post('state');
        $semester = $this->input->post('semester');
        $yearNow = $this->input->post('tahun');
        $array_jawab1 = $this->input->post('jawab1');
        $array_komen1 = $this->input->post('komen1');
        $array_komponen = $this->input->post('komponen');
        $array_sub_komponen = $this->input->post('sub_komponen');
        
        $data = array();
        $final_skor_1 = 0.0;
        $user_id = $this->input->post('kode_faskes');

        if ($state == 'edit') {
            $where = array(
                'user_id' => $user_id,
                'semester' => $semester,
                'tahun' => $yearNow
            );

	        $this->Models_ipcaf->delete($where, 'ipcaf_skor');
        }
        
        for ($i = 0; $i < count($array_jawab1); $i++) {
            $row = array();

            $row['user_id'] = $user_id;
			$row['tahun'] = $yearNow;
			$row['semester'] = $semester;
            $row['ipcaf_komponen_id'] = $array_komponen[$i];
            $row['ipcaf_sub_komponen_id'] = $array_sub_komponen[$i];
            $row['ipcaf_komponen_skor_id_1'] = $array_jawab1[$i];
            $row['komentar_1'] = $array_komen1[$i];

            $this->Models_ipcaf->insert('ipcaf_skor', $row);
            array_push($data, $row);
        }

        foreach ($data as $d) {
            $komponen_skor_1 = $this->Models_ipcaf->getIpcafKomponenSkorById($d['ipcaf_komponen_skor_id_1']);
            $final_skor_1 += (float)$komponen_skor_1->skor;
        }

        $data_final = [
            'capaian_1' => $final_skor_1,
            'persentase_1' => $final_skor_1 / 100,
        ];

        if ($state == 'create') {
            $data_final['user_id'] = $user_id;
            $data_final['semester'] = $semester;
            $data_final['tahun'] = $yearNow;
            $data_final['ipcaf_id'] = 7;

            $this->Models_ipcaf->insert('ipcaf_skor_final', $data_final);
        } else {
            $where = array(
                'user_id' => $user_id,
                'ipcaf_id' => 7,
                'semester' => $semester,
                'tahun' => $yearNow
            );

            $this->Models_ipcaf->updateMultipleWhere($where, 'ipcaf_skor_final', $data_final);
        }

        redirect(base_url('ipcaf/wkh'));
    }

	public function lingkungan() {
		if (empty($this->session->userdata("nip"))) {
            redirect('admin');
        }

        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(8);
        $data['final_skor'] = $this->Models_ipcaf->getFinalSkor($this->session->userdata('nip'), 8, $yearNow, $semester);
		$data['tahun'] = $yearNow;
		$data['semester'] = $semester;

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/lingkungan', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

	public function form_lingkungan() {
        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');
        $semester = $this->getSemester();

        $data['tahun'] = $yearNow;
		$data['semester'] = $semester;
        $data['state'] = 'create';
        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(8);

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_lingkungan', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function edit_lingkungan($periode) {
        $split_periode = str_split($periode);
        $semester = $split_periode[4];
        $tahun = substr($periode, 0, -1);
        
        $data['komponen'] = $this->Models_ipcaf->getIpcafKomponen(8);
        $data['tahun'] = $tahun;
		$data['semester'] = $semester;
        $data['state'] = 'edit';

        $this->load->view('admin/dashboard_user/header');
        $this->load->view('admin/dashboard_user/sidebar');
        $this->load->view('admin/dashboard_user/form_lingkungan', $data);
        $this->load->view('admin/dashboard_user/footer');
    }

    public function submit_lingkungan() {        
        $state = $this->input->post('state');
        $semester = $this->input->post('semester');
        $yearNow = $this->input->post('tahun');
        $array_jawab1 = $this->input->post('jawab1');
        $array_komen1 = $this->input->post('komen1');
        $array_komponen = $this->input->post('komponen');
        $array_sub_komponen = $this->input->post('sub_komponen');
        
        $data = array();
        $final_skor_1 = 0.0;
        $user_id = $this->input->post('kode_faskes');

        if ($state == 'edit') {
            $where = array(
                'user_id' => $user_id,
                'semester' => $semester,
                'tahun' => $yearNow
            );

	        $this->Models_ipcaf->delete($where, 'ipcaf_skor');
        }
        
        for ($i = 0; $i < count($array_jawab1); $i++) {
            $row = array();

            $row['user_id'] = $user_id;
			$row['tahun'] = $yearNow;
			$row['semester'] = $semester;
            $row['ipcaf_komponen_id'] = $array_komponen[$i];
            $row['ipcaf_sub_komponen_id'] = $array_sub_komponen[$i];
            $row['ipcaf_komponen_skor_id_1'] = $array_jawab1[$i];
            $row['komentar_1'] = $array_komen1[$i];

            $this->Models_ipcaf->insert('ipcaf_skor', $row);
            array_push($data, $row);
        }

        foreach ($data as $d) {
            $komponen_skor_1 = $this->Models_ipcaf->getIpcafKomponenSkorById($d['ipcaf_komponen_skor_id_1']);
            $final_skor_1 += (float)$komponen_skor_1->skor;
        }

        $data_final = [
            'capaian_1' => $final_skor_1,
            'persentase_1' => $final_skor_1 / 100,
        ];

        if ($state == 'create') {
            $data_final['user_id'] = $user_id;
            $data_final['semester'] = $semester;
            $data_final['tahun'] = $yearNow;
            $data_final['ipcaf_id'] = 8;

            $this->Models_ipcaf->insert('ipcaf_skor_final', $data_final);
        } else {
            $where = array(
                'user_id' => $user_id,
                'ipcaf_id' => 8,
                'semester' => $semester,
                'tahun' => $yearNow
            );

            $this->Models_ipcaf->updateMultipleWhere($where, 'ipcaf_skor_final', $data_final);
        }

        redirect(base_url('ipcaf/lingkungan'));
    }

    private function getSemester() {
        $currentDate = new DateTime();
        $yearNow = $currentDate->format('Y');

        $startSem1 = new DateTime("$yearNow-01-21");
        $endSem1 = new DateTime("$yearNow-07-20");
        $startSem2 = new DateTime("$yearNow-07-21");
        $endSem2 = new DateTime("$yearNow-01-20");
        $endSem2->modify("+1 year");

        if ($currentDate >= $startSem1 && $currentDate <= $endSem1) {
            $semester = 1;
        } else if ($currentDate >= $startSem2 && $currentDate <= $endSem2) {
            $semester = 2;
        }

        return $semester;
    }
}