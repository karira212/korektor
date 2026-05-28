<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <div class="col-md-6">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Upload File Excel</h3>
      </div>
      <form action="<?= base_url('nilai/do_import') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="card-body">
          <div class="form-group">
            <label>Mata Pelajaran</label>
            <input type="text" name="mapel" class="form-control" placeholder="Contoh: Matematika" required>
          </div>
          <div class="form-group">
            <label>File Excel</label>
            <div class="input-group">
              <div class="custom-file">
                <input type="file" name="file_excel" class="custom-file-input" id="exampleInputFile" accept=".xlsx, .xls" required>
                <label class="custom-file-label" for="exampleInputFile">Pilih file</label>
              </div>
            </div>
            <small class="text-muted">Format: .xlsx atau .xls</small>
          </div>
          
          <div class="alert alert-info">
            <h5><i class="icon fas fa-info"></i> Format Excel:</h5>
            <ul>
              <li>Kolom A: no_ujian</li>
              <li>Kolom B: benar</li>
              <li>Kolom C: salah</li>
              <li>Kolom D: nilai_akhir</li>
            </ul>
            <p>Baris pertama dianggap header dan akan dilewati.</p>
          </div>
        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary">Import Sekarang</button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= $this->endSection() ?>
