  <?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Models_hais extends CI_Model {
	public function __construct()
	{
		parent::__construct();
	}

    public function getProvinsi() {
        $this->db->from('m_provinsi');
        return $this->db->get()->result();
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
		 $this->output->enable_profiler(TRUE);
        // $this->db->limit(1);
        return $this->db->get()->result();
    }

    public function getLaporanAdmin($kode_rs, $bulan, $tahun) {
        $this->db->from('data_hais');

        $this->db->where('kode_rs', $kode_rs);
        $this->db->where('periode', $bulan . ' ' . $tahun);
        
        return $this->db->get()->result();
    }

    public function getDataPelaporan($kode_rs, $bulan = null, $tahun = null) {
        $this->db->from('data_hais');

        if ($this->session->userdata("jenis") == "rs") {
            $this->db->where('kode_rs', $kode_rs);
        } else if ($this->session->userdata('jenis') == 'dinkes prov' or $this->session->userdata('jenis') == 'dinkes kab' ) {
            $this->db->like('kode_rs', $this->session->userdata("nip"), 'after');
        }

        if ($this->session->userdata("jenis") != "rs") {
            if ($bulan && !$tahun) {
                $this->db->like('periode', $bulan, 'after');
            } else if ($tahun && !$bulan) {
                $this->db->like('periode', $tahun, 'before');
            } else if ($bulan && $tahun) {
                $this->db->where('periode', $bulan . ' ' . $tahun);
            } else {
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

                $this->db->where('periode', $blnDefault . ' ' . $thnDefault);
            }
        } else {
            if ($tahun) {
                $this->db->like('periode', $tahun, 'before');
            } else {
                $thnDefault = date('Y');
                
                $this->db->like('periode', $thnDefault, 'before');
            }
        }

        return $this->db->get()->result();
    }
    
    public function getDataTerkirimPelaporanHAIs($kode_rs, $bulan = null, $tahun = null) {
        $this->db->select('data_hais.id, data_hais.periode, data_hais.tanggal, data_hais.kode_rs, data_hais.nama_rs, data_hais.alamat, data_hais.kelas_rs, m_jenis.jenis as JENIS, m_kepemilikan.kepemilikan, data_rs_new.NAMA_PENYELENGGARA, data_rs_new.TELEPON, m_provinsi.nama_provinsi, m_kota.nama_kota');
        $this->db->from('data_hais');
        $this->db->join('data_rs_new', 'data_rs_new.Propinsi = data_hais.kode_rs', 'left');
        $this->db->join('m_provinsi', 'data_rs_new.usrpwd2 = m_provinsi.kode_provinsi', 'left');
        $this->db->join('m_kota', 'data_rs_new.kab_kota_id = m_kota.kode_kabupaten', 'left');
        $this->db->join('m_jenis', 'data_rs_new.JENIS = m_jenis.id_jenis', 'left');
        $this->db->join('m_kepemilikan', 'data_rs_new.PENYELENGGARA = m_kepemilikan.id_kepemilikan', 'left');

        if ($this->session->userdata("jenis") == "rs") {
            $this->db->where('data_hais.kode_rs', $kode_rs);
        } else if ($this->session->userdata('jenis') == 'dinkes prov' or $this->session->userdata('jenis') == 'dinkes kab' ) {
            $this->db->like('data_hais.kode_rs', $this->session->userdata("nip"), 'after');
        }

        if ($bulan && !$tahun) {
            $this->db->like('data_hais.periode', $bulan, 'after');
        } else if ($tahun && !$bulan) {
            $this->db->like('data_hais.periode', $tahun, 'before');
        } else if ($bulan && $tahun) {
            $this->db->where('data_hais.periode', $bulan . ' ' . $tahun);
        }
        
        $this->db->order_by('data_hais.tanggal', 'ASC');
		
        return $this->db->get()->result();
    }

    public function getPelaporanByIdData($idData) {
        $this->db->from('data_hais');
        $this->db->where('id', $idData);

        return $this->db->get()->row();
    }

    public function getDetailLaporan($id_data, $tabel, $kolom_second_table, $id_second_table) {
        $this->db->from($tabel);
        $this->db->where('id_data_hais', $id_data);
        $this->db->where($kolom_second_table, $id_second_table);

        return $this->db->get()->row();
    }

    public function hapusLaporanHAIs()
	{
		$this->db->query("delete from data_hais_detail_ruangan where id_data_hais ='" . $_POST['id'] . "'");
		$this->db->query("delete from data_hais_detail_tindakan_operasi where id_data_hais ='" . $_POST['id'] . "'");
		$this->db->query("delete from data_hais where id ='" . $_POST['id'] . "'");
	}

    public function excelHais($periode, $filterProv = null) {
        $this->db->select('data_hais.id AS id_data_hais, data_hais.periode, data_hais.tanggal, data_rs_new.Propinsi, data_rs_new.RUMAH_SAKIT, data_rs_new.ALAMAT, data_rs_new.TELEPON, data_rs_new.NAMA_PENYELENGGARA, data_rs_new.KLS_RS, m_kota.nama_kota, m_provinsi.nama_provinsi, m_jenis.jenis, m_kepemilikan.kepemilikan');
        $this->db->from('data_rs_new');
        $this->db->join('m_kota', 'data_rs_new.kab_kota_id = m_kota.kode_kabupaten', 'left');
        $this->db->join('m_provinsi', 'data_rs_new.usrpwd2 = m_provinsi.kode_provinsi', 'left');
        $this->db->join('m_jenis', 'data_rs_new.JENIS = m_jenis.id_jenis', 'left');
        $this->db->join('m_kepemilikan', 'data_rs_new.PENYELENGGARA = m_kepemilikan.id_kepemilikan', 'left');
        $this->db->join('data_hais', 'data_rs_new.Propinsi = data_hais.kode_rs');

        if ($this->session->userdata("jenis") == "rs") {
            $this->db->where('data_rs_new.Propinsi', $this->session->userdata("kdrs"));
        } else if ($this->session->userdata('jenis') == 'dinkes prov') {
            $this->db->where('data_rs_new.provinsi_id', $this->session->userdata("kdrs"));
        } else if ($this->session->userdata('jenis') == 'dinkes kab') {
            $this->db->where('data_rs_new.kab_kota_id', $this->session->userdata("kdrs"));
        }

        if ($filterProv) {
            $this->db->where('data_rs_new.usrpwd2', $filterProv);
        }
        $this->db->where('data_hais.periode', $periode);
        $this->db->group_by('data_hais.kode_rs', 'data_hais.periode');
        return $this->db->get()->result();
    }
}