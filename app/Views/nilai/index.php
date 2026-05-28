<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Filter Data</h3>
      </div>
      <div class="card-body">
        <form action="<?= base_url('nilai') ?>" method="get" class="row">
          <div class="col-md-4">
            <div class="form-group">
              <label>Kelas</label>
              <select name="kelas" class="form-control">
                <option value="">-- Semua Kelas --</option>
                <?php foreach ($kelas as $k): ?>
                <option value="<?= $k['kelas'] ?>" <?= $filter['kelas'] == $k['kelas'] ? 'selected' : '' ?>><?= $k['kelas'] ?></option>
                <?php endforeach; ?>
              </select>
            </div>
          </div>
          <div class="col-md-4">
            <div class="form-group">
              <label>Mata Pelajaran</label>
              <?php if (session()->get('role') == 'guru'): ?>
                <input type="text" class="form-control" value="<?= session()->get('mapel') ?>" readonly>
                <input type="hidden" name="mapel" value="<?= session()->get('mapel') ?>">
              <?php else: ?>
                <select name="mapel" class="form-control">
                  <option value="">-- Semua Mapel --</option>
                  <?php foreach ($mapel as $m): ?>
                  <option value="<?= $m['mapel'] ?>" <?= $filter['mapel'] == $m['mapel'] ? 'selected' : '' ?>><?= $m['mapel'] ?></option>
                  <?php endforeach; ?>
                </select>
              <?php endif; ?>
            </div>
          </div>
          <div class="col-md-4">
            <label>&nbsp;</label>
            <div>
              <button type="submit" class="btn btn-primary">Filter</button>
              <a href="<?= base_url('nilai') ?>" class="btn btn-default">Reset</a>
            </div>
          </div>
        </form>
      </div>
    </div>

    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Data Nilai Siswa</h3>
      </div>
      <div class="card-body">
        <table id="table-nilai" class="table table-bordered table-striped">
          <thead>
          <tr>
            <th>No</th>
            <th>Nama Siswa</th>
            <th>No Ujian</th>
            <th>Kelas</th>
            <th>Mapel</th>
            <th>Benar</th>
            <th>Salah</th>
            <th>Nilai Akhir</th>
          </tr>
          </thead>
          <tbody>
          <?php $no = 1; foreach ($nilai as $n): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $n['nama'] ?></td>
            <td><?= $n['no_ujian'] ?></td>
            <td><?= $n['kelas'] ?></td>
            <td><?= $n['mapel'] ?></td>
            <td><?= $n['benar'] ?></td>
            <td><?= $n['salah'] ?></td>
            <td><strong><?= $n['nilai_akhir'] ?></strong></td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  $(function () {
    $("#table-nilai").DataTable();
  });
</script>
<?= $this->endSection() ?>
