<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title><?= isset($judul) ? $judul : 'Aplikasi Pembukuan ISMA'; ?></title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.ico') ?>">
    <link href="https://fonts.googleapis.com/css2?family=Lexend:wght@400;600;700&family=Inter:wght@300;400;500;600&display=swap" rel="stylesheet">
    
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        :root {
            --primary-green: #10b981;
            --dark-green: #064e3b;
            --soft-bg: #fdfdfd;
        }

        body {
            font-family: 'Inter', sans-serif;
            background-color: var(--soft-bg);
            color: #1f2937;
            overflow-x: hidden;
        }

        /* --- MODERN NAVBAR (Responsif & Glassmorphism) --- */
        .navbar-custom {
            background: rgba(255, 255, 255, 0.9);
            backdrop-filter: blur(12px); /* Efek kaca modern */
            -webkit-backdrop-filter: blur(12px);
            border-bottom: 1px solid rgba(0, 0, 0, 0.05);
            padding: 0.75rem 1.25rem;
            z-index: 1050;
        }

        /* Logo Tanpa Bingkai */
        .brand-logo {
            width: 48px;
            height: 48px;
            object-fit: contain; /* Mempertahankan rasio logo asli tanpa distorsi */
            transition: transform 0.3s ease;
        }

        .navbar-brand:hover .brand-logo {
            transform: scale(1.05);
        }

        /* Font Nama Organisasi (Lexend) */
        .brand-text-container {
            line-height: 1.1;
        }

        .brand-title {
            font-family: 'Lexend', sans-serif;
            font-size: 1.25rem;
            font-weight: 700;
            background: linear-gradient(135deg, #059669 0%, #064e3b 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            display: block;
        }

        .brand-subtitle {
            font-size: 0.75rem;
            color: #6b7280;
            font-weight: 500;
            display: block;
            margin-top: 3px;
        }

        /* Profil Pengguna */
        .user-profile-img {
            width: 40px;
            height: 40px;
            border-radius: 12px; /* Kotak membulat (Squircle) lebih modern dari bulat sempurna */
            object-fit: cover;
            border: 2px solid #ecfdf5;
            transition: all 0.3s ease;
        }

        .dropdown-toggle::after {
            display: none; /* Hilangkan panah dropdown standar */
        }

        /* Wrapper & Layout */
        #wrapper {
            display: flex;
            width: 100%;
            padding-top: 5px;
        }

        #page-content-wrapper {
            width: 100%;
            padding: 24px;
            min-height: 100vh;
        }

        /* --- RESPONSIVITAS TINGGI --- */
        @media (max-width: 991.98px) {
            .brand-title {
                font-size: 1.1rem;
            }
        }

        @media (max-width: 767.98px) {
            .navbar-custom {
                padding: 0.5rem 1rem;
            }
            .brand-logo {
                width: 38px;
                height: 38px;
            }
            .brand-title {
                font-size: 0.9rem;
                max-width: 180px;
                white-space: nowrap;
                overflow: hidden;
                text-overflow: ellipsis;
            }
            .brand-subtitle {
                font-size: 0.65rem;
            }
            #page-content-wrapper {
                padding: 16px;
            }
        }

        /* Animasi Sidebar Toggle Mobile */
        .hamburger-inner {
            width: 20px;
            height: 2px;
            background-color: var(--dark-green);
            display: block;
            margin: 4px 0;
            border-radius: 2px;
        }
    </style>
</head>
<body>

    <nav class="navbar navbar-expand-lg navbar-custom sticky-top">
        <div class="container-fluid px-0 px-md-2">
            
            <button class="btn border-0 d-md-none me-2 p-1" id="sidebarToggle" type="button">
                <span class="hamburger-inner"></span>
                <span class="hamburger-inner"></span>
                <span class="hamburger-inner" style="width: 14px;"></span>
            </button>
            
            <a class="navbar-brand d-flex align-items-center m-0" href="<?= base_url('dashboard') ?>">
                <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo ISMA" class="brand-logo me-2 me-md-3">
                
                <div class="brand-text-container">
                    <span class="brand-title">ISMA (Ikatan Santri Makmur)</span>
                    <span class="brand-subtitle d-none d-sm-block">
                        <i class="fa-solid fa-location-dot me-1 text-success"></i> Kec. Makmur, Kab. Bireun, Prov. Aceh
                    </span>
                    <span class="brand-subtitle d-block d-sm-none">
                        Makmur, Bireun
                    </span>
                </div>
            </a>
            
            <div class="ms-auto">
                <div class="dropdown">
                    <a class="text-decoration-none d-flex align-items-center dropdown-toggle p-1" href="#" role="button" id="userMenu" data-bs-toggle="dropdown" aria-expanded="false">
                        <div class="text-end me-2 d-none d-md-block">
                            <small class="text-muted d-block" style="font-size: 0.7rem; font-weight: 600; text-uppercase;">Administrator</small>
                            <span class="text-dark fw-bold" style="font-size: 0.9rem;"><?= isset($nama_user) ? $nama_user : 'Admin'; ?></span>
                        </div>
                        
                        <?php 
                            $foto_admin = $this->session->userdata('foto_profil') ? $this->session->userdata('foto_profil') : 'default.png';
                        ?>
                        <img src="<?= base_url('assets/img/profil/' . $foto_admin) ?>" alt="User" class="user-profile-img shadow-sm">
                    </a>
                    
                    <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg mt-3 p-2" aria-labelledby="userMenu" style="border-radius: 15px; min-width: 200px;">
                        <li><h6 class="dropdown-header text-uppercase" style="font-size: 0.65rem;">Manajemen Akun</h6></li>
                        <li>
                            <a class="dropdown-item py-2 rounded-3" href="<?= base_url('profil') ?>">
                                <i class="fa-solid fa-circle-user me-2 text-primary"></i> Profil Saya
                            </a>
                        </li>
                        <li><hr class="dropdown-divider opacity-50"></li>
                        <li>
                            <a class="dropdown-item text-danger py-2 rounded-3" href="<?= base_url('auth/logout') ?>">
                                <i class="fa-solid fa-arrow-right-from-bracket me-2"></i> Keluar
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

        </div>
    </nav>

    <div id="wrapper">