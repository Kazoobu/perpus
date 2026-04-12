<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['simpan'])) {
    $id_anggota = $_POST['id_anggota'];
    $id_buku = $_POST['id_buku'];
    $tanggal_pinjam = $_POST['tanggal_pinjam'];
    $status_peminjaman = 'dipinjam';

    // Insert peminjaman
    $query = "INSERT INTO peminjaman (id_anggota, id_buku, tanggal_pinjam, status_peminjaman) 
              VALUES ('$id_anggota', '$id_buku', '$tanggal_pinjam', '$status_peminjaman')";

    if (mysqli_query($koneksi, $query)) {
        // Update stok buku
        $query_update = "UPDATE buku SET stok = stok - 1 WHERE id_buku = '$id_buku'";
        mysqli_query($koneksi, $query_update);

        header('Location: peminjaman.php?pesan=success');
    } else {
        header('Location: peminjaman.php?pesan=error');
    }
}
