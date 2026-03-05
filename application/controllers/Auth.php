<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Auth extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Memuat library form validation, session, dan model M_auth
        $this->load->library('form_validation');
        $this->load->model('M_auth');
    }

    // Halaman utama form login
    public function index()
    {
        // Jika user sudah memiliki session (sudah login), arahkan ke Dashboard
        if ($this->session->userdata('logged_in')) {
            redirect('dashboard');
        }

        // Tampilkan halaman form login
        $this->load->view('auth/login');
    }

    // Proses pengecekan username dan password
    public function proses_login()
    {
        $username = $this->input->post('username', TRUE);
        $password = $this->input->post('password', TRUE);

        // Cari data user di database berdasarkan username
        $user = $this->M_auth->cek_username($username);

        // Jika username ditemukan di database
        if ($user) {
            // Cek kecocokan password yang diinput dengan password hash di database
            if (password_verify($password, $user->password)) {
                
                // Buat session untuk menyimpan data pengguna yang sedang login
                $data_session = array(
                    'id_user'      => $user->id_user,
                    'username'     => $user->username,
                    'nama_lengkap' => $user->nama_lengkap,
                    'role'         => $user->role,
                    'foto_profil'  => $user->foto_profil,
                    'logged_in'    => TRUE
                );
                $this->session->set_userdata($data_session);

                // Arahkan ke halaman dashboard
                redirect('dashboard');
            } else {
                // Jika password salah
                $this->session->set_flashdata('pesan', '<div style="color:red; margin-bottom:10px;">Password salah!</div>');
                redirect('auth');
            }
        } else {
            // Jika username tidak ditemukan
            $this->session->set_flashdata('pesan', '<div style="color:red; margin-bottom:10px;">Username tidak ditemukan!</div>');
            redirect('auth');
        }
    }

    // Proses keluar aplikasi
    public function logout()
    {
        // Hapus semua session
        $this->session->sess_destroy();
        redirect('auth');
    }
}