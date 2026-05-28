<!DOCTYPE html>
<html>
<head>
    <title>Daftar Hadir - <?= $kelas ?></title>
    <style>
        body { font-family: Arial, sans-serif; padding: 20px; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px double #000; padding-bottom: 10px; }
        .header h2 { margin: 0; }
        table { width: 100%; border-collapse: collapse; margin-top: 10px; }
        table, th, td { border: 1px solid #000; }
        th, td { padding: 8px; text-align: center; }
        .text-left { text-align: left; }
        .info { margin-bottom: 10px; }
        .footer { margin-top: 30px; display: flex; justify-content: space-between; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak Daftar Hadir</button>
    </div>

    <div class="header">
        <h2>DAFTAR HADIR PESERTA UJIAN</h2>
        <h3><?= $instansi['nama_sekolah'] ?? 'NAMA SEKOLAH' ?></h3>
        <p><?= $instansi['alamat'] ?? '' ?></p>
    </div>

    <div class="info">
        <table>
            <tr style="border: none;">
                <td style="border: none;" class="text-left" width="15%">Mata Pelajaran</td>
                <td style="border: none;" width="2%">:</td>
                <td style="border: none;" class="text-left"><?= $mapel ?></td>
                <td style="border: none;" class="text-left" width="10%">Kelas</td>
                <td style="border: none;" width="2%">:</td>
                <td style="border: none;" class="text-left"><?= $kelas ?></td>
            </tr>
        </table>
    </div>

    <table>
        <thead>
            <tr>
                <th width="5%">No</th>
                <th width="20%">No Ujian</th>
                <th width="45%">Nama Siswa</th>
                <th width="30%">Tanda Tangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no = 1; foreach ($siswa as $s): ?>
            <tr>
                <td><?= $no ?></td>
                <td><?= $s['no_ujian'] ?></td>
                <td class="text-left"><?= $s['nama'] ?></td>
                <td class="text-left">
                    <?php if ($no % 2 != 0): ?>
                        <?= $no ?>. ....................
                    <?php else: ?>
                        <span style="padding-left: 50px;"><?= $no ?>. ....................</span>
                    <?php endif; ?>
                </td>
            </tr>
            <?php $no++; endforeach; ?>
        </tbody>
    </table>

    <div class="footer">
        <div>
            Mengetahui,<br>
            Kepala Sekolah<br><br><br><br>
            <strong><?= $instansi['kepala_sekolah'] ?? '....................' ?></strong><br>
            NIP. <?= $instansi['nip_kepala_sekolah'] ?? '....................' ?>
        </div>
        <div>
            ................, <?= date('d F Y') ?><br>
            Pengawas Ujian<br><br><br><br>
            <strong>........................................</strong><br>
            NIP. ........................................
        </div>
    </div>
</body>
</html>
