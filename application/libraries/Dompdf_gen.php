<?php
defined('BASEPATH') OR exit('No direct script access allowed');

// Panggil autoloader bawaan Composer
require_once FCPATH . 'vendor/autoload.php';

use Dompdf\Dompdf;
use Dompdf\Options;

class Dompdf_gen {
    
    public function __construct() {
        // Ambil instance super object CodeIgniter
        $ci =& get_instance();
        
        // Konfigurasi Dompdf (Sangat penting agar bisa memuat gambar Kop Surat)
        $options = new Options();
        $options->set('isRemoteEnabled', TRUE);
        $options->set('chroot', FCPATH); // Membatasi akses file hanya di folder project
        
        // Buat object Dompdf dan tempelkan ke super object CI
        // Sehingga bisa dipanggil dengan $this->dompdf
        $ci->dompdf = new Dompdf($options);
    }
}