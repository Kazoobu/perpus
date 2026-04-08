<?php
$koneksi = mysqli_connect("localhost", "root", "", "db_perpustakaan_rasyawiryawan");

if (!$koneksi) {
    die('Koneksi gagal: ' . mysqli_connect_error());
}
