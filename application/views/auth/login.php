<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - Pembukuan ISMA</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/favicon.ico') ?>">
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            /* Latar belakang gradient hijau yang modern dan lembut */
            background: linear-gradient(135deg, #ecfdf5 0%, #a7f3d0 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .login-card {
            background: #ffffff;
            border: none;
            border-radius: 1.25rem;
            box-shadow: 0 10px 30px rgba(16, 185, 129, 0.1); /* Bayangan sedikit kehijauan */
            overflow: hidden;
            width: 100%;
            max-width: 420px;
            padding: 2.5rem;
            transition: transform 0.3s ease;
        }

        .login-card:hover {
            transform: translateY(-5px);
        }

        /* Styling area logo */
        .brand-logo {
            width: 80px; /* Ukuran bisa disesuaikan */
            height: 80px;
            margin: 0 auto 1.5rem auto;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .brand-logo img {
            width: 100%;
            height: auto;
            object-fit: contain;
        }

        /* Styling Form Inputs agar terlihat bersih dengan fokus warna hijau */
        .form-control {
            border-radius: 0.75rem;
            padding: 0.75rem 1.25rem;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }

        .form-control:focus {
            background-color: #ffffff;
            border-color: #10b981; /* Warna hijau emerald */
            box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.2);
        }

        /* Floating label styling penyesuaian */
        .form-floating label {
            color: #64748b;
        }

        /* Tombol Login Hijau */
        .btn-login {
            background-color: #10b981;
            color: white;
            border: none;
            border-radius: 0.75rem;
            padding: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background-color: #059669; /* Hijau yang lebih gelap saat di-hover */
            color: white;
            box-shadow: 0 6px 15px rgba(16, 185, 129, 0.3);
        }

        .text-muted-custom {
            color: #94a3b8 !important;
            font-size: 0.875rem;
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 d-flex justify-content-center">
                
                <div class="login-card">
                    <div class="brand-logo">
                        <img src="<?= base_url('assets/img/logo.png') ?>" alt="Logo ISMA">
                    </div>
                    
                    <div class="text-center mb-4">
                        <h4 class="fw-bold mb-1 text-dark">Sistem Pembukuan</h4>
                        <p class="text-muted-custom">Ikatan Santri Makmur (ISMA)</p>
                    </div>

                    <?php if($this->session->flashdata('pesan')): ?>
                        <div class="alert alert-danger alert-dismissible fade show rounded-3 text-sm py-2" role="alert">
                            <i class="fas fa-exclamation-circle me-2"></i>
                            <?= strip_tags($this->session->flashdata('pesan')); ?>
                            <button type="button" class="btn-close py-2" data-bs-dismiss="alert" aria-label="Close"></button>
                        </div>
                    <?php endif; ?>

                    <form action="<?= base_url('auth/proses_login') ?>" method="post">
                        
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="username" name="username" placeholder="Masukkan Username" required autocomplete="off">
                            <label for="username"><i class="fas fa-user me-2 text-success"></i>Username</label>
                        </div>
                        
                        <div class="form-floating mb-4">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Masukkan Password" required>
                            <label for="password"><i class="fas fa-lock me-2 text-success"></i>Password</label>
                        </div>

                        <button type="submit" class="btn btn-login w-100">
                            Masuk ke Dashboard <i class="fas fa-arrow-right ms-2"></i>
                        </button>
                        
                    </form>

                    <div class="text-center mt-4">
                        <small class="text-muted-custom">&copy; <?= date('Y') ?> ISMA. All rights reserved.</small>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>