<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Kas extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        
        // Cek apakah user sudah login
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('pesan', '<div style="color:red;">Anda harus login terlebih dahulu!</div>');
            redirect('auth');
        }
        
        // Memuat model M_transaksi untuk query ke database
        $this->load->model('M_transaksi');
    }

    // 1. Menampilkan Halaman Utama Data Kas ISMA
    public function index()
    {
        $data['judul'] = 'Buku Kas ISMA';
        $data['nama_user'] = $this->session->userdata('nama_lengkap');
        
        // Menangkap Filter Tanggal
        $tgl_mulai = $this->input->get('tgl_mulai');
        $tgl_akhir = $this->input->get('tgl_akhir');

        // Jika filter diisi, tambahkan kondisi WHERE
        if ($tgl_mulai && $tgl_akhir) {
            $this->db->where('tanggal >=', $tgl_mulai);
            $this->db->where('tanggal <=', $tgl_akhir);
        }

        // Urutkan dari terlama ke terbaru
        $this->db->order_by('tanggal', 'ASC');
        
        // Mengambil data transaksi khusus Kas ISMA (id_kategori = 1)
        $this->db->where('id_kategori', 1);
        $data['transaksi'] = $this->db->get('tb_transaksi')->result();

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('kas/index', $data);
        $this->load->view('templates/footer');
    }

    // 2. Menampilkan Form Tambah Data
    public function tambah()
    {
        $data['judul'] = 'Tambah Transaksi Kas ISMA';
        $data['nama_user'] = $this->session->userdata('nama_lengkap');

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('kas/tambah', $data);
        $this->load->view('templates/footer');
    }

    // 3. Proses Menyimpan Data Baru ke Database
    public function tambah_aksi()
    {
        $tanggal    = $this->input->post('tanggal');
        $keterangan = $this->input->post('keterangan');
        $jenis      = $this->input->post('jenis');
        $nominal    = $this->input->post('nominal');

        $data = array(
            'tanggal'    => $tanggal,
            'keterangan' => $keterangan,
            'jenis'      => $jenis,
            'nominal'    => $nominal,
            'id_kategori'=> 1 // Set statis 1 karena ini khusus Kas ISMA
        );

        $this->M_transaksi->insert_transaksi($data);
        $this->session->set_flashdata('pesan', '<div style="color:green; margin-bottom:10px;">Data berhasil ditambahkan!</div>');
        redirect('kas');
    }

    // 4. Menampilkan Form Edit Data
    public function edit($id_transaksi)
    {
        $data['judul'] = 'Edit Transaksi Kas ISMA';
        $data['nama_user'] = $this->session->userdata('nama_lengkap');
        
        // Mengambil 1 baris data yang akan diedit berdasarkan ID
        $data['kas'] = $this->M_transaksi->get_transaksi_by_id($id_transaksi);

        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('kas/edit', $data);
        $this->load->view('templates/footer');
    }

    // 5. Proses Mengupdate Data ke Database
    public function edit_aksi()
    {
        $id_transaksi = $this->input->post('id_transaksi');
        $tanggal      = $this->input->post('tanggal');
        $keterangan   = $this->input->post('keterangan');
        $jenis        = $this->input->post('jenis');
        $nominal      = $this->input->post('nominal');

        $data = array(
            'tanggal'    => $tanggal,
            'keterangan' => $keterangan,
            'jenis'      => $jenis,
            'nominal'    => $nominal
        );

        $this->M_transaksi->update_transaksi($id_transaksi, $data);
        $this->session->set_flashdata('pesan', '<div style="color:blue; margin-bottom:10px;">Data berhasil diperbarui!</div>');
        redirect('kas');
    }

    // 6. Proses Menghapus Data
    public function hapus($id_transaksi)
    {
        $this->M_transaksi->delete_transaksi($id_transaksi);
        $this->session->set_flashdata('pesan', '<div style="color:red; margin-bottom:10px;">Data berhasil dihapus!</div>');
        redirect('kas');
    }

    // --- 7. EXPORT KE EXCEL ---
    public function export_excel()
    {
        $tgl_mulai = $this->input->get('tgl_mulai');
        $tgl_akhir = $this->input->get('tgl_akhir');

        // Filter Tanggal
        if ($tgl_mulai && $tgl_akhir) {
            $this->db->where('tanggal >=', $tgl_mulai);
            $this->db->where('tanggal <=', $tgl_akhir);
            $data['periode'] = date('d-m-Y', strtotime($tgl_mulai)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir));
        } else {
            $data['periode'] = 'Semua Waktu';
        }

        $this->db->where('id_kategori', 1); // Wajib! Agar hanya data Kas ISMA
        $this->db->order_by('tanggal', 'ASC');
        $data['transaksi'] = $this->db->get('tb_transaksi')->result(); 
        
        $data['is_excel'] = true; 

        // Bersihkan buffer agar tidak ERR_INVALID_RESPONSE
        if (ob_get_length() > 0) {
            ob_clean();
        }

        // Setting header agar terbaca sebagai file Excel (.xls)
        header("Content-type: application/vnd-ms-excel");
        header("Content-Disposition: attachment; filename=Laporan_Kas_ISMA_" . date('d-m-Y') . ".xls");
        header("Pragma: no-cache");
        header("Expires: 0");

        // Load view khusus export kas
        $this->load->view('kas/export_kas', $data);
    }

    // --- 8. EXPORT KE PDF ---
    public function export_pdf()
    {
        $tgl_mulai = $this->input->get('tgl_mulai');
        $tgl_akhir = $this->input->get('tgl_akhir');

        // Filter Tanggal
        if ($tgl_mulai && $tgl_akhir) {
            $this->db->where('tanggal >=', $tgl_mulai);
            $this->db->where('tanggal <=', $tgl_akhir);
            $data['periode'] = date('d-m-Y', strtotime($tgl_mulai)) . ' s/d ' . date('d-m-Y', strtotime($tgl_akhir));
        } else {
            $data['periode'] = 'Semua Waktu';
        }

        $this->db->where('id_kategori', 1); // Wajib! Agar hanya data Kas ISMA
        $this->db->order_by('tanggal', 'ASC');
        $data['transaksi'] = $this->db->get('tb_transaksi')->result();
        
        $this->load->library('dompdf_gen'); 

        // Load view khusus export kas
        $html = $this->load->view('kas/export_kas', $data, true);

        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait');
        $this->dompdf->render();

        $this->dompdf->stream("Laporan_Kas_ISMA_" . date('d-m-Y') . ".pdf", array('Attachment' => 0));
    }
}