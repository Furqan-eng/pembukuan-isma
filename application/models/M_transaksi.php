<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class M_transaksi extends CI_Model {

    // 1. Mengambil semua data transaksi berdasarkan kategori (1: Kas ISMA, 2: Open Donasi)
    public function get_transaksi_by_kategori($id_kategori)
    {
        $this->db->where('id_kategori', $id_kategori);
        // Diurutkan berdasarkan tanggal secara Ascending (dari yang terlama ke terbaru)
        // Ini penting agar saat perhitungan "saldo berjalan" di tabel (View) hasilnya akurat
        $this->db->order_by('tanggal', 'ASC'); 
        $query = $this->db->get('tb_transaksi');
        
        return $query->result();
    }

    // 2. Menyimpan data transaksi baru ke database
    public function insert_transaksi($data)
    {
        return $this->db->insert('tb_transaksi', $data);
    }

    // 3. Mengambil 1 baris data transaksi berdasarkan ID (Digunakan untuk form Edit)
    public function get_transaksi_by_id($id_transaksi)
    {
        $this->db->where('id_transaksi', $id_transaksi);
        $query = $this->db->get('tb_transaksi');
        
        return $query->row();
    }

    // 4. Memperbarui data transaksi yang sudah ada
    public function update_transaksi($id_transaksi, $data)
    {
        $this->db->where('id_transaksi', $id_transaksi);
        return $this->db->update('tb_transaksi', $data);
    }

    // 5. Menghapus data transaksi dari database
    public function delete_transaksi($id_transaksi)
    {
        $this->db->where('id_transaksi', $id_transaksi);
        return $this->db->delete('tb_transaksi');
    }

    // 6. Menghitung saldo akhir (Total Pemasukan dikurang Total Pengeluaran)
    // Fungsi ini dipakai oleh Dashboard.php untuk menampilkan ringkasan uang
    public function hitung_saldo($id_kategori)
    {
        // A. Hitung total uang 'Masuk'
        $this->db->select_sum('nominal');
        $this->db->where('id_kategori', $id_kategori);
        $this->db->where('jenis', 'Masuk');
        $query_masuk = $this->db->get('tb_transaksi')->row();
        // Jika null (belum ada data), jadikan 0
        $total_masuk = $query_masuk->nominal ? $query_masuk->nominal : 0; 

        // B. Hitung total uang 'Keluar'
        $this->db->select_sum('nominal');
        $this->db->where('id_kategori', $id_kategori);
        $this->db->where('jenis', 'Keluar');
        $query_keluar = $this->db->get('tb_transaksi')->row();
        // Jika null (belum ada data), jadikan 0
        $total_keluar = $query_keluar->nominal ? $query_keluar->nominal : 0; 

        // C. Rumus Saldo: Masuk - Keluar
        $saldo_akhir = $total_masuk - $total_keluar;
        
        return $saldo_akhir;
    }

}