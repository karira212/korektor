<!DOCTYPE html>
<html>
<head>
    <title>Kartu Peserta - <?= $kelas ?></title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        .grid-container {
            display: grid;
            grid-template-columns: repeat(2, 1fr);
            gap: 10px;
        }
        .card {
            border: 2px solid #000;
            padding: 10px;
            width: 350px;
            height: 200px;
            position: relative;
        }
        .header {
            text-align: center;
            border-bottom: 1px solid #000;
            margin-bottom: 10px;
            padding-bottom: 5px;
        }
        .header h3 { margin: 0; font-size: 14px; }
        .header p { margin: 2px 0; font-size: 10px; }
        .logo {
            position: absolute;
            top: 10px;
            left: 10px;
            width: 40px;
        }
        .content table { width: 100%; }
        .content td { padding: 3px 0; }
        .footer {
            margin-top: 15px;
            text-align: right;
        }
        @media print {
            .no-print { display: none; }
        }
    </style>
</head>
<body>
    <div class="no-print" style="margin-bottom: 20px;">
        <button onclick="window.print()">Cetak Kartu</button>
    </div>

    <div class="grid-container">
        <?php foreach ($siswa as $s): ?>
        <div class="card">
            <div class="header">
                <h3>KARTU PESERTA UJIAN</h3>
                <strong><?= $instansi['nama_sekolah'] ?? 'NAMA SEKOLAH' ?></strong>
                <p><?= $instansi['alamat'] ?? '' ?></p>
            </div>
            <div class="content">
                <table>
                    <tr>
                        <td width="30%">Nama</td>
                        <td width="5%">:</td>
                        <td><strong><?= $s['nama'] ?></strong></td>
                    </tr>
                    <tr>
                        <td>No. Ujian</td>
                        <td>:</td>
                        <td><?= $s['no_ujian'] ?></td>
                    </tr>
                    <tr>
                        <td>Kelas</td>
                        <td>:</td>
                        <td><?= $s['kelas'] ?></td>
                    </tr>
                    <tr>
                        <td>Password</td>
                        <td>:</td>
                        <td>password123</td>
                    </tr>
                </table>
            </div>
            <div class="footer">
                Kepala Sekolah,<br><br><br>
                <strong><?= $instansi['kepala_sekolah'] ?? '....................' ?></strong>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
</body>
</html>
