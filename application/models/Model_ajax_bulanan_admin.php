<?php
defined('BASEPATH') OR exit('No direct script access allowed');
 
class Model_ajax_bulanan_admin extends CI_Model {

    var $table = 'data_rekap';
    var $column_order = array(null, 'rekap_koders', 'data_NAMARS', 'data_ALAMATRS', 'data_KABUPATENRS', 'data_propinsi', 'data_kelas', 'data_jenis', 'data_penyelenggara', 'data_telepon', 'data_bulan', 'data_tahun', 'num_kkt'. 'denum_kkt', 'capaian_kkt', 'analisis_kkt'. 'rtl_kkt', 'num_kpapd', 'denum_kpapd', 'capaian_kpapd', 'analisis_kpapd', 'rtl_kpapd', 'num_kip', 'denum_kip', 'capaian_kip', 'analisis_kip', 'rtl_kip', 'num_wtsse', 'denum_wtsse', 'capaian_wtsse', 'analisis_wtsse', 'rtl_wtsse', 'num_wtrj', 'denum_wtrj', 'capaian_wtrj', 'analisis_wtrj', 'rtl_wtrj', 'num_poe', 'denum_poe', 'capaian_poe', 'analisis_poe', 'rtl_poe', 'num_kwv', 'denum_kwv', 'capaian_kwv', 'analisis_kwv', 'rtl_kwv', 'num_phkl', 'denum_phkl', 'capaian_phkl', 'analisis_phkl', 'rtl_phkl', 'num_kpfn_kpf', 'denum_kpfn_kpf', 'capaian_kpfn_kpf', 'analisis_kpfn_kpf', 'rtl_kpfn_kpf', 'num_ktcp', 'denum_ktcp', 'capaian_ktcp', 'analisis_ktcp', 'rtl_ktcp', 'num_kupr', 'denum_kupr', 'capaian_kupr', 'analisis_kupr', 'rtl_kupr', 'num_kwt', 'denum_kwt', 'capaian_kwt', 'analisis_kwt', 'rtl_kwt', 'capaian_kpk', 'analisis_kpk', 'rtl_kpk'); //set column field database for datatable orderable
    var $column_search = array('rekap_koders', 'data_NAMARS', 'data_ALAMATRS', 'data_KABUPATENRS', 'data_propinsi', 'data_jenis', 'data_penyelenggara'); //set column field database for datatable searchable 
    var $order = array('rekap_id' => 'desc'); // default order

    public function __construct() {
        parent::__construct();
    }

    // public function dataTest() {
    //     $this->db->select('data_rekap.id_data AS rekap_id, data_rekap.tgl_kirim, data_rekap.bulan AS data_bulan,data_rekap.tahun AS data_tahun, data_rekap.kode_rs AS rekap_koders, data_rs_new.RUMAH_SAKIT AS data_NAMARS, data_rs_new.ALAMAT AS data_ALAMATRS, m_kota.nama_kota AS data_KABUPATENRS, m_provinsi.nama_provinsi AS data_propinsi, data_rs_new.KLS_RS AS data_kelas, m_jenis.jenis AS data_jenis, data_rs_new.NAMA_PENYELENGGARA AS data_penyelenggara, data_rs_new.TELEPON AS data_telepon, kkt.numerator AS num_kkt, kkt.denumerator AS denum_kkt, kkt.capaian AS capaian_kkt, kkt.analisis AS analisis_kkt,kkt.rtl AS rtl_kkt,  kip.numerator AS num_kip, kip.denumerator AS denum_kip, kip.capaian AS capaian_kip, kip.analisis AS analisis_kip,kip.rtl AS rtl_kip');
    //     $this->db->select('kpapd.numerator AS num_kpapd, kpapd.denumerator AS denum_kpapd, kpapd.capaian AS capaian_kpapd, kpapd.analisis AS analisis_kpapd,kpapd.rtl AS rtl_kpapd');
    //     $this->db->select('wtsse.numerator AS num_wtsse, wtsse.denumerator AS denum_wtsse, wtsse.capaian AS capaian_wtsse, wtsse.analisis AS analisis_wtsse,wtsse.rtl AS rtl_wtsse');
    //     $this->db->select('wtrj.numerator AS num_wtrj, wtrj.denumerator AS denum_wtrj, wtrj.capaian AS capaian_wtrj, wtrj.analisis AS analisis_wtrj,wtrj.rtl AS rtl_wtrj');
    //     $this->db->select('poe.numerator AS num_poe, poe.denumerator AS denum_poe, poe.capaian AS capaian_poe, poe.analisis AS analisis_poe,poe.rtl AS rtl_poe');
    //     $this->db->select('kwv.numerator AS num_kwv, kwv.denumerator AS denum_kwv, kwv.capaian AS capaian_kwv, kwv.analisis AS analisis_kwv,kwv.rtl AS rtl_kwv');
    //     $this->db->select('phkl.numerator AS num_phkl, phkl.denumerator AS denum_phkl, phkl.capaian AS capaian_phkl, phkl.analisis AS analisis_phkl,phkl.rtl AS rtl_phkl');
    //     $this->db->select('kpfn_kpf.numerator AS num_kpfn_kpf, kpfn_kpf.denumerator AS denum_kpfn_kpf, kpfn_kpf.capaian AS capaian_kpfn_kpf, kpfn_kpf.analisis AS analisis_kpfn_kpf,kpfn_kpf.rtl AS rtl_kpfn_kpf');
    //     $this->db->select('ktcp.numerator AS num_ktcp, ktcp.denumerator AS denum_ktcp, ktcp.capaian AS capaian_ktcp, ktcp.analisis AS analisis_ktcp,ktcp.rtl AS rtl_ktcp');
    //     $this->db->select('kupr.numerator AS num_kupr, kupr.denumerator AS denum_kupr, kupr.capaian AS capaian_kupr, kupr.analisis AS analisis_kupr,kupr.rtl AS rtl_kupr');
    //     $this->db->select('kwt.numerator AS num_kwt, kwt.denumerator AS denum_kwt, kwt.capaian AS capaian_kwt, kwt.analisis AS analisis_kwt,kwt.rtl AS rtl_kwt');
    //     $this->db->select('kpk.numerator AS num_kpk, kpk.denumerator AS denum_kpk, kpk.capaian AS capaian_kpk, kpk.analisis AS analisis_kpk,kpk.rtl AS rtl_kpk');
    //     $this->db->from('data_rekap');
    //     // $this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_rs', 'left');
    //     $this->db->join('data_rs_new', 'data_rs_new.Propinsi = data_rekap.kode_rs');
    //     $this->db->join('m_provinsi', 'm_provinsi.kode_provinsi = data_rs_new.usrpwd2');
    //     $this->db->join('m_kota', 'm_kota.kode_kabupaten = data_rs_new.kab_kota_id');
    //     $this->db->join('m_jenis', 'm_jenis.id_jenis = data_rs_new.JENIS');
    //     $this->db->join('kkt', 'kkt.id_data = data_rekap.id_data','left');
    //     $this->db->join('kip', 'kip.id_data = data_rekap.id_data','left');
    //     $this->db->join('wtsse', 'wtsse.id_data = data_rekap.id_data','left');
    //     $this->db->join('wtrj', 'wtrj.id_data = data_rekap.id_data','left');
    //     $this->db->join('poe', 'poe.id_data = data_rekap.id_data','left');
    //     $this->db->join('kwv', 'kwv.id_data = data_rekap.id_data','left');
    //     $this->db->join('phkl', 'phkl.id_data = data_rekap.id_data','left');
    //     $this->db->join('kpfn_kpf', 'kpfn_kpf.id_data = data_rekap.id_data');
    //     $this->db->join('ktcp', 'ktcp.id_data = data_rekap.id_data','left');
    //     $this->db->join('kupr', 'kupr.id_data = data_rekap.id_data','left');
    //     $this->db->join('kwt', 'kwt.id_data = data_rekap.id_data','left');
    //     $this->db->join('kpk', 'kpk.id_data = data_rekap.id_data','left');
    //     $this->db->join('kpapd', 'kpapd.id_data = data_rekap.id_data','left');

    //     $this->db->where('data_rekap.terkirim', 'ya');
    //     $blnDefault = date("n");
    //     $this->db->where('data_rekap.bulan', 9);
    //     $thnDefault = date("Y");
    //     $this->db->where('data_rekap.tahun', $thnDefault);
    //     $this->db->where('data_rs_new.kab_kota_id', 1473);
    //     $query = $this->db->get();
    //     return $query->result();
    // }

    public function _get_datatables_query() {
        $this->db->select('data_rekap.id_data AS rekap_id, data_rekap.tgl_kirim, data_rekap.bulan AS data_bulan,data_rekap.tahun AS data_tahun, data_rekap.kode_rs AS rekap_koders, data_rs_new.RUMAH_SAKIT AS data_NAMARS, data_rs_new.ALAMAT AS data_ALAMATRS, m_kota.nama_kota AS data_KABUPATENRS, m_provinsi.nama_provinsi AS data_propinsi, data_rs_new.KLS_RS AS data_kelas, m_jenis.jenis AS data_jenis, data_rs_new.NAMA_PENYELENGGARA AS data_penyelenggara, data_rs_new.TELEPON AS data_telepon, kkt.numerator AS num_kkt, kkt.denumerator AS denum_kkt, kkt.capaian AS capaian_kkt, kkt.analisis AS analisis_kkt,kkt.rtl AS rtl_kkt,  kip.numerator AS num_kip, kip.denumerator AS denum_kip, kip.capaian AS capaian_kip, kip.analisis AS analisis_kip,kip.rtl AS rtl_kip');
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
        // $this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_rs', 'left');
        $this->db->join('data_rs_new', 'data_rs_new.Propinsi = data_rekap.kode_rs', 'left');
        $this->db->join('m_provinsi', 'm_provinsi.kode_provinsi = data_rs_new.usrpwd2', 'left');
        $this->db->join('m_kota', 'm_kota.kode_kabupaten = data_rs_new.kab_kota_id', 'left');
        $this->db->join('m_jenis', 'm_jenis.id_jenis = data_rs_new.JENIS', 'left');
        $this->db->join('kkt', 'kkt.id_data = data_rekap.id_data','left');
        $this->db->join('kip', 'kip.id_data = data_rekap.id_data','left');
        $this->db->join('wtsse', 'wtsse.id_data = data_rekap.id_data','left');
        $this->db->join('wtrj', 'wtrj.id_data = data_rekap.id_data','left');
        $this->db->join('poe', 'poe.id_data = data_rekap.id_data','left');
        $this->db->join('kwv', 'kwv.id_data = data_rekap.id_data','left');
        $this->db->join('phkl', 'phkl.id_data = data_rekap.id_data','left');
        $this->db->join('kpfn_kpf', 'kpfn_kpf.id_data = data_rekap.id_data');
        $this->db->join('ktcp', 'ktcp.id_data = data_rekap.id_data','left');
        $this->db->join('kupr', 'kupr.id_data = data_rekap.id_data','left');
        $this->db->join('kwt', 'kwt.id_data = data_rekap.id_data','left');
        $this->db->join('kpk', 'kpk.id_data = data_rekap.id_data','left');
        $this->db->join('kpapd', 'kpapd.id_data = data_rekap.id_data','left');
		
        if($this->session->userdata("jenis") == "admin"){
            $this->db->where('data_rekap.terkirim', 'ya');
        } else if ( $this->session->userdata("jenis") == "dinkes prov"){
            $this->db->where('data_rekap.terkirim', 'ya');
			$this->db->where('data_rs_new.provinsi_id', $this->session->userdata("kdrs"));
		} elseif ( $this->session->userdata("jenis") == "dinkes kab"){
            // $this->db->where('dbindikator.m_kota.kode_kabupaten', $this->session->userdata("kdrs"));
            $this->db->where('data_rekap.terkirim', 'ya');
            $this->db->where('data_rs_new.kab_kota_id', $this->session->userdata("kdrs"));
		} else {
			$this->db->where('data_rekap.kode_rs',$this->session->userdata("kdrs"));
		}
		
        if ($_POST['bulan']) {
            $this->db->where('data_rekap.bulan', $_POST['bulan']);
        } else {
            $blnDefault = date("n");
            $this->db->where('data_rekap.bulan', $blnDefault);
        }
        
        if ($_POST['tahun']) {
            $this->db->where('data_rekap.tahun', $_POST['tahun']);
        } else {
            $thnDefault = date("Y");
            $this->db->where('data_rekap.tahun', $thnDefault);
        }

        if ($_POST['keyword']) {
            $this->db->like('data_rekap.kode_rs', $_POST['keyword'], 'after');
            $this->db->or_like('data_rs_new.RUMAH_SAKIT', $_POST['keyword']);
            $this->db->or_like('m_provinsi.nama_provinsi', $_POST['keyword']);
            $this->db->or_like('data_rs_new.KAB/KOTA', $_POST['keyword']);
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
}