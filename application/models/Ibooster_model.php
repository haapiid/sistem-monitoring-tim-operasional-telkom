<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ibooster_model extends CI_Model
{

    // Define the table name
    private $table = 'ibooster';

    // Constructor
    public function __construct()
    {
        parent::__construct();
    }

    // Function to get all records from the ibooster table
    public function get_all_ibooster()
    {
        $this->db->select('*');
        $query = $this->db->get($this->table);
        return $query->result_array(); // Return as an associative array
    }

    public function get_ibooster_by_search($search)
    {
        $this->db->like('nd_inet', $search);
        $this->db->or_like('ip_embassy', $search);
        $this->db->or_like('type_olt', $search);
        $this->db->or_like('cid', $search);
        $this->db->or_like('ip_ne', $search);
        $this->db->or_like('adsl_link_status', $search);
        $this->db->or_like('line_rate_1', $search);
        $this->db->or_like('snr_1', $search);
        $this->db->or_like('attenuation_1', $search);
        $this->db->or_like('attainable_rate_1', $search);
        $this->db->or_like('line_rate_2', $search);
        $this->db->or_like('snr_2', $search);
        $this->db->or_like('attenuation_2', $search);
        $this->db->or_like('attainable_rate_2', $search);
        $this->db->or_like('onu_link_status', $search);
        $this->db->or_like('onu_serial_number', $search);
        $this->db->or_like('fiber_length', $search);
        $this->db->or_like('olt_tx', $search);
        $this->db->or_like('olt_rx', $search);
        $this->db->or_like('onu_tx', $search);
        $this->db->or_like('onu_rx', $search);
        $this->db->or_like('type_onu', $search);
        $this->db->or_like('versionid', $search);
        $this->db->or_like('traffic_profile_up', $search);
        $this->db->or_like('traffic_profile_down', $search);
        $this->db->or_like('framed_ip_address', $search);
        $this->db->or_like('mac_address', $search);
        $this->db->or_like('last_seen', $search);
        $this->db->or_like('accstarttime', $search);
        $this->db->or_like('accstoptime', $search);
        $this->db->or_like('accessiontime', $search);
        $this->db->or_like('up', $search);
        $this->db->or_like('down', $search);
        $this->db->or_like('status_koneksi', $search);
        $this->db->or_like('nas_ip_address', $search);

        $query = $this->db->get($this->table);
        return $query->result_array();
    }

    public function tambah_data($data)
    {
        return $this->db->insert('ibooster', $data);
    }

    public function update_data($data)
    {
        $this->db->where('no', $data['no']);
        $this->db->update('ibooster', $data);

        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function delete_data($no)
    {
        // Menghapus data berdasarkan 'no'
        $this->db->where('no', $no);
        $this->db->delete('ibooster'); // Ganti 'nama_tabel' dengan nama tabel yang sesuai

        // Cek apakah ada baris yang dihapus
        if ($this->db->affected_rows() > 0) {
            return true;
        } else {
            return false;
        }
    }

    public function insert_batch($data)
    {
        return $this->db->insert_batch('ibooster', $data);
    }
}
