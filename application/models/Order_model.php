<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order_model extends CI_Model
{
    private $table = 'tb_order'; // Nama tabel utama

    public function __construct()
    {
        parent::__construct();
    }

    public function insert_batch($data)
    {
        if ($this->db->insert_batch('tb_order', $data)) {
            return true;
        } else {
            return false;
        }
    }

    // Mengambil semua data order dengan join ke tabel terkait
    public function get_all_orders()
    {
        $this->db->select('
            tb_order.no_ticket, 
            tb_order.service_no, 
            tb_order.reported_date, 
            tb_order.closed_date, 
            teknisi.nik_teknisi, 
            teknisi.nama_teknisi, 
            jenis_order.jenis AS jenis_order, 
            seq_close.segmentasi, 
            seq_close.sub_segment, 
            sektor.sektor
        ');
        $this->db->from($this->table);
        $this->db->join('teknisi', 'tb_order.nik_teknisi = teknisi.nik_teknisi', 'left');
        $this->db->join('jenis_order', 'tb_order.jenis_order = jenis_order.id', 'left');
        $this->db->join('seq_close', 'tb_order.segmentasi = seq_close.id', 'left');
        $this->db->join('sektor', 'tb_order.sektor = sektor.id', 'left');
        $query = $this->db->get();
        return $query->result();
    }

    public function insert_order($data)
    {
        return $this->db->insert('tb_order', $data);
    }

    public function get_teknisi_by_sektor($id)
    {
        $this->db->select("teknisi.nik_teknisi, 
                       CONCAT(teknisi.nama_teknisi, ' (', teknisi.jenis, ') (', 
                       IFNULL(tb_jadwal.status, 'Tidak Ada Jadwal'), ')') AS teknisi_info");
        $this->db->from('teknisi');
        $this->db->join(
            '(SELECT tj.nik_teknisi, tj.status 
          FROM tb_jadwal tj
          JOIN tb_order todr 
            ON tj.nik_teknisi = todr.nik_teknisi 
           AND tj.tgl = DATE(todr.closed_date)
          WHERE todr.closed_date = (
              SELECT MAX(todr2.closed_date)
              FROM tb_order todr2
              WHERE todr2.nik_teknisi = tj.nik_teknisi
          )
        ) AS tb_jadwal',
            'tb_jadwal.nik_teknisi = teknisi.nik_teknisi',
            'left'
        );
        $this->db->where('teknisi.sektor', $id);
        $this->db->where('teknisi.status', 'active');
        $this->db->group_by('teknisi.nik_teknisi');
        return $this->db->get()->result_array();
    }

    public function get_sektor_by_id($id)
    {
        return $this->db->get_where('sektor', ['id' => $id])->row_array();
    }


    // Mendapatkan semua jenis order
    public function get_all_jenisorder()
    {
        $this->db->select('id, jenis');
        $this->db->from('jenis_order');
        $query = $this->db->get();
        return $query->result_array();
    }

    // Mendapatkan semua segmentasi
    public function get_all_seqclose()
    {
        $this->db->select('id, segmentasi, sub_segment');
        $this->db->from('seq_close');
        $query = $this->db->get();
        return $query->result_array();
    }

    // Mendapatkan semua teknisi
    public function get_all_teknisi()
    {
        $this->db->select('nik_teknisi, nama_teknisi');
        $this->db->from('teknisi');
        $query = $this->db->get();
        return $query->result_array();
    }

    // Mendapatkan semua sektor
    public function get_all_sektor()
    {
        $this->db->select('id, sektor');
        $this->db->from('sektor');
        $query = $this->db->get();
        return $query->result_array();
    }

    public function get_order_by_no_ticket($no_ticket)
    {
        return $this->db->get_where($this->table, ['no_ticket' => $no_ticket])->row_array();
    }

    public function update_order_by_no_ticket($no_ticket, $data)
    {
        $this->db->where('no_ticket', $no_ticket);
        return $this->db->update('tb_order', $data);
    }


    // Menghapus order berdasarkan no_ticket
    public function delete_order($no_ticket)
    {
        $this->db->where('no_ticket', $no_ticket);
        return $this->db->delete($this->table);
    }
    public function search_orders($keyword)
    {
        $this->db->select('
        tb_order.no_ticket, 
        tb_order.service_no, 
        tb_order.reported_date, 
        tb_order.closed_date, 
        teknisi.nik_teknisi, 
        teknisi.nama_teknisi, 
        jenis_order.jenis AS jenis_order, 
        seq_close.segmentasi, 
        seq_close.sub_segment, 
        sektor.sektor
    ');
        $this->db->from($this->table);
        $this->db->join('teknisi', 'tb_order.nik_teknisi = teknisi.nik_teknisi', 'left');
        $this->db->join('jenis_order', 'tb_order.jenis_order = jenis_order.id', 'left');
        $this->db->join('seq_close', 'tb_order.segmentasi = seq_close.id', 'left');
        $this->db->join('sektor', 'tb_order.sektor = sektor.id', 'left');

        $this->db->like('tb_order.no_ticket', $keyword);
        $this->db->or_like('teknisi.nama_teknisi', $keyword);

        $query = $this->db->get();
        return $query->result();
    }
}
