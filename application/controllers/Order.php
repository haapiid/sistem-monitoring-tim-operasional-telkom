<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Order extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Order_model');
        $this->load->helper('url');
        $this->load->library('session');
        $this->load->library('form_validation');
    }

    public function index()
    {
        $data['judul'] = 'Daftar Order';

        $search = $this->input->get('search');

        if (!empty($search)) {
            // Panggil fungsi search_orders di model dan kirimkan parameter search
            $data['order'] = $this->Order_model->search_orders($search);
        } else {
            // Jika tidak ada pencarian, ambil semua data order
            $data['order'] = $this->Order_model->get_all_orders();
        }

        $data['sektor'] = $this->Order_model->get_all_sektor();
        $data['teknisi'] = $this->Order_model->get_all_teknisi();
        $data['jenis'] = $this->Order_model->get_all_jenisorder();
        $data['segmentasi'] = $this->Order_model->get_all_seqclose();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/orders/index', $data);
        $this->load->view('templates/footer');
    }

    public function get_order_by_no_ticket()
    {
        $no_ticket = $this->input->get('no_ticket');
        $order = $this->Order_model->get_order_by_no_ticket($no_ticket);

        if ($order) {
            echo json_encode(['success' => true, 'data' => $order]);
        } else {
            echo json_encode(['success' => false, 'message' => 'Order tidak ditemukan']);
        }
    }


    public function tambah_order()
    {
        $this->form_validation->set_rules('no_ticket', 'No Ticket', 'required');
        $this->form_validation->set_rules('service_no', 'Service No', 'required');

        if ($this->form_validation->run() == FALSE) {
            $response = ['success' => false, 'message' => validation_errors()];
            echo json_encode($response);
            return;
        }

        $data = [
            'no_ticket' => $this->input->post('no_ticket'),
            'service_no' => $this->input->post('service_no'),
            'reported_date' => date('Y-m-d H:i:s', strtotime($this->input->post('reported_date'))),
            'closed_date' => $this->input->post('closed_date') ? date('Y-m-d H:i:s', strtotime($this->input->post('closed_date'))) : null,
            'nik_teknisi' => $this->input->post('nik_teknisi'),
            'jenis_order' => $this->input->post('jenis_order'),
            'segmentasi' => $this->input->post('segmentasi'),
            'sektor' => $this->input->post('sektor')
        ];

        if ($this->Order_model->insert_order($data)) {
            $response = ['success' => true, 'message' => 'Order berhasil ditambahkan!'];
            echo json_encode($response);
        } else {
            $response = ['success' => false, 'message' => 'Gagal menambahkan order.'];
            echo json_encode($response);
        }

        redirect('order');
    }


    public function get_sektor()
    {
        $data = $this->Sector_model->get_all_sektor();
        echo json_encode($data);
    }

    public function get_teknisi_by_sektor($id)
{
    if (!is_numeric($id)) {
        echo json_encode(['success' => false, 'message' => 'ID sektor tidak valid.']);
        return;
    }

    $data = $this->Order_model->get_teknisi_by_sektor($id);

    if (!empty($data)) {
        echo json_encode(['success' => true, 'data' => $data]);
    } else {
        echo json_encode(['success' => false, 'data' => [], 'message' => 'Tidak ada teknisi ditemukan untuk sektor ini.']);
    }
}

    public function update_order()
    {
        log_message('debug', 'Data POST: ' . print_r($this->input->post(), true));

        $no_ticket = $this->input->post('no_ticket');
        if (!$no_ticket) {
            log_message('error', 'No Ticket tidak ditemukan!');
            show_error('No Ticket tidak ditemukan.', 500);
        }

        $this->form_validation->set_rules('service_no', 'Service No', 'required');
        $this->form_validation->set_rules('reported_date', 'Reported Date', 'required');
        $this->form_validation->set_rules('nik_teknisi', 'Teknisi', 'required');
        $this->form_validation->set_rules('jenis_order', 'Jenis Order', 'required');
        $this->form_validation->set_rules('segmentasi', 'Segmentasi', 'required');
        $this->form_validation->set_rules('sektor', 'Sektor', 'required');

        if ($this->form_validation->run() == FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('order');
        } else {
            $data = [
                'service_no'   => $this->input->post('service_no'),
                'reported_date' => date('Y-m-d H:i:s', strtotime($this->input->post('reported_date'))),
                'closed_date'  => $this->input->post('closed_date') ? date('Y-m-d H:i:s', strtotime($this->input->post('closed_date'))) : null,
                'nik_teknisi'  => $this->input->post('nik_teknisi'),
                'jenis_order'  => $this->input->post('jenis_order'),
                'segmentasi'   => $this->input->post('segmentasi'),
                'sektor'       => $this->input->post('sektor')
            ];

            // Menyimpan hasil update ke variabel $update
            $update = $this->Order_model->update_order_by_no_ticket($no_ticket, $data);

            if ($update) {
                $this->session->set_flashdata('success', 'Order berhasil diperbarui!');
            } else {
                $this->session->set_flashdata('error', 'Gagal memperbarui order atau tidak ada perubahan data.');
            }

            redirect('order');
        }
    }

    public function hapus_order()
    {
        $no_ticket = $this->input->post('no_ticket');

        if (empty($no_ticket)) {
            $this->session->set_flashdata('error', 'No Ticket tidak ditemukan.');
            redirect('order');
        }

        // Gunakan model untuk delete agar lebih konsisten
        $deleted = $this->Order_model->delete_order($no_ticket);

        if ($deleted) {
            $this->session->set_flashdata('success', 'Order berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', 'Gagal menghapus order.');
        }

        redirect('order');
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
                            'no_ticket' => $row_data[0],
                            'service_no' => $row_data[1],
                            'reported_date' => $row_data[2],
                            'closed_date' => $row_data[3],
                            'nik_teknisi' => $row_data[4],
                            'jenis_order' => $row_data[5],
                            'segmentasi' => !empty($row_data[6]) ? $row_data[6] : null,
                            'sektor' => $row_data[7],
                        ];
                    }
                    $row++;
                }
                fclose($handle);
                if ($this->Order_model->insert_batch($data)) {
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
