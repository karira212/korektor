<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <!-- Cetak Kartu & Daftar Hadir -->
  <div class="col-md-6">
    <div class="card card-outline card-info shadow">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-id-card"></i> Cetak Kartu & Daftar Hadir</h3>
      </div>
      <div class="card-body">
        <form id="form-cetak" target="_blank">
          <div class="form-group">
            <label>Pilih Kelas</label>
            <select name="kelas" id="cetak-kelas" class="form-control" required>
              <option value="">-- Pilih Kelas --</option>
              <?php foreach ($kelas as $k): ?>
              <option value="<?= $k['kelas'] ?>"><?= $k['kelas'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Mata Pelajaran (Untuk Daftar Hadir)</label>
            <input type="text" name="mapel" id="cetak-mapel" class="form-control" placeholder="Contoh: Matematika">
          </div>
          <div class="row">
            <div class="col-6">
              <button type="button" onclick="cetak('kartu')" class="btn btn-info btn-block">
                <i class="fas fa-address-card"></i> Cetak Kartu
              </button>
            </div>
            <div class="col-6">
              <button type="button" onclick="cetak('daftar_hadir')" class="btn btn-primary btn-block">
                <i class="fas fa-list-ol"></i> Daftar Hadir
              </button>
            </div>
          </div>
        </form>
      </div>
    </div>
  </div>

  <!-- Cetak Berita Acara -->
  <div class="col-md-6">
    <div class="card card-outline card-warning shadow">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-alt"></i> Cetak Berita Acara</h3>
      </div>
      <div class="card-body">
        <form action="<?= base_url('cetak/berita_acara') ?>" method="get" target="_blank">
          <div class="form-group">
            <label>Pilih Kelas</label>
            <select name="kelas" class="form-control" required>
              <option value="">-- Pilih Kelas --</option>
              <?php foreach ($kelas as $k): ?>
              <option value="<?= $k['kelas'] ?>"><?= $k['kelas'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Mata Pelajaran</label>
            <input type="text" name="mapel" class="form-control" placeholder="Contoh: Matematika" required>
          </div>
          <div class="form-group">
            <label>Tanggal Ujian</label>
            <input type="date" name="tanggal" class="form-control" value="<?= date('Y-m-d') ?>" required>
          </div>
          <button type="submit" class="btn btn-warning btn-block">
            <i class="fas fa-print"></i> Cetak Berita Acara
          </button>
        </form>
      </div>
    </div>
  </div>
</div>

<div class="row">
  <!-- Export Nilai Excel -->
  <div class="col-md-6">
    <div class="card card-outline card-success shadow">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-excel"></i> Export Nilai ke Excel</h3>
      </div>
      <form action="<?= base_url('laporan/export') ?>" method="get">
        <div class="card-body">
          <div class="form-group">
            <label>Pilih Kelas</label>
            <select name="kelas" class="form-control" required>
              <option value="">-- Pilih Kelas --</option>
              <?php foreach ($kelas as $k): ?>
              <option value="<?= $k['kelas'] ?>"><?= $k['kelas'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Pilih Mata Pelajaran</label>
            <select name="mapel" class="form-control" required>
              <option value="">-- Pilih Mapel --</option>
              <?php foreach ($mapel as $m): ?>
              <option value="<?= $m['mapel'] ?>"><?= $m['mapel'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-success btn-block">
            <i class="fas fa-download"></i> Download Excel
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  function cetak(type) {
    const kelas = $('#cetak-kelas').val();
    const mapel = $('#cetak-mapel').val();
    
    if (!kelas) {
      alert('Silakan pilih kelas terlebih dahulu.');
      return;
    }
    
    let url = '<?= base_url('cetak') ?>/' + type + '/' + encodeURIComponent(kelas);
    if (mapel) {
      url += '?mapel=' + encodeURIComponent(mapel);
    }
    
    window.open(url, '_blank');
  }
</script>
<?= $this->endSection() ?>

