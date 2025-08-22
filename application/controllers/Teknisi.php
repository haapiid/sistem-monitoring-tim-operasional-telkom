<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Teknisi extends MY_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Teknisi_model');
        $this->load->helper(array('form', 'url'));
        $this->load->library('session');
        $this->input->post('data');
    }

    public function index()
    {
        $data['judul'] = 'Teknisi';

        $search = $this->input->get('search');

        if ($search) {
            $data['teknisi'] = $this->Teknisi_model->get_teknisi_by_search($search);
        } else {
            $data['teknisi'] = $this->Teknisi_model->get_all_teknisi();
        }

        $data['sektor'] = $this->Teknisi_model->get_all_sektor();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/teknisi/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $data = [
            'nik_teknisi' => $this->input->post('nik'),
            'nama_teknisi' => $this->input->post('nama_teknisi'),
            'sektor' => $this->input->post('sektor'),
            'jenis' => $this->input->post('jenis'),
            'status' => strtoupper($this->input->post('status'))
        ];

        if ($this->Teknisi_model->tambah_teknisi($data)) {
            $this->session->set_flashdata('success', 'Teknisi berhasil ditambahkan');
        } else {
            $this->session->set_flashdata('error', 'Gagal menambahkan teknisi');
        }

        redirect('teknisi');
    }

    public function edit()
    {
        $nik = $this->input->post('nik');

        $data = [
            'nama_teknisi' => $this->input->post('nama_teknisi'),
            'sektor' => $this->input->post('sektor'),
            'jenis' => $this->input->post('jenis'),
            'status' => $this->input->post('status')
        ];

        $result = $this->Teknisi_model->update_teknisi($nik, $data);

        if ($result) {
            echo json_encode(['status' => 'success', 'message' => 'Data teknisi berhasil diperbarui.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui data teknisi.']);
        }
    }

    public function update()
    {
        $nik = $this->input->post('nik');
        $sektor = $this->input->post('sektor');

        if (empty($sektor)) {
            echo json_encode(['success' => false, 'message' => 'Sektor tidak boleh kosong!']);
            return;
        }

        $data = array(
            'nama_teknisi' => $this->input->post('nama_teknisi'),
            'sektor' => $this->input->post('sektor'),
            'jenis' => $this->input->post('jenis'),
            'status' => strtoupper($this->input->post('status'))
        );

        $update = $this->Teknisi_model->updateTeknisi($nik, $data);

        echo json_encode(['success' => $update]);
    }

    public function delete()
    {
        $nik_teknisi = $this->input->post('nik_teknisi');

        if (!empty($nik_teknisi)) {
            $this->db->trans_start();
            $deleted = $this->Teknisi_model->delete_teknisi($nik_teknisi);
            $this->db->trans_complete();

            if ($this->db->trans_status() && $deleted) {
                echo json_encode([
                    'success' => true,
                    'message' => 'Data teknisi berhasil dihapus'
                ]);
            } else {
                echo json_encode([
                    'success' => false,
                    'message' => 'Gagal menghapus data teknisi'
                ]);
            }
        } else {
            echo json_encode([
                'success' => false,
                'message' => 'NIK teknisi tidak valid'
            ]);
        }
    }

    public function upload_csv()
    {
        if (!empty($_FILES['file']['name'])) {
            $file_type = $_FILES['file']['type'];
            if ($file_type != 'text/csv') {
                echo json_encode(['success' => false, 'message' => 'Please upload a valid CSV file.']);
                return;
            }

            $file_path = $_FILES['file']['tmp_name'];

            if (($handle = fopen($file_path, "r")) !== FALSE) {
                $data = [];
                $row = 0;
                while (($row_data = fgetcsv($handle, 1000, ",")) !== FALSE) {
                    if ($row > 0) {
                        $data[] = [
                            'nik_teknisi' => $row_data[0],
                            'nama_teknisi' => $row_data[1],
                            'sektor' => $row_data[2],
                            'jenis' => $row_data[3],
                            'status' => $row_data[4],
                        ];
                    }
                    $row++;
                }
                fclose($handle);
                if ($this->Teknisi_model->insert_batch($data)) {
                    echo json_encode(['success' => true, 'message' => 'Data successfully uploaded.']);
                } else {
                    echo json_encode(['success' => false, 'message' => 'Failed to save data.']);
                }
            } else {
                echo json_encode(['success' => false, 'message' => 'Failed to open the CSV file.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'No file selected.']);
        }
    }
}
