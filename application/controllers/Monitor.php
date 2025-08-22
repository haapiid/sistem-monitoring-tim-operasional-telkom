<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Monitor extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Monitor_model');
    }

    public function index()
    {
        $data['judul'] = 'Monitoring';

        // Ambil parameter tanggal dari input GET (jika ada), atau gunakan tanggal hari ini
        $tanggal = $this->input->get('tanggal') ? $this->input->get('tanggal') : date('Y-m-d');

        // Validasi format tanggal (Y-m-d)
        if (!$this->validate_date($tanggal)) {
            $tanggal = date('Y-m-d'); // Kembali ke tanggal hari ini jika format tidak valid
            $data['error'] = 'Format tanggal tidak valid. Data ditampilkan untuk hari ini.';
        }

        // Ambil data monitoring
        $data['monitoring'] = $this->Monitor_model->get_monitoring_data($tanggal);
        $data['tanggal'] = $tanggal; // Kirim tanggal ke view untuk ditampilkan

        // Load tampilan
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/dashboard/monitor/index', $data);
        $this->load->view('templates/footer');
    }

    // Fungsi untuk validasi format tanggal
    private function validate_date($date, $format = 'Y-m-d')
    {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }
}
