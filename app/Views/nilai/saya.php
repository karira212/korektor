<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Hasil Ujian Saya</h3>
      </div>
      <div class="card-body">
        <table class="table table-bordered table-striped">
          <thead>
          <tr>
            <th>No</th>
            <th>Mata Pelajaran</th>
            <th>Benar</th>
            <th>Salah</th>
            <th>Nilai Akhir</th>
          </tr>
          </thead>
          <tbody>
          <?php if (empty($nilai)): ?>
          <tr>
            <td colspan="5" class="text-center">Belum ada data nilai.</td>
          </tr>
          <?php else: ?>
            <?php $no = 1; foreach ($nilai as $n): ?>
            <tr>
              <td><?= $no++ ?></td>
              <td><?= $n['mapel'] ?></td>
              <td><?= $n['benar'] ?></td>
              <td><?= $n['salah'] ?></td>
              <td><strong><?= $n['nilai_akhir'] ?></strong></td>
            </tr>
            <?php endforeach; ?>
          <?php endif; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
