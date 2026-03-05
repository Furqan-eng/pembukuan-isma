<div class="row g-4 mb-4">
    
    <div class="col-12 col-md-4">
        <div class="card border-0 modern-card text-center p-4">
            <h5 class="fw-bold mb-4 text-secondary">Foto Profil</h5>
            
            <div class="position-relative d-inline-block mb-3">
                <img src="<?= base_url('assets/img/profil/' . $user->foto_profil) ?>" 
                     alt="Foto Profil" 
                     class="rounded-circle shadow" 
                     style="width: 150px; height: 150px; object-fit: cover; border: 4px solid #f8f9fa;">
            </div>
            
            <h5 class="fw-bold text-dark mt-2 mb-1"><?= $user->nama_lengkap; ?></h5>
            <p class="text-muted mb-3"><i class="fas fa-user-tag me-1"></i> <?= $user->role; ?></p>
            <span class="badge bg-primary bg-opacity-10 text-primary px-3 py-2 rounded-pill">
                Status: Aktif
            </span>
        </div>
    </div>

    <div class="col-12 col-md-8">
        <div class="card border-0 modern-card">
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4">
                <h5 class="fw-bold text-dark mb-0"><i class="fas fa-user-edit text-primary me-2"></i> Edit Data Profil</h5>
            </div>
            
            <div class="card-body p-4">
                
                <?= $this->session->flashdata('pesan'); ?>

                <form action="<?= base_url('profil/update') ?>" method="post" enctype="multipart/form-data">
                    
                    <div class="mb-3">
                        <label for="nama_lengkap" class="form-label text-secondary fw-medium">Nama Lengkap</label>
                        <input type="text" class="form-control custom-input" id="nama_lengkap" name="nama_lengkap" value="<?= $user->nama_lengkap; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="username" class="form-label text-secondary fw-medium">Username</label>
                        <input type="text" class="form-control custom-input" id="username" name="username" value="<?= $user->username; ?>" required>
                    </div>

                    <div class="mb-3">
                        <label for="password" class="form-label text-secondary fw-medium">Password Baru (Opsional)</label>
                        <input type="password" class="form-control custom-input" id="password" name="password" placeholder="Kosongkan jika tidak ingin mengubah password">
                        <small class="text-muted">Isi hanya jika Anda ingin mengganti kata sandi lama.</small>
                    </div>

                    <div class="mb-4">
                        <label for="foto_profil" class="form-label text-secondary fw-medium">Ganti Foto Profil (Opsional)</label>
                        <input class="form-control custom-input" type="file" id="foto_profil" name="foto_profil" accept="image/png, image/jpeg, image/jpg">
                        <small class="text-muted">Format: JPG/PNG. Maksimal 2MB.</small>
                    </div>

                    <hr class="opacity-25 my-4">

                    <div class="text-end">
                        <button type="submit" class="btn btn-primary px-4 py-2 rounded-3 shadow-sm">
                            <i class="fas fa-save me-1"></i> Simpan Perubahan
                        </button>
                    </div>

                </form>
            </div>
        </div>
    </div>

</div>

<style>
    .modern-card {
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }
    .custom-input {
        border-radius: 0.5rem;
        padding: 0.6rem 1rem;
        border: 1px solid #dee2e6;
        background-color: #fcfdfd;
    }
    .custom-input:focus {
        background-color: #ffffff;
        border-color: #0d6efd;
        box-shadow: 0 0 0 0.2rem rgba(13, 110, 253, 0.15);
    }
</style>