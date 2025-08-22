<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Productivity extends MY_Controller
{

    public function index()
    {
        // Ambil bulan & tahun dari input GET atau gunakan bulan & tahun sekarang
        $bulan = $this->input->get("bulan") ?? date("m");
        $tahun = $this->input->get("tahun") ?? date("Y");

        // Ambil data dari model
        $prod_per_sector = $this->Productivity_model->get_prod_per_sector($bulan, $tahun);
        $total_prod_per_sector = $this->Productivity_model->get_total_prod_per_sector($bulan, $tahun);
        $avg_prod = $this->Productivity_model->get_avg_prod($bulan, $tahun);

        // Cegah error undefined variable
        $data = [
            "bulan" => $bulan,
            "tahun" => $tahun,
            "prod_per_sector" => $prod_per_sector ?? [],
            "total_prod_per_sector" => $total_prod_per_sector ?? [],
            "avg_prod" => $avg_prod ?? 0, // Set 0 jika NULL
        ];

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view("admin/dashboard/monthlyindex", $data);
        $this->load->view('templates/footer');
    }
}
