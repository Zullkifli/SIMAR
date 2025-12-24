<?php
defined('BASEPATH') OR exit('No direct script access allowed');
 
class Model_ajax_triwulan_admin extends CI_Model {

    var $table = 'data_rekap';
    var $column_order = array(null, 'rekap_koders', 'data_NAMARS', 'data_ALAMATRS', 'data_KABUPATENRS', 'data_propinsi', 'data_kelas', 'data_jenis', 'data_penyelenggara', 'data_telepon', 'data_tahun'); //set column field database for datatable orderable
    var $column_search = array('rekap_koders', 'data_NAMARS', 'data_ALAMATRS', 'data_KABUPATENRS', 'data_propinsi', 'data_jenis', 'data_penyelenggara'); //set column field database for datatable searchable 
    var $order = array('rekap_id' => 'desc'); // default order

    public function __construct() {
        parent::__construct();
    }

    public function _get_datatables_query() {
        $this->db->select('data_rekap.id_data AS rekap_id, data_rekap.bulan AS data_bulan, data_rekap.tahun AS rekap_tahun,
		data_rekap.kode_rs AS rekap_koders, data_rs.NAMA_RS AS data_NAMARS, data_rs.ALAMAT AS data_ALAMATRS,
		data_rs.KABUPATEN AS data_KABUPATENRS, data_rs.NAMA_PROPINSI AS data_propinsi, data_rs.KELAS AS data_kelas, 
		data_rs.JENIS AS data_jenis, data_rs.PENYELENGGARA AS data_penyelenggara, data_rs.TELEPON AS data_telepon');
    	$this->db->from($this->table);
		$this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_rs');
		$this->db->join('dbindikator.m_satker', 'dbindikator.m_satker.kode_satker = data_rekap.kode_rs');
        $this->db->join('dbindikator.m_provinsi', 'dbindikator.m_provinsi.id_provinsi = dbindikator.m_satker.id_provinsi');
        $this->db->join('dbindikator.m_kota', 'dbindikator.m_kota.id_kota = dbindikator.m_satker.id_kota_kabupaten');
        $this->db->where('data_rekap.terkirim', 'ya');
		//$this->db->group_by('data_rekap.tahun');
		$this->db->group_by('data_rekap.kode_rs');
        
		 if($this->session->userdata("jenis") == "admin"){
			  $this->db->where('data_rekap.terkirim', 'ya');
		}elseif( $this->session->userdata("jenis") == "dinkes prov"){
				  $this->db->where('data_rekap.terkirim', 'ya');
				  $this->db->where('dbindikator.m_provinsi.kode_provinsi', $this->session->userdata("kdrs").'prop');
		}
		elseif( $this->session->userdata("jenis") == "dinkes kab"){
						//redirect("admin/dashboard_admin");
						  $this->db->where('data_rekap.terkirim', 'ya');
						$this->db->where('dbindikator.m_kota.kode_kabupaten', $this->session->userdata("kdrs"));
						    
		}else{
			  $this->db->where('data_rekap.terkirim', 'ya');
			  $this->db->where('data_rekap.kode_rs',$this->session->userdata("kdrs"));
		}
		
        if ($_POST['tahun']) {
            $this->db->where('data_rekap.tahun', $_POST['tahun']);
        } else {
            $thnDefault = date("Y");
            $this->db->where('data_rekap.tahun', $thnDefault);
        }

        if ($_POST['keyword']) {
            $this->db->like('data_rekap.kode_rs', $_POST['keyword'], 'after');
            $this->db->or_like('data_rs.NAMA_RS', $_POST['keyword']);
            $this->db->or_like('data_rs.NAMA_PROPINSI', $_POST['keyword']);
            $this->db->or_like('data_rs.KABUPATEN', $_POST['keyword']);
        }
        
        $i = 0;
        foreach ($this->column_search as $item) { // loop column 
            if($_POST['search']['value']) { // if datatable send POST for search
                if($i===0) { // first loop
                    $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
                    $this->db->like($item, $_POST['search']['value']);
                } else {
                    $this->db->or_like($item, $_POST['search']['value']);
                }
 
                if(count($this->column_search) - 1 == $i) //last loop
                    $this->db->group_end(); //close bracket
            }
            $i++;
        }
         
        if (isset($_POST['order'])) { // here order processing
            $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        } else if (isset($this->order)) {
            $order = $this->order;
            $this->db->order_by(key($order), $order[key($order)]);
        }
    }

    public function get_datatables() {
        $this->_get_datatables_query();

        if ($_POST['length'] != -1) $this->db->limit($_POST['length'], $_POST['start']);    

        $query = $this->db->get();

        return $query->result();
    }
 
    public function count_filtered() {
        $this->_get_datatables_query();
        $query = $this->db->get();

        return $query->num_rows();
    }
 
    public function count_all() {
        $this->db->from('data_rekap');

        return $this->db->count_all_results();
    }

    public function getDataTriwulanKKT($quarter, $tahun, $kode_rs) {

        $custom_from = "";

        if ($quarter == 1) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 1 AND kkt.tahun = ". $tahun ." AND kkt.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 2 AND kkt.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 3 AND kkt.tahun = ". $tahun .") c";
        } else if ($quarter == 2) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 4 AND kkt.tahun = ". $tahun ." AND kkt.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 5 AND kkt.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 6 AND kkt.tahun = ". $tahun .") c";
        } else if ($quarter == 3) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 7 AND kkt.tahun = ". $tahun ." AND kkt.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 8 AND kkt.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 9 AND kkt.tahun = ". $tahun .") c";
        } else if ($quarter == 4) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 10 AND kkt.tahun = ". $tahun ." AND kkt.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 11 AND kkt.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 12 AND kkt.tahun = ". $tahun .") c";
        }

        $query = $this->db->query("SELECT a.numerator AS 'num_1', b.numerator AS 'num_2',  c.numerator AS 'num_3', a.denumerator AS 'denum_1', b.denumerator AS 'denum_2',  c.denumerator AS 'denum_3' FROM (". $custom_from .") WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result();

        return $query;
    }
    
    public function getDataTriwulanKPAPD($quarter, $tahun, $kode_rs) {

        $custom_from = "";

        if ($quarter == 1) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kpapd WHERE bulan = 1 AND kpapd.tahun = ". $tahun ." AND kpapd.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kpapd WHERE bulan = 2 AND kpapd.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kpapd WHERE bulan = 3 AND kpapd.tahun = ". $tahun .") c";
        } else if ($quarter == 2) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kpapd WHERE bulan = 4 AND kpapd.tahun = ". $tahun ." AND kpapd.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kpapd WHERE bulan = 5 AND kpapd.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kpapd WHERE bulan = 6 AND kpapd.tahun = ". $tahun .") c";
        } else if ($quarter == 3) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kpapd WHERE bulan = 7 AND kpapd.tahun = ". $tahun ." AND kpapd.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kpapd WHERE bulan = 8 AND kpapd.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kpapd WHERE bulan = 9 AND kpapd.tahun = ". $tahun .") c";
        } else if ($quarter == 4) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kpapd WHERE bulan = 10 AND kpapd.tahun = ". $tahun ." AND kpapd.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kpapd WHERE bulan = 11 AND kpapd.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kpapd WHERE bulan = 12 AND kpapd.tahun = ". $tahun .") c";
        }

        $query = $this->db->query("SELECT a.numerator AS 'num_1', b.numerator AS 'num_2',  c.numerator AS 'num_3', a.denumerator AS 'denum_1', b.denumerator AS 'denum_2',  c.denumerator AS 'denum_3' FROM (". $custom_from .") WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result();

        return $query;
    }
    
    public function getDataTriwulanKIP($quarter, $tahun, $kode_rs) {

        $custom_from = "";

        if ($quarter == 1) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kip WHERE bulan = 1 AND kip.tahun = ". $tahun ." AND kip.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kip WHERE bulan = 2 AND kip.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kip WHERE bulan = 3 AND kip.tahun = ". $tahun .") c";
        } else if ($quarter == 2) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kip WHERE bulan = 4 AND kip.tahun = ". $tahun ." AND kip.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kip WHERE bulan = 5 AND kip.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kip WHERE bulan = 6 AND kip.tahun = ". $tahun .") c";
        } else if ($quarter == 3) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kip WHERE bulan = 7 AND kip.tahun = ". $tahun ." AND kip.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kip WHERE bulan = 8 AND kip.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kip WHERE bulan = 9 AND kip.tahun = ". $tahun .") c";
        } else if ($quarter == 4) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kip WHERE bulan = 10 AND kip.tahun = ". $tahun ." AND kip.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kip WHERE bulan = 11 AND kip.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kip WHERE bulan = 12 AND kip.tahun = ". $tahun .") c";
        }

        $query = $this->db->query("SELECT a.numerator AS 'num_1', b.numerator AS 'num_2',  c.numerator AS 'num_3', a.denumerator AS 'denum_1', b.denumerator AS 'denum_2',  c.denumerator AS 'denum_3' FROM (". $custom_from .") WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result();

        return $query;
    }

    public function getDataTriwulanWTSSE($quarter, $tahun, $kode_rs) {

        $custom_from = "";

        if ($quarter == 1) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM wtsse WHERE bulan = 1 AND wtsse.tahun = ". $tahun ." AND wtsse.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM wtsse WHERE bulan = 2 AND wtsse.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM wtsse WHERE bulan = 3 AND wtsse.tahun = ". $tahun .") c";
        } else if ($quarter == 2) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM wtsse WHERE bulan = 4 AND wtsse.tahun = ". $tahun ." AND wtsse.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM wtsse WHERE bulan = 5 AND wtsse.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM wtsse WHERE bulan = 6 AND wtsse.tahun = ". $tahun .") c";
        } else if ($quarter == 3) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM wtsse WHERE bulan = 7 AND wtsse.tahun = ". $tahun ." AND wtsse.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM wtsse WHERE bulan = 8 AND wtsse.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM wtsse WHERE bulan = 9 AND wtsse.tahun = ". $tahun .") c";
        } else if ($quarter == 4) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM wtsse WHERE bulan = 10 AND wtsse.tahun = ". $tahun ." AND wtsse.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM wtsse WHERE bulan = 11 AND wtsse.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM wtsse WHERE bulan = 12 AND wtsse.tahun = ". $tahun .") c";
        }

        $query = $this->db->query("SELECT a.numerator AS 'num_1', b.numerator AS 'num_2',  c.numerator AS 'num_3', a.denumerator AS 'denum_1', b.denumerator AS 'denum_2',  c.denumerator AS 'denum_3' FROM (". $custom_from .") WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result();

        return $query;
    }

    public function getDataTriwulanWTRJ($quarter, $tahun, $kode_rs) {

        $custom_from = "";

        if ($quarter == 1) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM wtrj WHERE bulan = 1 AND wtrj.tahun = ". $tahun ." AND wtrj.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM wtrj WHERE bulan = 2 AND wtrj.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM wtrj WHERE bulan = 3 AND wtrj.tahun = ". $tahun .") c";
        } else if ($quarter == 2) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM wtrj WHERE bulan = 4 AND wtrj.tahun = ". $tahun ." AND wtrj.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM wtrj WHERE bulan = 5 AND wtrj.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM wtrj WHERE bulan = 6 AND wtrj.tahun = ". $tahun .") c";
        } else if ($quarter == 3) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM wtrj WHERE bulan = 7 AND wtrj.tahun = ". $tahun ." AND wtrj.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM wtrj WHERE bulan = 8 AND wtrj.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM wtrj WHERE bulan = 9 AND wtrj.tahun = ". $tahun .") c";
        } else if ($quarter == 4) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM wtrj WHERE bulan = 10 AND wtrj.tahun = ". $tahun ." AND wtrj.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM wtrj WHERE bulan = 11 AND wtrj.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM wtrj WHERE bulan = 12 AND wtrj.tahun = ". $tahun .") c";
        }

        $query = $this->db->query("SELECT a.numerator AS 'num_1', b.numerator AS 'num_2',  c.numerator AS 'num_3', a.denumerator AS 'denum_1', b.denumerator AS 'denum_2',  c.denumerator AS 'denum_3' FROM (". $custom_from .") WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result();

        return $query;
    }

    public function getDataTriwulanPOE($quarter, $tahun, $kode_rs) {

        $custom_from = "";

        if ($quarter == 1) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM poe WHERE bulan = 1 AND poe.tahun = ". $tahun ." AND poe.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM poe WHERE bulan = 2 AND poe.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM poe WHERE bulan = 3 AND poe.tahun = ". $tahun .") c";
        } else if ($quarter == 2) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM poe WHERE bulan = 4 AND poe.tahun = ". $tahun ." AND poe.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM poe WHERE bulan = 5 AND poe.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM poe WHERE bulan = 6 AND poe.tahun = ". $tahun .") c";
        } else if ($quarter == 3) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM poe WHERE bulan = 7 AND poe.tahun = ". $tahun ." AND poe.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM poe WHERE bulan = 8 AND poe.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM poe WHERE bulan = 9 AND poe.tahun = ". $tahun .") c";
        } else if ($quarter == 4) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM poe WHERE bulan = 10 AND poe.tahun = ". $tahun ." AND poe.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM poe WHERE bulan = 11 AND poe.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM poe WHERE bulan = 12 AND poe.tahun = ". $tahun .") c";
        }

        $query = $this->db->query("SELECT a.numerator AS 'num_1', b.numerator AS 'num_2',  c.numerator AS 'num_3', a.denumerator AS 'denum_1', b.denumerator AS 'denum_2',  c.denumerator AS 'denum_3' FROM (". $custom_from .") WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result();

        return $query;
    }

    public function getDataTriwulanKWV($quarter, $tahun, $kode_rs) {

        $custom_from = "";

        if ($quarter == 1) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kwv WHERE bulan = 1 AND kwv.tahun = ". $tahun ." AND kwv.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kwv WHERE bulan = 2 AND kwv.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kwv WHERE bulan = 3 AND kwv.tahun = ". $tahun .") c";
        } else if ($quarter == 2) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kwv WHERE bulan = 4 AND kwv.tahun = ". $tahun ." AND kwv.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kwv WHERE bulan = 5 AND kwv.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kwv WHERE bulan = 6 AND kwv.tahun = ". $tahun .") c";
        } else if ($quarter == 3) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kwv WHERE bulan = 7 AND kwv.tahun = ". $tahun ." AND kwv.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kwv WHERE bulan = 8 AND kwv.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kwv WHERE bulan = 9 AND kwv.tahun = ". $tahun .") c";
        } else if ($quarter == 4) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kwv WHERE bulan = 10 AND kwv.tahun = ". $tahun ." AND kwv.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kwv WHERE bulan = 11 AND kwv.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kwv WHERE bulan = 12 AND kwv.tahun = ". $tahun .") c";
        }

        $query = $this->db->query("SELECT a.numerator AS 'num_1', b.numerator AS 'num_2',  c.numerator AS 'num_3', a.denumerator AS 'denum_1', b.denumerator AS 'denum_2',  c.denumerator AS 'denum_3' FROM (". $custom_from .") WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result();

        return $query;
    }

    public function getDataTriwulanPHKL($quarter, $tahun, $kode_rs) {

        $custom_from = "";

        if ($quarter == 1) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM phkl WHERE bulan = 1 AND phkl.tahun = ". $tahun ." AND phkl.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM phkl WHERE bulan = 2 AND phkl.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM phkl WHERE bulan = 3 AND phkl.tahun = ". $tahun .") c";
        } else if ($quarter == 2) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM phkl WHERE bulan = 4 AND phkl.tahun = ". $tahun ." AND phkl.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM phkl WHERE bulan = 5 AND phkl.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM phkl WHERE bulan = 6 AND phkl.tahun = ". $tahun .") c";
        } else if ($quarter == 3) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM phkl WHERE bulan = 7 AND phkl.tahun = ". $tahun ." AND phkl.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM phkl WHERE bulan = 8 AND phkl.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM phkl WHERE bulan = 9 AND phkl.tahun = ". $tahun .") c";
        } else if ($quarter == 4) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM phkl WHERE bulan = 10 AND phkl.tahun = ". $tahun ." AND phkl.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM phkl WHERE bulan = 11 AND phkl.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM phkl WHERE bulan = 12 AND phkl.tahun = ". $tahun .") c";
        }

        $query = $this->db->query("SELECT a.numerator AS 'num_1', b.numerator AS 'num_2',  c.numerator AS 'num_3', a.denumerator AS 'denum_1', b.denumerator AS 'denum_2',  c.denumerator AS 'denum_3' FROM (". $custom_from .") WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result();

        return $query;
    }

    public function getDataTriwulanKPFN($quarter, $tahun, $kode_rs) {

        $custom_from = "";

        if ($quarter == 1) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kpfn_kpf WHERE bulan = 1 AND kpfn_kpf.tahun = ". $tahun ." AND kpfn_kpf.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kpfn_kpf WHERE bulan = 2 AND kpfn_kpf.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kpfn_kpf WHERE bulan = 3 AND kpfn_kpf.tahun = ". $tahun .") c";
        } else if ($quarter == 2) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kpfn_kpf WHERE bulan = 4 AND kpfn_kpf.tahun = ". $tahun ." AND kpfn_kpf.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kpfn_kpf WHERE bulan = 5 AND kpfn_kpf.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kpfn_kpf WHERE bulan = 6 AND kpfn_kpf.tahun = ". $tahun .") c";
        } else if ($quarter == 3) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kpfn_kpf WHERE bulan = 7 AND kpfn_kpf.tahun = ". $tahun ." AND kpfn_kpf.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kpfn_kpf WHERE bulan = 8 AND kpfn_kpf.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kpfn_kpf WHERE bulan = 9 AND kpfn_kpf.tahun = ". $tahun .") c";
        } else if ($quarter == 4) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kpfn_kpf WHERE bulan = 10 AND kpfn_kpf.tahun = ". $tahun ." AND kpfn_kpf.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kpfn_kpf WHERE bulan = 11 AND kpfn_kpf.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kpfn_kpf WHERE bulan = 12 AND kpfn_kpf.tahun = ". $tahun .") c";
        }

        $query = $this->db->query("SELECT a.numerator AS 'num_1', b.numerator AS 'num_2',  c.numerator AS 'num_3', a.denumerator AS 'denum_1', b.denumerator AS 'denum_2',  c.denumerator AS 'denum_3' FROM (". $custom_from .") WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result();

        return $query;
    }

    public function getDataTriwulanKTCP($quarter, $tahun, $kode_rs) {

        $custom_from = "";

        if ($quarter == 1) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM ktcp WHERE bulan = 1 AND ktcp.tahun = ". $tahun ." AND ktcp.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM ktcp WHERE bulan = 2 AND ktcp.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM ktcp WHERE bulan = 3 AND ktcp.tahun = ". $tahun .") c";
        } else if ($quarter == 2) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM ktcp WHERE bulan = 4 AND ktcp.tahun = ". $tahun ." AND ktcp.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM ktcp WHERE bulan = 5 AND ktcp.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM ktcp WHERE bulan = 6 AND ktcp.tahun = ". $tahun .") c";
        } else if ($quarter == 3) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM ktcp WHERE bulan = 7 AND ktcp.tahun = ". $tahun ." AND ktcp.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM ktcp WHERE bulan = 8 AND ktcp.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM ktcp WHERE bulan = 9 AND ktcp.tahun = ". $tahun .") c";
        } else if ($quarter == 4) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM ktcp WHERE bulan = 10 AND ktcp.tahun = ". $tahun ." AND ktcp.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM ktcp WHERE bulan = 11 AND ktcp.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM ktcp WHERE bulan = 12 AND ktcp.tahun = ". $tahun .") c";
        }

        $query = $this->db->query("SELECT a.numerator AS 'num_1', b.numerator AS 'num_2',  c.numerator AS 'num_3', a.denumerator AS 'denum_1', b.denumerator AS 'denum_2',  c.denumerator AS 'denum_3' FROM (". $custom_from .") WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result();

        return $query;
    }

    public function getDataTriwulanKUPR($quarter, $tahun, $kode_rs) {

        $custom_from = "";

        if ($quarter == 1) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kupr WHERE bulan = 1 AND kupr.tahun = ". $tahun ." AND kupr.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kupr WHERE bulan = 2 AND kupr.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kupr WHERE bulan = 3 AND kupr.tahun = ". $tahun .") c";
        } else if ($quarter == 2) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kupr WHERE bulan = 4 AND kupr.tahun = ". $tahun ." AND kupr.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kupr WHERE bulan = 5 AND kupr.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kupr WHERE bulan = 6 AND kupr.tahun = ". $tahun .") c";
        } else if ($quarter == 3) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kupr WHERE bulan = 7 AND kupr.tahun = ". $tahun ." AND kupr.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kupr WHERE bulan = 8 AND kupr.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kupr WHERE bulan = 9 AND kupr.tahun = ". $tahun .") c";
        } else if ($quarter == 4) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kupr WHERE bulan = 10 AND kupr.tahun = ". $tahun ." AND kupr.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kupr WHERE bulan = 11 AND kupr.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kupr WHERE bulan = 12 AND kupr.tahun = ". $tahun .") c";
        }

        $query = $this->db->query("SELECT a.numerator AS 'num_1', b.numerator AS 'num_2',  c.numerator AS 'num_3', a.denumerator AS 'denum_1', b.denumerator AS 'denum_2',  c.denumerator AS 'denum_3' FROM (". $custom_from .") WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result();

        return $query;
    }

    public function getDataTriwulanKWT($quarter, $tahun, $kode_rs) {

        $custom_from = "";

        if ($quarter == 1) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kwt WHERE bulan = 1 AND kwt.tahun = ". $tahun ." AND kwt.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kwt WHERE bulan = 2 AND kwt.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kwt WHERE bulan = 3 AND kwt.tahun = ". $tahun .") c";
        } else if ($quarter == 2) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kwt WHERE bulan = 4 AND kwt.tahun = ". $tahun ." AND kwt.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kwt WHERE bulan = 5 AND kwt.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kwt WHERE bulan = 6 AND kwt.tahun = ". $tahun .") c";
        } else if ($quarter == 3) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kwt WHERE bulan = 7 AND kwt.tahun = ". $tahun ." AND kwt.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kwt WHERE bulan = 8 AND kwt.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kwt WHERE bulan = 9 AND kwt.tahun = ". $tahun .") c";
        } else if ($quarter == 4) {
            $custom_from = "(SELECT kode_rs, numerator, denumerator FROM kwt WHERE bulan = 10 AND kwt.tahun = ". $tahun ." AND kwt.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, numerator, denumerator FROM kwt WHERE bulan = 11 AND kwt.tahun = ". $tahun .") b,
                            (SELECT kode_rs, numerator, denumerator FROM kwt WHERE bulan = 12 AND kwt.tahun = ". $tahun .") c";
        }

        $query = $this->db->query("SELECT a.numerator AS 'num_1', b.numerator AS 'num_2',  c.numerator AS 'num_3', a.denumerator AS 'denum_1', b.denumerator AS 'denum_2',  c.denumerator AS 'denum_3' FROM (". $custom_from .") WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result();

        return $query;
    }

    public function getDataTriwulanKPK($quarter, $tahun, $kode_rs) {

        $custom_from = "";

        if ($quarter == 1) {
            $custom_from = "(SELECT kode_rs, capaian FROM kpk WHERE bulan = 1 AND kpk.tahun = ". $tahun ." AND kpk.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, capaian FROM kpk WHERE bulan = 2 AND kpk.tahun = ". $tahun .") b,
                            (SELECT kode_rs, capaian FROM kpk WHERE bulan = 3 AND kpk.tahun = ". $tahun .") c";
        } else if ($quarter == 2) {
            $custom_from = "(SELECT kode_rs, capaian FROM kpk WHERE bulan = 4 AND kpk.tahun = ". $tahun ." AND kpk.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, capaian FROM kpk WHERE bulan = 5 AND kpk.tahun = ". $tahun .") b,
                            (SELECT kode_rs, capaian FROM kpk WHERE bulan = 6 AND kpk.tahun = ". $tahun .") c";
        } else if ($quarter == 3) {
            $custom_from = "(SELECT kode_rs, capaian FROM kpk WHERE bulan = 7 AND kpk.tahun = ". $tahun ." AND kpk.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, capaian FROM kpk WHERE bulan = 8 AND kpk.tahun = ". $tahun .") b,
                            (SELECT kode_rs, capaian FROM kpk WHERE bulan = 9 AND kpk.tahun = ". $tahun .") c";
        } else if ($quarter == 4) {
            $custom_from = "(SELECT kode_rs, capaian FROM kpk WHERE bulan = 10 AND kpk.tahun = ". $tahun ." AND kpk.kode_rs = ". $kode_rs .") a, 
                            (SELECT kode_rs, capaian FROM kpk WHERE bulan = 11 AND kpk.tahun = ". $tahun .") b,
                            (SELECT kode_rs, capaian FROM kpk WHERE bulan = 12 AND kpk.tahun = ". $tahun .") c";
        }

        $query = $this->db->query("SELECT a.capaian AS 'capaian_1', b.capaian AS 'capaian_2',  c.capaian AS 'capaian_3' FROM (". $custom_from .") WHERE a.kode_rs = b.kode_rs AND c.kode_rs = a.kode_rs")->result();

        return $query;
    }
}