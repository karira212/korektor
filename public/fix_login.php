<?php

// Load CodeIgniter bootstrapper
define('FCPATH', __DIR__ . DIRECTORY_SEPARATOR);
$pathsConfig = FCPATH . '../app/Config/Paths.php';
require realpath($pathsConfig) ?: $pathsConfig;
$paths = new Config\Paths();
require $paths->systemDirectory . '/Boot.php';
CodeIgniter\Boot::bootWeb($paths);

$db = \Config\Database::connect();

echo "<h2>Fixing Login Credentials...</h2>";

try {
    // Check if table exists
    if (!$db->tableExists('users')) {
        die("<p style='color:red'>Error: Tabel 'users' tidak ditemukan. Pastikan Anda sudah mengimpor database.sql!</p>");
    }

    // Add 'mapel' column if not exists
    if (!$db->fieldExists('mapel', 'users')) {
        $db->query("ALTER TABLE users ADD COLUMN mapel VARCHAR(100) DEFAULT NULL");
        echo "<p>✓ Kolom 'mapel' berhasil ditambahkan ke tabel 'users'.</p>";
    }

    // Add columns to 'siswa' if not exists
    $columns_to_add = [
        'nisn'  => "VARCHAR(20) DEFAULT NULL AFTER nama",
        'nis'   => "VARCHAR(20) DEFAULT NULL AFTER nisn",
        'agama' => "VARCHAR(50) DEFAULT NULL AFTER kelas"
    ];

    foreach ($columns_to_add as $col => $def) {
        if (!$db->fieldExists($col, 'siswa')) {
            $db->query("ALTER TABLE siswa ADD COLUMN $col $def");
            echo "<p>✓ Kolom '$col' berhasil ditambahkan ke tabel 'siswa'.</p>";
        }
    }

    // Create 'jadwal' table if not exists
    $db->query("CREATE TABLE IF NOT EXISTS jadwal (
        id INT AUTO_INCREMENT PRIMARY KEY,
        mapel VARCHAR(100) NOT NULL,
        kelas VARCHAR(50) NOT NULL,
        tanggal DATE NOT NULL,
        jam_mulai TIME NOT NULL,
        jam_selesai TIME NOT NULL,
        ruang VARCHAR(50) DEFAULT NULL,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP
    )");
    echo "<p>✓ Tabel 'jadwal' berhasil dipastikan ada.</p>";

    $password = 'password123';
    $hash = password_hash($password, PASSWORD_BCRYPT);

    // Update Admin
    $db->table('users')->where('username', 'admin')->update(['password' => $hash]);
    echo "<p>✓ Akun 'admin' diperbarui dengan password: <b>$password</b></p>";

    // Update Guru
    $db->table('users')->where('username', 'guru')->update([
        'password' => $hash,
        'mapel' => 'Matematika'
    ]);
    echo "<p>✓ Akun 'guru' diperbarui dengan password: <b>$password</b> dan Mapel: <b>Matematika</b></p>";

    echo "<p style='color:green'><b>Selesai!</b> Silakan coba login kembali di <a href='login'>halaman login</a>.</p>";
    echo "<p style='color:orange'>Hapus file ini (public/fix_login.php) setelah selesai demi keamanan.</p>";

} catch (\Exception $e) {
    echo "<p style='color:red'>Error: " . $e->getMessage() . "</p>";
}
