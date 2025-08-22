<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Monthly_model extends CI_Model
{
    private $table = 'tb_order'; // Nama tabel order utama

    public function __construct()
    {
        parent::__construct();
    }

    public function get_monthly_productivity($bulan, $tahun)
    {
        $this->db->select('
            sektor.sektor AS nama_sektor, 
            DATE(tb_order.closed_date) as tanggal,
            COUNT(DISTINCT teknisi.nik_teknisi) as total_teknisi_m,
            SUM(COALESCE(jenis_order.point, 0)) as total_prod_raw
        ', false);

        $this->db->from('teknisi');
        $this->db->join('tb_order', 'teknisi.nik_teknisi = tb_order.nik_teknisi', 'left');
        $this->db->join('jenis_order', 'tb_order.jenis_order = jenis_order.id', 'left');
        $this->db->join('sektor', 'teknisi.sektor = sektor.id', 'left'); // JOIN tabel sektor

        $this->db->where('DAY(tb_order.closed_date) <=', 28); // Hanya sampai tanggal 28
        $this->db->where('MONTH(tb_order.closed_date)', $bulan);
        $this->db->where('YEAR(tb_order.closed_date)', $tahun);
        $this->db->group_by(['sektor.sektor', 'tanggal']);
        $this->db->order_by('sektor.sektor, tanggal', 'ASC');

        $query = $this->db->get();
        $result = $query->result_array();

        // Hitung total produksi per teknisi yang masuk ('M')
        foreach ($result as &$row) {
            $row['total_prod'] = $row['total_teknisi_m'] > 0 ? round($row['total_prod_raw'] / $row['total_teknisi_m'], 2) : 0;
            unset($row['total_prod_raw']); // Hapus nilai mentah
        }

        return $result;
    }
}
