<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Auth extends CI_Controller
{

    public function __construct()
    {
        parent::__construct();
        // Load model, helper, or library if needed
        $this->load->helper('url');
        $this->load->helper('auth_helper');
        $this->load->model('User_model');
    }

    public function index()
    {


        $data['judul'] = 'Login'; // Judul halaman

        $this->load->view('templates/header', $data);
        $this->load->view('auth/login'); // View login sesuai dengan struktur Anda
        $this->load->view('templates/footer');
    }

    public function process_login()
    {
        $nik = $this->input->post('nik');
        $password = $this->input->post('password');
    
        $user = $this->User_model->check_login($nik, $password);
    
        if ($user) {
            // Set session data
            $session_data = [
                'nik' => $user->nik,
                'nama' => $user->nama,
                'role' => $user->role,
                'logged_in' => TRUE
            ];
            $this->session->set_userdata($session_data);
    
            // Set flashdata for login success
            $this->session->set_flashdata('login_success', 'Login success ' . ucfirst($user->role));
    
            redirect('analisis');
        } else {
            // Set flashdata for login error
            $this->session->set_flashdata('error', 'NIK atau Password salah!');
            redirect('auth');
        }
    }
    

    public function logout()
    {
        $this->session->sess_destroy();
        redirect('auth');
    }
}
