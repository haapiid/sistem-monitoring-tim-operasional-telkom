<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Produktivitas extends MY_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model('Produktivitas_model');
    }

    public function daily($tanggal = '2025-02-01', $sektor = 'Tegal') {
        $data['daily_report'] = $this->Produktivitas_model->getDailyReport($tanggal, $sektor);
        $this->load->view('produktifitas/daily', $data);
    }

    public function monthly($bulan = 2, $tahun = 2025) {
        $data['monthly_report'] = $this->Produktivitas_model->getMonthlyReport($bulan, $tahun);
        $this->load->view('produktifitas/monthly', $data);
    }
}
?>
