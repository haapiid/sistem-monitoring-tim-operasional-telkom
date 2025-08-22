<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Provdaily_model extends CI_Model
{
    private $table = 'tb_order'; // Nama tabel utama

    public function __construct()
    {
        parent::__construct();
    }

    public function get_productivity_pivot($sektor, $tanggal)
    {
        // Subquery untuk mendapatkan total point dan status per teknisi pada tanggal tersebut
        $this->db->select('
        tb_order.nik_teknisi,
        teknisi.nama_teknisi,
        COALESCE(MAX(tb_jadwal.status), "M") AS status_jadwal,
        COALESCE(SUM(CASE WHEN jenis_order.id = 7 THEN jenis_order.point ELSE 0 END), 0) AS INDIHOME_AO,
        COALESCE(SUM(CASE WHEN jenis_order.id = 8 THEN jenis_order.point ELSE 0 END), 0) AS INDIHOME_MO,
        COALESCE(SUM(CASE WHEN jenis_order.id = 9 THEN jenis_order.point ELSE 0 END), 0) AS INDIHOME_PDA,
        COALESCE(SUM(CASE WHEN jenis_order.id = 10 THEN jenis_order.point ELSE 0 END), 0) AS INDIHOME_UNSC,
        COALESCE(SUM(CASE WHEN jenis_order.id = 11 THEN jenis_order.point ELSE 0 END), 0) AS INDIBIZ_AO,
        COALESCE(SUM(CASE WHEN jenis_order.id = 12 THEN jenis_order.point ELSE 0 END), 0) AS INDIBIZ_MO,
        COALESCE(SUM(CASE WHEN jenis_order.id = 13 THEN jenis_order.point ELSE 0 END), 0) AS INDIBIZ_PDA,
        COALESCE(SUM(CASE WHEN jenis_order.id = 14 THEN jenis_order.point ELSE 0 END), 0) AS INDIBIZ_UNSC,
        COALESCE(SUM(CASE WHEN jenis_order.id = 15 THEN jenis_order.point ELSE 0 END), 0) AS DATIN_AO,
        COALESCE(SUM(CASE WHEN jenis_order.id = 16 THEN jenis_order.point ELSE 0 END), 0) AS DATIN_MO,
        COALESCE(SUM(CASE WHEN jenis_order.id = 17 THEN jenis_order.point ELSE 0 END), 0) AS DATIN_UNSC,
        COALESCE(SUM(CASE WHEN jenis_order.id = 18 THEN jenis_order.point ELSE 0 END), 0) AS ORBIT_AO,
        COALESCE(SUM(COALESCE(jenis_order.point, 0)), 0) AS total_prod
    ', false);

        $this->db->from('tb_order');
        $this->db->join('teknisi', 'teknisi.nik_teknisi = tb_order.nik_teknisi', 'left');
        $this->db->join('jenis_order', 'tb_order.jenis_order = jenis_order.id', 'left');
        $this->db->join('tb_jadwal', 'teknisi.nik_teknisi = tb_jadwal.nik_teknisi AND tb_jadwal.tgl = ' . $this->db->escape($tanggal), 'left');

        $this->db->where('DATE(tb_order.closed_date)', $tanggal);
        $this->db->where('teknisi.sektor', $sektor);
        $this->db->where('teknisi.jenis', 'provisioning'); // Hanya teknisi dengan jenis 'provisioning'

        $this->db->group_by(['tb_order.nik_teknisi', 'teknisi.nama_teknisi']);
        $this->db->order_by('total_prod', 'DESC');

        $query = $this->db->get();

        // Debugging: Cetak query yang dijalankan
        log_message('debug', $this->db->last_query());

        $result = $query->result_array();

        // 🔄 Mengambil teknisi dengan status 'M' yang tidak memiliki data order
        $this->db->select('tb_jadwal.nik_teknisi, teknisi.nama_teknisi');
        $this->db->from('tb_jadwal');
        $this->db->join('teknisi', 'teknisi.nik_teknisi = tb_jadwal.nik_teknisi');
        $this->db->where('tb_jadwal.tgl', $tanggal);
        $this->db->where('teknisi.sektor', $sektor);
        $this->db->where('teknisi.jenis', 'provisioning'); // Hanya teknisi dengan jenis 'provisioning'
        $this->db->where('COALESCE(tb_jadwal.status, "M") = "M"');
        $techniciansWithMStatus = $this->db->get()->result_array();

        // 🚀 Menambahkan teknisi dengan status 'M' yang tidak ada data order
        foreach ($techniciansWithMStatus as $tech) {
            $found = false;
            foreach ($result as &$row) {
                if ($row['nik_teknisi'] === $tech['nik_teknisi']) {
                    $found = true;
                    break;
                }
            }

            if (!$found) {
                $result[] = [
                    'nik_teknisi'   => $tech['nik_teknisi'],
                    'status_jadwal' => 'M',
                    'INDIHOME_AO'   => 0,
                    'INDIHOME_MO'   => 0,
                    'INDIHOME_PDA'  => 0,
                    'INDIHOME_UNSC' => 0,
                    'INDIBIZ_AO'    => 0,
                    'INDIBIZ_MO'    => 0,
                    'INDIBIZ_PDA'   => 0,
                    'INDIBIZ_UNSC'  => 0,
                    'DATIN_AO'      => 0,
                    'DATIN_MO'      => 0,
                    'DATIN_UNSC'    => 0,
                    'ORBIT_AO'      => 0,
                    'total_prod'    => 0,
                    'nama_teknisi'  => $tech['nama_teknisi'],
                ];
            }
        }

        return $result;
    }

    public function get_daily_productivity_pivot($bulan, $tahun)
    {
        $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
        $days = range(1, $jumlah_hari); // Daftar hari dalam sebulan

        // Pilihan kolom untuk pivot (hitung total dan jumlah teknisi untuk perhitungan manual)
        $pivotColumns = [];
        foreach ($days as $day) {
            $pivotColumns[] = "
        ROUND(
            SUM(CASE WHEN DAY(o.closed_date) = {$day} THEN jo.point ELSE 0 END) /
            NULLIF(
                (SELECT COUNT(DISTINCT j.nik_teknisi)
                 FROM tb_jadwal j
                 JOIN teknisi t2 ON j.nik_teknisi = t2.nik_teknisi
                 WHERE j.status = 'M'
                   AND DAY(j.tgl) = {$day}
                   AND t2.sektor = sektor.id
                   AND t2.jenis = 'provisioning'
                ), 0
            ), 2
        ) AS '{$day}_avg'
        ";
        }

        $this->db->select("
        sektor.sektor AS sektor,
        " . implode(", ", $pivotColumns) . "
    ", false);

        $this->db->from('sektor');
        $this->db->join('teknisi t', 'sektor.id = t.sektor AND t.jenis = "provisioning"', 'left'); // 🔥 Filter tambahan di JOIN
        $this->db->join('tb_order o', 't.nik_teknisi = o.nik_teknisi', 'left');
        $this->db->join('jenis_order jo', 'o.jenis_order = jo.id', 'left');
        $this->db->where('MONTH(o.closed_date)', $bulan);
        $this->db->where('YEAR(o.closed_date)', $tahun);

        // Menambahkan kondisi untuk sektor Slawi dan Tegal saja
        $this->db->where_in('sektor.sektor', ['Slawi', 'Tegal']);

        $this->db->group_by('sektor.sektor');
        $this->db->order_by('sektor.sektor', 'ASC');

        $queryResult = $this->db->get()->result_array();

        $finalData = [];
        $sektorCount = 0; // Jumlah sektor yang ada

        foreach ($queryResult as $row) {
            $sektor = $row['sektor'];
            $dataRow = ['sektor' => $sektor];

            foreach ($days as $day) {
                $dayAvgKey = "{$day}_avg";

                // Pastikan tidak membagi dengan 0
                if (isset($row[$dayAvgKey]) && $row[$dayAvgKey] !== null) {
                    $dataRow[$day] = number_format($row[$dayAvgKey], 2);
                } else {
                    $dataRow[$day] = '-';
                }

                // Simpan total untuk semua sektor agar bisa dihitung rata-ratanya
                $witelData[$day] = ($witelData[$day] ?? 0) + ($row[$dayAvgKey] ?? 0);
            }

            $sektorCount++; // Hitung jumlah sektor
            $finalData[] = $dataRow;
        }

        return $finalData;
    }
}
