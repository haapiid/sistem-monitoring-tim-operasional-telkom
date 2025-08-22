<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produktivitas_model extends CI_Model {

    public function getDailyReport($tanggal, $sektor) {
        $this->db->select("
            t.nik_teknisi, 
            t.nama_teknisi, 
            COALESCE(j.status, 'M') AS status_jadwal,
            SUM(CASE WHEN jo.jenis = 'reg' THEN jo.point ELSE 0 END) AS reg,
            SUM(CASE WHEN jo.jenis = 'sqm' THEN jo.point ELSE 0 END) AS sqm,
            SUM(CASE WHEN jo.jenis = 'us' THEN jo.point ELSE 0 END) AS us,
            SUM(CASE WHEN jo.jenis = 'infra' THEN jo.point ELSE 0 END) AS infra,
            SUM(CASE WHEN jo.jenis = 'pred' THEN jo.point ELSE 0 END) AS pred,
            SUM(CASE WHEN jo.jenis = 'benjar' THEN jo.point ELSE 0 END) AS benjar,
            SUM(jo.point) AS total_prod
        ");
        $this->db->from("teknisi t");
        $this->db->join("tb_jadwal j", "t.nik_teknisi = j.nik_teknisi AND j.tgl = '$tanggal'", "left");
        $this->db->join("tb_order o", "t.nik_teknisi = o.nik_teknisi AND o.closed_date = j.tgl", "left");
        $this->db->join("jenis_order jo", "o.jenis_order = jo.id", "left");
        $this->db->where("t.sektor", "(SELECT id FROM sektor WHERE sektor = '$sektor')", false);
        $this->db->group_by(["t.nik_teknisi", "t.nama_teknisi", "j.status"]);
        $this->db->order_by("total_prod", "DESC");

        return $this->db->get()->result_array();
    }

    public function getMonthlyReport($bulan, $tahun) {
        $this->db->select("
            s.sektor,
            AVG(CASE WHEN x.day = 1 THEN x.total_point ELSE NULL END) AS '01',
            AVG(CASE WHEN x.day = 2 THEN x.total_point ELSE NULL END) AS '02',
            AVG(CASE WHEN x.day = 3 THEN x.total_point ELSE NULL END) AS '03',
            AVG(CASE WHEN x.day = 4 THEN x.total_point ELSE NULL END) AS '04',
            AVG(CASE WHEN x.day = 5 THEN x.total_point ELSE NULL END) AS '05',
            AVG(CASE WHEN x.day = 6 THEN x.total_point ELSE NULL END) AS '06',
            AVG(CASE WHEN x.day = 7 THEN x.total_point ELSE NULL END) AS '07',
            AVG(CASE WHEN x.day = 8 THEN x.total_point ELSE NULL END) AS '08',
            AVG(CASE WHEN x.day = 9 THEN x.total_point ELSE NULL END) AS '09',
            AVG(CASE WHEN x.day = 10 THEN x.total_point ELSE NULL END) AS '10',
            AVG(CASE WHEN x.day = 11 THEN x.total_point ELSE NULL END) AS '11',
            AVG(CASE WHEN x.day = 12 THEN x.total_point ELSE NULL END) AS '12',
            AVG(CASE WHEN x.day = 13 THEN x.total_point ELSE NULL END) AS '13',
            AVG(CASE WHEN x.day = 14 THEN x.total_point ELSE NULL END) AS '14',
            AVG(CASE WHEN x.day = 15 THEN x.total_point ELSE NULL END) AS '15',
            AVG(CASE WHEN x.day = 16 THEN x.total_point ELSE NULL END) AS '16',
            AVG(CASE WHEN x.day = 17 THEN x.total_point ELSE NULL END) AS '17',
            AVG(CASE WHEN x.day = 18 THEN x.total_point ELSE NULL END) AS '18',
            AVG(CASE WHEN x.day = 19 THEN x.total_point ELSE NULL END) AS '19',
            AVG(CASE WHEN x.day = 20 THEN x.total_point ELSE NULL END) AS '20',
            AVG(CASE WHEN x.day = 21 THEN x.total_point ELSE NULL END) AS '21',
            AVG(CASE WHEN x.day = 22 THEN x.total_point ELSE NULL END) AS '22',
            AVG(CASE WHEN x.day = 23 THEN x.total_point ELSE NULL END) AS '23',
            AVG(CASE WHEN x.day = 24 THEN x.total_point ELSE NULL END) AS '24',
            AVG(CASE WHEN x.day = 25 THEN x.total_point ELSE NULL END) AS '25',
            AVG(CASE WHEN x.day = 26 THEN x.total_point ELSE NULL END) AS '26',
            AVG(CASE WHEN x.day = 27 THEN x.total_point ELSE NULL END) AS '27',
            AVG(CASE WHEN x.day = 28 THEN x.total_point ELSE NULL END) AS '28',
            AVG(CASE WHEN x.day = 29 THEN x.total_point ELSE NULL END) AS '29',
            AVG(CASE WHEN x.day = 30 THEN x.total_point ELSE NULL END) AS '30',
            AVG(CASE WHEN x.day = 31 THEN x.total_point ELSE NULL END) AS '31'
        ");
        $this->db->from("sektor s");
        $this->db->join("teknisi t", "s.id = t.sektor", "left");
        $this->db->join("(SELECT 
            o.nik_teknisi, 
            DAY(o.closed_date) AS day, 
            SUM(jo.point) AS total_point 
            FROM tb_order o 
            JOIN jenis_order jo ON o.jenis_order = jo.id 
            WHERE MONTH(o.closed_date) = $bulan 
            AND YEAR(o.closed_date) = $tahun 
            GROUP BY o.nik_teknisi, DATE(o.closed_date)
        ) x", "t.nik_teknisi = x.nik_teknisi", "left");
        $this->db->group_by("s.sektor");
        $this->db->order_by("s.sektor", "ASC");

        return $this->db->get()->result_array();
    }
}
?>
