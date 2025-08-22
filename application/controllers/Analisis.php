<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Analisis extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Analisis_model');
        if (!$this->session->userdata('logged_in')) {
            redirect('auth/login');
        }
    }

    public function index()
    {
        $data = [
            'nama' => $this->session->userdata('nama'),
            'role' => $this->session->userdata('role'),
            'judul' => 'Analisis',
            'total_orders' => $this->Analisis_model->getTotalOrders(),
            'total_closing' => $this->Analisis_model->getTotalClosing(),
            'total_teknisi' => $this->Analisis_model->getTotalTeknisi(),
            'total_jadwal' => $this->Analisis_model->getTotalJadwal(),
            'total_sektor' => $this->Analisis_model->getTotalSektor(),
            'total_user' => $this->Analisis_model->getTotalUser(),
            'grafik_orders' => $this->Analisis_model->getOrdersPerMonth(),
            'sektorPerbulan' => $this->Analisis_model->getOrdersPerSektorPerMonth()
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/dashboard/analisis/index', $data);
        $this->load->view('templates/footer');
    }
}
