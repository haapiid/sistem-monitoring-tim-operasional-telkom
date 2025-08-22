<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Teknisi_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function insert_batch($data)
    {
        if ($this->db->insert_batch('teknisi', $data)) {
            return true;
        } else {
            return false;
        }
    }

    public function get_all_teknisi()
    {
        $this->db->select('teknisi.*, sektor.sektor');
        $this->db->from('teknisi');
        $this->db->join('sektor', 'teknisi.sektor = sektor.id', 'left');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_all_sektor()
    {
        return $this->db->get('sektor')->result_array();
    }

    public function tambah_teknisi($data)
    {
        return $this->db->insert('teknisi', $data);
    }

    public function delete_teknisi($nik_teknisi)
    {
        $this->db->where('nik_teknisi', $nik_teknisi);
        $this->db->delete('teknisi');
        return $this->db->affected_rows() > 0;
    }

    public function get_teknisi_by_search($search = '')
    {
        $this->db->select('t.*, s.sektor');
        $this->db->from('teknisi t');
        $this->db->join('sektor s', 't.sektor = s.id', 'left');

        if ($search) {
            $this->db->group_start();
            $this->db->like('t.nik_teknisi', $search);
            $this->db->or_like('t.nama_teknisi', $search);
            $this->db->or_like('t.jenis', $search);
            $this->db->or_like('s.sektor', $search);
            $this->db->group_end();
        }

        return $this->db->get()->result_array();
    }

    public function updateTeknisi($nik, $data)
    {
        $this->db->where('nik_teknisi', $nik);
        return $this->db->update('teknisi', $data);
    }
}
