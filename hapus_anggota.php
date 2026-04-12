<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['id_user']) || $_SESSION['role'] != 'admin') {
    header("Location: login.php");
    exit();
}

if (isset($_GET['id'])) {
    $id_anggota = $_GET['id'];

    $query = "DELETE FROM anggota WHERE id_anggota = '$id_anggota'";

    if (mysqli_query($koneksi, $query)) {
        header('Location: anggota.php?pesan=deleted');
    } else {
        header('Location: anggota.php?pesan=error');
    }
}
