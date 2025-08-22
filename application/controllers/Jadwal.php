<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Jadwal extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Jadwal_model');
        $this->load->model('Teknisi_model');
        $this->load->model('Sector_model');
        $this->load->helper(array('form', 'url'));
        $this->load->library('session');
        $this->input->post('data');
    }

    // Menampilkan semua jadwal
    public function index()
    {
        $data['judul'] = 'Jadwal';

        $search = $this->input->get('search');

        if ($search) {
            $data['jadwal'] = $this->Jadwal_model->get_jadwal_by_search($search);
        } else {
            $data['jadwal'] = $this->Jadwal_model->get_all_jadwal();
        }


        $data['teknisi'] = $this->Jadwal_model->get_all_teknisi(); // Fungsi untuk mengambil teknisi
        $data['sektor'] = $this->Jadwal_model->get_all_sektor();


        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/jadwal/index', $data);
        $this->load->view('templates/footer');
    }

    public function get_sektor()
    {
        $data = $this->Sector_model->get_all_sektor();
        echo json_encode($data);
    }

    // Ambil teknisi berdasarkan sektor yang dipilih
    public function get_teknisi_by_sektor($id)
    {
        $data = $this->Jadwal_model->get_teknisi_by_sektor($id);
        echo json_encode($data);
    }

    // Tambah jadwal ke database
    public function tambah_jadwal()
    {
        $data = [
            'nik_teknisi' => $this->input->post('nik_teknisi'),
            'sektor' => $this->input->post('sektor'),
            'tgl' => $this->input->post('tgl'),
            'status' => $this->input->post('status')
        ];

        if ($this->Jadwal_model->insert_jadwal($data)) {
            echo json_encode(["status" => "success"]);
        } else {
            echo json_encode(["status" => "error"]);
        }
        if ($this->input->method() == 'post') {
            // Proses tambah jadwal
        } else {
            show_error('The action you have requested is not allowed.', 403);
        }
    }
    public function get_jadwal_by_id($id)
    {
        // Ambil jadwal berdasarkan ID
        $jadwal = $this->Jadwal_model->get_jadwal_by_id($id);
        if ($jadwal) {
            $allSectors = $this->Jadwal_model->get_all_sektor();
            // Ambil sektor berdasarkan id sektor
            $sektor = $this->Jadwal_model->get_sektor_by_id($jadwal['sektor']);

            // Ambil teknisi berdasarkan sektor
            $teknisi = $this->Jadwal_model->get_teknisi_by_sektor($jadwal['sektor']);

            echo json_encode([
                'status' => 'success',
                'jadwal' => $jadwal,
                'teknisi' => $teknisi,
                'sektor' => $sektor, // Mengirimkan nama sektor
                'all_sektor' => $allSectors
            ]);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Data not found']);
        }
    }


    public function edit_jadwal()
    {
        // Pastikan request adalah POST
        if ($this->input->method() != 'post') {
            show_error('Aksi yang Anda minta tidak diperbolehkan.', 403);
        }

        // Ambil ID dan data dari input POST
        $id = $this->input->post('id');
        $nik_teknisi = $this->input->post('nik_teknisi');
        $tgl = $this->input->post('tgl');
        $sektor = $this->input->post('sektor');
        $status = $this->input->post('status');

        // Validasi data input
        if (empty($id) || empty($nik_teknisi) || empty($tgl) || empty($sektor) || empty($status)) {
            echo json_encode(['status' => 'error', 'message' => 'Semua field harus diisi.']);
            return;
        }

        // Cek apakah jadwal dengan ID tersebut ada di database
        $jadwal = $this->Jadwal_model->get_jadwal_by_id($id);
        if (empty($jadwal)) {
            echo json_encode(['status' => 'error', 'message' => 'Jadwal dengan ID tersebut tidak ditemukan.']);
            return;
        }

        // Siapkan data untuk diupdate
        $data = [
            'nik_teknisi' => $nik_teknisi,
            'tgl' => $tgl,
            'sektor' => $sektor,
            'status' => $status
        ];

        // Panggil fungsi untuk update jadwal
        $update = $this->Jadwal_model->update_jadwal($id, $data);

        if ($update) {
            // Jika berhasil, kirimkan respons sukses
            echo json_encode(['status' => 'success']);
        } else {
            // Jika gagal, kirimkan respons error
            echo json_encode(['status' => 'error', 'message' => 'Gagal mengupdate jadwal. Pastikan ID valid.']);
        }
    }


    // Menampilkan jadwal berdasarkan ID
    public function view($id)
    {
        $data['jadwal'] = $this->Jadwal_model->get_jadwal_by_id($id);
        if (empty($data['jadwal'])) {
            // Jika jadwal tidak ditemukan, tampilkan error
            show_404();
        }
        $this->load->view('jadwal/index', $data);
    }

    public function delete($id)
    {
        if ($this->Jadwal_model->delete_jadwal($id)) {
            $this->session->set_flashdata('success', 'Data berhasil dihapus');
            redirect('jadwal');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus data');
            redirect('jadwal');
        }
    }

    // Pencarian jadwal berdasarkan parameter
    public function search()
    {
        $search = $this->input->post('search');
        $data['jadwal'] = $this->Jadwal_model->get_jadwal_by_search($search);
    }
    public function getById()
    {
        $id = $this->input->get('id');
        $jadwal = $this->Jadwal_model->getById($id);
        echo json_encode($jadwal);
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
                            'id' => $row_data[0],
                            'nik_teknisi' => $row_data[1],
                            'tgl' => $row_data[2],
                            'sektor' => $row_data[3],
                            'status' => $row_data[4],

                        ];
                    }
                    $row++;
                }
                fclose($handle);
                if ($this->Jadwal_model->insert_batch($data)) {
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
