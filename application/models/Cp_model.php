<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cp_model extends CI_Model
{
    public function insert_batch($data)
    {
        return $this->db->insert_batch('db_cp', $data);
    }

    public function get_all_cp()
    {
        return $this->db->get('db_cp')->result();
    }

    public function search($keyword)
    {
        $this->db->like('nd_inet', $keyword);
        $this->db->or_like('cp_dossier', $keyword);
        return $this->db->get('db_cp')->result();
        // Ganti 'nama_tabel' juga di sini
    }

    public function get_all_semesta()
    {
        return $this->db->get('db_cp')->result_array();
    }

    public function insert_cp($data)
    {
        return $this->db->insert('db_cp', $data);
    }

    public function update_cp($nd_inet, $data)
    {
        $this->db->where('nd_inet', $nd_inet);
        return $this->db->update('db_cp', $data);
    }

    public function delete_cp($nd_inet)
    {
        $this->db->where('nd_inet', $nd_inet);
        return $this->db->delete('db_cp');
    }

    public function get_cp_by_nd_inet($nd_inet)
    {
        return $this->db->get_where('db_cp', ['nd_inet' => $nd_inet])->row_array();
    }
}
