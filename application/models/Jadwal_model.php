<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Jadwal_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // Insert a new schedule
    public function get_teknisi_by_sektor($id)
    {
        return $this->db->get_where('teknisi', ['sektor' => $id])->result_array();
    }
    // Fungsi untuk mendapatkan sektor berdasarkan ID
    public function get_sektor_by_id($id)
    {
        return $this->db->get_where('sektor', ['id' => $id])->row_array();
    }


    // Simpan jadwal baru ke database
    public function insert_jadwal($data)
    {
        return $this->db->insert('tb_jadwal', $data);
    }
    // Get all schedules
    public function get_all_jadwal()
    {
        $this->db->select('j.id, j.nik_teknisi, j.tgl, j.sektor, j.status, t.nama_teknisi, s.sektor as sektor');
        $this->db->from('tb_jadwal j');
        $this->db->join('teknisi t', 'j.nik_teknisi = t.nik_teknisi', 'left');
        $this->db->join('sektor s', 'j.sektor = s.id', 'left');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_jadwal_by_search($search = '')
    {
        $this->db->select('j.id, j.nik_teknisi, j.tgl, j.sektor, j.status, t.nama_teknisi, s.sektor as sektor');
        $this->db->from('tb_jadwal j');
        $this->db->join('teknisi t', 'j.nik_teknisi = t.nik_teknisi', 'left');
        $this->db->join('sektor s', 'j.sektor = s.id', 'left');

        if ($search) {
            $this->db->group_start();
            $this->db->like('j.nik_teknisi', $search);
            $this->db->or_like('t.nama_teknisi', $search);
            $this->db->or_like('j.tgl', $search);
            $this->db->or_like('s.sektor', $search);
            $this->db->group_end();
        }

        return $this->db->get()->result_array();
    }
    public function get_all_teknisi()
    {
        $this->db->select('nik_teknisi, nama_teknisi');
        $this->db->from('teknisi');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_all_sektor()
    {
        $this->db->select('id, sektor');
        $this->db->from('sektor');
        $query = $this->db->get();
        return $query->result_array();
    }


    // Update a schedule
    public function get_jadwal_by_id($id)
    {
        return $this->db->get_where('tb_jadwal', ['id' => $id])->row_array();
    }

    public function update_jadwal($id, $data)
    {
        if (!$this->validate_jadwal_data($data)) {
            return false;  // Kembalikan false jika data tidak valid
        }

        $this->db->where('id', $id);
        return $this->db->update('tb_jadwal', $data);
    }

    public function delete_jadwal($id)
    {
        // Pastikan ID yang diberikan valid
        if ($id) {
            $this->db->where('id', $id);
            return $this->db->delete('tb_jadwal');  // Hapus data dari tabel tb_jadwal
        }
        return false;  // Mengembalikan false jika ID tidak valid
    }

    public function insert_batch($data)
    {
        if ($this->db->insert_batch('tb_jadwal', $data)) {
            return true;
        } else {
            return false;
        }
    }
    private function validate_jadwal_data($data)
    {
        // Cek apakah data valid (misalnya cek jika kolom tgl, nik_teknisi, sektor, dll ada dalam data)
        if (empty($data['tgl']) || empty($data['nik_teknisi']) || empty($data['sektor'])) {
            return false;
        }
        return true;
    }
}
