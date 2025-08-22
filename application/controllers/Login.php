<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        $this->load->model('Login_model');
        $this->load->library('session');
    }

    public function index()
    {
        $this->load->view('auth/login');
    }

    public function process()
    {
        $nik = $this->input->post('nik');
        $password = $this->input->post('password');

        $user = $this->Login_model->check_user($nik, $password);

        if ($user) {
            // Set session data jika login berhasil
            $this->session->set_userdata('user_id', $user['id']);
            $this->session->set_userdata('nik', $user['nik']);
            redirect('analisis');  // Redirect ke halaman dashboard
        } else {
            // Jika login gagal, kembali ke halaman login dengan pesan error
            $this->session->set_flashdata('error', 'NIK atau password salah');
            redirect('login');
        }
    }

    public function logout()
    {
        $this->session->unset_userdata('user_id');
        $this->session->unset_userdata('nik');
        redirect('login');
    }
}
