<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Daily_model extends CI_Model
{
    private $table = 'tb_order'; // Nama tabel order utama

    public function __construct()
    {
        parent::__construct();
    }

    // public function get_daily_productivity($sektor, $tanggal)
    // {
    //     $this->db->select('
    //         teknisi.nik_teknisi,
    //         teknisi.nama_teknisi,
    //         COALESCE(MAX(tb_jadwal.status), "M") AS status_jadwal, 
    //         SUM(CASE WHEN jenis_order.id = 1 THEN jenis_order.point ELSE 0 END) AS REG,
    //         SUM(CASE WHEN jenis_order.id = 2 THEN jenis_order.point ELSE 0 END) AS SQM,
    //         SUM(CASE WHEN jenis_order.id = 3 THEN jenis_order.point ELSE 0 END) AS US,
    //         SUM(CASE WHEN jenis_order.id = 4 THEN jenis_order.point ELSE 0 END) AS INFRA,
    //         SUM(CASE WHEN jenis_order.id = 5 THEN jenis_order.point ELSE 0 END) AS PRED,
    //         SUM(CASE WHEN jenis_order.id = 6 THEN jenis_order.point ELSE 0 END) AS BENJAR,
    //         SUM(COALESCE(jenis_order.point, 0)) AS total_prod
    //     ', false);

    //     $this->db->from('tb_jadwal');
    //     $this->db->join('teknisi', 'teknisi.nik_teknisi = tb_jadwal.nik_teknisi AND tb_jadwal.tgl = ' . $this->db->escape($tanggal), 'left');
    //     $this->db->join('tb_order', 'teknisi.nik_teknisi = tb_order.nik_teknisi AND tb_order.closed_date = ' . $this->db->escape($tanggal), 'left');
    //     $this->db->join('jenis_order', 'tb_order.jenis_order = jenis_order.id', 'left');
    //     $this->db->where('teknisi.sektor', $sektor);
    //     $this->db->group_by(['teknisi.nik_teknisi', 'teknisi.nama_teknisi']);
    //     $this->db->order_by('total_prod', 'DESC');

    //     $query = $this->db->get();
    //     return $query->result_array();
    // }

    // public function get_daily_productivity($sektor, $tanggal)
    // {
    //     // Subquery untuk mendapatkan total point dan status per teknisi pada tanggal tersebut
    //     $this->db->select('
    //     tb_order.nik_teknisi,
    //     teknisi.nama_teknisi,
    //     COALESCE(MAX(tb_jadwal.status), "M") AS status_jadwal,
    //     COALESCE(SUM(CASE WHEN jenis_order.id = 1 THEN jenis_order.point ELSE 0 END), 0) AS REG,
    //     COALESCE(SUM(CASE WHEN jenis_order.id = 2 THEN jenis_order.point ELSE 0 END), 0) AS SQM,
    //     COALESCE(SUM(CASE WHEN jenis_order.id = 3 THEN jenis_order.point ELSE 0 END), 0) AS US,
    //     COALESCE(SUM(CASE WHEN jenis_order.id = 4 THEN jenis_order.point ELSE 0 END), 0) AS INFRA,
    //     COALESCE(SUM(CASE WHEN jenis_order.id = 5 THEN jenis_order.point ELSE 0 END), 0) AS PRED,
    //     COALESCE(SUM(CASE WHEN jenis_order.id = 6 THEN jenis_order.point ELSE 0 END), 0) AS BENJAR,
    //     COALESCE(SUM(COALESCE(jenis_order.point, 0)), 0) AS total_prod
    // ', false);

    //     $this->db->from('tb_order'); // Gunakan tb_order sebagai tabel utama
    //     $this->db->join('teknisi', 'teknisi.nik_teknisi = tb_order.nik_teknisi', 'left');
    //     $this->db->join('jenis_order', 'tb_order.jenis_order = jenis_order.id', 'left');
    //     $this->db->join('tb_jadwal', 'teknisi.nik_teknisi = tb_jadwal.nik_teknisi AND tb_jadwal.tgl = ' . $this->db->escape($tanggal), 'left');

    //     $this->db->where('DATE(tb_order.closed_date)', $tanggal);
    //     $this->db->where('teknisi.sektor', $sektor);

    //     $this->db->group_by(['tb_order.nik_teknisi', 'teknisi.nama_teknisi']);
    //     $this->db->order_by('total_prod', 'DESC');

    //     $query = $this->db->get();

    //     // Debugging: Cetak query yang dijalankan
    //     log_message('debug', $this->db->last_query());

    //     $result = $query->result_array();

    //     // Mengambil teknisi dengan status 'M' berdasarkan tanggal yang dipilih di tb_jadwal
    //     $this->db->select('tb_jadwal.nik_teknisi, teknisi.nama_teknisi');  // Menambahkan alias untuk nik_teknisi
    //     $this->db->from('tb_jadwal');
    //     $this->db->join('teknisi', 'teknisi.nik_teknisi = tb_jadwal.nik_teknisi');
    //     $this->db->where('tb_jadwal.tgl', $tanggal);
    //     $this->db->where('teknisi.sektor', $sektor);
    //     $this->db->where('COALESCE(tb_jadwal.status, "M") = "M"');
    //     $techniciansWithMStatus = $this->db->get()->result_array();

    //     // Menambahkan teknisi dengan status 'M' yang tidak ada data order
    //     foreach ($techniciansWithMStatus as $tech) {
    //         $found = false;

    //         // Periksa apakah teknisi sudah ada dalam hasil
    //         foreach ($result as &$row) {
    //             if ($row['nik_teknisi'] === $tech['nik_teknisi']) {
    //                 $found = true;
    //                 break;
    //             }
    //         }

    //         // Jika teknisi belum ada, tambahkan dengan status 'M' dan nilai 0 untuk semua order
    //         if (!$found) {
    //             $result[] = [
    //                 'nik_teknisi' => $tech['nik_teknisi'],
    //                 'status_jadwal' => 'M',
    //                 'REG' => 0,
    //                 'SQM' => 0,
    //                 'US' => 0,
    //                 'INFRA' => 0,
    //                 'PRED' => 0,
    //                 'BENJAR' => 0,
    //                 'total_prod' => 0,
    //                 'nama_teknisi' => $tech['nama_teknisi'],  // Menambahkan nama teknisi jika diperlukan
    //             ];
    //         }
    //     }

    //     return $result;
    // }

    public function get_daily_productivity($sektor, $tanggal)
    {
        // Subquery untuk mendapatkan total point dan status per teknisi pada tanggal tersebut
        $this->db->select('
        tb_order.nik_teknisi,
        teknisi.nama_teknisi,
        COALESCE(MAX(tb_jadwal.status), "M") AS status_jadwal,
        COALESCE(SUM(CASE WHEN jenis_order.id = 1 THEN jenis_order.point ELSE 0 END), 0) AS REG,
        COALESCE(SUM(CASE WHEN jenis_order.id = 2 THEN jenis_order.point ELSE 0 END), 0) AS SQM,
        COALESCE(SUM(CASE WHEN jenis_order.id = 3 THEN jenis_order.point ELSE 0 END), 0) AS US,
        COALESCE(SUM(CASE WHEN jenis_order.id = 4 THEN jenis_order.point ELSE 0 END), 0) AS INFRA,
        COALESCE(SUM(CASE WHEN jenis_order.id = 5 THEN jenis_order.point ELSE 0 END), 0) AS PRED,
        COALESCE(SUM(CASE WHEN jenis_order.id = 6 THEN jenis_order.point ELSE 0 END), 0) AS BENJAR,
        COALESCE(SUM(COALESCE(jenis_order.point, 0)), 0) AS total_prod
    ', false);

        $this->db->from('tb_order');
        $this->db->join('teknisi', 'teknisi.nik_teknisi = tb_order.nik_teknisi', 'left');
        $this->db->join('jenis_order', 'tb_order.jenis_order = jenis_order.id', 'left');
        $this->db->join('tb_jadwal', 'teknisi.nik_teknisi = tb_jadwal.nik_teknisi AND tb_jadwal.tgl = ' . $this->db->escape($tanggal), 'left');

        $this->db->where('DATE(tb_order.closed_date)', $tanggal);
        $this->db->where('teknisi.sektor', $sektor);
        $this->db->where('teknisi.jenis !=', 'provisioning'); // 🔥 Filter tambahan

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
        $this->db->where('teknisi.jenis !=', 'provisioning'); // 🔥 Filter tambahan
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
                    'REG'           => 0,
                    'SQM'           => 0,
                    'US'            => 0,
                    'INFRA'         => 0,
                    'PRED'          => 0,
                    'BENJAR'        => 0,
                    'total_prod'    => 0,
                    'nama_teknisi'  => $tech['nama_teknisi'],
                ];
            }
        }

        return $result;
    }

    // public function get_daily_productivity_pivot($bulan, $tahun)
    // {
    //     $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
    //     $days = range(1, $jumlah_hari); // Daftar hari dalam sebulan

    //     // Pilihan kolom untuk pivot (hitung total dan jumlah teknisi untuk perhitungan manual)
    //     $pivotColumns = [];
    //     foreach ($days as $day) {
    //         $pivotColumns[] = "
    //         SUM(CASE WHEN x.day = {$day} THEN x.total_point ELSE 0 END) AS 'total_{$day}',
    //         COUNT(DISTINCT CASE WHEN x.day = {$day} THEN teknisi.nik_teknisi END) AS 'count_{$day}'
    //     ";
    //     }

    //     $this->db->select("
    //     sektor.sektor AS sektor,
    //     " . implode(", ", $pivotColumns) . "
    // ", false);

    //     $this->db->from('sektor');
    //     $this->db->join('teknisi', 'sektor.id = teknisi.sektor', 'left');
    //     $this->db->join(
    //         "
    //     (SELECT 
    //         tb_order.nik_teknisi,
    //         DAY(tb_order.closed_date) AS day,
    //         SUM(jenis_order.point) AS total_point
    //     FROM tb_order
    //     JOIN jenis_order ON tb_order.jenis_order = jenis_order.id
    //     WHERE MONTH(tb_order.closed_date) = {$bulan} 
    //       AND YEAR(tb_order.closed_date) = {$tahun}
    //     GROUP BY tb_order.nik_teknisi, DATE(tb_order.closed_date)
    //     ) x",
    //         'teknisi.nik_teknisi = x.nik_teknisi',
    //         'left'
    //     );

    //     $this->db->group_by('sektor.sektor');
    //     $this->db->order_by('sektor.sektor', 'ASC');

    //     $queryResult = $this->db->get()->result_array();

    //     $finalData = [];
    //     $wilsusData = []; // Tempat menyimpan data WILSUS sebelum dijumlahkan

    //     foreach ($queryResult as $row) {
    //         $sektor = $row['sektor'];
    //         $dataRow = ['sektor' => $sektor];

    //         foreach ($days as $day) {
    //             $totalKey = "total_{$day}";
    //             $countKey = "count_{$day}";

    //             // Pastikan tidak membagi dengan 0
    //             if ($row[$countKey] > 0) {
    //                 $dataRow[$day] = number_format($row[$totalKey] / $row[$countKey], 2);
    //             } else {
    //                 $dataRow[$day] = '-';
    //             }

    //             // Simpan data untuk WILSUS jika sektor adalah PEKALONGAN 1 atau PEKALONGAN 2
    //             if (in_array($sektor, ['PEKALONGAN 1', 'PEKALONGAN 2'])) {
    //                 if (!isset($wilsusData[$day])) {
    //                     $wilsusData[$day] = 0;
    //                 }
    //                 $wilsusData[$day] += ($row[$countKey] > 0) ? ($row[$totalKey] / $row[$countKey]) : 0;
    //             }
    //         }

    //         $finalData[] = $dataRow;
    //     }

    //     // Tambahkan baris WILSUS
    //     $wilsusRow = ['sektor' => 'WITEL PEKALONGAN'];
    //     foreach ($days as $day) {
    //         $wilsusRow[$day] = isset($wilsusData[$day]) ? number_format($wilsusData[$day], 2) : '-';
    //     }
    //     $finalData[] = $wilsusRow;

    //     return $finalData;
    // }

    // public function get_daily_productivity_pivot($bulan, $tahun)
    // {
    //     $jumlah_hari = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);
    //     $days = range(1, $jumlah_hari); // Daftar hari dalam sebulan

    //     // Pilihan kolom untuk pivot (hitung total dan jumlah teknisi untuk perhitungan manual)
    //     $pivotColumns = [];
    //     foreach ($days as $day) {
    //         $pivotColumns[] = "
    //         ROUND(
    //             SUM(CASE WHEN DAY(o.closed_date) = {$day} THEN jo.point ELSE 0 END) /
    //             NULLIF(
    //                 (SELECT COUNT(DISTINCT j.nik_teknisi)
    //                  FROM tb_jadwal j
    //                  WHERE j.status = 'M'
    //                    AND DAY(j.tgl) = {$day}
    //                    AND j.nik_teknisi IN (SELECT t.nik_teknisi FROM teknisi t WHERE t.sektor = sektor.id)  -- Correct reference to 'sektor.id'
    //                 ), 0
    //             ), 2
    //         ) AS '{$day}_avg'
    //     ";
    //     }

    //     $this->db->select("
    //     sektor.sektor AS sektor,
    //     " . implode(", ", $pivotColumns) . "
    // ", false);

    //     $this->db->from('sektor');
    //     $this->db->join('teknisi t', 'sektor.id = t.sektor', 'left');
    //     $this->db->join('tb_order o', 't.nik_teknisi = o.nik_teknisi', 'left');
    //     $this->db->join('jenis_order jo', 'o.jenis_order = jo.id', 'left');
    //     $this->db->where('MONTH(o.closed_date)', $bulan);
    //     $this->db->where('YEAR(o.closed_date)', $tahun);

    //     $this->db->group_by('sektor.sektor');
    //     $this->db->order_by('sektor.sektor', 'ASC');

    //     $queryResult = $this->db->get()->result_array();

    //     $finalData = [];
    //     $witelData = []; // Tempat menyimpan total WITEL PEKALONGAN
    //     $sektorCount = 0; // Jumlah sektor yang ada

    //     foreach ($queryResult as $row) {
    //         $sektor = $row['sektor'];
    //         $dataRow = ['sektor' => $sektor];

    //         foreach ($days as $day) {
    //             $dayAvgKey = "{$day}_avg";

    //             // Pastikan tidak membagi dengan 0
    //             if (isset($row[$dayAvgKey]) && $row[$dayAvgKey] !== null) {
    //                 $dataRow[$day] = number_format($row[$dayAvgKey], 2);
    //             } else {
    //                 $dataRow[$day] = '-';
    //             }

    //             // Simpan total untuk semua sektor agar bisa dihitung rata-ratanya
    //             if (!isset($witelData[$day])) {
    //                 $witelData[$day] = 0;
    //             }
    //             $witelData[$day] += (isset($row[$dayAvgKey]) && $row[$dayAvgKey] !== null) ? $row[$dayAvgKey] : 0;
    //         }

    //         $sektorCount++; // Hitung jumlah sektor
    //         $finalData[] = $dataRow;
    //     }

    //     // Tambahkan baris WITEL PEKALONGAN (rata-rata dari semua sektor)
    //     if ($sektorCount > 0) {
    //         $witelRow = ['sektor' => 'WITEL PEKALONGAN'];
    //         foreach ($days as $day) {
    //             // Rata-rata untuk WITEL PEKALONGAN
    //             $witelRow[$day] = number_format($witelData[$day] / $sektorCount, 2);
    //         }
    //         $finalData[] = $witelRow;
    //     }

    //     return $finalData;
    // }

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
                   AND t2.jenis != 'provisioning'  -- 🔥 Filter tambahan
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
        $this->db->join('teknisi t', 'sektor.id = t.sektor AND t.jenis != "provisioning"', 'left'); // 🔥 Filter tambahan di JOIN
        $this->db->join('tb_order o', 't.nik_teknisi = o.nik_teknisi', 'left');
        $this->db->join('jenis_order jo', 'o.jenis_order = jo.id', 'left');
        $this->db->where('MONTH(o.closed_date)', $bulan);
        $this->db->where('YEAR(o.closed_date)', $tahun);

        $this->db->group_by('sektor.sektor');
        $this->db->order_by('sektor.sektor', 'ASC');

        $queryResult = $this->db->get()->result_array();

        $finalData = [];
        $witelData = []; // Tempat menyimpan total WITEL PEKALONGAN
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
                if (!isset($witelData[$day])) {
                    $witelData[$day] = 0;
                }
                $witelData[$day] += (isset($row[$dayAvgKey]) && $row[$dayAvgKey] !== null) ? $row[$dayAvgKey] : 0;
            }

            $sektorCount++; // Hitung jumlah sektor
            $finalData[] = $dataRow;
        }

        // Tambahkan baris WITEL PEKALONGAN (rata-rata dari semua sektor)
        if ($sektorCount > 0) {
            $witelRow = ['sektor' => 'WITEL PEKALONGAN'];
            foreach ($days as $day) {
                // Rata-rata untuk WITEL PEKALONGAN
                $witelRow[$day] = number_format($witelData[$day] / $sektorCount, 2);
            }
            $finalData[] = $witelRow;
        }

        return $finalData;
    }
}
