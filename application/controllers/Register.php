<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Register extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Memuat library form validation & session
        $this->load->library('form_validation');
    }

    // Menampilkan halaman form pendaftaran
    public function index()
    {
        // Opsional: Jika Anda ingin membatasi bahwa hanya Admin yang sudah login 
        // yang bisa membuat akun baru, hapus tanda komentar pada 4 baris di bawah ini:
        
        // if (!$this->session->userdata('logged_in') || $this->session->userdata('role') != 'Admin') {
        //     $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Hanya Admin yang dapat membuat akun baru!</div>');
        //     redirect('auth');
        // }

        $this->load->view('auth/register');
    }

    // Proses menyimpan data ke database
    public function simpan()
    {
        $nama_lengkap = $this->input->post('nama_lengkap', TRUE);
        $username     = $this->input->post('username', TRUE);
        $password     = $this->input->post('password', TRUE);
        $role         = $this->input->post('role', TRUE);

        // Mengecek apakah username sudah ada di database
        $this->db->where('username', $username);
        $cek_username = $this->db->get('tb_users')->num_rows();

        if ($cek_username > 0) {
            // Jika username sudah terpakai
            $this->session->set_flashdata('pesan', '<div class="alert alert-danger alert-dismissible fade show rounded-3 text-sm py-2" role="alert"><i class="fas fa-exclamation-circle me-2"></i>Username sudah digunakan! Silakan cari username lain.<button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect('register');
        } else {
            // Jika username tersedia, enkripsi password dan simpan
            $data = array(
                'nama_lengkap' => $nama_lengkap,
                'username'     => $username,
                // Menggunakan password_hash BCRYPT (standar keamanan modern PHP)
                'password'     => password_hash($password, PASSWORD_BCRYPT), 
                'role'         => $role
            );

            $this->db->insert('tb_users', $data);
            
            // Arahkan kembali ke halaman login setelah sukses
            $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show rounded-3 text-sm py-2" role="alert"><i class="fas fa-check-circle me-2"></i>Akun berhasil dibuat! Silakan login dengan akun baru Anda.<button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button></div>');
            redirect('auth');
        }
    }
}