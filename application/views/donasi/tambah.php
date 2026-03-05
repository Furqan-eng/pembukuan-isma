<div class="row justify-content-center">
    <div class="col-12 col-lg-8">
        
        <div class="card border-0 modern-card mb-4">
            
            <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0">
                    <i class="fas fa-plus-circle text-success me-2"></i> Tambah Data Donasi
                </h5>
                <a href="<?= base_url('donasi') ?>" class="btn btn-light btn-sm px-3 py-2 rounded-3 shadow-sm border">
                    <i class="fas fa-arrow-left me-1"></i> Kembali
                </a>
            </div>

            <div class="card-body p-4">
                <form action="<?= base_url('donasi/tambah_aksi') ?>" method="post">
                    
                    <div class="mb-4">
                        <label for="tanggal" class="form-label fw-medium text-secondary">Tanggal Transaksi <span class="text-danger">*</span></label>
                        <input type="date" class="form-control custom-input" id="tanggal" name="tanggal" value="<?= date('Y-m-d'); ?>" required>
                    </div>

                    <div class="mb-4">
                        <label for="keterangan" class="form-label fw-medium text-secondary">Keterangan / Nama Donatur <span class="text-danger">*</span></label>
                        <textarea class="form-control custom-input" id="keterangan" name="keterangan" rows="3" placeholder="Contoh: Hamba Allah " required></textarea>
                    </div>

                    <div class="row mb-4">
                        <div class="col-12 col-md-6 mb-4 mb-md-0">
                            <label for="jenis" class="form-label fw-medium text-secondary">Jenis Transaksi <span class="text-danger">*</span></label>
                            <select class="form-select custom-input" id="jenis" name="jenis" required>
                                <option value="Masuk" class="text-success fw-bold" selected>&#xf067; Pemasukan (Masuk)</option>
                                <option value="Keluar" class="text-danger fw-bold">&#xf068; Pengeluaran (Keluar)</option>
                            </select>
                            <small class="text-muted mt-1 d-block"><i class="fas fa-info-circle"></i> Otomatis disetel ke <b>Pemasukan</b>, klik untuk mengubah.</small>
                        </div>

                        <div class="col-12 col-md-6">
                            <label for="nominal" class="form-label fw-medium text-secondary">Nominal Donasi (Rupiah) <span class="text-danger">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text bg-light text-secondary fw-bold border-end-0">Rp</span>
                                <input type="number" class="form-control custom-input border-start-0 ps-0" id="nominal" name="nominal" placeholder="0" min="0" required>
                            </div>
                            <small class="text-muted mt-1 d-block"><i class="fas fa-info-circle"></i> Masukkan angka saja tanpa titik/koma.</small>
                        </div>
                    </div>

                    <hr class="text-muted opacity-25 my-4">

                    <div class="d-flex flex-column flex-md-row justify-content-end">
                        <button type="reset" class="btn btn-outline-secondary mb-2 mb-md-0 me-md-2 py-2 px-4 rounded-3">
                            <i class="fas fa-undo me-1"></i> Kosongkan
                        </button>
                        <button type="submit" class="btn btn-success py-2 px-4 rounded-3 shadow-sm text-white fw-medium">
                            <i class="fas fa-save me-1"></i> Simpan Donasi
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
        transition: all 0.2s ease;
    }

    .custom-input:focus {
        background-color: #ffffff;
        border-color: #198754; 
        box-shadow: 0 0 0 0.2rem rgba(25, 135, 84, 0.25);
    }

    select#jenis {
        font-family: 'Inter', 'FontAwesome', sans-serif;
    }
</style>