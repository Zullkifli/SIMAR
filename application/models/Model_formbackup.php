<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Model_form extends CI_Model {
	public function __construct(){
		parent::__construct();
	}

	public function get_bulan(){
		return $this->db->get('bulan')->result_array();
	}

	public function duplicate_check(){
		$bulan = $this->input->post('bulan');
		$tahun = $this->input->post('tahun');
		return $this->db->query("SELECT * from data_rekap WHERE bulan='".$bulan."' AND kode_rs='".$this->session->userdata("kdrs")."' AND tahun = '".$tahun."'")->result_array();
	}

	public function simpan_id_data(){
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);
		$bulan = strtoupper(substr($this->input->post('bulan'),0,3));
		$id = $_POST['id'];
		$id_data = $this->session->userdata("nip").$bulan.substr($yearnow,2,2);
		$data_id = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'kode_rs' => ($this->session->userdata("nip")),
			'terkirim' => "tidak"
		];

		if (empty($id)) {
			$this->db->insert('data_rekap', $data_id);
			$this->model_form->add_datakkt($id_data, $id);
			$this->model_form->add_datakip($id_data, $id);
			$this->model_form->add_datakpapd($id_data, $id);
			if ($this->input->post('checkedWTSSE') != 1) $this->model_form->add_datawtsse($id_data, $id);
			$this->model_form->add_datawtrj($id_data, $id);
			if ($this->input->post('checkedPOE') != 1) $this->model_form->add_datapoe($id_data, $id);
			$this->model_form->add_datakwv($id_data, $id);
			$this->model_form->add_dataphkl($id_data, $id);
			$this->model_form->add_datakpf($id_data, $id);
			$this->model_form->add_dataktcp($id_data, $id);
			$this->model_form->add_datakupr($id_data, $id);
			$this->model_form->add_datakwt($id_data, $id);
			if ($this->input->post('checkedKPK') != 1) $this->model_form->add_datakpk($id_data, $id);
		} else {
			$this->db->where('id_data', $id);
			$this->db->update('data_rekap', $data_id);
			$this->model_form->add_datakkt($id_data, $id);
			$this->model_form->add_datakip($id_data, $id);
			$this->model_form->add_datakpapd($id_data, $id);
			if ($this->input->post('checkedWTSSE') != 1) $this->model_form->add_datawtsse($id_data, $id);
			$this->model_form->add_datawtrj($id_data, $id);
			if ($this->input->post('checkedPOE') != 1) $this->model_form->add_datapoe($id_data, $id);
			$this->model_form->add_datakwv($id_data, $id);
			$this->model_form->add_dataphkl($id_data, $id);
			$this->model_form->add_datakpf($id_data, $id);
			$this->model_form->add_dataktcp($id_data, $id);
			$this->model_form->add_datakupr($id_data, $id);
			$this->model_form->add_datakwt($id_data, $id);
			if ($this->input->post('checkedKPK') == 1) $this->model_form->add_datakpk($id_data, $id);
		}
		
		/**if ($this->db->affected_rows()> 0){
			$this->session->set_flashdata('pesan', 'ditambah');
		}**/
	}

	public function add_id_data() {
		$this->db->query("UPDATE data_rekap SET terkirim = 'ya' WHERE id_data = " . $this->input->post('id'));
	}

	public function add_datakkt($id_data, $id){
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);
		$capaiankkt = sprintf("%.2f", (intval($this->input->post('numerator-kkt')) / intval($this->input->post('denumerator-kkt'))*100));
		$data_kkt = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => ($this->session->userdata("nip")),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $this->input->post('numerator-kkt'),
			'denumerator' => $this->input->post('denumerator-kkt'),
			'capaian' => $capaiankkt,
			'analisis' => $this->input->post('analisis-kkt'),
			'rtl' => $this->input->post('rtl-kkt')
		];
		if(!empty($id))
		{
			$this->db->where('id_data', $id);
			$this->db->update('kkt', $data_kkt);   
		}else{
			$this->db->insert('kkt',$data_kkt);
		}
		
	}

	public function add_datakip($id_data, $id){
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);
		$capaiankip = sprintf("%.2f", (intval($this->input->post('numerator-kip')) / intval($this->input->post('denumerator-kip'))*100));
		$data_kip = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => ($this->session->userdata("nip")),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $this->input->post('numerator-kip'),
			'denumerator' => $this->input->post('denumerator-kip'),
			'capaian' => $capaiankip,
			'analisis' => $this->input->post('analisis-kip'),
			'rtl' => $this->input->post('rtl-kip')
		];
		if(!empty($id))
		{
			$this->db->where('id_data', $id);
			$this->db->update('kip', $data_kip);   
		}else{
			$this->db->insert('kip', $data_kip);
		}
		
		
	}

	public function add_datakpapd($id_data, $id){
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);
		$capaiankpad = sprintf("%.2f", (intval($this->input->post('numerator-kpad')) / intval($this->input->post('denumerator-kpad'))*100));
		$data_kpad = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => ($this->session->userdata("nip")),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $this->input->post('numerator-kpad'),
			'denumerator' => $this->input->post('denumerator-kpad'),
			'capaian' => $capaiankpad,
			'analisis' => $this->input->post('analisis-kpad'),
			'rtl' => $this->input->post('rtl-kpad')
		];
		if(!empty($id))
		{
			$this->db->where('id_data', $id);
			$this->db->update('kpapd', $data_kpad);   
		}else{
			$this->db->insert('kpapd', $data_kpad);
		}
		
		
	}

	public function add_datawtsse($id_data, $id){
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);
		$capaianwtsse = sprintf("%.2f", (intval($this->input->post('numerator-wtsse')) / intval($this->input->post('denumerator-wtsse'))*100));
		$data_wtsse = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => ($this->session->userdata("nip")),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $this->input->post('numerator-wtsse'),
			'denumerator' => $this->input->post('denumerator-wtsse'),
			'capaian' => $capaianwtsse,
			'analisis' => $this->input->post('analisis-wtsse'),
			'rtl' => $this->input->post('rtl-wtsse')
		];

		if (!empty($id)) {
			$checkData = $this->checkExistedData('wtsse', $id);

			if (empty($checkData)) {
				$this->db->insert('wtsse', $data_wtsse);
			} else {
				$this->db->where('id_data', $id);
				$this->db->update('wtsse', $data_wtsse);
			}
		} else {
			$this->db->insert('wtsse', $data_wtsse);
		}
		
		
		
	}

	public function add_datawtrj($id_data, $id){
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);
		$capaianwtrj = sprintf("%.2f", (intval($this->input->post('numerator-wtrj')) / intval($this->input->post('denumerator-wtrj'))*100));
		$data_wtrj = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => ($this->session->userdata("nip")),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $this->input->post('numerator-wtrj'),
			'denumerator' => $this->input->post('denumerator-wtrj'),
			'capaian' => $capaianwtrj,
			'analisis' => $this->input->post('analisis-wtrj'),
			'rtl' => $this->input->post('rtl-wtrj')
		];
		if(!empty($id))
		{
			$this->db->where('id_data', $id);
			$this->db->update('wtrj', $data_wtrj);   
		}else{
			$this->db->insert('wtrj', $data_wtrj);
		}
		
	}

	public function add_datapoe($id_data, $id){
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);
		$capaianpoe = sprintf("%.2f", (intval($this->input->post('numerator-poe')) / intval($this->input->post('denumerator-poe'))*100));
		$data_poe = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => ($this->session->userdata("nip")),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $this->input->post('numerator-poe'),
			'denumerator' => $this->input->post('denumerator-poe'),
			'capaian' => $capaianpoe,
			'analisis' => $this->input->post('analisis-poe'),
			'rtl' => $this->input->post('rtl-poe')
		];
		if(!empty($id))
		{
			$this->db->where('id_data', $id);
			$this->db->update('poe', $data_poe);   
		}else{
			$this->db->insert('poe', $data_poe);
		}
		
	}

	public function add_datakwv($id_data, $id){
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year =$this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);
		$capaiankwv = sprintf("%.2f", (intval($this->input->post('numerator-kwv')) / intval($this->input->post('denumerator-kwv'))*100));
		$data_kwv = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => ($this->session->userdata("nip")),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $this->input->post('numerator-kwv'),
			'denumerator' => $this->input->post('denumerator-kwv'),
			'capaian' => $capaiankwv,
			'analisis' => $this->input->post('analisis-kwv'),
			'rtl' => $this->input->post('rtl-kwv')
		];
		if(!empty($id))
		{
			$this->db->where('id_data', $id);
			$this->db->update('kwv', $data_kwv);   
		}else{
			$this->db->insert('kwv', $data_kwv);
		}
		
		
	}

	public function add_dataphkl($id_data, $id){
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);
		$capaianphkl = sprintf("%.2f", (intval($this->input->post('numerator-phkl')) / intval($this->input->post('denumerator-phkl'))*100));
		$data_phkl = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => ($this->session->userdata("nip")),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $this->input->post('numerator-phkl'),
			'denumerator' => $this->input->post('denumerator-phkl'),
			'capaian' => $capaianphkl,
			'analisis' => $this->input->post('analisis-phkl'),
			'rtl' => $this->input->post('rtl-phkl')
		];
		if(!empty($id))
		{
			$this->db->where('id_data', $id);
			$this->db->update('phkl', $data_phkl);   
		}else{
			$this->db->insert('phkl', $data_phkl);
		}
				
	}

	public function add_datakpf($id_data, $id){
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);
		$capaiankpfn_kpf = sprintf("%.2f", (intval($this->input->post('numerator-kpfn_kpf')) / intval($this->input->post('denumerator-kpfn_kpf'))*100));
		$data_kpfn_kpf = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => ($this->session->userdata("nip")),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $this->input->post('numerator-kpfn_kpf'),
			'denumerator' => $this->input->post('denumerator-kpfn_kpf'),
			'capaian' => $capaiankpfn_kpf,
			'analisis' => $this->input->post('analisis-kpfn_kpf'),
			'rtl' => $this->input->post('rtl-kpfn_kpf')
		];
		if(!empty($id))
		{
			$this->db->where('id_data', $id);
			$this->db->update('kpfn_kpf', $data_kpfn_kpf);   
		}else{
			$this->db->insert('kpfn_kpf', $data_kpfn_kpf);
		}
		
		
	}

	public function add_dataktcp($id_data, $id){
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year =$this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);
		$capaianktcp = sprintf("%.2f", (intval($this->input->post('numerator-ktcp')) / intval($this->input->post('denumerator-ktcp'))*100));
		$data_ktcp = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => ($this->session->userdata("nip")),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $this->input->post('numerator-ktcp'),
			'denumerator' => $this->input->post('denumerator-ktcp'),
			'capaian' => $capaianktcp,
			'analisis' => $this->input->post('analisis-ktcp'),
			'rtl' => $this->input->post('rtl-ktcp')
		];
		if(!empty($id))
		{
			$this->db->where('id_data', $id);
			$this->db->update('ktcp', $data_ktcp);   
		}else{
			$this->db->insert('ktcp', $data_ktcp);
		}
	}

	public function add_datakupr($id_data, $id){
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);
		$capaiankupr = sprintf("%.2f", (intval($this->input->post('numerator-kupr')) / intval($this->input->post('denumerator-kupr'))*100));
		$data_kupr = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => ($this->session->userdata("nip")),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $this->input->post('numerator-kupr'),
			'denumerator' => $this->input->post('denumerator-kupr'),
			'capaian' => $capaiankupr,
			'analisis' => $this->input->post('analisis-kupr'),
			'rtl' => $this->input->post('rtl-kupr')
		];
		if(!empty($id))
		{
			$this->db->where('id_data', $id);
			$this->db->update('kupr', $data_kupr);   
		}else{
			$this->db->insert('kupr', $data_kupr);
		}
		
		
	}

	public function add_datakwt($id_data, $id){
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);
		$capaiankwt = sprintf("%.2f", (intval($this->input->post('numerator-kwt')) / intval($this->input->post('denumerator-kwt'))*100));
		$data_kwt = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => ($this->session->userdata("nip")),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			'numerator' => $this->input->post('numerator-kwt'),
			'denumerator' => $this->input->post('denumerator-kwt'),
			'capaian' => $capaiankwt,
			'analisis' => $this->input->post('analisis-kwt'),
			'rtl' => $this->input->post('rtl-kwt')
		];
		if(!empty($id))
		{
			$this->db->where('id_data', $id);
			$this->db->update('kwt', $data_kwt);   
		}else{
			$this->db->insert('kwt', $data_kwt);
		}
		
		
	}

	public function add_datakpk($id_data, $id){
		date_default_timezone_set('Asia/Jakarta');
		$datestring = '%Y-%m-%d';
		$time = time();
		$year = $this->input->post('tahun');
		$now = mdate($datestring, $time);
		$yearnow = date($year, $time);
		//$capaiankpk = (intval($this->input->post('numerator-kpk')) / intval($this->input->post('denumerator-kpk'))*100);
		$data_kpk = [
			'id_data' => $id_data,
			'tanggal' => $now,
			'kode_rs' => ($this->session->userdata("nip")),
			'bulan' => $this->input->post('bulan', true),
			'tahun' => $yearnow,
			//'numerator' => $this->input->post('numerator-kpk'),
			//'denumerator' => $this->input->post('denumerator-kpk'),
			'capaian' => $this->input->post('capaian-kpk'),
			'analisis' => $this->input->post('analisis-kpk'),
			'rtl' => $this->input->post('rtl-kpk')
		];

		// if ()
		if (!empty($id)) {
			$this->db->where('id_data', $id);
			$this->db->update('kpk', $data_kpk);   
		} else {
			$this->db->insert('kpk', $data_kpk);
		}
		
		
	}

	public function simpanform(){
		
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
		$this->db->select('kpk.numerator AS num_kpk, kpk.denumerator AS denum_kpk, kpk.capaian AS capaian_kpk, kpk.analisis AS analisis_kpk,kpk.rtl AS rtl_kpk');
		$this->db->from('data_rekap');
		$this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_rs');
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
		$this->db->order_by('rekap_koders');
		$this->db->order_by('tanggal', 'desc');
		$this->db->where('data_rekap.kode_rs', $this->session->userdata("nip"));
		$this->db->where('data_rekap.terkirim', 'tidak');
			
    	return $this->db->get()->result_array();
	}

	public function checkExistedData($table, $id) {
		$this->db->query("SELECT * FROM " . $table . "WHERE id_data = " . $id);
	}
}

/* End of file models_oprec.php */
/* Location: ./application/models/models_oprec.php */