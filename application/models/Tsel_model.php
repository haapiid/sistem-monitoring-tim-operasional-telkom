<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tsel_model extends CI_Model
{
    private $table = 'lis_tsel';

    public function __construct()
    {
        parent::__construct();
    }

    // Ambil semua data dari tabel lis_tsel
    public function get_all_tsel()
    {
        return $this->db->get($this->table)->result_array();
    }

    // Cari data berdasarkan nd_inet atau kolom lain
    public function get_tsel_by_search($keyword)
    {
        $this->db->like('nd_inet', $keyword);
        $this->db->or_like('ncli_inet', $keyword);
        $this->db->or_like('flag_hvc', $keyword);
        $this->db->or_like('reg', $keyword);
        $this->db->or_like('witel', $keyword);
        $this->db->or_like('datel_ncx', $keyword);
        $this->db->or_like('sto', $keyword);
        $this->db->or_like('cdatel', $keyword);
        $this->db->or_like('nd_pots', $keyword);
        $this->db->or_like('cwitel', $keyword);
        $this->db->or_like('odc', $keyword);
        $this->db->or_like('odp', $keyword);

        return $this->db->get($this->table)->result_array();
    }

    // Simpan data baru ke tabel lis_tsel
    public function insert_tsel($data)
    {
        return $this->db->insert($this->table, $data);
    }

    // Update data berdasarkan nd_inet
    public function update_tsel($nd_inet, $data)
    {
        $this->db->where('nd_inet', $nd_inet);
        return $this->db->update($this->table, $data);
    }

    // Hapus data berdasarkan nd_inet
    public function delete_saldo($nd_inet)
    {
        $this->db->where('nd_inet', $nd_inet);
        return $this->db->delete($this->table);
    }

    // Ambil detail saldo berdasarkan nd_inet
    public function get_saldo_by_id($nd_inet)
    {
        return $this->db->get_where($this->table, ['nd_inet' => $nd_inet])->row_array();
    }

    public function insert_batch($data)
    {
        return $this->db->insert_batch('lis_tsel', $data);
    }

    // Fungsi untuk menghapus data
    public function delete_data($nd_inet)
    {
        $this->db->where('nd_inet', $nd_inet);
        return $this->db->delete('lis_tsel'); // Ganti dengan nama tabel yang sesuai
    }
}
