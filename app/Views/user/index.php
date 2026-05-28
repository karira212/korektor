<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <div class="col-12">
    <div class="card card-outline card-primary shadow">
      <div class="card-header">
        <h3 class="card-title">Daftar User</h3>
        <div class="card-tools">
          <button type="button" class="btn btn-primary btn-sm" data-toggle="modal" data-target="#modal-tambah">
            <i class="fas fa-plus"></i> Tambah User
          </button>
        </div>
      </div>
      <div class="card-body">
        <table id="table-user" class="table table-bordered table-striped">
          <thead>
          <tr>
            <th>No</th>
            <th>Nama</th>
            <th>Username</th>
            <th>Role</th>
            <th>Mapel (Guru)</th>
            <th>Aksi</th>
          </tr>
          </thead>
          <tbody>
          <?php $no = 1; foreach ($users as $u): ?>
          <tr>
            <td><?= $no++ ?></td>
            <td><?= $u['nama'] ?></td>
            <td><?= $u['username'] ?></td>
            <td><span class="badge badge-<?= $u['role'] == 'admin' ? 'danger' : ($u['role'] == 'guru' ? 'info' : 'success') ?>"><?= ucfirst($u['role']) ?></span></td>
            <td><?= $u['mapel'] ?? '-' ?></td>
            <td>
              <button class="btn btn-warning btn-sm btn-edit" 
                      data-id="<?= $u['id'] ?>" 
                      data-nama="<?= $u['nama'] ?>" 
                      data-username="<?= $u['username'] ?>"
                      data-role="<?= $u['role'] ?>"
                      data-mapel="<?= $u['mapel'] ?? '' ?>"
                      data-toggle="modal" data-target="#modal-edit">
                <i class="fas fa-edit"></i>
              </button>
              <?php if ($u['id'] != session()->get('id')): ?>
              <form action="<?= base_url('user/delete/' . $u['id']) ?>" method="post" class="d-inline">
                <?= csrf_field() ?>
                <input type="hidden" name="_method" value="DELETE">
                <button class="btn btn-danger btn-sm" onclick="return confirm('Hapus user ini?')">
                  <i class="fas fa-trash"></i>
                </button>
              </form>
              <?php endif; ?>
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
      <form action="<?= base_url('user') ?>" method="post">
        <?= csrf_field() ?>
        <div class="modal-header">
          <h4 class="modal-title">Tambah User</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Username</label>
            <input type="text" name="username" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required minlength="6">
          </div>
          <div class="form-group">
            <label>Role</label>
            <select name="role" id="add-role" class="form-control" required>
              <option value="">-- Pilih Role --</option>
              <option value="admin">Admin</option>
              <option value="guru">Guru</option>
              <option value="siswa">Siswa</option>
            </select>
          </div>
          <div class="form-group" id="add-mapel-group" style="display:none;">
            <label>Mata Pelajaran</label>
            <input type="text" name="mapel" id="add-mapel" class="form-control" placeholder="Contoh: Matematika">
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
      <form action="<?= base_url('user/update') ?>" method="post">
        <?= csrf_field() ?>
        <input type="hidden" name="id" id="edit-id">
        <div class="modal-header">
          <h4 class="modal-title">Edit User</h4>
          <button type="button" class="close" data-dismiss="modal" aria-label="Close">
            <span aria-hidden="true">&times;</span>
          </button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label>Nama</label>
            <input type="text" name="nama" id="edit-nama" class="form-control" required>
          </div>
          <div class="form-group">
            <label>Username</label>
            <input type="text" id="edit-username" class="form-control" readonly>
          </div>
          <div class="form-group">
            <label>Password Baru (kosongkan jika tidak diubah)</label>
            <input type="password" name="password" class="form-control" minlength="6">
          </div>
          <div class="form-group">
            <label>Role</label>
            <select name="role" id="edit-role" class="form-control" required>
              <option value="admin">Admin</option>
              <option value="guru">Guru</option>
              <option value="siswa">Siswa</option>
            </select>
          </div>
          <div class="form-group" id="edit-mapel-group" style="display:none;">
            <label>Mata Pelajaran</label>
            <input type="text" name="mapel" id="edit-mapel" class="form-control" placeholder="Contoh: Matematika">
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
    $("#table-user").DataTable();

    // Toggle mapel field on role change (Add)
    $('#add-role').on('change', function() {
      if ($(this).val() === 'guru') {
        $('#add-mapel-group').show();
      } else {
        $('#add-mapel-group').hide();
        $('#add-mapel').val('');
      }
    });

    // Toggle mapel field on role change (Edit)
    $('#edit-role').on('change', function() {
      if ($(this).val() === 'guru') {
        $('#edit-mapel-group').show();
      } else {
        $('#edit-mapel-group').hide();
        $('#edit-mapel').val('');
      }
    });

    // Populate edit modal
    $('.btn-edit').on('click', function() {
      const id = $(this).data('id');
      const nama = $(this).data('nama');
      const username = $(this).data('username');
      const role = $(this).data('role');
      const mapel = $(this).data('mapel');

      $('#edit-id').val(id);
      $('#edit-nama').val(nama);
      $('#edit-username').val(username);
      $('#edit-role').val(role).trigger('change');
      $('#edit-mapel').val(mapel);

      if (role === 'guru') {
        $('#edit-mapel-group').show();
      } else {
        $('#edit-mapel-group').hide();
      }
    });
  });
</script>
<?= $this->endSection() ?>
