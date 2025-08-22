<?php
defined('BASEPATH') or exit('No direct script access allowed');

class User_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    // Ambil semua user dengan join ke tabel sektor
    public function get_all_users()
    {
        $this->db->select('user.id, user.nik, user.nama, sektor.sektor, user.role');
        $this->db->from('user');
        $this->db->join('sektor', 'user.sektor = sektor.id', 'left');
        return $this->db->get()->result_array();
    }

    // Ambil user berdasarkan ID dengan sektor
    public function get_user_by_id($id)
    {
        $this->db->select('user.id, user.nik, user.nama, sektor.sektor, user.role, user.password');
        $this->db->from('user');
        $this->db->join('sektor', 'user.sektor = sektor.id', 'left');
        $this->db->where('user.id', $id);
        return $this->db->get()->row_array();
    }

    // Insert user
    public function insert_user($data)
    {
        // Validasi role
        if (!in_array($data['role'], ['admin', 'team leader', 'viewer'])) {
            return ['status' => false, 'message' => 'Role tidak valid'];
        }

        // Validasi sektor harus ada di tabel sektor
        if (!$this->validate_sector($data['sektor'])) {
            return ['status' => false, 'message' => 'Sektor tidak valid'];
        }

        // Hash password
        $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);

        if ($this->db->insert('user', $data)) {
            return ['status' => true, 'message' => 'User berhasil ditambahkan'];
        } else {
            return ['status' => false, 'message' => 'Gagal menambahkan user'];
        }
    }

    // Update user
    public function update_user($id, $data)
    {
        $this->db->where('id', $id);
        if ($this->db->update('user', $data)) {
            return ['status' => true, 'message' => 'User berhasil diperbarui'];
        } else {
            return ['status' => false, 'message' => 'Gagal memperbarui user'];
        }
    }

    // Update password user
    public function update_password($id, $old_password, $new_password)
    {
        $user = $this->get_user_by_id($id);

        if (!$user) {
            return ['status' => false, 'message' => 'User tidak ditemukan'];
        }

        // Validasi password lama
        if (!password_verify($old_password, $user['password'])) {
            return ['status' => false, 'message' => 'Password lama salah'];
        }

        // Hash password baru
        $hashed_new_password = password_hash($new_password, PASSWORD_DEFAULT);

        // Update password
        $this->db->where('id', $id);
        if ($this->db->update('user', ['password' => $hashed_new_password])) {
            return ['status' => true, 'message' => 'Password berhasil diperbarui'];
        } else {
            return ['status' => false, 'message' => 'Gagal memperbarui password'];
        }
    }

    // Hapus user berdasarkan ID
    public function delete_user($id)
    {
        if ($this->db->delete('user', ['id' => $id])) {
            return ['status' => true, 'message' => 'User berhasil dihapus'];
        } else {
            return ['status' => false, 'message' => 'Gagal menghapus user'];
        }
    }

    // Ambil semua sektor dari tabel sektor
    public function get_all_sectors()
    {
        return $this->db->get('sektor')->result_array();
    }

    // Validasi sektor
    public function validate_sector($sektor_id)
    {
        $this->db->where('id', $sektor_id);
        return $this->db->get('sektor')->row_array() ? true : false;
    }

    // Cek apakah user sudah ada di tabel tim_leader
    public function is_team_leader($user_id)
    {
        $this->db->where('user_id', $user_id);
        return $this->db->get('tim_leader')->row_array() ? true : false;
    }

    // Ambil semua team leader dengan join ke tabel user dan sektor
    public function get_all_team_leaders()
    {
        $this->db->select('tim_leader.id, user.nik, user.nama, sektor.sektor');
        $this->db->from('tim_leader');
        $this->db->join('user', 'tim_leader.user_id = user.id', 'left');
        $this->db->join('sektor', 'user.sektor = sektor.id', 'left');
        return $this->db->get()->result_array();
    }
    public function get_user_by_nik($nik)
    {
        return $this->db->get_where('user', ['nik' => $nik])->row();
    }
    public function check_login($nik, $password)
    {
        $this->db->where('nik', $nik);
        $user = $this->db->get('user')->row();

        if ($user && password_verify($password, $user->password)) {
            return $user;
        }
        return false;
    }
}
