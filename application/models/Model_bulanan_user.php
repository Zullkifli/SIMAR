<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_bulanan_user extends CI_Model {
	public function __construct(){
		parent::__construct();
	}

	public function get_bulan() {
		return $this->db->get('bulan')->result_array();
	}

	public function hapus_rekapan()
	{
		$this->db->query("delete from data_rekap where id_data='".$_POST['id']."'");
		$this->db->query("delete from kip where id_data='".$_POST['id']."'");
		$this->db->query("delete from kkt where id_data='".$_POST['id']."'");
		$this->db->query("delete from kpapd where id_data='".$_POST['id']."'");
		$this->db->query("delete from kpfn_kpf where id_data='".$_POST['id']."'");
		$this->db->query("delete from kpk where id_data='".$_POST['id']."'");
		$this->db->query("delete from ktcp where id_data='".$_POST['id']."'");
		$this->db->query("delete from kupr where id_data='".$_POST['id']."'");
		$this->db->query("delete from kwt where id_data='".$_POST['id']."'");
		$this->db->query("delete from kwv where id_data='".$_POST['id']."'");
		$this->db->query("delete from phkl where id_data='".$_POST['id']."'");
		$this->db->query("delete from poe where id_data='".$_POST['id']."'");
		$this->db->query("delete from wtrj where id_data='".$_POST['id']."'");
		$this->db->query("delete from wtsse where id_data='".$_POST['id']."'");
	}

    public function getAllDataRekap($bulan, $tahun){
		$this->db->select('
			data_rekap.id_data AS rekap_id, data_rekap.tanggal AS tanggal, data_rekap.tgl_kirim, data_rekap.bulan AS data_bulan, data_rekap.tahun AS data_tahun, data_rekap.kode_rs AS rekap_koders, data_rekap.terkirim AS status,
			data_rs.NAMA_RS AS data_NAMARS, data_rs.ALAMAT AS data_ALAMATRS, data_rs.KABUPATEN AS data_KABUPATENRS, data_rs.NAMA_PROPINSI AS data_propinsi, data_rs.KELAS AS data_kelas, data_rs.JENIS AS data_jenis, data_rs.PENYELENGGARA AS data_penyelenggara, data_rs.TELEPON AS data_telepon, 
			kkt.numerator AS num_kkt, kkt.denumerator AS denum_kkt, kkt.capaian AS capaian_kkt, kkt.analisis AS analisis_kkt,kkt.rtl AS rtl_kkt, 
			kip.numerator AS num_kip, kip.denumerator AS denum_kip, kip.capaian AS capaian_kip, kip.analisis AS analisis_kip,kip.rtl AS rtl_kip');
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
		$this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_rs', 'left');
		$this->db->join('kkt', 'kkt.id_data = data_rekap.id_data', 'left');
		$this->db->join('kip', 'kip.id_data = data_rekap.id_data', 'left');
		$this->db->join('wtsse', 'wtsse.id_data = data_rekap.id_data', 'left');
		$this->db->join('wtrj', 'wtrj.id_data = data_rekap.id_data', 'left');
		$this->db->join('poe', 'poe.id_data = data_rekap.id_data', 'left');
		$this->db->join('kwv', 'kwv.id_data = data_rekap.id_data', 'left');
		$this->db->join('phkl', 'phkl.id_data = data_rekap.id_data', 'left');
		$this->db->join('kpfn_kpf', 'kpfn_kpf.id_data = data_rekap.id_data', 'left');
		$this->db->join('ktcp', 'ktcp.id_data = data_rekap.id_data', 'left');
		$this->db->join('kupr', 'kupr.id_data = data_rekap.id_data', 'left');
		$this->db->join('kwt', 'kwt.id_data = data_rekap.id_data', 'left');
		$this->db->join('kpk', 'kpk.id_data = data_rekap.id_data', 'left');
		$this->db->join('kpapd', 'kpapd.id_data = data_rekap.id_data', 'left');
		$this->db->where('data_rekap.KODE_RS', $this->session->userdata("nip"));
		
		$thnDefault = date("Y");
		
		if ($bulan >= 1 && $tahun == 0) {
			$this->db->where('data_rekap.bulan', $bulan);
			$this->db->where('data_rekap.tahun', $thnDefault);
		} elseif ($bulan == 0 && $tahun >= 1) {
			$this->db->where('data_rekap.tahun', $tahun);
		} elseif ($bulan == 0 && $tahun == 0){
			$this->db->where('data_rekap.bulan', $bulan);
			$this->db->where('data_rekap.tahun', $tahun);
		} else {
			$this->db->where('data_rekap.tahun', $thnDefault);
		}

		$this->db->order_by('data_rekap.tanggal ASC');
		$this->db->group_by('data_rekap.id_data');
		//$this->output->enable_profiler(TRUE);

    	return $this->db->get()->result_array();
	}

	public function editform($id) {
		
		$this->db->select('data_rekap.id_data AS rekap_id, data_rekap.terkirim AS terkirim, data_rekap.tanggal AS tanggal, data_rekap.bulan AS data_bulan,data_rekap.tahun AS data_tahun, data_rekap.kode_rs AS rekap_koders, data_rs.NAMA_RS AS data_NAMARS, data_rs.ALAMAT AS data_ALAMATRS, data_rs.KABUPATEN AS data_KABUPATENRS, data_rs.NAMA_PROPINSI AS data_propinsi, data_rs.KELAS AS data_kelas, data_rs.JENIS AS data_jenis, data_rs.PENYELENGGARA AS data_penyelenggara, data_rs.TELEPON AS data_telepon, 
			kkt.numerator AS num_kkt, kkt.denumerator AS denum_kkt, kkt.capaian AS capaian_kkt, kkt.analisis AS analisis_kkt,kkt.rtl AS rtl_kkt, 
			kip.numerator AS num_kip, kip.denumerator AS denum_kip, kip.capaian AS capaian_kip, kip.analisis AS analisis_kip,kip.rtl AS rtl_kip');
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
		$this->db->select('kpk.capaian AS capaian_kpk, kpk.analisis AS analisis_kpk,kpk.rtl AS rtl_kpk');
		$this->db->from('data_rekap');
		$this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_rs');
		$this->db->join('kkt', 'kkt.id_data = data_rekap.id_data');
		$this->db->join('kip', 'kip.id_data = data_rekap.id_data');
		$this->db->join('wtsse', 'wtsse.id_data = data_rekap.id_data', 'left');
		$this->db->join('wtrj', 'wtrj.id_data = data_rekap.id_data');
		$this->db->join('poe', 'poe.id_data = data_rekap.id_data', 'left');
		$this->db->join('kwv', 'kwv.id_data = data_rekap.id_data');
		$this->db->join('phkl', 'phkl.id_data = data_rekap.id_data');
		$this->db->join('kpfn_kpf', 'kpfn_kpf.id_data = data_rekap.id_data');
		$this->db->join('ktcp', 'ktcp.id_data = data_rekap.id_data');
		$this->db->join('kupr', 'kupr.id_data = data_rekap.id_data');
		$this->db->join('kwt', 'kwt.id_data = data_rekap.id_data');
		$this->db->join('kpk', 'kpk.id_data = data_rekap.id_data', 'left');
		$this->db->join('kpapd', 'kpapd.id_data = data_rekap.id_data');
		$this->db->order_by('rekap_koders');
		$this->db->order_by('tanggal', 'desc');
		$this->db->where('data_rekap.id_data', $id);
    	
    	return $this->db->get()->result_array();
	}	
}

/* End of file models_oprec.php */
/* Location: ./application/models/models_oprec.php */