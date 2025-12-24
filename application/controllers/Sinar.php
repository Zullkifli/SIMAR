<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Sinar extends CI_Controller {

	public function __construct() {
		parent::__construct();
        $this->load->model('Sinar_model');

	}
    
    function getRequestHeaders() {
        $headers = array();
        foreach($_SERVER as $key => $value) {
            if (substr($key, 0, 5) <> 'HTTP_') {
                continue;
            }
            $header = str_replace(' ', '-', str_replace('_', ' ', strtolower(substr($key, 5))));
            $headers[$header] = $value;
        }
        return $headers;
    }
    
    public function index()
	{
        
		//$headers = apache_request_headers();
        $headers = $this->getRequestHeaders();
      //  var_dump("a");
        $kode_rs = $headers['kode-rs'];
        $tahun = $headers['tahun'];
        $bulan = $headers['bulan'];
        $token = $headers['token'];

        $method = $this->input->method(TRUE);
        $pass = 'f034d13c29e1935c9f83a8cdc9863c94dffad837e640cc28b8e5c1875cd768c8';
        //var_dump($headers);
        
        if( $token == $pass){
            $posts = $this->Sinar_model->rekap_capaian($kode_rs, $tahun, $bulan);
           // var_dump($kode_rs);
         }else{
          $this->set_output(json_encode(
              array('success'   => false,
                    'message'   => 'Method atau token salah. Silakan menghubungi Admin')
          ));
        } 
        $response['data_capaian_inm'] = $posts;
        header('Content-Type: application/json');
        echo json_encode($response,TRUE); 
	//echo $response;
	//var_dump($posts);
		

	}
   

     public function index22(){
        // $headers = apache_request_headers();
        // $kode_rs = $headers['kode_rs'];
        // $tahun = $headers['tahun'];
        // $bulan = $headers['bulan'];
        // $token = $headers['token'];

        $kode_rs ='1114011';
        $tahun = 2021;
        $bulan = 12;
        $token = 'f034d13c29e1935c9f83a8cdc9863c94dffad837e640cc28b8e5c1875cd768c8';

        $method = $this->input->method(TRUE);
        $pass = 'f034d13c29e1935c9f83a8cdc9863c94dffad837e640cc28b8e5c1875cd768c8';
        if($method == "POST" && $token == $pass){
            $posts = $this->Sinar_model->rekap_capaian($kode_rs, $tahun, $bulan);
        }else{
          $this->set_output(json_encode(
              array('success'   => false,
                    'message'   => 'Method atau token salah. Silakan menghubungi Admin')
          ));
        }
        $response['data_capaian_inm'] = $posts;
        header('Content-Type: application/json');
        echo json_encode($response,TRUE);  

    }

}
