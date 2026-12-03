<?php
/**
 * TEMPLATE KREDENSIAL LOKAL.
 *
 * Salin berkas ini menjadi  koneksi.local.php  (berkas lokal ini TIDAK di-commit),
 * isi nilai sebenarnya di sana, atau set environment variable
 * MYSQL_HOST / MYSQL_USER / MYSQL_PASSWORD / MYSQL_DATABASE.
 *
 * Untuk modul/tamu, taruh salinannya di modul/tamu/koneksi.local.php
 * atau di root repo sebagai koneksi.local.php.
 *
 * JANGAN commit koneksi.local.php. JANGAN tulis kredensial di koneksi.php.
 */

return array(
    'mysql_host'     => 'localhost',
    'mysql_user'     => '',   // isi username database Anda
    'mysql_password' => '',   // isi kata sandi database Anda
    'mysql_database' => '',   // isi nama database Anda (mis. bukutamu)
);
