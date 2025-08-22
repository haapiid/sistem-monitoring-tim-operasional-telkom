<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User extends MY_Controller
{
    public function __construct()
    {
        parent::__construct();
        $this->load->model('User_model');
        $this->load->library('form_validation');
        $this->load->helper('url');
    }

    // Tampilkan semua user
    public function index()
    {
        $data['judul'] = 'User';
        $data['users'] = $this->User_model->get_all_users();
        $data['sectors'] = $this->User_model->get_all_sectors();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar');
        $this->load->view('admin/user/index', $data);
        $this->load->view('templates/footer');
    }

    // Tambahkan user
    public function add_user()
    {
        $this->form_validation->set_rules('nik', 'NIK', 'required|is_unique[user.nik]');
        $this->form_validation->set_rules('nama', 'Nama', 'required');
        $this->form_validation->set_rules('sektor', 'Sektor', 'required|integer');
        $this->form_validation->set_rules('role', 'Role', 'required|in_list[admin,team leader,viewer]');
        $this->form_validation->set_rules('password', 'Password', 'required|min_length[6]');

        if ($this->form_validation->run() === FALSE) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('user');
        }

        $data = [
            'nik'      => htmlspecialchars($this->input->post('nik'), ENT_QUOTES),
            'nama'     => htmlspecialchars($this->input->post('nama'), ENT_QUOTES),
            'sektor'   => (int) $this->input->post('sektor'),
            'role'     => $this->input->post('role'),
            'password' => $this->input->post('password')
        ];

        $result = $this->User_model->insert_user($data);

        if ($result['status']) {
            $this->session->set_flashdata('success', 'User berhasil ditambahkan.');
        } else {
            $this->session->set_flashdata('error', $result['message']);
        }

        redirect('user');
    }

    // Edit user (kecuali password)
    public function edit_user()
    {
        $id = $this->input->post('id');
        $data = [
            'nik' => $this->input->post('nik'),
            'nama' => $this->input->post('nama'),
            'sektor' => $this->input->post('sektor'),
            'role' => $this->input->post('role'),
        ];

        // Jika password diisi, update password
        if (!empty($this->input->post('password'))) {
            $data['password'] = password_hash($this->input->post('password'), PASSWORD_DEFAULT);
        }

        if ($this->User_model->update_user($id, $data)) {
            $this->session->set_flashdata('success', 'User berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', 'Gagal memperbarui user.');
        }

        redirect('user');
    }

    // Update password
    public function update_password()
    {
        $id = $this->input->post('id');
        $password_lama = $this->input->post('password_lama');
        $password_baru = $this->input->post('password_baru');
        $konfirmasi_password = $this->input->post('konfirmasi_password');

        if (empty($password_lama) || empty($password_baru) || empty($konfirmasi_password)) {
            $this->session->set_flashdata('error', 'Semua field harus diisi.');
            redirect('users');
        }

        if ($password_baru !== $konfirmasi_password) {
            $this->session->set_flashdata('error', 'Konfirmasi password tidak cocok.');
            redirect('users');
        }

        $result = $this->User_model->update_password($id, $password_lama, $password_baru);

        if ($result['status']) {
            $this->session->set_flashdata('success', 'Password berhasil diperbarui.');
        } else {
            $this->session->set_flashdata('error', $result['message']);
        }

        redirect('user');
    }

    // Hapus user berdasarkan ID
    public function delete_user($id)
    {
        $result = $this->User_model->delete_user($id);

        if ($result['status']) {
            $this->session->set_flashdata('success', 'User berhasil dihapus.');
        } else {
            $this->session->set_flashdata('error', $result['message']);
        }

        redirect('user');
    }
}
