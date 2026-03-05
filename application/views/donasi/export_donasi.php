<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Laporan Donasi ISMA</title>
    <link rel="icon" type="image/png" href="<?= base_url('assets/img/logo.png') ?>">
    <style>
        body {
            font-family: Arial, sans-serif;
            font-size: 12px;
            color: #333;
        }
        /* --- STYLING KOP SURAT --- */
        .kop-surat {
            width: 100%;
            border-bottom: 3px solid #000;
            padding-bottom: 10px;
            margin-bottom: 20px;
        }
        .teks-kop {
            text-align: center;
        }
        .teks-kop h2 {
            margin: 0;
            font-size: 18px;
            font-weight: bold;
        }
        .teks-kop p {
            margin: 2px 0;
            font-size: 12px;
        }
        
        /* --- STYLING TABEL --- */
        .table-data {
            width: 100%;
            border-collapse: collapse;
            margin-top: 15px;
        }
        .table-data th, .table-data td {
            border: 1px solid #000;
            padding: 6px;
            vertical-align: middle;
        }
        .table-data th {
            background-color: #f2f2f2;
            text-align: center;
            font-weight: bold;
        }
        .text-center { text-align: center; }
        .text-right { text-align: right; }

        /* --- STYLING AREA TTD --- */
        .table-ttd {
            width: 100%;
            margin-top: 30px;
            border-collapse: collapse;
        }
        .table-ttd td {
            border: none; /* Hilangkan border untuk layout TTD */
            padding: 5px;
        }
    </style>
</head>
<body>

    <?php if(!isset($is_excel)): ?>
    <table class="kop-surat">
        <tr>
            <td width="15%" class="text-center" style="border: none;">
                <img src="<?= FCPATH . 'assets/img/logo.png' ?>" width="80" alt="Logo ISMA">
            </td>
            <td width="85%" class="teks-kop" style="border: none;">
                <h2>IKATAN SANTRI MAKMUR (ISMA)</h2>
                <p>Sekretariat: Kec. Makmur, Kab. Bireun, Prov. Aceh</p>
                <p> Telp: 0812-3456-7890</p>
            </td>
        </tr>
    </table>
    <?php else: ?>
        <h2 style="text-align: center;">LAPORAN RIWAYAT OPEN DONASI ISMA</h2>
    <?php endif; ?>

    <h3 style="text-align: center; margin-top: 10px; margin-bottom: 2px;">LAPORAN RIWAYAT OPEN DONASI</h3>
    <p style="text-align: center; margin-top: 0; margin-bottom: 15px; font-size: 11px;">
        Periode: <?= isset($periode) ? $periode : 'Semua Waktu'; ?>
    </p>

    <table class="table-data">
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="15%">Tanggal</th>
                <th width="35%">Keterangan</th>
                <th width="15%">Masuk (Rp)</th>
                <th width="15%">Keluar (Rp)</th>
                <th width="15%">Saldo (Rp)</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $no = 1;
            $saldo_berjalan = 0;
            if(empty($transaksi)) {
                echo '<tr><td colspan="6" class="text-center">Belum ada data donasi.</td></tr>';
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
                <td class="text-center"><?= $no++; ?></td>
                <td class="text-center"><?= date('d-m-Y', strtotime($row->tanggal)); ?></td>
                <td><?= $row->keterangan; ?></td>
                <td class="text-right"><?= number_format($masuk, 0, ',', '.'); ?></td>
                <td class="text-right"><?= number_format($keluar, 0, ',', '.'); ?></td>
                <td class="text-right" style="font-weight: bold;"><?= number_format($saldo_berjalan, 0, ',', '.'); ?></td>
            </tr>
            <?php endforeach; } ?>
        </tbody>
    </table>

    <table class="table-ttd">
        <tr>
            <td width="70%"></td>
            
            <td width="30%" class="text-center">
                <p style="margin: 0; margin-bottom: 5px;">Makmur, <?= date('d-m-Y'); ?></p>
                <p style="margin: 0; font-weight: bold;">Bendahara ISMA</p>
                
                <br><br><br><br><br>
                
                <p style="margin: 0; font-weight: bold; text-decoration: underline;">( ________________ )</p>
            </td>
        </tr>
    </table>

</body>
</html>