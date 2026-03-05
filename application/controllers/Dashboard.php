<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Dashboard extends CI_Controller {

    public function __construct()
    {
        parent::__construct();
        
        // Proteksi Halaman: Cek apakah user sudah login. Jika belum, lempar kembali ke form login.
        if (!$this->session->userdata('logged_in')) {
            $this->session->set_flashdata('pesan', '<div style="color:red; margin-bottom:10px;">Anda harus login terlebih dahulu!</div>');
            redirect('auth');
        }
        
        // Memuat model M_transaksi untuk melakukan perhitungan ke database
        $this->load->model('M_transaksi');
    }

    public function index()
    {
        // Asumsi: Kita akan membuat fungsi hitung_saldo($id_kategori) di dalam M_transaksi nantinya
        // id_kategori 1 = Kas ISMA, id_kategori 2 = Open Donasi
        
        $saldo_kas = $this->M_transaksi->hitung_saldo(1);
        $saldo_donasi = $this->M_transaksi->hitung_saldo(2);
        
        // Menjumlahkan total keseluruhan kas
        $total_semua = $saldo_kas + $saldo_donasi;

        // Menyiapkan data (variabel) yang akan dikirim dan ditampilkan di file View
        $data = array(
            'judul'        => 'Dashboard - Rekapitulasi Kas ISMA',
            'saldo_kas'    => $saldo_kas,
            'saldo_donasi' => $saldo_donasi,
            'total_semua'  => $total_semua,
            'nama_user'    => $this->session->userdata('nama_lengkap') // Mengambil nama dari session login
        );

        // Memuat urutan tampilan (Views)
        $this->load->view('templates/header', $data);
        $this->load->view('templates/sidebar', $data);
        $this->load->view('dashboard/index', $data);
        $this->load->view('templates/footer');
    }

    // --- EXPORT KESELURUHAN KE EXCEL ---
    public function export_excel()
    {
        // 1. Ambil data Kas Utama (id_kategori = 1)
        $this->db->where('id_kategori', 1);
        $this->db->order_by('tanggal', 'ASC');
        $data['kas'] = $this->db->get('tb_transaksi')->result();

        // 2. Ambil data Open Donasi (id_kategori = 2)
        $this->db->where('id_kategori', 2);
        $this->db->order_by('tanggal', 'ASC');
        $data['donasi'] = $this->db->get('tb_transaksi')->result();
        
        // 3. Hitung Saldo untuk Rekap
        $data['saldo_kas'] = $this->hitung_saldo(1);
        $data['saldo_donasi'] = $this->hitung_saldo(2);
        $data['total_semua'] = $data['saldo_kas'] + $data['saldo_donasi'];

        $this->load->library('dompdf_gen'); 
        $html = $this->load->view('dashboard/export_semua', $data, true);

        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait'); 
        $this->dompdf->render();
        $this->dompdf->stream("Laporan_Gabungan_ISMA_" . date('d-m-Y') . ".pdf", array('Attachment' => 0));
    }

    // --- EXPORT KESELURUHAN KE PDF ---
   public function export_pdf()
    {
        // 1. Ambil data Kas Utama (id_kategori = 1)
        $this->db->where('id_kategori', 1);
        $this->db->order_by('tanggal', 'ASC');
        $data['kas'] = $this->db->get('tb_transaksi')->result();

        // 2. Ambil data Open Donasi (id_kategori = 2)
        $this->db->where('id_kategori', 2);
        $this->db->order_by('tanggal', 'ASC');
        $data['donasi'] = $this->db->get('tb_transaksi')->result();
        
        // 3. Hitung Saldo untuk Rekap
        $data['saldo_kas'] = $this->hitung_saldo(1);
        $data['saldo_donasi'] = $this->hitung_saldo(2);
        $data['total_semua'] = $data['saldo_kas'] + $data['saldo_donasi'];

        $this->load->library('dompdf_gen'); 
        $html = $this->load->view('dashboard/export_semua', $data, true);

        $this->dompdf->loadHtml($html);
        $this->dompdf->setPaper('A4', 'portrait'); 
        $this->dompdf->render();
        $this->dompdf->stream("Laporan_Gabungan_ISMA_" . date('d-m-Y') . ".pdf", array('Attachment' => 0));
    }

    // Fungsi bantuan untuk hitung saldo di controller
    private function hitung_saldo($id_kat) {
        $this->db->select('SUM(CASE WHEN jenis = "Masuk" THEN nominal ELSE -nominal END) as total');
        $this->db->where('id_kategori', $id_kat);
        $res = $this->db->get('tb_transaksi')->row();
        return $res->total ? $res->total : 0;
    }
}