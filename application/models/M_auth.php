<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_auth extends CI_Model {

    /**
     * Fungsi untuk mencari data pengguna berdasarkan username.
     * Digunakan oleh Auth.php untuk memvalidasi saat proses login.
     */
    public function cek_username($username)
    {
        // Mencari pencocokan username di tabel tb_users
        $this->db->where('username', $username);
        $query = $this->db->get('tb_users');
        
        // Mengembalikan 1 baris data (object) jika ditemukan, atau NULL jika tidak ada
        return $query->row(); 
    }

    /**
     * Fungsi untuk mengambil data user berdasarkan ID.
     * (Opsional: Berguna jika ke depannya Anda ingin membuat fitur Edit Profil / Ganti Password).
     */
    public function get_user_by_id($id_user)
    {
        $this->db->where('id_user', $id_user);
        $query = $this->db->get('tb_users');
        
        return $query->row();
    }

}