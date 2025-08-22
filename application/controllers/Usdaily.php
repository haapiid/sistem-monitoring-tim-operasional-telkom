<?php

defined('BASEPATH') or exit('No direct script access allowed');

class Usdaily extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Usdaily_model');
        $this->load->helper(['url', 'form']);
        $this->load->library('session'); // Memastikan library session dimuat
    }

    public function index()
    {
        // Ambil parameter tanggal dari input GET, gunakan tanggal hari ini jika tidak ada input
        $tanggal = $this->input->get('tanggal', TRUE) ? $this->input->get('tanggal', TRUE) : date('Y-m-d');

        // Validasi format tanggal (YYYY-MM-DD)
        if (!$this->validate_date($tanggal)) {
            show_error('Format tanggal tidak valid. Harus dalam format YYYY-MM-DD.', 400);
        }

        // Data untuk view
        $data = [
            'judul' => 'UNSPEC Daily',
            'unspecData' => $this->Usdaily_model->get_unspec_daily($tanggal)
        ];

        // Cek apakah data kosong
        if (empty($data['unspecData'])) {
            $data['pesan'] = 'Tidak ada data untuk tanggal ' . $tanggal;
        }

        // Load views
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('usmaster/usdaily/index', $data);
        $this->load->view('templates/footer');
    }

    // Fungsi validasi format tanggal (YYYY-MM-DD)
    private function validate_date($date)
    {
        return (bool) preg_match("/^\d{4}-\d{2}-\d{2}$/", $date);
    }
}
