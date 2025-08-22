<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Login_model extends CI_Model
{

    public function check_user($nik, $password)
    {
        $this->db->where('nik', $nik);  // Cek nik di database
        $user = $this->db->get('user')->row_array();

        if ($user) {
            // Jika password di database sudah di-hash, gunakan password_verify()
            if (password_verify($password, $user['password'])) {
                return $user;
            }
        }
        return false;  // Return false jika nik atau password salah
    }
}
