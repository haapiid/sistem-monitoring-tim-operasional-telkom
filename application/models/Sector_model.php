<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Sector_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function insert_bacth($data)
    {
        if ($this->db->insert_batch('sektor', $data)) {
            return true;
        } else {
            return false;
        }
    }

    public function get_all_sektor()
    {
        return $this->db->select('id, sektor')
            ->from('sektor')
            ->get()
            ->result_array();
    }

    public function getSectorById($id)
    {
        return $this->db->get_where('sektor', ['id' => $id])->row_array();
    }

    // Update sektor berdasarkan ID
    public function updateSector($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('sektor', $data);
    }

    public function delete_sektor($id)
    {
        $query = $this->db->get_where('sektor', ['id' => $id]);

        if ($query->num_rows() > 0) {
            return $this->db->where('id', $id)
                ->delete('sektor');
        } else {
            return false;
        }
    }

    public function get_sektor_by_search($search = '')
    {
        return $this->db->select('sektor')
            ->from('sektor')
            ->like('sektor', $search)
            ->get()
            ->result_array();
    }

    public function update_sektor($id, $sektor)
    {
        return $this->db->where('id', $id)
            ->update('sektor', ['sektor' => $sektor]);
    }
}
