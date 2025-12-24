<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_semester_admin extends CI_Model {
	public function __construct(){
		parent::__construct();
	}
	public function get_bulan(){
		return $this->db->get('bulan')->result_array();
	}
    public function getAllDataRekap($tahun, $keyword){
		if ($keyword != null) {
			$this->db->like('data_rekap.kode_rs', $keyword, 'after');
			$this->db->or_like('data_rs.NAMA_RS', $keyword);
			$this->db->or_like('data_rs.NAMA_PROPINSI', $keyword);
			$this->db->or_like('data_rs.KABUPATEN', $keyword);
		} else{
			$keyword = null;
		}

		$this->db->select('data_rekap.kode_rs AS rekap_koders, data_rekap.tahun AS rekap_tahun, data_rs.NAMA_RS AS data_NAMARS, data_rs.ALAMAT AS data_ALAMATRS, data_rs.KABUPATEN AS data_KABUPATENRS, data_rs.NAMA_PROPINSI AS data_propinsi, data_rs.KELAS AS data_kelas, data_rs.JENIS AS data_jenis, data_rs.PENYELENGGARA AS data_penyelenggara, data_rs.TELEPON AS data_telepon');
    	$this->db->from('data_rekap');
		$this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_rs');
		$this->db->where('data_rekap.tahun', $tahun);
        //$this->db->where('data_rekap.kode_rs', $this->session->userdata("nip"));
		$this->db->where('data_rekap.terkirim', 'ya');
		$this->db->group_by('data_rekap.kode_rs');

		//$this->db->where('data_rekap.bulan', $bulan);
	
    	return $this->db->get()->result_array();
		
	}
	public function getAllDataRekapDinkes($tahun, $keyword){
		if ($keyword) {
			$this->db->like('data_rekap.kode_rs', $keyword, 'after');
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
		$this->db->select('data_rekap.kode_rs AS rekap_koders, data_rekap.tahun AS rekap_tahun, data_rs.NAMA_RS AS data_NAMARS, data_rs.ALAMAT AS data_ALAMATRS, data_rs.KABUPATEN AS data_KABUPATENRS, data_rs.NAMA_PROPINSI AS data_propinsi, data_rs.KELAS AS data_kelas, data_rs.JENIS AS data_jenis, data_rs.PENYELENGGARA AS data_penyelenggara, data_rs.TELEPON AS data_telepon');
    	$this->db->from('data_rekap');
		$this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_rs');
		$this->db->like('data_rekap.kode_rs', $this->session->userdata("nip"), 'after');
		$this->db->where('data_rekap.tahun', $tahun);
$this->db->where('data_rekap.terkirim', 'ya');
		$this->db->group_by('data_rekap.kode_rs');

		//$this->db->where('data_rekap.bulan', $bulan);
	
    	return $this->db->get()->result_array();
		
	}
}

/* End of file models_oprec.php */
/* Location: ./application/models/models_oprec.php */