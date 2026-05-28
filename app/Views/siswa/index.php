<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <div class="col-12">
    <div class="card">
      <div class="card-header">
        <h3 class="card-title">Daftar Siswa</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modal-tambah">
            <i class="fas fa-plus"></i> Tambah Siswa
          </button>
        </div>
      </div>
      <div class="card-body">
        <table id="table-siswa" class="table table-bordered table-striped">
          <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>NISN/NIS</th>
            <th>No Ujian</th>
            <th>Kelas</th>
            <th>Agama</th>
            <th>Aksi</th>
          </tr>
          </thead>
          <tbody>
          <?php $no = 1; foreach ($siswa as $s): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $s['nama'] ?></td>
            <td>
              <small>
                NISN: <?= $s['nisn'] ?: '-' ?><br>
                NIS: <?= $s['nis'] ?: '-' ?>
              </small>
            </td>
            <td><?= $s['no_ujian'] ?></td>
            <td><?= $s['kelas'] ?></td>
            <td><?= $s['agama'] ?: '-' ?></td>
            <td>
              <button class="btn btn-warning btn-sm btn-edit" 
                      data-id="<?= $s['id'] ?>" 
                      data-nama="<?= $s['nama'] ?>" 
                      data-nisn="<?= $s['nisn'] ?>" 
                      data-nis="<?= $s['nis'] ?>" 
                      data-no_ujian="<?= $s['no_ujian'] ?>" 
                      data-kelas="<?= $s['kelas'] ?>"
                      data-agama="<?= $s['agama'] ?>"
                      data-toggle="modal" data-target="#modal-edit">
                <i class="fas fa-edit"></i>
              </button>
              <form action="<?= base_url('siswa/delete/' . $s['id']) ?>" method="post" class="d-inline">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="DELETE">
                <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus data ini?')">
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
      <form action="<?= base_url('siswa') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h4 class="modal-title">Tambah Siswa</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>NISN</label>
                <input type="text" name="nisn" class="form-control">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>NIS</label>
                <input type="text" name="nis" class="form-control">
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>No Ujian</label>
            <input type="text" name="no_ujian" class="form-control" required>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="kelas" class="form-control" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Agama</label>
                <select name="agama" class="form-control">
                  <option value="">-- Pilih Agama --</option>
                  <option value="Islam">Islam</option>
                  <option value="Kristen">Kristen</option>
                  <option value="Katolik">Katolik</option>
                  <option value="Hindu">Hindu</option>
                  <option value="Buddha">Buddha</option>
                  <option value="Khonghucu">Khonghucu</option>
                </select>
              </div>
            </div>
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
          <h4 class="modal-title">Edit Siswa</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" id="edit-nama" class="form-control" required>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>NISN</label>
                <input type="text" name="nisn" id="edit-nisn" class="form-control">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>NIS</label>
                <input type="text" name="nis" id="edit-nis" class="form-control">
              </div>
            </div>
          </div>
          <div class="form-group">
            <label>No Ujian</label>
            <input type="text" name="no_ujian" id="edit-no_ujian" class="form-control" required>
          </div>
          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label>Kelas</label>
                <input type="text" name="kelas" id="edit-kelas" class="form-control" required>
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label>Agama</label>
                <select name="agama" id="edit-agama" class="form-control">
                  <option value="">-- Pilih Agama --</option>
                  <option value="Islam">Islam</option>
                  <option value="Kristen">Kristen</option>
                  <option value="Katolik">Katolik</option>
                  <option value="Hindu">Hindu</option>
                  <option value="Buddha">Buddha</option>
                  <option value="Khonghucu">Khonghucu</option>
                </select>
              </div>
            </div>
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
    $("#table-siswa").DataTable();

    $('.btn-edit').on('click', function() {
      const id = $(this).data('id');
      const nama = $(this).data('nama');
      const nisn = $(this).data('nisn');
      const nis = $(this).data('nis');
      const no_ujian = $(this).data('no_ujian');
      const kelas = $(this).data('kelas');
      const agama = $(this).data('agama');

      $('#edit-nama').val(nama);
      $('#edit-nisn').val(nisn);
      $('#edit-nis').val(nis);
      $('#edit-no_ujian').val(no_ujian);
      $('#edit-kelas').val(kelas);
      $('#edit-agama').val(agama);
      $('#form-edit').attr('action', '<?= base_url('siswa/update') ?>/' + id);
    });
  });
</script>
<?= $this->endSection() ?>
