  <?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Models_ipcaf extends CI_Model {
    var $table = 'data_rs_new';
    var $column_order = array(null, 'Propinsi', 'RUMAH_SAKIT', 'ketua_ppi_rs', 'jumlah_bed', 'jumlah_ipcn');
    var $column_search = array('Propinsi', 'RUMAH_SAKIT', 'ketua_ppi_rs', 'jumlah_bed', 'jumlah_ipcn');
    var $order = array('Propinsi' => 'ASC');

	public function __construct()
	{
		parent::__construct();
	}

    public function insert($tabel, $data) {
        return $this->db->insert($tabel, $data);
    }

    public function update($tabel, $kolom, $value_kolom, $data) {
        $this->db->where($kolom, $value_kolom);
        return $this->db->update($tabel, $data);
    }

    public function updateMultipleWhere($multipleWhere, $tabel, $data) {
        $this->db->where($multipleWhere);
        return $this->db->update($tabel, $data);
    }

    public function delete($where,$table) {
        $this->db->where($where);
        return $this->db->delete($table);
    }

    public function getProvinsi() {
        $this->db->from('m_provinsi');
        return $this->db->get()->result();
    }

    public function getIpcaf() {
        $this->db->from('ipcaf');
        return $this->db->get()->result();
    }

    public function getProfilIpcaf($kode_rs) {
        $this->db->from('profil_ipcaf_rs');
        $this->db->where('kode_rs', $kode_rs);
        return $this->db->get()->row();
    }

    public function getDataRs($filterProv = null) {
        $this->db->select('data_rs_new.Propinsi, data_rs_new.RUMAH_SAKIT, data_rs_new.ALAMAT, data_rs_new.TELEPON, data_rs_new.NAMA_PENYELENGGARA, data_rs_new.KLS_RS, m_kota.nama_kota, m_provinsi.nama_provinsi, m_jenis.jenis, m_kepemilikan.kepemilikan');
        $this->db->from('data_rs_new');
        $this->db->join('m_kota', 'data_rs_new.kab_kota_id = m_kota.kode_kabupaten', 'left');
        $this->db->join('m_provinsi', 'data_rs_new.usrpwd2 = m_provinsi.kode_provinsi', 'left');
        $this->db->join('m_jenis', 'data_rs_new.JENIS = m_jenis.id_jenis', 'left');
        $this->db->join('m_kepemilikan', 'data_rs_new.PENYELENGGARA = m_kepemilikan.id_kepemilikan', 'left');

        if ($this->session->userdata("jenis") == "rs") {
            $this->db->where('Propinsi', $this->session->userdata("kdrs"));
        } else if ($this->session->userdata('jenis') == 'dinkes prov') {
            $this->db->where('data_rs_new.provinsi_id', $this->session->userdata("kdrs"));
        } else if ($this->session->userdata('jenis') == 'dinkes kab') {
            $this->db->where('data_rs_new.kab_kota_id', $this->session->userdata("kdrs"));
        }

        if ($filterProv) {
            $this->db->where('data_rs_new.usrpwd2', $filterProv);
        }
        
        return $this->db->get()->result();
    }

    public function getIpcafKomponen($ipcaf_id) {
        $this->db->from('ipcaf_komponen');
        $this->db->where('ipcaf_id', $ipcaf_id);
        return $this->db->get()->result();
    }

    public function getIpcafSubKomponen($ipcaf_komponen_id) {
        $this->db->from('ipcaf_sub_komponen');
        $this->db->where('ipcaf_komponen_id', $ipcaf_komponen_id);
        return $this->db->get()->result();
    }

    public function getIpcafKomponenOption($ipcaf_komponen_id, $ipcaf_sub_komponen_id = null) {
        $this->db->from('ipcaf_komponen_skor');
        $this->db->where('ipcaf_komponen_id', $ipcaf_komponen_id);
        if ($ipcaf_sub_komponen_id != null) {
            $this->db->where('ipcaf_sub_komponen_id', $ipcaf_sub_komponen_id);
        }
        return $this->db->get()->result();
    }

    public function getIpcafKomponenSkorById($id) {
        $this->db->from('ipcaf_komponen_skor');
        $this->db->where('id', $id);
        return $this->db->get()->row();
    }

    public function getSkor($user_id, $tahun, $semester, $ipcaf_komponen_id, $ipcaf_sub_komponen_id = null) {
        $this->db->select('ipcaf_skor.*, data_1.jawaban AS jawaban_1, data_1.skor AS skor_1');
        $this->db->from('ipcaf_skor');
        $this->db->where('ipcaf_skor.user_id', $user_id);
        $this->db->where('ipcaf_skor.tahun', $tahun);
        $this->db->where('ipcaf_skor.semester', $semester);
        $this->db->where('ipcaf_skor.ipcaf_komponen_id', $ipcaf_komponen_id);
        if ($ipcaf_sub_komponen_id != null) {
            $this->db->where('ipcaf_skor.ipcaf_sub_komponen_id', $ipcaf_sub_komponen_id);
        }
        $this->db->join('ipcaf_komponen_skor data_1', 'ipcaf_skor.ipcaf_komponen_skor_id_1 = data_1.id');
        return $this->db->get()->row();
    }

    public function getFinalSkor($user_id, $ipcaf_id, $tahun, $semester) {
        $this->db->select('ipcaf_skor_final.*, ipcaf.aspek_penilaian');
        $this->db->from('ipcaf_skor_final');
        $this->db->join('ipcaf', 'ipcaf.id = ipcaf_skor_final.ipcaf_id', 'left');
        $this->db->where('user_id', $user_id);
        $this->db->where('ipcaf_id', $ipcaf_id);
        $this->db->where('tahun', $tahun);
        $this->db->where('semester', $semester);
        return $this->db->get()->row();
    }

    public function getDashboardFilterOption($user_id){
        $this->db->select('tahun, semester');
        $this->db->from('ipcaf_skor_final');
        $this->db->where('user_id', $user_id);
        // $this->db->group_by(array('semester', 'tahun'));
        $this->db->group_by('tahun');
        return $this->db->get()->result();
    }

    public function _get_datatables_query() {
        $this->db->select('data_rs_new.Propinsi, data_rs_new.RUMAH_SAKIT, profil_ipcaf_rs.ketua_ppi_rs, profil_ipcaf_rs.jumlah_bed, profil_ipcaf_rs.jumlah_ipcn, data_rs_new.NAMA_PENYELENGGARA, m_kota.nama_kota, m_provinsi.nama_provinsi, m_jenis.jenis, m_kepemilikan.kepemilikan');
        $this->db->from('data_rs_new');
        $this->db->join('profil_ipcaf_rs', 'data_rs_new.Propinsi = profil_ipcaf_rs.kode_rs', 'left');
        $this->db->join('m_kota', 'data_rs_new.kab_kota_id = m_kota.kode_kabupaten', 'left');
        $this->db->join('m_provinsi', 'data_rs_new.usrpwd2 = m_provinsi.kode_provinsi', 'left');
        $this->db->join('m_jenis', 'data_rs_new.JENIS = m_jenis.id_jenis', 'left');
        $this->db->join('m_kepemilikan', 'data_rs_new.PENYELENGGARA = m_kepemilikan.id_kepemilikan', 'left');

        if ($this->session->userdata('jenis') == 'dinkes prov' or $this->session->userdata('jenis') == 'dinkes kab' ) {
            $this->db->like('data_rs_new.Propinsi', $this->session->userdata("nip"), 'after');
        }

        // $i = 0;
        // foreach ($this->column_search as $item) { // loop column 
        //     if($_POST['search']['value']) { // if datatable send POST for search
        //         if($i===0) { // first loop
        //             $this->db->group_start(); // open bracket. query Where with OR clause better with bracket. because maybe can combine with other WHERE with AND.
        //             $this->db->like($item, $_POST['search']['value']);
        //         } else {
        //             $this->db->or_like($item, $_POST['search']['value']);
        //         }
 
        //         if(count($this->column_search) - 1 == $i) //last loop
        //             $this->db->group_end(); //close bracket
        //     }
        //     $i++;
        // }
         
        // if (isset($_POST['order'])) { // here order processing
        //     $this->db->order_by($this->column_order[$_POST['order']['0']['column']], $_POST['order']['0']['dir']);
        // } else if (isset($this->order)) {
        //     $order = $this->order;
        //     $this->db->order_by(key($order), $order[key($order)]);
        // }
    }

    public function get_datatables_admin() {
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