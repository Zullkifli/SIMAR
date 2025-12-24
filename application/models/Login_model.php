<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');
class login_model extends CI_MODEL {
	public function login($user)
	{
		$dbindikator = $this -> load -> database('dbindikator', TRUE);
		return $dbindikator -> query("SELECT * from user WHERE nip='" . $user . "' and aktif = 'ya' and (jenis ='rs' or admin='ya' or jenis = 'dinkes prov' or jenis='dinkes kab') order by id desc")->result_array();
	}
}
