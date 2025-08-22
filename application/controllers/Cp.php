<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Cp extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Cp_model');
        $this->load->helper(array('form', 'url'));
        $this->load->library('session');
        $this->input->post('data');
    }

    public function index()
    {
        $data['judul'] = 'Contact Person';

        $keyword = $this->input->get('keyword');
        
        if ($keyword) {
            $data['db_cp'] = $this->Cp_model->search($keyword);
        } else {
            $data['db_cp'] = $this->Cp_model->get_all_cp();
        }

        $data['keyword'] = $keyword;
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('usmaster/cp/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $nd_inet = $this->input->post('s_nd_inet', true);
        $cp_dossier = $this->input->post('cp_dossier', true);

        if ($nd_inet && $cp_dossier) {
            $data = [
                'nd_inet' => $nd_inet,
                'cp_dossier' => $cp_dossier
            ];

            $this->Cp_model->insert_cp($data);
            $this->session->set_flashdata('success', 'Data berhasil ditambahkan!');
        } else {
            $this->session->set_flashdata('error', 'Semua field wajib diisi!');
        }

        redirect('cp');
    }

    public function update()
    {
        $nd_inet = $this->input->post('nd_inet');
        $cp_dossier = $this->input->post('cp_dossier');

        $data = ['cp_dossier' => $cp_dossier];

        if ($this->Cp_model->update_cp($nd_inet, $data)) {
            echo json_encode(['success' => true, 'message' => 'Data berhasil diperbarui.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal memperbarui data.']);
        }

        redirect('cp');
    }

    // Proses hapus data
    public function delete()
    {
        $nd_inet = $this->input->post('nd_inet');

        if ($this->Cp_model->delete_cp($nd_inet)) {
            echo json_encode(['success' => true, 'message' => 'Data berhasil dihapus.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus data.']);
        }

        redirect('cp');
    }

    public function upload_csv()
    {
        if (!empty($_FILES['file']['name'])) {

            $file = $_FILES['file']['tmp_name'];
            $handle = fopen($file, 'r');

            $data = [];

            // Lewati baris pertama jika header
            fgetcsv($handle);

            while (($row = fgetcsv($handle, 1000, ',')) !== FALSE) {
                $data[] = [
                    'nd_inet' => $row[0],
                    'cp_dossier' => $row[1]
                ];
            }

            fclose($handle);

            if (!empty($data)) {
                $this->Cp_model->insert_batch($data);
                echo json_encode(['success' => true, 'message' => 'Data berhasil diunggah.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Data kosong atau format tidak valid.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'File tidak ditemukan.']);
        }
    }
}
