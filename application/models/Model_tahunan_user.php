<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_tahunan_user extends CI_Model {
	
	public function __construct() {
		parent::__construct();
	}

	public function get_bulan() {
		return $this->db->get('bulan')->result_array();
	}

    public function getAllDataRekap($tahun, $keyword) {
		if ($keyword) {
			$this->db->like('data_rekap.kode_rs', $keyword);
			$this->db->or_like('data_rs.NAMA_RS', $keyword);
			$this->db->or_like('data_rs.NAMA_PROPINSI', $keyword);
			$this->db->or_like('data_rs.KABUPATEN', $keyword);
		} else{
			$keyword = null;
		}

		$this->db->select('data_rekap.kode_rs AS rekap_koders, data_rekap.tahun AS rekap_tahun, data_rs.NAMA_RS AS data_NAMARS, data_rs.ALAMAT AS data_ALAMATRS, data_rs.KABUPATEN AS data_KABUPATENRS, data_rs.NAMA_PROPINSI AS data_propinsi, data_rs.KELAS AS data_kelas, data_rs.JENIS AS data_jenis, data_rs.PENYELENGGARA AS data_penyelenggara, data_rs.TELEPON AS data_telepon');
    	$this->db->from('data_rekap');
		$this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_RS');
		$this->db->where('data_rekap.terkirim', 'ya');
        $this->db->where('data_rekap.kode_rs', $this->session->userdata("nip"));

		if ($tahun) {
			$this->db->like('data_rekap.tahun', $tahun);
		} else {
			$thnDefault = date("Y");
			$this->db->where('data_rekap.tahun', $thnDefault);
		}
		
		$this->db->group_by('data_rekap.tahun');
	
    	return $this->db->get()->result_array();
	}

    public function getAllRekapTahunan($tahunAwal = null, $tahunAkhir = null) {
		$this->db->select('data_rekap.kode_rs AS rekap_koders, data_rekap.tahun AS rekap_tahun, data_rs.NAMA_RS AS data_NAMARS, data_rs.ALAMAT AS data_ALAMATRS, data_rs.KABUPATEN AS data_KABUPATENRS, data_rs.NAMA_PROPINSI AS data_propinsi, data_rs.KELAS AS data_kelas, data_rs.JENIS AS data_jenis, data_rs.PENYELENGGARA AS data_penyelenggara, data_rs.TELEPON AS data_telepon');
    	$this->db->from('data_rekap');
		$this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_RS');
		$this->db->where('data_rekap.terkirim', 'ya');
        $this->db->where('data_rekap.kode_rs', $this->session->userdata("nip"));

		if ($tahunAwal != null) {
			$this->db->where('data_rekap.tahun >=', $tahunAwal);
		}

		if ($tahunAkhir != null) {
			$this->db->where('data_rekap.tahun <=', $tahunAkhir);
		}
		
		$this->db->group_by('data_rekap.tahun');
	
    	return $this->db->get()->result_array();
	}

    public function getDataJanuari($bulan, $kdrs) {
		$this->db->select('kkt.capaian AS capaian_kkt_januari');
		$this->db->from('kkt');
		$this->db->where('kkt.kode_rs', $kdrs);
		$this->db->where('kkt.bulan', $bulan);
		$this->db->get()->result_array();

    	return $this->db->get()->result_array();
	}

	public function getKKTTahunan($kode_rs, $tahun) {
		return $this->db->query("SELECT a.numerator AS 'numerator_jan', b.numerator AS 'numerator_feb',  c.numerator AS 'numerator_mar',
			d.numerator AS 'numerator_apr', e.numerator AS 'numerator_mei', f.numerator AS 'numerator_jun', a.denumerator AS 'denumerator_jan', b.denumerator AS 'denumerator_feb',  c.denumerator AS 'denumerator_mar',
			d.denumerator AS 'denumerator_apr', e.denumerator AS 'denumerator_mei', f.denumerator AS 'denumerator_jun', 
			g.numerator AS 'numerator_jul', h.numerator AS 'numerator_aug',  i.numerator AS 'numerator_sep',
			j.numerator AS 'numerator_okt', k.numerator AS 'numerator_nov', l.numerator AS 'numerator_dec',
			g.denumerator AS 'denumerator_jul', h.denumerator AS 'denumerator_aug',  i.denumerator AS 'denumerator_sep',
			j.denumerator AS 'denumerator_okt', k.denumerator AS 'denumerator_nov', l.denumerator AS 'denumerator_dec'
			FROM (SELECT * FROM kkt WHERE bulan = 1 AND kkt.kode_rs = ".$kode_rs." AND kkt.tahun = ".$tahun.") a, 
			(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 2  AND kkt.tahun = ".$tahun." AND kkt.kode_rs = ".$kode_rs.") b,
			(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 3  AND kkt.tahun = ".$tahun." AND kkt.kode_rs = ".$kode_rs.") c,
			(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 4  AND kkt.tahun = ".$tahun." AND kkt.kode_rs = ".$kode_rs.") d,
			(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 5  AND kkt.tahun = ".$tahun." AND kkt.kode_rs = ".$kode_rs.") e,
			(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 6  AND kkt.tahun = ".$tahun." AND kkt.kode_rs = ".$kode_rs.") f,
			(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 7  AND kkt.tahun = ".$tahun." AND kkt.kode_rs = ".$kode_rs.") g, 
			(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 8  AND kkt.tahun = ".$tahun." AND kkt.kode_rs = ".$kode_rs.") h,
			(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 9  AND kkt.tahun = ".$tahun." AND kkt.kode_rs = ".$kode_rs.") i,
			(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 10  AND kkt.tahun = ".$tahun." AND kkt.kode_rs = ".$kode_rs." ) j,
			(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 11  AND kkt.tahun = ".$tahun." AND kkt.kode_rs = ".$kode_rs.") k,
			(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 12  AND kkt.tahun = ".$tahun." AND kkt.kode_rs = ".$kode_rs.") l")->result_array();						
	}

	public function getKPKTahunan($kode_rs, $tahun, $indikator) {
		return $this->db->query("SELECT a.capaian AS 'numerator_jan', b.capaian AS 'numerator_feb',  c.capaian AS 'numerator_mar',
			d.capaian AS 'numerator_apr', e.capaian AS 'numerator_mei', f.capaian AS 'numerator_jun', 
			g.capaian AS 'numerator_jul', h.capaian AS 'numerator_aug',  i.capaian AS 'numerator_sep',
			j.capaian AS 'numerator_okt', k.capaian AS 'numerator_nov', l.capaian AS 'numerator_dec'
			FROM (SELECT * FROM ".$indikator." WHERE bulan = 1 AND ".$indikator.".kode_rs = ".$kode_rs." AND ".$indikator.".tahun = ".$tahun.") a, 
			(SELECT kode_rs, capaian FROM ".$indikator." WHERE bulan = 2  AND ".$indikator.".tahun = ".$tahun." AND ".$indikator.".kode_rs = ".$kode_rs.") b,
			(SELECT kode_rs, capaian FROM ".$indikator." WHERE bulan = 3  AND ".$indikator.".tahun = ".$tahun." AND ".$indikator.".kode_rs = ".$kode_rs.") c,
			(SELECT kode_rs, capaian FROM ".$indikator." WHERE bulan = 4  AND ".$indikator.".tahun = ".$tahun." AND ".$indikator.".kode_rs = ".$kode_rs.") d,
			(SELECT kode_rs, capaian FROM ".$indikator." WHERE bulan = 5  AND ".$indikator.".tahun = ".$tahun." AND ".$indikator.".kode_rs = ".$kode_rs.") e,
			(SELECT kode_rs, capaian FROM ".$indikator." WHERE bulan = 6  AND ".$indikator.".tahun = ".$tahun." AND ".$indikator.".kode_rs = ".$kode_rs.") f,
			(SELECT kode_rs, capaian FROM ".$indikator." WHERE bulan = 7  AND ".$indikator.".tahun = ".$tahun." AND ".$indikator.".kode_rs = ".$kode_rs.") g, 
			(SELECT kode_rs, capaian FROM ".$indikator." WHERE bulan = 8  AND ".$indikator.".tahun = ".$tahun." AND ".$indikator.".kode_rs = ".$kode_rs.") h,
			(SELECT kode_rs, capaian FROM ".$indikator." WHERE bulan = 9  AND ".$indikator.".tahun = ".$tahun." AND ".$indikator.".kode_rs = ".$kode_rs.") i,
			(SELECT kode_rs, capaian FROM ".$indikator." WHERE bulan = 10  AND ".$indikator.".tahun = ".$tahun." AND ".$indikator.".kode_rs = ".$kode_rs." ) j,
			(SELECT kode_rs, capaian FROM ".$indikator." WHERE bulan = 11  AND ".$indikator.".tahun = ".$tahun." AND ".$indikator.".kode_rs = ".$kode_rs.") k,
			(SELECT kode_rs, capaian FROM ".$indikator." WHERE bulan = 12  AND ".$indikator.".tahun = ".$tahun." AND ".$indikator.".kode_rs = ".$kode_rs.") l")->result_array();
	}
}

/* End of file models_oprec.php */
/* Location: ./application/models/models_oprec.php */