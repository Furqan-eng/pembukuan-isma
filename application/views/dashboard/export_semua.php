<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Gabungan ISMA</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 11px; color: #333; }
        .kop-surat { width: 100%; border-bottom: 3px solid #000; padding-bottom: 10px; margin-bottom: 20px; }
        .teks-kop { text-align: center; }
        .teks-kop h2 { margin: 0; font-size: 16px; font-weight: bold; }
        
        .table-data { width: 100%; border-collapse: collapse; margin-bottom: 25px; }
        .table-data th, .table-data td { border: 1px solid #000; padding: 5px; }
        .table-data th { background-color: #f2f2f2; text-align: center; }
        
        .section-title { font-weight: bold; font-size: 13px; margin-bottom: 8px; color: #0d6efd; border-left: 4px solid #0d6efd; padding-left: 8px; }
        .section-donasi { color: #198754; border-left-color: #198754; }
        
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .bg-light { background-color: #fafafa; }
    </style>
</head>
<body>

    <table class="kop-surat">
        <tr>
            <td width="15%" class="text-center" style="border: none;">
                <img src="<?= FCPATH . 'assets/img/logo.png' ?>" width="70">
            </td>
            <td width="85%" class="teks-kop" style="border: none;">
                <h2>IKATAN SANTRI MAKMUR (ISMA)</h2>
                <p>Laporan Keuangan Terpadu - Tanggal Cetak: <?= date('d-m-Y') ?></p>
            </td>
        </tr>
    </table>

    <div class="section-title">I. RINCIAN BUKU KAS UTAMA</div>
    <table class="table-data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="40%">Keterangan</th>
                <th width="20%">Masuk (Rp)</th>
                <th width="20%">Keluar (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($kas as $k): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td class="text-center"><?= date('d-m-Y', strtotime($k->tanggal)) ?></td>
                <td><?= $k->keterangan ?></td>
                <td class="text-right"><?= $k->jenis == 'Masuk' ? number_format($k->nominal, 0, ',', '.') : '-' ?></td>
                <td class="text-right"><?= $k->jenis == 'Keluar' ? number_format($k->nominal, 0, ',', '.') : '-' ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="bg-light">
                <td colspan="3" class="text-right" style="font-weight:bold;">SUBTOTAL SALDO KAS UTAMA</td>
                <td colspan="2" class="text-right" style="font-weight:bold;">Rp <?= number_format($saldo_kas, 0, ',', '.') ?></td>
            </tr>
        </tbody>
    </table>

    <div class="section-title section-donasi">II. RINCIAN BUKU OPEN DONASI</div>
    <table class="table-data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="40%">Keterangan</th>
                <th width="20%">Masuk (Rp)</th>
                <th width="20%">Keluar (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; foreach($donasi as $d): ?>
            <tr>
                <td class="text-center"><?= $no++ ?></td>
                <td class="text-center"><?= date('d-m-Y', strtotime($d->tanggal)) ?></td>
                <td><?= $d->keterangan ?></td>
                <td class="text-right"><?= $d->jenis == 'Masuk' ? number_format($d->nominal, 0, ',', '.') : '-' ?></td>
                <td class="text-right"><?= $d->jenis == 'Keluar' ? number_format($d->nominal, 0, ',', '.') : '-' ?></td>
            </tr>
            <?php endforeach; ?>
            <tr class="bg-light">
                <td colspan="3" class="text-right" style="font-weight:bold;">SUBTOTAL SALDO DONASI</td>
                <td colspan="2" class="text-right" style="font-weight:bold;">Rp <?= number_format($saldo_donasi, 0, ',', '.') ?></td>
            </tr>
        </tbody>
    </table>

    <div class="section-title" style="color:#000; border-left-color:#ffc107;">III. REKAPITULASI TOTAL SALDO</div>
    <table class="table-data" style="width: 50%; margin-left: auto;">
        <tr>
            <td width="60%">Total Saldo Kas Utama</td>
            <td width="40%" class="text-right">Rp <?= number_format($saldo_kas, 0, ',', '.') ?></td>
        </tr>
        <tr>
            <td>Total Saldo Open Donasi</td>
            <td class="text-right">Rp <?= number_format($saldo_donasi, 0, ',', '.') ?></td>
        </tr>
        <tr style="background-color: #eee; font-weight: bold; font-size: 12px;">
            <td>TOTAL KESELURUHAN (ISMA)</td>
            <td class="text-right">Rp <?= number_format($total_semua, 0, ',', '.') ?></td>
        </tr>
    </table>

    <table width="100%" style="margin-top: 20px;">
        <tr>
            <td width="70%"></td>
            <td width="30%" class="text-center">
                <p>Makmur, <?= date('d-m-Y') ?></p>
                <p><b>Bendahara ISMA</b></p>
                <br><br><br>
                <p>____________________</p>
            </td>
        </tr>
    </table>

</body>
</html>