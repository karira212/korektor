<?= $this->extend('layout/main') ?>

<?= $this->section('content') ?>
<div class="row">
  <div class="col-md-12">
    <div class="card card-outline card-primary shadow">
      <div class="card-header">
        <h3 class="card-title"><i class="fas fa-school"></i> Data Instansi Sekolah</h3>
      </div>
      <form action="<?= base_url('instansi/save') ?>" method="post" enctype="multipart/form-data">
        <?= csrf_field() ?>
        <div class="card-body">
          
          <?php if (session()->getFlashdata('success')): ?>
            <div class="alert alert-success alert-dismissible">
              <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
              <i class="icon fas fa-check"></i> <?= session()->getFlashdata('success') ?>
            </div>
          <?php endif; ?>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="nama_sekolah">Nama Sekolah <span class="text-danger">*</span></label>
                <input type="text" name="nama_sekolah" id="nama_sekolah" class="form-control" required value="<?= $instansi['nama_sekolah'] ?? '' ?>">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label for="npsn">NPSN</label>
                <input type="text" name="npsn" id="npsn" class="form-control" value="<?= $instansi['npsn'] ?? '' ?>">
              </div>
            </div>
            <div class="col-md-3">
              <div class="form-group">
                <label for="nss">NSS</label>
                <input type="text" name="nss" id="nss" class="form-control" value="<?= $instansi['nss'] ?? '' ?>">
              </div>
            </div>
          </div>

          <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea name="alamat" id="alamat" class="form-control" rows="2"><?= $instansi['alamat'] ?? '' ?></textarea>
          </div>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label for="desa_kelurahan">Desa/Kelurahan</label>
                <input type="text" name="desa_kelurahan" id="desa_kelurahan" class="form-control" value="<?= $instansi['desa_kelurahan'] ?? '' ?>">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label for="kecamatan">Kecamatan</label>
                <input type="text" name="kecamatan" id="kecamatan" class="form-control" value="<?= $instansi['kecamatan'] ?? '' ?>">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label for="kode_pos">Kode Pos</label>
                <input type="text" name="kode_pos" id="kode_pos" class="form-control" value="<?= $instansi['kode_pos'] ?? '' ?>">
              </div>
            </div>
          </div>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="kabupaten_kota">Kabupaten/Kota</label>
                <input type="text" name="kabupaten_kota" id="kabupaten_kota" class="form-control" value="<?= $instansi['kabupaten_kota'] ?? '' ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="provinsi">Provinsi</label>
                <input type="text" name="provinsi" id="provinsi" class="form-control" value="<?= $instansi['provinsi'] ?? '' ?>">
              </div>
            </div>
          </div>

          <hr>
          <h5><i class="fas fa-phone-alt"></i> Kontak</h5>

          <div class="row">
            <div class="col-md-4">
              <div class="form-group">
                <label for="telepon">Telepon</label>
                <input type="text" name="telepon" id="telepon" class="form-control" value="<?= $instansi['telepon'] ?? '' ?>">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label for="email">Email</label>
                <input type="email" name="email" id="email" class="form-control" value="<?= $instansi['email'] ?? '' ?>">
              </div>
            </div>
            <div class="col-md-4">
              <div class="form-group">
                <label for="website">Website</label>
                <input type="text" name="website" id="website" class="form-control" value="<?= $instansi['website'] ?? '' ?>">
              </div>
            </div>
          </div>

          <hr>
          <h5><i class="fas fa-user-tie"></i> Kepala Sekolah</h5>

          <div class="row">
            <div class="col-md-6">
              <div class="form-group">
                <label for="kepala_sekolah">Nama Kepala Sekolah</label>
                <input type="text" name="kepala_sekolah" id="kepala_sekolah" class="form-control" value="<?= $instansi['kepala_sekolah'] ?? '' ?>">
              </div>
            </div>
            <div class="col-md-6">
              <div class="form-group">
                <label for="nip_kepala_sekolah">NIP Kepala Sekolah</label>
                <input type="text" name="nip_kepala_sekolah" id="nip_kepala_sekolah" class="form-control" value="<?= $instansi['nip_kepala_sekolah'] ?? '' ?>">
              </div>
            </div>
          </div>

          <hr>
          <h5><i class="fas fa-image"></i> Logo Sekolah</h5>

          <div class="row">
            <div class="col-md-3 text-center">
              <?php if (!empty($instansi['logo'])): ?>
                <img src="<?= base_url('uploads/logo/' . $instansi['logo']) ?>" alt="Logo" class="img-thumbnail" style="max-height: 150px;">
              <?php else: ?>
                <div class="border rounded p-4 bg-light">
                  <i class="fas fa-school fa-4x text-secondary"></i>
                  <p class="mt-2 mb-0 text-muted">Belum ada logo</p>
                </div>
              <?php endif; ?>
            </div>
            <div class="col-md-9">
              <div class="form-group">
                <label for="logo">Upload Logo Baru</label>
                <div class="custom-file">
                  <input type="file" name="logo" class="custom-file-input" id="logo" accept="image/*">
                  <label class="custom-file-label" for="logo">Pilih file...</label>
                </div>
                <small class="text-muted">Format: JPG, PNG. Maks 2MB.</small>
              </div>
            </div>
          </div>

        </div>
        <div class="card-footer">
          <button type="submit" class="btn btn-primary btn-block">
            <i class="fas fa-save"></i> Simpan Data Instansi
          </button>
        </div>
      </form>
    </div>
  </div>
</div>
<?= $this->endSection() ?>

<?= $this->section('scripts') ?>
<?= $this->endSection() ?>
