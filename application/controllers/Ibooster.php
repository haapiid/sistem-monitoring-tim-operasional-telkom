<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Ibooster extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('Ibooster_model');
        $this->load->helper(array('form', 'url'));
        $this->load->library('session');
        $this->input->post('data');
    }

    public function index()
    {
        $data['judul'] = 'Ibooster';

        $search = $this->input->get('search', true);

        if ($search) {
            $data['us_semesta'] = $this->Ibooster_model->get_ibooster_by_search($search);
        } else {
            $data['us_semesta'] = $this->Ibooster_model->get_all_ibooster();
        }

        // Load view dengan data yang sudah diambil
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('usmaster/ibooster/index', $data);
        $this->load->view('templates/footer');
    }

    public function tambah()
    {
        if ($this->input->method() == 'post') {
            // Retrieve the form data using POST
            $data = array(
                'no' => $this->input->post('no'),
                'nd_inet' => $this->input->post('nd_inet'),
                'ip_embassy' => $this->input->post('ip_embassy'),
                'type_olt' => $this->input->post('type_olt'),
                'cid' => $this->input->post('cid'),
                'ip_ne' => $this->input->post('ip_ne'),
                'adsl_link_status' => $this->input->post('adsl_link_status'),
                'line_rate_1' => $this->input->post('line_rate_1'),
                'snr_1' => $this->input->post('snr_1'),
                'attenuation_1' => $this->input->post('attenuation_1'),
                'attainable_rate_1' => $this->input->post('attainable_rate_1'),
                'line_rate_2' => $this->input->post('line_rate_2'),
                'snr_2' => $this->input->post('snr_2'),
                'attenuation_2' => $this->input->post('attenuation_2'),
                'attainable_rate_2' => $this->input->post('attainable_rate_2'),
                'onu_link_status' => $this->input->post('onu_link_status'),
                'onu_serial_number' => $this->input->post('onu_serial_number'),
                'fiber_length' => $this->input->post('fiber_length'),
                'olt_tx' => $this->input->post('olt_tx'),
                'olt_rx' => $this->input->post('olt_rx'),
                'onu_tx' => $this->input->post('onu_tx'),
                'onu_rx' => $this->input->post('onu_rx'),
                'type_onu' => $this->input->post('type_onu'),
                'versionid' => $this->input->post('versionid'),
                'traffic_profile_up' => $this->input->post('traffic_profile_up'),
                'traffic_profile_down' => $this->input->post('traffic_profile_down'),
                'framed_ip_address' => $this->input->post('framed_ip_address'),
                'mac_address' => $this->input->post('mac_address'),
                'last_seen' => $this->input->post('last_seen'),
                'accstarttime' => $this->input->post('accstarttime'),
                'accstoptime' => $this->input->post('accstoptime'),
                'accessiontime' => $this->input->post('accessiontime'),
                'up' => $this->input->post('up'),
                'down' => $this->input->post('down'),
                'status_koneksi' => $this->input->post('status_koneksi'),
                'nas_ip_address' => $this->input->post('nas_ip_address')
            );

            // Insert the data into the database using the model
            $inserted = $this->Ibooster_model->tambah_data($data);

            if ($inserted) {
                // Redirect or show a success message
                $this->session->set_flashdata('success', 'Data berhasil ditambahkan!');
                redirect('ibooster'); // Redirect to the index page after insertion
            } else {
                // Show an error message if the insertion fails
                $this->session->set_flashdata('error', 'Terjadi kesalahan saat menambahkan data.');
                redirect('ibooster');
            }
        } else {
            // Load the form view if no data has been posted
            $this->load->view('ibooster');
        }
    }

    public function update()
    {
        // Pastikan semua field yang dibutuhkan tersedia
        $fields = array(
            'no',
            'nd_inet',
            'ip_embassy',
            'type_olt',
            'cid',
            'ip_ne',
            'adsl_link_status',
            'line_rate_1',
            'snr_1',
            'attenuation_1',
            'attainable_rate_1',
            'line_rate_2',
            'snr_2',
            'attenuation_2',
            'attainable_rate_2',
            'onu_link_status',
            'onu_serial_number',
            'fiber_length',
            'olt_tx',
            'olt_rx',
            'onu_tx',
            'onu_rx',
            'type_onu',
            'versionid',
            'traffic_profile_up',
            'traffic_profile_down',
            'framed_ip_address',
            'mac_address',
            'last_seen',
            'accstarttime',
            'accstoptime',
            'accessiontime',
            'up',
            'down',
            'status_koneksi',
            'nas_ip_address'
        );

        foreach ($fields as $field) {
            if (empty($this->input->post($field))) {
                echo json_encode(['status' => 'error', 'message' => "Field $field kosong atau tidak ada"]);
                return;
            }
        }

        // Lanjutkan dengan kode asli
        $data = array(
            'no' => $this->input->post('no'),
            'nd_inet' => $this->input->post('nd_inet'),
            'ip_embassy' => $this->input->post('ip_embassy'),
            'type_olt' => $this->input->post('type_olt'),
            'cid' => $this->input->post('cid'),
            'ip_ne' => $this->input->post('ip_ne'),
            'adsl_link_status' => $this->input->post('adsl_link_status'),
            'line_rate_1' => $this->input->post('line_rate_1'),
            'snr_1' => $this->input->post('snr_1'),
            'attenuation_1' => $this->input->post('attenuation_1'),
            'attainable_rate_1' => $this->input->post('attainable_rate_1'),
            'line_rate_2' => $this->input->post('line_rate_2'),
            'snr_2' => $this->input->post('snr_2'),
            'attenuation_2' => $this->input->post('attenuation_2'),
            'attainable_rate_2' => $this->input->post('attainable_rate_2'),
            'onu_link_status' => $this->input->post('onu_link_status'),
            'onu_serial_number' => $this->input->post('onu_serial_number'),
            'fiber_length' => $this->input->post('fiber_length'),
            'olt_tx' => $this->input->post('olt_tx'),
            'olt_rx' => $this->input->post('olt_rx'),
            'onu_tx' => $this->input->post('onu_tx'),
            'onu_rx' => $this->input->post('onu_rx'),
            'type_onu' => $this->input->post('type_onu'),
            'versionid' => $this->input->post('versionid'),
            'traffic_profile_up' => $this->input->post('traffic_profile_up'),
            'traffic_profile_down' => $this->input->post('traffic_profile_down'),
            'framed_ip_address' => $this->input->post('framed_ip_address'),
            'mac_address' => $this->input->post('mac_address'),
            'last_seen' => $this->input->post('last_seen'),
            'accstarttime' => $this->input->post('accstarttime'),
            'accstoptime' => $this->input->post('accstoptime'),
            'accessiontime' => $this->input->post('accessiontime'),
            'up' => $this->input->post('up'),
            'down' => $this->input->post('down'),
            'status_koneksi' => $this->input->post('status_koneksi'),
            'nas_ip_address' => $this->input->post('nas_ip_address')
        );

        // Panggil metode update dari model
        $update_status = $this->Ibooster_model->update_data($data);

        // Cek apakah update berhasil
        if ($update_status) {
            // Kirimkan respon sukses
            echo json_encode(['status' => 'success', 'message' => 'Data berhasil diperbarui!']);
        } else {
            // Kirimkan respon gagal
            echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan. Data gagal diperbarui.']);
        }

        redirect('ibooster');
    }

    public function delete()
    {
        // Dapatkan 'no' dari input POST
        $no = $this->input->post('no');

        // Validasi input
        if (!$no) {
            echo json_encode(['status' => 'error', 'message' => 'No tidak ditemukan.']);
            return;
        }

        // Panggil model untuk menghapus data
        $delete_status = $this->Ibooster_model->delete_data($no);

        // Cek status penghapusan
        if ($delete_status) {
            echo json_encode(['status' => 'success', 'message' => 'Data berhasil dihapus.']);
        } else {
            echo json_encode(['status' => 'error', 'message' => 'Terjadi kesalahan saat menghapus data.']);
        }
    }

    public function upload_csv()
    {
        // Cek apakah file ada
        if (empty($_FILES['file']['name'])) {
            echo json_encode(['success' => false, 'message' => 'File tidak ditemukan.']);
            return;
        }

        // Ambil file sementara
        $file_tmp = $_FILES['file']['tmp_name'];
        $handle = fopen($file_tmp, 'r');

        // Cek apakah file dapat dibuka
        if (!$handle) {
            echo json_encode(['success' => false, 'message' => 'Gagal membuka file.']);
            return;
        }

        $data = [];
        fgetcsv($handle); // Lewati baris header

        // Baca baris per baris
        while (($row = fgetcsv($handle, 1000, ',')) !== FALSE) {
            // Pastikan jumlah kolom sesuai dengan yang diinginkan (36 kolom)
            if (count($row) == 36) {
                // Sesuaikan dengan kolom yang diinginkan
                $data[] = [
                    'no'                     => $row[0],   // no
                    'nd_inet'                => $row[1],   // nd_inet
                    'ip_embassy'             => $row[2],   // ip_embassy
                    'type_olt'               => $row[3],   // type_olt
                    'cid'                    => $row[4],   // cid
                    'ip_ne'                  => $row[5],   // ip_ne
                    'adsl_link_status'       => $row[6],   // adsl_link_status
                    'line_rate_1'            => $row[7],   // line_rate_1
                    'snr_1'                  => $row[8],   // snr_1
                    'attenuation_1'         => $row[9],   // attenuation_1
                    'attainable_rate_1'     => $row[10],  // attainable_rate_1
                    'line_rate_2'            => $row[11],  // line_rate_2
                    'snr_2'                  => $row[12],  // snr_2
                    'attenuation_2'         => $row[13],  // attenuation_2
                    'attainable_rate_2'     => $row[14],  // attainable_rate_2
                    'onu_link_status'        => $row[15],  // onu_link_status
                    'onu_serial_number'      => $row[16],  // onu_serial_number
                    'fiber_length'           => $row[17],  // fiber_length
                    'olt_tx'                 => $row[18],  // olt_tx
                    'olt_rx'                 => $row[19],  // olt_rx
                    'onu_tx'                 => $row[20],  // onu_tx
                    'onu_rx'                 => $row[21],  // onu_rx
                    'type_onu'               => $row[22],  // type_onu
                    'versionid'              => $row[23],  // versionid
                    'traffic_profile_up'     => $row[24],  // traffic_profile_up
                    'traffic_profile_down'   => $row[25],  // traffic_profile_down
                    'framed_ip_address'      => $row[26],  // framed_ip_address
                    'mac_address'            => $row[27],  // mac_address
                    'last_seen'              => $row[28],  // last_seen
                    'accstarttime'           => $row[29],  // accstarttime
                    'accstoptime'            => $row[30],  // accstoptime
                    'accessiontime'          => $row[31],  // accessiontime
                    'up'                     => $row[32],  // up
                    'down'                   => $row[33],  // down
                    'status_koneksi'         => $row[34],  // status_koneksi
                    'nas_ip_address'         => $row[35],  // nas_ip_address
                ];
            }
        }

        fclose($handle);

        // Cek jika data kosong
        if (empty($data)) {
            echo json_encode(['success' => false, 'message' => 'Data CSV kosong atau format tidak sesuai.']);
            return;
        }

        // Simpan batch ke database
        if ($this->Ibooster_model->insert_batch($data)) {
            echo json_encode(['success' => true, 'message' => 'Data berhasil diunggah.']);
        } else {
            echo json_encode(['success' => false, 'message' => 'Gagal menyimpan data.']);
        }
    }
}
