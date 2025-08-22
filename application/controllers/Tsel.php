<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Tsel extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Tsel_model');
        $this->load->helper(array('form', 'url'));
        $this->load->library('session');
        $this->input->post('data');
    }

    public function index()
    {
        $data['judul'] = 'Data Tsel';

        $search = $this->input->get('search', true);

        if ($search) {
            $data['us_semesta'] = $this->Tsel_model->get_tsel_by_search($search);
        } else {
            $data['us_semesta'] = $this->Tsel_model->get_all_tsel();
        }

        // Load view dengan data yang sudah diambil
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('usmaster/tsel/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        // Ambil data dari form
        $nd_inet = $this->input->post('nd_inet');
        $ncli_inet = $this->input->post('ncli_inet');
        $flag_hvc = $this->input->post('flag_hvc');
        $reg = $this->input->post('reg');
        $witel = $this->input->post('witel');
        $datel_ncx = $this->input->post('datel_ncx');
        $sto = $this->input->post('sto');
        $cdatel = $this->input->post('cdatel');
        $nd_pots = $this->input->post('nd_pots');
        $cwitel = $this->input->post('cwitel');
        $odc = $this->input->post('odc');
        $odp = $this->input->post('odp');

        // Siapkan data untuk disimpan
        $data = array(
            'nd_inet' => $nd_inet,
            'ncli_inet' => $ncli_inet,
            'flag_hvc' => $flag_hvc,
            'reg' => $reg,
            'witel' => $witel,
            'datel_ncx' => $datel_ncx,
            'sto' => $sto,
            'cdatel' => $cdatel,
            'nd_pots' => $nd_pots,
            'cwitel' => $cwitel,
            'odc' => $odc,
            'odp' => $odp
        );

        // Simpan data ke database menggunakan model
        $inserted = $this->Tsel_model->insert_tsel($data);

        // Cek apakah data berhasil disimpan
        if ($inserted) {
            // Redirect ke halaman utama atau tampilkan pesan sukses
            $this->session->set_flashdata('success', 'Data berhasil ditambahkan');
            redirect('tsel'); // Redirect ke halaman utama
        } else {
            // Tampilkan pesan error jika gagal
            $this->session->set_flashdata('error', 'Gagal menambahkan data');
            redirect('tsel'); // Redirect ke halaman utama
        }
    }

    public function update()
    {
        // Fetch input values
        $data = array(
            'nd_inet' => $this->input->post('nd_inet'),
            'ncli_inet' => $this->input->post('ncli_inet'),
            'flag_hvc' => $this->input->post('flag_hvc'),
            'reg' => $this->input->post('reg'),
            'witel' => $this->input->post('witel'),
            'datel_ncx' => $this->input->post('datel_ncx'),
            'sto' => $this->input->post('sto'),
            'cdatel' => $this->input->post('cdatel'),
            'nd_pots' => $this->input->post('nd_pots'),
            'cwitel' => $this->input->post('cwitel'),
            'odc' => $this->input->post('odc'),
            'odp' => $this->input->post('odp'),
        );

        // Validasi input: Check if essential fields are missing
        foreach ($data as $key => $value) {
            if (empty($value)) {
                echo json_encode([
                    'status' => 'error',
                    'message' => 'Data tidak lengkap: ' . $key
                ]);
                return;
            }
        }

        // Update data
        $result = $this->Tsel_model->update_tsel($data['nd_inet'], $data);

        if ($result) {
            echo json_encode(['status' => 'success', 'message' => 'Data berhasil diperbarui']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui data']);
        }

        redirect('tsel');
    }

    public function upload_csv()
    {
        if (empty($_FILES['file']['name'])) {
            echo json_encode(['success' => false, 'message' => 'File tidak ditemukan.']);
            return;
        }

        $file_tmp = $_FILES['file']['tmp_name'];
        $handle = fopen($file_tmp, 'r');

        if (!$handle) {
            echo json_encode(['success' => false, 'message' => 'Gagal membuka file.']);
            return;
        }

        $data = [];
        fgetcsv($handle); // Lewati baris header

        while (($row = fgetcsv($handle, 1000, ',')) !== FALSE) {
            // Pastikan jumlah kolom sesuai dengan yang diinginkan
            if (count($row) == 12) { // Jumlah kolom = 12
                $data[] = [
                    'ncli_inet'    => $row[0],
                    'flag_hvc'     => $row[1],
                    'nd_inet'      => $row[2],
                    'reg'          => $row[3],
                    'witel'        => $row[4],
                    'datel_ncx'    => $row[5],
                    'sto'          => $row[6],
                    'cdatel'       => $row[7],
                    'nd_pots'      => $row[8],
                    'cwitel'       => $row[9],
                    'odc'          => $row[10],
                    'odp'          => $row[11]
                ];
            }
        }

        fclose($handle);

        if (empty($data)) {
            echo json_encode(['success' => false, 'message' => 'Data CSV kosong atau format tidak sesuai.']);
            return;
        }

        // Simpan batch ke database tanpa validasi nama_teknisi
        if ($this->Tsel_model->insert_batch($data)) {
            echo json_encode(['success' => true, 'message' => 'Data berhasil diunggah.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data.']);
        }
    }

    public function delete()
    {
        $nd_inet = $this->input->post('nd_inet');

        if ($this->Tsel_model->delete_data($nd_inet)) {
            echo json_encode(['success' => true, 'message' => 'Data berhasil dihapus.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Data gagal dihapus.']);
        }
    }
}
