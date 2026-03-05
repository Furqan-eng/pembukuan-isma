<?php if($this->session->flashdata('pesan')): ?>
    <?= $this->session->flashdata('pesan'); ?>
<?php endif; ?>

<div class="card border-0 modern-card mb-4">
    
    <div class="card-header bg-white border-bottom-0 pt-4 pb-0 px-4 d-flex flex-column flex-md-row justify-content-between align-items-center">
        <h5 class="fw-bold text-dark mb-3 mb-md-0">
            <i class="fas fa-hands-helping text-success me-2"></i> Riwayat Open Donasi
        </h5>
        
        <a href="<?= base_url('donasi/tambah') ?>" class="btn btn-success btn-sm px-3 py-2 rounded-3 shadow-sm">
            <i class="fas fa-plus-circle me-1"></i> Tambah Donasi
        </a>
    </div>

    <div class="card-body p-3 p-md-4">
        
        <form action="<?= base_url('donasi') ?>" method="GET" class="mb-4 bg-light p-2 p-md-3 rounded-3 border">
            <div class="d-flex flex-wrap align-items-center gap-2">
                
                <span class="fw-bold text-secondary d-none d-md-inline me-2">Periode:</span>
                
                <div class="input-group input-group-sm flex-nowrap" style="flex: 1; min-width: 220px; max-width: 350px;">
                    <input type="date" class="form-control" name="tgl_mulai" value="<?= isset($_GET['tgl_mulai']) ? $_GET['tgl_mulai'] : '' ?>" title="Tanggal Mulai">
                    <span class="input-group-text bg-white text-secondary px-2 border-start-0 border-end-0">s/d</span>
                    <input type="date" class="form-control" name="tgl_akhir" value="<?= isset($_GET['tgl_akhir']) ? $_GET['tgl_akhir'] : '' ?>" title="Tanggal Akhir">
                </div>
                
                <div class="d-flex gap-2 flex-nowrap">
                    <button type="submit" class="btn btn-primary btn-sm px-2 px-md-3 shadow-sm" title="Filter">
                        <i class="fas fa-filter"></i><span class="d-none d-sm-inline ms-1">Filter</span>
                    </button>
                    <a href="<?= base_url('donasi') ?>" class="btn btn-secondary btn-sm px-2 px-md-3 shadow-sm" title="Reset">
                        <i class="fas fa-sync-alt"></i><span class="d-none d-sm-inline ms-1">Reset</span>
                    </a>
                </div>
                
                <div class="d-flex gap-2 ms-auto flex-nowrap mt-2 mt-sm-0">
                    <button type="submit" formaction="<?= base_url('donasi/export_excel') ?>" class="btn btn-warning btn-sm text-white px-2 px-md-3 shadow-sm" title="Export Excel">
                        <i class="fas fa-file-excel"></i><span class="d-none d-sm-inline ms-1">Excel</span>
                    </button>
                    
                    <button type="button" id="btnExportPdf" class="btn btn-danger btn-sm px-2 px-md-3 shadow-sm" title="Export PDF">
                        <i class="fas fa-file-pdf"></i><span class="d-none d-sm-inline ms-1">PDF</span>
                    </button>
                </div>
                
            </div>
        </form>

        <div class="table-responsive">
            <table class="table table-hover align-middle custom-table">
                <thead class="table-light">
                    <tr>
                        <th class="text-center" width="5%">No</th>
                        <th width="15%">Tanggal</th>
                        <th width="30%">Keterangan</th>
                        <th class="text-end" width="12%">Masuk (Rp)</th>
                        <th class="text-end" width="12%">Keluar (Rp)</th>
                        <th class="text-end fw-bold" width="14%">Saldo (Rp)</th>
                        <th class="text-center" width="12%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    <?php 
                    $no = 1;
                    $saldo_berjalan = 0;

                    if(empty($transaksi)) {
                        echo '<tr><td colspan="7" class="text-center text-muted py-4">Belum ada data donasi pada periode ini.</td></tr>';
                    } else {
                        foreach($transaksi as $row): 
                            
                            if($row->jenis == 'Masuk') {
                                $saldo_berjalan += $row->nominal;
                                $masuk = $row->nominal;
                                $keluar = 0;
                            } else {
                                $saldo_berjalan -= $row->nominal;
                                $masuk = 0;
                                $keluar = $row->nominal;
                            }
                    ?>
                    <tr>
                        <td class="text-center text-secondary"><?= $no++; ?></td>
                        <td><?= date('d-m-Y', strtotime($row->tanggal)); ?></td>
                        <td class="text-wrap"><?= $row->keterangan; ?></td>
                        <td class="text-end text-success fw-medium">
                            <?= $masuk > 0 ? number_format($masuk, 0, ',', '.') : '-'; ?>
                        </td>
                        <td class="text-end text-danger fw-medium">
                            <?= $keluar > 0 ? number_format($keluar, 0, ',', '.') : '-'; ?>
                        </td>
                        <td class="text-end text-success fw-bold bg-light">
                            <?= number_format($saldo_berjalan, 0, ',', '.'); ?>
                        </td>
                        <td class="text-center">
                            <div class="btn-group" role="group">
                                <a href="<?= base_url('donasi/edit/'.$row->id_transaksi) ?>" class="btn btn-sm btn-outline-secondary" title="Edit Data">
                                    <i class="fas fa-edit"></i>
                                </a>
                                <a href="<?= base_url('donasi/hapus/'.$row->id_transaksi) ?>" class="btn btn-sm btn-outline-danger" title="Hapus Data" onclick="return confirm('Apakah Anda yakin ingin menghapus data donasi ini?');">
                                    <i class="fas fa-trash-alt"></i>
                                </a>
                            </div>
                        </td>
                    </tr>
                    <?php 
                        endforeach; 
                    } 
                    ?>
                </tbody>
            </table>
        </div>

    </div>
</div>

<script>
document.addEventListener("DOMContentLoaded", function() {
    const btnPdf = document.getElementById('btnExportPdf');
    
    if(btnPdf) {
        const form = btnPdf.closest('form');

        btnPdf.addEventListener('click', function(e) {
            e.preventDefault(); 

            // URL Controller untuk PDF Donasi
            let actionUrl = "<?= base_url('donasi/export_pdf') ?>";

            // Deteksi layar mobile (768px ke bawah)
            if (window.innerWidth <= 768) {
                form.removeAttribute('target'); 
                form.action = actionUrl + '?mode=download'; 
            } else {
                form.setAttribute('target', '_blank'); 
                form.action = actionUrl; 
            }

            form.submit();
            
            // Kembalikan form ke kondisi normal
            setTimeout(() => {
                form.removeAttribute('target');
                form.action = "<?= base_url('donasi') ?>";
            }, 100);
        });
    }
});
</script>

<style>
    .modern-card {
        border-radius: 1rem;
        box-shadow: 0 4px 15px rgba(0,0,0,0.03);
    }
    
    .custom-table th {
        font-weight: 600;
        color: #495057;
        text-transform: uppercase;
        font-size: 0.8rem;
        letter-spacing: 0.5px;
        border-bottom: 2px solid #e9ecef;
    }

    .custom-table td {
        font-size: 0.9rem;
        vertical-align: middle;
        border-bottom: 1px solid #f1f3f5;
        padding: 12px 8px;
    }

    .text-wrap {
        word-wrap: break-word;
        white-space: normal;
        min-width: 200px;
    }

    .table-hover tbody tr:hover {
        background-color: #f8f9fa;
        transition: background-color 0.2s ease;
    }

    /* Input Date */
    input[type="date"].form-control {
        color: #495057;
        font-weight: 500;
        cursor: pointer;
        background-color: #ffffff;
        transition: all 0.3s ease;
    }

    input[type="date"].form-control:focus {
        border-color: #10b981;
        box-shadow: 0 0 0 0.25rem rgba(16, 185, 129, 0.2); 
        outline: none;
        z-index: 3; /* Agar highlight focus terlihat rapi di input-group */
    }

    input[type="date"]::-webkit-calendar-picker-indicator {
        cursor: pointer;
        opacity: 0.6;
        transition: opacity 0.2s ease;
        padding: 4px;
        border-radius: 4px;
    }

    input[type="date"]::-webkit-calendar-picker-indicator:hover {
        opacity: 1;
        background-color: #f1f3f5;
    }
</style>