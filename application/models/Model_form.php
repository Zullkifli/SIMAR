<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_form extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	public function get_bulan()
	{
		return $this->db->get('bulan')->result_array();
	}

	public function duplicate_check()
	{
		$bulan = $this->input->post('bulan');
		$tahun = $this->input->post('tahun');
		return $this->db->query("SELECT * from data_rekap WHERE bulan='" . $bulan . "' AND kode_rs='" . $this->session->userdata("kdrs") . "' AND tahun = '" . $tahun . "'")->result_array();
	}

	public function simpan_id_data()
	{
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);
		$bulan = strtoupper(substr($this->input->post('bulan'), 0, 3));
		$id = $_POST['id'] != "" ? $_POST['id'] : 0;
		$id_data = $this->session->userdata("nip") . $bulan . substr($yearnow, 2, 2);
		$data_id = [
			'id_data' => str_replace(' ', '', $id_data),
			'tanggal' => $now,
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'kode_rs' => ($this->session->userdata("nip")),
			'terkirim' => "tidak"
		];

		$statusWTSSE = isset($_POST['checkedWTSSE']) ? $_POST['checkedWTSSE'] : 0;
		$statusPOE = isset($_POST['checkedPOE']) ? $_POST['checkedPOE'] : 0;
		$statusKPK = isset($_POST['checkedKPK']) ? $_POST['checkedKPK'] : 0;

		// echo "ID: " . $id . "<br>";
		// echo "Status WTSSE: " . $statusWTSSE . "<br>";
		// echo "Status POE: " . $statusPOE . "<br>";
		// echo "Status KPK: " . $statusKPK . "<br>";
		// echo "=============================<br>";
		// echo '<pre>';
		// print_r($data_id);
		// echo '</pre><br>';
		// echo "=============================<br>";
		// echo '<pre>';
		// print_r($this->input->post());
		// echo '</pre>';
		// exit;

		if ($id == 0) {
			$this->add_datakkt(str_replace(' ', '', $id_data), $id);
			$this->add_datakip(str_replace(' ', '', $id_data), $id);
			$this->add_datakpapd(str_replace(' ', '', $id_data), $id);
			if ($statusWTSSE == 0) {
				$this->add_datawtsse(str_replace(' ', '', $id_data), $id);
			}
			$this->add_datawtrj(str_replace(' ', '', $id_data), $id);
			if ($statusPOE == 0) {
				$this->add_datapoe(str_replace(' ', '', $id_data), $id);
			}
			$this->add_datakwv(str_replace(' ', '', $id_data), $id);
			$this->add_dataphkl(str_replace(' ', '', $id_data), $id);
			$this->add_datakpf(str_replace(' ', '', $id_data), $id);
			$this->add_dataktcp(str_replace(' ', '', $id_data), $id);
			$this->add_datakupr(str_replace(' ', '', $id_data), $id);
			$this->add_datakwt(str_replace(' ', '', $id_data), $id);
			if ($statusKPK == 0) {
				$this->add_datakpk(str_replace(' ', '', $id_data), $id);
			}

			return $this->db->insert('data_rekap', $data_id) ? true : false;

			// echo "ID: " . $id . "<br>";
			// echo "Status WTSSE: " . $statusWTSSE . "<br>";
			// echo "Status POE: " . $statusPOE . "<br>";
			// echo "Status KPK: " . $statusKPK . "<br>";
			// echo "=============================<br>";
			// echo '<pre>';
			// print_r($data_id);
			// echo '</pre><br>';
			// echo '<pre>';
			// print_r($this->input->post());
			// echo '</pre>';
			// exit;
		} else {
			$this->add_datakkt(str_replace(' ', '', $id_data), $id);
			$this->add_datakip(str_replace(' ', '', $id_data), $id);
			$this->add_datakpapd(str_replace(' ', '', $id_data), $id);
			$this->add_datawtrj(str_replace(' ', '', $id_data), $id);
			$this->add_datakwv(str_replace(' ', '', $id_data), $id);
			$this->add_dataphkl(str_replace(' ', '', $id_data), $id);
			$this->add_datakpf(str_replace(' ', '', $id_data), $id);
			$this->add_dataktcp(str_replace(' ', '', $id_data), $id);
			$this->add_datakupr(str_replace(' ', '', $id_data), $id);
			$this->add_datakwt(str_replace(' ', '', $id_data), $id);

			if ($statusWTSSE == 1) {
				$checkData = $this->checkExistedData('wtsse', $id);

				if (!empty($checkData)) {
					$this->db->where('id_data', $id);
					$this->db->delete('wtsse');
				}
			} else {
				$this->add_datawtsse(str_replace(' ', '', $id_data), $id);
			}

			if ($statusPOE == 1) {
				$checkData = $this->checkExistedData('poe', $id);

				if (!empty($checkData)) {
					$this->db->where('id_data', $id);
					$this->db->delete('poe');
				}
			} else {
				$this->add_datapoe(str_replace(' ', '', $id_data), $id);
			}

			if ($statusKPK == 1) {
				$checkData = $this->checkExistedData('kpk', $id);

				if (!empty($checkData)) {
					$this->db->where('id_data', $id);
					$this->db->delete('kpk');
				}
			} else {
				$this->add_datakpk(str_replace(' ', '', $id_data), $id);
			}

			return true;
			// echo "ID: " . $id . "<br>";
			// echo "Status WTSSE: " . $statusWTSSE . "<br>";
			// echo "Status POE: " . $statusPOE . "<br>";
			// echo "Status KPK: " . $statusKPK . "<br>";
			// echo "=============================<br>";
			// echo '<pre>';
			// print_r($data_id);
			// echo '</pre><br>';
			// echo '<pre>';
			// print_r($this->input->post());
			// echo '</pre>';
			// exit;
		}
	}

	public function add_id_data()
	{
		$date = date('Y-m-d H:i:s');
		$this->db->where('id_data', $this->input->post('id'));
		return $this->db->update('data_rekap', ['terkirim' => 'ya', 'tgl_kirim' => $date]);
	}

	public function add_datakkt($id_data, $id)
	{
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);

		$num = isset($_POST['numerator-kkt']) && $_POST['numerator-kkt'] != '' ? intval($_POST['numerator-kkt']) : 0;
		$denum = isset($_POST['denumerator-kkt']) && $_POST['denumerator-kkt'] != '' ? intval($_POST['denumerator-kkt']) : 0;
		$capaian = $num != 0 && $denum != 0 ? sprintf("%.2f", ($num / $denum * 100)) : 0;

		$data_kkt = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => $this->session->userdata("nip"),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $num,
			'denumerator' => $denum,
			'capaian' => $capaian,
			'analisis' => isset($_POST['analisis-kkt']) && $_POST['analisis-kkt'] != '' ? $_POST['analisis-kkt'] : '-',
			'rtl' => isset($_POST['rtl-kkt']) && $_POST['rtl-kkt'] != '' ? $_POST['rtl-kkt'] : '-'
		];

		// echo "==============================<br>";
		// echo "Data KKT:<br>";
		// echo '<pre>';
		// print_r($data_kkt);
		// echo '</pre>';

		if ($id != 0) {
			$this->db->where('id_data', $id);
			$this->db->update('kkt', $data_kkt);
		} else {
			$this->db->insert('kkt', $data_kkt);
		}
	}

	public function add_datakip($id_data, $id)
	{
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);

		$num = isset($_POST['numerator-kip']) && $_POST['numerator-kip'] != '' ? intval($_POST['numerator-kip']) : 0;
		$denum = isset($_POST['denumerator-kip']) && $_POST['denumerator-kip'] != '' ? intval($_POST['denumerator-kip']) : 0;
		$capaian = $num != 0 && $denum != 0 ? sprintf("%.2f", ($num / $denum * 100)) : 0;

		$data_kip = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => $this->session->userdata("nip"),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $num,
			'denumerator' => $denum,
			'capaian' => $capaian,
			'analisis' => isset($_POST['analisis-kip']) && $this->input->post('analisis-kip') != '' ? $_POST['analisis-kip'] : '-',
			'rtl' => isset($_POST['rtl-kip']) && $this->input->post('rtl-kip') != '' ? $_POST['rtl-kip'] : '-'
		];

		// echo "==============================<br>  ";
		// echo "Data KIP:<br>";
		// echo '<pre>';
		// print_r($data_kip);
		// echo '</pre>';

		if ($id != 0) {
			$this->db->where('id_data', $id);
			$this->db->update('kip', $data_kip);
		} else {
			$this->db->insert('kip', $data_kip);
		}
	}

	public function add_datakpapd($id_data, $id)
	{
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);

		$num = isset($_POST['numerator-kpad']) && $_POST['numerator-kpad'] != '' ? intval($_POST['numerator-kpad']) : 0;
		$denum = isset($_POST['denumerator-kpad']) && $_POST['denumerator-kpad'] != '' ? intval($_POST['denumerator-kpad']) : 0;
		$capaian = $num != 0 && $denum != 0 ? sprintf("%.2f", ($num / $denum * 100)) : 0;

		$data_kpad = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => $this->session->userdata("nip"),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $num,
			'denumerator' => $denum,
			'capaian' => $capaian,
			'analisis' => isset($_POST['analisis-kpad']) && $_POST['analisis-kpad'] != '' ? $_POST['analisis-kpad'] : '-',
			'rtl' => isset($_POST['rtl-kpad']) && $_POST['rtl-kpad'] != '' ? $_POST['rtl-kpad'] : '-'
		];

		// echo "==============================<br>";
		// echo "Data KPAPD:<br>";
		// echo '<pre>';
		// print_r($data_kpad);
		// echo '</pre>';

		if ($id != 0) {
			$this->db->where('id_data', $id);
			$this->db->update('kpapd', $data_kpad);
		} else {
			$this->db->insert('kpapd', $data_kpad);
		}
	}

	public function add_datawtsse($id_data, $id)
	{
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);

		$num = isset($_POST['numerator-wtsse']) && $_POST['numerator-wtsse'] != '' ? intval($_POST['numerator-wtsse']) : 0;
		$denum = isset($_POST['denumerator-wtsse']) && $_POST['denumerator-wtsse'] != '' ? intval($_POST['denumerator-wtsse']) : 0;
		$capaian = $num != 0 && $denum != 0 ? sprintf("%.2f", ($num / $denum * 100)) : 0;

		$data_wtsse = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => $this->session->userdata("nip"),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $num,
			'denumerator' => $denum,
			'capaian' => $capaian,
			'analisis' => isset($_POST['analisis-wtsse']) && $_POST['analisis-wtsse'] != '' ? $_POST['analisis-wtsse'] : '-',
			'rtl' => isset($_POST['rtl-wtsse']) && $_POST['rtl-wtsse'] != '' ? $_POST['rtl-wtsse'] : '-'
		];

		// echo "==============================<br>";
		// echo "Data WTSSE:<br>";
		// echo '<pre>';
		// print_r($data_wtsse);
		// echo '</pre>';

		if ($id != 0) {
			$checkData = $this->checkExistedData('wtsse', $id);

			if (empty($checkData)) {
				$this->db->insert('wtsse', $data_wtsse);
			} else {
				$this->db->where('id_data', $id);
				$this->db->update('wtsse', $data_wtsse);
			}
		} else {
			$this->db->insert('wtsse', $data_wtsse);
		}
	}

	public function add_datawtrj($id_data, $id)
	{
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);

		$num = isset($_POST['numerator-wtrj']) && $_POST['numerator-wtrj'] != '' ? intval($_POST['numerator-wtrj']) : 0;
		$denum = isset($_POST['denumerator-wtrj']) && $_POST['denumerator-wtrj'] != '' ? intval($_POST['denumerator-wtrj']) : 0;
		$capaian = $num != 0 && $denum != 0 ? sprintf("%.2f", ($num / $denum * 100)) : 0;

		$data_wtrj = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => $this->session->userdata("nip"),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $num,
			'denumerator' => $denum,
			'capaian' => $capaian,
			'analisis' => isset($_POST['analisis-wtrj']) && $_POST['analisis-wtrj'] != '' ? $_POST['analisis-wtrj'] : '-',
			'rtl' => isset($_POST['rtl-wtrj']) && $_POST['rtl-wtrj'] != '' ? $_POST['rtl-wtrj'] : '-'
		];

		// echo "==============================<br>";
		// echo "Data WTRJ:<br>";
		// echo '<pre>';
		// print_r($data_wtrj);
		// echo '</pre>';

		if ($id != 0) {
			$this->db->where('id_data', $id);
			$this->db->update('wtrj', $data_wtrj);
		} else {
			$this->db->insert('wtrj', $data_wtrj);
		}
	}

	public function add_datapoe($id_data, $id)
	{
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);

		$num = isset($_POST['numerator-poe']) && $_POST['numerator-poe'] != '' ? intval($_POST['numerator-poe']) : 0;
		$denum = isset($_POST['denumerator-poe']) && $_POST['denumerator-poe'] != '' ? intval($_POST['denumerator-poe']) : 0;
		$capaian = $num != 0 && $denum != 0 ? sprintf("%.2f", ($num / $denum * 100)) : 0;

		$data_poe = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => $this->session->userdata("nip"),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $num,
			'denumerator' => $denum,
			'capaian' => $capaian,
			'analisis' => isset($_POST['analisis-poe']) && $_POST['analisis-poe'] != '' ? $_POST['analisis-poe'] : '-',
			'rtl' => isset($_POST['rtl-poe']) && $_POST['rtl-poe'] != '' ? $_POST['rtl-poe'] : '-'
		];

		// echo "==============================<br>";
		// echo "Data POE:<br>";
		// echo '<pre>';
		// print_r($data_poe);
		// echo '</pre>';

		if ($id != 0) {
			$checkData = $this->checkExistedData('poe', $id);

			if (empty($checkData)) {
				$this->db->insert('poe', $data_poe);
			} else {
				$this->db->where('id_data', $id);
				$this->db->update('poe', $data_poe);
			}
		} else {
			$this->db->insert('poe', $data_poe);
		}
	}

	public function add_datakwv($id_data, $id)
	{
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);

		$num = isset($_POST['numerator-kwv']) && $_POST['numerator-kwv'] != '' ? intval($_POST['numerator-kwv']) : 0;
		$denum = isset($_POST['denumerator-kwv']) && $_POST['denumerator-kwv'] != '' ? intval($_POST['denumerator-kwv']) : 0;
		$capaian = $num != 0 && $denum != 0 ? sprintf("%.2f", ($num / $denum * 100)) : 0;

		$data_kwv = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => $this->session->userdata("nip"),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $num,
			'denumerator' => $denum,
			'capaian' => $capaian,
			'analisis' => isset($_POST['analisis-kwv']) && $_POST['analisis-kwv'] != '' ? $_POST['analisis-kwv'] : '-',
			'rtl' => isset($_POST['rtl-kwv']) && $_POST['rtl-kwv'] != '' ? $_POST['rtl-kwv'] : '-'
		];

		// echo "==============================<br>";
		// echo "Data KWV:<br>";
		// echo '<pre>';
		// print_r($data_kwv);
		// echo '</pre>';

		if ($id != 0) {
			$this->db->where('id_data', $id);
			$this->db->update('kwv', $data_kwv);
		} else {
			$this->db->insert('kwv', $data_kwv);
		}
	}

	public function add_dataphkl($id_data, $id)
	{
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);

		$num = isset($_POST['numerator-phkl']) && $_POST['numerator-phkl'] != '' ? intval($_POST['numerator-phkl']) : 0;
		$denum = isset($_POST['denumerator-phkl']) && $_POST['denumerator-phkl'] != '' ? intval($_POST['denumerator-phkl']) : 0;
		$capaian = $num != 0 && $denum != 0 ? sprintf("%.2f", ($num / $denum * 100)) : 0;

		$data_phkl = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => $this->session->userdata("nip"),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $num,
			'denumerator' => $denum,
			'capaian' => $capaian,
			'analisis' => isset($_POST['analisis-phkl']) && $_POST['analisis-phkl'] != '' ? $_POST['analisis-phkl'] : '-',
			'rtl' => isset($_POST['rtl-phkl']) && $_POST['rtl-phkl'] != '' ? $_POST['rtl-phkl'] : '-'
		];

		// echo "==============================<br>";
		// echo "Data PHKL:<br>";
		// echo '<pre>';
		// print_r($data_phkl);
		// echo '</pre>';

		if ($id != 0) {
			$this->db->where('id_data', $id);
			$this->db->update('phkl', $data_phkl);
		} else {
			$this->db->insert('phkl', $data_phkl);
		}
	}

	public function add_datakpf($id_data, $id)
	{
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);

		$num = isset($_POST['numerator-kpfn_kpf']) && $_POST['numerator-kpfn_kpf'] != '' ? intval($_POST['numerator-kpfn_kpf']) : 0;
		$denum = isset($_POST['denumerator-kpfn_kpf']) && $_POST['denumerator-kpfn_kpf'] != '' ? intval($_POST['denumerator-kpfn_kpf']) : 0;
		$capaian = $num != 0 && $denum != 0 ? sprintf("%.2f", ($num / $denum * 100)) : 0;

		$data_kpfn_kpf = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => $this->session->userdata("nip"),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $num,
			'denumerator' => $denum,
			'capaian' => $capaian,
			'analisis' => isset($_POST['analisis-kpfn_kpf']) && $_POST['analisis-kpfn_kpf'] != '' ? $_POST['analisis-kpfn_kpf'] : '-',
			'rtl' => isset($_POST['rtl-kpfn_kpf']) && $_POST['rtl-kpfn_kpf'] != '' ? $_POST['rtl-kpfn_kpf'] : '-'
		];

		// echo "==============================<br>";
		// echo "Data KPFN:<br>";
		// echo '<pre>';
		// print_r($data_kpfn_kpf);
		// echo '</pre>';

		if ($id != 0) {
			$this->db->where('id_data', $id);
			$this->db->update('kpfn_kpf', $data_kpfn_kpf);
		} else {
			$this->db->insert('kpfn_kpf', $data_kpfn_kpf);
		}
	}

	public function add_dataktcp($id_data, $id)
	{
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);

		$num = isset($_POST['numerator-ktcp']) && $_POST['numerator-ktcp'] != '' ? intval($_POST['numerator-ktcp']) : 0;
		$denum = isset($_POST['denumerator-ktcp']) && $_POST['denumerator-ktcp'] != '' ? intval($_POST['denumerator-ktcp']) : 0;
		$capaian = $num != 0 && $denum != 0 ? sprintf("%.2f", ($num / $denum * 100)) : 0;

		$data_ktcp = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => $this->session->userdata("nip"),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $num,
			'denumerator' => $denum,
			'capaian' => $capaian,
			'analisis' => isset($_POST['analisis-ktcp']) && $_POST['analisis-ktcp'] != '' ? $_POST['analisis-ktcp'] : '-',
			'rtl' => isset($_POST['rtl-ktcp']) && $_POST['rtl-ktcp'] != '' ? $_POST['rtl-ktcp'] : '-'
		];

		// echo "==============================<br>";
		// echo "Data KTCP:<br>";
		// echo '<pre>';
		// print_r($data_ktcp);
		// echo '</pre>';

		if ($id != 0) {
			$this->db->where('id_data', $id);
			$this->db->update('ktcp', $data_ktcp);
		} else {
			$this->db->insert('ktcp', $data_ktcp);
		}
	}

	public function add_datakupr($id_data, $id)
	{
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);

		$num = isset($_POST['numerator-kupr']) && $_POST['numerator-kupr'] != '' ? intval($_POST['numerator-kupr']) : 0;
		$denum = isset($_POST['denumerator-kupr']) && $_POST['denumerator-kupr'] != '' ? intval($_POST['denumerator-kupr']) : 0;
		$capaian = $num != 0 && $denum != 0 ? sprintf("%.2f", ($num / $denum * 100)) : 0;

		$data_kupr = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => $this->session->userdata("nip"),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $num,
			'denumerator' => $denum,
			'capaian' => $capaian,
			'analisis' => isset($_POST['analisis-kupr']) && $_POST['analisis-kupr'] != '' ? $_POST['analisis-kupr'] : '-',
			'rtl' => isset($_POST['rtl-kupr']) && $_POST['rtl-kupr'] != '' ? $_POST['rtl-kupr'] : '-'
		];

		// echo "==============================<br>";
		// echo "Data KUPR:<br>";
		// echo '<pre>';
		// print_r($data_kupr);
		// echo '</pre>';

		if ($id != 0) {
			$this->db->where('id_data', $id);
			$this->db->update('kupr', $data_kupr);
		} else {
			$this->db->insert('kupr', $data_kupr);
		}
	}

	public function add_datakwt($id_data, $id)
	{
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);

		$num = isset($_POST['numerator-kwt']) && $_POST['numerator-kwt'] != '' ? intval($_POST['numerator-kwt']) : 0;
		$denum = isset($_POST['denumerator-kwt']) && $_POST['denumerator-kwt'] != '' ? intval($_POST['denumerator-kwt']) : 0;
		$capaian = $num != 0 && $denum != 0 ? sprintf("%.2f", ($num / $denum * 100)) : 0;

		$data_kwt = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => $this->session->userdata("nip"),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $num,
			'denumerator' => $denum,
			'capaian' => $capaian,
			'analisis' => isset($_POST['analisis-kwt']) && $_POST['analisis-kwt'] != '' ? $_POST['analisis-kwt'] : '-',
			'rtl' => isset($_POST['rtl-kwt']) && $_POST['rtl-kwt'] != '' ? $_POST['rtl-kwt'] : '-'
		];

		// echo "==============================<br>";
		// echo "Data KWT:<br>";
		// echo '<pre>';
		// print_r($data_kwt);
		// echo '</pre>';

		if ($id != 0) {
			$this->db->where('id_data', $id);
			$this->db->update('kwt', $data_kwt);
		} else {
			$this->db->insert('kwt', $data_kwt);
		}
	}

	public function add_datakpk($id_data, $id)
	{
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);

		$data_kpk = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => ($this->session->userdata("nip")),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'capaian' => isset($_POST['capaian-kpk']) && $_POST['capaian-kpk'] != '' ? $_POST['capaian-kpk'] : 0,
			'analisis' => isset($_POST['analisis-kpk']) && $_POST['analisis-kpk'] != '' ? $_POST['analisis-kpk'] : '-',
			'rtl' => isset($_POST['rtl-kpk']) && $_POST['rtl-kpk'] != '' ? $_POST['rtl-kpk'] : '-'
		];

		// echo "==============================<br>";
		// echo "Data KPK:<br>";
		// echo '<pre>';
		// print_r($data_kpk);
		// echo '</pre>';

		if ($id != 0) {
			$checkData = $this->checkExistedData('kpk', $id);

			if (empty($checkData)) {
				$this->db->insert('kpk', $data_kpk);
			} else {
				$this->db->where('id_data', $id);
				$this->db->update('kpk', $data_kpk);
			}
		} else {
			$this->db->insert('kpk', $data_kpk);
		}
	}

	public function simpanform()
	{

		$this->db->select('data_rekap.id_data AS rekap_id, data_rekap.terkirim AS terkirim, data_rekap.tanggal AS tanggal, data_rekap.bulan AS data_bulan,data_rekap.tahun AS data_tahun, data_rekap.kode_rs AS rekap_koders, data_rs.NAMA_RS AS data_NAMARS, data_rs.ALAMAT AS data_ALAMATRS, data_rs.KABUPATEN AS data_KABUPATENRS, data_rs.NAMA_PROPINSI AS data_propinsi, data_rs.KELAS AS data_kelas, data_rs.JENIS AS data_jenis, data_rs.PENYELENGGARA AS data_penyelenggara, data_rs.TELEPON AS data_telepon, 
							kkt.numerator AS num_kkt, kkt.denumerator AS denum_kkt, kkt.capaian AS capaian_kkt, kkt.analisis AS analisis_kkt,kkt.rtl AS rtl_kkt, 
							kip.numerator AS num_kip, kip.denumerator AS denum_kip, kip.capaian AS capaian_kip, kip.analisis AS analisis_kip,kip.rtl AS rtl_kip');
		$this->db->select('kpapd.numerator AS num_kpapd, kpapd.denumerator AS denum_kpapd, kpapd.capaian AS capaian_kpapd, kpapd.analisis AS analisis_kpapd,kpapd.rtl AS rtl_kpapd');
		$this->db->select('wtsse.numerator AS num_wtsse, wtsse.denumerator AS denum_wtsse, wtsse.capaian AS capaian_wtsse, wtsse.analisis AS analisis_wtsse,wtsse.rtl AS rtl_wtsse');
		$this->db->select('wtrj.numerator AS num_wtrj, wtrj.denumerator AS denum_wtrj, wtrj.capaian AS capaian_wtrj, wtrj.analisis AS analisis_wtrj,wtrj.rtl AS rtl_wtrj');
		$this->db->select('poe.numerator AS num_poe, poe.denumerator AS denum_poe, poe.capaian AS capaian_poe, poe.analisis AS analisis_poe,poe.rtl AS rtl_poe');
		$this->db->select('kwv.numerator AS num_kwv, kwv.denumerator AS denum_kwv, kwv.capaian AS capaian_kwv, kwv.analisis AS analisis_kwv,kwv.rtl AS rtl_kwv');
		$this->db->select('phkl.numerator AS num_phkl, phkl.denumerator AS denum_phkl, phkl.capaian AS capaian_phkl, phkl.analisis AS analisis_phkl,phkl.rtl AS rtl_phkl');
		$this->db->select('kpfn_kpf.numerator AS num_kpfn_kpf, kpfn_kpf.denumerator AS denum_kpfn_kpf, kpfn_kpf.capaian AS capaian_kpfn_kpf, kpfn_kpf.analisis AS analisis_kpfn_kpf,kpfn_kpf.rtl AS rtl_kpfn_kpf');
		$this->db->select('ktcp.numerator AS num_ktcp, ktcp.denumerator AS denum_ktcp, ktcp.capaian AS capaian_ktcp, ktcp.analisis AS analisis_ktcp,ktcp.rtl AS rtl_ktcp');
		$this->db->select('kupr.numerator AS num_kupr, kupr.denumerator AS denum_kupr, kupr.capaian AS capaian_kupr, kupr.analisis AS analisis_kupr,kupr.rtl AS rtl_kupr');
		$this->db->select('kwt.numerator AS num_kwt, kwt.denumerator AS denum_kwt, kwt.capaian AS capaian_kwt, kwt.analisis AS analisis_kwt,kwt.rtl AS rtl_kwt');
		$this->db->select('kpk.numerator AS num_kpk, kpk.denumerator AS denum_kpk, kpk.capaian AS capaian_kpk, kpk.analisis AS analisis_kpk,kpk.rtl AS rtl_kpk');
		$this->db->from('data_rekap');
		$this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_rs');
		$this->db->join('kkt', 'kkt.id_data = data_rekap.id_data');
		$this->db->join('kip', 'kip.id_data = data_rekap.id_data');
		$this->db->join('wtsse', 'wtsse.id_data = data_rekap.id_data');
		$this->db->join('wtrj', 'wtrj.id_data = data_rekap.id_data');
		$this->db->join('poe', 'poe.id_data = data_rekap.id_data');
		$this->db->join('kwv', 'kwv.id_data = data_rekap.id_data');
		$this->db->join('phkl', 'phkl.id_data = data_rekap.id_data');
		$this->db->join('kpfn_kpf', 'kpfn_kpf.id_data = data_rekap.id_data');
		$this->db->join('ktcp', 'ktcp.id_data = data_rekap.id_data');
		$this->db->join('kupr', 'kupr.id_data = data_rekap.id_data');
		$this->db->join('kwt', 'kwt.id_data = data_rekap.id_data');
		$this->db->join('kpk', 'kpk.id_data = data_rekap.id_data');
		$this->db->join('kpapd', 'kpapd.id_data = data_rekap.id_data');
		$this->db->order_by('rekap_koders');
		$this->db->order_by('tanggal', 'desc');
		$this->db->where('data_rekap.kode_rs', $this->session->userdata("nip"));
		$this->db->where('data_rekap.terkirim', 'tidak');

		return $this->db->get()->result_array();
	}
	function cek_isi($isi)
	{
		if (isset($isi)) {
			return $isi;
		} else {
			return 1;
		}
	}
	public function simpan_laporan_hais()
	{
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$now = mdate($datestring, $time);
		$periodeSplit = explode(' ', $this->input->post('periode'));
		$id = $_POST['id'];

		switch ($periodeSplit[0]) {
			case "Januari":
				$bulan = '01';
				break;
			case "Februari":
				$bulan = '02';
				break;
			case "Maret":
				$bulan = '03';
				break;
			case "April":
				$bulan = '04';
				break;
			case "Mei":
				$bulan = '05';
				break;
			case "Juni":
				$bulan = '06';
				break;
			case "Juli":
				$bulan = '07';
				break;
			case "Agustus":
				$bulan = '08';
				break;
			case "September":
				$bulan = '09';
				break;
			case "Oktober":
				$bulan = '10';
				break;
			case "November":
				$bulan = '11';
				break;
			case "Desember":
				$bulan = '12';
				break;
		}

		$id_data = $this->session->userdata("kdrs") . $bulan . date('y');
		$data_hais = [
			'periode' 		=> $this->input->post('periode'),
			'kode_rs' 		=> $this->session->userdata("kdrs"),
			'nama_rs' 		=> $this->input->post('nama_rs'),
			'alamat' 		=> $this->input->post('alamat_rs'),
			'kelas_rs' 		=> $this->input->post('kelas_rs'),
			'akreditasi' 	=> $this->input->post('akreditasi_rs'),
			'jumlah_tt' 	=> $this->input->post('jumlah_tt'),
			'ruangan_icu'	=> $this->cek_isi($this->input->post('checkedIcu')),
			'ruangan_hcu'	=> $this->cek_isi($this->input->post('checkedHcu')),
			'ruangan_nicu'	=> $this->cek_isi($this->input->post('checkedNicu')),
			'ruangan_picu'	=> $this->cek_isi($this->input->post('checkedPicu')),
			'orthopedi'		=> $this->cek_isi($this->input->post('checkedOrthopedi')),
			'seksio_sesaria' => $this->cek_isi($this->input->post('checkedSeksioSesaria')),
			'apendektomi'	=> $this->cek_isi($this->input->post('checkedApendektomi')),
			'herniotomi'	=> $this->cek_isi($this->input->post('checkedHerniotomi')),
			'katarak'		=> $this->cek_isi($this->input->post('checkedKatarak')),
			'cabg'			=> $this->cek_isi($this->input->post('checkedCabg')),
			'tjp'			=> $this->cek_isi($this->input->post('checkedTjp')),
		];

		if (empty($id)) {
			// Tabel 1
			if ($data_hais['ruangan_icu'] == 1) {
				$this->simpan_data_icu($id_data, $id);
			}

			if ($data_hais['ruangan_hcu'] == 1) {
				$this->simpan_data_hcu($id_data, $id);
			}

			if ($data_hais['ruangan_nicu'] == 1) {
				$this->simpan_data_nicu($id_data, $id);
			}

			if ($data_hais['ruangan_picu'] == 1) {
				$this->simpan_data_picu($id_data, $id);
			}
			// End of Table 1

			// Tabel 2
			if ($data_hais['orthopedi'] == 1) {
				$this->simpan_data_orthopedi($id_data, $id);
			}

			if ($data_hais['seksio_sesaria'] == 1) {
				$this->simpan_data_seksio_sesaria($id_data, $id);
			}

			if ($data_hais['apendektomi'] == 1) {
				$this->simpan_data_apendektomi($id_data, $id);
			}

			if ($data_hais['herniotomi'] == 1) {
				$this->simpan_data_herniotomi($id_data, $id);
			}

			if ($data_hais['katarak'] == 1) {
				$this->simpan_data_katarak($id_data, $id);
			}

			if ($data_hais['cabg'] == 1) {
				$this->simpan_data_cabg($id_data, $id);
			}

			if ($data_hais['tjp'] == 1) {
				$this->simpan_data_tjp($id_data, $id);
			}
			// End of Table 2

			$data_hais['id'] = $id_data;
			$data_hais['tanggal'] = $now;
			return $this->db->insert('data_hais', $data_hais);
		} else {
			// Tabel 1
			if ($data_hais['ruangan_icu'] == 1) {
				$this->simpan_data_icu($id_data, $id);
			}

			if ($data_hais['ruangan_hcu'] == 1) {
				$this->simpan_data_hcu($id_data, $id);
			}

			if ($data_hais['ruangan_nicu'] == 1) {
				$this->simpan_data_nicu($id_data, $id);
			}

			if ($data_hais['ruangan_picu'] == 1) {
				$this->simpan_data_picu($id_data, $id);
			}
			// End of Table 1

			// Tabel 2
			if ($data_hais['orthopedi'] == 1) {
				$this->simpan_data_orthopedi($id_data, $id);
			}

			if ($data_hais['seksio_sesaria'] == 1) {
				$this->simpan_data_seksio_sesaria($id_data, $id);
			}

			if ($data_hais['apendektomi'] == 1) {
				$this->simpan_data_apendektomi($id_data, $id);
			}

			if ($data_hais['herniotomi'] == 1) {
				$this->simpan_data_herniotomi($id_data, $id);
			}

			if ($data_hais['katarak'] == 1) {
				$this->simpan_data_katarak($id_data, $id);
			}

			if ($data_hais['cabg'] == 1) {
				$this->simpan_data_cabg($id_data, $id);
			}

			if ($data_hais['tjp'] == 1) {
				$this->simpan_data_tjp($id_data, $id);
			}
			// End of Table 2

			$this->db->where('id', $id);
			return $this->db->update('data_hais', $data_hais);
		}
	}

	function checkDetailHais($tabel, $id_data, $kolom_second_table, $id_second_table)
	{
		$this->db->from($tabel);
		$this->db->where('id_data_hais', $id_data);
		$this->db->where($kolom_second_table, $id_second_table);

		return $this->db->get()->row();
	}

	public function simpan_data_icu($id_data, $id)
	{
		$data_icu = [
			'id_ruangan'		=> 6,
			'kasus_cauti' 		=> $this->input->post('kasusCautiIcu'),
			'pemakaian_cauti'	=> $this->input->post('jmlhHariCautiIcu'),
			'insiden_cauti'		=> $this->input->post('insidenCautiIcu'),
			'kasus_vap' 		=> $this->input->post('kasusVapIcu'),
			'pemakaian_vap'		=> $this->input->post('jmlhHariVapIcu'),
			'insiden_vap'		=> $this->input->post('insidenVapIcu'),
			'kasus_clabsi' 		=> $this->input->post('kasusClabsiIcu'),
			'pemakaian_clabsi'	=> $this->input->post('jmlhHariClabsiIcu'),
			'insiden_clabsi'	=> $this->input->post('insidenClabsiIcu')
		];

		if (!empty($id)) {
			$datas = $this->checkDetailHais('data_hais_detail_ruangan', $id, 'id_ruangan', 6);

			if ($datas) {
				$this->db->where('id_data_hais', $id);
				$this->db->where('id_ruangan', 6);
				$this->db->update('data_hais_detail_ruangan', $data_icu);
			} else {
				$data_icu['id_data_hais'] = $id_data;
				$this->db->insert('data_hais_detail_ruangan', $data_icu);
			}
		} else {
			$data_icu['id_data_hais'] = $id_data;
			$this->db->insert('data_hais_detail_ruangan', $data_icu);
		}
	}

	public function simpan_data_hcu($id_data, $id)
	{
		$data_hcu = [
			'id_ruangan'		=> 7,
			'kasus_cauti' 		=> $this->input->post('kasusCautiHcu'),
			'pemakaian_cauti'	=> $this->input->post('jmlhHariCautiHcu'),
			'insiden_cauti'		=> $this->input->post('insidenCautiHcu'),
			'kasus_vap' 		=> $this->input->post('kasusVapHcu'),
			'pemakaian_vap'		=> $this->input->post('jmlhHariVapHcu'),
			'insiden_vap'		=> $this->input->post('insidenVapHcu'),
			'kasus_clabsi' 		=> $this->input->post('kasusClabsiHcu'),
			'pemakaian_clabsi'	=> $this->input->post('jmlhHariClabsiHcu'),
			'insiden_clabsi'	=> $this->input->post('insidenClabsiHcu')
		];

		if (!empty($id)) {
			$datas = $this->checkDetailHais('data_hais_detail_ruangan', $id, 'id_ruangan', 7);

			if ($datas) {
				$this->db->where('id_data_hais', $id);
				$this->db->where('id_ruangan', 7);
				$this->db->update('data_hais_detail_ruangan', $data_hcu);
			} else {
				$data_hcu['id_data_hais'] = $id_data;
				$this->db->insert('data_hais_detail_ruangan', $data_hcu);
			}
		} else {
			$data_hcu['id_data_hais'] = $id_data;
			$this->db->insert('data_hais_detail_ruangan', $data_hcu);
		}
	}

	public function simpan_data_nicu($id_data, $id)
	{
		$data_nicu = [
			'id_ruangan'		=> 10,
			'kasus_cauti' 		=> $this->input->post('kasusCautiNicu'),
			'pemakaian_cauti'	=> $this->input->post('jmlhHariCautiNicu'),
			'insiden_cauti'		=> $this->input->post('insidenCautiNicu'),
			'kasus_vap' 		=> $this->input->post('kasusVapNicu'),
			'pemakaian_vap'		=> $this->input->post('jmlhHariVapNicu'),
			'insiden_vap'		=> $this->input->post('insidenVapNicu'),
			'kasus_clabsi' 		=> $this->input->post('kasusClabsiNicu'),
			'pemakaian_clabsi'	=> $this->input->post('jmlhHariClabsiNicu'),
			'insiden_clabsi'	=> $this->input->post('insidenClabsiNicu')
		];

		if (!empty($id)) {
			$datas = $this->checkDetailHais('data_hais_detail_ruangan', $id, 'id_ruangan', 10);

			if ($datas) {
				$this->db->where('id_data_hais', $id);
				$this->db->where('id_ruangan', 10);
				$this->db->update('data_hais_detail_ruangan', $data_nicu);
			} else {
				$data_nicu['id_data_hais'] = $id_data;
				$this->db->insert('data_hais_detail_ruangan', $data_nicu);
			}
		} else {
			$data_nicu['id_data_hais'] = $id_data;
			$this->db->insert('data_hais_detail_ruangan', $data_nicu);
		}
	}

	public function simpan_data_picu($id_data, $id)
	{
		$data_picu = [
			'id_ruangan'		=> 11,
			'kasus_cauti' 		=> $this->input->post('kasusCautiPicu'),
			'pemakaian_cauti'	=> $this->input->post('jmlhHariCautiPicu'),
			'insiden_cauti'		=> $this->input->post('insidenCautiPicu'),
			'kasus_vap' 		=> $this->input->post('kasusVapPicu'),
			'pemakaian_vap'		=> $this->input->post('jmlhHariVapPicu'),
			'insiden_vap'		=> $this->input->post('insidenVapPicu'),
			'kasus_clabsi' 		=> $this->input->post('kasusClabsiPicu'),
			'pemakaian_clabsi'	=> $this->input->post('jmlhHariClabsiPicu'),
			'insiden_clabsi'	=> $this->input->post('insidenClabsiPicu')
		];

		if (!empty($id)) {
			$datas = $this->checkDetailHais('data_hais_detail_ruangan', $id, 'id_ruangan', 11);

			if ($datas) {
				$this->db->where('id_data_hais', $id);
				$this->db->where('id_ruangan', 11);
				$this->db->update('data_hais_detail_ruangan', $data_picu);
			} else {
				$data_picu['id_data_hais'] = $id_data;
				$this->db->insert('data_hais_detail_ruangan', $data_picu);
			}
		} else {
			$data_picu['id_data_hais'] = $id_data;
			$this->db->insert('data_hais_detail_ruangan', $data_picu);
		}
	}

	public function simpan_data_orthopedi($id_data, $id)
	{
		$data_orthopedi = [
			'id_tindakan_operasi'	=> 1,
			'kasus_ssi'				=> $this->input->post('kasusOrthopedi'),
			'tidak_operasi'			=> $this->input->post('tindakanOrthopedi'),
			'insiden_ssi'			=> $this->input->post('insidenOrthopedi')
		];

		if (!empty($id)) {
			$datas = $this->checkDetailHais('data_hais_detail_tindakan_operasi', $id, 'id_tindakan_operasi', 1);

			if ($datas) {
				$this->db->where('id_data_hais', $id);
				$this->db->where('id_tindakan_operasi', 1);
				$this->db->update('data_hais_detail_tindakan_operasi', $data_orthopedi);
			} else {
				$data_orthopedi['id_data_hais'] = $id_data;
				$this->db->insert('data_hais_detail_tindakan_operasi', $data_orthopedi);
			}
		} else {
			$data_orthopedi['id_data_hais'] = $id_data;
			$this->db->insert('data_hais_detail_tindakan_operasi', $data_orthopedi);
		}
	}

	public function simpan_data_seksio_sesaria($id_data, $id)
	{
		$data_seksio_sesaria = [
			'id_tindakan_operasi'	=> 2,
			'kasus_ssi'				=> $this->input->post('kasusSeksioSesaria'),
			'tidak_operasi'			=> $this->input->post('tindakanSeksioSesaria'),
			'insiden_ssi'			=> $this->input->post('insidenSeksioSesaria')
		];

		if (!empty($id)) {
			$datas = $this->checkDetailHais('data_hais_detail_tindakan_operasi', $id, 'id_tindakan_operasi', 2);

			if ($datas) {
				$this->db->where('id_data_hais', $id);
				$this->db->where('id_tindakan_operasi', 2);
				$this->db->update('data_hais_detail_tindakan_operasi', $data_seksio_sesaria);
			} else {
				$data_seksio_sesaria['id_data_hais'] = $id_data;
				$this->db->insert('data_hais_detail_tindakan_operasi', $data_seksio_sesaria);
			}
		} else {
			$data_seksio_sesaria['id_data_hais'] = $id_data;
			$this->db->insert('data_hais_detail_tindakan_operasi', $data_seksio_sesaria);
		}
	}

	public function simpan_data_katarak($id_data, $id)
	{
		$data_katarak = [
			'id_tindakan_operasi'	=> 5,
			'kasus_ssi'				=> $this->input->post('kasusKatarak'),
			'tidak_operasi'			=> $this->input->post('tindakanKatarak'),
			'insiden_ssi'			=> $this->input->post('insidenKatarak')
		];

		if (!empty($id)) {
			$datas = $this->checkDetailHais('data_hais_detail_tindakan_operasi', $id, 'id_tindakan_operasi', 5);

			if ($datas) {
				$this->db->where('id_data_hais', $id);
				$this->db->where('id_tindakan_operasi', 5);
				$this->db->update('data_hais_detail_tindakan_operasi', $data_katarak);
			} else {
				$data_katarak['id_data_hais'] = $id_data;
				$this->db->insert('data_hais_detail_tindakan_operasi', $data_katarak);
			}
		} else {
			$data_katarak['id_data_hais'] = $id_data;
			$this->db->insert('data_hais_detail_tindakan_operasi', $data_katarak);
		}
	}

	public function simpan_data_cabg($id_data, $id)
	{
		$data_cabg = [
			'id_tindakan_operasi'	=> 6,
			'kasus_ssi'				=> $this->input->post('kasusCabg'),
			'tidak_operasi'			=> $this->input->post('tindakanCabg'),
			'insiden_ssi'			=> $this->input->post('insidenCabg')
		];

		if (!empty($id)) {
			$datas = $this->checkDetailHais('data_hais_detail_tindakan_operasi', $id, 'id_tindakan_operasi', 6);

			if ($datas) {
				$this->db->where('id_data_hais', $id);
				$this->db->where('id_tindakan_operasi', 6);
				$this->db->update('data_hais_detail_tindakan_operasi', $data_cabg);
			} else {
				$data_cabg['id_data_hais'] = $id_data;
				$this->db->insert('data_hais_detail_tindakan_operasi', $data_cabg);
			}
		} else {
			$data_cabg['id_data_hais'] = $id_data;
			$this->db->insert('data_hais_detail_tindakan_operasi', $data_cabg);
		}
	}

	public function simpan_data_tjp($id_data, $id)
	{
		$data_tjp = [
			'id_tindakan_operasi'	=> 7,
			'kasus_ssi'				=> $this->input->post('kasusTjp'),
			'tidak_operasi'			=> $this->input->post('tindakanTjp'),
			'insiden_ssi'			=> $this->input->post('insidenTjp')
		];

		if (!empty($id)) {
			$datas = $this->checkDetailHais('data_hais_detail_tindakan_operasi', $id, 'id_tindakan_operasi', 7);

			if ($datas) {
				$this->db->where('id_data_hais', $id);
				$this->db->where('id_tindakan_operasi', 7);
				$this->db->update('data_hais_detail_tindakan_operasi', $data_tjp);
			} else {
				$data_tjp['id_data_hais'] = $id_data;
				$this->db->insert('data_hais_detail_tindakan_operasi', $data_tjp);
			}
		} else {
			$data_tjp['id_data_hais'] = $id_data;
			$this->db->insert('data_hais_detail_tindakan_operasi', $data_tjp);
		}
	}

	public function simpan_data_herniotomi($id_data, $id)
	{
		$data_herniotomi = [
			'id_tindakan_operasi'	=> 4,
			'kasus_ssi'				=> $this->input->post('kasusHerniotomi'),
			'tidak_operasi'			=> $this->input->post('tindakanHerniotomi'),
			'insiden_ssi'			=> $this->input->post('insidenHerniotomi')
		];

		if (!empty($id)) {
			$datas = $this->checkDetailHais('data_hais_detail_tindakan_operasi', $id, 'id_tindakan_operasi', 4);

			if ($datas) {
				$this->db->where('id_data_hais', $id);
				$this->db->where('id_tindakan_operasi', 4);
				$this->db->update('data_hais_detail_tindakan_operasi', $data_herniotomi);
			} else {
				$data_herniotomi['id_data_hais'] = $id_data;
				$this->db->insert('data_hais_detail_tindakan_operasi', $data_herniotomi);
			}
		} else {
			$data_herniotomi['id_data_hais'] = $id_data;
			$this->db->insert('data_hais_detail_tindakan_operasi', $data_herniotomi);
		}
	}

	public function simpan_data_apendektomi($id_data, $id)
	{
		$data_apendektomi = [
			'id_tindakan_operasi'	=> 3,
			'kasus_ssi'				=> $this->input->post('kasusApendektomi'),
			'tidak_operasi'			=> $this->input->post('tindakanApendektomi'),
			'insiden_ssi'			=> $this->input->post('insidenApendektomi')
		];

		if (!empty($id)) {
			$datas = $this->checkDetailHais('data_hais_detail_tindakan_operasi', $id, 'id_tindakan_operasi', 3);

			if ($datas) {
				$this->db->where('id_data_hais', $id);
				$this->db->where('id_tindakan_operasi', 3);
				$this->db->update('data_hais_detail_tindakan_operasi', $data_apendektomi);
			} else {
				$data_apendektomi['id_data_hais'] = $id_data;
				$this->db->insert('data_hais_detail_tindakan_operasi', $data_apendektomi);
			}
		} else {
			$data_apendektomi['id_data_hais'] = $id_data;
			$this->db->insert('data_hais_detail_tindakan_operasi', $data_apendektomi);
		}
	}

	public function checkExistedData($table, $id)
	{
		return $this->db->query("SELECT * FROM " . $table . " WHERE id_data = " . $id)->result();
	}
}

/* End of file models_oprec.php */
/* Location: ./application/models/models_oprec.php */