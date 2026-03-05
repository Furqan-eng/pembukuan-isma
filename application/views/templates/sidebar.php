<div class="bg-white border-end" id="sidebar-wrapper" style="min-width: 260px; z-index: 1000;">
            <div class="sidebar-heading p-4">
                <small class="text-uppercase fw-bold text-secondary letter-spacing-1" style="font-size: 0.75rem;">Menu Navigasi</small>
            </div>
            
            <div class="list-group list-group-flush px-3">
                <a href="<?= base_url('dashboard') ?>" 
                   class="list-group-item list-group-item-action py-3 border-0 rounded-3 mb-1 <?= ($this->uri->segment(1) == 'dashboard') ? 'active-menu' : 'text-dark' ?>">
                    <i class="fas fa-th-large me-3 shadow-sm icon-box"></i> Dashboard
                </a>

                <a href="<?= base_url('kas') ?>" 
                   class="list-group-item list-group-item-action py-3 border-0 rounded-3 mb-1 <?= ($this->uri->segment(1) == 'kas') ? 'active-menu' : 'text-dark' ?>">
                    <i class="fas fa-wallet me-3 shadow-sm icon-box text-primary"></i> Buku Kas ISMA
                </a>

                <a href="<?= base_url('donasi') ?>" 
                   class="list-group-item list-group-item-action py-3 border-0 rounded-3 mb-1 <?= ($this->uri->segment(1) == 'donasi') ? 'active-menu' : 'text-dark' ?>">
                    <i class="fas fa-hands-helping me-3 shadow-sm icon-box text-success"></i> Open Donasi
                </a>

                <div class="my-4 border-bottom mx-2"></div>

                <a href="<?= base_url('auth/logout') ?>" 
                   class="list-group-item list-group-item-action py-3 border-0 rounded-3 mb-1 text-danger fw-medium">
                    <i class="fas fa-sign-out-alt me-3 icon-box"></i> Keluar Aplikasi
                </a>
            </div>
        </div>
        <div id="page-content-wrapper">
            <div class="container-fluid mb-4">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb bg-transparent p-0">
                        <li class="breadcrumb-item"><a href="<?= base_url('dashboard') ?>" class="text-decoration-none">Home</a></li>
                        <li class="breadcrumb-item active" aria-current="page"><?= isset($judul) ? $judul : 'Dashboard'; ?></li>
                    </ol>
                </nav>
                <h3 class="fw-bold text-dark mb-0"><?= isset($judul) ? $judul : 'Ringkasan Statistik'; ?></h3>
            </div>

            <div class="container-fluid">
                <style>
    /* CSS Tambahan Khusus Sidebar */
    .letter-spacing-1 { letter-spacing: 1px; }
    
    .icon-box {
        width: 32px;
        height: 32px;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        background-color: #f8f9fa;
        border-radius: 8px;
        font-size: 0.9rem;
    }

    /* Styling Menu yang sedang Aktif */
    .active-menu {
        background-color: #0d6efd !important;
        color: #ffffff !important;
        box-shadow: 0 4px 12px rgba(13, 110, 253, 0.2);
    }

    .active-menu .icon-box {
        background-color: rgba(255, 255, 255, 0.2);
        color: white !important;
    }

    /* Hover effect untuk menu yang tidak aktif */
    .list-group-item-action:hover:not(.active-menu) {
        background-color: #f1f4f9;
        color: #0d6efd;
    }

    /* Mekanisme Responsive Sidebar */
    @media (max-width: 768px) {
        #sidebar-wrapper {
            margin-left: -260px; /* Sembunyikan sidebar di mobile secara default */
            position: absolute;
            height: 100%;
        }
        #wrapper.toggled #sidebar-wrapper {
            margin-left: 0; /* Tampilkan jika tombol toggle ditekan */
        }
    }
</style>