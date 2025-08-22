<?php
class Saldo_model extends CI_Model
{
    private $table = 'us_saldo_harian';

    public function get_all_saldo()
    {
        $this->db->select('
            us_saldo_harian.*, 
            t.nama_teknisi, 
            t.jenis, 
            s1.segmentasi AS nama_seg_close, 
            s2.sub_segment AS nama_subseg_close
        ');
        $this->db->from($this->table);
        $this->db->join('teknisi t', 'us_saldo_harian.jenis_teknisi = t.nik_teknisi', 'left');
        $this->db->join('seq_close s1', 'us_saldo_harian.seg_close = s1.id', 'left');
        $this->db->join('seq_close s2', 'us_saldo_harian.subseg_close = s2.id', 'left');
        return $this->db->get()->result_array();
    }


    // Mengambil data berdasarkan pencarian di beberapa kolom
    public function get_saldo_by_search($search)
    {
        $this->db->select('us_saldo_harian.*, t.nik_teknisi, t.nama_teknisi, t.jenis, s1.segmentasi AS seg_close_name, s2.sub_segment AS subseg_close_name');
        $this->db->from($this->table);
        $this->db->join('teknisi t', 'us_saldo_harian.jenis_teknisi = t.nik_teknisi', 'left');
        $this->db->join('seq_close s1', 'us_saldo_harian.seg_close = s1.id', 'left');
        $this->db->join('seq_close s2', 'us_saldo_harian.subseg_close = s2.id', 'left');

        $this->db->group_start();
        $this->db->like('us_saldo_harian.nd_inet', $search);
        $this->db->or_like('us_saldo_harian.jenis_saldo', $search);
        $this->db->or_like('us_saldo_harian.type_pelanggan', $search);
        $this->db->or_like('us_saldo_harian.tgl_input', $search);
        $this->db->or_like('us_saldo_harian.ket_close', $search);
        $this->db->or_like('s1.segmentasi', $search);
        $this->db->or_like('s2.sub_segment', $search);
        $this->db->or_like('us_saldo_harian.status', $search);
        $this->db->or_like('t.nama_teknisi', $search);
        $this->db->or_like('t.jenis', $search);
        $this->db->group_end();

        return $this->db->get()->result_array();
    }

    public function get_all_seg_close()
    {
        $this->db->select('id, segmentasi');
        return $this->db->get('seq_close')->result_array();
    }
    
    // Ambil semua data dari tabel seq_close dengan sub_segment
    public function get_all_subseg_close()
    {
        $this->db->select('id, sub_segment');
        return $this->db->get('seq_close')->result_array();
    }    

    // Ambil semua data teknisi dari tabel teknisi
    public function get_all_teknisi()
    {
        return $this->db->get('teknisi')->result_array();
    }
    

    public function insert_batch($data)
    {
        return $this->db->insert_batch('us_saldo_harian', $data);
    }

    // Menambahkan data baru ke tabel us_saldo_harian
    public function insert_saldo($data)
    {
        return $this->db->insert('us_saldo_harian', $data);
    }

    // Mengambil data saldo berdasarkan nd_inet
    public function get_saldo_by_nd($nd_inet)
    {
        $this->db->where('nd_inet', $nd_inet);
        return $this->db->get($this->table)->row_array();
    }

    // // Mengupdate data berdasarkan nd_inet
    // public function update_saldo($nd_inet, $data)
    // {
    //     $this->db->where('nd_inet', $nd_inet);
    //     return $this->db->update('us_saldo_harian', $data);
    // }
    public function update_saldo($nd_inet, $data)
    {
        if (!$this->check_nd_inet_exists($nd_inet)) {
            return false; // Jika tidak ada data, return false
        }

        $this->db->where('nd_inet', $nd_inet);
        return $this->db->update('us_saldo_harian', $data);
    }
    // // Menghapus data berdasarkan nd_inet
    // public function delete_saldo($nd_inet)
    // {
    //     return $this->db->delete('us_saldo_harian', ['nd_inet' => $nd_inet]);
    // }
    public function delete_saldo($nd_inet)
    {
        if (!$this->check_nd_inet_exists($nd_inet)) {
            return false; // Pastikan data ada sebelum dihapus
        }
        return $this->db->delete('us_saldo_harian', ['nd_inet' => $nd_inet]);
    }

    // // Mengecek apakah nd_inet sudah ada di database
    // public function check_nd_inet_exists($nd_inet)
    // {
    //     $this->db->where('nd_inet', $nd_inet);
    //     return $this->db->count_all_results($this->table) > 0;
    // }
    public function check_nd_inet_exists($nd_inet)
    {
        $this->db->where('nd_inet', $nd_inet);
        return $this->db->get($this->table)->num_rows() > 0;
    }
}
