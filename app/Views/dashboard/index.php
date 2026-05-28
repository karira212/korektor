<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <div class="col-lg-4 col-6">
    <div class="small-box bg-info">
      <div class="inner">
        <h3><?= $total_siswa ?></h3>
        <p>Total Siswa</p>
      </div>
      <div class="icon">
        <i class="fas fa-users"></i>
      </div>
      <a href="<?= base_url('siswa') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-4 col-6">
    <div class="small-box bg-success">
      <div class="inner">
        <h3><?= $total_nilai ?></h3>
        <p>Data Nilai Terinput</p>
      </div>
      <div class="icon">
        <i class="fas fa-file-invoice"></i>
      </div>
      <a href="<?= base_url('nilai') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
  <div class="col-lg-4 col-6">
    <div class="small-box bg-warning">
      <div class="inner">
        <h3><?= $mapel_count ?></h3>
        <p>Mata Pelajaran</p>
      </div>
      <div class="icon">
        <i class="fas fa-book"></i>
      </div>
      <a href="<?= base_url('nilai') ?>" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="card card-primary card-outline">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-chart-line"></i> Analisis Nilai Per Kelas</h3>
      </div>
      <div class="card-body">
        <form action="<?= base_url('dashboard') ?>" method="get" class="row">
          <div class="col-md-4">
            <select name="kelas" class="form-control" required>
              <option value="">-- Pilih Kelas --</option>
              <?php foreach ($all_kelas as $k): ?>
              <option value="<?= $k['kelas'] ?>" <?= ($selected_kelas == $k['kelas']) ? 'selected' : '' ?>><?= $k['kelas'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="col-md-4">
            <?php if (session()->get('role') == 'guru'): ?>
              <input type="text" class="form-control" value="<?= session()->get('mapel') ?>" readonly>
              <input type="hidden" name="mapel" value="<?= session()->get('mapel') ?>">
            <?php else: ?>
              <select name="mapel" class="form-control" required>
                <option value="">-- Pilih Mapel --</option>
                <?php foreach ($all_mapel as $m): ?>
                <option value="<?= $m['mapel'] ?>" <?= ($selected_mapel == $m['mapel']) ? 'selected' : '' ?>><?= $m['mapel'] ?></option>
                <?php endforeach; ?>
              </select>
            <?php endif; ?>
          </div>
          <div class="col-md-4">
            <button type="submit" class="btn btn-primary">Tampilkan Analisis</button>
          </div>
        </form>

        <?php if (isset($ranking)): ?>
          <hr>
          <div class="row mt-4">
            <div class="col-md-4">
              <div class="info-box bg-light">
                <span class="info-box-icon"><i class="fas fa-calculator"></i></span>
                <div class="info-box-content">
                  <span class="info-box-text">Rata-rata Nilai</span>
                  <span class="info-box-number"><?= number_format($average['nilai_akhir'], 2) ?></span>
                </div>
              </div>
            </div>
            <div class="col-md-8">
              <h5><i class="fas fa-trophy text-warning"></i> Ranking 5 Besar (Kelas <?= $selected_kelas ?>)</h5>
              <table class="table table-sm table-hover">
                <thead>
                  <tr>
                    <th>Rank</th>
                    <th>Nama</th>
                    <th>No Ujian</th>
                    <th>Nilai</th>
                  </tr>
                </thead>
                <tbody>
                  <?php $r = 1; foreach (array_slice($ranking, 0, 5) as $rank): ?>
                  <tr>
                    <td><?= $r++ ?></td>
                    <td><?= $rank['nama'] ?></td>
                    <td><?= $rank['no_ujian'] ?></td>
                    <td><strong><?= $rank['nilai_akhir'] ?></strong></td>
                  </tr>
                  <?php endforeach; ?>
                </tbody>
              </table>
            </div>
          </div>
        <?php endif; ?>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <div class="col-md-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Selamat Datang</h3>
      </div>
      <div class="card-body">
        <h5>Halo, <?= session()->get('nama') ?>!</h5>
        <p>Anda login sebagai <strong><?= ucfirst(session()->get('role')) ?></strong>.</p>
        <p>Gunakan menu di samping untuk mengelola data LJK.</p>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>
