<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Saldo extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Saldo_model');
        $this->load->helper(array('form', 'url'));
        $this->load->library('session');
        $this->input->post('data');
    }

    public function index()
    {
        $data['judul'] = 'Saldo Harian';

        $search = $this->input->get('search', true);

        if ($search) {
            $data['us_saldo_harian'] = $this->Saldo_model->get_saldo_by_search($search);
        } else {
            $data['us_saldo_harian'] = $this->Saldo_model->get_all_saldo();
        }

        $data['segmentasi'] = $this->db->select('id, segmentasi')->get('seq_close')->result();
        $data['sub_segmentasi'] = $this->db->select('id, sub_segment')->get('seq_close')->result();
        $data['teknisiList'] = $this->db->select('nik_teknisi, nama_teknisi')->get('teknisi')->result();

        $id_saldo = $this->input->get('id_saldo');
        $data['existingData'] = ($id_saldo) ? $this->Saldo_model->get_saldo_by_id($id_saldo) : null;

        // Load view dengan data yang sudah diambil
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('usmaster/saldo/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        $this->form_validation->set_rules('nd_inet', 'ND INET', 'required');
        $this->form_validation->set_rules('jenis_saldo', 'Jenis Saldo', 'required');
        $this->form_validation->set_rules('type_pelanggan', 'Tipe Pelanggan', 'required');
        $this->form_validation->set_rules('tgl_input', 'Tanggal Input', 'required');
        $this->form_validation->set_rules('seg_close', 'Seg Close', 'required');
        $this->form_validation->set_rules('subseg_close', 'Subseg Close', 'required');
        $this->form_validation->set_rules('nik_teknisi', 'Nama Teknisi', 'required');
        $this->form_validation->set_rules('jenis_teknisi', 'Jenis Teknisi', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->index();
        } else {
            $data = [
                'nd_inet' => $this->input->post('nd_inet'),
                'jenis_saldo' => $this->input->post('jenis_saldo'),
                'type_pelanggan' => $this->input->post('type_pelanggan'),
                'tgl_input' => $this->input->post('tgl_input'),
                'ket_close' => $this->input->post('ket_close'),
                'seg_close' => $this->input->post('seg_close'),
                'subseg_close' => $this->input->post('subseg_close'),
                'status' => $this->input->post('status'),
                'nama_teknisi' => $this->input->post('nik_teknisi'),
                'jenis_teknisi' => $this->input->post('jenis_teknisi'),
            ];

            $this->Saldo_model->insert_saldo($data);
            $this->session->set_flashdata('success', 'Data saldo harian berhasil ditambahkan.');
            redirect('saldo');
        }
    }

    public function update()
    {
        $nd_inet = $this->input->post('nd_inet', true);

        // Cek apakah nd_inet kosong
        if (empty($nd_inet)) {
            echo json_encode(['status' => 'error', 'message' => 'ND INET tidak boleh kosong']);
            return;
        }

        // Periksa apakah nd_inet ada di database
        if (!$this->Saldo_model->check_nd_inet_exists($nd_inet)) {
            echo json_encode(['status' => 'error', 'message' => 'Data saldo tidak ditemukan']);
            return;
        }

        // Ambil data dari input POST
        $data = [
            'jenis_saldo'    => $this->input->post('jenis_saldo', true),
            'type_pelanggan' => $this->input->post('type_pelanggan', true),
            'tgl_input'      => $this->input->post('tgl_input', true),
            'ket_close'      => $this->input->post('ket_close', true),
            'seg_close'      => $this->input->post('seg_close', true),
            'subseg_close'   => $this->input->post('subseg_close', true),
            'status'         => $this->input->post('status', true),
            'nama_teknisi'   => $this->input->post('nik_teknisi', true),
            'jenis_teknisi'  => $this->input->post('nik_teknisi', true)
        ];

        // Validasi jika ada input yang kosong (kecuali ket_close dan status)
        foreach ($data as $key => $value) {
            if (empty($value) && $key !== 'ket_close' && $key !== 'status') {
                echo json_encode(['status' => 'error', 'message' => ucfirst(str_replace('_', ' ', $key)) . ' tidak boleh kosong']);
                return;
            }
        }

        // Update data
        $update = $this->Saldo_model->update_saldo($nd_inet, $data);

        if ($update) {
            echo json_encode(['status' => 'success', 'message' => 'Data berhasil diperbarui']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Gagal memperbarui data']);
        }
        redirect('saldo');
    }


    public function delete()
    {
        $nd_inet = $this->input->post('nd_inet');

        // Validasi input
        if (!$nd_inet) {
            echo json_encode(['status' => false, 'message' => 'ND_INET tidak ditemukan.']);
            return;
        }

        // Cek apakah data ada di database
        $cekData = $this->db->get_where('us_saldo_harian', ['nd_inet' => $nd_inet])->row();
        if (!$cekData) {
            echo json_encode(['status' => false, 'message' => 'Data tidak ditemukan.']);
            return;
        }

        // Proses hapus data
        $hapus = $this->Saldo_model->delete_saldo($nd_inet);

        if ($hapus) {
            echo json_encode(['status' => true, 'message' => 'Data berhasil dihapus.']);
        } else {
            echo json_encode(['status' => false, 'message' => 'Gagal menghapus data.']);
        }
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
            if (count($row) == 10) {

                // Pencocokan untuk seg_close menggunakan LIKE
                $seg_close_terms = explode(' ', $row[5]);
                $this->db->from('seq_close');
                foreach ($seg_close_terms as $term) {
                    $this->db->or_like('segmentasi', $term);
                }
                $seq = $this->db->get()->row();

                // Pencocokan untuk subseg_close menggunakan LIKE
                $subseg_close_terms = explode(' ', $row[6]);
                $this->db->from('seq_close');
                foreach ($subseg_close_terms as $term) {
                    $this->db->or_like('sub_segment', $term);
                }
                $subseq = $this->db->get()->row();

                // Pencocokan untuk nama_teknisi menggunakan LIKE
                $nama_teknisi_terms = explode(' ', $row[8]);
                $this->db->from('teknisi');
                foreach ($nama_teknisi_terms as $term) {
                    $this->db->or_like('nama_teknisi', $term);
                }
                // Pencocokan untuk jenis_teknisi menggunakan LIKE
                $jenis_teknisi_terms = explode(' ', $row[9]);
                foreach ($jenis_teknisi_terms as $term) {
                    $this->db->or_like('jenis', $term);
                }
                $teknisi = $this->db->get()->row();

                // Periksa apakah data ditemukan dan lanjutkan jika ada
                if ($seq && $subseq && $teknisi) {
                    // Menambahkan data ke array dengan kondisi kosong menjadi null
                    $data[] = [
                        'nd_inet'        => !empty($row[0]) ? $row[0] : null,  // Jika kosong, set ke null
                        'jenis_saldo'    => !empty($row[1]) ? $row[1] : null,
                        'type_pelanggan' => !empty($row[2]) ? $row[2] : null,
                        'tgl_input'      => !empty($row[3]) ? $row[3] : null,
                        'ket_close'      => !empty($row[4]) ? $row[4] : null,
                        'seg_close'      => $seq ? $seq->id : null,      // Simpan ID dari seq_close jika ditemukan
                        'subseg_close'   => $subseq ? $subseq->id : null,   // Simpan ID dari subseg_close
                        'status'         => !empty($row[7]) ? $row[7] : null,
                        'nama_teknisi'   => $teknisi ? $teknisi->nik_teknisi : null, // Simpan NIK dari teknisi
                        'jenis_teknisi'  => $teknisi ? $teknisi->nik_teknisi : null  // Simpan NIK dari teknisi
                    ];
                }
            }
        }

        fclose($handle);

        if (empty($data)) {
            echo json_encode(['success' => false, 'message' => 'Data CSV kosong, format tidak sesuai, atau tidak ditemukan kecocokan.']);
            return;
        }

        // Simpan batch ke database
        if ($this->Saldo_model->insert_batch($data)) {
            echo json_encode(['success' => true, 'message' => 'Data berhasil diunggah dan disesuaikan.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data.']);
        }
    }
}
