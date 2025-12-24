<?php
defined('BASEPATH') OR exit('No direct script access allowed');
 
class Model_ajax_tahunan_admin extends CI_Model {

    var $table = 'data_rekap';
    var $column_order = array(null, 'rekap_koders', 'data_NAMARS', 'data_ALAMATRS', 'data_KABUPATENRS', 'data_propinsi', 'data_kelas', 'data_jenis', 'data_penyelenggara', 'data_telepon', 'data_tahun'); //set column field database for datatable orderable
    var $column_search = array('rekap_koders', 'data_NAMARS', 'data_ALAMATRS', 'data_KABUPATENRS', 'data_propinsi', 'data_jenis', 'data_penyelenggara'); //set column field database for datatable searchable 
    var $order = array('rekap_id' => 'desc'); // default order

    public function __construct() {
        parent::__construct();
    }

    public function _get_datatables_query() {
		$this->db->select('data_rekap.id_data AS rekap_id, data_rekap.kode_rs AS rekap_koders, data_rekap.tahun AS rekap_tahun, data_rs.NAMA_RS AS data_NAMARS, data_rs.ALAMAT AS data_ALAMATRS, data_rs.KABUPATEN AS data_KABUPATENRS, data_rs.NAMA_PROPINSI AS data_propinsi, data_rs.KELAS AS data_kelas, data_rs.JENIS AS data_jenis, data_rs.PENYELENGGARA AS data_penyelenggara, data_rs.TELEPON AS data_telepon');
    	$this->db->from('data_rekap');
		$this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_rs');
		$this->db->where('data_rekap.terkirim', 'ya');
		$this->db->group_by('data_rekap.kode_rs');
        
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

		if ($this->session->userdata('jenis') == 'dinkes prov' or $this->session->userdata('jenis') == 'dinkes kab' ) {
            $this->db->like('data_rekap.kode_rs', $this->session->userdata("nip"), 'after');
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

    public function getCapaianBulanan($from, $kode_rs, $bulan, $tahun) {
        $query = $this->db->query("SELECT capaian, numerator, denumerator FROM " . $from . " WHERE kode_rs = " . $kode_rs . " AND bulan = " . $bulan . " AND tahun = " . $tahun);

        return $query->row(0);
    }

    public function getRekapTahunan($from, $tahun, $kode_rs) {
        $data[0] = $this->getCapaianBulanan($from, $kode_rs, '1', $tahun);
        $data[1] = $this->getCapaianBulanan($from, $kode_rs, '2', $tahun);
        $data[2] = $this->getCapaianBulanan($from, $kode_rs, '3', $tahun);
        $data[3] = $this->getCapaianBulanan($from, $kode_rs, '4', $tahun);
        $data[4] = $this->getCapaianBulanan($from, $kode_rs, '5', $tahun);
        $data[5] = $this->getCapaianBulanan($from, $kode_rs, '6', $tahun);
        $data[6] = $this->getCapaianBulanan($from, $kode_rs, '7', $tahun);
        $data[7] = $this->getCapaianBulanan($from, $kode_rs, '8', $tahun);
        $data[8] = $this->getCapaianBulanan($from, $kode_rs, '9', $tahun);
        $data[9] = $this->getCapaianBulanan($from, $kode_rs, '10', $tahun);
        $data[10] = $this->getCapaianBulanan($from, $kode_rs, '11', $tahun);
        $data[11] = $this->getCapaianBulanan($from, $kode_rs, '12', $tahun);
        
        $num = 0;
        $denum = 0;
        
        for ($i = 0; $i <= 11; $i++) {
            if (!empty($data[$i])) {
                $num += $data[$i]->numerator;
                $denum += $data[$i]->denumerator;
            }
        }

        $hb = ($num / $denum) * 100;
        return $hb;
        // echo '<br>Num: ' . $num;
        // echo '<br>Denum: ' . $denum;
        // echo '<br>HB: ' . $hb;
        // exit;
        // $custom_from = "(SELECT kode_rs, numerator, denumerator FROM " . $from . " WHERE bulan = 1 AND tahun = " . $tahun . " AND kode_rs = " . $kode_rs . ") a, 
        //                 (SELECT kode_rs, numerator, denumerator FROM " . $from . " WHERE bulan = 2 AND tahun = " . $tahun . " AND kode_rs = " . $kode_rs . ") b,
        //                 (SELECT kode_rs, numerator, denumerator FROM " . $from . " WHERE bulan = 3 AND tahun = " . $tahun . " AND kode_rs = " . $kode_rs . ") c,
        //                 (SELECT kode_rs, numerator, denumerator FROM " . $from . " WHERE bulan = 4 AND tahun = " . $tahun . " AND kode_rs = " . $kode_rs . ") d,
        //                 (SELECT kode_rs, numerator, denumerator FROM " . $from . " WHERE bulan = 5 AND tahun = " . $tahun . " AND kode_rs = " . $kode_rs . ") e,
        //                 (SELECT kode_rs, numerator, denumerator FROM " . $from . " WHERE bulan = 6 AND tahun = " . $tahun . " AND kode_rs = " . $kode_rs . ") f,
        //                 (SELECT kode_rs, numerator, denumerator FROM " . $from . " WHERE bulan = 7 AND tahun = " . $tahun . " AND kode_rs = " . $kode_rs . ") g, 
        //                 (SELECT kode_rs, numerator, denumerator FROM " . $from . " WHERE bulan = 8 AND tahun = " . $tahun . " AND kode_rs = " . $kode_rs . ") h,
        //                 (SELECT kode_rs, numerator, denumerator FROM " . $from . " WHERE bulan = 9 AND tahun = " . $tahun . " AND kode_rs = " . $kode_rs . ") i,
        //                 (SELECT kode_rs, numerator, denumerator FROM " . $from . " WHERE bulan = 10 AND tahun = " . $tahun . " AND kode_rs = " . $kode_rs . ") j,
        //                 (SELECT kode_rs, numerator, denumerator FROM " . $from . " WHERE bulan = 11 AND tahun = " . $tahun . " AND kode_rs = " . $kode_rs . ") k,
        //                 (SELECT kode_rs, numerator, denumerator FROM " . $from . " WHERE bulan = 12 AND tahun = " . $tahun . " AND kode_rs = " . $kode_rs . ") l";

        // $query = $this->db->query("SELECT 
        //                             a.numerator AS 'num_jan', b.numerator AS 'num_feb', c.numerator AS 'num_mar', d.numerator AS 'num_apr', e.numerator AS 'num_mei', f.numerator AS 'num_jun', g.numerator AS 'num_jul', h.numerator AS 'num_agt', i.numerator AS 'num_sep', j.numerator AS 'num_okt', k.numerator AS 'num_nov', l.numerator AS 'num_des',
        //                             a.denumerator AS 'denum_jan', b.denumerator AS 'denum_feb', c.denumerator AS 'denum_mar', d.denumerator AS 'denum_apr', e.denumerator AS 'denum_mei', f.denumerator AS 'denum_jun', g.denumerator AS 'denum_jul', h.denumerator AS 'denum_agt', i.denumerator AS 'denum_sep', j.denumerator AS 'denum_okt', k.denumerator AS 'denum_nov', l.denumerator AS 'denum_des',
        //                             FROM (". $custom_from .")
        //                           ")->result();

        // return $query;
    }
}