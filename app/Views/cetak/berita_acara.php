<!DOCTYPE html>
<html>
<head>
    <title>Berita Acara</title>
    <style>
        body { font-family: 'Times New Roman', Times, serif; padding: 40px; line-height: 1.6; }
        .header { text-align: center; margin-bottom: 20px; border-bottom: 3px double #000; padding-bottom: 10px; }
        .header h2 { margin: 0; }
        h3 { text-align: center; text-decoration: underline; }
        .content { margin-top: 20px; text-align: justify; }
        .footer { margin-top: 50px; display: flex; justify-content: space-between; }
        @media print { .no-print { display: none; } }
    </style>
</head>
<body>
    <div class="no-print">
        <button onclick="window.print()">Cetak Berita Acara</button>
    </div>

    <div class="header">
        <h2>BERITA ACARA PELAKSANAAN UJIAN</h2>
        <h3><?= $instansi['nama_sekolah'] ?? 'NAMA SEKOLAH' ?></h3>
    </div>

    <div class="content">
        <p>Pada hari ini .................... tanggal <?= date('d', strtotime($tanggal)) ?> bulan .................... tahun <?= date('Y', strtotime($tanggal)) ?> telah diselenggarakan Ujian untuk Mata Pelajaran <strong><?= $mapel ?></strong> untuk Kelas <strong><?= $kelas ?></strong>.</p>
        
        <p>1. Waktu Pelaksanaan : .................... s.d ....................<br>
           2. Jumlah Peserta Seharusnya : .................... orang<br>
           3. Jumlah Peserta Hadir : .................... orang<br>
           4. Jumlah Peserta Tidak Hadir : .................... orang<br>
           5. Catatan Selama Ujian : <br>
           ....................................................................................................................................................................<br>
           ....................................................................................................................................................................
        </p>

        <p>Demikian berita acara ini dibuat dengan sesungguhnya untuk dapat dipergunakan sebagaimana mestinya.</p>
    </div>

    <div class="footer">
        <div>
            Saksi I (Pengawas),<br><br><br><br>
            <strong>........................................</strong><br>
            NIP. ........................................
        </div>
        <div>
            ................, <?= date('d F Y', strtotime($tanggal)) ?><br>
            Saksi II (Panitia),<br><br><br><br>
            <strong>........................................</strong><br>
            NIP. ........................................
        </div>
    </div>
    
    <div style="margin-top: 50px; text-align: center;">
        Mengetahui,<br>
        Kepala Sekolah<br><br><br><br>
        <strong><?= $instansi['kepala_sekolah'] ?? '....................' ?></strong><br>
        NIP. <?= $instansi['nip_kepala_sekolah'] ?? '....................' ?>
    </div>
</body>
</html>
