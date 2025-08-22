<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Monitor_model extends CI_Model
{
    // public function get_monitoring_data($tanggal)
    // {
    //     $sql = "
    //         WITH teknisi_data AS (
    //             SELECT 
    //                 s.sektor AS nama_sektor, 
    //                 COALESCE(GROUP_CONCAT(DISTINCT u.nama SEPARATOR ', '), 'TIDAK ADA TL') AS tl, 
    //                 COUNT(t.nik_teknisi) AS total_teknisi, 
    //                 SUM(CASE WHEN t.jenis = 'ioan' THEN 1 ELSE 0 END) AS tact, 
    //                 SUM(CASE WHEN t.jenis IN ('bantek', 'maintenance') THEN 1 ELSE 0 END) AS non_tact, 
    //                 COUNT(DISTINCT CASE WHEN j.status = 'M' THEN j.nik_teknisi END) AS tek_hi 
    //             FROM sektor s
    //             LEFT JOIN teknisi t ON s.id = t.sektor 
    //             LEFT JOIN tb_jadwal j ON t.nik_teknisi = j.nik_teknisi AND j.tgl = ? 
    //             LEFT JOIN user u ON s.id = u.sektor AND u.role = 'team leader' 
    //             GROUP BY s.id, s.sektor
    //         ),
    //         produktivitas_data AS (
    //             SELECT 
    //                 s.sektor AS nama_sektor, 
    //                 SUM(CASE WHEN jo.jenis = 'reg' THEN jo.point ELSE 0 END) AS reg,
    //                 SUM(CASE WHEN jo.jenis = 'sqm' THEN jo.point ELSE 0 END) AS sqm,
    //                 SUM(CASE WHEN jo.jenis = 'us' THEN jo.point ELSE 0 END) AS us,
    //                 SUM(CASE WHEN jo.jenis = 'infra' THEN jo.point ELSE 0 END) AS infra,
    //                 SUM(CASE WHEN jo.jenis = 'pred' THEN jo.point ELSE 0 END) AS pred,
    //                 SUM(CASE WHEN jo.jenis = 'benjar' THEN jo.point ELSE 0 END) AS benjar
    //             FROM tb_order o
    //             JOIN teknisi t ON o.nik_teknisi = t.nik_teknisi
    //             JOIN sektor s ON t.sektor = s.id
    //             LEFT JOIN jenis_order jo ON o.jenis_order = jo.id
    //             WHERE o.closed_date = ?
    //             GROUP BY s.id, s.sektor
    //         )
    //         SELECT 
    //             td.tl, 
    //             td.nama_sektor,
    //             td.total_teknisi,
    //             td.tact,
    //             td.non_tact,
    //             td.total_teknisi AS total,
    //             td.tek_hi,
    //             ROUND((td.tek_hi * 100.0 / NULLIF(td.total_teknisi, 0)), 0) AS tgt_80,
    //             COALESCE(pd.reg, 0) AS reg,
    //             COALESCE(pd.sqm, 0) AS sqm,
    //             COALESCE(pd.us, 0) AS us,
    //             COALESCE(pd.infra, 0) AS infra,
    //             COALESCE(pd.pred, 0) AS pred,
    //             COALESCE(pd.benjar, 0) AS benjar
    //         FROM teknisi_data td
    //         LEFT JOIN produktivitas_data pd ON td.nama_sektor = pd.nama_sektor

    //         UNION ALL

    //         SELECT 
    //             'TOTAL' AS tl, 
    //             'TOTAL' AS nama_sektor,
    //             SUM(td.total_teknisi),
    //             SUM(td.tact),
    //             SUM(td.non_tact),
    //             SUM(td.total_teknisi),
    //             SUM(td.tek_hi),
    //             ROUND((SUM(td.tek_hi) * 100.0 / NULLIF(SUM(td.total_teknisi), 0)), 0),
    //             SUM(COALESCE(pd.reg, 0)),
    //             SUM(COALESCE(pd.sqm, 0)),
    //             SUM(COALESCE(pd.us, 0)),
    //             SUM(COALESCE(pd.infra, 0)),
    //             SUM(COALESCE(pd.pred, 0)),
    //             SUM(COALESCE(pd.benjar, 0))
    //         FROM teknisi_data td
    //         LEFT JOIN produktivitas_data pd ON td.nama_sektor = pd.nama_sektor
    //         ORDER BY FIELD(nama_sektor, 'TOTAL') ASC, nama_sektor;
    //     ";

    //     // Menggunakan Query Binding untuk keamanan
    //     $query = $this->db->query($sql, [$tanggal, $tanggal]);
    //     return $query->result_array();
    // }
    public function get_monitoring_data($tanggal)
    {
        $sql = "
    WITH teknisi_data AS (
        SELECT 
            s.sektor AS nama_sektor, 
            COALESCE(GROUP_CONCAT(DISTINCT u.nama SEPARATOR ', '), 'TIDAK ADA TL') AS tl, 
            COUNT(t.nik_teknisi) AS total_teknisi, 
            SUM(CASE WHEN t.jenis = 'ioan' THEN 1 ELSE 0 END) AS tact, 
            SUM(CASE WHEN t.jenis IN ('bantek', 'maintenance') THEN 1 ELSE 0 END) AS non_tact, 
            COUNT(DISTINCT CASE WHEN j.status = 'M' THEN j.nik_teknisi END) AS tek_hi 
        FROM sektor s
        LEFT JOIN teknisi t ON s.id = t.sektor 
        LEFT JOIN tb_jadwal j ON t.nik_teknisi = j.nik_teknisi AND j.tgl = ? 
        LEFT JOIN user u ON s.id = u.sektor AND u.role = 'team leader' 
        WHERE t.jenis IN ('ioan', 'bantek', 'maintenance')  -- Filter untuk jenis teknisi
        GROUP BY s.id, s.sektor
    ),
    produktivitas_data AS (
        SELECT 
            s.sektor AS nama_sektor, 
            SUM(CASE WHEN jo.jenis = 'reg' THEN jo.point ELSE 0 END) AS reg,
            SUM(CASE WHEN jo.jenis = 'sqm' THEN jo.point ELSE 0 END) AS sqm,
            SUM(CASE WHEN jo.jenis = 'us' THEN jo.point ELSE 0 END) AS us,
            SUM(CASE WHEN jo.jenis = 'infra' THEN jo.point ELSE 0 END) AS infra,
            SUM(CASE WHEN jo.jenis = 'pred' THEN jo.point ELSE 0 END) AS pred,
            SUM(CASE WHEN jo.jenis = 'benjar' THEN jo.point ELSE 0 END) AS benjar
        FROM tb_order o
        JOIN teknisi t ON o.nik_teknisi = t.nik_teknisi
        JOIN sektor s ON t.sektor = s.id
        LEFT JOIN jenis_order jo ON o.jenis_order = jo.id
        WHERE DATE(o.closed_date) = ?  -- Menggunakan DATE untuk mengabaikan waktu
        GROUP BY s.id, s.sektor
    )
    SELECT 
        td.tl, 
        td.nama_sektor,
        td.total_teknisi,
        td.tact,
        td.non_tact,
        td.total_teknisi AS total,
        td.tek_hi,
        ROUND((td.tek_hi * 100.0 / NULLIF(td.total_teknisi, 0)), 0) AS tgt_80,
        COALESCE(pd.reg, 0) AS reg,
        COALESCE(pd.sqm, 0) AS sqm,
        COALESCE(pd.us, 0) AS us,
        COALESCE(pd.infra, 0) AS infra,
        COALESCE(pd.pred, 0) AS pred,
        COALESCE(pd.benjar, 0) AS benjar
    FROM teknisi_data td
    LEFT JOIN produktivitas_data pd ON td.nama_sektor = pd.nama_sektor

    UNION ALL

    SELECT 
        'TOTAL' AS tl, 
        'TOTAL' AS nama_sektor,
        SUM(td.total_teknisi),
        SUM(td.tact),
        SUM(td.non_tact),
        SUM(td.total_teknisi),
        SUM(td.tek_hi),
        ROUND((SUM(td.tek_hi) * 100.0 / NULLIF(SUM(td.total_teknisi), 0)), 0),
        SUM(COALESCE(pd.reg, 0)),
        SUM(COALESCE(pd.sqm, 0)),
        SUM(COALESCE(pd.us, 0)),
        SUM(COALESCE(pd.infra, 0)),
        SUM(COALESCE(pd.pred, 0)),
        SUM(COALESCE(pd.benjar, 0))
    FROM teknisi_data td
    LEFT JOIN produktivitas_data pd ON td.nama_sektor = pd.nama_sektor
    ORDER BY FIELD(nama_sektor, 'TOTAL') ASC, nama_sektor;
    ";

        // Menggunakan Query Binding untuk keamanan
        $query = $this->db->query($sql, [$tanggal, $tanggal]);
        return $query->result_array();
    }

    public function get_monitoring_data_prov($tanggal)
    {
        $sql = "
    WITH teknisi_data AS (
        SELECT 
            s.sektor AS nama_sektor, 
            'Tegal' AS service_area,  -- Gantikan dengan 'Tegal' secara statis
            COUNT(t.nik_teknisi) AS total_teknisi, 
            SUM(CASE WHEN t.jenis = 'provisioning' THEN 1 ELSE 0 END) AS provisioning, 
            COUNT(DISTINCT CASE WHEN j.status = 'M' THEN j.nik_teknisi END) AS tek_hi 
        FROM sektor s
        LEFT JOIN teknisi t ON s.id = t.sektor 
        LEFT JOIN tb_jadwal j ON t.nik_teknisi = j.nik_teknisi AND j.tgl = ? 
        WHERE t.jenis = 'provisioning'  -- Hanya teknisi dengan jenis provisioning
        AND s.id IN (6, 7)  -- Hanya sektor Slawi dan Tegal
        GROUP BY s.id, s.sektor
    ),
    produktivitas_data AS (
        SELECT 
            s.sektor AS nama_sektor, 
            SUM(CASE WHEN jo.jenis = 'INDIHOME_AO' THEN jo.point ELSE 0 END) AS INDIHOME_AO,
            SUM(CASE WHEN jo.jenis = 'INDIHOME_MO' THEN jo.point ELSE 0 END) AS INDIHOME_MO,
            SUM(CASE WHEN jo.jenis = 'INDIHOME_PDA' THEN jo.point ELSE 0 END) AS INDIHOME_PDA,
            SUM(CASE WHEN jo.jenis = 'INDIHOME_UNSC' THEN jo.point ELSE 0 END) AS INDIHOME_UNSC,
            SUM(CASE WHEN jo.jenis = 'INDIBIZ_AO' THEN jo.point ELSE 0 END) AS INDIBIZ_AO,
            SUM(CASE WHEN jo.jenis = 'INDIBIZ_MO' THEN jo.point ELSE 0 END) AS INDIBIZ_MO,
            SUM(CASE WHEN jo.jenis = 'INDIBIZ_PDA' THEN jo.point ELSE 0 END) AS INDIBIZ_PDA,
            SUM(CASE WHEN jo.jenis = 'INDIBIZ_UNSC' THEN jo.point ELSE 0 END) AS INDIBIZ_UNSC,
            SUM(CASE WHEN jo.jenis = 'DATIN_AO' THEN jo.point ELSE 0 END) AS DATIN_AO,
            SUM(CASE WHEN jo.jenis = 'DATIN_MO' THEN jo.point ELSE 0 END) AS DATIN_MO,
            SUM(CASE WHEN jo.jenis = 'DATIN_UNSC' THEN jo.point ELSE 0 END) AS DATIN_UNSC,
            SUM(CASE WHEN jo.jenis = 'ORBIT_AO' THEN jo.point ELSE 0 END) AS ORBIT_AO
        FROM tb_order o
        JOIN teknisi t ON o.nik_teknisi = t.nik_teknisi
        JOIN sektor s ON t.sektor = s.id
        LEFT JOIN jenis_order jo ON o.jenis_order = jo.id
        WHERE DATE(o.closed_date) = ?  -- Menggunakan DATE untuk mengabaikan waktu
        AND t.jenis = 'provisioning'  -- Hanya teknisi dengan jenis provisioning
        AND s.id IN (6, 7)  -- Hanya sektor Slawi dan Tegal
        GROUP BY s.id, s.sektor
    )
    SELECT 
        td.service_area,  -- Gantikan dengan 'service_area'
        td.nama_sektor,
        td.total_teknisi,
        td.provisioning,
        td.total_teknisi AS total,
        td.tek_hi,
        ROUND((td.tek_hi * 100.0 / NULLIF(td.total_teknisi, 0)), 0) AS tgt_80,
        COALESCE(pd.INDIHOME_AO, 0) AS INDIHOME_AO,
        COALESCE(pd.INDIHOME_MO, 0) AS INDIHOME_MO,
        COALESCE(pd.INDIHOME_PDA, 0) AS INDIHOME_PDA,
        COALESCE(pd.INDIHOME_UNSC, 0) AS INDIHOME_UNSC,
        COALESCE(pd.INDIBIZ_AO, 0) AS INDIBIZ_AO,
        COALESCE(pd.INDIBIZ_MO, 0) AS INDIBIZ_MO,
        COALESCE(pd.INDIBIZ_PDA, 0) AS INDIBIZ_PDA,
        COALESCE(pd.INDIBIZ_UNSC, 0) AS INDIBIZ_UNSC,
        COALESCE(pd.DATIN_AO, 0) AS DATIN_AO,
        COALESCE(pd.DATIN_MO, 0) AS DATIN_MO,
        COALESCE(pd.DATIN_UNSC, 0) AS DATIN_UNSC,
        COALESCE(pd.ORBIT_AO, 0) AS ORBIT_AO
    FROM teknisi_data td
    LEFT JOIN produktivitas_data pd ON td.nama_sektor = pd.nama_sektor
    ";

        // Menambahkan debug untuk memeriksa SQL dan parameter yang digunakan
        log_message('debug', 'SQL Query: ' . $sql);
        log_message('debug', 'Tanggal yang digunakan: ' . $tanggal);

        // Menggunakan Query Binding untuk keamanan
        $query = $this->db->query($sql, [$tanggal, $tanggal]);

        // Mengecek apakah query berhasil dijalankan
        if ($query === FALSE) {
            log_message('error', 'Query gagal dijalankan: ' . $this->db->last_query());
        }

        // Mengecek hasil query
        $result = $query->result_array();
        if (empty($result)) {
            log_message('error', 'Hasil query kosong.');
        } else {
            log_message('debug', 'Hasil query: ' . print_r($result, true));
        }

        return $result;
    }
}
