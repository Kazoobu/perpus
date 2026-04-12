<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id_peminjaman = $_GET['id'];

    // Cari id_buku dari peminjaman
    $query_select = "SELECT id_buku FROM peminjaman WHERE id_peminjaman = '$id_peminjaman'";
    $result = mysqli_query($koneksi, $query_select);
    $row = mysqli_fetch_assoc($result);
    $id_buku = $row['id_buku'];

    // Hapus peminjaman
    $query = "DELETE FROM peminjaman WHERE id_peminjaman = '$id_peminjaman'";

    if (mysqli_query($koneksi, $query)) {
        // Kembalikan stok buku
        $query_update = "UPDATE buku SET stok = stok + 1 WHERE id_buku = '$id_buku'";
        mysqli_query($koneksi, $query_update);

        header('Location: peminjaman.php?pesan=deleted');
    } else {
        header('Location: peminjaman.php?pesan=error');
    }
}
