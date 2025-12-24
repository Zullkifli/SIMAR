<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Models_admin extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}

	public function getMonitoring($provinsi, $kab_kota, $tahun)
	{
		$this->db->select('data_rs_new.Propinsi AS rekap_koders, data_rs_new.RUMAH_SAKIT AS data_NAMARS, m_kota.nama_kota AS data_KABUPATENRS, m_provinsi.nama_provinsi AS data_propinsi');
		$this->db->from('data_rs_new');
		$this->db->join('m_provinsi', 'm_provinsi.kode_provinsi = data_rs_new.usrpwd2', 'left');
		$this->db->join('m_kota', 'm_kota.kode_kabupaten = data_rs_new.link', 'left');

		if ($this->session->userdata("jenis") == "rs") {
			$this->db->where('data_rs_new.Propinsi', $this->session->userdata("user"));
		}

		$thnDefault = date("Y");

		if ($this->session->userdata("jenis") === "dinkes prov") {
			$this->db->where('m_provinsi.kode_provinsi', $this->session->userdata("nip") . 'prop');
		} elseif ($this->session->userdata("jenis") == "dinkes kab") {
			$this->db->where('m_kota.kode_kabupaten', $this->session->userdata("nip"));
		} else {
			if ($provinsi != 0) {
				$this->db->where('m_provinsi.id_provinsi', $provinsi);
			}
			if ($kab_kota != 0) {
				$this->db->where('m_kota.id_kota', $kab_kota);
			}
		}

		// $tahun != 0 ? $this->db->where('data_rekap.tahun', $tahun) : $this->db->where('data_rekap.tahun', $thnDefault);

		// $this->db->group_by('rekap_koders');

		return $this->db->get()->result_array();
	}

	public function getMonitoringPelaporan($provinsi, $kab_kota, $tahun)
	{
		$this->db->select('
			data_rekap.tahun AS data_tahun, data_rekap.kode_rs AS rekap_koders,
			data_rs_new.RUMAH_SAKIT AS data_NAMARS, m_kota.nama_kota AS data_KABUPATENRS, m_provinsi.nama_provinsi AS data_propinsi
		');
		$this->db->from('data_rs_new');
		$this->db->join('data_rekap', 'data_rekap.kode_rs = data_rs_new.Propinsi', 'LEFT');
		$this->db->join('m_provinsi', 'm_provinsi.kode_provinsi = data_rs_new.usrpwd2', 'left');
		$this->db->join('m_kota', 'm_kota.kode_kabupaten = data_rs_new.kab_kota_id', 'left');

		if ($this->session->userdata("jenis") == "rs") {
			$this->db->where('data_rekap.kode_rs', $this->session->userdata("kdrs"));
		}

		$thnDefault = date("Y");

		if ($this->session->userdata("jenis") === "dinkes prov") {
			$this->db->where('m_provinsi.kode_provinsi', $this->session->userdata("nip") . 'prop');
		} elseif ($this->session->userdata("jenis") == "dinkes kab") {
			$this->db->where('m_kota.kode_kabupaten', $this->session->userdata("nip"));
		} else {
			if ($provinsi != 0) {
				$this->db->where('m_provinsi.id_provinsi', $provinsi);
			}
			if ($kab_kota != 0) {
				$this->db->where('m_kota.id_kota', $kab_kota);
			}
		}

		$tahun != 0 ? $this->db->where('data_rekap.tahun', $tahun) : $this->db->where('data_rekap.tahun', $thnDefault);

		$this->db->group_by('rekap_koders');

		return $this->db->get()->result_array();
	}

	public function cekPelaporan($tahun, $bulan, $kode_rs)
	{
		$this->db->select('kkt.numerator, kkt.denumerator, kkt.capaian, kkt.analisis, kkt.rtl, data_rekap.kode_rs');
		$this->db->from('kkt');
		$this->db->join('data_rekap', 'data_rekap.id_data = kkt.id_data', 'left');
		$this->db->where('kkt.bulan', $bulan);
		$this->db->where('kkt.tahun', $tahun);
		$this->db->where('data_rekap.kode_rs', $kode_rs);
		$this->db->where('data_rekap.terkirim', 'ya');

		return $this->db->get();
	}

	public function getKabKotaOpt($id_provinsi)
	{
		$this->db->from('m_kota');
		$this->db->where('id_provinsi', $id_provinsi);

		return $this->db->get()->result_array();
	}

	public function getRekapPerindikator($provinsi, $kab_kota, $tahun)
	{
		$this->db->select('
			data_rekap.id_data AS rekap_id, data_rekap.tahun AS data_tahun, data_rekap.kode_rs AS rekap_koders,
			data_rs.NAMA_RS AS data_NAMARS, data_rs.KABUPATEN AS data_KABUPATENRS, data_rs.NAMA_PROPINSI AS data_propinsi
		');
		$this->db->from('data_rekap');
		$this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_rs', 'left');
		$this->db->join('m_provinsi', 'm_provinsi.nama_provinsi = data_rs.NAMA_PROPINSI', 'left');
		$this->db->join('m_kota', 'm_kota.nama_kota = data_rs.KABUPATEN', 'left');

		if ($this->session->userdata("jenis") == "rs") {
			$this->db->where('data_rekap.KODE_RS', $this->session->userdata("user"));
		}

		$thnDefault = date("Y");
		if ($provinsi != 0) {
			$this->db->where('m_provinsi.id_provinsi', $provinsi);
		}
		if ($kab_kota != 0) {
			$this->db->where('m_kota.id_kota', $kab_kota);
		}
		$tahun != 0 ? $this->db->where('data_rekap.tahun', $tahun) : $this->db->where('data_rekap.tahun', $thnDefault);

		$this->db->group_by('data_rekap.id_data');

		return $this->db->get()->result_array();

		$datas = array();
	}

	public function getRekap($tahun, $bulan)
	{
		$kkt = $this->rekapKKT($tahun, $bulan);
		$kpapd = $this->rekapKPAPD($tahun, $bulan);
		$kip = $this->rekapKIP($tahun, $bulan);
		$wtsse = $this->rekapWTSSE($tahun, $bulan);
		$wtrj = $this->rekapWTRJ($tahun, $bulan);
		$poe = $this->rekapPOE($tahun, $bulan);
		$kwv = $this->rekapKWV($tahun, $bulan);
		$phkl = $this->rekapPHKL($tahun, $bulan);
		$kpfn = $this->rekapKPFN($tahun, $bulan);
		$ktcp = $this->rekapKTCP($tahun, $bulan);
		$kupr = $this->rekapKUPR($tahun, $bulan);
		$kwt = $this->rekapKWT($tahun, $bulan);
		$kpk = $this->rekapKPK($tahun, $bulan);

		$data = array(
			'kkt' => $kkt->analisis != '' ? $kkt->capaian : 0,
			'kpapd' => $kpapd->analisis != '' ? $kpapd->capaian : 0,
			'kip' => $kip->analisis != '' ? $kip->capaian : 0,
			'wtsse' => $wtsse->analisis != '' ? $wtsse->capaian : 0,
			'wtrj' => $wtrj->analisis != '' ? $wtrj->capaian : 0,
			'poe' => $poe->analisis != '' ? $poe->capaian : 0,
			'kwv' => $kwv->analisis != '' ? $kwv->capaian : 0,
			'phkl' => $phkl->analisis != '' ? $phkl->capaian : 0,
			'kpfn' => $kpfn->analisis != '' ? $kpfn->capaian : 0,
			'ktcp' => $ktcp->analisis != '' ? $ktcp->capaian : 0,
			'kupr' => $kupr->analisis != '' ? $kupr->capaian : 0,
			'kwt' => $kwt->analisis != '' ? $kwt->capaian : 0,
			'kpk' => $kpk->analisis != '' ? $kpk->capaian : 0,
		);

		return $data;
	}

	public function rekapKKT($tahun, $bulan)
	{
		$this->db->select('numerator, denumerator, capaian, analisis, rtl');
		$this->db->from('kkt');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);

		return $this->db->get()->row();
	}

	public function rekapKPAPD($tahun, $bulan)
	{
		$this->db->select('numerator, denumerator, capaian, analisis, rtl');
		$this->db->from('kpapd');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);

		return $this->db->get()->row();
	}

	public function rekapKIP($tahun, $bulan)
	{
		$this->db->select('numerator, denumerator, capaian, analisis, rtl');
		$this->db->from('kip');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);

		return $this->db->get()->row();
	}

	public function rekapWTSSE($tahun, $bulan)
	{
		$this->db->select('numerator, denumerator, capaian, analisis, rtl');
		$this->db->from('wtsse');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);

		return $this->db->get()->row();
	}

	public function rekapWTRJ($tahun, $bulan)
	{
		$this->db->select('numerator, denumerator, capaian, analisis, rtl');
		$this->db->from('wtrj');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);

		return $this->db->get()->row();
	}

	public function rekapPOE($tahun, $bulan)
	{
		$this->db->select('numerator, denumerator, capaian, analisis, rtl');
		$this->db->from('poe');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);

		return $this->db->get()->row();
	}

	public function rekapKWV($tahun, $bulan)
	{
		$this->db->select('numerator, denumerator, capaian, analisis, rtl');
		$this->db->from('kwv');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);

		return $this->db->get()->row();
	}

	public function rekapPHKL($tahun, $bulan)
	{
		$this->db->select('numerator, denumerator, capaian, analisis, rtl');
		$this->db->from('phkl');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);

		return $this->db->get()->row();
	}

	public function rekapKPFN($tahun, $bulan)
	{
		$this->db->select('numerator, denumerator, capaian, analisis, rtl');
		$this->db->from('kpfn_kpf');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);

		return $this->db->get()->row();
	}

	public function rekapKTCP($tahun, $bulan)
	{
		$this->db->select('numerator, denumerator, capaian, analisis, rtl');
		$this->db->from('ktcp');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);

		return $this->db->get()->row();
	}

	public function rekapKUPR($tahun, $bulan)
	{
		$this->db->select('numerator, denumerator, capaian, analisis, rtl');
		$this->db->from('kupr');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);

		return $this->db->get()->row();
	}

	public function rekapKWT($tahun, $bulan)
	{
		$this->db->select('numerator, denumerator, capaian, analisis, rtl');
		$this->db->from('kwt');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);

		return $this->db->get()->row();
	}

	public function rekapKPK($tahun, $bulan)
	{
		$this->db->select('numerator, denumerator, capaian, analisis, rtl');
		$this->db->from('kpk');
		$this->db->where('bulan', $bulan);
		$this->db->where('tahun', $tahun);

		return $this->db->get()->row();
	}

	/* 
	public function getAllCalas($limit, $start, $keyword=null, $order='tanggal_daftar'){}

	public function getDetailCalas($token){}

	public function getNilai($limit, $start, $keyword = null){
		if ($keyword) {
			$this->db->like('nama', $keyword);
			$this->db->or_like('npm', $keyword);
			$this->db->or_like('kelas', $keyword);
			$this->db->or_like('tbl_nilai.token', $keyword);
		} else{
			$keyword = null;
		}

		$this->db->select('tbl_nilai.token, rata_teori, rata_praktik, rata_total, tbl_biodata.nama, tbl_biodata.npm, tbl_biodata.kelas, tbl_biodata.tanggal_daftar');
    	$this->db->from('tbl_nilai');
    	$this->db->join('tbl_biodata','tbl_biodata.token = tbl_nilai.token');
    	$this->db->order_by('tbl_biodata.tanggal_daftar', 'ASC');
    	return $this->db->limit($limit, $start)->get()->result_array();
	}

	public function getNilaiByToken($token){
		$this->db->select('tbl_nilai.token, umum_ti, java, delphi, vb, python, c, networking, blender, sbd_mysql, php_ci, teori_java, teori_delphi, teori_vb, teori_python, teori_c, teori_networking, teori_blender, teori_sbd_mysql, teori_php_ci, tbl_biodata.nama, tbl_biodata.npm, tbl_biodata.kelas, tbl_biodata.tanggal_daftar');
    	$this->db->from('tbl_nilai');
    	$this->db->join('tbl_biodata','tbl_biodata.token = tbl_nilai.token');
    	$this->db->where('tbl_nilai.token', $token);
    	return $this->db->get()->result_array();
	}

	public function updateNilai(){
		$kls = $this->input->post('nilai_kelas', true);
		if (substr($kls, 0, 1) === '2') {
			$total_teori = $this->input->post('nilai-umum-ti', true) + $this->input->post('teori-nilai-java', true) + $this->input->post('teori-nilai-delphi', true) + $this->input->post('teori-nilai-vb', true) + $this->input->post('teori-nilai-python', true) + $this->input->post('teori-nilai-c', true);
			$rata_teori = $total_teori/6;
			
			$total_praktik = $this->input->post('nilai-java', true) + $this->input->post('nilai-delphi', true) + $this->input->post('nilai-vb', true) + $this->input->post('nilai-python', true) + $this->input->post('nilai-c', true);
			$rata_praktik = $total_praktik/5;

			$rata_total = ($rata_teori + $rata_praktik)/2;
		} else if (substr($kls, 0, 1) === '3') {
			$total_teori = $this->input->post('nilai-umum-ti', true) + $this->input->post('teori-nilai-java', true) + $this->input->post('teori-nilai-delphi', true) + $this->input->post('teori-nilai-vb', true) + $this->input->post('teori-nilai-python', true) + $this->input->post('teori-nilai-c', true) + $this->input->post('teori-nilai-blender', true) + $this->input->post('teori-nilai-networking', true) + $this->input->post('teori-nilai-sbd-mysql', true);
			$rata_teori = $total_teori/9;
			
			$total_praktik = $this->input->post('nilai-java', true) + $this->input->post('nilai-delphi', true) + $this->input->post('nilai-vb', true) + $this->input->post('nilai-python', true) + $this->input->post('nilai-c', true) + $this->input->post('nilai-blender', true) + $this->input->post('nilai-networking', true) + $this->input->post('nilai-sbd-mysql', true);
			$rata_praktik = $total_praktik/8;

			$rata_total = ($rata_teori + $rata_praktik)/2;
		} else{
			$total_teori = $this->input->post('nilai-umum-ti', true) + $this->input->post('teori-nilai-java', true) + $this->input->post('teori-nilai-delphi', true) + $this->input->post('teori-nilai-vb', true) + $this->input->post('teori-nilai-python', true) + $this->input->post('teori-nilai-c', true) + $this->input->post('teori-nilai-blender', true) + $this->input->post('teori-nilai-networking', true) + $this->input->post('teori-nilai-sbd-mysql', true) + $this->input->post('teori-nilai-php-ci', true);
			$rata_teori = $total_teori/10;
			
			$total_praktik = $this->input->post('nilai-java', true) + $this->input->post('nilai-delphi', true) + $this->input->post('nilai-vb', true) + $this->input->post('nilai-python', true) + $this->input->post('nilai-c', true) + $this->input->post('nilai-blender', true) + $this->input->post('nilai-networking', true) + $this->input->post('nilai-sbd-mysql', true)+$this->input->post('nilai-php-ci', true);
			$rata_praktik = $total_praktik/9;

			$rata_total = ($rata_teori + $rata_praktik)/2;
		}

		$data = [];
	}

	public function id_peserta($kode){
    	return $this->db->get()->result_array();
    }

    public function report($token){
    	return $this->db->get()->result_array();
    }*/
}

/* End of file models_admin.php */
/* Location: ./application/models/models_admin.php */