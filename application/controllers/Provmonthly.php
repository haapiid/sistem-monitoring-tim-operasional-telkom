<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Provmonthly extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        // Load model Provdaily_model
        $this->load->model('Provdaily_model');
    }

    public function index()
    {
        $data['judul'] = 'Prov Monthly';

        // Ambil bulan dan tahun sekarang (atau bisa dari inputan user)
        $bulan = date('m');
        $tahun = date('Y');

        // Panggil fungsi dari model
        $data['productivity'] = $this->Provdaily_model->get_daily_productivity_pivot($bulan, $tahun);

        // Load tampilan dan kirim data
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/prov/monthly/index', $data); // Data dikirim ke view
        $this->load->view('templates/footer');
    }
    public function get_productivity_data()
    {
        $bulan = $this->input->get('bulan'); // Format: YYYY-MM
        $tahun = substr($bulan, 0, 4);
        $bulan = substr($bulan, 5, 2);

        // Load model
        $this->load->model('Provdaily_model');
        $data = $this->Provdaily_model->get_daily_productivity_pivot($bulan, $tahun);

        echo json_encode($data); // Kirim data dalam format JSON
    }
}
