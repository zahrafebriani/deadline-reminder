<?php
session_start();
include 'koneksi.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['id'])) {
    $id          = $_POST['id'];
    $user_id     = $_SESSION['user_id'];
    $judul       = mysqli_real_escape_string($conn, $_POST['judul']);
    $mata_kuliah = mysqli_real_escape_string($conn, $_POST['mata_kuliah']);
    $deadline    = $_POST['deadline'];
    $prioritas   = mysqli_real_escape_string($conn, $_POST['prioritas']);
    $status      = mysqli_real_escape_string($conn, $_POST['status']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi'] ?? '');

    $query = "UPDATE tugas SET 
              judul = '$judul',
              mata_kuliah = '$mata_kuliah',
              deadline = '$deadline',
              prioritas = '$prioritas',
              status = '$status',
              deskripsi = '$deskripsi'
              WHERE id = $id AND user_id = $user_id";

    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('✅ Tugas berhasil diupdate!');
            window.location.href = 'daftar-tugas.php';
        </script>";
    } else {
        echo "<script>alert('Gagal mengupdate tugas!'); window.history.back();</script>";
    }
} else {
    header("Location: daftar-tugas.php");
}
?>