<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_triwulan extends CI_Model {
	public function __construct(){
		parent::__construct();
	}
	public function get_bulan(){
		return $this->db->get('bulan')->result_array();
	}
    public function getAllDataRekap($tahun, $keyword){
		if ($keyword) {
			$this->db->like('data_rekap.kode_rs', $keyword);
			$this->db->or_like('data_rs.NAMA_RS', $keyword);
			$this->db->or_like('data_rs.NAMA_PROPINSI', $keyword);
			$this->db->or_like('data_rs.KABUPATEN', $keyword);
		} else{
			$keyword = null;
		}
		if (is_null($tahun)) {
			/**$this->db->like('nama', $keyword);
			$this->db->or_like('npm', $keyword);
			$this->db->or_like('token', $keyword);
			$this->db->or_like('kelas', $keyword);*/
			$tahun = '2021';
		} else{
			$this->db->like('data_rekap.tahun', $tahun);
		}
		$this->db->select('data_rekap.id_data AS rekap_id,data_rekap.bulan AS data_bulan, data_rekap.tahun AS rekap_tahun, data_rekap.kode_rs AS rekap_koders, data_rs.NAMA_RS AS data_NAMARS, data_rs.ALAMAT AS data_ALAMATRS, data_rs.KABUPATEN AS data_KABUPATENRS, data_rs.NAMA_PROPINSI AS data_propinsi, data_rs.KELAS AS data_kelas, data_rs.JENIS AS data_jenis, data_rs.PENYELENGGARA AS data_penyelenggara, data_rs.TELEPON AS data_telepon, data_rekap.tahun AS rekap_tahun,');
    	$this->db->from('data_rekap');
		$this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_rs');
		$this->db->where('data_rekap.tahun', $tahun);
$this->db->where('data_rekap.terkirim', 'ya');
		//$this->db->group_by('data_rekap.tahun');
		$this->db->group_by('data_rekap.kode_rs');

	
    	return $this->db->get()->result_array();
	}
    public function getDataJanuari($id_data, $kode_rs, $keyword){
		
		if ($keyword) {
			$this->db->like('data_rekap.kode_rs', $keyword);
			$this->db->or_like('data_rs.NAMA_RS', $keyword);
			$this->db->or_like('data_rs.NAMA_PROPINSI', $keyword);
			$this->db->or_like('data_rs.KABUPATEN', $keyword);
		} else{
			$keyword = null;
		}
		
		$this->db->select('data_rekap.id_data AS rekap_id,data_rekap.bulan AS data_bulan, data_rekap.kode_rs AS rekap_koders');
        $this->db->select('kkt.capaian AS capaian_kkt_januari, kip.capaian AS capaian_kip_januari');
        $this->db->select('kpapd.capaian AS capaian_kpapd_januari');
		$this->db->select('wtsse.capaian AS capaian_wtsse_januari');
		$this->db->select('wtrj.capaian AS capaian_wtrj_januari');
		$this->db->select('poe.capaian AS capaian_poe_januari');
		$this->db->select('kwv.capaian AS capaian_kwv_januari');
		$this->db->select('phkl.capaian AS capaian_phkl_januari');
		$this->db->select('kpfn_kpf.capaian AS capaian_kpfn_kpf_januari');
		$this->db->select('ktcp.capaian AS capaian_ktcp_januari');
		$this->db->select('kupr.capaian AS capaian_kupr_januari');
		$this->db->select('kwt.capaian AS capaian_kwt_januari');
		$this->db->select('kpk.capaian AS capaian_kpk_januari');
    	$this->db->from('data_rekap');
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
		$this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_rs');
        $this->db->where('kkt.tahun', '2021');
	
    	return $this->db->get()->result_array();
	}


	
}

/* End of file models_oprec.php */
/* Location: ./application/models/models_oprec.php */