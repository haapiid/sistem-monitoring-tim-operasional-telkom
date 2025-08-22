<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Uslis_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function insert($data)
    {
        // Menggunakan insert() untuk satu baris data
        if ($this->db->insert('uslis_ref', $data)) {
            return true;
        } else {
            return false;
        }
    }

    // In Uslis_model.php
    public function check_if_record_exists($nama, $point, $kategori)
    {
        // Cek apakah kombinasi nama, point, dan kategori sudah ada di dalam tabel 'uslis_ref'
        $this->db->where('nama', $nama);
        $this->db->where('point', $point);
        $this->db->where('kategori', $kategori);
        $query = $this->db->get('uslis_ref');

        // Jika ada data yang sama, return true
        if ($query->num_rows() > 0) {
            return true;
        }

        return false; // Jika tidak ada, return false
    }

    // Method untuk mengambil semua data STO
    public function get_all_sto()
    {
        return $this->db->select('id, nama, nonwarranty, warranty')
            ->from('uslis_ref')
            ->get()
            ->result_array(); // result_array() mengembalikan data sebagai array
    }

    // In Uslis_model.php
    public function update_sto($id, $data)
    {
        // Update the STO in the database where the id matches
        $this->db->where('id', $id);
        return $this->db->update('uslis_ref', $data);
    }

    public function get_sto_by_id($id)
    {
        // Fetch the record where id matches
        $this->db->where('id', $id);
        $query = $this->db->get('uslis_ref');

        // Check if the record exists and return the result
        if ($query->num_rows() > 0) {
            return $query->row_array();  // Return the first matched row as an associative array
        } else {
            return null;  // Return null if no record is found
        }
    }

    public function delete_sto($id)
    {
        $this->db->where('id', $id);
        return $this->db->delete('uslis_ref'); // Menghapus data dari tabel 'sto'
    }
}
