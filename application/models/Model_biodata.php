<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_biodata extends CI_Model {
	public function __construct(){
		parent::__construct();
	}
    public function getBiodata(){
		//$this->db->query("SELECT * FROM data_rs where KODE_RS='".$this->session->userdata("kdrs")."'");
		$this->db->select('KODE_RS, NAMA_RS, ALAMAT, NAMA_PROPINSI, KABUPATEN, KELAS, JENIS, PENYELENGGARA,TELEPON, WEBSITE');
    	$this->db->from('data_rs');
    	$this->db->where('KODE_RS', $this->session->userdata("kdrs"));
    	return $this->db->get()->result_array();
	}


	
}

/* End of file models_oprec.php */
/* Location: ./application/models/models_oprec.php */