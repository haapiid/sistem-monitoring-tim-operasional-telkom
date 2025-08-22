<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Seqclose_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
        $this->load->database();
    }

    public function insert_batch($data)
    {
        if ($this->db->insert_batch('seq_close', $data)) {
            return true;
        } else {
            return false;
        }
    }

    public function get_all_seqclose()
    {
        return $this->db->get('seq_close')->result_array();
    }

    public function tambah_seqclose($data)
    {
        return $this->db->insert('seq_close', $data);
    }

    public function delete_seqclose($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('seq_close');
    }

    public function get_seqclose_by_search($search = '')
    {
        $this->db->select('t.*');
        $this->db->from('seq_close t');

        if (!empty($search)) {
            $this->db->group_start();
            $this->db->like('t.segmentasi', $search);
            $this->db->or_like('t.sub_segment', $search);
            $this->db->group_end();
        }

        return $this->db->get()->result_array();
    }


    public function get_seqclose_paginated($limit, $offset)
    {
        $this->db->limit($limit, $offset);
        return $this->db->get('seq_close')->result_array();
    }

    public function get_total_seqclose()
    {
        return $this->db->count_all('seq_close');
    }

    public function update_seqclose($id, $data)
    {
        $this->db->where('id', $id);
        return $this->db->update('seq_close', $data);
    }
}
