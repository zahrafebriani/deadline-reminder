<?php
session_start();
include 'koneksi.php';

if (isset($_GET['id'])) {
    $id = $_GET['id'];
    $user_id = $_SESSION['user_id'];

    $query = "DELETE FROM tugas WHERE id = $id AND user_id = $user_id";
    
    if (mysqli_query($conn, $query)) {
        echo "<script>alert('Tugas berhasil dihapus!'); window.location='daftar-tugas.php';</script>";
    } else {
        echo "<script>alert('Gagal menghapus tugas!'); window.location='daftar-tugas.php';</script>";
    }
}
?>