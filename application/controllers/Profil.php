<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Profil extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        // Cek login
        if (!$this->session->userdata('logged_in')) {
            redirect('auth');
        }
    }

    public function index()
    {
        $data['judul'] = 'Profil Saya';
        $data['nama_user'] = $this->session->userdata('nama_lengkap');
        
        // Ambil data user dari database berdasarkan ID di session
        $id_user = $this->session->userdata('id_user');
        $data['user'] = $this->db->get_where('tb_users', ['id_user' => $id_user])->row();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('profil/index', $data);
        $this->load->view('templates/footer');
    }

    public function update()
    {
        $id_user = $this->session->userdata('id_user');
        $nama_lengkap = $this->input->post('nama_lengkap');
        $username = $this->input->post('username');
        $password_baru = $this->input->post('password');

        // Siapkan array data yang akan diupdate
        $data_update = [
            'nama_lengkap' => $nama_lengkap,
            'username' => $username
        ];
        if (isset($data_update['foto_profil'])) {
        $this->session->set_userdata('foto_profil', $data_update['foto_profil']);
        }
        // Jika password diisi, berarti user ingin ganti password
        if (!empty($password_baru)) {
            $data_update['password'] = password_hash($password_baru, PASSWORD_BCRYPT);
        }

        // Cek jika ada file foto yang diunggah
        $upload_image = $_FILES['foto_profil']['name'];

        if ($upload_image) {
            $config['upload_path']   = './assets/img/profil/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size']      = 10048; // Maksimal 2MB
            $config['encrypt_name']  = TRUE; // Enkripsi nama file agar tidak bentrok

            $this->load->library('upload', $config);

            if ($this->upload->do_upload('foto_profil')) {
                // Hapus foto lama jika bukan default.png
                $user_lama = $this->db->get_where('tb_users', ['id_user' => $id_user])->row();
                if ($user_lama->foto_profil != 'default.png') {
                    $path_lama = './assets/img/profil/' . $user_lama->foto_profil;
                    if (file_exists($path_lama)) {
                        unlink($path_lama); // Hapus file fisik
                    }
                }

                // Ambil nama file baru dan masukkan ke array update
                $baru = $this->upload->data('file_name');
                $data_update['foto_profil'] = $baru;
            } else {
                // Jika gagal upload
                $this->session->set_flashdata('pesan', '<div class="alert alert-danger">Gagal mengunggah foto: ' . $this->upload->display_errors() . '</div>');
                redirect('profil');
            }
        }

        // Lakukan update ke database
        $this->db->where('id_user', $id_user);
        $this->db->update('tb_users', $data_update);

        // Update session nama_lengkap jika diubah
        $this->session->set_userdata('nama_lengkap', $nama_lengkap);

        $this->session->set_flashdata('pesan', '<div class="alert alert-success alert-dismissible fade show rounded-3"><i class="fas fa-check-circle me-2"></i>Profil berhasil diperbarui!<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button></div>');
        redirect('profil');
    }
}