<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Seqclose extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Seqclose_model');
        $this->load->helper(array('form', 'url'));
        $this->load->library('session');
        $this->input->post('data');
    }

    public function index()
    {
        $data['judul'] = 'Segment Close';

        // Ambil input search
        $search = $this->input->get('search', true);  // Menghindari XSS dengan filter input

        if ($search) {
            // Ambil data berdasarkan pencarian
            $data['seqclose'] = $this->Seqclose_model->get_seqclose_by_search($search);
        } else {
            // Ambil semua data jika tidak ada pencarian
            $data['seqclose'] = $this->Seqclose_model->get_all_seqclose();
        }

        // Load view dengan data yang sudah diambil
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/seqclose/index', $data);
        $this->load->view('templates/footer');
    }


    public function tambah()
    {
        if ($this->input->post()) {
            $data = [
                'id' => $this->input->post('id'),
                'segmentasi' => $this->input->post('segmentasi'),
                'sub_segment' => $this->input->post('sub_segment')
            ];

            if ($this->Seqclose_model->tambah_seqclose($data)) {
                $this->session->set_flashdata('success', 'Data berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data');
            }
            redirect('seqclose');
        }
    }

    public function delete()
    {
        $id = $this->input->post('id');

        if (is_numeric($id)) {
            if ($this->Seqclose_model->delete_seqclose($id)) {
                echo json_encode(['success' => true, 'message' => 'Data berhasil dihapus.']);
            } else {
                echo json_encode(['success' => false, 'message' => 'Gagal menghapus data.']);
            }
        } else {
            echo json_encode(['success' => false, 'message' => 'ID sektor tidak valid.']);
        }
    }


    public function update()
    {
        $id = $this->input->post('id');
        $data = array(
            'segmentasi' => $this->input->post('segmentasi'),
            'sub_segment' => $this->input->post('sub_segment')
        );

        $result = $this->Seqclose_model->update_seqclose($id, $data);

        echo json_encode(array(
            'success' => $result,
            'message' => $result ? 'Data berhasil diperbarui' : 'Gagal memperbarui data'
        ));
    }


    public function get_seqclose_by_id($id)
    {
        $data = $this->Seqclose_model-- > get_seqclose_by_id($id);
        echo json_encode($data);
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
                            'segmentasi' => $row_data[1],
                            'sub_segment' => $row_data[2],
                        ];
                    }
                    $row++;
                }
                fclose($handle);
                if ($this->Seqclose_model->insert_batch($data)) {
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

    // public function upload_csv()
    // {
    //     if (!empty($_FILES['file']['name'])) {
    //         $config['upload_path'] = './uploads/';
    //         $config['allowed_types'] = 'csv';

    //         $this->load->library('upload', $config);

    //         if ($this->upload->do_upload('file')) {
    //             $file_data = $this->upload->data();
    //             $file_path = $file_data['full_path'];


    //             if (($handle = fopen($file_path, "r")) !== FALSE) {
    //                 $this->db->trans_start();

    //                 while (($data = fgetcsv($handle, 1000, ",")) !== FALSE) {
    //                     $insert_data = array(
    //                         'id' => $data[0],
    //                         'segmentasi' => $data[1],
    //                         'sub_segment' => $data[2]
    //                     );
    //                     $this->Seqclose_model->insert($insert_data);
    //                 }

    //                 fclose($handle);
    //                 unlink($file_path); // Hapus file setelah diproses

    //                 $this->db->trans_complete();

    //                 echo json_encode([
    //                     'success' => true,
    //                     'message' => 'File berhasil diproses'
    //                 ]);
    //                 return;
    //             }
    //         }
    //     }

    //     echo json_encode([
    //         'success' => false,
    //         'message' => 'Gagal mengupload file'
    //     ]);
    // }
}
