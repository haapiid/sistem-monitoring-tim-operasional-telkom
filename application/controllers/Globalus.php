<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Globalus extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Global_model');
        $this->load->helper(['url', 'form']);
        $this->load->library('session'); // Pastikan session dimuat
    }
    public function index()
    {
        $search = $this->input->get('search');
        $jenis_saldo = $this->input->get('jenis_saldo');
        $periode_awal = $this->input->get('periode_awal');
        $periode_akhir = $this->input->get('periode_akhir');

        $data['unspec_data'] = $this->Global_model->get_unspec_data($search, $jenis_saldo, $periode_awal, $periode_akhir);

        $data['judul'] = 'UNSPEC Global';

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('usmaster/global/index', $data);
        $this->load->view('templates/footer');
    }

    public function export_unspec_csv()
    {
        $this->load->helper('download');

        // Ambil parameter dari URL
        $periode_awal = $this->input->get('periode_awal');
        $periode_akhir = $this->input->get('periode_akhir');
        $jenis_saldo = $this->input->get('jenis_saldo');
        $search = $this->input->get('search');

        // Ambil data dengan query gabungan
        $data = $this->Global_model->get_unspec_data($search, $jenis_saldo, $periode_awal, $periode_akhir);

        if (empty($data)) {
            echo "Tidak ada data untuk diekspor.";
            return;
        }

        // Siapkan header CSV
        $header = array_keys($data[0]);
        $csv = implode(",", $header) . "\n";

        // Tambahkan baris-baris data
        foreach ($data as $row) {
            $csv .= '"' . implode('","', array_map(function ($item) {
                return str_replace('"', '""', $item); // escape kutip
            }, $row)) . '"' . "\n";
        }

        // Unduh file
        force_download('unspec_export_' . date('Ymd_His') . '.csv', $csv);
    }


    // public function update_status()
    // {
    //     $json_input = json_decode($this->input->raw_input_stream, true);
    //     log_message('debug', 'Data diterima: ' . print_r($json_input, true));

    //     $nd = isset($json_input['nd']) ? trim($json_input['nd']) : null;
    //     $status = isset($json_input['status']) ? trim($json_input['status']) : null;

    //     if (!empty($nd) && !empty($status)) {
    //         $this->load->model('Global_model');
    //         $update = $this->Global_model->update_status($nd, $status);

    //         if ($update) {
    //             log_message('debug', "Update berhasil: ND={$nd}, Status={$status}");
    //             echo json_encode(['success' => true, 'message' => 'Status updated successfully']);
    //         } else {
    //             log_message('error', "Gagal update: ND={$nd}");
    //             echo json_encode(['success' => false, 'message' => 'Failed to update status']);
    //         }
    //     } else {
    //         log_message('error', 'Data tidak lengkap atau kosong: ' . print_r($json_input, true));
    //         echo json_encode(['success' => false, 'message' => 'Invalid input']);
    //     }
    // }

    public function export()
    {
        $search = $this->input->get('search');
        $jenis_saldo = $this->input->get('jenis_saldo');

        $data = $this->Unspec_model->get_unspec_data($search, $jenis_saldo);

        header("Content-type: application/vnd.ms-excel");
        header("Content-Disposition: attachment; filename=unspec_data.xls");

        $output = fopen("php://output", "w");
        fputcsv($output, array_keys($data[0]));

        foreach ($data as $row) {
            fputcsv($output, $row);
        }

        fclose($output);
    }

    public function get_teknisi()
    {
        $data = $this->Global_model->get_teknisi();
        echo json_encode($data);
    }

    // Ambil data subsegclose
    public function get_subsegclose()
    {
        $data = $this->Global_model->get_subsegclose();
        echo json_encode($data);
    }

    // Update status
    public function update_status()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $this->Global_model->update_status($input['nd'], $input['status']);
        echo json_encode(['status' => 'success']);
    }

    // Update teknisi
    public function update_teknisi()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $this->Global_model->update_teknisi($input['nd'], $input['nik_teknisi']);
        echo json_encode(['status' => 'success']);
    }

    // Update subsegclose
    public function update_subsegclose()
    {
        $input = json_decode(file_get_contents('php://input'), true);

        log_message('debug', 'Data Diterima di update_subsegclose: ' . print_r($input, true));

        if (!isset($input['nd'], $input['subsegclose_id'])) {
            echo json_encode(['status' => 'error', 'message' => 'Data tidak lengkap']);
            return;
        }

        $result = $this->Global_model->update_subsegclose($input['nd'], $input['subsegclose_id']);

        if ($result) {
            echo json_encode(['status' => 'success']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal update']);
        }
    }

    // Update detail
    public function update_detail()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $this->Global_model->update_detail($input['nd'], $input['detail']);
        echo json_encode(['status' => 'success']);
    }
}
