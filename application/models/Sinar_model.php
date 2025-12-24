<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sinar_model extends CI_Model {

    public function rekap_capaian($kode_rs, $tahun, $bulan){
        //$dbyankes = $this->load->database('simar',true);

        $sql = "SELECT
        dr.kode_rs AS kode_rs,
        dr.tahun AS tahun,
        dr.bulan AS bulan,
        drs.NAMA_RS AS nama_rs,
        drs.NAMA_PROPINSI AS nama_prop,
        drs.KABUPATEN AS nama_kabkota,
        ( SELECT capaian FROM kkt WHERE kode_rs = dr.kode_rs AND bulan = dr.bulan AND tahun = dr.tahun ) AS ind_1,
        ( SELECT capaian FROM kpapd WHERE kode_rs = dr.kode_rs AND bulan = dr.bulan AND tahun = dr.tahun ) AS ind_2,
        ( SELECT capaian FROM kip WHERE kode_rs = dr.kode_rs AND bulan = dr.bulan AND tahun = dr.tahun ) AS ind_3,
        ( SELECT capaian FROM wtsse WHERE kode_rs = dr.kode_rs AND bulan = dr.bulan AND tahun = dr.tahun ) AS ind_4,
        ( SELECT capaian FROM wtrj WHERE kode_rs = dr.kode_rs AND bulan = dr.bulan AND tahun = dr.tahun ) AS ind_5,
        ( SELECT capaian FROM poe WHERE kode_rs = dr.kode_rs AND bulan = dr.bulan AND tahun = dr.tahun ) AS ind_6,
        ( SELECT capaian FROM kwv WHERE kode_rs = dr.kode_rs AND bulan = dr.bulan AND tahun = dr.tahun ) AS ind_7,
        ( SELECT capaian FROM phkl WHERE kode_rs = dr.kode_rs AND bulan = dr.bulan AND tahun = dr.tahun ) AS ind_8,
        ( SELECT capaian FROM kpfn_kpf WHERE kode_rs = dr.kode_rs AND bulan = dr.bulan AND tahun = dr.tahun ) AS ind_9,
        ( SELECT capaian FROM ktcp WHERE kode_rs = dr.kode_rs AND bulan = dr.bulan AND tahun = dr.tahun ) AS ind_10,
        ( SELECT capaian FROM kupr WHERE kode_rs = dr.kode_rs AND bulan = dr.bulan AND tahun = dr.tahun ) AS ind_11,
        ( SELECT capaian FROM kwt WHERE kode_rs = dr.kode_rs AND bulan = dr.bulan AND tahun = dr.tahun ) AS ind_12,
        ( SELECT capaian FROM kpk WHERE kode_rs = dr.kode_rs AND bulan = dr.bulan AND tahun = dr.tahun ) AS ind_13 
    FROM
        data_rekap dr
        JOIN data_rs drs ON drs.KODE_RS = dr.kode_RS 
    WHERE
        dr.kode_rs = '$kode_rs' 
        AND dr.tahun = '$tahun'  
        AND dr.bulan = $bulan ";
   
          //echo $sql; exit();
   
          $query=$this->db->query($sql);
          $row=$query->num_rows();
          if($row==0)
          {
            return array(array(
               "status"  =>  "201",
               "message" =>  "Data tidak tersedia",
               "nama_rs" => "Not Found"
            ));          } else {
            return $query->result();
          }
    }


    
}
