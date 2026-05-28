<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <div class="col-md-6">
    <div class="card card-outline card-primary shadow">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-file-excel"></i> Upload Data Siswa (Excel)</h3>
      </div>
      <form action="<?= base_url('siswa/do_import') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="card-body">
          <div class="form-group">
            <label>Pilih File Excel</label>
            <div class="input-group">
              <div class="custom-file">
                <input type="file" name="file_excel" class="custom-file-input" id="fileSiswa" accept=".xlsx, .xls" required>
                <label class="custom-file-label" for="fileSiswa">Pilih file</label>
              </div>
            </div>
            <small class="text-muted">Format file: .xlsx atau .xls</small>
          </div>
          
          <div class="alert alert-info mt-3">
            <h5><i class="icon fas fa-info"></i> Format Kolom Excel:</h5>
            <ol>
              <li>Kolom A: <strong>Nama Siswa</strong></li>
              <li>Kolom B: <strong>NISN</strong></li>
              <li>Kolom C: <strong>NIS</strong></li>
              <li>Kolom D: <strong>No Ujian</strong> (Digunakan untuk Login)</li>
              <li>Kolom E: <strong>Kelas</strong></li>
              <li>Kolom F: <strong>Agama</strong> (Contoh: Islam, Kristen, dll)</li>
            </ol>
            <p class="mb-0">Catatan: Akun siswa otomatis dibuat dengan password default <code>password123</code> dan username menggunakan <strong>No Ujian</strong>.</p>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary btn-block">
            <i class="fas fa-upload"></i> Mulai Import Data
          </button>
          <a href="<?= base_url('siswa') ?>" class="btn btn-default btn-block">Kembali</a>
        </div>
      </form>
    </div>
  </div>
  
  <div class="col-md-6">
    <div class="card card-outline card-warning shadow">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-exclamation-triangle"></i> Petunjuk Import</h3>
      </div>
      <div class="card-body">
        <ul>
          <li>Gunakan baris pertama sebagai header (akan dilewati sistem).</li>
          <li>Pastikan <strong>No Ujian</strong> unik dan tidak duplikat.</li>
          <li>Jika No Ujian sudah ada, data siswa tersebut akan diperbarui (*update*).</li>
          <li>Pastikan semua kolom (Nama, No Ujian, Kelas) terisi.</li>
        </ul>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= $this->endSection() ?>
