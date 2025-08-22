<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Monthly extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Daily_model');
    }

    public function index()
    {
        // Ambil bulan dan tahun dari request (default: bulan & tahun saat ini)
        $bulan = $this->input->get('bulan') ?: date('m');
        $tahun = $this->input->get('tahun') ?: date('Y');

        // Hitung jumlah hari dalam bulan yang dipilih
        $daysInMonth = cal_days_in_month(CAL_GREGORIAN, $bulan, $tahun);

        // Ambil data produktivitas dari model
        $dataTable = $this->Daily_model->get_daily_productivity_pivot($bulan, $tahun);

        // Hitung rata-rata per hari
        $dailyAvg = $this->calculateDailyAverage($dataTable, $daysInMonth);

        // Kirim variabel ke view
        $data = [
            'judul'        => 'Monthly',
            'bulan'        => $bulan,
            'tahun'        => $tahun,
            'daysInMonth'  => $daysInMonth,
            'dataTable'    => $dataTable,
            'dailyAvg'     => $dailyAvg
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/dashboard/monthly/index', $data);
        $this->load->view('templates/footer');
    }

    private function calculateDailyAverage($dataTable, $daysInMonth)
    {
        // Pastikan data yang diterima valid
        if (!is_array($dataTable) || empty($dataTable)) {
            return array_fill(1, $daysInMonth, '-');
        }

        // Inisialisasi array total, jumlah per hari, dan data WILSUS
        $dailyTotals = array_fill(1, $daysInMonth, 0);
        $dailyCounts = array_fill(1, $daysInMonth, 0);
        $wilsusTotals = array_fill(1, $daysInMonth, 0); // Untuk total WILSUS
        $wilsusCounts = array_fill(1, $daysInMonth, 0); // Untuk menghitung jumlah sektor terkait WILSUS

        foreach ($dataTable as $row) {
            $sektor = $row['sektor'];

            foreach (range(1, $daysInMonth) as $day) {
                $dayKey = str_pad($day, 2, '0', STR_PAD_LEFT); // Format day (01, 02, ...)
                $value = $row[$dayKey] ?? '-';

                // Hitung total dan count hanya jika nilai adalah angka
                if (is_numeric($value)) {
                    $dailyTotals[$day] += $value;
                    $dailyCounts[$day]++;

                    // Jika sektor adalah PEKALONGAN 1 atau PEKALONGAN 2, tambahkan ke WILSUS
                    if (in_array($sektor, ['PEKALONGAN 1', 'PEKALONGAN 2'])) {
                        $wilsusTotals[$day] += $value;
                        $wilsusCounts[$day]++;
                    }
                }
            }
        }

        // Hitung rata-rata harian
        $dailyAvg = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $dateKey = str_pad($i, 2, '0', STR_PAD_LEFT);
            $dailyAvg[$dateKey] = ($dailyCounts[$i] > 0) ? number_format($dailyTotals[$i] / $dailyCounts[$i], 2) : '-';
        }

        // Hitung rata-rata untuk WILSUS
        $wilsusAvg = [];
        for ($i = 1; $i <= $daysInMonth; $i++) {
            $dateKey = str_pad($i, 2, '0', STR_PAD_LEFT);
            $wilsusAvg[$dateKey] = ($wilsusCounts[$i] > 0) ? number_format($wilsusTotals[$i] / $wilsusCounts[$i], 2) : '-';
        }

        // Tambahkan data WILSUS ke hasil akhir
        $dataTable[] = array_merge(['sektor' => 'WITEL PEKALONGAN'], $wilsusAvg);

        return $dataTable;
    }
}
