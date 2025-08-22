<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Usdaily_model extends CI_Model
{
    public function get_unspec_daily($tanggal)
    {
        // Format tanggal untuk query SQL
        $previous_day = date('Y-m-d', strtotime($tanggal . ' -1 day'));

        // Menyusun query SELECT
        $this->db->select("'TEGAL' AS service_area, sektor_data.sektor,
            CASE sektor_data.sto_id 
                WHEN '1' THEN 'Adiwerna'
                WHEN '2' THEN 'Balapulang'
                WHEN '3' THEN 'Slawi'
                WHEN '4' THEN 'Margadana'
                WHEN '5' THEN 'Tegal'
                ELSE '-' 
            END AS sto,
            COUNT(CASE WHEN DATE(ush.tgl_input) = '$previous_day' THEN 1 ELSE NULL END) AS h_1,
            COUNT(CASE WHEN DATE(ush.tgl_input) = '$tanggal' THEN 1 ELSE NULL END) AS hi,
            COUNT(CASE WHEN DATE(ush.tgl_input) = '$previous_day' THEN 1 ELSE NULL END) - COUNT(CASE WHEN DATE(ush.tgl_input) = '$tanggal' THEN 1 ELSE NULL END) AS delta,
            ROUND(COUNT(CASE WHEN DATE(ush.tgl_input) = '$tanggal' THEN 1 ELSE NULL END) / IFNULL(u.nonwarranty, 1) * 100, 2) AS persen,
            CEIL(0.6 * COUNT(CASE WHEN DATE(ush.tgl_input) = '$tanggal' THEN 1 ELSE NULL END)) AS target_close,
            COUNT(CASE WHEN DATE(ush.tgl_input) = '$tanggal' THEN 1 ELSE NULL END) - CEIL(0.6 * COUNT(CASE WHEN DATE(ush.tgl_input) = '$tanggal' THEN 1 ELSE NULL END)) AS est_sisa,
            COUNT(CASE WHEN ush.status = 'Close' AND DATE(ush.tgl_input) = '$tanggal' THEN 1 ELSE NULL END) AS close,
            COUNT(CASE WHEN DATE(ush.tgl_input) = '$tanggal' THEN 1 ELSE NULL END) - COUNT(CASE WHEN ush.status = 'CLOSE' AND DATE(ush.tgl_input) = '$tanggal' THEN 1 ELSE NULL END) AS sisa,
            ROUND(COUNT(CASE WHEN DATE(ush.tgl_input) = '$tanggal' THEN 1 ELSE NULL END) / IFNULL(u.nonwarranty, 1) * 100, 2) AS persen_kedua
        ");

        // Dari tabel `sektor_data` yang berisi sektor dan sto_id
        $this->db->from("(
            SELECT 6 AS id, 'SLAWI' AS sektor, '1' AS sto_id UNION ALL
            SELECT 6 AS id, 'SLAWI' AS sektor, '2' AS sto_id UNION ALL
            SELECT 6 AS id, 'SLAWI' AS sektor, '3' AS sto_id UNION ALL
            SELECT 7 AS id, 'TEGAL' AS sektor, '4' AS sto_id UNION ALL
            SELECT 7 AS id, 'TEGAL' AS sektor, '5' AS sto_id
        ) AS sektor_data");

        // Join dengan tabel `us_semesta` untuk mendapatkan data sesuai sektor dan sto_id
        $this->db->join('us_semesta us', 'us.s_sektor = sektor_data.id AND us.s_sto = sektor_data.sto_id', 'left');

        // Join dengan tabel `us_saldo_harian` untuk mendapatkan status dan tanggal input
        $this->db->join('us_saldo_harian ush', 'us.s_nd_inet = ush.nd_inet', 'left');

        // Join dengan tabel `uslis_ref` untuk mendapatkan nilai `nonwarranty` sesuai dengan kecocokan `sto_id`
        $this->db->join('uslis_ref u', 'u.id = sektor_data.sto_id AND u.nonwarranty IS NOT NULL', 'left');

        // Mengelompokkan berdasarkan sektor dan sto_id
        $this->db->group_by('sektor_data.sektor, sektor_data.sto_id');

        // Menyusun urutan berdasarkan sektor dan sto_id
        $this->db->order_by('sektor_data.sektor', 'DESC');
        $this->db->order_by('sto');

        // Menjalankan query dan mendapatkan hasilnya
        $result = $this->db->get()->result_array();

        // Menambahkan log untuk memeriksa nilai nonwarranty per STO
        foreach ($result as $key => $row) {
            // Periksa jika 'nonwarranty' ada dalam data
            if (isset($row['nonwarranty'])) {
                log_message('debug', 'Nilai nonwarranty untuk STO ' . $row['sto'] . ': ' . $row['nonwarranty']);
            } else {
                log_message('debug', 'Nonwarranty tidak ada untuk STO ' . $row['sto']);
            }
        }

        return $result;
    }
}
