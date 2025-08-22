<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Global_model extends CI_Model
{
    public function get_unspec_data($search = null, $jenis_saldo = null, $periode_awal = null, $periode_akhir = null)
    {
        // Jika semua parameter kosong, kembalikan array kosong
        if (empty($search) && empty($jenis_saldo) && empty($periode_awal) && empty($periode_akhir)) {
            return [];
        }
    
        $this->db->select("
        ush.nd_inet AS nd,
        COUNT(*) AS kemunculan,
        COALESCE(dcp.cp_dossier, '-') AS cp,
        COALESCE(sektor.sektor, '-') AS sektor,
        CONCAT(
            COALESCE(us.s_node_id_ip, '-'), ' | ',
            COALESCE(SUBSTRING_INDEX(us.s_shelf_slot_port_onu, ' | ', 3), '-')
        ) AS `NODE IP | SHELF | SLOT | PORT`,
        COALESCE(uslis_ref.nama, '-') AS sto,
        COALESCE(us.s_odc, '-') AS odc,
        COALESCE(us.s_odp, '-') AS odp,
        COALESCE(ush.jenis_saldo, '-') AS `jenis saldo`,
        COALESCE(ush.type_pelanggan, '-') AS `type pelanggan`,
        COALESCE(lt.flag_hvc, '-') AS `flag hvc`,
        COALESCE(ib.onu_rx, '-') AS `onu rx`,
        CASE
            WHEN ib.onu_rx REGEXP '^-?\\d+(\\.\\d+)?$' AND CAST(ib.onu_rx AS DECIMAL) >= -12.99 THEN 'UPPER'
            WHEN ib.onu_rx REGEXP '^-?\\d+(\\.\\d+)?$' AND CAST(ib.onu_rx AS DECIMAL) > -23.99 AND CAST(ib.onu_rx AS DECIMAL) <= -13 THEN 'SPEC'
            WHEN ib.onu_rx IS NULL OR ib.onu_rx = '-' THEN 'TDD'
            ELSE 'UNSPEC'
        END AS `flag hu`,
        COALESCE(teknisi.nama_teknisi, '-') AS `nama teknisi`,
        COALESCE(teknisi.jenis, '-') AS `jenis teknisi`,
        COALESCE(ush.status, '-') AS `status`,
        COALESCE(seq_close.sub_segment, '-') AS `sub seg close`,
        COALESCE(seq_close.segmentasi, '-') AS `seg close`,
        COALESCE(ush.ket_close, '-') AS `detail`
    ");
    
        $this->db->from('us_saldo_harian ush');
        $this->db->join('db_cp dcp', 'ush.nd_inet = dcp.nd_inet', 'left');
        $this->db->join('us_semesta us', 'ush.nd_inet = us.s_nd_inet', 'left');
        $this->db->join('lis_tsel lt', 'ush.nd_inet = lt.nd_inet', 'left');
        $this->db->join('ibooster ib', 'ush.nd_inet = ib.nd_inet', 'left');
        $this->db->join('sektor', 'us.s_sektor = sektor.id', 'left');
        $this->db->join('uslis_ref', 'us.s_sto = uslis_ref.id', 'left');
        $this->db->join('teknisi', 'ush.nama_teknisi = teknisi.nik_teknisi', 'left');
        $this->db->join('seq_close', 'ush.seg_close = seq_close.id', 'left');
    
        // Filter Periode (Jika Diisi)
        if (!empty($periode_awal) && !empty($periode_akhir)) {
            $this->db->where('ush.tgl_input >=', $periode_awal);
            $this->db->where('ush.tgl_input <=', $periode_akhir);
        }
    
        // Filter Pencarian (Jika Diisi)
        if (!empty($search)) {
            $search_terms = array_map('trim', explode(',', $search));
    
            $this->db->group_start();
            $this->db->or_where_in('ush.nd_inet', $search_terms);
    
            foreach ($search_terms as $term) {
                $this->db->or_like('sektor.sektor', $term);
                $this->db->or_like('ush.nama_teknisi', $term);
            }
            $this->db->group_end();
        }
    
        // Filter Jenis Saldo (Opsional)
        if (!empty($jenis_saldo)) {
            $this->db->where("LOWER(TRIM(ush.jenis_saldo))", strtolower(trim($jenis_saldo)));
        }
    
        // Kelompokkan berdasarkan nd_inet untuk mencegah duplikasi
        $this->db->group_by('ush.nd_inet');
    
        $this->db->order_by('ush.nd_inet', 'ASC');
    
        // Debug Query (Opsional: Untuk memeriksa query jika ada masalah)
        log_message('debug', 'Query: ' . $this->db->last_query());
    
        return $this->db->get()->result_array();
    }
    
    public function update_status($nd, $status)
    {
        // Mencari data yang cocok dengan nd_inet
        $this->db->where('nd_inet', $nd);
        $query = $this->db->get('us_saldo_harian');

        if ($query->num_rows() > 0) {
            // Mendapatkan id dari data yang ditemukan
            $row = $query->row();
            $id = $row->id;

            // Update status berdasarkan id
            $this->db->where('id', $id);
            return $this->db->update('us_saldo_harian', ['status' => $status]);
        }

        // Jika data tidak ditemukan
        return false;
    }

    public function get_teknisi()
    {
        return $this->db->select('nik_teknisi, nama_teknisi, jenis')
            ->get('teknisi')
            ->result_array();
    }

    // Ambil daftar subsegclose
    public function get_subsegclose()
    {
        return $this->db->select('id, sub_segment, segmentasi')
            ->get('seq_close')
            ->result_array();
    }

    // Update teknisi
    // Update teknisi (nama_teknisi atau jenis_teknisi sesuai kebutuhan)
    public function update_teknisi($nd, $nama_teknisi, $jenis_teknisi = null)
    {
        $data = ['nama_teknisi' => $nama_teknisi];
        if ($jenis_teknisi) {
            $data['jenis_teknisi'] = $jenis_teknisi;
        }

        $this->db->where('nd_inet', $nd)
            ->update('us_saldo_harian', $data);
    }

    public function update_subsegclose($nd, $subsegclose_id)
    {
        log_message('debug', 'Data diterima di update_subsegclose: nd = ' . $nd . ', subsegclose_id = ' . $subsegclose_id);

        // Pastikan subsegclose_id di-cast ke integer
        $subsegclose_id = (int) $subsegclose_id;

        // Validasi apakah data dengan nd_inet tersebut ada di us_saldo_harian
        $this->db->where('nd_inet', $nd);
        $cek_data = $this->db->get('us_saldo_harian')->row_array();
        log_message('debug', 'Data ditemukan: ' . print_r($cek_data, true));

        // Jika data ditemukan, lakukan update
        if ($cek_data) {
            $this->db->where('nd_inet', $nd)
                ->update('us_saldo_harian', [
                    'subseg_close' => $subsegclose_id,
                    'seg_close'    => $subsegclose_id
                ]);

            log_message('debug', 'Query dieksekusi: ' . $this->db->last_query());

            // Periksa apakah update berhasil
            if ($this->db->affected_rows() > 0) {
                log_message('debug', 'Berhasil update subseg_close dan seg_close');
                return true; // Sukses
            } else {
                log_message('error', 'Gagal update subsegclose: Tidak ada perubahan data');
                return false; // Gagal (data sama atau tidak berubah)
            }
        } else {
            log_message('error', 'Gagal update: Data tidak ditemukan di us_saldo_harian');
            return false; // Data tidak ditemukan
        }
    }

    // Update detail
    public function update_detail($nd, $detail)
    {
        $this->db->where('nd_inet', $nd)
            ->update('us_saldo_harian', ['ket_close' => $detail]);
    }
}
