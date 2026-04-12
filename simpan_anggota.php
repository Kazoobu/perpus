<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_POST['simpan'])) {
    $nama_anggota = $_POST['nama_anggota'];
    $kelas = $_POST['kelas'];
    $nomor_identitas = $_POST['nomor_identitas'];
    $alamat = $_POST['alamat'];
    $tanggal_daftar = date('Y-m-d');

    $query = "INSERT INTO anggota (nama_anggota, kelas, nomor_identitas, alamat, tanggal_daftar) 
              VALUES ('$nama_anggota', '$kelas', '$nomor_identitas', '$alamat', '$tanggal_daftar')";

    if (mysqli_query($koneksi, $query)) {
        header('Location: anggota.php?pesan=success');
    } else {
        header('Location: anggota.php?pesan=error');
    }
}
