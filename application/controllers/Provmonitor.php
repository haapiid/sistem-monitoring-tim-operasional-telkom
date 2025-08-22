<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Provmonitor extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Monitor_model');
        $this->load->helper(['url', 'form']);
        $this->load->library('session');
    }

    public function index()
    {
        $data['judul'] = 'Prov Monitor';

        // Ambil parameter tanggal dari input GET (jika ada), atau gunakan tanggal hari ini
        $tanggal = $this->input->get('tanggal') ? $this->input->get('tanggal') : date('Y-m-d');

        // Validasi format tanggal (Y-m-d)
        if (!$this->validate_date($tanggal)) {
            $tanggal = date('Y-m-d'); // Kembali ke tanggal hari ini jika format tidak valid
            $data['error'] = 'Format tanggal tidak valid. Data ditampilkan untuk hari ini.';
        }

        // Ambil data monitoring provisioning
        $data['monitoring'] = $this->Monitor_model->get_monitoring_data_prov($tanggal);
        $data['tanggal'] = $tanggal; // Kirim tanggal ke view untuk ditampilkan

        // Load tampilan
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/prov/monitor/index', $data);
        $this->load->view('templates/footer');
    }

    // Fungsi untuk validasi format tanggal
    private function validate_date($date, $format = 'Y-m-d')
    {
        $d = DateTime::createFromFormat($format, $date);
        return $d && $d->format($format) === $date;
    }

    // 🔥 Endpoint untuk ambil data monitoring provisioning
    public function get_monitoring_data_prov()
    {
        $tanggal = $this->input->get('tanggal'); // Ambil tanggal dari parameter GET

        if (!$tanggal) {
            // ⚠️ Validasi jika tanggal kosong
            echo json_encode(['status' => 'error', 'message' => 'Tanggal harus diisi.']);
            return;
        }

        // Menambahkan validasi format tanggal jika diperlukan
        if (!strtotime($tanggal)) {
            echo json_encode(['status' => 'error', 'message' => 'Format tanggal tidak valid.']);
            return;
        }

        // Menjalankan fungsi model untuk mendapatkan data
        $data = $this->Monitor_model->get_monitoring_data_prov($tanggal);

        if (empty($data)) {
            // Jika tidak ada data
            echo json_encode(['status' => 'error', 'message' => 'Data tidak ditemukan.']);
        } else {
            // ✅ Mengembalikan data dalam format JSON
            echo json_encode(['status' => 'success', 'data' => $data]);
        }
    }
}
