<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['simpan'])) {
    $judul_buku = $_POST['judul_buku'];
    $pengarang = $_POST['pengarang'];
    $penerbit = $_POST['penerbit'];
    $tahun_terbit = $_POST['tahun_terbit'];
    $stok = $_POST['stok'];

    $query = "INSERT INTO buku (judul_buku, pengarang, penerbit, tahun_terbit, stok) 
              VALUES ('$judul_buku', '$pengarang', '$penerbit', '$tahun_terbit', '$stok')";

    if (mysqli_query($koneksi, $query)) {
        header('Location: buku.php?pesan=success');
    } else {
        header('Location: buku.php?pesan=error');
    }
}
