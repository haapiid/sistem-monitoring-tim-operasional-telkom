<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Provdaily extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Provdaily_model');
        $this->load->helper(['url', 'form']);
        $this->load->library('session'); // Pastikan session dimuat
    }

    public function index()
    {
        $data['judul'] = 'Daily Prov';

        // Ambil input dari form (sektor dan tanggal)
        $sektor = $this->input->get('sektor') ?? 'all';
        $tanggal = $this->input->get('tanggal') ?? date('Y-m-d');

        // Validasi format tanggal (YYYY-MM-DD)
        if (!preg_match('/^\d{4}-\d{2}-\d{2}$/', $tanggal)) {
            $tanggal = date('Y-m-d'); // Default ke hari ini jika invalid
        }

        // Ambil data produktivitas dari model
        $productivity = $this->Provdaily_model->get_productivity_pivot($sektor, $tanggal);
        $data['productivity'] = $productivity;

        // Cek jika data kosong
        if (empty($productivity)) {
            $data['message'] = 'Tidak ada data untuk sektor dan tanggal tersebut.';
        }

        // Hitung total teknisi
        $total_teknisi = count($productivity);

        // Hitung total produksi (hindari undefined index)
        $total_prod = array_sum(array_column($productivity, 'total_prod'));

        // Hitung rata-rata produksi per teknisi (pastikan tidak bagi 0)
        $avg_total_prod = ($total_teknisi > 0) ? ($total_prod / $total_teknisi) : 0;

        // Simpan ke session
        $this->session->set_userdata('daily_productivity', [
            'sektor' => $sektor,
            'tanggal' => $tanggal,
            'total_prod' => $total_prod,
            'total_teknisi' => $total_teknisi,
            'avg_total_prod' => $avg_total_prod
        ]);

        // Kirim data ke view
        $data['sektor'] = $sektor;
        $data['tanggal'] = $tanggal;
        $data['avg_total_prod'] = $avg_total_prod;

        // Load view
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/prov/daily/index', $data);
        $this->load->view('templates/footer');
    }
}
