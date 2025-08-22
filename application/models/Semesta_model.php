<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Semesta_model extends CI_Model
{
    public function get_semesta_by_search($search = '')
    {
        $this->db->select('u.*, r.nama AS sto_name, s.sektor AS sektor_name');
        $this->db->from('us_semesta u');
        $this->db->join('uslis_ref r', 'u.s_sto = r.id', 'left');
        $this->db->join('sektor s', 'u.s_sektor = s.id', 'left');
    
        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('u.s_node_id_ip', $search);
            $this->db->or_like('u.s_odc', $search);
            $this->db->or_like('u.s_nd_inet', $search); // <== Tambahkan ini
            $this->db->or_like('u.id', $search);         // <== Dan ini
            $this->db->or_like('r.nama', $search);
            $this->db->or_like('s.sektor', $search);
            $this->db->group_end();
        }
    
        return $this->db->get()->result_array();
    }
    
    public function get_all_semesta()
    {
        $this->db->select('u.*, r.nama AS sto_name, s.sektor AS sektor_name');
        $this->db->from('us_semesta u');
        $this->db->join('uslis_ref r', 'u.s_sto = r.id', 'left'); // Ambil nama STO
        $this->db->join('sektor s', 'u.s_sektor = s.id', 'left'); // Ambil nama sektor

        return $this->db->get()->result_array();
    }

    public function tambah_us($data)
    {
        return $this->db->insert('us_semesta', $data);
    }

    public function delete_by_id($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('us_semesta');
    }

    // Validasi apakah ID ada
    public function check_id_exists($id)
    {
        return $this->db->get_where('us_semesta', ['id' => $id])->row();
    }

    public function update_semesta($id, $data)
    {
        $this->db->where('id', $id);
        $this->db->update('us_semesta', $data);

        // Log query untuk debugging
        log_message('debug', 'Query Update: ' . $this->db->last_query());

        return ($this->db->affected_rows() >= 0);
    }

    public function insert_csv_data($data)
    {
        return $this->db->insert_batch('us_semesta', $data);
    }
}
