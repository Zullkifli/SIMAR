<?php

defined('BASEPATH') or exit('No direct script access allowed');

use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Helper\Sample;
use PhpOffice\PhpSpreadsheet\IOFactory;

class Admin extends CI_Controller
{
	public function __construct()
	{
		parent::__construct();
		$this->load->model('login_model');
		$this->load->model('model_form');
		//var_dump("a");

		$this->load->model('model_ajax_bulanan_admin', 'ajax_rekap_bulanan');
		$this->load->model('model_ajax_triwulan_admin', 'ajax_rekap_triwulan');
		$this->load->model('model_ajax_semester_admin', 'ajax_rekap_semester');
		$this->load->model('model_ajax_tahunan_admin', 'ajax_rekap_tahunan');
		$this->load->model('model_bulanan_admin');
		$this->load->model('model_bulanan_user');
		$this->load->model('model_tahunan_admin');
		$this->load->model('model_triwulan');
		$this->load->model('model_triwulan_user');
		$this->load->model('model_tahunan_user');
		$this->load->model('model_grafik_user');
		$this->load->model('model_triwulan_user');
		$this->load->model('model_semester_admin');
		$this->load->model('model_semester_user');
		$this->load->model('model_biodata');
		$this->load->model('models_admin');
		$this->load->model('models_hais');
		$this->load->model('models_ipcaf');
		$this->load->helper('date');
		$this->load->helper('string');
		$this->load->helper('captcha');
		$this->load->helper('url');
		date_default_timezone_set('Asia/Jakarta');
	}

	public function index()
	{

		if (!empty($this->session->userdata("nip"))) {
			if ($this->session->userdata("jenis") == "admin") {
				redirect("admin/dashboard_admin");
			} elseif ($this->session->userdata("jenis") == "dinkes prov") {
				redirect("admin/dashboard_admin");
			} elseif ($this->session->userdata("jenis") == "dinkes kab") {
				redirect("admin/dashboard_admin");
			} elseif ($this->session->userdata("jenis") == "admin_hais") {
				redirect("hais");
			} else {
				redirect("admin/dashboard_user");
			}
		}

		$options = array(
			'img_path'      => './captcha/img/',
			'img_url'       => base_url() . 'captcha/img',
			'font_path'     => './captcha/fonts/Moms_typewriter.ttf',
			'img_width'     => '160',
			'img_height'    => 40,
			'expiration'    => 7200,
			'word_length'   => 5,
			'font_size'     => 50,
			'img_id'        => 'Imageid',
			'pool'          => 'abcdefghijklmnopqrstuvwxyzABCDEFGHIJKLMNOPQRSTUVWXYZ',

			'colors'        => array(
				'background' => array(255, 255, 255),
				'border' => array(255, 255, 255),
				'text' => array(0, 0, 0),
				'grid' => array(255, 40, 40)
			)
		);

		$captcha = create_captcha($options);
		$this->session->set_userdata('captchaword', $captcha['word']);
		$data['captcha'] = $captcha['image'];

		$data['title'] = 'Indikator Nasional Mutu';
		$this->load->view('admin/header', $data);
		$this->load->view('admin/login', $data);
		$this->load->view('include/footer');
	}

	public function login()
	{
		if (empty($this->session->userdata("nip"))) {
			$datas = $this->input->post();

			if (!empty($datas)) {
				// if ($this->input->post('captcha') == $this->session->userdata('captchaword')) {
				$data = $this->login_model->login($datas['uname']);

				if (!empty($data)) {
					$cekpwd = $data[0]['ubah_pwd_inm'];
					$kondisi = "";

					if ($cekpwd == 'T') {
						$secretKey = "mutuyankes";
						$pwd_peppered = hash_hmac("sha256", $datas['pwd'], $secretKey);

						$kondisi = password_verify($pwd_peppered, $data[0]['password']) ? "OK" : "NOT";
					} else {
						$kondisi = md5($datas['pwd']) == $data[0]['password'] ? "OK" : "NOT";
					}

					if ($kondisi == "OK") {
						$start = time();

						if ($data[0]['ubah_pwd_inm'] == 'F') {
							$this->session->set_flashdata('pesan', 'pwd');
							redirect('admin');
						} else {
							$data_session = array(
								'nip' => $data[0]['nip'],
								'nama' => $data[0]['nama_lengkap'],
								'user' => $data[0]['username'],
								'kdrs' => $data[0]['kode_rs'],
								'jenis' => $data[0]['jenis'],
								'admin' => $data[0]['admin']
							);
							//var_dump($data_session);

							$this->session->set_userdata($data_session);

							if ($this->session->userdata("jenis") == "admin") {
								redirect("admin/dashboard_admin");
							} elseif ($this->session->userdata("jenis") == "admin_hais") {
								redirect("hais");
							} elseif ($this->session->userdata("jenis") == "dinkes prov") {
								redirect("admin/dashboard_admin");
							} elseif ($this->session->userdata("jenis") == "dinkes kab") {
								redirect("admin/dashboard_admin");
							} else {
								redirect("admin/dashboard_user");
							}
						}
					} else {
						$this->session->set_flashdata('pesan', 'gagal');
						redirect('admin');
					}
				} else {
					$this->session->set_flashdata('pesan', 'gagal');
					redirect('admin');
				}
				// } else {
				// 	$this->session->set_flashdata('pesan', 'errcaptcha');
				// 	redirect('admin');	
				// }
			} else {
				$this->session->set_flashdata('pesan', 'gagal');
				redirect('admin');
			}
		}
	}

	public function logout()
	{
		if (!empty($this->session->userdata("nip"))) {
			$this->session->unset_userdata("nip");
			redirect('admin');
		} else {
			redirect('admin');
		}
	}

	public function dashboard_user()
	{
		$data['biodata'] = $this->model_biodata->getBiodata();
		$data['data_rs'] = array();
		//Load library pagination
		$this->load->library('pagination');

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

		$authCurlInfo  = curl_getinfo($authCurl);
		$authResponse = curl_exec($authCurl);
		// echo '<pre>';
		// print_r($authCurlInfo);
		// echo '</pre>';
		curl_close($authCurl);
		// exit;
		$decodeAuthResponse = json_decode($authResponse, true);

		if ($decodeAuthResponse['status'] == 1) {
			$token = $decodeAuthResponse['data']['access_token'];

			// Get Data
			$dataCurl = curl_init();
			curl_setopt_array($dataCurl, array(
				CURLOPT_URL => 'https://api-yankes.kemkes.go.id/faskes/rumahsakit/' . str_replace(" ", "", $this->session->userdata('kdrs')),
				CURLOPT_RETURNTRANSFER => true,
				CURLOPT_ENCODING => '',
				CURLOPT_MAXREDIRS => 10,
				CURLOPT_TIMEOUT => 0,
				CURLOPT_FOLLOWLOCATION => true,
				CURLOPT_HTTP_VERSION => CURL_HTTP_VERSION_1_1,
				CURLOPT_CUSTOMREQUEST => 'GET',
				CURLOPT_HTTPHEADER => array(
					'Content-Type: application/json',
					'Authorization: Bearer ' . $token
				),
			));

			$dataResponse = curl_exec($dataCurl);

			curl_close($dataCurl);

			$decodeDataResponse = json_decode($dataResponse, true);

			if ($decodeDataResponse['status'] == 1) {
				$data['data_rs'] = $decodeDataResponse['data'];
			}
		}

		//config pagination
		$config['base_url'] = base_url('admin/dashboard_user/index');

		//initialize pagination
		$this->pagination->initialize($config);

		$this->load->view('admin/dashboard_user/header');
		$this->load->view('admin/dashboard_user/sidebar');
		$this->load->view('admin/dashboard_user/biodata', $data);
		$this->load->view('admin/dashboard_user/footer');
	}

	public function dashboard_admin()
	{
		$data['bulan'] = date("n");
		$data['tahun'] = date("Y");
		$data['databulan'] = $this->db->query("SELECT * FROM bulan order by id")->result_array();
		$data['datatahun'] = $this->db->query("SELECT * FROM tahun")->result_array();

		$this->load->library('pagination');

		//config pagination
		$config['base_url'] = base_url('admin/dashboard_admin/index');
		//initialize pagination
		$this->pagination->initialize($config);
		$this->load->view('admin/dashboard_admin/header');
		$this->load->view('admin/dashboard_admin/sidebar');
		$this->load->view('admin/dashboard_admin/rekapbulanan', $data);
		$this->load->view('admin/dashboard_admin/footer');
	}

	public function ajax_rekap_bulanan()
	{
		$datas = $this->ajax_rekap_bulanan->get_datatables();

		$data = array();
		$no = $_POST['start'];
		$str_bulan = array("Bulan", "Januari", "Februari", "Maret", "April", "Mei", "Juni", "Juli", "Agustus", "September", "Oktober", "November", "Desember");

		foreach ($datas as $dt) {
			$no++;
			$row = array();

			if ($dt->data_kelas == 1) {
				$kelas = 'A';
			} else if ($dt->data_kelas == 2) {
				$kelas = 'B';
			} else if ($dt->data_kelas == 3) {
				$kelas = 'C';
			} else if ($dt->data_kelas == 4) {
				$kelas = 'D';
			} else if ($dt->data_kelas == 5) {
				$kelas = 'D Pratama';
			} else if ($dt->data_kelas == 6) {
				$kelas = 'Belum Ditetapkan';
			}

			$row[] = $no;
			$row[] = $dt->rekap_koders;
			$row[] = $dt->data_NAMARS;
			$row[] = $dt->tgl_kirim != null ? date('j M Y H:i', strtotime($dt->tgl_kirim)) : '-';
			$row[] = $dt->data_ALAMATRS;
			$row[] = $dt->data_KABUPATENRS;
			$row[] = $dt->data_propinsi;
			$row[] = $kelas;
			$row[] = $dt->data_jenis;
			$row[] = $dt->data_penyelenggara;
			$row[] = $dt->data_telepon;
			$row[] = $str_bulan[$dt->data_bulan];
			$row[] = $dt->data_tahun;
			// KKT
			$row[] = $dt->num_kkt;
			$row[] = $dt->denum_kkt;
			$row[] = $dt->capaian_kkt;
			$row[] = $dt->analisis_kkt;
			$row[] = $dt->rtl_kkt;
			// KPAPD
			$row[] = $dt->num_kpapd;
			$row[] = $dt->denum_kpapd;
			$row[] = $dt->capaian_kpapd;
			$row[] = $dt->analisis_kpapd;
			$row[] = $dt->rtl_kpapd;
			// KIP
			$row[] = $dt->num_kip;
			$row[] = $dt->denum_kip;
			$row[] = $dt->capaian_kip;
			$row[] = $dt->analisis_kip;
			$row[] = $dt->rtl_kip;
			// WTSSE
			$row[] = $dt->num_wtsse;
			$row[] = $dt->denum_wtsse;
			$row[] = $dt->capaian_wtsse;
			$row[] = $dt->analisis_wtsse;
			$row[] = $dt->rtl_wtsse;
			// WTRJ
			$row[] = $dt->num_wtrj;
			$row[] = $dt->denum_wtrj;
			$row[] = $dt->capaian_wtrj;
			$row[] = $dt->analisis_wtrj;
			$row[] = $dt->rtl_wtrj;
			// POE
			$row[] = $dt->num_poe;
			$row[] = $dt->denum_poe;
			$row[] = $dt->capaian_poe;
			$row[] = $dt->analisis_poe;
			$row[] = $dt->rtl_poe;
			// KWVT
			$row[] = $dt->num_kwv;
			$row[] = $dt->denum_kwv;
			$row[] = $dt->capaian_kwv;
			$row[] = $dt->analisis_kwv;
			$row[] = $dt->rtl_kwv;
			// PHKL
			$row[] = $dt->num_phkl;
			$row[] = $dt->denum_phkl;
			$row[] = $dt->capaian_phkl;
			$row[] = $dt->analisis_phkl;
			$row[] = $dt->rtl_phkl;
			// KPFN
			$row[] = $dt->num_kpfn_kpf;
			$row[] = $dt->denum_kpfn_kpf;
			$row[] = $dt->capaian_kpfn_kpf;
			$row[] = $dt->analisis_kpfn_kpf;
			$row[] = $dt->rtl_kpfn_kpf;
			// KTCP
			$row[] = $dt->num_ktcp;
			$row[] = $dt->denum_ktcp;
			$row[] = $dt->capaian_ktcp;
			$row[] = $dt->analisis_ktcp;
			$row[] = $dt->rtl_ktcp;
			// KUPRPJ
			$row[] = $dt->num_kupr;
			$row[] = $dt->denum_kupr;
			$row[] = $dt->capaian_kupr;
			$row[] = $dt->analisis_kupr;
			$row[] = $dt->rtl_kupr;
			// KWTTK
			$row[] = $dt->num_kwt;
			$row[] = $dt->denum_kwt;
			$row[] = $dt->capaian_kwt;
			$row[] = $dt->analisis_kwt;
			$row[] = $dt->rtl_kwt;
			// KP
			$row[] = $dt->capaian_kpk;
			$row[] = $dt->analisis_kpk;
			$row[] = $dt->rtl_kpk;

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->ajax_rekap_bulanan->count_all(),
			"recordsFiltered" => $this->ajax_rekap_bulanan->count_filtered(),
			"data" => $data
		);

		echo json_encode($output);
	}

	public function nilai($id = null)
	{
		$data['databulan'] = $this->db->query("SELECT * FROM bulan order by id")->result_array();
		$data['datatahun'] = $this->db->query("SELECT * FROM tahun")->result_array();
		$data['monthNow'] = date("n");
		$data['yearNow'] = date("Y");

		$terkirim = $this->model_form->simpanform();

		if ($id != null) {
			$idBaru = strpos($id, '%20') !== FALSE ? str_replace('%20', ' ', $id) : $id;

			$data['rekapbulananuser'] = $this->model_bulanan_user->editform($idBaru);
		} else {
			$data['rekapbulananuser'] = array();
			$this->session->set_flashdata('pesan', 'disimpan');
		}

		$this->load->view('admin/dashboard_user/header');
		$this->load->view('admin/dashboard_user/sidebar');
		$this->load->view('admin/dashboard_user/nilai', $data);
		$this->load->view('admin/dashboard_user/footer');

		if (isset($_POST['buatdata'])) {
			$this->model_bulanan_user->hapus_rekapan();
			redirect('admin/rekap_bulanan_user');
		}
	}

	public function simpan_data()
	{
		//aturan validasi form
		// $this->form_validation->set_rules('numerator-kkt', 'must be','required|numeric');
		// $this->form_validation->set_rules('denumerator-kkt', 'must be','required|numeric');
		// $this->form_validation->set_rules('capaian-kkt', 'must be','required|numeric');
		// $this->form_validation->set_rules('analisis-kkt', 'must be','required|text');
		// $this->form_validation->set_rules('rtl-kkt', 'must be','required|text');
		// $this->form_validation->set_rules('numerator-kpad', 'must be','required|numeric');
		// $this->form_validation->set_rules('denumerator-kpad', 'must be','required|numeric');
		// $this->form_validation->set_rules('capaian-kpad', 'must be','required|numeric');
		// $this->form_validation->set_rules('analisis-kpad', 'must be','required|text');
		// $this->form_validation->set_rules('rtl-kpad', 'must be','required|text');
		// $this->form_validation->set_rules('numerator-kip', 'must be','required|numeric');
		// $this->form_validation->set_rules('denumerator-kip', 'must be','required|numeric');
		// $this->form_validation->set_rules('capaian-kip', 'must be','required|numeric');
		// $this->form_validation->set_rules('analisis-kip', 'must be','required|text');
		// $this->form_validation->set_rules('rtl-kip', 'must be','required|text');
		// $this->form_validation->set_rules('numerator-wtsse', 'must be','required|numeric');
		// $this->form_validation->set_rules('denumerator-wtsee', 'must be','required|numeric');
		// $this->form_validation->set_rules('capaian-wtsee', 'must be','required|numeric');
		// $this->form_validation->set_rules('analisis-wtsee', 'must be','required|text');
		// $this->form_validation->set_rules('rtl-wtsee', 'must be','required|text');
		// $this->form_validation->set_rules('numerator-wtrj', 'must be','required|numeric');
		// $this->form_validation->set_rules('denumerator-wtrj', 'must be','required|numeric');
		// $this->form_validation->set_rules('capaian-wtrj', 'must be','required|numeric');
		// $this->form_validation->set_rules('analisis-wtrj', 'must be','required|text');
		// $this->form_validation->set_rules('rtl-wtrj', 'must be','required|text');
		// $this->form_validation->set_rules('numerator-poe', 'must be','required|numeric');
		// $this->form_validation->set_rules('denumerator-poe', 'must be','required|numeric');
		// $this->form_validation->set_rules('capaian-poe', 'must be','required|numeric');
		// $this->form_validation->set_rules('analisis-poe', 'must be','required|text');
		// $this->form_validation->set_rules('rtl-poe', 'must be','required|text');
		// $this->form_validation->set_rules('numerator-kwv', 'must be','required|numeric');
		// $this->form_validation->set_rules('denumerator-kwv', 'must be','required|numeric');
		// $this->form_validation->set_rules('capaian-kwv', 'must be','required|numeric');
		// $this->form_validation->set_rules('analisis-kwv', 'must be','required|text');
		// $this->form_validation->set_rules('rtl-kwv', 'must be','required|text');
		// $this->form_validation->set_rules('numerator-phkl', 'must be','required|numeric');
		// $this->form_validation->set_rules('denumerator-phkl', 'must be','required|numeric');
		// $this->form_validation->set_rules('capaian-phkl', 'must be','required|numeric');
		// $this->form_validation->set_rules('analisis-phkl', 'must be','required|text');
		// $this->form_validation->set_rules('rtl-phkl', 'must be','required|text');
		// $this->form_validation->set_rules('numerator-kpfn_kpf', 'must be','required|numeric');
		// $this->form_validation->set_rules('denumerator-kpfn_kpf', 'must be','required|numeric');
		// $this->form_validation->set_rules('capaian-kpfn_kpf', 'must be','required|numeric');
		// $this->form_validation->set_rules('analisis-kpfn_kpf', 'must be','required|text');
		// $this->form_validation->set_rules('rtl-kpfn_kpf', 'must be','required|text');
		// $this->form_validation->set_rules('numerator-ktcp', 'must be','required|numeric');
		// $this->form_validation->set_rules('denumerator-ktcp', 'must be','required|numeric');
		// $this->form_validation->set_rules('capaian-ktcp', 'must be','required|numeric');
		// $this->form_validation->set_rules('analisis-ktcp', 'must be','required|text');
		// $this->form_validation->set_rules('rtl-ktcp', 'must be','required|text');
		// $this->form_validation->set_rules('numerator-kupr', 'must be','required|numeric');
		// $this->form_validation->set_rules('denumerator-kupr', 'must be','required|numeric');
		// $this->form_validation->set_rules('capaian-kupr', 'must be','required|numeric');
		// $this->form_validation->set_rules('analisis-kupr', 'must be','required|text');
		// $this->form_validation->set_rules('rtl-kupr', 'must be','required|text');
		// $this->form_validation->set_rules('numerator-kwt', 'must be','required|numeric');
		// $this->form_validation->set_rules('denumerator-kwt', 'must be','required|numeric');
		// $this->form_validation->set_rules('capaian-kwt', 'must be','required|numeric');
		// $this->form_validation->set_rules('analisis-kwt', 'must be','required|text');
		// $this->form_validation->set_rules('rtl-kwt', 'must be','required|text');
		// $this->form_validation->set_rules('capaian-kpk', 'must be','required|numeric');
		// $this->form_validation->set_rules('analisis-kpk', 'must be','required|text');
		// $this->form_validation->set_rules('rtl-kpk', 'must be','required|text');

		// $action = $this->model_form->simpan_id_data();
		// // echo '<pre>';
		// // print_r($action);
		// // echo '</pre>';
		// // exit;

		// if ($action) {
		// 	$state = $_POST['id'] == "" ? 'new' : 'edit';

		// 	if ($state == 'new') {
		// 		$this->session->set_flashdata('pesan', 'ditambah');
		// 	} else {
		// 		$this->session->set_flashdata('pesan', 'diupdate');
		// 	}

		// 	redirect('admin/rekap_bulanan_user');
		// } else {
		// 	$this->session->set_flashdata('pesan', 'gagal');
		// 	redirect('admin/nilai');
		// }
		try {
			$this->model_form->simpan_id_data();

			$state = $_POST['id'] == "" ? 'new' : 'edit';
			if ($state == 'new') {
				$this->session->set_flashdata('pesan', 'ditambah');
			} else {
				$this->session->set_flashdata('pesan', 'diupdate');
			}

			redirect('admin/rekap_bulanan_user');
		} catch (Exception $e) {
			echo "Error: " . $e->getMessage();
			exit;
			// $this->session->set_flashdata('pesan', 'gagal');
			// redirect('admin/nilai');
		}
	}

	public function cek_data()
	{
		echo $this->db->query("SELECT * from data_rekap WHERE bulan='" . $_POST['bulan'] . "' AND kode_rs='" . $this->session->userdata("kdrs") . "' AND tahun = '" . $_POST['tahun'] . "'");
	}

	public function rekap_triwulan()
	{
		$tahun = $this->input->post('tahun', true);
		$bulan = $this->input->post('bulan', true);

		//Load library pagination
		$this->load->library('pagination');
		$data['bulan'] = $bulan != null ? $bulan : date("n");
		$data['tahun'] = $tahun != null ? $tahun : date("Y");
		$data['databulan'] = $this->db->query("SELECT * FROM bulan order by id")->result_array();
		$data['datatahun'] = $this->db->query("SELECT * FROM tahun")->result_array();

		//config pagination
		$config['base_url'] = base_url('admin/dashboard_admin/index');

		//initialize pagination
		$this->pagination->initialize($config);
		$this->load->view('admin/dashboard_admin/header');
		$this->load->view('admin/dashboard_admin/sidebar');
		$this->load->view('admin/dashboard_admin/rekaptriwulan', $data);
		$this->load->view('admin/dashboard_admin/footer');
	}

	public function ajax_rekap_triwulan()
	{
		$datas = $this->ajax_rekap_triwulan->get_datatables();
		$data = array();
		$no = $_POST['start'];

		foreach ($datas as $dt) {
			$data_cap_kkt_tw1 = $this->ajax_rekap_triwulan->getDataTriwulanKKT(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kkt_tw2 = $this->ajax_rekap_triwulan->getDataTriwulanKKT(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kkt_tw3 = $this->ajax_rekap_triwulan->getDataTriwulanKKT(3, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kkt_tw4 = $this->ajax_rekap_triwulan->getDataTriwulanKKT(4, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kpapd_tw1 = $this->ajax_rekap_triwulan->getDataTriwulanKPAPD(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kpapd_tw2 = $this->ajax_rekap_triwulan->getDataTriwulanKPAPD(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kpapd_tw3 = $this->ajax_rekap_triwulan->getDataTriwulanKPAPD(3, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kpapd_tw4 = $this->ajax_rekap_triwulan->getDataTriwulanKPAPD(4, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kip_tw1 = $this->ajax_rekap_triwulan->getDataTriwulanKIP(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kip_tw2 = $this->ajax_rekap_triwulan->getDataTriwulanKIP(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kip_tw3 = $this->ajax_rekap_triwulan->getDataTriwulanKIP(3, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kip_tw4 = $this->ajax_rekap_triwulan->getDataTriwulanKIP(4, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_wtsse_tw1 = $this->ajax_rekap_triwulan->getDataTriwulanWTSSE(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_wtsse_tw2 = $this->ajax_rekap_triwulan->getDataTriwulanWTSSE(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_wtsse_tw3 = $this->ajax_rekap_triwulan->getDataTriwulanWTSSE(3, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_wtsse_tw4 = $this->ajax_rekap_triwulan->getDataTriwulanWTSSE(4, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_wtrj_tw1 = $this->ajax_rekap_triwulan->getDataTriwulanWTRJ(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_wtrj_tw2 = $this->ajax_rekap_triwulan->getDataTriwulanWTRJ(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_wtrj_tw3 = $this->ajax_rekap_triwulan->getDataTriwulanWTRJ(3, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_wtrj_tw4 = $this->ajax_rekap_triwulan->getDataTriwulanWTRJ(4, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_poe_tw1 = $this->ajax_rekap_triwulan->getDataTriwulanPOE(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_poe_tw2 = $this->ajax_rekap_triwulan->getDataTriwulanPOE(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_poe_tw3 = $this->ajax_rekap_triwulan->getDataTriwulanPOE(3, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_poe_tw4 = $this->ajax_rekap_triwulan->getDataTriwulanPOE(4, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kwv_tw1 = $this->ajax_rekap_triwulan->getDataTriwulanKWV(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kwv_tw2 = $this->ajax_rekap_triwulan->getDataTriwulanKWV(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kwv_tw3 = $this->ajax_rekap_triwulan->getDataTriwulanKWV(3, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kwv_tw4 = $this->ajax_rekap_triwulan->getDataTriwulanKWV(4, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_phkl_tw1 = $this->ajax_rekap_triwulan->getDataTriwulanPHKL(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_phkl_tw2 = $this->ajax_rekap_triwulan->getDataTriwulanPHKL(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_phkl_tw3 = $this->ajax_rekap_triwulan->getDataTriwulanPHKL(3, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_phkl_tw4 = $this->ajax_rekap_triwulan->getDataTriwulanPHKL(4, $dt->rekap_tahun, $dt->rekap_koders);
			// perlu cek
			$data_cap_kpfn_tw1 = $this->ajax_rekap_triwulan->getDataTriwulanKPFN(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kpfn_tw2 = $this->ajax_rekap_triwulan->getDataTriwulanKPFN(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kpfn_tw3 = $this->ajax_rekap_triwulan->getDataTriwulanKPFN(3, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kpfn_tw4 = $this->ajax_rekap_triwulan->getDataTriwulanKPFN(4, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_ktcp_tw1 = $this->ajax_rekap_triwulan->getDataTriwulanKTCP(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_ktcp_tw2 = $this->ajax_rekap_triwulan->getDataTriwulanKTCP(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_ktcp_tw3 = $this->ajax_rekap_triwulan->getDataTriwulanKTCP(3, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_ktcp_tw4 = $this->ajax_rekap_triwulan->getDataTriwulanKTCP(4, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kupr_tw1 = $this->ajax_rekap_triwulan->getDataTriwulanKUPR(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kupr_tw2 = $this->ajax_rekap_triwulan->getDataTriwulanKUPR(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kupr_tw3 = $this->ajax_rekap_triwulan->getDataTriwulanKUPR(3, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kupr_tw4 = $this->ajax_rekap_triwulan->getDataTriwulanKUPR(4, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kwt_tw1 = $this->ajax_rekap_triwulan->getDataTriwulanKWT(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kwt_tw2 = $this->ajax_rekap_triwulan->getDataTriwulanKWT(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kwt_tw3 = $this->ajax_rekap_triwulan->getDataTriwulanKWT(3, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kwt_tw4 = $this->ajax_rekap_triwulan->getDataTriwulanKWT(4, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kpk_tw1 = $this->ajax_rekap_triwulan->getDataTriwulanKPK(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kpk_tw2 = $this->ajax_rekap_triwulan->getDataTriwulanKPK(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kpk_tw3 = $this->ajax_rekap_triwulan->getDataTriwulanKPK(3, $dt->rekap_tahun, $dt->rekap_koders);
			$data_cap_kpk_tw4 = $this->ajax_rekap_triwulan->getDataTriwulanKPK(4, $dt->rekap_tahun, $dt->rekap_koders);

			$cap_kkt_tw1 = 0;
			$cap_kkt_tw2 = 0;
			$cap_kkt_tw3 = 0;
			$cap_kkt_tw4 = 0;
			$cap_kpapd_tw1 = 0;
			$cap_kpapd_tw2 = 0;
			$cap_kpapd_tw3 = 0;
			$cap_kpapd_tw4 = 0;
			$cap_kip_tw1 = 0;
			$cap_kip_tw2 = 0;
			$cap_kip_tw3 = 0;
			$cap_kip_tw4 = 0;
			$cap_wtsse_tw1 = 0;
			$cap_wtsse_tw2 = 0;
			$cap_wtsse_tw3 = 0;
			$cap_wtsse_tw4 = 0;
			$cap_wtrj_tw1 = 0;
			$cap_wtrj_tw2 = 0;
			$cap_wtrj_tw3 = 0;
			$cap_wtrj_tw4 = 0;
			$cap_poe_tw1 = 0;
			$cap_poe_tw2 = 0;
			$cap_poe_tw3 = 0;
			$cap_poe_tw4 = 0;
			$cap_kwv_tw1 = 0;
			$cap_kwv_tw2 = 0;
			$cap_kwv_tw3 = 0;
			$cap_kwv_tw4 = 0;
			$cap_phkl_tw1 = 0;
			$cap_phkl_tw2 = 0;
			$cap_phkl_tw3 = 0;
			$cap_phkl_tw4 = 0;
			$cap_kpfn_tw1 = 0;
			$cap_kpfn_tw2 = 0;
			$cap_kpfn_tw3 = 0;
			$cap_kpfn_tw4 = 0;
			$cap_ktcp_tw1 = 0;
			$cap_ktcp_tw2 = 0;
			$cap_ktcp_tw3 = 0;
			$cap_ktcp_tw4 = 0;
			$cap_kupr_tw1 = 0;
			$cap_kupr_tw2 = 0;
			$cap_kupr_tw3 = 0;
			$cap_kupr_tw4 = 0;
			$cap_kwt_tw1 = 0;
			$cap_kwt_tw2 = 0;
			$cap_kwt_tw3 = 0;
			$cap_kwt_tw4 = 0;
			$cap_kpk_tw1 = 0;
			$cap_kpk_tw2 = 0;
			$cap_kpk_tw3 = 0;
			$cap_kpk_tw4 = 0;

			if (!empty($data_cap_kkt_tw1)) {
				foreach ($data_cap_kkt_tw1 as $cap) {
					$cap_kkt_tw1 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kkt_tw2)) {
				foreach ($data_cap_kkt_tw2 as $cap) {
					$cap_kkt_tw2 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kkt_tw3)) {
				foreach ($data_cap_kkt_tw3 as $cap) {
					$cap_kkt_tw3 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kkt_tw4)) {
				foreach ($data_cap_kkt_tw4 as $cap) {
					$cap_kkt_tw4 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kpapd_tw1)) {
				foreach ($data_cap_kpapd_tw1 as $cap) {
					$cap_kpapd_tw1 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kpapd_tw2)) {
				foreach ($data_cap_kpapd_tw2 as $cap) {
					$cap_kpapd_tw2 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kpapd_tw3)) {
				foreach ($data_cap_kpapd_tw3 as $cap) {
					$cap_kpapd_tw3 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kpapd_tw4)) {
				foreach ($data_cap_kpapd_tw4 as $cap) {
					$cap_kpapd_tw4 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kip_tw1)) {
				foreach ($data_cap_kip_tw1 as $cap) {
					$cap_kip_tw1 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kip_tw2)) {
				foreach ($data_cap_kip_tw2 as $cap) {
					$cap_kip_tw2 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kip_tw3)) {
				foreach ($data_cap_kip_tw3 as $cap) {
					$cap_kip_tw3 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kip_tw4)) {
				foreach ($data_cap_kip_tw4 as $cap) {
					$cap_kip_tw4 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_wtsse_tw1)) {
				foreach ($data_cap_wtsse_tw1 as $cap) {
					$cap_wtsse_tw1 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_wtsse_tw2)) {
				foreach ($data_cap_wtsse_tw2 as $cap) {
					$cap_wtsse_tw2 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_wtsse_tw3)) {
				foreach ($data_cap_wtsse_tw3 as $cap) {
					$cap_wtsse_tw3 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_wtsse_tw4)) {
				foreach ($data_cap_wtsse_tw4 as $cap) {
					$cap_wtsse_tw4 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_wtrj_tw1)) {
				foreach ($data_cap_wtrj_tw1 as $cap) {
					$cap_wtrj_tw1 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_wtrj_tw2)) {
				foreach ($data_cap_wtrj_tw2 as $cap) {
					$cap_wtrj_tw2 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_wtrj_tw3)) {
				foreach ($data_cap_wtrj_tw3 as $cap) {
					$cap_wtrj_tw3 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_wtrj_tw4)) {
				foreach ($data_cap_wtrj_tw4 as $cap) {
					$cap_wtrj_tw4 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_poe_tw1)) {
				foreach ($data_cap_poe_tw1 as $cap) {
					$cap_poe_tw1 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_poe_tw2)) {
				foreach ($data_cap_poe_tw2 as $cap) {
					$cap_poe_tw2 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_poe_tw3)) {
				foreach ($data_cap_poe_tw3 as $cap) {
					$cap_poe_tw3 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_poe_tw4)) {
				foreach ($data_cap_poe_tw4 as $cap) {
					$cap_poe_tw4 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kwv_tw1)) {
				foreach ($data_cap_kwv_tw1 as $cap) {
					$cap_kwv_tw1 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kwv_tw2)) {
				foreach ($data_cap_kwv_tw2 as $cap) {
					$cap_kwv_tw2 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kwv_tw3)) {
				foreach ($data_cap_kwv_tw3 as $cap) {
					$cap_kwv_tw3 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kwv_tw4)) {
				foreach ($data_cap_kwv_tw4 as $cap) {
					$cap_kwv_tw4 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_phkl_tw1)) {
				foreach ($data_cap_phkl_tw1 as $cap) {
					$cap_phkl_tw1 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_phkl_tw2)) {
				foreach ($data_cap_phkl_tw2 as $cap) {
					$cap_phkl_tw2 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_phkl_tw3)) {
				foreach ($data_cap_phkl_tw3 as $cap) {
					$cap_phkl_tw3 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_phkl_tw4)) {
				foreach ($data_cap_phkl_tw4 as $cap) {
					$cap_phkl_tw4 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kpfn_tw1)) {
				foreach ($data_cap_kpfn_tw1 as $cap) {
					$cap_kpfn_tw1 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kpfn_tw2)) {
				foreach ($data_cap_kpfn_tw2 as $cap) {
					$cap_kpfn_tw2 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kpfn_tw3)) {
				foreach ($data_cap_kpfn_tw3 as $cap) {
					$cap_kpfn_tw3 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kpfn_tw4)) {
				foreach ($data_cap_kpfn_tw4 as $cap) {
					$cap_kpfn_tw4 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_ktcp_tw1)) {
				foreach ($data_cap_ktcp_tw1 as $cap) {
					$cap_ktcp_tw1 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_ktcp_tw2)) {
				foreach ($data_cap_ktcp_tw2 as $cap) {
					$cap_ktcp_tw2 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_ktcp_tw3)) {
				foreach ($data_cap_ktcp_tw3 as $cap) {
					$cap_ktcp_tw3 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_ktcp_tw4)) {
				foreach ($data_cap_ktcp_tw4 as $cap) {
					$cap_ktcp_tw4 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kupr_tw1)) {
				foreach ($data_cap_kupr_tw1 as $cap) {
					$cap_kupr_tw1 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kupr_tw2)) {
				foreach ($data_cap_kupr_tw2 as $cap) {
					$cap_kupr_tw2 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kupr_tw3)) {
				foreach ($data_cap_kupr_tw3 as $cap) {
					$cap_kupr_tw3 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kupr_tw4)) {
				foreach ($data_cap_kupr_tw4 as $cap) {
					$cap_kupr_tw4 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kwt_tw1)) {
				foreach ($data_cap_kwt_tw1 as $cap) {
					$cap_kwt_tw1 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kwt_tw2)) {
				foreach ($data_cap_kwt_tw2 as $cap) {
					$cap_kwt_tw2 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kwt_tw3)) {
				foreach ($data_cap_kwt_tw3 as $cap) {
					$cap_kwt_tw3 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kwt_tw4)) {
				foreach ($data_cap_kwt_tw4 as $cap) {
					$cap_kwt_tw4 = (($cap->num_1 + $cap->num_2 + $cap->num_3) / ($cap->denum_1 + $cap->denum_2 + $cap->denum_3)) * 100;
				}
			}

			if (!empty($data_cap_kpk_tw1)) {
				foreach ($data_cap_kpk_tw1 as $cap) {
					$cap_kpk_tw1 = ($cap->capaian_1 + $cap->capaian_2 + $cap->capaian_3) / 3;
				}
			}

			if (!empty($data_cap_kpk_tw2)) {
				foreach ($data_cap_kpk_tw2 as $cap) {
					$cap_kpk_tw2 = ($cap->capaian_1 + $cap->capaian_2 + $cap->capaian_3) / 3;
				}
			}

			if (!empty($data_cap_kpk_tw3)) {
				foreach ($data_cap_kpk_tw3 as $cap) {
					$cap_kpk_tw3 = ($cap->capaian_1 + $cap->capaian_2 + $cap->capaian_3) / 3;
				}
			}

			if (!empty($data_cap_kpk_tw4)) {
				foreach ($data_cap_kpk_tw4 as $cap) {
					$cap_kpk_tw4 = ($cap->capaian_1 + $cap->capaian_2 + $cap->capaian_3) / 3;
				}
			}

			$no++;
			$row = array();

			$row[] = $no;
			$row[] = $dt->rekap_koders;
			$row[] = $dt->data_NAMARS;
			$row[] = $dt->data_ALAMATRS;
			$row[] = $dt->data_KABUPATENRS;
			$row[] = $dt->data_propinsi;
			$row[] = $dt->data_kelas;
			$row[] = $dt->data_jenis;
			$row[] = $dt->data_penyelenggara;
			$row[] = $dt->data_telepon;
			$row[] = $dt->rekap_tahun;
			$row[] = $data_cap_kkt_tw1 != 0 ? number_format($cap_kkt_tw1, ((int) $cap_kkt_tw1 == $cap_kkt_tw1 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kkt_tw2 != 0 ? number_format($cap_kkt_tw2, ((int) $cap_kkt_tw2 == $cap_kkt_tw2 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kkt_tw3 != 0 ? number_format($cap_kkt_tw3, ((int) $cap_kkt_tw3 == $cap_kkt_tw3 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kkt_tw4 != 0 ? number_format($cap_kkt_tw4, ((int) $cap_kkt_tw4 == $cap_kkt_tw4 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kpapd_tw1 != 0 ? number_format($cap_kpapd_tw1, ((int) $cap_kpapd_tw1 == $cap_kpapd_tw1 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kpapd_tw2 != 0 ? number_format($cap_kpapd_tw2, ((int) $cap_kpapd_tw2 == $cap_kpapd_tw2 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kpapd_tw3 != 0 ? number_format($cap_kpapd_tw3, ((int) $cap_kpapd_tw3 == $cap_kpapd_tw3 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kpapd_tw4 != 0 ? number_format($cap_kpapd_tw4, ((int) $cap_kpapd_tw4 == $cap_kpapd_tw4 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kip_tw1 != 0 ? number_format($cap_kip_tw1, ((int) $cap_kip_tw1 == $cap_kip_tw1 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kip_tw2 != 0 ? number_format($cap_kip_tw2, ((int) $cap_kip_tw2 == $cap_kip_tw2 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kip_tw3 != 0 ? number_format($cap_kip_tw3, ((int) $cap_kip_tw3 == $cap_kip_tw3 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kip_tw4 != 0 ? number_format($cap_kip_tw4, ((int) $cap_kip_tw4 == $cap_kip_tw4 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_wtsse_tw1 != 0 ? number_format($cap_wtsse_tw1, ((int) $cap_wtsse_tw1 == $cap_wtsse_tw1 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_wtsse_tw2 != 0 ? number_format($cap_wtsse_tw2, ((int) $cap_wtsse_tw2 == $cap_wtsse_tw2 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_wtsse_tw3 != 0 ? number_format($cap_wtsse_tw3, ((int) $cap_wtsse_tw3 == $cap_wtsse_tw3 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_wtsse_tw4 != 0 ? number_format($cap_wtsse_tw4, ((int) $cap_wtsse_tw4 == $cap_wtsse_tw4 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_wtrj_tw1 != 0 ? number_format($cap_wtrj_tw1, ((int) $cap_wtrj_tw1 == $cap_wtrj_tw1 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_wtrj_tw2 != 0 ? number_format($cap_wtrj_tw2, ((int) $cap_wtrj_tw2 == $cap_wtrj_tw2 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_wtrj_tw3 != 0 ? number_format($cap_wtrj_tw3, ((int) $cap_wtrj_tw3 == $cap_wtrj_tw3 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_wtrj_tw4 != 0 ? number_format($cap_wtrj_tw4, ((int) $cap_wtrj_tw4 == $cap_wtrj_tw4 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_poe_tw1 != 0 ? number_format($cap_poe_tw1, ((int) $cap_poe_tw1 == $cap_poe_tw1 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_poe_tw2 != 0 ? number_format($cap_poe_tw2, ((int) $cap_poe_tw2 == $cap_poe_tw2 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_poe_tw3 != 0 ? number_format($cap_poe_tw3, ((int) $cap_poe_tw3 == $cap_poe_tw3 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_poe_tw4 != 0 ? number_format($cap_poe_tw4, ((int) $cap_poe_tw4 == $cap_poe_tw4 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kwv_tw1 != 0 ? number_format($cap_kwv_tw1, ((int) $cap_kwv_tw1 == $cap_kwv_tw1 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kwv_tw2 != 0 ? number_format($cap_kwv_tw2, ((int) $cap_kwv_tw2 == $cap_kwv_tw2 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kwv_tw3 != 0 ? number_format($cap_kwv_tw3, ((int) $cap_kwv_tw3 == $cap_kwv_tw3 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kwv_tw4 != 0 ? number_format($cap_kwv_tw4, ((int) $cap_kwv_tw4 == $cap_kwv_tw4 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_phkl_tw1 != 0 ? number_format($cap_phkl_tw1, ((int) $cap_phkl_tw1 == $cap_phkl_tw1 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_phkl_tw2 != 0 ? number_format($cap_phkl_tw2, ((int) $cap_phkl_tw2 == $cap_phkl_tw2 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_phkl_tw3 != 0 ? number_format($cap_phkl_tw3, ((int) $cap_phkl_tw3 == $cap_phkl_tw3 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_phkl_tw4 != 0 ? number_format($cap_phkl_tw4, ((int) $cap_phkl_tw4 == $cap_phkl_tw4 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kpfn_tw1 != 0 ? number_format($cap_kpfn_tw1, ((int) $cap_kpfn_tw1 == $cap_kpfn_tw1 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kpfn_tw2 != 0 ? number_format($cap_kpfn_tw2, ((int) $cap_kpfn_tw2 == $cap_kpfn_tw2 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kpfn_tw3 != 0 ? number_format($cap_kpfn_tw3, ((int) $cap_kpfn_tw3 == $cap_kpfn_tw3 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kpfn_tw4 != 0 ? number_format($cap_kpfn_tw4, ((int) $cap_kpfn_tw4 == $cap_kpfn_tw4 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_ktcp_tw1 != 0 ? number_format($cap_ktcp_tw1, ((int) $cap_ktcp_tw1 == $cap_ktcp_tw1 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_ktcp_tw2 != 0 ? number_format($cap_ktcp_tw2, ((int) $cap_ktcp_tw2 == $cap_ktcp_tw2 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_ktcp_tw3 != 0 ? number_format($cap_ktcp_tw3, ((int) $cap_ktcp_tw3 == $cap_ktcp_tw3 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_ktcp_tw4 != 0 ? number_format($cap_ktcp_tw4, ((int) $cap_ktcp_tw4 == $cap_ktcp_tw4 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kupr_tw1 != 0 ? number_format($cap_kupr_tw1, ((int) $cap_kupr_tw1 == $cap_kupr_tw1 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kupr_tw2 != 0 ? number_format($cap_kupr_tw2, ((int) $cap_kupr_tw2 == $cap_kupr_tw2 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kupr_tw3 != 0 ? number_format($cap_kupr_tw3, ((int) $cap_kupr_tw3 == $cap_kupr_tw3 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kupr_tw4 != 0 ? number_format($cap_kupr_tw4, ((int) $cap_kupr_tw4 == $cap_kupr_tw4 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kwt_tw1 != 0 ? number_format($cap_kwt_tw1, ((int) $cap_kwt_tw1 == $cap_kwt_tw1 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kwt_tw2 != 0 ? number_format($cap_kwt_tw2, ((int) $cap_kwt_tw2 == $cap_kwt_tw2 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kwt_tw3 != 0 ? number_format($cap_kwt_tw3, ((int) $cap_kwt_tw3 == $cap_kwt_tw3 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kwt_tw4 != 0 ? number_format($cap_kwt_tw4, ((int) $cap_kwt_tw4 == $cap_kwt_tw4 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kpk_tw1 != 0 ? number_format($cap_kpk_tw1, ((int) $cap_kpk_tw1 == $cap_kpk_tw1 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kpk_tw2 != 0 ? number_format($cap_kpk_tw2, ((int) $cap_kpk_tw2 == $cap_kpk_tw2 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kpk_tw3 != 0 ? number_format($cap_kpk_tw3, ((int) $cap_kpk_tw3 == $cap_kpk_tw3 ? 0 : 2), '.', ',') : 0;
			$row[] = $data_cap_kpk_tw4 != 0 ? number_format($cap_kpk_tw4, ((int) $cap_kpk_tw4 == $cap_kpk_tw4 ? 0 : 2), '.', ',') : 0;

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->ajax_rekap_triwulan->count_all(),
			"recordsFiltered" => $this->ajax_rekap_triwulan->count_filtered(),
			"data" => $data
		);

		echo json_encode($output);
	}

	public function download_excel_laporan_hais_user()
	{
		$spreadsheet = new Spreadsheet();
		$data = $this->models_hais->getDataRs();
		$dataRs = $data[0];
		$filter = $this->input->post('filter', true);
		$idData = $this->input->post('filter_id', true);
		$dataHais = $this->models_hais->getPelaporanByIdData($idData);

		if ($dataRs->KLS_RS == 1) {
			$kelas = 'A';
		} else if ($dataRs->KLS_RS == 2) {
			$kelas = 'B';
		} else if ($dataRs->KLS_RS == 3) {
			$kelas = 'C';
		} else if ($dataRs->KLS_RS == 4) {
			$kelas = 'D';
		} else if ($dataRs->KLS_RS == 5) {
			$kelas = 'D Pratama';
		} else if ($dataRs->KLS_RS == 6) {
			$kelas = 'Belum Ditetapkan';
		}

		$borderStyle = [
			'borders' => [
				'top' 		=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
				'bottom' 	=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
				'left' 		=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
				'right' 	=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]
			],
		];

		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A1', 'Data Rumah Sakit')
			->setCellValue('A2', 'Kode RS')
			->setCellValue('B2', 'Nama RS')
			->setCellValue('C2', 'Alamat')
			->setCellValue('D2', 'Kab/Kota')
			->setCellValue('E2', 'Provinsi')
			->setCellValue('F2', 'Kelas')
			->setCellValue('G2', 'Jenis')
			->setCellValue('H2', 'Kepemilikan')
			// ->setCellValue('I2', 'Penyelenggara')
			->setCellValue('I2', 'Telepon');

		$spreadsheet->getActiveSheet()->mergeCells('A1:I1');
		$spreadsheet->getActiveSheet()->getStyle('A1:I1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A1:I1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80b8b8b8');
		$spreadsheet->getActiveSheet()->getStyle('A2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('C2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('D2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('E2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('F2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('G2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('H2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('I2')->applyFromArray($borderStyle);
		// $spreadsheet->getActiveSheet()->getStyle('J2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('D3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('E3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('F3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('G3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('H3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('I3')->applyFromArray($borderStyle);
		// $spreadsheet->getActiveSheet()->getStyle('J3')->applyFromArray($borderStyle);

		$spreadsheet->getActiveSheet()->getStyle('A1:I3')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('A1:I3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$spreadsheet->getActiveSheet()->getCell('A3')->setValue($dataRs->Propinsi);
		$spreadsheet->getActiveSheet()->getCell('B3')->setValue($dataRs->RUMAH_SAKIT);
		$spreadsheet->getActiveSheet()->getCell('C3')->setValue($dataRs->ALAMAT);
		$spreadsheet->getActiveSheet()->getCell('D3')->setValue($dataRs->nama_kota);
		$spreadsheet->getActiveSheet()->getCell('E3')->setValue($dataRs->nama_provinsi);
		$spreadsheet->getActiveSheet()->getCell('F3')->setValue($kelas);
		$spreadsheet->getActiveSheet()->getCell('G3')->setValue($dataRs->jenis);
		$spreadsheet->getActiveSheet()->getCell('H3')->setValue($dataRs->kepemilikan);
		// $spreadsheet->getActiveSheet()->getCell('I3')->setValue($dataRs->NAMA_PENYELENGGARA);
		$spreadsheet->getActiveSheet()->getCell('I3')->setValue($dataRs->TELEPON);

		$spreadsheet->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
		// $spreadsheet->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getStyle('A1:A22')->getAlignment()->setWrapText(true);

		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A5', 'Data Ruangan');
		$spreadsheet->getActiveSheet()->mergeCells('A5:J5');
		$spreadsheet->getActiveSheet()->getStyle('A5:J5')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A5:J5')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80b8b8b8');

		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A6', 'Ruang')
			->setCellValue('B6', 'CAUTI')
			->setCellValue('E6', 'VAP')
			->setCellValue('H6', 'CLABSI')
			->setCellValue('B7', 'Jumlah Kasus')
			->setCellValue('C7', 'Jumlah lama hari pemakaian kateter urin menetap')
			->setCellValue('D7', 'Insiden')
			->setCellValue('E7', 'Jumlah Kasus')
			->setCellValue('F7', 'Jumlah lama hari pemakaian ventilator')
			->setCellValue('G7', 'Insiden')
			->setCellValue('H7', 'Jumlah Kasus')
			->setCellValue('I7', 'Jumlah lama hari pemakaian kateter vena sentral')
			->setCellValue('J7', 'Insiden');

		$spreadsheet->getActiveSheet()->mergeCells('A6:A7');
		$spreadsheet->getActiveSheet()->mergeCells('B6:D6');
		$spreadsheet->getActiveSheet()->mergeCells('E6:G6');
		$spreadsheet->getActiveSheet()->mergeCells('H6:J6');
		$spreadsheet->getActiveSheet()->getStyle('A6:A7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B6:D6')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('E6:G6')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('H6:J6')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('C7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('D7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('E7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('F7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('G7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('H7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('I7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('J7')->applyFromArray($borderStyle);

		$data_icu = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 6);
		$data_hcu = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 7);
		$data_picu = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 11);
		$data_nicu = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 10);

		if ($dataHais->ruangan_icu == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A8', 'ICU')
				->setCellValue('B8', $data_icu->kasus_cauti)
				->setCellValue('C8', $data_icu->pemakaian_cauti)
				->setCellValue('D8', $data_icu->insiden_cauti == 0.00 ? 0 : $data_icu->insiden_vap)
				->setCellValue('E8', $data_icu->kasus_vap)
				->setCellValue('F8', $data_icu->pemakaian_vap)
				->setCellValue('G8', $data_icu->insiden_vap == 0.00 ? 0 : $data_icu->insiden_vap)
				->setCellValue('H8', $data_icu->kasus_clabsi)
				->setCellValue('I8', $data_icu->pemakaian_clabsi)
				->setCellValue('J8', $data_icu->insiden_clabsi == 0.00 ? 0 : $data_icu->insiden_clabsi);

			$spreadsheet->getActiveSheet()->getStyle('B8:D8')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('E8:G8')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('H8:J8')->applyFromArray($borderStyle);
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A8', 'ICU')->setCellValue('B8', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B8:J8');
			$spreadsheet->getActiveSheet()->getStyle('B8:J8')->applyFromArray($borderStyle);
		}

		if ($dataHais->ruangan_hcu == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A9', 'HCU')
				->setCellValue('B9', $data_hcu->kasus_cauti)
				->setCellValue('C9', $data_hcu->pemakaian_cauti)
				->setCellValue('D9', $data_hcu->insiden_cauti == 0.00 ? 0 : $data_hcu->insiden_vap)
				->setCellValue('E9', $data_hcu->kasus_vap)
				->setCellValue('F9', $data_hcu->pemakaian_vap)
				->setCellValue('G9', $data_hcu->insiden_vap == 0.00 ? 0 : $data_hcu->insiden_vap)
				->setCellValue('H9', $data_hcu->kasus_clabsi)
				->setCellValue('I9', $data_hcu->pemakaian_clabsi)
				->setCellValue('J9', $data_hcu->insiden_clabsi == 0.00 ? 0 : $data_hcu->insiden_clabsi);

			$spreadsheet->getActiveSheet()->getStyle('B9:D9')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('E9:G9')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('H9:J9')->applyFromArray($borderStyle);
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A9', 'HCU')->setCellValue('B9', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B9:J9');
			$spreadsheet->getActiveSheet()->getStyle('B9:J9')->applyFromArray($borderStyle);
		}

		if ($dataHais->ruangan_picu == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A10', 'PICU')
				->setCellValue('B10', $data_picu->kasus_cauti)
				->setCellValue('C10', $data_picu->pemakaian_cauti)
				->setCellValue('D10', $data_picu->insiden_cauti == 0.00 ? 0 : $data_picu->insiden_vap)
				->setCellValue('E10', $data_picu->kasus_vap)
				->setCellValue('F10', $data_picu->pemakaian_vap)
				->setCellValue('G10', $data_picu->insiden_vap == 0.00 ? 0 : $data_picu->insiden_vap)
				->setCellValue('H10', $data_picu->kasus_clabsi)
				->setCellValue('I10', $data_picu->pemakaian_clabsi)
				->setCellValue('J10', $data_picu->insiden_clabsi == 0.00 ? 0 : $data_picu->insiden_clabsi);

			$spreadsheet->getActiveSheet()->getStyle('B10:D10')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('E10:G10')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('H10:J10')->applyFromArray($borderStyle);
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A10', 'PICU')->setCellValue('B10', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B10:J10');
			$spreadsheet->getActiveSheet()->getStyle('B10:J10')->applyFromArray($borderStyle);
		}

		if ($dataHais->ruangan_nicu == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A11', 'NICU')
				->setCellValue('B11', $data_nicu->kasus_cauti)
				->setCellValue('C11', $data_nicu->pemakaian_cauti)
				->setCellValue('D11', $data_nicu->insiden_cauti == 0.00 ? 0 : $data_nicu->insiden_vap)
				->setCellValue('E11', $data_nicu->kasus_vap)
				->setCellValue('F11', $data_nicu->pemakaian_vap)
				->setCellValue('G11', $data_nicu->insiden_vap == 0.00 ? 0 : $data_nicu->insiden_vap)
				->setCellValue('H11', $data_nicu->kasus_clabsi)
				->setCellValue('I11', $data_nicu->pemakaian_clabsi)
				->setCellValue('J11', $data_nicu->insiden_clabsi == 0.00 ? 0 : $data_nicu->insiden_clabsi);

			$spreadsheet->getActiveSheet()->getStyle('B11:D11')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('E11:G11')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('H11:J11')->applyFromArray($borderStyle);
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A11', 'ICU')->setCellValue('B11', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B11:J11');
			$spreadsheet->getActiveSheet()->getStyle('B11:J11')->applyFromArray($borderStyle);
		}

		$spreadsheet->getActiveSheet()->getStyle('A8')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A9')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A10')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A11')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A5:J11')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('A5:J11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A13', 'Data SSI');
		$spreadsheet->getActiveSheet()->mergeCells('A13:D13');
		$spreadsheet->getActiveSheet()->getStyle('A13:D13')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A13:D13')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80b8b8b8');

		$data_apendektomi = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 3);
		$data_cabg = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 6);
		$data_tjp = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 7);
		$data_herniotomi = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 4);
		$data_katarak = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 5);
		$data_orthopedi = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 1);
		$data_seksio_sesaria = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 2);

		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A14', 'Jenis Tindakan Operasi')
			->setCellValue('B14', 'SSI')
			->setCellValue('B15', 'Jumlah Kasus')
			->setCellValue('C15', 'Jumlah Tindakan Operasi')
			->setCellValue('D15', 'Insiden (%)');

		$spreadsheet->getActiveSheet()->mergeCells('A14:A15');
		$spreadsheet->getActiveSheet()->mergeCells('B14:D14');
		$spreadsheet->getActiveSheet()->getStyle('A14:A15')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B14:D14')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B15')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('C15')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('D15')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A13:D22')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('A13:D22')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$spreadsheet->getActiveSheet()->getStyle('A16')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B16:D16')->applyFromArray($borderStyle);
		if ($dataHais->orthopedi == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A16', 'Orthopedi')
				->setCellValue('B16', $data_orthopedi->kasus_ssi)
				->setCellValue('C16', $data_orthopedi->tidak_operasi)
				->setCellValue('D16', $data_orthopedi->insiden_ssi == 0.00 ? 0 : $data_orthopedi->insiden_ssi . '%');
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A16', 'Orthopedi')->setCellValue('B16', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B16:D16');
		}

		$spreadsheet->getActiveSheet()->getStyle('A17')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B17:D17')->applyFromArray($borderStyle);
		if ($dataHais->seksio_sesaria == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A17', 'Seksio Sesaria')
				->setCellValue('B17', $data_seksio_sesaria->kasus_ssi)
				->setCellValue('C17', $data_seksio_sesaria->tidak_operasi)
				->setCellValue('D17', $data_seksio_sesaria->insiden_ssi == 0.00 ? 0 : $data_seksio_sesaria->insiden_ssi . '%');
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A17', 'Seksio Sesaria')->setCellValue('B17', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B17:D17');
		}

		$spreadsheet->getActiveSheet()->getStyle('A18')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B18:D18')->applyFromArray($borderStyle);
		if ($dataHais->apendektomi == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A18', 'Apendektomi')
				->setCellValue('B18', $data_apendektomi->kasus_ssi)
				->setCellValue('C18', $data_apendektomi->tidak_operasi)
				->setCellValue('D18', $data_apendektomi->insiden_ssi == 0.00 ? 0 : $data_apendektomi->insiden_ssi . '%');
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A18', 'Apendektomi')->setCellValue('B18', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B18:D18');
		}

		$spreadsheet->getActiveSheet()->getStyle('A19')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B19:D19')->applyFromArray($borderStyle);
		if ($dataHais->herniotomi == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A19', 'Herniotomi')
				->setCellValue('B19', $data_herniotomi->kasus_ssi)
				->setCellValue('C19', $data_herniotomi->tidak_operasi)
				->setCellValue('D19', $data_herniotomi->insiden_ssi == 0.00 ? 0 : $data_herniotomi->insiden_ssi . '%');
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A19', 'Herniotomi')->setCellValue('B19', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B19:D19');
		}

		$spreadsheet->getActiveSheet()->getStyle('B20:D20')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A20')->applyFromArray($borderStyle);
		if ($dataHais->katarak == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A20', 'Katarak')
				->setCellValue('B20', $data_katarak->kasus_ssi)
				->setCellValue('C20', $data_katarak->tidak_operasi)
				->setCellValue('D20', $data_katarak->insiden_ssi == 0.00 ? 0 : $data_katarak->insiden_ssi . '%');
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A20', 'Katarak')->setCellValue('B20', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B20:D20');
		}

		$spreadsheet->getActiveSheet()->getStyle('B21:D21')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A21')->applyFromArray($borderStyle);
		if ($dataHais->cabg == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A21', 'Cabg')
				->setCellValue('B21', $data_cabg->kasus_ssi)
				->setCellValue('C21', $data_cabg->tidak_operasi)
				->setCellValue('D21', $data_cabg->insiden_ssi == 0.00 ? 0 : $data_cabg->insiden_ssi . '%');
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A21', 'Cabg')->setCellValue('B21', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B21:D21');
		}

		$spreadsheet->getActiveSheet()->getStyle('B22:D22')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A22')->applyFromArray($borderStyle);
		if ($dataHais->tjp == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A22', 'Tumor Jinak Payudara')
				->setCellValue('B22', $data_tjp->kasus_ssi)
				->setCellValue('C22', $data_tjp->tidak_operasi)
				->setCellValue('D22', $data_tjp->insiden_ssi == 0.00 ? 0 : $data_tjp->insiden_ssi . '%');
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A22', 'Tumor Jinak Payudara')->setCellValue('B22', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B22:D22');
		}

		$filename = 'Data Laporan HAIs Periode ' . $filter;
		header('Content-Type: application/vnd.openxmlformats- officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
		header('Cache-Control: max-age=0');
		ob_end_clean();
		$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
		$writer->save('php://output');
		die;
	}

	public function download_excel_laporan_hais()
	{
		$spreadsheet = new Spreadsheet();
		$prov = $this->input->post('filter_prov', true);
		$bulan = $this->input->post('filter_bulan', true);
		$tahun = $this->input->post('filter_tahun', true);

		if ($prov && $prov != "-") {
			$listData = $this->models_hais->getDataRs($prov);
			$filename = 'Data Laporan HAIs Prov. ' . $this->input->post('filter_prov_nama', true) . ' Periode ' . $bulan . ' ' . $tahun;
		} else {
			$listData = $this->models_hais->getDataRs();
			$filename = 'Data Laporan HAIs Periode ' . $bulan . ' ' . $tahun;
		}

		$indexSheet0 = 3;
		$indexSheet1 = 3;
		$listData0 = 1;
		$listData1 = 1;

		$borderStyle = [
			'borders' => [
				'top' 		=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
				'bottom' 	=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
				'left' 		=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
				'right' 	=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]
			],
		];

		// Sheet Ruangan
		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A1', 'No.')
			->setCellValue('B1', 'Kode RS')
			->setCellValue('C1', 'Nama RS')
			->setCellValue('D1', 'Periode')
			->setCellValue('E1', 'Terkirim Pada')
			->setCellValue('F1', 'Provinsi')
			->setCellValue('G1', 'Kab/Kota')
			->setCellValue('H1', 'Alamat')
			->setCellValue('I1', 'Kelas')
			->setCellValue('J1', 'Jenis')
			->setCellValue('K1', 'Kepemilikan')
			// ->setCellValue('L1', 'Penyelenggara')
			->setCellValue('L1', 'Telepon')
			->setCellValue('M1', 'ICU')
			->setCellValue('V1', 'HCU')
			->setCellValue('AE1', 'NICU')
			->setCellValue('AN1', 'PICU')
			->setCellValue('M2', 'Jumlah Kasus CAUTI')
			->setCellValue('N2', 'Jumlah lama hari pemakaian kateter urin menetap')
			->setCellValue('O2', 'Insiden CAUTI')
			->setCellValue('P2', 'Jumlah kasus VAP')
			->setCellValue('Q2', 'Jumlah lama hari pemakaian ventilator')
			->setCellValue('R2', 'Insiden VAP')
			->setCellValue('S2', 'Jumlah kasus CLABSI')
			->setCellValue('T2', 'Jumlah lama hari pemakaian kateter vena sentral')
			->setCellValue('U2', 'Insiden CLABSI')
			->setCellValue('V2', 'Jumlah Kasus CAUTI')
			->setCellValue('W2', 'Jumlah lama hari pemakaian kateter urin menetap')
			->setCellValue('X2', 'Insiden CAUTI')
			->setCellValue('Y2', 'Jumlah kasus VAP')
			->setCellValue('Z2', 'Jumlah lama hari pemakaian ventilator')
			->setCellValue('AA2', 'Insiden VAP')
			->setCellValue('AB2', 'Jumlah kasus CLABSI')
			->setCellValue('AC2', 'Jumlah lama hari pemakaian kateter vena sentral')
			->setCellValue('AD2', 'Insiden CLABSI')
			->setCellValue('AE2', 'Jumlah Kasus CAUTI')
			->setCellValue('AF2', 'Jumlah lama hari pemakaian kateter urin menetap')
			->setCellValue('AG2', 'Insiden CAUTI')
			->setCellValue('AH2', 'Jumlah kasus VAP')
			->setCellValue('AI2', 'Jumlah lama hari pemakaian ventilator')
			->setCellValue('AJ2', 'Insiden VAP')
			->setCellValue('AK2', 'Jumlah kasus CLABSI')
			->setCellValue('AL2', 'Jumlah lama hari pemakaian kateter vena sentral')
			->setCellValue('AM2', 'Insiden CLABSI')
			->setCellValue('AN2', 'Jumlah Kasus CAUTI')
			->setCellValue('AO2', 'Jumlah lama hari pemakaian kateter urin menetap')
			->setCellValue('AP2', 'Insiden CAUTI')
			->setCellValue('AQ2', 'Jumlah kasus VAP')
			->setCellValue('AR2', 'Jumlah lama hari pemakaian ventilator')
			->setCellValue('AS2', 'Insiden VAP')
			->setCellValue('AT2', 'Jumlah kasus CLABSI')
			->setCellValue('AU2', 'Jumlah lama hari pemakaian kateter vena sentral')
			->setCellValue('AV2', 'Insiden CLABSI');


		// Merged Cells
		$spreadsheet->getActiveSheet()->mergeCells('A1:A2');
		$spreadsheet->getActiveSheet()->mergeCells('B1:B2');
		$spreadsheet->getActiveSheet()->mergeCells('C1:C2');
		$spreadsheet->getActiveSheet()->mergeCells('D1:D2');
		$spreadsheet->getActiveSheet()->mergeCells('E1:E2');
		$spreadsheet->getActiveSheet()->mergeCells('F1:F2');
		$spreadsheet->getActiveSheet()->mergeCells('G1:G2');
		$spreadsheet->getActiveSheet()->mergeCells('H1:H2');
		$spreadsheet->getActiveSheet()->mergeCells('I1:I2');
		$spreadsheet->getActiveSheet()->mergeCells('J1:J2');
		$spreadsheet->getActiveSheet()->mergeCells('K1:K2');
		$spreadsheet->getActiveSheet()->mergeCells('L1:L2');
		// $spreadsheet->getActiveSheet()->mergeCells('M1:M2');
		$spreadsheet->getActiveSheet()->mergeCells('M1:U1');
		$spreadsheet->getActiveSheet()->mergeCells('V1:AD1');
		$spreadsheet->getActiveSheet()->mergeCells('AE1:AM1');
		$spreadsheet->getActiveSheet()->mergeCells('AN1:AV1');

		// Set Border Style
		$spreadsheet->getActiveSheet()->getStyle('A1:A2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B1:B2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('C1:C2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('D1:D2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('E1:E2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('F1:F2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('G1:G2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('H1:H2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('I1:I2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('J1:J2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('K1:K2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('L1:L2')->applyFromArray($borderStyle);
		// $spreadsheet->getActiveSheet()->getStyle('M1:M2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('M1:U1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('N2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('O2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('P2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('Q2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('R2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('S2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('T2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('U2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('V2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('V1:AD1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('W2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('X2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('Y2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('Z2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AA2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AB2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AC2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AD2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AE2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AE1:AM1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AF2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AG2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AH2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AI2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AJ2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AK2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AL2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AM2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AN2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AN1:AV1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AO2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AP2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AQ2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AR2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AS2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AT2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AU2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AV2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('M2')->applyFromArray($borderStyle);

		// Set Alignment
		$spreadsheet->getActiveSheet()->getStyle('A1:AV2')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('A1:AV2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		// Add Datas
		foreach ($listData as $data) {
			if ($data->KLS_RS == 1) {
				$kelas = 'A';
			} else if ($data->KLS_RS == 2) {
				$kelas = 'B';
			} else if ($data->KLS_RS == 3) {
				$kelas = 'C';
			} else if ($data->KLS_RS == 4) {
				$kelas = 'D';
			} else if ($data->KLS_RS == 5) {
				$kelas = 'D Pratama';
			} else if ($data->KLS_RS == 6) {
				$kelas = 'Belum Ditetapkan';
			}

			$spreadsheet->getActiveSheet()->getCell('A' . $indexSheet0)->setValue($listData0);
			$spreadsheet->getActiveSheet()->getCell('B' . $indexSheet0)->setValue($data->Propinsi);
			$spreadsheet->getActiveSheet()->getCell('C' . $indexSheet0)->setValue($data->RUMAH_SAKIT);
			$spreadsheet->getActiveSheet()->getCell('F' . $indexSheet0)->setValue($data->nama_provinsi);
			$spreadsheet->getActiveSheet()->getCell('G' . $indexSheet0)->setValue($data->nama_kota);
			$spreadsheet->getActiveSheet()->getCell('H' . $indexSheet0)->setValue($data->ALAMAT);
			$spreadsheet->getActiveSheet()->getCell('I' . $indexSheet0)->setValue($kelas);
			$spreadsheet->getActiveSheet()->getCell('J' . $indexSheet0)->setValue($data->jenis);
			$spreadsheet->getActiveSheet()->getCell('K' . $indexSheet0)->setValue($data->kepemilikan);
			// $spreadsheet->getActiveSheet()->getCell('L' . $indexSheet0)->setValue($data->NAMA_PENYELENGGARA);
			$spreadsheet->getActiveSheet()->getCell('L' . $indexSheet0)->setValue($data->TELEPON);

			$data_laporan = $this->models_hais->getLaporanAdmin($data->Propinsi, $bulan, $tahun);
			if (!empty($data_laporan)) {
				$data_laporan = $data_laporan[0];
				$data_icu = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_ruangan', 'id_ruangan', 6);
				$data_hcu = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_ruangan', 'id_ruangan', 7);
				$data_picu = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_ruangan', 'id_ruangan', 11);
				$data_nicu = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_ruangan', 'id_ruangan', 10);

				$spreadsheet->getActiveSheet()->getCell('D' . $indexSheet0)->setValue($data_laporan->periode);
				$spreadsheet->getActiveSheet()->getCell('E' . $indexSheet0)->setValue(date('j M Y', strtotime($data_laporan->tanggal)));
				$spreadsheet->getActiveSheet()->getCell('M' . $indexSheet0)->setValue($data_icu->kasus_cauti);
				$spreadsheet->getActiveSheet()->getCell('N' . $indexSheet0)->setValue($data_icu->pemakaian_cauti);
				$spreadsheet->getActiveSheet()->getCell('O' . $indexSheet0)->setValue($data_icu->insiden_cauti);
				$spreadsheet->getActiveSheet()->getCell('P' . $indexSheet0)->setValue($data_icu->kasus_vap);
				$spreadsheet->getActiveSheet()->getCell('Q' . $indexSheet0)->setValue($data_icu->pemakaian_vap);
				$spreadsheet->getActiveSheet()->getCell('R' . $indexSheet0)->setValue($data_icu->insiden_vap);
				$spreadsheet->getActiveSheet()->getCell('S' . $indexSheet0)->setValue($data_icu->kasus_clabsi);
				$spreadsheet->getActiveSheet()->getCell('T' . $indexSheet0)->setValue($data_icu->pemakaian_clabsi);
				$spreadsheet->getActiveSheet()->getCell('U' . $indexSheet0)->setValue($data_icu->insiden_clabsi);
				$spreadsheet->getActiveSheet()->getCell('V' . $indexSheet0)->setValue($data_hcu->kasus_cauti);
				$spreadsheet->getActiveSheet()->getCell('W' . $indexSheet0)->setValue($data_hcu->pemakaian_cauti);
				$spreadsheet->getActiveSheet()->getCell('X' . $indexSheet0)->setValue($data_hcu->insiden_cauti);
				$spreadsheet->getActiveSheet()->getCell('Y' . $indexSheet0)->setValue($data_hcu->kasus_vap);
				$spreadsheet->getActiveSheet()->getCell('Z' . $indexSheet0)->setValue($data_hcu->pemakaian_vap);
				$spreadsheet->getActiveSheet()->getCell('AA' . $indexSheet0)->setValue($data_hcu->insiden_vap);
				$spreadsheet->getActiveSheet()->getCell('AB' . $indexSheet0)->setValue($data_hcu->kasus_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AC' . $indexSheet0)->setValue($data_hcu->pemakaian_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AD' . $indexSheet0)->setValue($data_hcu->insiden_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AE' . $indexSheet0)->setValue($data_nicu->kasus_cauti);
				$spreadsheet->getActiveSheet()->getCell('AF' . $indexSheet0)->setValue($data_nicu->pemakaian_cauti);
				$spreadsheet->getActiveSheet()->getCell('AG' . $indexSheet0)->setValue($data_nicu->insiden_cauti);
				$spreadsheet->getActiveSheet()->getCell('AH' . $indexSheet0)->setValue($data_nicu->kasus_vap);
				$spreadsheet->getActiveSheet()->getCell('AI' . $indexSheet0)->setValue($data_nicu->pemakaian_vap);
				$spreadsheet->getActiveSheet()->getCell('AJ' . $indexSheet0)->setValue($data_nicu->insiden_vap);
				$spreadsheet->getActiveSheet()->getCell('AK' . $indexSheet0)->setValue($data_nicu->kasus_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AL' . $indexSheet0)->setValue($data_nicu->pemakaian_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AM' . $indexSheet0)->setValue($data_nicu->insiden_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AN' . $indexSheet0)->setValue($data_picu->kasus_cauti);
				$spreadsheet->getActiveSheet()->getCell('AO' . $indexSheet0)->setValue($data_picu->pemakaian_cauti);
				$spreadsheet->getActiveSheet()->getCell('AP' . $indexSheet0)->setValue($data_picu->insiden_cauti);
				$spreadsheet->getActiveSheet()->getCell('AQ' . $indexSheet0)->setValue($data_picu->kasus_vap);
				$spreadsheet->getActiveSheet()->getCell('AR' . $indexSheet0)->setValue($data_picu->pemakaian_vap);
				$spreadsheet->getActiveSheet()->getCell('AS' . $indexSheet0)->setValue($data_picu->insiden_vap);
				$spreadsheet->getActiveSheet()->getCell('AT' . $indexSheet0)->setValue($data_picu->kasus_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AU' . $indexSheet0)->setValue($data_picu->pemakaian_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AV' . $indexSheet0)->setValue($data_picu->insiden_clabsi);

				if ($data_icu->kasus_cauti == 0 && $data_icu->pemakaian_cauti == 0) {
					$spreadsheet->getActiveSheet()->getStyle('N' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('O' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_icu->kasus_vap == 0 && $data_icu->pemakaian_vap == 0) {
					$spreadsheet->getActiveSheet()->getStyle('Q' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('R' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('P' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_icu->kasus_clabsi == 0 && $data_icu->pemakaian_clabsi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('T' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('U' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('S' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_hcu->kasus_cauti == 0 && $data_hcu->pemakaian_cauti == 0) {
					$spreadsheet->getActiveSheet()->getStyle('W' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('X' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('V' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_hcu->kasus_vap == 0 && $data_hcu->pemakaian_vap == 0) {
					$spreadsheet->getActiveSheet()->getStyle('Z' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AA' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('Y' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_hcu->kasus_clabsi == 0 && $data_hcu->pemakaian_clabsi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AC' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AD' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AB' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_nicu->kasus_cauti == 0 && $data_nicu->pemakaian_cauti == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AF' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AG' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AE' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_nicu->kasus_vap == 0 && $data_nicu->pemakaian_vap == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AI' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AJ' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AH' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_nicu->kasus_clabsi == 0 && $data_nicu->pemakaian_clabsi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AL' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AM' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AK' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_picu->kasus_cauti == 0 && $data_picu->pemakaian_cauti == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AO' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AP' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AN' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_picu->kasus_vap == 0 && $data_picu->pemakaian_vap == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AR' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AS' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AQ' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_picu->kasus_clabsi == 0 && $data_picu->pemakaian_clabsi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AU' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AV' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AT' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}
			} else {
				$spreadsheet->getActiveSheet()->getCell('D' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('E' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('N' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('O' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('P' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('Q' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('R' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('S' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('T' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('U' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('V' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('W' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('X' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('Y' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('Z' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AA' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AB' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AC' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AD' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AE' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AF' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AG' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AH' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AI' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AJ' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AK' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AL' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AM' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AN' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AO' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AP' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AQ' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AR' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AS' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AT' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AU' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AV' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('M' . $indexSheet0)->setValue('-');

				$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet0 . ':AV' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80ff0000');
			}

			$spreadsheet->getActiveSheet()->getStyle('A' . $indexSheet0)->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('B' . $indexSheet0 . ':AV' . $indexSheet0)->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('A' . $indexSheet0)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('A' . $indexSheet0)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('D' . $indexSheet0 . ':E' . $indexSheet0)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('D' . $indexSheet0 . ':E' . $indexSheet0)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('I' . $indexSheet0 . ':J' . $indexSheet0)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('I' . $indexSheet0 . ':J' . $indexSheet0)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('L' . $indexSheet0)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('L' . $indexSheet0)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet0 . ':AV' . $indexSheet0)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet0 . ':AV' . $indexSheet0)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$indexSheet0++;
			$listData0++;
		}

		// Set Auto Width and Height
		$spreadsheet->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
		// $spreadsheet->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getStyle('M2:AV2')->getAlignment()->setWrapText(true);

		// Rename Sheet Index 0
		$spreadsheet->getActiveSheet()->setTitle('CAUTI, CLABSI, VAP');

		// Sheet SSI
		$spreadsheet->createSheet();
		$spreadsheet->setActiveSheetIndex(1)->setCellValue('A1', 'No.')
			->setCellValue('B1', 'Kode RS')
			->setCellValue('C1', 'Nama RS')
			->setCellValue('D1', 'Periode')
			->setCellValue('E1', 'Terkirim Pada')
			->setCellValue('F1', 'Provinsi')
			->setCellValue('G1', 'Kab/Kota')
			->setCellValue('H1', 'Alamat')
			->setCellValue('I1', 'Kelas')
			->setCellValue('J1', 'Jenis')
			->setCellValue('K1', 'Kepemilikan')
			// ->setCellValue('L1', 'Penyelenggara')
			->setCellValue('L1', 'Telepon')
			->setCellValue('M1', 'Bedah Ortopedi (ORIF)')
			->setCellValue('P1', 'Sektio Sesaria')
			->setCellValue('S1', 'Apendektomi')
			->setCellValue('V1', 'Herniotomi')
			->setCellValue('Y1', 'Katarak')
			->setCellValue('AB1', 'CABG')
			->setCellValue('AE1', 'Tumor Jinak Payudara')
			->setCellValue('M2', 'Jumlah kasus SSI')
			->setCellValue('N2', 'Jumlah Tindakan Operasi')
			->setCellValue('O2', 'Insiden SSI (%)')
			->setCellValue('P2', 'Jumlah kasus SSI')
			->setCellValue('Q2', 'Jumlah Tindakan Operasi')
			->setCellValue('R2', 'Insiden SSI (%)')
			->setCellValue('S2', 'Jumlah kasus SSI')
			->setCellValue('T2', 'Jumlah Tindakan Operasi')
			->setCellValue('U2', 'Insiden SSI (%)')
			->setCellValue('V2', 'Jumlah kasus SSI')
			->setCellValue('W2', 'Jumlah Tindakan Operasi')
			->setCellValue('X2', 'Insiden SSI (%)')
			->setCellValue('Y2', 'Jumlah kasus SSI')
			->setCellValue('Z2', 'Jumlah Tindakan Operasi')
			->setCellValue('AA2', 'Insiden SSI (%)')
			->setCellValue('AB2', 'Jumlah kasus SSI')
			->setCellValue('AC2', 'Jumlah Tindakan Operasi')
			->setCellValue('AD2', 'Insiden SSI (%)')
			->setCellValue('AE2', 'Jumlah kasus SSI')
			->setCellValue('AF2', 'Jumlah Tindakan Operasi')
			->setCellValue('AG2', 'Insiden SSI (%)');

		// Merged Cells
		$spreadsheet->getActiveSheet()->mergeCells('A1:A2');
		$spreadsheet->getActiveSheet()->mergeCells('B1:B2');
		$spreadsheet->getActiveSheet()->mergeCells('C1:C2');
		$spreadsheet->getActiveSheet()->mergeCells('D1:D2');
		$spreadsheet->getActiveSheet()->mergeCells('E1:E2');
		$spreadsheet->getActiveSheet()->mergeCells('F1:F2');
		$spreadsheet->getActiveSheet()->mergeCells('G1:G2');
		$spreadsheet->getActiveSheet()->mergeCells('H1:H2');
		$spreadsheet->getActiveSheet()->mergeCells('I1:I2');
		$spreadsheet->getActiveSheet()->mergeCells('J1:J2');
		$spreadsheet->getActiveSheet()->mergeCells('K1:K2');
		$spreadsheet->getActiveSheet()->mergeCells('L1:L2');
		// $spreadsheet->getActiveSheet()->mergeCells('M1:M2');
		$spreadsheet->getActiveSheet()->mergeCells('M1:O1');
		$spreadsheet->getActiveSheet()->mergeCells('P1:R1');
		$spreadsheet->getActiveSheet()->mergeCells('S1:U1');
		$spreadsheet->getActiveSheet()->mergeCells('V1:X1');
		$spreadsheet->getActiveSheet()->mergeCells('Y1:AA1');
		$spreadsheet->getActiveSheet()->mergeCells('AB1:AD1');
		$spreadsheet->getActiveSheet()->mergeCells('AE1:AG1');

		// Set Border Style
		$spreadsheet->getActiveSheet()->getStyle('A1:A2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B1:B2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('C1:C2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('D1:D2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('E1:E2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('F1:F2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('G1:G2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('H1:H2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('I1:I2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('J1:J2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('K1:K2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('L1:L2')->applyFromArray($borderStyle);
		// $spreadsheet->getActiveSheet()->getStyle('M1:M2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('M1:O1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('P1:R1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('S1:U1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('V1:X1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('Y1:AA1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AB1:AD1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AE1:AG1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('N2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('O2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('P2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('Q2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('R2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('S2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('T2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('U2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('V2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('W2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('X2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('Y2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('Z2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AA2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AB2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AC2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AD2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AE2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AF2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AG2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('M2')->applyFromArray($borderStyle);

		// Set Alignment
		$spreadsheet->getActiveSheet()->getStyle('A1:AG2')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('A1:AG2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		// Add Datas
		foreach ($listData as $data) {
			if ($data->KLS_RS == 1) {
				$kelas = 'A';
			} else if ($data->KLS_RS == 2) {
				$kelas = 'B';
			} else if ($data->KLS_RS == 3) {
				$kelas = 'C';
			} else if ($data->KLS_RS == 4) {
				$kelas = 'D';
			} else if ($data->KLS_RS == 5) {
				$kelas = 'D Pratama';
			} else if ($data->KLS_RS == 6) {
				$kelas = 'Belum Ditetapkan';
			}

			$spreadsheet->getActiveSheet()->getCell('A' . $indexSheet1)->setValue($listData1);
			$spreadsheet->getActiveSheet()->getCell('B' . $indexSheet1)->setValue($data->Propinsi);
			$spreadsheet->getActiveSheet()->getCell('C' . $indexSheet1)->setValue($data->RUMAH_SAKIT);
			$spreadsheet->getActiveSheet()->getCell('F' . $indexSheet1)->setValue($data->nama_provinsi);
			$spreadsheet->getActiveSheet()->getCell('G' . $indexSheet1)->setValue($data->nama_kota);
			$spreadsheet->getActiveSheet()->getCell('H' . $indexSheet1)->setValue($data->ALAMAT);
			$spreadsheet->getActiveSheet()->getCell('I' . $indexSheet1)->setValue($kelas);
			$spreadsheet->getActiveSheet()->getCell('J' . $indexSheet1)->setValue($data->jenis);
			$spreadsheet->getActiveSheet()->getCell('K' . $indexSheet1)->setValue($data->kepemilikan);
			// $spreadsheet->getActiveSheet()->getCell('L' . $indexSheet1)->setValue($data->NAMA_PENYELENGGARA);
			$spreadsheet->getActiveSheet()->getCell('L' . $indexSheet1)->setValue($data->TELEPON);

			$data_laporan = $this->models_hais->getLaporanAdmin($data->Propinsi, $bulan, $tahun);
			if (!empty($data_laporan)) {
				$data_laporan = $data_laporan[0];
				$data_orthopedi = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 1);
				$data_seksio_sesaria = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 2);
				$data_apendektomi = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 3);
				$data_herniotomi = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 4);
				$data_katarak = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 5);
				$data_cabg = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 6);
				$data_tjp = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 7);

				$spreadsheet->getActiveSheet()->getCell('D' . $indexSheet1)->setValue($data_laporan->periode);
				$spreadsheet->getActiveSheet()->getCell('E' . $indexSheet1)->setValue(date('j M Y', strtotime($data_laporan->tanggal)));
				$spreadsheet->getActiveSheet()->getCell('M' . $indexSheet1)->setValue($data_orthopedi->kasus_ssi);
				$spreadsheet->getActiveSheet()->getCell('N' . $indexSheet1)->setValue($data_orthopedi->tidak_operasi);
				$spreadsheet->getActiveSheet()->getCell('O' . $indexSheet1)->setValue($data_orthopedi->insiden_ssi);
				$spreadsheet->getActiveSheet()->getCell('P' . $indexSheet1)->setValue($data_seksio_sesaria->kasus_ssi);
				$spreadsheet->getActiveSheet()->getCell('Q' . $indexSheet1)->setValue($data_seksio_sesaria->tidak_operasi);
				$spreadsheet->getActiveSheet()->getCell('R' . $indexSheet1)->setValue($data_seksio_sesaria->insiden_ssi);
				$spreadsheet->getActiveSheet()->getCell('S' . $indexSheet1)->setValue($data_apendektomi->kasus_ssi);
				$spreadsheet->getActiveSheet()->getCell('T' . $indexSheet1)->setValue($data_apendektomi->tidak_operasi);
				$spreadsheet->getActiveSheet()->getCell('U' . $indexSheet1)->setValue($data_apendektomi->insiden_ssi);
				$spreadsheet->getActiveSheet()->getCell('V' . $indexSheet1)->setValue($data_herniotomi->kasus_ssi);
				$spreadsheet->getActiveSheet()->getCell('W' . $indexSheet1)->setValue($data_herniotomi->tidak_operasi);
				$spreadsheet->getActiveSheet()->getCell('X' . $indexSheet1)->setValue($data_herniotomi->insiden_ssi);
				$spreadsheet->getActiveSheet()->getCell('Y' . $indexSheet1)->setValue($data_katarak->kasus_ssi);
				$spreadsheet->getActiveSheet()->getCell('Z' . $indexSheet1)->setValue($data_katarak->tidak_operasi);
				$spreadsheet->getActiveSheet()->getCell('AA' . $indexSheet1)->setValue($data_katarak->insiden_ssi);
				$spreadsheet->getActiveSheet()->getCell('AB' . $indexSheet1)->setValue($data_cabg->kasus_ssi);
				$spreadsheet->getActiveSheet()->getCell('AC' . $indexSheet1)->setValue($data_cabg->tidak_operasi);
				$spreadsheet->getActiveSheet()->getCell('AD' . $indexSheet1)->setValue($data_cabg->insiden_ssi);
				$spreadsheet->getActiveSheet()->getCell('AE' . $indexSheet1)->setValue($data_tjp->kasus_ssi);
				$spreadsheet->getActiveSheet()->getCell('AF' . $indexSheet1)->setValue($data_tjp->tidak_operasi);
				$spreadsheet->getActiveSheet()->getCell('AG' . $indexSheet1)->setValue($data_tjp->insiden_ssi);

				if ($data_orthopedi->kasus_ssi == 0 && $data_orthopedi->tidak_operasi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('N' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('O' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_seksio_sesaria->kasus_ssi == 0 && $data_seksio_sesaria->tidak_operasi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('Q' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('R' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('P' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_apendektomi->kasus_ssi == 0 && $data_apendektomi->tidak_operasi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('T' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('U' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('S' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_herniotomi->kasus_ssi == 0 && $data_herniotomi->tidak_operasi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('W' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('X' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('V' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_katarak->kasus_ssi == 0 && $data_katarak->tidak_operasi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('Z' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AA' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('Y' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_cabg->kasus_ssi == 0 && $data_cabg->tidak_operasi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AC' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AD' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AB' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_tjp->kasus_ssi == 0 && $data_tjp->tidak_operasi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AF' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AG' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AE' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}
			} else {
				$spreadsheet->getActiveSheet()->getCell('D' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('E' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('N' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('O' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('P' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('Q' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('R' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('S' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('T' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('U' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('V' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('W' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('X' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('Y' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('Z' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AA' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AB' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AC' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AD' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AE' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AF' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AG' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('M' . $indexSheet1)->setValue('-');

				$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet1 . ':AG' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80ff0000');
			}

			$spreadsheet->getActiveSheet()->getStyle('A' . $indexSheet1)->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('B' . $indexSheet1 . ':AG' . $indexSheet1)->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('A' . $indexSheet1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('A' . $indexSheet1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('D' . $indexSheet1 . ':E' . $indexSheet1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('D' . $indexSheet1 . ':E' . $indexSheet1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('I' . $indexSheet1 . ':J' . $indexSheet1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('I' . $indexSheet1 . ':J' . $indexSheet1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('L' . $indexSheet1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('L' . $indexSheet1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet1 . ':AG' . $indexSheet1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet1 . ':AG' . $indexSheet1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$indexSheet1++;
			$listData1++;
		}

		// Set Auto Width and Height
		$spreadsheet->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
		// $spreadsheet->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getStyle('M2:AG2')->getAlignment()->setWrapText(true);

		// Rename Sheet Index 1
		$spreadsheet->getActiveSheet()->setTitle('SSI');

		header('Content-Type: application/vnd.openxmlformats- officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
		header('Cache-Control: max-age=0');
		ob_end_clean();
		$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
		$writer->save('php://output');
		die;
	}

	// public function laporan_ipcaf() {
	// 	$data = array();

	// 	$this->load->library('pagination');
	// 	$config['base_url'] = base_url('admin/dashboard_admin/index');
	// 	$this->pagination->initialize($config);
	// 	$this->load->view('admin/dashboard_admin/header');
	// 	$this->load->view('admin/dashboard_admin/sidebar');
	// 	$this->load->view('admin/dashboard_admin/laporan_ipcaf', $data);
	// 	$this->load->view('admin/dashboard_admin/footer');
	// }


	public function laporan_hais_admin()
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
		$config['base_url'] = base_url('admin/dashboard_admin/index');
		$this->pagination->initialize($config);

		$this->load->view('admin/dashboard_admin/header');
		$this->load->view('admin/dashboard_admin/sidebar');
		$this->load->view('admin/dashboard_admin/laporan_hais', $data);
		$this->load->view('admin/dashboard_admin/footer');
	}

	public function laporan_hais()
	{
		$tahun = $this->input->post('tahun', true);

		$data['start'] = 0;
		$data['tahun'] = date('Y');

		if (isset($_POST['filter_data'])) {
			if (!$tahun) {
				$data['data_laporan'] = $this->models_hais->getDataPelaporan($this->session->userdata("kdrs"));
			} else if ($tahun) {
				$data["tahun"] = $tahun;
				$data['data_laporan'] = $this->models_hais->getDataPelaporan($this->session->userdata("kdrs"), null, $tahun);
			}

			if ($tahun === '') {
				$data['data_laporan'] = $this->models_hais->getDataPelaporan($this->session->userdata("kdrs"));
			}
		} else {
			$data['data_laporan'] = $this->models_hais->getDataPelaporan($this->session->userdata("kdrs"));
		}

		$tgl = date('d');
		$bln = date('m');
		if ($tgl <= 10 && $bln > 1) {
			$bln = $bln - 1;
		} else if ($tgl <= 10 && $bln = 1) {
			$bln = 12;
		}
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

		$data['periode'] = $blnDefault;

		// config & init pagination
		$this->load->library('pagination');
		$config['base_url'] = base_url('admin/dashboard_admin/index');
		$this->pagination->initialize($config);

		$this->load->view('admin/dashboard_user/header');
		$this->load->view('admin/dashboard_user/sidebar');
		$this->load->view('admin/dashboard_user/laporan_hais', $data);
		$this->load->view('admin/dashboard_user/footer');
	}

	public function form_laporan_hais($id = null)
	{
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
			CURLOPT_POSTFIELDS => '{
				"userName": "kifly997@gmail.com",
				"password": "nDTC8ycC"
			}',
			CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json'
			),
			CURLOPT_SSL_VERIFYHOST => false,
			CURLOPT_SSL_VERIFYPEER => false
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
					'Authorization: Bearer ' . $token
				),
			));

			$dataResponse = curl_exec($dataCurl);

			curl_close($dataCurl);

			$decodeDataResponse = json_decode($dataResponse, true);

			if ($decodeDataResponse['status'] == 1) {
				$data['data_rs'] = $decodeDataResponse['data'];
			}
		}

		$data['databulan'] = $this->db->query("SELECT * FROM bulan order by id")->result_array();
		$data['datatahun'] = $this->db->query("SELECT * FROM tahun")->result_array();
		$data['monthNow'] = date("n");

		if ($id != null) {
			$data['laporan_hais'] = $this->models_hais->getPelaporanByIdData($id);
		} else {
			$data['laporan_hais'] = array();
			$data['today'] = $this->tgl_indo(date('Y-m-d'));
		}

		$this->load->view('admin/dashboard_user/header');
		$this->load->view('admin/dashboard_user/sidebar');
		if ($id != null) {
			$this->load->view('admin/dashboard_user/form_edit_laporan_hais', $data);
		} else {
			// $tgl = 11;
			// $bln = 2;
			$tgl = date('d');
			$bln = date('m');
			$thnDefault = date('Y');

			if ($tgl <= 10 && $bln > 1) {
				$bln = $bln - 1;
			} else if ($tgl <= 10 && $bln = 1) {
				$bln = 12;
				$thnDefault = $thnDefault - 1;
			}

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

			$data['periode'] = $blnDefault . ' ' . $thnDefault;
			$this->load->view('admin/dashboard_user/form_laporan_hais', $data);
		}
		$this->load->view('admin/dashboard_user/footer');
	}

	public function get_detail_laporan_hais()
	{
		$idData = $this->input->post('idData');
		$tabel = $this->input->post('tabel');
		$data = $this->models_hais->getPelaporanByIdData($idData);
		$datas = array();

		if ($tabel == 'ruangan') {
			$tabel = 'data_hais_detail_ruangan';

			if ($data->ruangan_icu == 1) {
				$datas['data_icu'] = $this->models_hais->getDetailLaporan($idData, $tabel, 'id_ruangan', 6);
			} else {
				$datas['data_icu'] = 'N/A';
			}

			if ($data->ruangan_hcu == 1) {
				$datas['data_hcu'] = $this->models_hais->getDetailLaporan($idData, $tabel, 'id_ruangan', 7);
			} else {
				$datas['data_hcu'] = 'N/A';
			}

			if ($data->ruangan_picu == 1) {
				$datas['data_picu'] = $this->models_hais->getDetailLaporan($idData, $tabel, 'id_ruangan', 11);
			} else {
				$datas['data_picu'] = 'N/A';
			}

			if ($data->ruangan_nicu == 1) {
				$datas['data_nicu'] = $this->models_hais->getDetailLaporan($idData, $tabel, 'id_ruangan', 10);
			} else {
				$datas['data_nicu'] = 'N/A';
			}
		} elseif ($tabel == 'ssi') {
			$tabel = 'data_hais_detail_tindakan_operasi';

			if ($data->apendektomi == 1) {
				$datas['data_apendektomi'] = $this->models_hais->getDetailLaporan($idData, $tabel, 'id_tindakan_operasi', 3);
			} else {
				$datas['data_apendektomi'] = 'N/A';
			}

			if ($data->cabg == 1) {
				$datas['data_cabg'] = $this->models_hais->getDetailLaporan($idData, $tabel, 'id_tindakan_operasi', 6);
			} else {
				$datas['data_cabg'] = 'N/A';
			}

			if ($data->tjp == 1) {
				$datas['data_tjp'] = $this->models_hais->getDetailLaporan($idData, $tabel, 'id_tindakan_operasi', 7);
			} else {
				$datas['data_tjp'] = 'N/A';
			}

			if ($data->herniotomi == 1) {
				$datas['data_herniotomi'] = $this->models_hais->getDetailLaporan($idData, $tabel, 'id_tindakan_operasi', 4);
			} else {
				$datas['data_herniotomi'] = 'N/A';
			}

			if ($data->katarak == 1) {
				$datas['data_katarak'] = $this->models_hais->getDetailLaporan($idData, $tabel, 'id_tindakan_operasi', 5);
			} else {
				$datas['data_katarak'] = 'N/A';
			}

			if ($data->orthopedi == 1) {
				$datas['data_orthopedi'] = $this->models_hais->getDetailLaporan($idData, $tabel, 'id_tindakan_operasi', 1);
			} else {
				$datas['data_orthopedi'] = 'N/A';
			}

			if ($data->seksio_sesaria == 1) {
				$datas['data_seksio_sesaria'] = $this->models_hais->getDetailLaporan($idData, $tabel, 'id_tindakan_operasi', 2);
			} else {
				$datas['data_seksio_sesaria'] = 'N/A';
			}
		}

		echo json_encode($datas);
	}

	public function simpan_laporan_hais()
	{
		$action = $this->model_form->simpan_laporan_hais();

		if ($action) {
			$state = empty($_POST['id']) ? 'new' : 'edit';

			if ($state == 'new') {
				$this->session->set_flashdata('pesan', 'ditambah');
				redirect('admin/laporan_hais');
			} else {
				$this->session->set_flashdata('pesan', 'diupdate');
				redirect('admin/laporan_hais');
			}
		} else {
			$this->session->set_flashdata('pesan', 'gagal');
			redirect('admin/form_laporan_hais');
		}
	}

	public function hapus_laporan_hais()
	{
		$this->models_hais->hapusLaporanHAIs();
	}

	public function rekap_triwulan_user()
	{
		$tahun = $this->input->post('tahun', true);
		$keyword = $this->input->post('keyword-data-rekap');
		if (!is_null($keyword)) { //keyword ada
			$data['keyword-data-rekap'] = $this->input->post('keyword-data-rekap');
			$this->session->set_userdata('keyword-data-rekap', $data['keyword-data-rekap']);
		} else { //keyword-calon-asisten gaada
			$data['keyword-data-rekap'] = $this->session->userdata('keyword-data-rekap');
		}
		if (isset($_POST['search_tahun'])) {
			$data['rekapbulananuser'] = $this->model_triwulan_user->getAllDataRekap($tahun, $keyword);
			//redirect('admin/dashboard_admin', 'refresh');
		}
		$data['start'] = 0;
		$data['data_rs']  = $this->model_triwulan_user->getAllDataRekap($tahun, $keyword);
		//Load library pagination
		$this->load->library('pagination');
		$data['bulan'] = $bulan;
		$data['tahun'] = $tahun;
		//config pagination
		$config['base_url'] = base_url('admin/dashboard_admin/index');
		//initialize pagination
		$this->pagination->initialize($config);
		$this->load->view('admin/dashboard_user/header');
		$this->load->view('admin/dashboard_user/sidebar');
		$this->load->view('admin/dashboard_user/rekaptriwulan', $data);
		$this->load->view('admin/dashboard_user/footer');
	}

	public function rekap_semester()
	{
		$tahun = $this->input->post('tahun', true);
		$bulan = $this->input->post('bulan', true);

		//Load library pagination
		$this->load->library('pagination');
		$data['bulan'] = $bulan != null ? $bulan : date("n");
		$data['tahun'] = $tahun != null ? $tahun : date("Y");
		$data['databulan'] = $this->db->query("SELECT * FROM bulan order by id")->result_array();
		$data['datatahun'] = $this->db->query("SELECT * FROM tahun")->result_array();

		//config pagination
		$config['base_url'] = base_url('admin/dashboard_admin/index');

		//Load library pagination
		$this->load->library('pagination');
		$this->load->view('admin/dashboard_admin/header');
		$this->load->view('admin/dashboard_admin/sidebar');
		$this->load->view('admin/dashboard_admin/rekapsemester', $data);
		$this->load->view('admin/dashboard_admin/footer');
	}

	public function ajax_rekap_semester()
	{
		$datas = $this->ajax_rekap_semester->get_datatables();
		$data = array();
		$no = $_POST['start'];

		foreach ($datas as $dt) {
			$data_kkt_sem_1 = $this->ajax_rekap_semester->getDataSemesterKKT(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_kkt_sem_2 = $this->ajax_rekap_semester->getDataSemesterKKT(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_kpapd_sem_1 = $this->ajax_rekap_semester->getDataSemesterKPAPD(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_kpapd_sem_2 = $this->ajax_rekap_semester->getDataSemesterKPAPD(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_kip_sem_1 = $this->ajax_rekap_semester->getDataSemesterKIP(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_kip_sem_2 = $this->ajax_rekap_semester->getDataSemesterKIP(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_wtsse_sem_1 = $this->ajax_rekap_semester->getDataSemesterWTSSE(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_wtsse_sem_2 = $this->ajax_rekap_semester->getDataSemesterWTSSE(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_wtrj_sem_1 = $this->ajax_rekap_semester->getDataSemesterWTRJ(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_wtrj_sem_2 = $this->ajax_rekap_semester->getDataSemesterWTRJ(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_poe_sem_1 = $this->ajax_rekap_semester->getDataSemesterPOE(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_poe_sem_2 = $this->ajax_rekap_semester->getDataSemesterPOE(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_kwv_sem_1 = $this->ajax_rekap_semester->getDataSemesterKWV(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_kwv_sem_2 = $this->ajax_rekap_semester->getDataSemesterKWV(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_phkl_sem_1 = $this->ajax_rekap_semester->getDataSemesterPHKL(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_phkl_sem_2 = $this->ajax_rekap_semester->getDataSemesterPHKL(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_kpfn_sem_1 = $this->ajax_rekap_semester->getDataSemesterKPFN(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_kpfn_sem_2 = $this->ajax_rekap_semester->getDataSemesterKPFN(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_ktcp_sem_1 = $this->ajax_rekap_semester->getDataSemesterKTCP(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_ktcp_sem_2 = $this->ajax_rekap_semester->getDataSemesterKTCP(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_kupr_sem_1 = $this->ajax_rekap_semester->getDataSemesterKUPR(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_kupr_sem_2 = $this->ajax_rekap_semester->getDataSemesterKUPR(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_kwt_sem_1 = $this->ajax_rekap_semester->getDataSemesterKWT(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_kwt_sem_2 = $this->ajax_rekap_semester->getDataSemesterKWT(2, $dt->rekap_tahun, $dt->rekap_koders);
			$data_kpk_sem_1 = $this->ajax_rekap_semester->getDataSemesterKPK(1, $dt->rekap_tahun, $dt->rekap_koders);
			$data_kpk_sem_2 = $this->ajax_rekap_semester->getDataSemesterKPK(2, $dt->rekap_tahun, $dt->rekap_koders);

			$kkt_sem_1 = 0;
			$kkt_sem_2 = 0;
			$kpapd_sem_1 = 0;
			$kpapd_sem_2 = 0;
			$kip_sem_1 = 0;
			$kip_sem_2 = 0;
			$wtsse_sem_1 = 0;
			$wtsse_sem_2 = 0;
			$wtrj_sem_1 = 0;
			$wtrj_sem_2 = 0;
			$poe_sem_1 = 0;
			$poe_sem_2 = 0;
			$kwv_sem_1 = 0;
			$kwv_sem_2 = 0;
			$phkl_sem_1 = 0;
			$phkl_sem_2 = 0;
			$kpfn_sem_1 = 0;
			$kpfn_sem_2 = 0;
			$ktcp_sem_1 = 0;
			$ktcp_sem_2 = 0;
			$kupr_sem_1 = 0;
			$kupr_sem_2 = 0;
			$kwt_sem_1 = 0;
			$kwt_sem_2 = 0;
			$kpk_sem_1 = 0;
			$kpk_sem_2 = 0;

			if (!empty($data_kkt_sem_1)) {
				foreach ($data_kkt_sem_1 as $sem) {
					$kkt_sem_1 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_kkt_sem_2)) {
				foreach ($data_kkt_sem_2 as $sem) {
					$kkt_sem_2 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_kpapd_sem_1)) {
				foreach ($data_kpapd_sem_1 as $sem) {
					$kpapd_sem_1 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_kpapd_sem_2)) {
				foreach ($data_kpapd_sem_2 as $sem) {
					$kpapd_sem_2 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_kip_sem_1)) {
				foreach ($data_kip_sem_1 as $sem) {
					$kip_sem_1 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_kip_sem_2)) {
				foreach ($data_kip_sem_2 as $sem) {
					$kip_sem_2 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_wtsse_sem_1)) {
				foreach ($data_wtsse_sem_1 as $sem) {
					$wtsse_sem_1 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_wtsse_sem_2)) {
				foreach ($data_wtsse_sem_2 as $sem) {
					$wtsse_sem_2 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_wtrj_sem_1)) {
				foreach ($data_wtrj_sem_1 as $sem) {
					$wtrj_sem_1 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_wtrj_sem_2)) {
				foreach ($data_wtrj_sem_2 as $sem) {
					$wtrj_sem_2 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_poe_sem_1)) {
				foreach ($data_poe_sem_1 as $sem) {
					$poe_sem_1 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_poe_sem_2)) {
				foreach ($data_poe_sem_2 as $sem) {
					$poe_sem_2 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_kwv_sem_1)) {
				foreach ($data_kwv_sem_1 as $sem) {
					$kwv_sem_1 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_kwv_sem_2)) {
				foreach ($data_kwv_sem_2 as $sem) {
					$kwv_sem_2 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_phkl_sem_1)) {
				foreach ($data_phkl_sem_1 as $sem) {
					$phkl_sem_1 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_phkl_sem_2)) {
				foreach ($data_phkl_sem_2 as $sem) {
					$phkl_sem_2 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_kpfn_sem_1)) {
				foreach ($data_kpfn_sem_1 as $sem) {
					$kpfn_sem_1 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_kpfn_sem_2)) {
				foreach ($data_kpfn_sem_2 as $sem) {
					$kpfn_sem_2 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_ktcp_sem_1)) {
				foreach ($data_ktcp_sem_1 as $sem) {
					$ktcp_sem_1 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_ktcp_sem_2)) {
				foreach ($data_ktcp_sem_2 as $sem) {
					$ktcp_sem_2 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_kupr_sem_1)) {
				foreach ($data_kupr_sem_1 as $sem) {
					$kupr_sem_1 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_kupr_sem_2)) {
				foreach ($data_kupr_sem_2 as $sem) {
					$kupr_sem_2 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_kwt_sem_1)) {
				foreach ($data_kwt_sem_1 as $sem) {
					$kwt_sem_1 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_kwt_sem_2)) {
				foreach ($data_kwt_sem_2 as $sem) {
					$kwt_sem_2 = (($sem->num_1 + $sem->num_2 + $sem->num_3 + $sem->num_4 + $sem->num_5 + $sem->num_6) / ($sem->denum_1 + $sem->denum_2 + $sem->denum_3 + $sem->denum_4 + $sem->denum_5 + $sem->denum_6)) * 100;
				}
			}

			if (!empty($data_kpk_sem_1)) {
				foreach ($data_kpk_sem_1 as $sem) {
					$kpk_sem_1 = ($sem->capaian_1 + $sem->capaian_2 + $sem->capaian_3 + $sem->capaian_4 + $sem->capaian_5 + $sem->capaian_6) / 6;
				}
			}

			if (!empty($data_kpk_sem_2)) {
				foreach ($data_kpk_sem_2 as $sem) {
					$kpk_sem_2 = ($sem->capaian_1 + $sem->capaian_2 + $sem->capaian_3 + $sem->capaian_4 + $sem->capaian_5 + $sem->capaian_6) / 6;
				}
			}

			$no++;
			$row = array();

			$row[] = $no;
			$row[] = $dt->rekap_koders;
			$row[] = $dt->data_NAMARS;
			$row[] = $dt->data_ALAMATRS;
			$row[] = $dt->data_KABUPATENRS;
			$row[] = $dt->data_propinsi;
			$row[] = $dt->data_kelas;
			$row[] = $dt->data_jenis;
			$row[] = $dt->data_penyelenggara;
			$row[] = $dt->data_telepon;
			$row[] = $dt->rekap_tahun;
			$row[] = $kkt_sem_1 != 0 ? number_format($kkt_sem_1, ((int) $kkt_sem_1 == $kkt_sem_1 ? 0 : 2), '.', ',') : 0;
			$row[] = $kkt_sem_2 != 0 ? number_format($kkt_sem_2, ((int) $kkt_sem_2 == $kkt_sem_2 ? 0 : 2), '.', ',') : 0;
			$row[] = $kpapd_sem_1 != 0 ? number_format($kpapd_sem_1, ((int) $kpapd_sem_1 == $kpapd_sem_1 ? 0 : 2), '.', ',') : 0;
			$row[] = $kpapd_sem_2 != 0 ? number_format($kpapd_sem_2, ((int) $kpapd_sem_2 == $kpapd_sem_2 ? 0 : 2), '.', ',') : 0;
			$row[] = $kip_sem_1 != 0 ? number_format($kip_sem_1, ((int) $kip_sem_1 == $kip_sem_1 ? 0 : 2), '.', ',') : 0;
			$row[] = $kip_sem_2 != 0 ? number_format($kip_sem_2, ((int) $kip_sem_2 == $kip_sem_2 ? 0 : 2), '.', ',') : 0;
			$row[] = $wtsse_sem_1 != 0 ? number_format($wtsse_sem_1, ((int) $wtsse_sem_1 == $wtsse_sem_1 ? 0 : 2), '.', ',') : 0;
			$row[] = $wtsse_sem_2 != 0 ? number_format($wtsse_sem_2, ((int) $wtsse_sem_2 == $wtsse_sem_2 ? 0 : 2), '.', ',') : 0;
			$row[] = $wtrj_sem_1 != 0 ? number_format($wtrj_sem_1, ((int) $wtrj_sem_1 == $wtrj_sem_1 ? 0 : 2), '.', ',') : 0;
			$row[] = $wtrj_sem_2 != 0 ? number_format($wtrj_sem_2, ((int) $wtrj_sem_2 == $wtrj_sem_2 ? 0 : 2), '.', ',') : 0;
			$row[] = $poe_sem_1 != 0 ? number_format($poe_sem_1, ((int) $poe_sem_1 == $poe_sem_1 ? 0 : 2), '.', ',') : 0;
			$row[] = $poe_sem_2 != 0 ? number_format($poe_sem_2, ((int) $poe_sem_2 == $poe_sem_2 ? 0 : 2), '.', ',') : 0;
			$row[] = $kwv_sem_1 != 0 ? number_format($kwv_sem_1, ((int) $kwv_sem_1 == $kwv_sem_1 ? 0 : 2), '.', ',') : 0;
			$row[] = $kwv_sem_2 != 0 ? number_format($kwv_sem_2, ((int) $kwv_sem_2 == $kwv_sem_2 ? 0 : 2), '.', ',') : 0;
			$row[] = $phkl_sem_1 != 0 ? number_format($phkl_sem_1, ((int) $phkl_sem_1 == $phkl_sem_1 ? 0 : 2), '.', ',') : 0;
			$row[] = $phkl_sem_2 != 0 ? number_format($phkl_sem_2, ((int) $phkl_sem_2 == $phkl_sem_2 ? 0 : 2), '.', ',') : 0;
			$row[] = $kpfn_sem_1 != 0 ? number_format($kpfn_sem_1, ((int) $kpfn_sem_1 == $kpfn_sem_1 ? 0 : 2), '.', ',') : 0;
			$row[] = $kpfn_sem_2 != 0 ? number_format($kpfn_sem_2, ((int) $kpfn_sem_2 == $kpfn_sem_2 ? 0 : 2), '.', ',') : 0;
			$row[] = $ktcp_sem_1 != 0 ? number_format($ktcp_sem_1, ((int) $ktcp_sem_1 == $ktcp_sem_1 ? 0 : 2), '.', ',') : 0;
			$row[] = $ktcp_sem_2 != 0 ? number_format($ktcp_sem_2, ((int) $ktcp_sem_2 == $ktcp_sem_2 ? 0 : 2), '.', ',') : 0;
			$row[] = $kupr_sem_1 != 0 ? number_format($kupr_sem_1, ((int) $kupr_sem_1 == $kupr_sem_1 ? 0 : 2), '.', ',') : 0;
			$row[] = $kupr_sem_2 != 0 ? number_format($kupr_sem_2, ((int) $kupr_sem_2 == $kupr_sem_2 ? 0 : 2), '.', ',') : 0;
			$row[] = $kwt_sem_1 != 0 ? number_format($kwt_sem_1, ((int) $kwt_sem_1 == $kwt_sem_1 ? 0 : 2), '.', ',') : 0;
			$row[] = $kwt_sem_2 != 0 ? number_format($kwt_sem_2, ((int) $kwt_sem_2 == $kwt_sem_2 ? 0 : 2), '.', ',') : 0;
			$row[] = $kpk_sem_1 != 0 ? number_format($kpk_sem_1, ((int) $kpk_sem_1 == $kpk_sem_1 ? 0 : 2), '.', ',') : 0;
			$row[] = $kpk_sem_2 != 0 ? number_format($kpk_sem_2, ((int) $kpk_sem_2 == $kpk_sem_2 ? 0 : 2), '.', ',') : 0;

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->ajax_rekap_semester->count_all(),
			"recordsFiltered" => $this->ajax_rekap_semester->count_filtered(),
			"data" => $data
		);

		echo json_encode($output);
	}

	public function rekap_semester_user()
	{
		$tahun = $this->input->post('tahun', true);
		$keyword = $this->input->post('keyword-data-rekap');
		if (!is_null($keyword)) { //keyword ada
			$data['keyword-data-rekap'] = $this->input->post('keyword-data-rekap');
			$this->session->set_userdata('keyword-data-rekap', $data['keyword-data-rekap']);
		} else { //keyword-calon-asisten gaada
			$data['keyword-data-rekap'] = $this->session->userdata('keyword-data-rekap');
		}
		if (isset($_POST['search_tahun'])) {
			$data['rekapbulananuser'] = $this->model_bulanan_user->getAllDataRekap($tahun, $keyword);
			//redirect('admin/dashboard_admin', 'refresh');
		}
		$data['start'] = 0;
		$data['data_rs']  = $this->model_semester_user->getAllDataRekap($tahun, $keyword);
		//Load library pagination
		$this->load->library('pagination');

		$data['tahun'] = $tahun;

		//config pagination
		$config['base_url'] = base_url('admin/dashboard_admin/index');
		//initialize pagination
		$this->pagination->initialize($config);
		$this->load->view('admin/dashboard_user/header');
		$this->load->view('admin/dashboard_user/sidebar');
		$this->load->view('admin/dashboard_user/rekapsemester', $data);
		$this->load->view('admin/dashboard_user/footer');
	}

	public function rekap_tahunan()
	{
		// $data_rs =$this->model_tahunan_user->getAllDataRekap($bulan, $keyword);
		// $data['data_rs']  = $this->model_tahunan_user->getAllDataRekap($bulan, $keyword);
		$tahun = $this->input->post('tahun', true);
		$bulan = $this->input->post('bulan', true);

		$this->load->library('pagination');
		$data['bulan'] = $bulan != null ? $bulan : date("n");
		$data['tahun'] = $tahun != null ? $tahun : date("Y");
		$data['databulan'] = $this->db->query("SELECT * FROM bulan order by id")->result_array();
		$data['datatahun'] = $this->db->query("SELECT * FROM tahun")->result_array();

		//config pagination
		$config['base_url'] = base_url('admin/dashboard_admin/index');
		//initialize pagination
		$this->pagination->initialize($config);
		$this->load->view('admin/dashboard_admin/header');
		$this->load->view('admin/dashboard_admin/sidebar');
		$this->load->view('admin/dashboard_admin/rekaptahunan', $data);
		$this->load->view('admin/dashboard_admin/footer');
	}

	public function rekap_tahunan_user()
	{
		$keyword = $this->input->post('keyword-data-rekap');
		if (!is_null($keyword)) { //keyword ada
			$data['keyword-data-rekap'] = $this->input->post('keyword-data-rekap');
			$this->session->set_userdata('keyword-data-rekap', $data['keyword-data-rekap']);
		} else { //keyword-calon-asisten gaada
			$data['keyword-data-rekap'] = $this->session->userdata('keyword-data-rekap');
		}

		$data['datatahun'] = $this->db->query("SELECT * FROM tahun")->result_array();

		if (isset($_POST['search_tahun'])) {
			$data['tahunAwal'] = $this->input->post('tahun_awal', true);
			$data['tahunAkhir'] = $this->input->post('tahun_akhir', true);
			$data['data_rs']  = $this->model_tahunan_user->getAllRekapTahunan($data['tahunAwal'], $data['tahunAkhir']);
		} else {
			$tahunAwal = 0;
			$tahunAkhir = 0;
			$data['data_rs']  = $this->model_tahunan_user->getAllRekapTahunan();
		}

		// echo '<pre>';
		// print_r($data['data_rs']);
		// echo '</pre>';
		// exit;
		$data['start'] = 0;
		//Load library pagination
		$this->load->library('pagination');
		$data['tahun'] = $tahun;
		//config pagination
		$config['base_url'] = base_url('admin/dashboard_user/index');
		//initialize pagination
		$this->pagination->initialize($config);
		$this->load->view('admin/dashboard_user/header');
		$this->load->view('admin/dashboard_user/sidebar');
		$this->load->view('admin/dashboard_user/rekaptahunan', $data);
		$this->load->view('admin/dashboard_user/footer');
	}

	public function ajax_rekap_tahunan()
	{
		// ini_set('max_input_vars', 10000);
		$datas = $this->ajax_rekap_tahunan->get_datatables();
		$data = array();
		$no = $_POST['start'];

		foreach ($datas as $dt) {
			$no++;
			$row = array();

			$kkt[0] = $this->ajax_rekap_tahunan->getCapaianBulanan('kkt', $dt->rekap_koders, '1', $dt->rekap_tahun);
			$kkt[1] = $this->ajax_rekap_tahunan->getCapaianBulanan('kkt', $dt->rekap_koders, '2', $dt->rekap_tahun);
			$kkt[2] = $this->ajax_rekap_tahunan->getCapaianBulanan('kkt', $dt->rekap_koders, '3', $dt->rekap_tahun);
			$kkt[3] = $this->ajax_rekap_tahunan->getCapaianBulanan('kkt', $dt->rekap_koders, '4', $dt->rekap_tahun);
			$kkt[4] = $this->ajax_rekap_tahunan->getCapaianBulanan('kkt', $dt->rekap_koders, '5', $dt->rekap_tahun);
			$kkt[5] = $this->ajax_rekap_tahunan->getCapaianBulanan('kkt', $dt->rekap_koders, '6', $dt->rekap_tahun);
			$kkt[6] = $this->ajax_rekap_tahunan->getCapaianBulanan('kkt', $dt->rekap_koders, '7', $dt->rekap_tahun);
			$kkt[7] = $this->ajax_rekap_tahunan->getCapaianBulanan('kkt', $dt->rekap_koders, '8', $dt->rekap_tahun);
			$kkt[8] = $this->ajax_rekap_tahunan->getCapaianBulanan('kkt', $dt->rekap_koders, '9', $dt->rekap_tahun);
			$kkt[9] = $this->ajax_rekap_tahunan->getCapaianBulanan('kkt', $dt->rekap_koders, '10', $dt->rekap_tahun);
			$kkt[10] = $this->ajax_rekap_tahunan->getCapaianBulanan('kkt', $dt->rekap_koders, '11', $dt->rekap_tahun);
			$kkt[11] = $this->ajax_rekap_tahunan->getCapaianBulanan('kkt', $dt->rekap_koders, '12', $dt->rekap_tahun);
			// $kkt = $this->ajax_rekap_tahunan->getRekapTahunan('kkt', $dt->rekap_tahun, $dt->rekap_koders);
			// $kkt = 0;
			$kktNum = 0;
			$kktDenum = 0;
			for ($a = 0; $a <= 11; $a++) {
				if (!empty($kkt[$a])) {
					$kktNum += $kkt[$a]->numerator;
					$kktDenum += $kkt[$a]->denumerator;
				}
			}
			// $kkt = ($kktNum / $kktDenum) * 100;
			$kkt_tahunan = ($kktNum / $kktDenum) * 100;

			$kpapd[0] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpapd', $dt->rekap_koders, '1', $dt->rekap_tahun);
			$kpapd[1] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpapd', $dt->rekap_koders, '2', $dt->rekap_tahun);
			$kpapd[2] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpapd', $dt->rekap_koders, '3', $dt->rekap_tahun);
			$kpapd[3] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpapd', $dt->rekap_koders, '4', $dt->rekap_tahun);
			$kpapd[4] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpapd', $dt->rekap_koders, '5', $dt->rekap_tahun);
			$kpapd[5] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpapd', $dt->rekap_koders, '6', $dt->rekap_tahun);
			$kpapd[6] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpapd', $dt->rekap_koders, '7', $dt->rekap_tahun);
			$kpapd[7] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpapd', $dt->rekap_koders, '8', $dt->rekap_tahun);
			$kpapd[8] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpapd', $dt->rekap_koders, '9', $dt->rekap_tahun);
			$kpapd[9] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpapd', $dt->rekap_koders, '10', $dt->rekap_tahun);
			$kpapd[10] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpapd', $dt->rekap_koders, '11', $dt->rekap_tahun);
			$kpapd[11] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpapd', $dt->rekap_koders, '12', $dt->rekap_tahun);
			// $kpapd = $this->ajax_rekap_tahunan->getRekapTahunan('kpapd', $dt->rekap_tahun, $dt->rekap_koders);
			// $kpapd = 0;
			$kpapdNum = 0;
			$kpapdDenum = 0;
			for ($a = 0; $a <= 11; $a++) {
				if (!empty($kpapd[$a])) {
					$kpapdNum += $kpapd[$a]->numerator;
					$kpapdDenum += $kpapd[$a]->denumerator;
				}
			}
			// $kpapd = ($kpapdNum / $kpapdDenum) * 100;
			$kpapd_tahunan = ($kpapdNum / $kpapdDenum) * 100;

			$kip[0] = $this->ajax_rekap_tahunan->getCapaianBulanan('kip', $dt->rekap_koders, '1', $dt->rekap_tahun);
			$kip[1] = $this->ajax_rekap_tahunan->getCapaianBulanan('kip', $dt->rekap_koders, '2', $dt->rekap_tahun);
			$kip[2] = $this->ajax_rekap_tahunan->getCapaianBulanan('kip', $dt->rekap_koders, '3', $dt->rekap_tahun);
			$kip[3] = $this->ajax_rekap_tahunan->getCapaianBulanan('kip', $dt->rekap_koders, '4', $dt->rekap_tahun);
			$kip[4] = $this->ajax_rekap_tahunan->getCapaianBulanan('kip', $dt->rekap_koders, '5', $dt->rekap_tahun);
			$kip[5] = $this->ajax_rekap_tahunan->getCapaianBulanan('kip', $dt->rekap_koders, '6', $dt->rekap_tahun);
			$kip[6] = $this->ajax_rekap_tahunan->getCapaianBulanan('kip', $dt->rekap_koders, '7', $dt->rekap_tahun);
			$kip[7] = $this->ajax_rekap_tahunan->getCapaianBulanan('kip', $dt->rekap_koders, '8', $dt->rekap_tahun);
			$kip[8] = $this->ajax_rekap_tahunan->getCapaianBulanan('kip', $dt->rekap_koders, '9', $dt->rekap_tahun);
			$kip[9] = $this->ajax_rekap_tahunan->getCapaianBulanan('kip', $dt->rekap_koders, '10', $dt->rekap_tahun);
			$kip[10] = $this->ajax_rekap_tahunan->getCapaianBulanan('kip', $dt->rekap_koders, '11', $dt->rekap_tahun);
			$kip[11] = $this->ajax_rekap_tahunan->getCapaianBulanan('kip', $dt->rekap_koders, '12', $dt->rekap_tahun);
			// $kip = $this->ajax_rekap_tahunan->getRekapTahunan('kip', $dt->rekap_tahun, $dt->rekap_koders);
			// $kip = 0;
			$kipNum = 0;
			$kipDenum = 0;
			for ($a = 0; $a <= 11; $a++) {
				if (!empty($kip[$a])) {
					$kipNum += $kip[$a]->numerator;
					$kipDenum += $kip[$a]->denumerator;
				}
			}
			// $kip = ($kipNum / $kipDenum) * 100;
			$kip_tahunan = ($kipNum / $kipDenum) * 100;

			$wtsse[0] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtsse', $dt->rekap_koders, '1', $dt->rekap_tahun);
			$wtsse[1] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtsse', $dt->rekap_koders, '2', $dt->rekap_tahun);
			$wtsse[2] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtsse', $dt->rekap_koders, '3', $dt->rekap_tahun);
			$wtsse[3] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtsse', $dt->rekap_koders, '4', $dt->rekap_tahun);
			$wtsse[4] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtsse', $dt->rekap_koders, '5', $dt->rekap_tahun);
			$wtsse[5] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtsse', $dt->rekap_koders, '6', $dt->rekap_tahun);
			$wtsse[6] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtsse', $dt->rekap_koders, '7', $dt->rekap_tahun);
			$wtsse[7] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtsse', $dt->rekap_koders, '8', $dt->rekap_tahun);
			$wtsse[8] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtsse', $dt->rekap_koders, '9', $dt->rekap_tahun);
			$wtsse[9] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtsse', $dt->rekap_koders, '10', $dt->rekap_tahun);
			$wtsse[10] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtsse', $dt->rekap_koders, '11', $dt->rekap_tahun);
			$wtsse[11] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtsse', $dt->rekap_koders, '12', $dt->rekap_tahun);
			// $wtsse = $this->ajax_rekap_tahunan->getRekapTahunan('wtsse', $dt->rekap_tahun, $dt->rekap_koders);
			// $wtsse = 0;
			$wtsseNum = 0;
			$wtsseDenum = 0;
			for ($a = 0; $a <= 11; $a++) {
				if (!empty($wtsse[$a])) {
					$wtsseNum += $wtsse[$a]->numerator;
					$wtsseDenum += $wtsse[$a]->denumerator;
				}
			}
			// $wtsse = ($wtsseNum / $wtsseDenum) * 100;
			$wtsse_tahunan = ($wtsseNum / $wtsseDenum) * 100;

			$wtrj[0] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtrj', $dt->rekap_koders, '1', $dt->rekap_tahun);
			$wtrj[1] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtrj', $dt->rekap_koders, '2', $dt->rekap_tahun);
			$wtrj[2] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtrj', $dt->rekap_koders, '3', $dt->rekap_tahun);
			$wtrj[3] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtrj', $dt->rekap_koders, '4', $dt->rekap_tahun);
			$wtrj[4] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtrj', $dt->rekap_koders, '5', $dt->rekap_tahun);
			$wtrj[5] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtrj', $dt->rekap_koders, '6', $dt->rekap_tahun);
			$wtrj[6] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtrj', $dt->rekap_koders, '7', $dt->rekap_tahun);
			$wtrj[7] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtrj', $dt->rekap_koders, '8', $dt->rekap_tahun);
			$wtrj[8] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtrj', $dt->rekap_koders, '9', $dt->rekap_tahun);
			$wtrj[9] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtrj', $dt->rekap_koders, '10', $dt->rekap_tahun);
			$wtrj[10] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtrj', $dt->rekap_koders, '11', $dt->rekap_tahun);
			$wtrj[11] = $this->ajax_rekap_tahunan->getCapaianBulanan('wtrj', $dt->rekap_koders, '12', $dt->rekap_tahun);
			// $wtrj = $this->ajax_rekap_tahunan->getRekapTahunan('wtrj', $dt->rekap_tahun, $dt->rekap_koders);
			// $wtrj = 0;
			$wtrjNum = 0;
			$wtrjDenum = 0;
			for ($a = 0; $a <= 11; $a++) {
				if (!empty($wtrj[$a])) {
					$wtrjNum += $wtrj[$a]->numerator;
					$wtrjDenum += $wtrj[$a]->denumerator;
				}
			}
			// $wtrj = ($wtrjNum / $wtrjDenum) * 100;
			$wtrj_tahunan = ($wtrjNum / $wtrjDenum) * 100;

			$poe[0] = $this->ajax_rekap_tahunan->getCapaianBulanan('poe', $dt->rekap_koders, '1', $dt->rekap_tahun);
			$poe[1] = $this->ajax_rekap_tahunan->getCapaianBulanan('poe', $dt->rekap_koders, '2', $dt->rekap_tahun);
			$poe[2] = $this->ajax_rekap_tahunan->getCapaianBulanan('poe', $dt->rekap_koders, '3', $dt->rekap_tahun);
			$poe[3] = $this->ajax_rekap_tahunan->getCapaianBulanan('poe', $dt->rekap_koders, '4', $dt->rekap_tahun);
			$poe[4] = $this->ajax_rekap_tahunan->getCapaianBulanan('poe', $dt->rekap_koders, '5', $dt->rekap_tahun);
			$poe[5] = $this->ajax_rekap_tahunan->getCapaianBulanan('poe', $dt->rekap_koders, '6', $dt->rekap_tahun);
			$poe[6] = $this->ajax_rekap_tahunan->getCapaianBulanan('poe', $dt->rekap_koders, '7', $dt->rekap_tahun);
			$poe[7] = $this->ajax_rekap_tahunan->getCapaianBulanan('poe', $dt->rekap_koders, '8', $dt->rekap_tahun);
			$poe[8] = $this->ajax_rekap_tahunan->getCapaianBulanan('poe', $dt->rekap_koders, '9', $dt->rekap_tahun);
			$poe[9] = $this->ajax_rekap_tahunan->getCapaianBulanan('poe', $dt->rekap_koders, '10', $dt->rekap_tahun);
			$poe[10] = $this->ajax_rekap_tahunan->getCapaianBulanan('poe', $dt->rekap_koders, '11', $dt->rekap_tahun);
			$poe[11] = $this->ajax_rekap_tahunan->getCapaianBulanan('poe', $dt->rekap_koders, '12', $dt->rekap_tahun);
			// $poe = $this->ajax_rekap_tahunan->getRekapTahunan('poe', $dt->rekap_tahun, $dt->rekap_koders);
			// $poe = 0;
			$poeNum = 0;
			$poeDenum = 0;
			for ($a = 0; $a <= 11; $a++) {
				if (!empty($poe[$a])) {
					$poeNum += $poe[$a]->numerator;
					$poeDenum += $poe[$a]->denumerator;
				}
			}
			// $poe = ($poeNum / $poeDenum) * 100;
			$poe_tahunan = ($poeNum / $poeDenum) * 100;

			$kwv[0] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwv', $dt->rekap_koders, '1', $dt->rekap_tahun);
			$kwv[1] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwv', $dt->rekap_koders, '2', $dt->rekap_tahun);
			$kwv[2] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwv', $dt->rekap_koders, '3', $dt->rekap_tahun);
			$kwv[3] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwv', $dt->rekap_koders, '4', $dt->rekap_tahun);
			$kwv[4] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwv', $dt->rekap_koders, '5', $dt->rekap_tahun);
			$kwv[5] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwv', $dt->rekap_koders, '6', $dt->rekap_tahun);
			$kwv[6] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwv', $dt->rekap_koders, '7', $dt->rekap_tahun);
			$kwv[7] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwv', $dt->rekap_koders, '8', $dt->rekap_tahun);
			$kwv[8] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwv', $dt->rekap_koders, '9', $dt->rekap_tahun);
			$kwv[9] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwv', $dt->rekap_koders, '10', $dt->rekap_tahun);
			$kwv[10] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwv', $dt->rekap_koders, '11', $dt->rekap_tahun);
			$kwv[11] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwv', $dt->rekap_koders, '12', $dt->rekap_tahun);
			// $kwv = $this->ajax_rekap_tahunan->getRekapTahunan('kwv', $dt->rekap_tahun, $dt->rekap_koders);
			// $kwv = 0;
			$kwvNum = 0;
			$kwvDenum = 0;
			for ($a = 0; $a <= 11; $a++) {
				if (!empty($kwv[$a])) {
					$kwvNum += $kwv[$a]->numerator;
					$kwvDenum += $kwv[$a]->denumerator;
				}
			}
			// $kwv = ($kwvNum / $kwvDenum) * 100;
			$kwv_tahunan = ($kwvNum / $kwvDenum) * 100;

			$phkl[0] = $this->ajax_rekap_tahunan->getCapaianBulanan('phkl', $dt->rekap_koders, '1', $dt->rekap_tahun);
			$phkl[1] = $this->ajax_rekap_tahunan->getCapaianBulanan('phkl', $dt->rekap_koders, '2', $dt->rekap_tahun);
			$phkl[2] = $this->ajax_rekap_tahunan->getCapaianBulanan('phkl', $dt->rekap_koders, '3', $dt->rekap_tahun);
			$phkl[3] = $this->ajax_rekap_tahunan->getCapaianBulanan('phkl', $dt->rekap_koders, '4', $dt->rekap_tahun);
			$phkl[4] = $this->ajax_rekap_tahunan->getCapaianBulanan('phkl', $dt->rekap_koders, '5', $dt->rekap_tahun);
			$phkl[5] = $this->ajax_rekap_tahunan->getCapaianBulanan('phkl', $dt->rekap_koders, '6', $dt->rekap_tahun);
			$phkl[6] = $this->ajax_rekap_tahunan->getCapaianBulanan('phkl', $dt->rekap_koders, '7', $dt->rekap_tahun);
			$phkl[7] = $this->ajax_rekap_tahunan->getCapaianBulanan('phkl', $dt->rekap_koders, '8', $dt->rekap_tahun);
			$phkl[8] = $this->ajax_rekap_tahunan->getCapaianBulanan('phkl', $dt->rekap_koders, '9', $dt->rekap_tahun);
			$phkl[9] = $this->ajax_rekap_tahunan->getCapaianBulanan('phkl', $dt->rekap_koders, '10', $dt->rekap_tahun);
			$phkl[10] = $this->ajax_rekap_tahunan->getCapaianBulanan('phkl', $dt->rekap_koders, '11', $dt->rekap_tahun);
			$phkl[11] = $this->ajax_rekap_tahunan->getCapaianBulanan('phkl', $dt->rekap_koders, '12', $dt->rekap_tahun);
			// $phkl = $this->ajax_rekap_tahunan->getRekapTahunan('phkl', $dt->rekap_tahun, $dt->rekap_koders);
			// $phkl = 0;
			$phklNum = 0;
			$phklDenum = 0;
			for ($a = 0; $a <= 11; $a++) {
				if (!empty($phkl[$a])) {
					$phklNum += $phkl[$a]->numerator;
					$phklDenum += $phkl[$a]->denumerator;
				}
			}
			// $phkl = ($phklNum / $phklDenum) * 100;
			$phkl_tahunan = ($phklNum / $phklDenum) * 100;

			$kpfn_kpf[0] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpfn_kpf', $dt->rekap_koders, '1', $dt->rekap_tahun);
			$kpfn_kpf[1] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpfn_kpf', $dt->rekap_koders, '2', $dt->rekap_tahun);
			$kpfn_kpf[2] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpfn_kpf', $dt->rekap_koders, '3', $dt->rekap_tahun);
			$kpfn_kpf[3] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpfn_kpf', $dt->rekap_koders, '4', $dt->rekap_tahun);
			$kpfn_kpf[4] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpfn_kpf', $dt->rekap_koders, '5', $dt->rekap_tahun);
			$kpfn_kpf[5] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpfn_kpf', $dt->rekap_koders, '6', $dt->rekap_tahun);
			$kpfn_kpf[6] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpfn_kpf', $dt->rekap_koders, '7', $dt->rekap_tahun);
			$kpfn_kpf[7] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpfn_kpf', $dt->rekap_koders, '8', $dt->rekap_tahun);
			$kpfn_kpf[8] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpfn_kpf', $dt->rekap_koders, '9', $dt->rekap_tahun);
			$kpfn_kpf[9] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpfn_kpf', $dt->rekap_koders, '10', $dt->rekap_tahun);
			$kpfn_kpf[10] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpfn_kpf', $dt->rekap_koders, '11', $dt->rekap_tahun);
			$kpfn_kpf[11] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpfn_kpf', $dt->rekap_koders, '12', $dt->rekap_tahun);
			// $kpfn_kpf = $this->ajax_rekap_tahunan->getRekapTahunan('kpfn_kpf', $dt->rekap_tahun, $dt->rekap_koders);
			// $kpfn_kpf = 0;
			$kpfn_kpfNum = 0;
			$kpfn_kpfDenum = 0;
			for ($a = 0; $a <= 11; $a++) {
				if (!empty($kpfn_kpf[$a])) {
					$kpfn_kpfNum += $kpfn_kpf[$a]->numerator;
					$kpfn_kpfDenum += $kpfn_kpf[$a]->denumerator;
				}
			}
			// $kpfn_kpf = ($kpfn_kpfNum / $kpfn_kpfDenum) * 100;
			$kpfn_kpf_tahunan = ($kpfn_kpfNum / $kpfn_kpfDenum) * 100;

			$ktcp[0] = $this->ajax_rekap_tahunan->getCapaianBulanan('ktcp', $dt->rekap_koders, '1', $dt->rekap_tahun);
			$ktcp[1] = $this->ajax_rekap_tahunan->getCapaianBulanan('ktcp', $dt->rekap_koders, '2', $dt->rekap_tahun);
			$ktcp[2] = $this->ajax_rekap_tahunan->getCapaianBulanan('ktcp', $dt->rekap_koders, '3', $dt->rekap_tahun);
			$ktcp[3] = $this->ajax_rekap_tahunan->getCapaianBulanan('ktcp', $dt->rekap_koders, '4', $dt->rekap_tahun);
			$ktcp[4] = $this->ajax_rekap_tahunan->getCapaianBulanan('ktcp', $dt->rekap_koders, '5', $dt->rekap_tahun);
			$ktcp[5] = $this->ajax_rekap_tahunan->getCapaianBulanan('ktcp', $dt->rekap_koders, '6', $dt->rekap_tahun);
			$ktcp[6] = $this->ajax_rekap_tahunan->getCapaianBulanan('ktcp', $dt->rekap_koders, '7', $dt->rekap_tahun);
			$ktcp[7] = $this->ajax_rekap_tahunan->getCapaianBulanan('ktcp', $dt->rekap_koders, '8', $dt->rekap_tahun);
			$ktcp[8] = $this->ajax_rekap_tahunan->getCapaianBulanan('ktcp', $dt->rekap_koders, '9', $dt->rekap_tahun);
			$ktcp[9] = $this->ajax_rekap_tahunan->getCapaianBulanan('ktcp', $dt->rekap_koders, '10', $dt->rekap_tahun);
			$ktcp[10] = $this->ajax_rekap_tahunan->getCapaianBulanan('ktcp', $dt->rekap_koders, '11', $dt->rekap_tahun);
			$ktcp[11] = $this->ajax_rekap_tahunan->getCapaianBulanan('ktcp', $dt->rekap_koders, '12', $dt->rekap_tahun);
			// $ktcp = $this->ajax_rekap_tahunan->getRekapTahunan('ktcp', $dt->rekap_tahun, $dt->rekap_koders);
			// $ktcp = 0;
			$ktcpNum = 0;
			$ktcpDenum = 0;
			for ($a = 0; $a <= 11; $a++) {
				if (!empty($ktcp[$a])) {
					$ktcpNum += $ktcp[$a]->numerator;
					$ktcpDenum += $ktcp[$a]->denumerator;
				}
			}
			// $ktcp = ($ktcpNum / $ktcpDenum) * 100;
			$ktcp_tahunan = ($ktcpNum / $ktcpDenum) * 100;

			$kupr[0] = $this->ajax_rekap_tahunan->getCapaianBulanan('kupr', $dt->rekap_koders, '1', $dt->rekap_tahun);
			$kupr[1] = $this->ajax_rekap_tahunan->getCapaianBulanan('kupr', $dt->rekap_koders, '2', $dt->rekap_tahun);
			$kupr[2] = $this->ajax_rekap_tahunan->getCapaianBulanan('kupr', $dt->rekap_koders, '3', $dt->rekap_tahun);
			$kupr[3] = $this->ajax_rekap_tahunan->getCapaianBulanan('kupr', $dt->rekap_koders, '4', $dt->rekap_tahun);
			$kupr[4] = $this->ajax_rekap_tahunan->getCapaianBulanan('kupr', $dt->rekap_koders, '5', $dt->rekap_tahun);
			$kupr[5] = $this->ajax_rekap_tahunan->getCapaianBulanan('kupr', $dt->rekap_koders, '6', $dt->rekap_tahun);
			$kupr[6] = $this->ajax_rekap_tahunan->getCapaianBulanan('kupr', $dt->rekap_koders, '7', $dt->rekap_tahun);
			$kupr[7] = $this->ajax_rekap_tahunan->getCapaianBulanan('kupr', $dt->rekap_koders, '8', $dt->rekap_tahun);
			$kupr[8] = $this->ajax_rekap_tahunan->getCapaianBulanan('kupr', $dt->rekap_koders, '9', $dt->rekap_tahun);
			$kupr[9] = $this->ajax_rekap_tahunan->getCapaianBulanan('kupr', $dt->rekap_koders, '10', $dt->rekap_tahun);
			$kupr[10] = $this->ajax_rekap_tahunan->getCapaianBulanan('kupr', $dt->rekap_koders, '11', $dt->rekap_tahun);
			$kupr[11] = $this->ajax_rekap_tahunan->getCapaianBulanan('kupr', $dt->rekap_koders, '12', $dt->rekap_tahun);
			// $kupr = $this->ajax_rekap_tahunan->getRekapTahunan('kupr', $dt->rekap_tahun, $dt->rekap_koders);
			// $kupr = 0;
			$kuprNum = 0;
			$kuprDenum = 0;
			for ($a = 0; $a <= 11; $a++) {
				if (!empty($kupr[$a])) {
					$kuprNum += $kupr[$a]->numerator;
					$kuprDenum += $kupr[$a]->denumerator;
				}
			}
			// $kupr = ($kuprNum / $kuprDenum) * 100;
			$kupr_tahunan = ($kuprNum / $kuprDenum) * 100;

			$kwt[0] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwt', $dt->rekap_koders, '1', $dt->rekap_tahun);
			$kwt[1] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwt', $dt->rekap_koders, '2', $dt->rekap_tahun);
			$kwt[2] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwt', $dt->rekap_koders, '3', $dt->rekap_tahun);
			$kwt[3] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwt', $dt->rekap_koders, '4', $dt->rekap_tahun);
			$kwt[4] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwt', $dt->rekap_koders, '5', $dt->rekap_tahun);
			$kwt[5] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwt', $dt->rekap_koders, '6', $dt->rekap_tahun);
			$kwt[6] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwt', $dt->rekap_koders, '7', $dt->rekap_tahun);
			$kwt[7] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwt', $dt->rekap_koders, '8', $dt->rekap_tahun);
			$kwt[8] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwt', $dt->rekap_koders, '9', $dt->rekap_tahun);
			$kwt[9] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwt', $dt->rekap_koders, '10', $dt->rekap_tahun);
			$kwt[10] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwt', $dt->rekap_koders, '11', $dt->rekap_tahun);
			$kwt[11] = $this->ajax_rekap_tahunan->getCapaianBulanan('kwt', $dt->rekap_koders, '12', $dt->rekap_tahun);
			// $kwt = $this->ajax_rekap_tahunan->getRekapTahunan('kwt', $dt->rekap_tahun, $dt->rekap_koders);
			// $kwt = 0;
			$kwtNum = 0;
			$kwtDenum = 0;
			for ($a = 0; $a <= 11; $a++) {
				if (!empty($kwt[$a])) {
					$kwtNum += $kwt[$a]->numerator;
					$kwtDenum += $kwt[$a]->denumerator;
				}
			}
			// $kwt = ($kwtNum / $kwtDenum) * 100;
			$kwt_tahunan = ($kwtNum / $kwtDenum) * 100;

			// $kpk[0] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', $dt->rekap_koders, '1', $dt->rekap_tahun);
			// $kpk[1] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', $dt->rekap_koders, '2', $dt->rekap_tahun);
			// $kpk[2] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', $dt->rekap_koders, '3', $dt->rekap_tahun);
			// $kpk[3] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', $dt->rekap_koders, '4', $dt->rekap_tahun);
			// $kpk[4] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', $dt->rekap_koders, '5', $dt->rekap_tahun);
			// $kpk[5] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', $dt->rekap_koders, '6', $dt->rekap_tahun);
			// $kpk[6] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', $dt->rekap_koders, '7', $dt->rekap_tahun);
			// $kpk[7] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', $dt->rekap_koders, '8', $dt->rekap_tahun);
			// $kpk[8] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', $dt->rekap_koders, '9', $dt->rekap_tahun);
			// $kpk[9] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', $dt->rekap_koders, '10', $dt->rekap_tahun);
			// $kpk[10] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', $dt->rekap_koders, '11', $dt->rekap_tahun);
			// $kpk[11] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', $dt->rekap_koders, '12', $dt->rekap_tahun);
			// $kpk_total = 0;

			// for ($a = 0; $a <= 11; $a++) {
			// 	if (!empty($kpk[$a])) {
			// 		$kpk_total += $kpk[$a]->capaian;
			// 	}
			// }

			// $kpk_tahunan = ($kpk_total / 2) * 100;

			$row[] = $no;
			$row[] = $dt->rekap_koders;
			$row[] = $dt->data_NAMARS;
			$row[] = $dt->data_ALAMATRS;
			$row[] = $dt->data_KABUPATENRS;
			$row[] = $dt->data_propinsi;
			$row[] = $dt->data_kelas;
			$row[] = $dt->data_jenis;
			$row[] = $dt->data_penyelenggara;
			$row[] = $dt->data_telepon;
			$row[] = $dt->rekap_tahun;
			$row[] = isset($kkt[0]->capaian) ? $kkt[0]->capaian : '-';
			$row[] = isset($kkt[1]->capaian) ? $kkt[1]->capaian : '-';
			$row[] = isset($kkt[2]->capaian) ? $kkt[2]->capaian : '-';
			$row[] = isset($kkt[3]->capaian) ? $kkt[3]->capaian : '-';
			$row[] = isset($kkt[4]->capaian) ? $kkt[4]->capaian : '-';
			$row[] = isset($kkt[5]->capaian) ? $kkt[5]->capaian : '-';
			$row[] = isset($kkt[6]->capaian) ? $kkt[6]->capaian : '-';
			$row[] = isset($kkt[7]->capaian) ? $kkt[7]->capaian : '-';
			$row[] = isset($kkt[8]->capaian) ? $kkt[8]->capaian : '-';
			$row[] = isset($kkt[9]->capaian) ? $kkt[9]->capaian : '-';
			$row[] = isset($kkt[10]->capaian) ? $kkt[10]->capaian : '-';
			$row[] = isset($kkt[11]->capaian) ? $kkt[11]->capaian : '-';
			$row[] = $kkt_tahunan == 0 || is_nan($kkt_tahunan) ? 0 : number_format($kkt_tahunan, ((int) $kkt_tahunan == $kkt_tahunan ? 0 : 2), '.', ',');
			$row[] = isset($kpapd[0]->capaian) ? $kpapd[0]->capaian : '-';
			$row[] = isset($kpapd[1]->capaian) ? $kpapd[1]->capaian : '-';
			$row[] = isset($kpapd[2]->capaian) ? $kpapd[2]->capaian : '-';
			$row[] = isset($kpapd[3]->capaian) ? $kpapd[3]->capaian : '-';
			$row[] = isset($kpapd[4]->capaian) ? $kpapd[4]->capaian : '-';
			$row[] = isset($kpapd[5]->capaian) ? $kpapd[5]->capaian : '-';
			$row[] = isset($kpapd[6]->capaian) ? $kpapd[6]->capaian : '-';
			$row[] = isset($kpapd[7]->capaian) ? $kpapd[7]->capaian : '-';
			$row[] = isset($kpapd[8]->capaian) ? $kpapd[8]->capaian : '-';
			$row[] = isset($kpapd[9]->capaian) ? $kpapd[9]->capaian : '-';
			$row[] = isset($kpapd[10]->capaian) ? $kpapd[10]->capaian : '-';
			$row[] = isset($kpapd[11]->capaian) ? $kpapd[11]->capaian : '-';
			$row[] = $kpapd_tahunan == 0 || is_nan($kpapd_tahunan) ? 0 : number_format($kpapd_tahunan, ((int) $kpapd_tahunan == $kpapd_tahunan ? 0 : 2), '.', ',');
			$row[] = isset($kip[0]->capaian) ? $kip[0]->capaian : '-';
			$row[] = isset($kip[1]->capaian) ? $kip[1]->capaian : '-';
			$row[] = isset($kip[2]->capaian) ? $kip[2]->capaian : '-';
			$row[] = isset($kip[3]->capaian) ? $kip[3]->capaian : '-';
			$row[] = isset($kip[4]->capaian) ? $kip[4]->capaian : '-';
			$row[] = isset($kip[5]->capaian) ? $kip[5]->capaian : '-';
			$row[] = isset($kip[6]->capaian) ? $kip[6]->capaian : '-';
			$row[] = isset($kip[7]->capaian) ? $kip[7]->capaian : '-';
			$row[] = isset($kip[8]->capaian) ? $kip[8]->capaian : '-';
			$row[] = isset($kip[9]->capaian) ? $kip[9]->capaian : '-';
			$row[] = isset($kip[10]->capaian) ? $kip[10]->capaian : '-';
			$row[] = isset($kip[11]->capaian) ? $kip[11]->capaian : '-';
			$row[] = $kip_tahunan == 0 || is_nan($kip_tahunan) ? 0 : number_format($kip_tahunan, ((int) $kip_tahunan == $kip_tahunan ? 0 : 2), '.', ',');
			$row[] = isset($wtsse[0]->capaian) ? $wtsse[0]->capaian : '-';
			$row[] = isset($wtsse[1]->capaian) ? $wtsse[1]->capaian : '-';
			$row[] = isset($wtsse[2]->capaian) ? $wtsse[2]->capaian : '-';
			$row[] = isset($wtsse[3]->capaian) ? $wtsse[3]->capaian : '-';
			$row[] = isset($wtsse[4]->capaian) ? $wtsse[4]->capaian : '-';
			$row[] = isset($wtsse[5]->capaian) ? $wtsse[5]->capaian : '-';
			$row[] = isset($wtsse[6]->capaian) ? $wtsse[6]->capaian : '-';
			$row[] = isset($wtsse[7]->capaian) ? $wtsse[7]->capaian : '-';
			$row[] = isset($wtsse[8]->capaian) ? $wtsse[8]->capaian : '-';
			$row[] = isset($wtsse[9]->capaian) ? $wtsse[9]->capaian : '-';
			$row[] = isset($wtsse[10]->capaian) ? $wtsse[10]->capaian : '-';
			$row[] = isset($wtsse[11]->capaian) ? $wtsse[11]->capaian : '-';
			$row[] = $wtsse_tahunan == 0 || is_nan($wtsse_tahunan) ? 0 : number_format($wtsse_tahunan, ((int) $wtsse_tahunan == $wtsse_tahunan ? 0 : 2), '.', ',');
			$row[] = isset($wtrj[0]->capaian) ? $wtrj[0]->capaian : '-';
			$row[] = isset($wtrj[1]->capaian) ? $wtrj[1]->capaian : '-';
			$row[] = isset($wtrj[2]->capaian) ? $wtrj[2]->capaian : '-';
			$row[] = isset($wtrj[3]->capaian) ? $wtrj[3]->capaian : '-';
			$row[] = isset($wtrj[4]->capaian) ? $wtrj[4]->capaian : '-';
			$row[] = isset($wtrj[5]->capaian) ? $wtrj[5]->capaian : '-';
			$row[] = isset($wtrj[6]->capaian) ? $wtrj[6]->capaian : '-';
			$row[] = isset($wtrj[7]->capaian) ? $wtrj[7]->capaian : '-';
			$row[] = isset($wtrj[8]->capaian) ? $wtrj[8]->capaian : '-';
			$row[] = isset($wtrj[9]->capaian) ? $wtrj[9]->capaian : '-';
			$row[] = isset($wtrj[10]->capaian) ? $wtrj[10]->capaian : '-';
			$row[] = isset($wtrj[11]->capaian) ? $wtrj[11]->capaian : '-';
			$row[] = $wtrj_tahunan == 0 || is_nan($wtrj_tahunan) ? 0 : number_format($wtrj_tahunan, ((int) $wtrj_tahunan == $wtrj_tahunan ? 0 : 2), '.', ',');
			$row[] = isset($poe[0]->capaian) ? $poe[0]->capaian : '-';
			$row[] = isset($poe[1]->capaian) ? $poe[1]->capaian : '-';
			$row[] = isset($poe[2]->capaian) ? $poe[2]->capaian : '-';
			$row[] = isset($poe[3]->capaian) ? $poe[3]->capaian : '-';
			$row[] = isset($poe[4]->capaian) ? $poe[4]->capaian : '-';
			$row[] = isset($poe[5]->capaian) ? $poe[5]->capaian : '-';
			$row[] = isset($poe[6]->capaian) ? $poe[6]->capaian : '-';
			$row[] = isset($poe[7]->capaian) ? $poe[7]->capaian : '-';
			$row[] = isset($poe[8]->capaian) ? $poe[8]->capaian : '-';
			$row[] = isset($poe[9]->capaian) ? $poe[9]->capaian : '-';
			$row[] = isset($poe[10]->capaian) ? $poe[10]->capaian : '-';
			$row[] = isset($poe[11]->capaian) ? $poe[11]->capaian : '-';
			$row[] = $poe_tahunan == 0 || is_nan($poe_tahunan) ? 0 : number_format($poe_tahunan, ((int) $poe_tahunan == $poe_tahunan ? 0 : 2), '.', ',');
			$row[] = isset($kwv[0]->capaian) ? $kwv[0]->capaian : '-';
			$row[] = isset($kwv[1]->capaian) ? $kwv[1]->capaian : '-';
			$row[] = isset($kwv[2]->capaian) ? $kwv[2]->capaian : '-';
			$row[] = isset($kwv[3]->capaian) ? $kwv[3]->capaian : '-';
			$row[] = isset($kwv[4]->capaian) ? $kwv[4]->capaian : '-';
			$row[] = isset($kwv[5]->capaian) ? $kwv[5]->capaian : '-';
			$row[] = isset($kwv[6]->capaian) ? $kwv[6]->capaian : '-';
			$row[] = isset($kwv[7]->capaian) ? $kwv[7]->capaian : '-';
			$row[] = isset($kwv[8]->capaian) ? $kwv[8]->capaian : '-';
			$row[] = isset($kwv[9]->capaian) ? $kwv[9]->capaian : '-';
			$row[] = isset($kwv[10]->capaian) ? $kwv[10]->capaian : '-';
			$row[] = isset($kwv[11]->capaian) ? $kwv[11]->capaian : '-';
			$row[] = $kwv_tahunan == 0 || is_nan($kwv_tahunan) ? 0 : number_format($kwv_tahunan, ((int) $kwv_tahunan == $kwv_tahunan ? 0 : 2), '.', ',');
			$row[] = isset($phkl[0]->capaian) ? $phkl[0]->capaian : '-';
			$row[] = isset($phkl[1]->capaian) ? $phkl[1]->capaian : '-';
			$row[] = isset($phkl[2]->capaian) ? $phkl[2]->capaian : '-';
			$row[] = isset($phkl[3]->capaian) ? $phkl[3]->capaian : '-';
			$row[] = isset($phkl[4]->capaian) ? $phkl[4]->capaian : '-';
			$row[] = isset($phkl[5]->capaian) ? $phkl[5]->capaian : '-';
			$row[] = isset($phkl[6]->capaian) ? $phkl[6]->capaian : '-';
			$row[] = isset($phkl[7]->capaian) ? $phkl[7]->capaian : '-';
			$row[] = isset($phkl[8]->capaian) ? $phkl[8]->capaian : '-';
			$row[] = isset($phkl[9]->capaian) ? $phkl[9]->capaian : '-';
			$row[] = isset($phkl[10]->capaian) ? $phkl[10]->capaian : '-';
			$row[] = isset($phkl[11]->capaian) ? $phkl[11]->capaian : '-';
			$row[] = $phkl_tahunan == 0 || is_nan($phkl_tahunan) ? 0 : number_format($phkl_tahunan, ((int) $phkl_tahunan == $phkl_tahunan ? 0 : 2), '.', ',');
			$row[] = isset($kpfn_kpf[0]->capaian) ? $kpfn_kpf[0]->capaian : '-';
			$row[] = isset($kpfn_kpf[1]->capaian) ? $kpfn_kpf[1]->capaian : '-';
			$row[] = isset($kpfn_kpf[2]->capaian) ? $kpfn_kpf[2]->capaian : '-';
			$row[] = isset($kpfn_kpf[3]->capaian) ? $kpfn_kpf[3]->capaian : '-';
			$row[] = isset($kpfn_kpf[4]->capaian) ? $kpfn_kpf[4]->capaian : '-';
			$row[] = isset($kpfn_kpf[5]->capaian) ? $kpfn_kpf[5]->capaian : '-';
			$row[] = isset($kpfn_kpf[6]->capaian) ? $kpfn_kpf[6]->capaian : '-';
			$row[] = isset($kpfn_kpf[7]->capaian) ? $kpfn_kpf[7]->capaian : '-';
			$row[] = isset($kpfn_kpf[8]->capaian) ? $kpfn_kpf[8]->capaian : '-';
			$row[] = isset($kpfn_kpf[9]->capaian) ? $kpfn_kpf[9]->capaian : '-';
			$row[] = isset($kpfn_kpf[10]->capaian) ? $kpfn_kpf[10]->capaian : '-';
			$row[] = isset($kpfn_kpf[11]->capaian) ? $kpfn_kpf[11]->capaian : '-';
			$row[] = $kpfn_kpf_tahunan == 0 || is_nan($kpfn_kpf_tahunan) ? 0 : number_format($kpfn_kpf_tahunan, ((int) $kpfn_kpf_tahunan == $kpfn_kpf_tahunan ? 0 : 2), '.', ',');
			$row[] = isset($ktcp[0]->capaian) ? $ktcp[0]->capaian : '-';
			$row[] = isset($ktcp[1]->capaian) ? $ktcp[1]->capaian : '-';
			$row[] = isset($ktcp[2]->capaian) ? $ktcp[2]->capaian : '-';
			$row[] = isset($ktcp[3]->capaian) ? $ktcp[3]->capaian : '-';
			$row[] = isset($ktcp[4]->capaian) ? $ktcp[4]->capaian : '-';
			$row[] = isset($ktcp[5]->capaian) ? $ktcp[5]->capaian : '-';
			$row[] = isset($ktcp[6]->capaian) ? $ktcp[6]->capaian : '-';
			$row[] = isset($ktcp[7]->capaian) ? $ktcp[7]->capaian : '-';
			$row[] = isset($ktcp[8]->capaian) ? $ktcp[8]->capaian : '-';
			$row[] = isset($ktcp[9]->capaian) ? $ktcp[9]->capaian : '-';
			$row[] = isset($ktcp[10]->capaian) ? $ktcp[10]->capaian : '-';
			$row[] = isset($ktcp[11]->capaian) ? $ktcp[11]->capaian : '-';
			$row[] = $ktcp_tahunan == 0 || is_nan($ktcp_tahunan) ? 0 : number_format($ktcp_tahunan, ((int) $ktcp_tahunan == $ktcp_tahunan ? 0 : 2), '.', ',');
			$row[] = isset($kupr[0]->capaian) ? $kupr[0]->capaian : '-';
			$row[] = isset($kupr[1]->capaian) ? $kupr[1]->capaian : '-';
			$row[] = isset($kupr[2]->capaian) ? $kupr[2]->capaian : '-';
			$row[] = isset($kupr[3]->capaian) ? $kupr[3]->capaian : '-';
			$row[] = isset($kupr[4]->capaian) ? $kupr[4]->capaian : '-';
			$row[] = isset($kupr[5]->capaian) ? $kupr[5]->capaian : '-';
			$row[] = isset($kupr[6]->capaian) ? $kupr[6]->capaian : '-';
			$row[] = isset($kupr[7]->capaian) ? $kupr[7]->capaian : '-';
			$row[] = isset($kupr[8]->capaian) ? $kupr[8]->capaian : '-';
			$row[] = isset($kupr[9]->capaian) ? $kupr[9]->capaian : '-';
			$row[] = isset($kupr[10]->capaian) ? $kupr[10]->capaian : '-';
			$row[] = isset($kupr[11]->capaian) ? $kupr[11]->capaian : '-';
			$row[] = $kupr_tahunan == 0 || is_nan($kupr_tahunan) ? 0 : number_format($kupr_tahunan, ((int) $kupr_tahunan == $kupr_tahunan ? 0 : 2), '.', ',');
			$row[] = isset($kwt[0]->capaian) ? $kwt[0]->capaian : '-';
			$row[] = isset($kwt[1]->capaian) ? $kwt[1]->capaian : '-';
			$row[] = isset($kwt[2]->capaian) ? $kwt[2]->capaian : '-';
			$row[] = isset($kwt[3]->capaian) ? $kwt[3]->capaian : '-';
			$row[] = isset($kwt[4]->capaian) ? $kwt[4]->capaian : '-';
			$row[] = isset($kwt[5]->capaian) ? $kwt[5]->capaian : '-';
			$row[] = isset($kwt[6]->capaian) ? $kwt[6]->capaian : '-';
			$row[] = isset($kwt[7]->capaian) ? $kwt[7]->capaian : '-';
			$row[] = isset($kwt[8]->capaian) ? $kwt[8]->capaian : '-';
			$row[] = isset($kwt[9]->capaian) ? $kwt[9]->capaian : '-';
			$row[] = isset($kwt[10]->capaian) ? $kwt[10]->capaian : '-';
			$row[] = isset($kwt[11]->capaian) ? $kwt[11]->capaian : '-';
			$row[] = $kwt_tahunan == 0 || is_nan($kwt_tahunan) ? 0 : number_format($kwt_tahunan, ((int) $kwt_tahunan == $kwt_tahunan ? 0 : 2), '.', ',');
			// $row[] = isset($kpk[0]->capaian) ? $kpk[0]->capaian : '-';
			// $row[] = isset($kpk[1]->capaian) ? $kpk[1]->capaian : '-';
			// $row[] = isset($kpk[2]->capaian) ? $kpk[2]->capaian : '-';
			// $row[] = isset($kpk[3]->capaian) ? $kpk[3]->capaian : '-';
			// $row[] = isset($kpk[4]->capaian) ? $kpk[4]->capaian : '-';
			// $row[] = isset($kpk[5]->capaian) ? $kpk[5]->capaian : '-';
			// $row[] = isset($kpk[6]->capaian) ? $kpk[6]->capaian : '-';
			// $row[] = isset($kpk[7]->capaian) ? $kpk[7]->capaian : '-';
			// $row[] = isset($kpk[8]->capaian) ? $kpk[8]->capaian : '-';
			// $row[] = isset($kpk[9]->capaian) ? $kpk[9]->capaian : '-';
			// $row[] = isset($kpk[10]->capaian) ? $kpk[10]->capaian : '-';
			// $row[] = isset($kpk[11]->capaian) ? $kpk[11]->capaian : '-';
			// $row[] = $kpk_tahunan == 0 || is_nan($kpk_tahunan) ? 0 : number_format($kpk_tahunan, ((int) $kpk_tahunan == $kpk_tahunan ? 0 : 2), '.', ',');

			$data[] = $row;
		}

		// echo '<pre>';
		// print_r($data);
		// echo '</pre>';
		// exit;

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->ajax_rekap_tahunan->count_all(),
			"recordsFiltered" => $this->ajax_rekap_tahunan->count_filtered(),
			"data" => $data
		);

		echo json_encode($output);
	}

	public function rekap_bulanan_user()
	{
		$data['bulan'] = $this->model_bulanan_user->get_bulan();
		$bulan = $this->input->post('bulan', true);
		$tahun = $this->input->post('tahun', true);

		if (isset($_POST['search_tahun'])) {
			$data['rekapbulananuser'] = $this->model_bulanan_user->getAllDataRekap($bulan, $tahun);
		} else {
			$thnDefault = date("Y");
			$data['rekapbulananuser'] = $this->model_bulanan_user->getAllDataRekap(0, $thnDefault);
		}

		if (isset($_POST['kirim'])) {
			$this->model_form->add_id_data();
			$this->session->set_flashdata('pesan', 'dikirim');
			redirect('admin/rekap_bulanan_user');
		}

		$data['databulan'] = $this->db->query("SELECT * FROM bulan order by id")->result_array();
		$data['datatahun'] = $this->db->query("SELECT * FROM tahun")->result_array();

		$data['start'] = 0;
		//Load library pagination
		$this->load->library('pagination');
		$data['bulan'] = $bulan;
		$data['tahun'] = $tahun;
		//config pagination
		$config['base_url'] = base_url('admin/dashboard_user/index');
		//initialize pagination
		$this->pagination->initialize($config);
		$this->load->view('admin/dashboard_user/header');
		$this->load->view('admin/dashboard_user/sidebar');
		$this->load->view('admin/dashboard_user/rekapbulanan', $data);
		$this->load->view('admin/dashboard_user/footer');
	}

	public function hapus_rekap()
	{
		$this->model_bulanan_user->hapus_rekapan();
	}

	public function grafikchart()
	{
		$data['laporan']  = $this->model_tahunan_admin->getLaporanRs($_POST['tahun'], $_POST['provinsi']);
		$data['laporanterkirim']  = $this->model_tahunan_admin->getLaporanTerkirim($_POST['tahun'], $_POST['provinsi']);
		$data['januari']  = $this->model_tahunan_admin->getDataJanuari($_POST['tahun'], $_POST['provinsi']);
		$data['februari']  = $this->model_tahunan_admin->getDataFerbruari($_POST['tahun'], $_POST['provinsi']);
		$data['maret']  = $this->model_tahunan_admin->getDataMaret($_POST['tahun'], $_POST['provinsi']);
		$data['april']  = $this->model_tahunan_admin->getDataApr($_POST['tahun'], $_POST['provinsi']);
		$data['mei']  = $this->model_tahunan_admin->getDataMei($_POST['tahun'], $_POST['provinsi']);
		$data['juni']  = $this->model_tahunan_admin->getDataJun($_POST['tahun'], $_POST['provinsi']);
		$data['juli']  = $this->model_tahunan_admin->getDataJul($_POST['tahun'], $_POST['provinsi']);
		$data['agustus']  = $this->model_tahunan_admin->getDataAgs($_POST['tahun'], $_POST['provinsi']);
		$data['september']  = $this->model_tahunan_admin->getDataSep($_POST['tahun'], $_POST['provinsi']);
		$data['oktober']  = $this->model_tahunan_admin->getDataOkt($_POST['tahun'], $_POST['provinsi']);
		$data['november']  = $this->model_tahunan_admin->getDataNov($_POST['tahun'], $_POST['provinsi']);
		$data['desember']  = $this->model_tahunan_admin->getDataDes($_POST['tahun'], $_POST['provinsi']);
		//Load library pagination
		$this->load->library('pagination');
		$data['provinsi'] = $_POST['provinsi'];
		$data['tahun'] = $_POST['tahun'];

		//config pagination
		$config['base_url'] = base_url('admin/dashboard_admin/index');
		//initialize pagination
		$this->pagination->initialize($config);
		$this->load->view('admin/dashboard_admin/header');
		$this->load->view('admin/dashboard_admin/sidebar');
		$this->load->view('admin/dashboard_admin/grafikchart', $data);
		$this->load->view('admin/dashboard_admin/footer');
	}

	public function grafikchartuser()
	{
		$tahun = isset($_POST['tahun']) ? $_POST['tahun'] : date("Y");
		$provinsi = isset($_POST['provinsi']) && $_POST['provinsi'] != '' ? $_POST['provinsi'] : '';

		$data['propinsi'] = $this->model_grafik_user->getProvinsi();
		$data['laporan']  = $this->model_grafik_user->getLaporanRs($tahun, $provinsi);
		$data['laporanterkirim']  = $this->model_grafik_user->getLaporanTerkirim($tahun, $provinsi);
		$data['januari']  = $this->model_grafik_user->getDataJanuari($tahun, $provinsi);
		$data['februari']  = $this->model_grafik_user->getDataFeb($tahun, $provinsi);
		$data['maret']  = $this->model_grafik_user->getDataMaret($tahun, $provinsi);
		$data['april']  = $this->model_grafik_user->getDataApr($tahun, $provinsi);
		$data['mei']  = $this->model_grafik_user->getDataMei($tahun, $provinsi);
		$data['juni']  = $this->model_grafik_user->getDataJun($tahun, $provinsi);
		$data['juli']  = $this->model_grafik_user->getDataJul($tahun, $provinsi);
		$data['agustus']  = $this->model_grafik_user->getDataAgs($tahun, $provinsi);
		$data['september']  = $this->model_grafik_user->getDataSep($tahun, $provinsi);
		$data['oktober']  = $this->model_grafik_user->getDataOkt($tahun, $provinsi);
		$data['november']  = $this->model_grafik_user->getDataNov($tahun, $provinsi);
		$data['desember']  = $this->model_grafik_user->getDataDes($tahun, $provinsi);

		$data['januariuser']  = $this->model_grafik_user->getDataJanuariUser($tahun, $provinsi);
		$data['februariuser']  = $this->model_grafik_user->getDataFerbruariUser($tahun, $provinsi);
		$data['maretuser']  = $this->model_grafik_user->getDataMaretUser($tahun, $provinsi);
		$data['apriluser']  = $this->model_grafik_user->getDataAprUser($tahun, $provinsi);
		$data['meiuser']  = $this->model_grafik_user->getDataMeiUser($tahun, $provinsi);
		$data['juniuser']  = $this->model_grafik_user->getDataJunUser($tahun, $provinsi);
		$data['juliuser']  = $this->model_grafik_user->getDataJulUser($tahun, $provinsi);
		$data['agustususer']  = $this->model_grafik_user->getDataAgsUser($tahun, $provinsi);
		$data['septemberuser']  = $this->model_grafik_user->getDataSepUser($tahun, $provinsi);
		$data['oktoberuser']  = $this->model_grafik_user->getDataOktUser($tahun, $provinsi);
		$data['novemberuser']  = $this->model_grafik_user->getDataNovUser($tahun, $provinsi);
		$data['desemberuser']  = $this->model_grafik_user->getDataDesUser($tahun, $provinsi);
		//Load library pagination
		$this->load->library('pagination');
		$data['provinsi'] = $provinsi;
		$data['tahun'] = $tahun;

		// echo '<pre>';
		// print_r($data);
		// echo '</pre>';
		// exit;

		//config pagination
		$config['base_url'] = base_url('admin/dashboard_admin/index');
		//initialize pagination
		$this->pagination->initialize($config);
		$this->load->view('admin/dashboard_user/header');
		$this->load->view('admin/dashboard_user/sidebar');
		$this->load->view('admin/dashboard_user/grafikuser', $data);
		$this->load->view('admin/dashboard_user/footer');
	}

	public function monitoring_pelaporan()
	{
		$this->load->library('pagination');
		$config['base_url'] = base_url('admin/dashboard_admin/index');
		$this->pagination->initialize($config);

		$data['datatahun']	= $this->db->query("SELECT * FROM tahun")->result_array();
		$data['dataprov'] 	= $this->db->query("SELECT * FROM m_provinsi")->result_array();

		$prov = $this->input->post('prov', true);
		$kab_kota = $this->input->post('kab_kota', true);
		$tahun = $this->input->post('tahun', true);

		if (isset($_POST['search_tahun'])) {
			$data['monitoring_pelaporan'] = $this->models_admin->getMonitoring($prov, $kab_kota, $tahun);
			$data['prov'] = $prov;
			$data['kab_kota'] = $kab_kota;
			$data['tahun'] = $tahun;
		} else {
			$thnDefault = date("Y");
			$data['tahun'] = $thnDefault;
			$data['monitoring_pelaporan'] = $this->models_admin->getMonitoring(0, 0, $thnDefault);
		}


		$this->load->view('admin/dashboard_admin/header');
		$this->load->view('admin/dashboard_admin/sidebar');
		$this->load->view('admin/dashboard_admin/monitoring_pelaporan', $data);
		$this->load->view('admin/dashboard_admin/footer');
	}

	public function monitoring_pelaporan_user()
	{
		$this->load->library('pagination');
		$config['base_url'] = base_url('admin/dashboard_user/index');
		$this->pagination->initialize($config);

		$prov = $this->input->post('prov', true);
		$kab_kota = $this->input->post('kab_kota', true);
		$tahun = $this->input->post('tahun', true);

		if (isset($_POST['search_tahun'])) {
			$data['monitoring_pelaporan'] = $this->models_admin->getMonitoringPelaporan($prov, $kab_kota, $tahun);
		} else {
			$thnDefault = date("Y");
			$data['monitoring_pelaporan'] = $this->models_admin->getMonitoringPelaporan(0, 0, $thnDefault);
		}

		$data['prov'] = $prov;
		$data['kab_kota'] = $kab_kota;
		$data['tahun'] = $tahun;
		$data['datatahun']	= $this->db->query("SELECT * FROM tahun")->result_array();
		$data['dataprov'] 	= $this->db->query("SELECT * FROM m_provinsi")->result_array();

		// echo '<pre>';
		// print_r($data['monitoring_pelaporan']);
		// echo '</pre>';
		// echo '<pre>';
		// print_r($this->session->userdata());
		// echo '</pre>';
		// exit;
		$this->load->view('admin/dashboard_user/header');
		$this->load->view('admin/dashboard_user/sidebar');
		$this->load->view('admin/dashboard_user/monitoring_pelaporan', $data);
		$this->load->view('admin/dashboard_user/footer');
	}

	public function get_kab_kota_opt($id_provinsi = NULL)
	{
		$get_option = $this->models_admin->getKabKotaOpt($id_provinsi);
		echo json_encode($get_option);
	}

	public function rekap_perindikator()
	{
		$this->load->library('pagination');
		$config['base_url'] = base_url('admin/dashboard_admin/index');
		$this->pagination->initialize($config);

		$prov = $this->input->post('prov', true);
		$kab_kota = $this->input->post('kab_kota', true);
		$tahun = $this->input->post('tahun', true);

		if (isset($_POST['search_tahun'])) {
			$data['rekap_perindikator'] = $this->models_admin->getRekapPerindikator($prov, $kab_kota, $tahun);
		} else {
			$thnDefault = date("Y");
			$data['rekap_perindikator'] = $this->models_admin->getRekapPerindikator(0, 0, $thnDefault);
		}

		$data['prov'] = $prov;
		$data['kab_kota'] = $kab_kota;
		$data['tahun'] = $tahun;
		$data['datatahun']	= $this->db->query("SELECT * FROM tahun")->result_array();
		$data['dataprov'] 	= $this->db->query("SELECT * FROM m_provinsi")->result_array();

		$this->load->view('admin/dashboard_admin/header');
		$this->load->view('admin/dashboard_admin/sidebar');
		$this->load->view('admin/dashboard_admin/rekap_perindikator', $data);
		$this->load->view('admin/dashboard_admin/footer');
	}

	function tgl_indo($tanggal)
	{
		$bulan = array(
			1 =>   'Januari',
			'Februari',
			'Maret',
			'April',
			'Mei',
			'Juni',
			'Juli',
			'Agustus',
			'September',
			'Oktober',
			'November',
			'Desember'
		);
		$pecahkan = explode('-', $tanggal);

		return $pecahkan[2] . ' ' . $bulan[(int)$pecahkan[1]] . ' ' . $pecahkan[0];
	}

	public function tes_cek()
	{
		$kpk[0] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', 7271131, '1', 2025);
		$kpk[1] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', 7271131, '2', 2025);
		$kpk[2] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', 7271131, '3', 2025);
		$kpk[3] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', 7271131, '4', 2025);
		$kpk[4] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', 7271131, '5', 2025);
		$kpk[5] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', 7271131, '6', 2025);
		$kpk[6] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', 7271131, '7', 2025);
		$kpk[7] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', 7271131, '8', 2025);
		$kpk[8] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', 7271131, '9', 2025);
		$kpk[9] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', 7271131, '10', 2025);
		$kpk[10] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', 7271131, '11', 2025);
		$kpk[11] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', 7271131, '12', 2025);

		$kpk_total = 0;

		for ($a = 0; $a <= 11; $a++) {
			if (!empty($kpk[$a])) {
				$kpk_total += $kpk[$a]->capaian;
			}
		}

		$kpk_tahunan = ($kpk_total / 2) * 100;
		// $kpk = ($kpkNum / $kpkDenum) * 100;
		// $kpk_tahunan = ($kpkNum / $kpkDenum) * 100;
		// $data = $this->models_admin->getMonitoringPelaporan(13, 0, 2023);
		// $data[0] = $this->ajax_rekap_tahunan->getCapaianBulanan('kpk', 7271131, '1', 2023);
		// $data = $this->ajax_rekap_tahunan->getRekapTahunan('kpk', 2023, 7271131);
		// $data = $this->ajax_rekap_bulanan->dataTest();
		// $data = array('a', 'b');
		echo '<pre>';
		print_r($kpk);
		echo '</pre>';

		echo 'kpk: ' . $kpk_tahunan;
	}

	// untuk IPCAF
	public function download_excel_laporan_ipcaf_user()
	{
		$spreadsheet = new Spreadsheet();
		$data = $this->models_hais->getDataRs();
		$dataRs = $data[0];
		$filter = $this->input->post('filter', true);
		$idData = $this->input->post('filter_id', true);
		$dataHais = $this->models_hais->getPelaporanByIdData($idData);

		if ($dataRs->KLS_RS == 1) {
			$kelas = 'A';
		} else if ($dataRs->KLS_RS == 2) {
			$kelas = 'B';
		} else if ($dataRs->KLS_RS == 3) {
			$kelas = 'C';
		} else if ($dataRs->KLS_RS == 4) {
			$kelas = 'D';
		} else if ($dataRs->KLS_RS == 5) {
			$kelas = 'D Pratama';
		} else if ($dataRs->KLS_RS == 6) {
			$kelas = 'Belum Ditetapkan';
		}

		$borderStyle = [
			'borders' => [
				'top' 		=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
				'bottom' 	=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
				'left' 		=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
				'right' 	=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]
			],
		];

		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A1', 'Data Rumah Sakit')
			->setCellValue('A2', 'Kode RS')
			->setCellValue('B2', 'Nama RS')
			->setCellValue('C2', 'Alamat')
			->setCellValue('D2', 'Kab/Kota')
			->setCellValue('E2', 'Provinsi')
			->setCellValue('F2', 'Kelas')
			->setCellValue('G2', 'Jenis')
			->setCellValue('H2', 'Kepemilikan')
			// ->setCellValue('I2', 'Penyelenggara')
			->setCellValue('I2', 'Telepon');

		$spreadsheet->getActiveSheet()->mergeCells('A1:I1');
		$spreadsheet->getActiveSheet()->getStyle('A1:I1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A1:I1')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80b8b8b8');
		$spreadsheet->getActiveSheet()->getStyle('A2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('C2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('D2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('E2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('F2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('G2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('H2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('I2')->applyFromArray($borderStyle);
		// $spreadsheet->getActiveSheet()->getStyle('J2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('C3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('D3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('E3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('F3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('G3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('H3')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('I3')->applyFromArray($borderStyle);
		// $spreadsheet->getActiveSheet()->getStyle('J3')->applyFromArray($borderStyle);

		$spreadsheet->getActiveSheet()->getStyle('A1:I3')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('A1:I3')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$spreadsheet->getActiveSheet()->getCell('A3')->setValue($dataRs->Propinsi);
		$spreadsheet->getActiveSheet()->getCell('B3')->setValue($dataRs->RUMAH_SAKIT);
		$spreadsheet->getActiveSheet()->getCell('C3')->setValue($dataRs->ALAMAT);
		$spreadsheet->getActiveSheet()->getCell('D3')->setValue($dataRs->nama_kota);
		$spreadsheet->getActiveSheet()->getCell('E3')->setValue($dataRs->nama_provinsi);
		$spreadsheet->getActiveSheet()->getCell('F3')->setValue($kelas);
		$spreadsheet->getActiveSheet()->getCell('G3')->setValue($dataRs->jenis);
		$spreadsheet->getActiveSheet()->getCell('H3')->setValue($dataRs->kepemilikan);
		// $spreadsheet->getActiveSheet()->getCell('I3')->setValue($dataRs->NAMA_PENYELENGGARA);
		$spreadsheet->getActiveSheet()->getCell('I3')->setValue($dataRs->TELEPON);

		$spreadsheet->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
		// $spreadsheet->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getStyle('A1:A22')->getAlignment()->setWrapText(true);

		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A5', 'Data Ruangan');
		$spreadsheet->getActiveSheet()->mergeCells('A5:J5');
		$spreadsheet->getActiveSheet()->getStyle('A5:J5')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A5:J5')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80b8b8b8');

		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A6', 'Ruang')
			->setCellValue('B6', 'CAUTI')
			->setCellValue('E6', 'VAP')
			->setCellValue('H6', 'CLABSI')
			->setCellValue('B7', 'Jumlah Kasus')
			->setCellValue('C7', 'Jumlah lama hari pemakaian kateter urin menetap')
			->setCellValue('D7', 'Insiden')
			->setCellValue('E7', 'Jumlah Kasus')
			->setCellValue('F7', 'Jumlah lama hari pemakaian ventilator')
			->setCellValue('G7', 'Insiden')
			->setCellValue('H7', 'Jumlah Kasus')
			->setCellValue('I7', 'Jumlah lama hari pemakaian kateter vena sentral')
			->setCellValue('J7', 'Insiden');

		$spreadsheet->getActiveSheet()->mergeCells('A6:A7');
		$spreadsheet->getActiveSheet()->mergeCells('B6:D6');
		$spreadsheet->getActiveSheet()->mergeCells('E6:G6');
		$spreadsheet->getActiveSheet()->mergeCells('H6:J6');
		$spreadsheet->getActiveSheet()->getStyle('A6:A7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B6:D6')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('E6:G6')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('H6:J6')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('C7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('D7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('E7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('F7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('G7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('H7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('I7')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('J7')->applyFromArray($borderStyle);

		$data_icu = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 6);
		$data_hcu = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 7);
		$data_picu = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 11);
		$data_nicu = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_ruangan', 'id_ruangan', 10);

		if ($dataHais->ruangan_icu == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A8', 'ICU')
				->setCellValue('B8', $data_icu->kasus_cauti)
				->setCellValue('C8', $data_icu->pemakaian_cauti)
				->setCellValue('D8', $data_icu->insiden_cauti == 0.00 ? 0 : $data_icu->insiden_vap)
				->setCellValue('E8', $data_icu->kasus_vap)
				->setCellValue('F8', $data_icu->pemakaian_vap)
				->setCellValue('G8', $data_icu->insiden_vap == 0.00 ? 0 : $data_icu->insiden_vap)
				->setCellValue('H8', $data_icu->kasus_clabsi)
				->setCellValue('I8', $data_icu->pemakaian_clabsi)
				->setCellValue('J8', $data_icu->insiden_clabsi == 0.00 ? 0 : $data_icu->insiden_clabsi);

			$spreadsheet->getActiveSheet()->getStyle('B8:D8')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('E8:G8')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('H8:J8')->applyFromArray($borderStyle);
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A8', 'ICU')->setCellValue('B8', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B8:J8');
			$spreadsheet->getActiveSheet()->getStyle('B8:J8')->applyFromArray($borderStyle);
		}

		if ($dataHais->ruangan_hcu == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A9', 'HCU')
				->setCellValue('B9', $data_hcu->kasus_cauti)
				->setCellValue('C9', $data_hcu->pemakaian_cauti)
				->setCellValue('D9', $data_hcu->insiden_cauti == 0.00 ? 0 : $data_hcu->insiden_vap)
				->setCellValue('E9', $data_hcu->kasus_vap)
				->setCellValue('F9', $data_hcu->pemakaian_vap)
				->setCellValue('G9', $data_hcu->insiden_vap == 0.00 ? 0 : $data_hcu->insiden_vap)
				->setCellValue('H9', $data_hcu->kasus_clabsi)
				->setCellValue('I9', $data_hcu->pemakaian_clabsi)
				->setCellValue('J9', $data_hcu->insiden_clabsi == 0.00 ? 0 : $data_hcu->insiden_clabsi);

			$spreadsheet->getActiveSheet()->getStyle('B9:D9')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('E9:G9')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('H9:J9')->applyFromArray($borderStyle);
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A9', 'HCU')->setCellValue('B9', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B9:J9');
			$spreadsheet->getActiveSheet()->getStyle('B9:J9')->applyFromArray($borderStyle);
		}

		if ($dataHais->ruangan_picu == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A10', 'PICU')
				->setCellValue('B10', $data_picu->kasus_cauti)
				->setCellValue('C10', $data_picu->pemakaian_cauti)
				->setCellValue('D10', $data_picu->insiden_cauti == 0.00 ? 0 : $data_picu->insiden_vap)
				->setCellValue('E10', $data_picu->kasus_vap)
				->setCellValue('F10', $data_picu->pemakaian_vap)
				->setCellValue('G10', $data_picu->insiden_vap == 0.00 ? 0 : $data_picu->insiden_vap)
				->setCellValue('H10', $data_picu->kasus_clabsi)
				->setCellValue('I10', $data_picu->pemakaian_clabsi)
				->setCellValue('J10', $data_picu->insiden_clabsi == 0.00 ? 0 : $data_picu->insiden_clabsi);

			$spreadsheet->getActiveSheet()->getStyle('B10:D10')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('E10:G10')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('H10:J10')->applyFromArray($borderStyle);
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A10', 'PICU')->setCellValue('B10', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B10:J10');
			$spreadsheet->getActiveSheet()->getStyle('B10:J10')->applyFromArray($borderStyle);
		}

		if ($dataHais->ruangan_nicu == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A11', 'NICU')
				->setCellValue('B11', $data_nicu->kasus_cauti)
				->setCellValue('C11', $data_nicu->pemakaian_cauti)
				->setCellValue('D11', $data_nicu->insiden_cauti == 0.00 ? 0 : $data_nicu->insiden_vap)
				->setCellValue('E11', $data_nicu->kasus_vap)
				->setCellValue('F11', $data_nicu->pemakaian_vap)
				->setCellValue('G11', $data_nicu->insiden_vap == 0.00 ? 0 : $data_nicu->insiden_vap)
				->setCellValue('H11', $data_nicu->kasus_clabsi)
				->setCellValue('I11', $data_nicu->pemakaian_clabsi)
				->setCellValue('J11', $data_nicu->insiden_clabsi == 0.00 ? 0 : $data_nicu->insiden_clabsi);

			$spreadsheet->getActiveSheet()->getStyle('B11:D11')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('E11:G11')->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('H11:J11')->applyFromArray($borderStyle);
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A11', 'ICU')->setCellValue('B11', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B11:J11');
			$spreadsheet->getActiveSheet()->getStyle('B11:J11')->applyFromArray($borderStyle);
		}

		$spreadsheet->getActiveSheet()->getStyle('A8')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A9')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A10')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A11')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A5:J11')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('A5:J11')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A13', 'Data SSI');
		$spreadsheet->getActiveSheet()->mergeCells('A13:D13');
		$spreadsheet->getActiveSheet()->getStyle('A13:D13')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A13:D13')->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80b8b8b8');

		$data_apendektomi = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 3);
		$data_cabg = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 6);
		$data_tjp = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 7);
		$data_herniotomi = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 4);
		$data_katarak = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 5);
		$data_orthopedi = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 1);
		$data_seksio_sesaria = $this->models_hais->getDetailLaporan($idData, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 2);

		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A14', 'Jenis Tindakan Operasi')
			->setCellValue('B14', 'SSI')
			->setCellValue('B15', 'Jumlah Kasus')
			->setCellValue('C15', 'Jumlah Tindakan Operasi')
			->setCellValue('D15', 'Insiden (%)');

		$spreadsheet->getActiveSheet()->mergeCells('A14:A15');
		$spreadsheet->getActiveSheet()->mergeCells('B14:D14');
		$spreadsheet->getActiveSheet()->getStyle('A14:A15')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B14:D14')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B15')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('C15')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('D15')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A13:D22')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('A13:D22')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		$spreadsheet->getActiveSheet()->getStyle('A16')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B16:D16')->applyFromArray($borderStyle);
		if ($dataHais->orthopedi == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A16', 'Orthopedi')
				->setCellValue('B16', $data_orthopedi->kasus_ssi)
				->setCellValue('C16', $data_orthopedi->tidak_operasi)
				->setCellValue('D16', $data_orthopedi->insiden_ssi == 0.00 ? 0 : $data_orthopedi->insiden_ssi . '%');
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A16', 'Orthopedi')->setCellValue('B16', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B16:D16');
		}

		$spreadsheet->getActiveSheet()->getStyle('A17')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B17:D17')->applyFromArray($borderStyle);
		if ($dataHais->seksio_sesaria == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A17', 'Seksio Sesaria')
				->setCellValue('B17', $data_seksio_sesaria->kasus_ssi)
				->setCellValue('C17', $data_seksio_sesaria->tidak_operasi)
				->setCellValue('D17', $data_seksio_sesaria->insiden_ssi == 0.00 ? 0 : $data_seksio_sesaria->insiden_ssi . '%');
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A17', 'Seksio Sesaria')->setCellValue('B17', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B17:D17');
		}

		$spreadsheet->getActiveSheet()->getStyle('A18')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B18:D18')->applyFromArray($borderStyle);
		if ($dataHais->apendektomi == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A18', 'Apendektomi')
				->setCellValue('B18', $data_apendektomi->kasus_ssi)
				->setCellValue('C18', $data_apendektomi->tidak_operasi)
				->setCellValue('D18', $data_apendektomi->insiden_ssi == 0.00 ? 0 : $data_apendektomi->insiden_ssi . '%');
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A18', 'Apendektomi')->setCellValue('B18', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B18:D18');
		}

		$spreadsheet->getActiveSheet()->getStyle('A19')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B19:D19')->applyFromArray($borderStyle);
		if ($dataHais->herniotomi == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A19', 'Herniotomi')
				->setCellValue('B19', $data_herniotomi->kasus_ssi)
				->setCellValue('C19', $data_herniotomi->tidak_operasi)
				->setCellValue('D19', $data_herniotomi->insiden_ssi == 0.00 ? 0 : $data_herniotomi->insiden_ssi . '%');
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A19', 'Herniotomi')->setCellValue('B19', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B19:D19');
		}

		$spreadsheet->getActiveSheet()->getStyle('B20:D20')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A20')->applyFromArray($borderStyle);
		if ($dataHais->katarak == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A20', 'Katarak')
				->setCellValue('B20', $data_katarak->kasus_ssi)
				->setCellValue('C20', $data_katarak->tidak_operasi)
				->setCellValue('D20', $data_katarak->insiden_ssi == 0.00 ? 0 : $data_katarak->insiden_ssi . '%');
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A20', 'Katarak')->setCellValue('B20', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B20:D20');
		}

		$spreadsheet->getActiveSheet()->getStyle('B21:D21')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A21')->applyFromArray($borderStyle);
		if ($dataHais->cabg == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A21', 'Cabg')
				->setCellValue('B21', $data_cabg->kasus_ssi)
				->setCellValue('C21', $data_cabg->tidak_operasi)
				->setCellValue('D21', $data_cabg->insiden_ssi == 0.00 ? 0 : $data_cabg->insiden_ssi . '%');
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A21', 'Cabg')->setCellValue('B21', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B21:D21');
		}

		$spreadsheet->getActiveSheet()->getStyle('B22:D22')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('A22')->applyFromArray($borderStyle);
		if ($dataHais->tjp == 1) {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A22', 'Tumor Jinak Payudara')
				->setCellValue('B22', $data_tjp->kasus_ssi)
				->setCellValue('C22', $data_tjp->tidak_operasi)
				->setCellValue('D22', $data_tjp->insiden_ssi == 0.00 ? 0 : $data_tjp->insiden_ssi . '%');
		} else {
			$spreadsheet->setActiveSheetIndex(0)->setCellValue('A22', 'Tumor Jinak Payudara')->setCellValue('B22', 'N/A');
			$spreadsheet->getActiveSheet()->mergeCells('B22:D22');
		}

		$filename = 'Data Laporan HAIs Periode ' . $filter;
		header('Content-Type: application/vnd.openxmlformats- officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
		header('Cache-Control: max-age=0');
		ob_end_clean();
		$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
		$writer->save('php://output');
		die;
	}

	public function download_excel_laporan_ipcaf()
	{
		$spreadsheet = new Spreadsheet();
		$prov = $this->input->post('filter_prov', true);
		$bulan = $this->input->post('filter_bulan', true);
		$tahun = $this->input->post('filter_tahun', true);

		if ($prov && $prov != "-") {
			$listData = $this->models_ipcaf->getDataRs($prov);
			$filename = 'Data Laporan IPCAF Prov. ' . $this->input->post('filter_prov_nama', true) . ' Periode ' . $bulan . ' ' . $tahun;
		} else {
			$listData = $this->models_hais->getDataRs();
			$filename = 'Data Laporan IPCAF Periode ' . $bulan . ' ' . $tahun;
		}

		$indexSheet0 = 3;
		$indexSheet1 = 3;
		$listData0 = 1;
		$listData1 = 1;

		$borderStyle = [
			'borders' => [
				'top' 		=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
				'bottom' 	=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
				'left' 		=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN],
				'right' 	=> ['borderStyle' => \PhpOffice\PhpSpreadsheet\Style\Border::BORDER_THIN]
			],
		];

		// Sheet Ruangan
		$spreadsheet->setActiveSheetIndex(0)->setCellValue('A1', 'No.')
			->setCellValue('B1', 'Kode RS')
			->setCellValue('C1', 'Nama RS')
			->setCellValue('D1', 'Periode')
			->setCellValue('E1', 'Terkirim Pada')
			->setCellValue('F1', 'Provinsi')
			->setCellValue('G1', 'Kab/Kota')
			->setCellValue('H1', 'Alamat')
			->setCellValue('I1', 'Kelas')
			->setCellValue('J1', 'Jenis')
			->setCellValue('K1', 'Kepemilikan')
			// ->setCellValue('L1', 'Penyelenggara')
			->setCellValue('L1', 'Telepon')
			->setCellValue('M1', 'ICU')
			->setCellValue('V1', 'HCU')
			->setCellValue('AE1', 'NICU')
			->setCellValue('AN1', 'PICU')
			->setCellValue('M2', 'Jumlah Kasus CAUTI')
			->setCellValue('N2', 'Jumlah lama hari pemakaian kateter urin menetap')
			->setCellValue('O2', 'Insiden CAUTI')
			->setCellValue('P2', 'Jumlah kasus VAP')
			->setCellValue('Q2', 'Jumlah lama hari pemakaian ventilator')
			->setCellValue('R2', 'Insiden VAP')
			->setCellValue('S2', 'Jumlah kasus CLABSI')
			->setCellValue('T2', 'Jumlah lama hari pemakaian kateter vena sentral')
			->setCellValue('U2', 'Insiden CLABSI')
			->setCellValue('V2', 'Jumlah Kasus CAUTI')
			->setCellValue('W2', 'Jumlah lama hari pemakaian kateter urin menetap')
			->setCellValue('X2', 'Insiden CAUTI')
			->setCellValue('Y2', 'Jumlah kasus VAP')
			->setCellValue('Z2', 'Jumlah lama hari pemakaian ventilator')
			->setCellValue('AA2', 'Insiden VAP')
			->setCellValue('AB2', 'Jumlah kasus CLABSI')
			->setCellValue('AC2', 'Jumlah lama hari pemakaian kateter vena sentral')
			->setCellValue('AD2', 'Insiden CLABSI')
			->setCellValue('AE2', 'Jumlah Kasus CAUTI')
			->setCellValue('AF2', 'Jumlah lama hari pemakaian kateter urin menetap')
			->setCellValue('AG2', 'Insiden CAUTI')
			->setCellValue('AH2', 'Jumlah kasus VAP')
			->setCellValue('AI2', 'Jumlah lama hari pemakaian ventilator')
			->setCellValue('AJ2', 'Insiden VAP')
			->setCellValue('AK2', 'Jumlah kasus CLABSI')
			->setCellValue('AL2', 'Jumlah lama hari pemakaian kateter vena sentral')
			->setCellValue('AM2', 'Insiden CLABSI')
			->setCellValue('AN2', 'Jumlah Kasus CAUTI')
			->setCellValue('AO2', 'Jumlah lama hari pemakaian kateter urin menetap')
			->setCellValue('AP2', 'Insiden CAUTI')
			->setCellValue('AQ2', 'Jumlah kasus VAP')
			->setCellValue('AR2', 'Jumlah lama hari pemakaian ventilator')
			->setCellValue('AS2', 'Insiden VAP')
			->setCellValue('AT2', 'Jumlah kasus CLABSI')
			->setCellValue('AU2', 'Jumlah lama hari pemakaian kateter vena sentral')
			->setCellValue('AV2', 'Insiden CLABSI');


		// Merged Cells
		$spreadsheet->getActiveSheet()->mergeCells('A1:A2');
		$spreadsheet->getActiveSheet()->mergeCells('B1:B2');
		$spreadsheet->getActiveSheet()->mergeCells('C1:C2');
		$spreadsheet->getActiveSheet()->mergeCells('D1:D2');
		$spreadsheet->getActiveSheet()->mergeCells('E1:E2');
		$spreadsheet->getActiveSheet()->mergeCells('F1:F2');
		$spreadsheet->getActiveSheet()->mergeCells('G1:G2');
		$spreadsheet->getActiveSheet()->mergeCells('H1:H2');
		$spreadsheet->getActiveSheet()->mergeCells('I1:I2');
		$spreadsheet->getActiveSheet()->mergeCells('J1:J2');
		$spreadsheet->getActiveSheet()->mergeCells('K1:K2');
		$spreadsheet->getActiveSheet()->mergeCells('L1:L2');
		// $spreadsheet->getActiveSheet()->mergeCells('M1:M2');
		$spreadsheet->getActiveSheet()->mergeCells('M1:U1');
		$spreadsheet->getActiveSheet()->mergeCells('V1:AD1');
		$spreadsheet->getActiveSheet()->mergeCells('AE1:AM1');
		$spreadsheet->getActiveSheet()->mergeCells('AN1:AV1');

		// Set Border Style
		$spreadsheet->getActiveSheet()->getStyle('A1:A2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B1:B2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('C1:C2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('D1:D2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('E1:E2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('F1:F2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('G1:G2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('H1:H2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('I1:I2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('J1:J2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('K1:K2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('L1:L2')->applyFromArray($borderStyle);
		// $spreadsheet->getActiveSheet()->getStyle('M1:M2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('M1:U1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('N2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('O2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('P2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('Q2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('R2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('S2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('T2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('U2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('V2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('V1:AD1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('W2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('X2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('Y2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('Z2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AA2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AB2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AC2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AD2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AE2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AE1:AM1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AF2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AG2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AH2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AI2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AJ2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AK2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AL2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AM2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AN2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AN1:AV1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AO2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AP2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AQ2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AR2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AS2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AT2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AU2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AV2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('M2')->applyFromArray($borderStyle);

		// Set Alignment
		$spreadsheet->getActiveSheet()->getStyle('A1:AV2')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('A1:AV2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		// Add Datas
		foreach ($listData as $data) {
			if ($data->KLS_RS == 1) {
				$kelas = 'A';
			} else if ($data->KLS_RS == 2) {
				$kelas = 'B';
			} else if ($data->KLS_RS == 3) {
				$kelas = 'C';
			} else if ($data->KLS_RS == 4) {
				$kelas = 'D';
			} else if ($data->KLS_RS == 5) {
				$kelas = 'D Pratama';
			} else if ($data->KLS_RS == 6) {
				$kelas = 'Belum Ditetapkan';
			}

			$spreadsheet->getActiveSheet()->getCell('A' . $indexSheet0)->setValue($listData0);
			$spreadsheet->getActiveSheet()->getCell('B' . $indexSheet0)->setValue($data->Propinsi);
			$spreadsheet->getActiveSheet()->getCell('C' . $indexSheet0)->setValue($data->RUMAH_SAKIT);
			$spreadsheet->getActiveSheet()->getCell('F' . $indexSheet0)->setValue($data->nama_provinsi);
			$spreadsheet->getActiveSheet()->getCell('G' . $indexSheet0)->setValue($data->nama_kota);
			$spreadsheet->getActiveSheet()->getCell('H' . $indexSheet0)->setValue($data->ALAMAT);
			$spreadsheet->getActiveSheet()->getCell('I' . $indexSheet0)->setValue($kelas);
			$spreadsheet->getActiveSheet()->getCell('J' . $indexSheet0)->setValue($data->jenis);
			$spreadsheet->getActiveSheet()->getCell('K' . $indexSheet0)->setValue($data->kepemilikan);
			// $spreadsheet->getActiveSheet()->getCell('L' . $indexSheet0)->setValue($data->NAMA_PENYELENGGARA);
			$spreadsheet->getActiveSheet()->getCell('L' . $indexSheet0)->setValue($data->TELEPON);

			$data_laporan = $this->models_hais->getLaporanAdmin($data->Propinsi, $bulan, $tahun);
			if (!empty($data_laporan)) {
				$data_laporan = $data_laporan[0];
				$data_icu = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_ruangan', 'id_ruangan', 6);
				$data_hcu = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_ruangan', 'id_ruangan', 7);
				$data_picu = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_ruangan', 'id_ruangan', 11);
				$data_nicu = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_ruangan', 'id_ruangan', 10);

				$spreadsheet->getActiveSheet()->getCell('D' . $indexSheet0)->setValue($data_laporan->periode);
				$spreadsheet->getActiveSheet()->getCell('E' . $indexSheet0)->setValue(date('j M Y', strtotime($data_laporan->tanggal)));
				$spreadsheet->getActiveSheet()->getCell('M' . $indexSheet0)->setValue($data_icu->kasus_cauti);
				$spreadsheet->getActiveSheet()->getCell('N' . $indexSheet0)->setValue($data_icu->pemakaian_cauti);
				$spreadsheet->getActiveSheet()->getCell('O' . $indexSheet0)->setValue($data_icu->insiden_cauti);
				$spreadsheet->getActiveSheet()->getCell('P' . $indexSheet0)->setValue($data_icu->kasus_vap);
				$spreadsheet->getActiveSheet()->getCell('Q' . $indexSheet0)->setValue($data_icu->pemakaian_vap);
				$spreadsheet->getActiveSheet()->getCell('R' . $indexSheet0)->setValue($data_icu->insiden_vap);
				$spreadsheet->getActiveSheet()->getCell('S' . $indexSheet0)->setValue($data_icu->kasus_clabsi);
				$spreadsheet->getActiveSheet()->getCell('T' . $indexSheet0)->setValue($data_icu->pemakaian_clabsi);
				$spreadsheet->getActiveSheet()->getCell('U' . $indexSheet0)->setValue($data_icu->insiden_clabsi);
				$spreadsheet->getActiveSheet()->getCell('V' . $indexSheet0)->setValue($data_hcu->kasus_cauti);
				$spreadsheet->getActiveSheet()->getCell('W' . $indexSheet0)->setValue($data_hcu->pemakaian_cauti);
				$spreadsheet->getActiveSheet()->getCell('X' . $indexSheet0)->setValue($data_hcu->insiden_cauti);
				$spreadsheet->getActiveSheet()->getCell('Y' . $indexSheet0)->setValue($data_hcu->kasus_vap);
				$spreadsheet->getActiveSheet()->getCell('Z' . $indexSheet0)->setValue($data_hcu->pemakaian_vap);
				$spreadsheet->getActiveSheet()->getCell('AA' . $indexSheet0)->setValue($data_hcu->insiden_vap);
				$spreadsheet->getActiveSheet()->getCell('AB' . $indexSheet0)->setValue($data_hcu->kasus_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AC' . $indexSheet0)->setValue($data_hcu->pemakaian_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AD' . $indexSheet0)->setValue($data_hcu->insiden_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AE' . $indexSheet0)->setValue($data_nicu->kasus_cauti);
				$spreadsheet->getActiveSheet()->getCell('AF' . $indexSheet0)->setValue($data_nicu->pemakaian_cauti);
				$spreadsheet->getActiveSheet()->getCell('AG' . $indexSheet0)->setValue($data_nicu->insiden_cauti);
				$spreadsheet->getActiveSheet()->getCell('AH' . $indexSheet0)->setValue($data_nicu->kasus_vap);
				$spreadsheet->getActiveSheet()->getCell('AI' . $indexSheet0)->setValue($data_nicu->pemakaian_vap);
				$spreadsheet->getActiveSheet()->getCell('AJ' . $indexSheet0)->setValue($data_nicu->insiden_vap);
				$spreadsheet->getActiveSheet()->getCell('AK' . $indexSheet0)->setValue($data_nicu->kasus_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AL' . $indexSheet0)->setValue($data_nicu->pemakaian_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AM' . $indexSheet0)->setValue($data_nicu->insiden_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AN' . $indexSheet0)->setValue($data_picu->kasus_cauti);
				$spreadsheet->getActiveSheet()->getCell('AO' . $indexSheet0)->setValue($data_picu->pemakaian_cauti);
				$spreadsheet->getActiveSheet()->getCell('AP' . $indexSheet0)->setValue($data_picu->insiden_cauti);
				$spreadsheet->getActiveSheet()->getCell('AQ' . $indexSheet0)->setValue($data_picu->kasus_vap);
				$spreadsheet->getActiveSheet()->getCell('AR' . $indexSheet0)->setValue($data_picu->pemakaian_vap);
				$spreadsheet->getActiveSheet()->getCell('AS' . $indexSheet0)->setValue($data_picu->insiden_vap);
				$spreadsheet->getActiveSheet()->getCell('AT' . $indexSheet0)->setValue($data_picu->kasus_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AU' . $indexSheet0)->setValue($data_picu->pemakaian_clabsi);
				$spreadsheet->getActiveSheet()->getCell('AV' . $indexSheet0)->setValue($data_picu->insiden_clabsi);

				if ($data_icu->kasus_cauti == 0 && $data_icu->pemakaian_cauti == 0) {
					$spreadsheet->getActiveSheet()->getStyle('N' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('O' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_icu->kasus_vap == 0 && $data_icu->pemakaian_vap == 0) {
					$spreadsheet->getActiveSheet()->getStyle('Q' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('R' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('P' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_icu->kasus_clabsi == 0 && $data_icu->pemakaian_clabsi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('T' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('U' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('S' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_hcu->kasus_cauti == 0 && $data_hcu->pemakaian_cauti == 0) {
					$spreadsheet->getActiveSheet()->getStyle('W' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('X' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('V' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_hcu->kasus_vap == 0 && $data_hcu->pemakaian_vap == 0) {
					$spreadsheet->getActiveSheet()->getStyle('Z' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AA' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('Y' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_hcu->kasus_clabsi == 0 && $data_hcu->pemakaian_clabsi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AC' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AD' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AB' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_nicu->kasus_cauti == 0 && $data_nicu->pemakaian_cauti == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AF' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AG' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AE' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_nicu->kasus_vap == 0 && $data_nicu->pemakaian_vap == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AI' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AJ' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AH' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_nicu->kasus_clabsi == 0 && $data_nicu->pemakaian_clabsi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AL' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AM' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AK' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_picu->kasus_cauti == 0 && $data_picu->pemakaian_cauti == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AO' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AP' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AN' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_picu->kasus_vap == 0 && $data_picu->pemakaian_vap == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AR' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AS' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AQ' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_picu->kasus_clabsi == 0 && $data_picu->pemakaian_clabsi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AU' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AV' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AT' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}
			} else {
				$spreadsheet->getActiveSheet()->getCell('D' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('E' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('N' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('O' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('P' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('Q' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('R' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('S' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('T' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('U' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('V' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('W' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('X' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('Y' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('Z' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AA' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AB' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AC' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AD' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AE' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AF' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AG' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AH' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AI' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AJ' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AK' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AL' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AM' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AN' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AO' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AP' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AQ' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AR' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AS' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AT' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AU' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AV' . $indexSheet0)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('M' . $indexSheet0)->setValue('-');

				$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet0 . ':AV' . $indexSheet0)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80ff0000');
			}

			$spreadsheet->getActiveSheet()->getStyle('A' . $indexSheet0)->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('B' . $indexSheet0 . ':AV' . $indexSheet0)->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('A' . $indexSheet0)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('A' . $indexSheet0)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('D' . $indexSheet0 . ':E' . $indexSheet0)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('D' . $indexSheet0 . ':E' . $indexSheet0)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('I' . $indexSheet0 . ':J' . $indexSheet0)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('I' . $indexSheet0 . ':J' . $indexSheet0)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('L' . $indexSheet0)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('L' . $indexSheet0)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet0 . ':AV' . $indexSheet0)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet0 . ':AV' . $indexSheet0)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$indexSheet0++;
			$listData0++;
		}

		// Set Auto Width and Height
		$spreadsheet->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
		// $spreadsheet->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getStyle('M2:AV2')->getAlignment()->setWrapText(true);

		// Rename Sheet Index 0
		$spreadsheet->getActiveSheet()->setTitle('CAUTI, CLABSI, VAP');

		// Sheet SSI
		$spreadsheet->createSheet();
		$spreadsheet->setActiveSheetIndex(1)->setCellValue('A1', 'No.')
			->setCellValue('B1', 'Kode RS')
			->setCellValue('C1', 'Nama RS')
			->setCellValue('D1', 'Periode')
			->setCellValue('E1', 'Terkirim Pada')
			->setCellValue('F1', 'Provinsi')
			->setCellValue('G1', 'Kab/Kota')
			->setCellValue('H1', 'Alamat')
			->setCellValue('I1', 'Kelas')
			->setCellValue('J1', 'Jenis')
			->setCellValue('K1', 'Kepemilikan')
			// ->setCellValue('L1', 'Penyelenggara')
			->setCellValue('L1', 'Telepon')
			->setCellValue('M1', 'Bedah Ortopedi (ORIF)')
			->setCellValue('P1', 'Sektio Sesaria')
			->setCellValue('S1', 'Apendektomi')
			->setCellValue('V1', 'Herniotomi')
			->setCellValue('Y1', 'Katarak')
			->setCellValue('AB1', 'CABG')
			->setCellValue('AE1', 'Tumor Jinak Payudara')
			->setCellValue('M2', 'Jumlah kasus SSI')
			->setCellValue('N2', 'Jumlah Tindakan Operasi')
			->setCellValue('O2', 'Insiden SSI (%)')
			->setCellValue('P2', 'Jumlah kasus SSI')
			->setCellValue('Q2', 'Jumlah Tindakan Operasi')
			->setCellValue('R2', 'Insiden SSI (%)')
			->setCellValue('S2', 'Jumlah kasus SSI')
			->setCellValue('T2', 'Jumlah Tindakan Operasi')
			->setCellValue('U2', 'Insiden SSI (%)')
			->setCellValue('V2', 'Jumlah kasus SSI')
			->setCellValue('W2', 'Jumlah Tindakan Operasi')
			->setCellValue('X2', 'Insiden SSI (%)')
			->setCellValue('Y2', 'Jumlah kasus SSI')
			->setCellValue('Z2', 'Jumlah Tindakan Operasi')
			->setCellValue('AA2', 'Insiden SSI (%)')
			->setCellValue('AB2', 'Jumlah kasus SSI')
			->setCellValue('AC2', 'Jumlah Tindakan Operasi')
			->setCellValue('AD2', 'Insiden SSI (%)')
			->setCellValue('AE2', 'Jumlah kasus SSI')
			->setCellValue('AF2', 'Jumlah Tindakan Operasi')
			->setCellValue('AG2', 'Insiden SSI (%)');

		// Merged Cells
		$spreadsheet->getActiveSheet()->mergeCells('A1:A2');
		$spreadsheet->getActiveSheet()->mergeCells('B1:B2');
		$spreadsheet->getActiveSheet()->mergeCells('C1:C2');
		$spreadsheet->getActiveSheet()->mergeCells('D1:D2');
		$spreadsheet->getActiveSheet()->mergeCells('E1:E2');
		$spreadsheet->getActiveSheet()->mergeCells('F1:F2');
		$spreadsheet->getActiveSheet()->mergeCells('G1:G2');
		$spreadsheet->getActiveSheet()->mergeCells('H1:H2');
		$spreadsheet->getActiveSheet()->mergeCells('I1:I2');
		$spreadsheet->getActiveSheet()->mergeCells('J1:J2');
		$spreadsheet->getActiveSheet()->mergeCells('K1:K2');
		$spreadsheet->getActiveSheet()->mergeCells('L1:L2');
		// $spreadsheet->getActiveSheet()->mergeCells('M1:M2');
		$spreadsheet->getActiveSheet()->mergeCells('M1:O1');
		$spreadsheet->getActiveSheet()->mergeCells('P1:R1');
		$spreadsheet->getActiveSheet()->mergeCells('S1:U1');
		$spreadsheet->getActiveSheet()->mergeCells('V1:X1');
		$spreadsheet->getActiveSheet()->mergeCells('Y1:AA1');
		$spreadsheet->getActiveSheet()->mergeCells('AB1:AD1');
		$spreadsheet->getActiveSheet()->mergeCells('AE1:AG1');

		// Set Border Style
		$spreadsheet->getActiveSheet()->getStyle('A1:A2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('B1:B2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('C1:C2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('D1:D2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('E1:E2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('F1:F2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('G1:G2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('H1:H2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('I1:I2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('J1:J2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('K1:K2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('L1:L2')->applyFromArray($borderStyle);
		// $spreadsheet->getActiveSheet()->getStyle('M1:M2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('M1:O1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('P1:R1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('S1:U1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('V1:X1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('Y1:AA1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AB1:AD1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AE1:AG1')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('N2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('O2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('P2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('Q2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('R2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('S2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('T2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('U2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('V2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('W2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('X2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('Y2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('Z2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AA2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AB2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AC2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AD2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AE2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AF2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('AG2')->applyFromArray($borderStyle);
		$spreadsheet->getActiveSheet()->getStyle('M2')->applyFromArray($borderStyle);

		// Set Alignment
		$spreadsheet->getActiveSheet()->getStyle('A1:AG2')->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
		$spreadsheet->getActiveSheet()->getStyle('A1:AG2')->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);

		// Add Datas
		foreach ($listData as $data) {
			if ($data->KLS_RS == 1) {
				$kelas = 'A';
			} else if ($data->KLS_RS == 2) {
				$kelas = 'B';
			} else if ($data->KLS_RS == 3) {
				$kelas = 'C';
			} else if ($data->KLS_RS == 4) {
				$kelas = 'D';
			} else if ($data->KLS_RS == 5) {
				$kelas = 'D Pratama';
			} else if ($data->KLS_RS == 6) {
				$kelas = 'Belum Ditetapkan';
			}

			$spreadsheet->getActiveSheet()->getCell('A' . $indexSheet1)->setValue($listData1);
			$spreadsheet->getActiveSheet()->getCell('B' . $indexSheet1)->setValue($data->Propinsi);
			$spreadsheet->getActiveSheet()->getCell('C' . $indexSheet1)->setValue($data->RUMAH_SAKIT);
			$spreadsheet->getActiveSheet()->getCell('F' . $indexSheet1)->setValue($data->nama_provinsi);
			$spreadsheet->getActiveSheet()->getCell('G' . $indexSheet1)->setValue($data->nama_kota);
			$spreadsheet->getActiveSheet()->getCell('H' . $indexSheet1)->setValue($data->ALAMAT);
			$spreadsheet->getActiveSheet()->getCell('I' . $indexSheet1)->setValue($kelas);
			$spreadsheet->getActiveSheet()->getCell('J' . $indexSheet1)->setValue($data->jenis);
			$spreadsheet->getActiveSheet()->getCell('K' . $indexSheet1)->setValue($data->kepemilikan);
			// $spreadsheet->getActiveSheet()->getCell('L' . $indexSheet1)->setValue($data->NAMA_PENYELENGGARA);
			$spreadsheet->getActiveSheet()->getCell('L' . $indexSheet1)->setValue($data->TELEPON);

			$data_laporan = $this->models_hais->getLaporanAdmin($data->Propinsi, $bulan, $tahun);
			if (!empty($data_laporan)) {
				$data_laporan = $data_laporan[0];
				$data_orthopedi = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 1);
				$data_seksio_sesaria = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 2);
				$data_apendektomi = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 3);
				$data_herniotomi = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 4);
				$data_katarak = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 5);
				$data_cabg = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 6);
				$data_tjp = $this->models_hais->getDetailLaporan($data_laporan->id, 'data_hais_detail_tindakan_operasi', 'id_tindakan_operasi', 7);

				$spreadsheet->getActiveSheet()->getCell('D' . $indexSheet1)->setValue($data_laporan->periode);
				$spreadsheet->getActiveSheet()->getCell('E' . $indexSheet1)->setValue(date('j M Y', strtotime($data_laporan->tanggal)));
				$spreadsheet->getActiveSheet()->getCell('M' . $indexSheet1)->setValue($data_orthopedi->kasus_ssi);
				$spreadsheet->getActiveSheet()->getCell('N' . $indexSheet1)->setValue($data_orthopedi->tidak_operasi);
				$spreadsheet->getActiveSheet()->getCell('O' . $indexSheet1)->setValue($data_orthopedi->insiden_ssi);
				$spreadsheet->getActiveSheet()->getCell('P' . $indexSheet1)->setValue($data_seksio_sesaria->kasus_ssi);
				$spreadsheet->getActiveSheet()->getCell('Q' . $indexSheet1)->setValue($data_seksio_sesaria->tidak_operasi);
				$spreadsheet->getActiveSheet()->getCell('R' . $indexSheet1)->setValue($data_seksio_sesaria->insiden_ssi);
				$spreadsheet->getActiveSheet()->getCell('S' . $indexSheet1)->setValue($data_apendektomi->kasus_ssi);
				$spreadsheet->getActiveSheet()->getCell('T' . $indexSheet1)->setValue($data_apendektomi->tidak_operasi);
				$spreadsheet->getActiveSheet()->getCell('U' . $indexSheet1)->setValue($data_apendektomi->insiden_ssi);
				$spreadsheet->getActiveSheet()->getCell('V' . $indexSheet1)->setValue($data_herniotomi->kasus_ssi);
				$spreadsheet->getActiveSheet()->getCell('W' . $indexSheet1)->setValue($data_herniotomi->tidak_operasi);
				$spreadsheet->getActiveSheet()->getCell('X' . $indexSheet1)->setValue($data_herniotomi->insiden_ssi);
				$spreadsheet->getActiveSheet()->getCell('Y' . $indexSheet1)->setValue($data_katarak->kasus_ssi);
				$spreadsheet->getActiveSheet()->getCell('Z' . $indexSheet1)->setValue($data_katarak->tidak_operasi);
				$spreadsheet->getActiveSheet()->getCell('AA' . $indexSheet1)->setValue($data_katarak->insiden_ssi);
				$spreadsheet->getActiveSheet()->getCell('AB' . $indexSheet1)->setValue($data_cabg->kasus_ssi);
				$spreadsheet->getActiveSheet()->getCell('AC' . $indexSheet1)->setValue($data_cabg->tidak_operasi);
				$spreadsheet->getActiveSheet()->getCell('AD' . $indexSheet1)->setValue($data_cabg->insiden_ssi);
				$spreadsheet->getActiveSheet()->getCell('AE' . $indexSheet1)->setValue($data_tjp->kasus_ssi);
				$spreadsheet->getActiveSheet()->getCell('AF' . $indexSheet1)->setValue($data_tjp->tidak_operasi);
				$spreadsheet->getActiveSheet()->getCell('AG' . $indexSheet1)->setValue($data_tjp->insiden_ssi);

				if ($data_orthopedi->kasus_ssi == 0 && $data_orthopedi->tidak_operasi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('N' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('O' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_seksio_sesaria->kasus_ssi == 0 && $data_seksio_sesaria->tidak_operasi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('Q' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('R' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('P' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_apendektomi->kasus_ssi == 0 && $data_apendektomi->tidak_operasi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('T' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('U' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('S' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_herniotomi->kasus_ssi == 0 && $data_herniotomi->tidak_operasi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('W' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('X' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('V' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_katarak->kasus_ssi == 0 && $data_katarak->tidak_operasi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('Z' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AA' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('Y' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_cabg->kasus_ssi == 0 && $data_cabg->tidak_operasi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AC' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AD' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AB' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}

				if ($data_tjp->kasus_ssi == 0 && $data_tjp->tidak_operasi == 0) {
					$spreadsheet->getActiveSheet()->getStyle('AF' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AG' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
					$spreadsheet->getActiveSheet()->getStyle('AE' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('8000ff00');
				}
			} else {
				$spreadsheet->getActiveSheet()->getCell('D' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('E' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('N' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('O' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('P' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('Q' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('R' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('S' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('T' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('U' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('V' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('W' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('X' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('Y' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('Z' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AA' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AB' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AC' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AD' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AE' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AF' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('AG' . $indexSheet1)->setValue('-');
				$spreadsheet->getActiveSheet()->getCell('M' . $indexSheet1)->setValue('-');

				$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet1 . ':AG' . $indexSheet1)->getFill()->setFillType(\PhpOffice\PhpSpreadsheet\Style\Fill::FILL_SOLID)->getStartColor()->setARGB('80ff0000');
			}

			$spreadsheet->getActiveSheet()->getStyle('A' . $indexSheet1)->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('B' . $indexSheet1 . ':AG' . $indexSheet1)->applyFromArray($borderStyle);
			$spreadsheet->getActiveSheet()->getStyle('A' . $indexSheet1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('A' . $indexSheet1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('D' . $indexSheet1 . ':E' . $indexSheet1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('D' . $indexSheet1 . ':E' . $indexSheet1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('I' . $indexSheet1 . ':J' . $indexSheet1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('I' . $indexSheet1 . ':J' . $indexSheet1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('L' . $indexSheet1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('L' . $indexSheet1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet1 . ':AG' . $indexSheet1)->getAlignment()->setVertical(\PhpOffice\PhpSpreadsheet\Style\Alignment::VERTICAL_CENTER);
			$spreadsheet->getActiveSheet()->getStyle('M' . $indexSheet1 . ':AG' . $indexSheet1)->getAlignment()->setHorizontal(\PhpOffice\PhpSpreadsheet\Style\Alignment::HORIZONTAL_CENTER);
			$indexSheet1++;
			$listData1++;
		}

		// Set Auto Width and Height
		$spreadsheet->getActiveSheet()->getColumnDimension('A')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('B')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('C')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('D')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('E')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('F')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('G')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('H')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('I')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('J')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('K')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getColumnDimension('L')->setAutoSize(true);
		// $spreadsheet->getActiveSheet()->getColumnDimension('M')->setAutoSize(true);
		$spreadsheet->getActiveSheet()->getStyle('M2:AG2')->getAlignment()->setWrapText(true);

		// Rename Sheet Index 1
		$spreadsheet->getActiveSheet()->setTitle('SSI');

		header('Content-Type: application/vnd.openxmlformats- officedocument.spreadsheetml.sheet');
		header('Content-Disposition: attachment;filename="' . $filename . '.xlsx"');
		header('Cache-Control: max-age=0');
		ob_end_clean();
		$writer = IOFactory::createWriter($spreadsheet, 'Xlsx');
		$writer->save('php://output');
		die;
	}

	private function getSemesterIpcaf()
	{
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

	public function ajax_laporan_ipcaf()
	{
		$datas = $this->models_ipcaf->get_datatables_admin();
		$data = array();
		$no = $_POST['start'];
		$tahun = $_POST['tahun'];
		$semester = $_POST['semester'];

		foreach ($datas as $dt) {
			$skorProgram = $this->models_ipcaf->getFinalSkor($dt->Propinsi, 1, $tahun, $semester);
			$skorPedoman = $this->models_ipcaf->getFinalSkor($dt->Propinsi, 2, $tahun, $semester);
			$skorDiklat = $this->models_ipcaf->getFinalSkor($dt->Propinsi, 3, $tahun, $semester);
			$skorSurveilans = $this->models_ipcaf->getFinalSkor($dt->Propinsi, 4, $tahun, $semester);
			$skorStrategi = $this->models_ipcaf->getFinalSkor($dt->Propinsi, 5, $tahun, $semester);
			$skorMonev = $this->models_ipcaf->getFinalSkor($dt->Propinsi, 6, $tahun, $semester);
			$skorWorkload = $this->models_ipcaf->getFinalSkor($dt->Propinsi, 7, $tahun, $semester);
			$skorLingkungan = $this->models_ipcaf->getFinalSkor($dt->Propinsi, 8, $tahun, $semester);

			$capaianProgram = !empty($skorProgram) ? $skorProgram->capaian_1 : 0;
			$capaianPedoman = !empty($skorPedoman) ? $skorPedoman->capaian_1 : 0;
			$capaianDiklat = !empty($skorDiklat) ? $skorDiklat->capaian_1 : 0;
			$capaianSurveilans = !empty($skorSurveilans) ? $skorSurveilans->capaian_1 : 0;
			$capaianStrategi = !empty($skorStrategi) ? $skorStrategi->capaian_1 : 0;
			$capaianMonev = !empty($skorMonev) ? $skorMonev->capaian_1 : 0;
			$capaianWorkload = !empty($skorWorkload) ? $skorWorkload->capaian_1 : 0;
			$capaianLingkungan = !empty($skorLingkungan) ? $skorLingkungan->capaian_1 : 0;

			$totalCapaian = (float)$capaianDiklat + (float)$capaianLingkungan + (float)$capaianMonev + (float)$capaianPedoman + (float)$capaianProgram + (float)$capaianStrategi + (float)$capaianSurveilans + (float)$capaianWorkload;

			$no++;
			$row = array();

			$row[] = $no;
			$row[] = $dt->Propinsi;
			$row[] = $dt->RUMAH_SAKIT;
			$row[] = $dt->ketua_ppi_rs == '' ? '-' : $dt->ketua_ppi_rs;
			$row[] = $dt->jumlah_bed == 0 ? '-' : $dt->jumlah_bed;
			$row[] = $dt->jumlah_ipcn == 0 ? '-' : $dt->jumlah_ipcn;
			$row[] = $capaianProgram > 0 ? $capaianProgram : '-';
			$row[] = $capaianPedoman > 0 ? $capaianPedoman : '-';
			$row[] = $capaianDiklat > 0 ? $capaianDiklat : '-';
			$row[] = $capaianSurveilans > 0 ? $capaianSurveilans : '-';
			$row[] = $capaianStrategi > 0 ? $capaianStrategi : '-';
			$row[] = $capaianMonev > 0 ? $capaianMonev : '-';
			$row[] = $capaianWorkload > 0 ? $capaianWorkload : '-';
			$row[] = $capaianLingkungan > 0 ? $capaianLingkungan : '-';
			$row[] = $totalCapaian > 0 ? $totalCapaian : '-';

			$data[] = $row;
		}

		$output = array(
			"draw" => $_POST['draw'],
			"recordsTotal" => $this->ajax_rekap_semester->count_all(),
			"recordsFiltered" => $this->ajax_rekap_semester->count_filtered(),
			"data" => $data
		);

		echo json_encode($output);
	}

	public function laporan_ipcaf_admin()
	{
		// print $this->session->userdata();
		// exit;
		$semester = $this->input->post('semester', true);
		$tahun = $this->input->post('tahun', true);
		$thnDefault = date('Y');
		$data['start'] = 0;
		$semDefault = $this->getSemesterIpcaf();

		if (isset($_POST['filter_data'])) {
			if ($semester && !$tahun) {
				$data['semester'] = $semester;
				$data['tahun'] = $thnDefault;
			} else if ($tahun && !$semester) {
				$data['semester'] = $semDefault;
				$data['tahun'] = $tahun;
			} else if ($semester && $tahun) {
				$data['semester'] = $semester;
				$data['tahun'] = $tahun;
			}

			if ($semester === '' && $tahun === '') {
				$data['semester'] = $semDefault;
				$data['tahun'] = $thnDefault;
			}
		} else {
			$data['semester'] = $semDefault;
			$data['tahun'] = $thnDefault;
		}

		// $data['data_rs'] = $this->models_ipcaf>getDataRs();
		$data['provinsi'] = $this->models_ipcaf->getProvinsi();
		// echo '<pre>';
		// print_r($data);
		// echo '</pre>';
		// exit;

		// config & init pagination
		$this->load->library('pagination');
		$config['base_url'] = base_url('admin/dashboard_admin/index');
		$this->pagination->initialize($config);

		$this->load->view('admin/dashboard_admin/header');
		$this->load->view('admin/dashboard_admin/sidebar');
		$this->load->view('admin/dashboard_admin/laporan_ipcaf', $data);
		$this->load->view('admin/dashboard_admin/footer');
	}

	public function laporan_ipcaf()
	{
		$tahun = $this->input->post('tahun', true);

		$data['start'] = 0;
		$data['tahun'] = date('Y');

		if (isset($_POST['filter_data'])) {
			if (!$tahun) {
				$data['data_laporan'] = $this->models_hais->getDataPelaporan($this->session->userdata("kdrs"));
			} else if ($tahun) {
				$data["tahun"] = $tahun;
				$data['data_laporan'] = $this->models_hais->getDataPelaporan($this->session->userdata("kdrs"), null, $tahun);
			}

			if ($tahun === '') {
				$data['data_laporan'] = $this->models_hais->getDataPelaporan($this->session->userdata("kdrs"));
			}
		} else {
			$data['data_laporan'] = $this->models_hais->getDataPelaporan($this->session->userdata("kdrs"));
		}

		$tgl = date('d');
		$bln = date('m');
		if ($tgl <= 10) $bln = $bln - 1;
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

		$data['periode'] = $blnDefault;

		// config & init pagination
		$this->load->library('pagination');
		$config['base_url'] = base_url('admin/dashboard_admin/index');
		$this->pagination->initialize($config);

		$this->load->view('admin/dashboard_user/header');
		$this->load->view('admin/dashboard_user/sidebar');
		$this->load->view('admin/dashboard_user/laporan_ipcaf', $data);
		$this->load->view('admin/dashboard_user/footer');
	}

	public function form_laporan_ipcaf($id = null)
	{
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
			CURLOPT_POSTFIELDS => '{
				"userName": "kifly997@gmail.com",
				"password": "nDTC8ycC"
			}',
			CURLOPT_HTTPHEADER => array(
				'Content-Type: application/json'
			),
			CURLOPT_SSL_VERIFYHOST => false,
			CURLOPT_SSL_VERIFYPEER => false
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
					'Authorization: Bearer ' . $token
				),
			));

			$dataResponse = curl_exec($dataCurl);

			curl_close($dataCurl);

			$decodeDataResponse = json_decode($dataResponse, true);

			if ($decodeDataResponse['status'] == 1) {
				$data['data_rs'] = $decodeDataResponse['data'];
			}
		}

		$data['databulan'] = $this->db->query("SELECT * FROM bulan order by id")->result_array();
		$data['datatahun'] = $this->db->query("SELECT * FROM tahun")->result_array();
		$data['monthNow'] = date("n");

		if ($id != null) {
			$data['laporan_ipcaf'] = $this->models_ipcaf->getPelaporanByIdData($id);
		} else {
			$data['laporan_ipcaf'] = array();
			$data['today'] = $this->tgl_indo(date('Y-m-d'));
		}

		$this->load->view('admin/dashboard_user/header');
		$this->load->view('admin/dashboard_user/sidebar');
		if ($id != null) {
			$this->load->view('admin/dashboard_user/form_edit_laporan_ipcaf', $data);
		} else {
			$tgl = date('d');
			$bln = date('m');
			$thnDefault = date('Y');

			if ($tgl <= 10) $bln = $bln - 1;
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

			$data['periode'] = $blnDefault . ' ' . $thnDefault;
			$this->load->view('admin/dashboard_user/form_laporan_ipcaf', $data);
		}
		$this->load->view('admin/dashboard_user/footer');
	}

	public function simpan_laporan_ipcaf()
	{
		$action = $this->model_form->simpan_laporan_ipcaf();

		if ($action) {
			$state = empty($_POST['id']) ? 'new' : 'edit';

			if ($state == 'new') {
				$this->session->set_flashdata('pesan', 'ditambah');
				redirect('admin/laporan_ipcaf');
			} else {
				$this->session->set_flashdata('pesan', 'diupdate');
				redirect('admin/laporan_ipcaf');
			}
		} else {
			$this->session->set_flashdata('pesan', 'gagal');
			redirect('admin/form_laporan_ipcaf');
		}
	}

	public function hapus_laporan_ipcaf()
	{
		$this->models_hais->hapusLaporanIPCAF();
	}
}

/* End of file admin.php */
/* Location: ./application/controllers/admin.php */