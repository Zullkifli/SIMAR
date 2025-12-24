<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Model_grafik_user extends CI_Model
{

    public function __construct()
    {
        parent::__construct();
    }
    public function get_bulan()
    {
        return $this->db->get('bulan')->result_array();
    }
    public function getAllDataRekap($tahun, $keyword)
    {
        if ($keyword) {
            $this->db->like('data_rekap.kode_rs', $keyword);
            $this->db->or_like('data_rs.NAMA_RS', $keyword);
            $this->db->or_like('data_rs.NAMA_PROPINSI', $keyword);
            $this->db->or_like('data_rs.KABUPATEN', $keyword);
        } else {
            $keyword = null;
        }
        if (is_null($tahun)) {
            /**$this->db->like('nama', $keyword);
			$this->db->or_like('npm', $keyword);
			$this->db->or_like('token', $keyword);
			$this->db->or_like('kelas', $keyword);*/
            $tahun = '2021';
        } else {
            $this->db->like('data_rekap.tahun', $tahun);
        }
        $this->db->select('data_rekap.kode_rs AS rekap_koders, data_rekap.tahun AS rekap_tahun, data_rs.NAMA_RS AS data_NAMARS, data_rs.ALAMAT AS data_ALAMATRS, data_rs.KABUPATEN AS data_KABUPATENRS, data_rs.NAMA_PROPINSI AS data_propinsi, data_rs.KELAS AS data_kelas, data_rs.JENIS AS data_jenis, data_rs.PENYELENGGARA AS data_penyelenggara, data_rs.TELEPON AS data_telepon');
        $this->db->from('data_rekap');
        $this->db->join('data_rs', 'data_rs.KODE_RS = data_rekap.kode_RS');
        $this->db->where('data_rekap.tahun', $tahun);
        $this->db->where('data_rekap.terkirim', 'ya');
        $this->db->group_by('data_rekap.kode_rs');

        //$this->db->where('data_rekap.bulan', $bulan);

        return $this->db->get()->result_array();
    }
    public function getProvinsi()
    {
        return $this->db->query("SELECT NAMA_PROPINSI FROM data_rs WHERE kode_rs = " . $this->session->userdata('nip') . " ")->result_array();
    }
    public function getLaporanRs($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $filter = "AND tahun = 2021 AND kode_rs = " . $this->session->userdata('nip') . "";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $filter = "AND tahun = '" . $tahun . "' AND kode_rs = " . $this->session->userdata('nip') . "";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND tahun = '" . $tahun . "' AND kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT count(a.kode_rs) as jumlah FROM 
                                (SELECT kode_rs FROM data_rekap WHERE terkirim = 'ya' " . $filter . " GROUP BY kode_rs ) a")->result_array();
    }
    public function getLaporanTerkirim($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $filter = "AND tahun = 2021 AND kode_rs = " . $this->session->userdata('nip') . "";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $filter = "AND tahun = '" . $tahun . "' AND kode_rs = " . $this->session->userdata('nip') . "";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND tahun = '" . $tahun . "' AND kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT COUNT(terkirim) as laporan FROM 
                                 data_rekap where terkirim = 'ya' " . $filter . "")->result_array();
    }

    public function getDataJanuari($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $prov = substr($this->session->userdata('nip'), 0, 2);

            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
                (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_jan,
                (sum(b.numerator) / sum(b.denumerator))*100 AS kip_jan,
                (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_jan,
                (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_jan,
                (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_jan,
                (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_jan,
                (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_jan,
                (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_jan,
                (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_jan,
                (sum(j.numerator) / sum(j.denumerator))*100 AS poe_jan,
                (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_jan,
                (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_jan,
                avg(m.capaian) AS kpk_jan 
            FROM data_rekap
                LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
                LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
                LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
                LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
                LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
                LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
                LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
                LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
                LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
                LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
                LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
                LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
                LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
                WHERE data_rekap.bulan = 1 AND data_rekap.terkirim = 'ya' " . $filter . "")->result_array();


        /**return $this->db->query("SELECT ifnull(sum(a.numerator) / sum(a.denumerator),0)*100 as jan,
    					ifnull(sum(b.numerator) / sum(b.denumerator),0)*100 as feb,
    					ifnull(sum(c.numerator) / sum(c.denumerator),0)*100 as mar,
    					ifnull(sum(d.numerator) / sum(d.denumerator),0)*100 as apr,
    					ifnull(sum(e.numerator) / sum(e.denumerator),0)*100 as mei,
    					ifnull(sum(f.numerator) / sum(f.denumerator),0)*100 as jun,
    					ifnull(sum(g.numerator) / sum(g.denumerator),0)*100 as jul,
    					ifnull(sum(h.numerator) / sum(h.denumerator),0)*100 as ags,
    					ifnull(sum(i.numerator) / sum(i.denumerator),0)*100 as sep,
    					ifnull(sum(j.numerator) / sum(j.denumerator),0)*100 as okt,
    					ifnull(sum(k.numerator) / sum(k.denumerator),0)*100 as nov,
    					ifnull(sum(l.numerator) / sum(l.denumerator),0)*100 as des
						FROM (SELECT * FROM kkt WHERE bulan = 1 ".$filter.") a, 
						(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 2 ".$filter.") b,
						(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 3 ".$filter.") c,
						(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 4  ".$filter.") d,
						(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 5  ".$filter.") e,
						(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 6  ".$filter.") f,
						(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 7  ".$filter.") g, 
						(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 8  ".$filter.") h,
						(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 9  ".$filter.") i,
						(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 10  ".$filter.") j,
						(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 11  ".$filter.") k,
						(SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 12  ".$filter.") l")->result_array();**/
    }

    public function getDataFeb($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $prov = substr($this->session->userdata('nip'), 0, 2);

            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
                (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_feb,
                (sum(b.numerator) / sum(b.denumerator))*100 AS kip_feb,
                (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_feb,
                (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_feb,
                (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_feb,
                (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_feb,
                (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_feb,
                (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_feb,
                (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_feb,
                (sum(j.numerator) / sum(j.denumerator))*100 AS poe_feb,
                (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_feb,
                (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_feb,
                avg(m.capaian) AS kpk_feb 
            FROM data_rekap
                LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
                LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
                LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
                LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
                LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
                LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
                LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
                LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
                LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
                LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
                LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
                LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
                LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
                WHERE data_rekap.bulan = 2 AND data_rekap.terkirim = 'ya' " . $filter . "")->result_array();
    }
    public function getDataMaret($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $prov = substr($this->session->userdata('nip'), 0, 2);

            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
                (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_mar,
                (sum(b.numerator) / sum(b.denumerator))*100 AS kip_mar,
                (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_mar,
                (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_mar,
                (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_mar,
                (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_mar,
                (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_mar,
                (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_mar,
                (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_mar,
                (sum(j.numerator) / sum(j.denumerator))*100 AS poe_mar,
                (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_mar,
                (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_mar,
                avg(m.capaian) AS kpk_mar 
            FROM data_rekap
                LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
                LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
                LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
                LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
                LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
                LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
                LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
                LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
                LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
                LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
                LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
                LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
                LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
                WHERE data_rekap.bulan = 3 AND data_rekap.terkirim = 'ya' " . $filter . "")->result_array();
    }
    public function getDataApr($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $prov = substr($this->session->userdata('nip'), 0, 2);

            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '%" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_apr,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_apr,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_apr,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_apr,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_apr,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_apr,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_apr,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_apr,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_apr,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_apr,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_apr,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_apr,
    avg(m.capaian) AS kpk_apr 
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 4  AND data_rekap.terkirim = 'ya' " . $filter . "")->result_array();
    }
    public function getDataMei($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $prov = substr($this->session->userdata('nip'), 0, 2);

            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_mei,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_mei,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_mei,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_mei,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_mei,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_mei,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_mei,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_mei,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_mei,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_mei,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_mei,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_mei,
    avg(m.capaian) AS kpk_mei 
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 5  AND data_rekap.terkirim = 'ya' " . $filter . "")->result_array();
    }
    public function getDataJun($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $prov = substr($this->session->userdata('nip'), 0, 2);

            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_jun,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_jun,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_jun,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_jun,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_jun,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_jun,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_jun,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_jun,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_jun,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_jun,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_jun,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_jun,
     avg(m.capaian) AS kpk_jun 
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 6  AND data_rekap.terkirim = 'ya' " . $filter . "")->result_array();
    }
    public function getDataJul($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $prov = substr($this->session->userdata('nip'), 0, 2);

            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_jul,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_jul,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_jul,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_jul,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_jul,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_jul,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_jul,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_jul,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_jul,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_jul,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_jul,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_jul,
    avg(m.capaian) AS kpk_jul 
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 7  AND data_rekap.terkirim = 'ya' " . $filter . "")->result_array();
    }
    public function getDataAgs($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $prov = substr($this->session->userdata('nip'), 0, 2);

            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_ags,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_ags,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_ags,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_ags,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_ags,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_ags,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_ags,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_ags,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_ags,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_ags,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_ags,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_ags,
    avg(m.capaian) AS kpk_ags 
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 8 AND data_rekap.terkirim = 'ya'  " . $filter . "")->result_array();
    }
    public function getDataSep($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $prov = substr($this->session->userdata('nip'), 0, 2);

            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_sep,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_sep,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_sep,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_sep,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_sep,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_sep,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_sep,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_sep,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_sep,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_sep,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_sep,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_sep,
    avg(m.capaian) AS kpk_sep
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 9 AND data_rekap.terkirim = 'ya'  " . $filter . "")->result_array();
    }
    public function getDataOkt($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }

        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_okt,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_okt,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_okt,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_okt,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_okt,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_okt,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_okt,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_okt,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_okt,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_okt,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_okt,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_okt,
    avg(m.capaian) AS kpk_okt 
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 10 AND data_rekap.terkirim = 'ya'  " . $filter . "")->result_array();
    }
    public function getDataNov($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_nov,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_nov,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_nov,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_nov,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_nov,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_nov,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_nov,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_nov,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_nov,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_nov,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_nov,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_nov,
    avg(m.capaian) AS kpk_nov
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 11 AND data_rekap.terkirim = 'ya'  " . $filter . "")->result_array();
    }
    public function getDataDes($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '%" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_des,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_des,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_des,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_des,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_des,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_des,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_des,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_des,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_des,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_des,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_des,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_des,
    avg(m.capaian) AS kpk_des
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 12 AND data_rekap.terkirim = 'ya'  " . $filter . "")->result_array();
    }
    //DATA USER	
    public function getDataJanuariUser($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $filter = "AND data_rekap.tahun = '" . $tahun . "'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_jan_user,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_jan_user,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_jan_user,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_jan_user,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_jan_user,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_jan_user,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_jan_user,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_jan_user,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_jan_user,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_jan_user,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_jan_user,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_jan_user,
    avg(m.capaian) AS kpk_jan_user 
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 1 AND data_rekap.kode_rs =" . $this->session->userdata('nip') . "  AND data_rekap.terkirim = 'ya' " . $filter . "")->result_array();


        /**return $this->db->query("SELECT ifnull(sum(a.numerator) / sum(a.denumerator),0)*100 as jan,
                        ifnull(sum(b.numerator) / sum(b.denumerator),0)*100 as feb,
                        ifnull(sum(c.numerator) / sum(c.denumerator),0)*100 as mar,
                        ifnull(sum(d.numerator) / sum(d.denumerator),0)*100 as apr,
                        ifnull(sum(e.numerator) / sum(e.denumerator),0)*100 as mei,
                        ifnull(sum(f.numerator) / sum(f.denumerator),0)*100 as jun,
                        ifnull(sum(g.numerator) / sum(g.denumerator),0)*100 as jul,
                        ifnull(sum(h.numerator) / sum(h.denumerator),0)*100 as ags,
                        ifnull(sum(i.numerator) / sum(i.denumerator),0)*100 as sep,
                        ifnull(sum(j.numerator) / sum(j.denumerator),0)*100 as okt,
                        ifnull(sum(k.numerator) / sum(k.denumerator),0)*100 as nov,
                        ifnull(sum(l.numerator) / sum(l.denumerator),0)*100 as des
                        FROM (SELECT * FROM kkt WHERE bulan = 1 ".$filter.") a, 
                        (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 2 ".$filter.") b,
                        (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 3 ".$filter.") c,
                        (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 4  ".$filter.") d,
                        (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 5  ".$filter.") e,
                        (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 6  ".$filter.") f,
                        (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 7  ".$filter.") g, 
                        (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 8  ".$filter.") h,
                        (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 9  ".$filter.") i,
                        (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 10  ".$filter.") j,
                        (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 11  ".$filter.") k,
                        (SELECT kode_rs, numerator, denumerator FROM kkt WHERE bulan = 12  ".$filter.") l")->result_array();**/
    }
    public function getDataFerbruariUser($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $filter = "AND data_rekap.tahun = '" . $tahun . "'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_feb_user,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_feb_user,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_feb_user,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_feb_user,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_feb_user,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_feb_user,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_feb_user,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_feb_user,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_feb_user,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_feb_user,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_feb_user,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_feb_user,
    avg(m.capaian) AS kpk_feb_user 
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 2 AND data_rekap.kode_rs =" . $this->session->userdata('nip') . "  AND data_rekap.terkirim = 'ya'  " . $filter . "")->result_array();
    }
    public function getDataMaretUser($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 ";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $filter = "AND data_rekap.tahun = '" . $tahun . "'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_mar_user,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_mar_user,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_mar_user,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_mar_user,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_mar_user,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_mar_user,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_mar_user,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_mar_user,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_mar_user,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_mar_user,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_mar_user,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_mar_user,
    avg(m.capaian) AS kpk_mar_user
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 3 AND data_rekap.kode_rs =" . $this->session->userdata('nip') . " AND data_rekap.terkirim = 'ya'  " . $filter . "")->result_array();
    }
    public function getDataAprUser($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 ";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $filter = "AND data_rekap.tahun = '" . $tahun . "'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_apr_user,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_apr_user,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_apr_user,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_apr_user,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_apr_user,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_apr_user,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_apr_user,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_apr_user,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_apr_user,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_apr_user,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_apr_user,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_apr_user,
    avg(m.capaian) AS kpk_apr_user 
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 4 AND data_rekap.kode_rs =" . $this->session->userdata('nip') . " AND data_rekap.terkirim = 'ya'  " . $filter . "")->result_array();
    }
    public function getDataMeiUser($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = " AND data_rekap.tahun = 2021 ";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $filter = " AND data_rekap.tahun = '" . $tahun . "'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = " AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = " AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_mei_user,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_mei_user,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_mei_user,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_mei_user,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_mei_user,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_mei_user,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_mei_user,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_mei_user,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_mei_user,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_mei_user,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_mei_user,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_mei_user,
    avg(m.capaian) AS kpk_mei_user 
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 5 AND data_rekap.kode_rs =" . $this->session->userdata('nip') . " AND data_rekap.terkirim = 'ya' " . $filter . "")->result_array();
    }
    public function getDataJunUser($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 ";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $filter = "AND data_rekap.tahun = '" . $tahun . "'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_jun_user,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_jun_user,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_jun_user,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_jun_user,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_jun_user,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_jun_user,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_jun_user,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_jun_user,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_jun_user,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_jun_user,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_jun_user,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_jun_user,
     avg(m.capaian) AS kpk_jun_user 
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 6 AND data_rekap.kode_rs =" . $this->session->userdata('nip') . " AND data_rekap.terkirim = 'ya'  " . $filter . "")->result_array();
    }
    public function getDataJulUser($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $filter = "AND data_rekap.tahun = '" . $tahun . "'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_jul_user,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_jul_user,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_jul_user,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_jul_user,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_jul_user,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_jul_user,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_jul_user,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_jul_user,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_jul_user,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_jul_user,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_jul_user,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_jul_user,
    avg(m.capaian) AS kpk_jul_user 
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 7 AND data_rekap.kode_rs =" . $this->session->userdata('nip') . " AND data_rekap.terkirim = 'ya'  " . $filter . "")->result_array();
    }
    public function getDataAgsUser($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 ";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $filter = "AND data_rekap.tahun = '" . $tahun . "'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_ags_user,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_ags_user,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_ags_user,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_ags_user,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_ags_user,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_ags_user,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_ags_user,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_ags_user,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_ags_user,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_ags_user,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_ags_user,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_ags_user,
    avg(m.capaian) AS kpk_ags_user 
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 8 AND data_rekap.kode_rs =" . $this->session->userdata('nip') . "  AND data_rekap.terkirim = 'ya' " . $filter . "")->result_array();
    }
    public function getDataSepUser($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 ";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $filter = "AND data_rekap.tahun = '" . $tahun . "'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_sep_user,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_sep_user,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_sep_user,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_sep_user,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_sep_user,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_sep_user,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_sep_user,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_sep_user,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_sep_user,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_sep_user,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_sep_user,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_sep_user,
    avg(m.capaian) AS kpk_sep_user
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 9 AND data_rekap.kode_rs =" . $this->session->userdata('nip') . " AND data_rekap.terkirim = 'ya'  " . $filter . "")->result_array();
    }
    public function getDataOktUser($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "'";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $filter = "AND data_rekap.tahun = '" . $tahun . "'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }


        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_okt_user,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_okt_user,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_okt_user,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_okt_user,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_okt_user,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_okt_user,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_okt_user,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_okt_user,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_okt_user,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_okt_user,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_okt_user,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_okt_user,
    avg(m.capaian) AS kpk_okt_user 
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 10 AND data_rekap.kode_rs =" . $this->session->userdata('nip') . " AND data_rekap.terkirim = 'ya'  " . $filter . "")->result_array();
    }
    public function getDataNovUser($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021 ";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $filter = "AND data_rekap.tahun = '" . $tahun . "'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_nov_user,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_nov_user,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_nov_user,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_nov_user,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_nov_user,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_nov_user,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_nov_user,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_nov_user,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_nov_user,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_nov_user,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_nov_user,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_nov_user,
    avg(m.capaian) AS kpk_nov_user
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 11 AND data_rekap.kode_rs =" . $this->session->userdata('nip') . " AND data_rekap.terkirim = 'ya'  " . $filter . "")->result_array();
    }
    public function getDataDesUser($tahun, $provinsi)
    {
        if (empty($tahun) and empty($provinsi)) {
            $prov = substr($this->session->userdata('nip'), 0, 2);
            $filter = "AND data_rekap.tahun = 2021";
        } elseif (!empty($tahun) and empty($provinsi)) {
            # code...
            $filter = "AND data_rekap.tahun = '" . $tahun . "'";
        } elseif (!empty($provinsi) and empty($tahun)) {
            # code...
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.kode_rs like '" . $prov . "%'";
        } elseif (!empty($provinsi) and !empty($tahun)) {
            $prov = substr($provinsi, 0, 2);
            $filter = "AND data_rekap.tahun = '" . $tahun . "' AND data_rekap.kode_rs like '%" . $prov . "%'";
        }
        return $this->db->query("SELECT
    (sum(a.numerator) / sum(a.denumerator))*100 AS kkt_des_user,
    (sum(b.numerator) / sum(b.denumerator))*100 AS kip_des_user,
    (sum(c.numerator) / sum(c.denumerator))*100 AS kpapd_des_user,
    (sum(d.numerator) / sum(d.denumerator))*100 AS kpfn_kpf_des_user,
    (sum(e.numerator) / sum(e.denumerator))*100 AS ktcp_des_user,
    (sum(f.numerator) / sum(f.denumerator))*100 AS kupr_des_user,
    (sum(g.numerator) / sum(g.denumerator))*100 AS kwt_des_user,
    (sum(h.numerator) / sum(h.denumerator))*100 AS kwv_des_user,
    (sum(i.numerator) / sum(i.denumerator))*100 AS phkl_des_user,
    (sum(j.numerator) / sum(j.denumerator))*100 AS poe_des_user,
    (sum(k.numerator) / sum(k.denumerator))*100 AS wtrj_des_user,
    (sum(l.numerator) / sum(l.denumerator))*100 AS wtsse_des_user,
    avg(m.capaian) AS kpk_des_user
FROM data_rekap
    LEFT JOIN kkt AS a ON a.id_data = data_rekap.id_data
    LEFT JOIN kip AS b ON b.id_data = data_rekap.id_data
    LEFT JOIN kpapd AS c ON c.id_data = data_rekap.id_data  
    LEFT JOIN kpfn_kpf AS d ON d.id_data = data_rekap.id_data
    LEFT JOIN ktcp AS e ON e.id_data = data_rekap.id_data
    LEFT JOIN kupr AS f ON f.id_data = data_rekap.id_data
    LEFT JOIN kwt AS g ON g.id_data = data_rekap.id_data
    LEFT JOIN kwv AS h ON h.id_data = data_rekap.id_data
    LEFT JOIN phkl AS i ON i.id_data = data_rekap.id_data
    LEFT JOIN poe AS j ON j.id_data = data_rekap.id_data
    LEFT JOIN wtrj AS k ON k.id_data = data_rekap.id_data
    LEFT JOIN wtsse AS l ON l.id_data = data_rekap.id_data
    LEFT JOIN kpk AS m ON m.id_data = data_rekap.id_data
    WHERE data_rekap.bulan = 12 AND data_rekap.kode_rs =" . $this->session->userdata('nip') . " AND data_rekap.terkirim = 'ya'  " . $filter . "")->result_array();
    }
}

/* End of file models_oprec.php */
/* Location: ./application/models/models_oprec.php */