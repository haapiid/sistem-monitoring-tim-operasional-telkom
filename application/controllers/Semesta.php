<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Semesta extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Semesta_model');
        $this->load->helper(array('form', 'url'));
        $this->load->library('session');
        $this->input->post('data');
    }

    public function index()
    {
        $data['judul'] = 'Data UNSPEC';

        // Ambil data sektor dan uslis_ref dari database
        $data['sektor'] = $this->db->get('sektor')->result();  // Ambil data sektor dari database
        $data['uslis_ref'] = $this->db->get('uslis_ref')->result();  // Ambil data uslis_ref dari database

        $search = $this->input->get('search', true);  // Menghindari XSS dengan filter input

        if ($search) {
            // Ambil data berdasarkan pencarian
            $data['us_semesta'] = $this->Semesta_model->get_semesta_by_search($search);
        } else {
            // Ambil semua data jika tidak ada pencarian
            $data['us_semesta'] = $this->Semesta_model->get_all_semesta();
        }

        // Load view dengan data yang sudah diambil
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('usmaster/semesta/index', $data);
        $this->load->view('templates/footer');
    }


    public function tambah()
    {
        if ($this->input->post()) {
            $data = [
                'id'                    => $this->input->post('id'),
                's_sektor'              => $this->input->post('s_sektor'),
                's_node_id_ip'          => $this->input->post('s_node_id_ip'),
                's_shelf_slot_port_onu' => $this->input->post('s_shelf_slot_port_onu'),
                's_fiber_lenght'        => $this->input->post('s_fiber_lenght'),
                's_sto'                 => $this->input->post('s_sto'),
                's_odc'                 => $this->input->post('s_odc'),
                's_odp'                 => $this->input->post('s_odp'),
                's_nd_inet'             => $this->input->post('s_nd_inet')
            ];

            // Panggil model untuk menyimpan data
            if ($this->Semesta_model->tambah_us($data)) {
                $this->session->set_flashdata('success', 'Data berhasil ditambahkan');
            } else {
                $this->session->set_flashdata('error', 'Gagal menambahkan data');
            }
            redirect('semesta'); // Arahkan ke halaman ussemesta setelah submit
        }
    }

    public function update()
    {
        $id = $this->input->post('id');
        $data = array(
            's_sektor' => $this->input->post('s_sektor'),
            's_node_id_ip' => $this->input->post('s_node_id_ip'),
            's_shelf_slot_port_onu' => $this->input->post('s_shelf_slot_port_onu'),
            's_fiber_lenght' => $this->input->post('s_fiber_lenght'),
            's_sto' => $this->input->post('s_sto'),
            's_odc' => $this->input->post('s_odc'),
            's_odp' => $this->input->post('s_odp'),
            's_nd_inet' => $this->input->post('s_nd_inet')
        );

        // Logging untuk debugging
        log_message('debug', 'Data diterima: ' . print_r($data, true));

        // Update data di database
        $result = $this->Semesta_model->update_semesta($id, $data);
        log_message('debug', 'Query terakhir: ' . $this->db->last_query());

        // Redirect berdasarkan hasil update
        if ($result) {
            $this->session->set_flashdata('success', 'Data berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui data.');
        }

        redirect('semesta/index');
    }

    public function delete()
    {
        $id = $this->input->post('id');

        // Validasi ID
        if (!$id || !$this->Semesta_model->check_id_exists($id)) {
            echo json_encode(['success' => false, 'message' => 'ID tidak valid atau data tidak ditemukan.']);
            return;
        }

        // Eksekusi hapus
        if ($this->Semesta_model->delete_by_id($id)) {
            echo json_encode(['success' => true, 'message' => 'Data berhasil dihapus.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menghapus data.']);
        }
    }

    public function upload_csv()
    {
        if (empty($_FILES['file']['name'])) {
            echo json_encode(['success' => false, 'message' => 'File tidak ditemukan.']);
            return;
        }

        $file = $_FILES['file']['tmp_name'];
        $handle = fopen($file, 'r');
        $data = [];

        fgetcsv($handle); // Lewati header CSV

        while (($row = fgetcsv($handle, 1000, ',')) !== FALSE) {
            // Validasi dan ambil id sektor
            $sektor = $this->db->select('id')->from('sektor')->where('sektor', $row[1])->get()->row();
            $s_sektor_id = $sektor ? $sektor->id : NULL;

            // Validasi dan ambil id uslis_ref
            $sto = $this->db->select('id')->from('uslis_ref')->where('nama', $row[5])->get()->row();
            $s_sto_id = $sto ? $sto->id : NULL;

            $data[] = [
                'id' => $row[0],
                's_sektor' => $s_sektor_id,
                's_node_id_ip' => $row[2],
                's_shelf_slot_port_onu' => $row[3],
                's_fiber_lenght' => $row[4],
                's_sto' => $s_sto_id,
                's_odc' => $row[6],
                's_odp' => $row[7],
                's_nd_inet' => $row[8]
            ];
        }

        fclose($handle);

        if ($this->Semesta_model->insert_csv_data($data)) {
            echo json_encode(['success' => true, 'message' => 'File berhasil diunggah.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal mengunggah file.']);
        }
    }
}
