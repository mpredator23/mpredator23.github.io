<?php
/**
 * koneksi.php (modul/tamu) — KONEKSI DATABASE TANPA KREDENSIAL DI FILE INI.
 *
 * Kredensial diambil dari (urutan prioritas):
 *   1. Environment variable: MYSQL_HOST, MYSQL_USER, MYSQL_PASSWORD, MYSQL_DATABASE
 *   2. Berkas lokal koneksi.local.php di folder ini (TIDAK di-commit)
 *   3. Berkas lokal koneksi.local.php di root repo (TIDAK di-commit; lihat koneksi.example.php)
 *
 * JANGAN pernah menulis kata sandi/username di berkas ini.
 */

$config = array();
$candidates = array(
    __DIR__ . '/koneksi.local.php',
    __DIR__ . '/../../koneksi.local.php',
);
foreach ($candidates as $local) {
    if (is_file($local)) {
        $loaded = require $local;
        if (is_array($loaded)) {
            $config = $loaded;
            break;
        }
    }
}

$mysql_host     = getenv('MYSQL_HOST')     ?: (isset($config['mysql_host'])     ? $config['mysql_host']     : 'localhost');
$mysql_user     = getenv('MYSQL_USER')     ?: (isset($config['mysql_user'])     ? $config['mysql_user']     : '');
$mysql_password = getenv('MYSQL_PASSWORD') ?: (isset($config['mysql_password']) ? $config['mysql_password'] : '');
$mysql_database = getenv('MYSQL_DATABASE') ?: (isset($config['mysql_database']) ? $config['mysql_database'] : '');

$koneksi_db = mysqli_connect($mysql_host, $mysql_user, $mysql_password, $mysql_database);
if ($koneksi_db) {
    mysqli_select_db($koneksi_db, $mysql_database);
}
