<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <div class="col-12">
    <div class="card card-outline card-primary shadow">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-calendar-alt"></i> Daftar Jadwal Ujian</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modal-tambah">
            <i class="fas fa-plus"></i> Tambah Jadwal
          </button>
        </div>
      </div>
      <div class="card-body">
        <table id="table-jadwal" class="table table-bordered table-striped">
          <thead>
          <tr>
            <th>No</th>
            <th>Mata Pelajaran</th>
            <th>Kelas</th>
            <th>Tanggal</th>
            <th>Waktu</th>
            <th>Ruang</th>
            <th>Aksi</th>
          </tr>
          </thead>
          <tbody>
          <?php $no = 1; foreach ($jadwal as $j): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><strong><?= $j['mapel'] ?></strong></td>
            <td><?= $j['kelas'] ?></td>
            <td><?= date('d-m-Y', strtotime($j['tanggal'])) ?></td>
            <td><?= date('H:i', strtotime($j['jam_mulai'])) ?> - <?= date('H:i', strtotime($j['jam_selesai'])) ?></td>
            <td><?= $j['ruang'] ?: '-' ?></td>
            <td>
              <button class="btn btn-warning btn-sm btn-edit" 
                      data-id="<?= $j['id'] ?>" 
                      data-mapel="<?= $j['mapel'] ?>" 
                      data-kelas="<?= $j['kelas'] ?>" 
                      data-tanggal="<?= $j['tanggal'] ?>"
                      data-jam_mulai="<?= $j['jam_mulai'] ?>"
                      data-jam_selesai="<?= $j['jam_selesai'] ?>"
                      data-ruang="<?= $j['ruang'] ?>"
                      data-toggle="modal" data-target="#modal-edit">
                <i class="fas fa-edit"></i>
              </button>
              <form action="<?= base_url('jadwal/delete/' . $j['id']) ?>" method="post" class="d-inline">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="DELETE">
                <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus jadwal ini?')">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
            </td>
          </tr>
          <?php endforeach; ?>
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>

<!-- Modal Tambah -->
<div class="modal fade" id="modal-tambah">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="<?= base_url('jadwal') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h4 class="modal-title">Tambah Jadwal</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Mata Pelajaran</label>
            <input type="text" name="mapel" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Kelas</label>
            <select name="kelas" class="form-control" required>
              <option value="">-- Pilih Kelas --</option>
              <?php foreach ($kelas as $k): ?>
              <option value="<?= $k['kelas'] ?>"><?= $k['kelas'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" class="form-control" required value="<?= date('Y-m-d') ?>">
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Jam Mulai</label>
                <input type="time" name="jam_mulai" class="form-control" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Jam Selesai</label>
                <input type="time" name="jam_selesai" class="form-control" required>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Ruang (Opsional)</label>
            <input type="text" name="ruang" class="form-control" placeholder="Contoh: Ruang 01">
          </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<!-- Modal Edit -->
<div class="modal fade" id="modal-edit">
  <div class="modal-dialog">
    <div class="modal-content">
      <form id="form-edit" action="" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="_method" value="PUT">
        <div class="modal-header">
          <h4 class="modal-title">Edit Jadwal</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Mata Pelajaran</label>
            <input type="text" name="mapel" id="edit-mapel" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Kelas</label>
            <select name="kelas" id="edit-kelas" class="form-control" required>
              <?php foreach ($kelas as $k): ?>
              <option value="<?= $k['kelas'] ?>"><?= $k['kelas'] ?></option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="form-group">
            <label>Tanggal</label>
            <input type="date" name="tanggal" id="edit-tanggal" class="form-control" required>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Jam Mulai</label>
                <input type="time" name="jam_mulai" id="edit-jam_mulai" class="form-control" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Jam Selesai</label>
                <input type="time" name="jam_selesai" id="edit-jam_selesai" class="form-control" required>
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>Ruang (Opsional)</label>
            <input type="text" name="ruang" id="edit-ruang" class="form-control">
          </div>
        </div>
        <div class="modal-footer justify-content-between">
          <button type="button" class="btn btn-default" data-dismiss="modal">Batal</button>
          <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
        </div>
      </form>
    </div>
  </div>
</div>

<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<script>
  $(function () {
    $("#table-jadwal").DataTable();

    $('.btn-edit').on('click', function() {
      const id = $(this).data('id');
      const mapel = $(this).data('mapel');
      const kelas = $(this).data('kelas');
      const tanggal = $(this).data('tanggal');
      const jam_mulai = $(this).data('jam_mulai');
      const jam_selesai = $(this).data('jam_selesai');
      const ruang = $(this).data('ruang');

      $('#edit-mapel').val(mapel);
      $('#edit-kelas').val(kelas);
      $('#edit-tanggal').val(tanggal);
      $('#edit-jam_mulai').val(jam_mulai);
      $('#edit-jam_selesai').val(jam_selesai);
      $('#edit-ruang').val(ruang);
      $('#form-edit').attr('action', '<?= base_url('jadwal/update') ?>/' + id);
    });
  });
</script>
<?= $this->endSection() ?>
