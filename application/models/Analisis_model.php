<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Analisis_model extends CI_Model
{
    // Total Orders
    public function getTotalOrders()
    {
        return $this->db->count_all('tb_order'); // Ganti 'orders' dengan nama tabel yang sesuai
    }

    // Total Segment Closing
    public function getTotalClosing()
    {
        return $this->db->count_all('seq_close'); // Ganti sesuai tabel
    }

    // Total Teknisi
    public function getTotalTeknisi()
    {
        return $this->db->count_all('teknisi'); // Ganti sesuai tabel
    }

    // Total Jadwal
    public function getTotalJadwal()
    {
        return $this->db->count_all('tb_jadwal'); // Ganti sesuai tabel
    }

    // Total Sektor
    public function getTotalSektor()
    {
        return $this->db->count_all('sektor'); // Ganti sesuai tabel
    }
    // Total User
    public function getTotalUser()
    {
        return $this->db->count_all('user'); // Ganti sesuai tabel
    }
    public function getOrdersPerMonth()
    {
        $query = $this->db->query("
        SELECT DATE_FORMAT(closed_date, '%b') AS bulan, COUNT(*) AS total 
        FROM tb_order 
        WHERE closed_date IS NOT NULL
        GROUP BY YEAR(closed_date), MONTH(closed_date) 
        ORDER BY YEAR(closed_date) ASC, MONTH(closed_date) ASC
    ");

        $months = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
        $result = array_fill_keys($months, 0);

        foreach ($query->result() as $row) {
            $result[$row->bulan] = (int) $row->total;
        }

        return $result;
    }
    public function getOrdersPerSektorPerMonth()
    {
        // Query untuk mengambil total order per sektor per bulan
        $query = $this->db->query(
            "
            SELECT 
            s.sektor AS sektor, 
            DATE_FORMAT(o.reported_date, '%b') AS bulan, 
            COUNT(*) AS total 
        FROM tb_order o 
        JOIN sektor s ON o.sektor = s.id 
        WHERE o.reported_date IS NOT NULL
        GROUP BY s.sektor, MONTH(o.reported_date) 
        ORDER BY s.sektor ASC, MONTH(o.reported_date) ASC
        "
        );

        // Daftar bulan yang diharapkan (sesuai format '%b' menghasilkan 'Jan', 'Feb', dst.)
        $months = ["Jan", "Feb", "Mar", "Apr", "Mei", "Jun", "Jul", "Agu", "Sep", "Okt", "Nov", "Des"];
        // Daftar sektor yang diharapkan (sesuaikan dengan data Anda)
        $sektors = ["TEGAL", "BREBES", "SLAWI", "BATANG", "PEMALANG", "PEKALONGAN1", "PEKALONGAN2", "WILSUS"];

        // Inisialisasi array dua dimensi: key pertama adalah bulan, key kedua adalah sektor
        $result = [];
        foreach ($months as $month) {
            foreach ($sektors as $s) {
                $result[$month][$s] = 0;
            }
        }

        // Isi array dengan data hasil query
        foreach ($query->result() as $row) {
            // Pastikan $row->bulan sesuai dengan format yang ada di $months, misalnya "Jan", "Feb", dst.
            // Jika nama bulan berbeda, lakukan penyesuaian atau mapping.
            $result[$row->bulan][$row->sektor] = (int) $row->total;
        }

        return $result;
    }
    public function get_closed_orders_per_month()
    {
        $query = $this->db->query("
            SELECT 
                DATE_FORMAT(closed_date, '%b') AS bulan,
                sektor,
                COUNT(*) AS total_closed
            FROM tb_order
            WHERE no_ticket != '-'  -- Order dianggap closed jika no_ticket bukan '-'
            GROUP BY bulan, sektor
            ORDER BY STR_TO_DATE(bulan, '%b')
        ");

        $result = $query->result_array();

        $sektorPerbulan = [];
        foreach ($result as $row) {
            $bulan = $row['bulan'];
            $sektor = $row['sektor'];
            $totalClosed = $row['total_closed'];

            // Struktur array untuk data sektor per bulan
            if (!isset($sektorPerbulan[$bulan])) {
                $sektorPerbulan[$bulan] = [];
            }
            $sektorPerbulan[$bulan][$sektor] = $totalClosed;
        }

        return $sektorPerbulan;
    }
   }
