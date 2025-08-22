<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Uslis extends CI_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Uslis_model');
    }

    // Menampilkan halaman utama STO
    public function index()
    {
        $data['judul'] = 'STO';
        $data['sto'] = $this->Uslis_model->get_all_sto();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('usmaster/sto/uslis', $data);
        $this->load->view('templates/footer');
    }

    // Menambahkan data STO ke tabel uslis_ref
    public function insert()
    {
        // Mengambil data dari form
        $nama = $this->input->post('nama');
        $point = $this->input->post('point');
        $kategori = $this->input->post('kategori');

        // Validasi input
        if (!empty($nama) && !empty($point) && !empty($kategori)) {
            // Cek apakah kombinasi nama, point, dan kategori sudah ada di database
            $existing = $this->Uslis_model->check_if_record_exists($nama, $point, $kategori);

            if ($existing) {
                // Jika kombinasi nama, point, dan kategori sudah ada, beri pesan error
                $this->session->set_flashdata('error', 'Kombinasi Nama, Point, dan Kategori sudah ada.');
            } else {
                // Data yang akan disimpan
                $data = [
                    'nama' => $nama,
                    'point' => $point,
                    'kategori' => $kategori
                ];

                // Memasukkan data ke dalam database
                if ($this->Uslis_model->insert($data)) {
                    $this->session->set_flashdata('message', 'Data STO berhasil ditambahkan!');
                } else {
                    $this->session->set_flashdata('error', 'Gagal menambahkan data STO.');
                }
            }
        } else {
            $this->session->set_flashdata('error', 'Semua kolom harus diisi.');
        }

        // Redirect ke halaman yang diinginkan, misalnya ke halaman daftar STO
        redirect('uslis');
    }

    public function get_sto_by_id($id)
    {
        $data = $this->Uslis_model->get_sto_by_id($id);
        echo json_encode($data);
    }

    // Method to update STO
    // In Uslis.php Controller
    public function update_sto()
    {
        $id = $this->input->post('id');
        $nama = $this->input->post('nama');
        $point = $this->input->post('point');
        $kategori = $this->input->post('kategori');

        if (empty($id) || empty($nama) || empty($point) || empty($kategori)) {
            echo json_encode(['status' => 'error', 'message' => 'All fields are required']);
            return;
        }
        $data = [
            'nama' => $nama,
            'point' => $point,
            'kategori' => $kategori
        ];
        $update = $this->Uslis_model->update_sto($id, $data);
        if ($update) {
            echo json_encode(['status' => 'success', 'message' => 'STO updated successfully']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Failed to update STO']);
        }
    }

    public function delete()
    {
        $id = $this->input->post('id'); // Mendapatkan ID dari POST

        if ($id) {
            $result = $this->Uslis_model->delete_sto($id); // Memanggil model untuk menghapus STO berdasarkan ID

            if ($result) {
                echo json_encode(['success' => true, 'message' => 'STO berhasil dihapus.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal menghapus STO.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'ID STO tidak ditemukan.']);
        }
    }
}
