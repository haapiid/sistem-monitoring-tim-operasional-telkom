<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Daily extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Daily_model');
        $this->load->helper(['url', 'form']);
        $this->load->library('session'); // Pastikan session dimuat
    }

    public function index()
    {
        $data['judul'] = 'Daily Productivity';

        // Ambil input dari form (sektor dan tanggal)
        $sektor = $this->input->get('sektor') ?? 'all';
        $tanggal = $this->input->get('tanggal') ?? date('Y-m-d');

        // Ambil data dari model
        $productivity = $this->Daily_model->get_daily_productivity($sektor, $tanggal);
        $data['productivity'] = $productivity;

        // Cek jika data kosong
        if (empty($productivity)) {
            $data['message'] = 'Tidak ada data untuk sektor dan tanggal tersebut.';
        }

        // Hitung total teknisi dengan status 'M'
        $total_teknisi_m = count(array_filter($productivity, function ($p) {
            return $p['status_jadwal'] === 'M';
        }));

        // Hitung total produksi
        $total_prod = array_sum(array_column($productivity, 'total_prod'));

        // Hitung rata-rata produksi per teknisi 'M'
        $avg_total_prod = ($total_teknisi_m > 0) ? ($total_prod / $total_teknisi_m) : 0;

        // Simpan ke session
        $this->session->set_userdata('daily_productivity', [
            'sektor' => $sektor,
            'tanggal' => $tanggal,
            'total_prod' => $total_prod,
            'total_teknisi_m' => $total_teknisi_m,
            'avg_total_prod' => $avg_total_prod
        ]);

        // Kirim data ke view
        $data['sektor'] = $sektor;
        $data['tanggal'] = $tanggal;
        $data['avg_total_prod'] = $avg_total_prod;

        // Load view
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/daily/index', $data);
        $this->load->view('templates/footer');
    }
}
