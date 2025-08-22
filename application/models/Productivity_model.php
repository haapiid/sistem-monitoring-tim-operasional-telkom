<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Productivity_model extends CI_Model
{

    // Ambil total produktivitas per sektor dalam satu bulan
    public function get_prod_per_sector($bulan, $tahun)
    {
        $this->db->select('sektor, DAY(tanggal) AS hari, COUNT(jenis_order) AS total');
        $this->db->from('tb_order');
        $this->db->where('MONTH(tanggal)', $bulan);
        $this->db->where('YEAR(tanggal)', $tahun);
        $this->db->group_by(['sektor', 'DAY(tanggal)']);
        $this->db->order_by('sektor', 'ASC');

        $query = $this->db->get();
        return $query->result_array();
    }

    // Ambil total produktivitas semua sektor dalam satu bulan
    public function get_total_prod_per_sector($bulan, $tahun)
    {
        $this->db->select('sektor, COUNT(jenis_order) AS total');
        $this->db->from('tb_order');
        $this->db->where('MONTH(tanggal)', $bulan);
        $this->db->where('YEAR(tanggal)', $tahun);
        $this->db->group_by('sektor');
        $this->db->order_by('sektor', 'ASC');

        $query = $this->db->get();
        return $query->result_array();
    }

    // Hitung rata-rata produktivitas per sektor dalam satu bulan
    public function get_avg_prod($bulan, $tahun)
    {
        $this->db->select('AVG(total) AS avg_prod');
        $this->db->from('(SELECT sektor, COUNT(jenis_order) AS total FROM tb_order WHERE MONTH(tanggal) = ' . $bulan . ' AND YEAR(tanggal) = ' . $tahun . ' GROUP BY sektor) AS subquery');

        $query = $this->db->get();
        return $query->row()->avg_prod ?? 0; // Tambahkan `?? 0` untuk mencegah NULL
    }
}
