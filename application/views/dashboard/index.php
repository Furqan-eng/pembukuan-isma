<?php if($this->session->flashdata('pesan')): ?>
    <div class="alert alert-success alert-dismissible fade show rounded-3 shadow-sm border-0 mb-4" role="alert">
        <i class="fas fa-check-circle me-2"></i>
        <?= strip_tags($this->session->flashdata('pesan')); ?> Selamat datang kembali, <strong><?= isset($nama_user) ? $nama_user : 'Admin'; ?></strong>.
        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
    </div>
<?php endif; ?>

<div class="row g-4 mb-4 mt-2">
    
    <div class="col-12 col-md-6 col-xl-4">
        <div class="card text-white h-100 border-0 modern-card" style="background: linear-gradient(135deg, #0d6efd 0%, #0a58ca 100%);">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-white-50 fw-semibold mb-1 letter-spacing-1 text-uppercase" style="font-size: 0.8rem;">Saldo Kas ISMA</p>
                        <h2 class="mb-0 fw-bold">Rp <?= number_format($saldo_kas, 0, ',', '.'); ?></h2>
                    </div>
                    <div class="icon-circle bg-white bg-opacity-25 text-white">
                        <i class="fas fa-wallet"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-2">
                        <i class="fas fa-info-circle me-1"></i> Buku Kas Utama
                    </span>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 px-4 pb-4 pt-0">
                <a href="<?= base_url('kas') ?>" class="text-white text-decoration-none fw-medium btn-link-custom">
                    Buka Buku Kas <i class="fas fa-arrow-right ms-2 transition-icon"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-6 col-xl-4">
        <div class="card text-white h-100 border-0 modern-card" style="background: linear-gradient(135deg, #198754 0%, #146c43 100%);">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="text-white-50 fw-semibold mb-1 letter-spacing-1 text-uppercase" style="font-size: 0.8rem;">Saldo Open Donasi</p>
                        <h2 class="mb-0 fw-bold">Rp <?= number_format($saldo_donasi, 0, ',', '.'); ?></h2>
                    </div>
                    <div class="icon-circle bg-white bg-opacity-25 text-white">
                        <i class="fas fa-hands-helping"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="badge bg-white bg-opacity-25 text-white rounded-pill px-3 py-2">
                        <i class="fas fa-heart me-1"></i> Donasi Masyarakat
                    </span>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 px-4 pb-4 pt-0">
                <a href="<?= base_url('donasi') ?>" class="text-white text-decoration-none fw-medium btn-link-custom">
                    Buka Data Donasi <i class="fas fa-arrow-right ms-2 transition-icon"></i>
                </a>
            </div>
        </div>
    </div>

    <div class="col-12 col-md-12 col-xl-4">
        <div class="card text-white h-100 border-0 modern-card" style="background: linear-gradient(135deg, #ffc107 0%, #ffb300 100%); color: #422000 !important;">
            <div class="card-body p-4">
                <div class="d-flex justify-content-between align-items-start mb-3">
                    <div>
                        <p class="fw-semibold mb-1 letter-spacing-1 text-uppercase" style="font-size: 0.8rem; color: rgba(66, 32, 0, 0.7);">Total Keseluruhan</p>
                        <h2 class="mb-0 fw-bold" style="color: #422000;">Rp <?= number_format($total_semua, 0, ',', '.'); ?></h2>
                    </div>
                    <div class="icon-circle" style="background-color: rgba(66, 32, 0, 0.1); color: #422000;">
                        <i class="fas fa-coins"></i>
                    </div>
                </div>
                <div class="mt-3">
                    <span class="badge rounded-pill px-3 py-2" style="background-color: rgba(66, 32, 0, 0.1); color: #422000;">
                        <i class="fas fa-calculator me-1"></i> Gabungan Kas & Donasi
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

<div class="row mb-5">
    <div class="col-12 d-flex flex-column flex-md-row gap-3">
        <a href="<?= base_url('dashboard/export_excel') ?>" class="btn btn-warning text-white shadow-sm py-3 rounded-3 flex-grow-1 fw-bold fs-6">
            <i class="fas fa-file-excel me-2 fs-5 align-middle"></i> Download Laporan Excel (Semua Data)
        </a>
        <a href="<?= base_url('dashboard/export_pdf') ?>" target="_blank" class="btn btn-danger shadow-sm py-3 rounded-3 flex-grow-1 fw-bold fs-6">
            <i class="fas fa-file-pdf me-2 fs-5 align-middle"></i> Download Laporan PDF (Semua Data)
        </a>
    </div>
</div>

<style>
    .modern-card {
        border-radius: 1.25rem;
        box-shadow: 0 10px 20px rgba(0,0,0,0.05);
        transition: transform 0.3s ease, box-shadow 0.3s ease;
    }
    
    .modern-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 30px rgba(0,0,0,0.1);
    }

    .icon-circle {
        width: 54px;
        height: 54px;
        border-radius: 50%;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 1.5rem;
    }

    .btn-link-custom:hover .transition-icon {
        transform: translateX(5px);
    }

    .transition-icon {
        transition: transform 0.2s ease;
    }
</style>