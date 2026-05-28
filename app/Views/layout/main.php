<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>Korektor LJK | <?= $title ?? 'Dashboard' ?></title>

  <!-- Google Font: Source Sans Pro -->
  <link rel="stylesheet" href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700&display=fallback">
  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <!-- Theme style -->
  <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/css/adminlte.min.css">
  <!-- DataTables -->
  <link rel="stylesheet" href="https://cdn.datatables.net/1.13.4/css/dataTables.bootstrap4.min.css">
  
  <style>
    .main-sidebar { background-color: #2c3e50 !important; }
    .brand-link { border-bottom: 1px solid #34495e !important; }
    .nav-sidebar .nav-link.active { background-color: #3498db !important; color: #fff !important; }
  </style>
  <?= $this->renderSection('styles') ?>
</head>
<body class="hold-transition sidebar-mini">
<div class="wrapper">

  <!-- Navbar -->
  <nav class="main-header navbar navbar-expand navbar-white navbar-light">
    <!-- Left navbar links -->
    <ul class="navbar-nav">
      <li class="nav-item">
        <a class="nav-link" data-widget="pushmenu" href="#" role="button"><i class="fas fa-bars"></i></a>
      </li>
    </ul>

    <!-- Right navbar links -->
    <ul class="navbar-nav ml-auto">
      <li class="nav-item">
        <a class="nav-link" href="<?= base_url('auth/logout') ?>" role="button">
          <i class="fas fa-sign-out-alt"></i> Logout
        </a>
      </li>
    </ul>
  </nav>
  <!-- /.navbar -->

  <!-- Main Sidebar Container -->
  <aside class="main-sidebar sidebar-dark-primary elevation-4">
    <!-- Brand Logo -->
    <a href="<?= base_url('dashboard') ?>" class="brand-link text-center">
      <span class="brand-text font-weight-bold">KOREKTOR LJK</span>
    </a>

    <!-- Sidebar -->
    <div class="sidebar">
      <!-- Sidebar user panel (optional) -->
      <div class="user-panel mt-3 pb-3 mb-3 d-flex">
        <div class="image">
          <img src="https://ui-avatars.com/api/?name=<?= urlencode(session()->get('nama')) ?>&background=random" class="img-circle elevation-2" alt="User Image">
        </div>
        <div class="info">
          <a href="#" class="d-block"><?= session()->get('nama') ?></a>
          <span class="badge badge-info"><?= ucfirst(session()->get('role')) ?></span>
        </div>
      </div>

      <!-- Sidebar Menu -->
      <nav class="mt-2">
        <ul class="nav nav-pills nav-sidebar flex-column" data-widget="treeview" role="menu" data-accordion="false">
          <li class="nav-item">
            <a href="<?= base_url('dashboard') ?>" class="nav-link <?= (current_url() == base_url('dashboard')) ? 'active' : '' ?>">
              <i class="nav-icon fas fa-tachometer-alt"></i>
              <p>Dashboard</p>
            </a>
          </li>
          
          <?php if (session()->get('role') == 'admin'): ?>
          <li class="nav-header text-uppercase">Pengaturan</li>
          <li class="nav-item">
            <a href="<?= base_url('instansi') ?>" class="nav-link <?= (current_url() == base_url('instansi')) ? 'active' : '' ?>">
              <i class="nav-icon fas fa-school"></i>
              <p>Data Instansi</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('user') ?>" class="nav-link <?= (strpos(current_url(), base_url('user')) !== false) ? 'active' : '' ?>">
              <i class="nav-icon fas fa-users-cog"></i>
              <p>Manajemen User</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('jadwal') ?>" class="nav-link <?= (strpos(current_url(), base_url('jadwal')) !== false) ? 'active' : '' ?>">
              <i class="nav-icon fas fa-calendar-alt"></i>
              <p>Jadwal Ujian</p>
            </a>
          </li>
          <li class="nav-header text-uppercase">Administrasi</li>
          <li class="nav-item has-treeview <?= (strpos(current_url(), base_url('siswa')) !== false) ? 'menu-open' : '' ?>">
            <a href="#" class="nav-link <?= (strpos(current_url(), base_url('siswa')) !== false) ? 'active' : '' ?>">
              <i class="nav-icon fas fa-users"></i>
              <p>
                Data Siswa
                <i class="right fas fa-angle-left"></i>
              </p>
            </a>
            <ul class="nav nav-treeview">
              <li class="nav-item">
                <a href="<?= base_url('siswa') ?>" class="nav-link <?= (current_url() == base_url('siswa')) ? 'active' : '' ?>">
                  <i class="far fa-circle nav-icon text-info"></i>
                  <p>Daftar Siswa</p>
                </a>
              </li>
              <li class="nav-item">
                <a href="<?= base_url('siswa/import') ?>" class="nav-link <?= (current_url() == base_url('siswa/import')) ? 'active' : '' ?>">
                  <i class="far fa-circle nav-icon text-warning"></i>
                  <p>Import Siswa</p>
                </a>
              </li>
            </ul>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('nilai/import') ?>" class="nav-link <?= (strpos(current_url(), base_url('nilai/import')) !== false) ? 'active' : '' ?>">
              <i class="nav-icon fas fa-file-import"></i>
              <p>Import Nilai LJK</p>
            </a>
          </li>
          <li class="nav-item">
            <a href="<?= base_url('laporan') ?>" class="nav-link <?= (current_url() == base_url('laporan')) ? 'active' : '' ?>">
              <i class="nav-icon fas fa-print"></i>
              <p>Cetak Dokumen</p>
            </a>
          </li>
          <?php endif; ?>

          <?php if (session()->get('role') != 'siswa'): ?>
          <li class="nav-header text-uppercase">Data</li>
          <li class="nav-item">
            <a href="<?= base_url('nilai') ?>" class="nav-link <?= (current_url() == base_url('nilai')) ? 'active' : '' ?>">
              <i class="nav-icon fas fa-list"></i>
              <p>Data Nilai</p>
            </a>
          </li>
          <?php endif; ?>

          <?php if (session()->get('role') == 'siswa'): ?>
          <li class="nav-item">
            <a href="<?= base_url('nilai/saya') ?>" class="nav-link <?= (current_url() == base_url('nilai/saya')) ? 'active' : '' ?>">
              <i class="nav-icon fas fa-user-graduate"></i>
              <p>Nilai Saya</p>
            </a>
          </li>
          <?php endif; ?>

          <?php if (session()->get('role') == 'admin'): ?>
          <li class="nav-item">
            <a href="<?= base_url('laporan/export_all') ?>" class="nav-link">
              <i class="nav-icon fas fa-file-excel"></i>
              <p>Laporan Excel</p>
            </a>
          </li>
          <?php endif; ?>
          
          <li class="nav-header"></li>
          <li class="nav-item">
            <a href="<?= base_url('auth/logout') ?>" class="nav-link text-danger">
              <i class="nav-icon fas fa-sign-out-alt"></i>
              <p>Logout</p>
            </a>
          </li>
        </ul>
      </nav>
      <!-- /.sidebar-menu -->
    </div>
    <!-- /.sidebar -->
  </aside>

  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0"><?= $title ?? 'Dashboard' ?></h1>
          </div>
        </div>
      </div>
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <div class="content">
      <div class="container-fluid">
        <?php if (session()->getFlashdata('success')): ?>
          <div class="alert alert-success alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h5><i class="icon fas fa-check"></i> Sukses!</h5>
            <?= session()->getFlashdata('success') ?>
          </div>
        <?php endif; ?>

        <?php if (session()->getFlashdata('error')): ?>
          <div class="alert alert-danger alert-dismissible">
            <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
            <h5><i class="icon fas fa-ban"></i> Error!</h5>
            <?= session()->getFlashdata('error') ?>
          </div>
        <?php endif; ?>

        <?= $this->renderSection('content') ?>
      </div>
    </div>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Main Footer -->
  <footer class="main-footer">
    <div class="float-right d-none d-sm-inline">
      Korektor LJK App
    </div>
    <strong>Copyright &copy; 2026.</strong> All rights reserved.
  </footer>
</div>
<!-- ./wrapper -->

<!-- REQUIRED SCRIPTS -->
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<!-- Bootstrap 4 -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@4.6.2/dist/js/bootstrap.bundle.min.js"></script>
<!-- AdminLTE App -->
<script src="https://cdn.jsdelivr.net/npm/admin-lte@3.2/dist/js/adminlte.min.js"></script>
<!-- DataTables -->
<script src="https://cdn.datatables.net/1.13.4/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.4/js/dataTables.bootstrap4.min.js"></script>
<!-- bs-custom-file-input -->
<script src="https://cdn.jsdelivr.net/npm/bs-custom-file-input/dist/bs-custom-file-input.min.js"></script>

<script>
  $(function () {
    // Initialize bs-custom-file-input
    bsCustomFileInput.init();
  });
</script>

<?= $this->renderSection('scripts') ?>
</body>
</html>
