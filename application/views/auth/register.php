<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Buat Akun Admin - Pembukuan ISMA</title>
    
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.2/css/all.min.css">

    <style>
        body {
            font-family: 'Inter', sans-serif;
            background: linear-gradient(135deg, #f5f7fa 0%, #c3cfe2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px 0;
        }

        .login-card {
            background: #ffffff;
            border: none;
            border-radius: 1.25rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.08);
            width: 100%;
            max-width: 450px;
            padding: 2.5rem;
        }

        .brand-icon {
            width: 60px;
            height: 60px;
            background: rgba(25, 135, 84, 0.1);
            color: #198754;
            border-radius: 1rem;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.8rem;
            margin: 0 auto 1.5rem auto;
        }

        .form-control, .form-select {
            border-radius: 0.75rem;
            padding: 0.75rem 1.25rem;
            border: 1px solid #e2e8f0;
            background-color: #f8fafc;
        }

        .form-control:focus, .form-select:focus {
            background-color: #ffffff;
            border-color: #198754;
            box-shadow: 0 0 0 0.25rem rgba(25, 135, 84, 0.15);
        }

        .btn-register {
            background-color: #198754;
            border: none;
            border-radius: 0.75rem;
            padding: 0.8rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            transition: all 0.3s ease;
        }

        .btn-register:hover {
            background-color: #146c43;
            box-shadow: 0 6px 15px rgba(25, 135, 84, 0.3);
            transform: translateY(-2px);
        }
    </style>
</head>
<body>

    <div class="container">
        <div class="row justify-content-center">
            <div class="col-12 d-flex justify-content-center">
                
                <div class="login-card">
                    <div class="brand-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    
                    <div class="text-center mb-4">
                        <h4 class="fw-bold mb-1 text-dark">Buat Akun Baru</h4>
                        <p class="text-muted" style="font-size: 0.875rem;">Tambahkan pengurus aplikasi pembukuan</p>
                    </div>

                    <?= $this->session->flashdata('pesan'); ?>

                    <form action="<?= base_url('register/simpan') ?>" method="post">
                        
                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="nama_lengkap" name="nama_lengkap" placeholder="Nama Lengkap" required autocomplete="off">
                            <label for="nama_lengkap"><i class="fas fa-id-card me-2 text-secondary"></i>Nama Lengkap</label>
                        </div>

                        <div class="form-floating mb-3">
                            <input type="text" class="form-control" id="username" name="username" placeholder="Username" required autocomplete="off">
                            <label for="username"><i class="fas fa-user me-2 text-secondary"></i>Username (Tanpa Spasi)</label>
                        </div>
                        
                        <div class="form-floating mb-3">
                            <input type="password" class="form-control" id="password" name="password" placeholder="Password" required>
                            <label for="password"><i class="fas fa-lock me-2 text-secondary"></i>Password Baru</label>
                        </div>

                        <div class="form-floating mb-4">
                            <select class="form-select" id="role" name="role" required>
                                <option value="Admin">Administrator (Akses Penuh)</option>
                                <option value="Pengurus">Pengurus Biasa</option>
                            </select>
                            <label for="role"><i class="fas fa-user-tag me-2 text-secondary"></i>Pilih Hak Akses</label>
                        </div>

                        <button type="submit" class="btn btn-register text-white w-100 mb-3">
                            Simpan Akun <i class="fas fa-check ms-2"></i>
                        </button>
                        
                        <div class="text-center">
                            <a href="<?= base_url('auth') ?>" class="text-decoration-none text-secondary" style="font-size: 0.875rem;">
                                <i class="fas fa-arrow-left me-1"></i> Kembali ke Login
                            </a>
                        </div>
                    </form>

                </div>

            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>