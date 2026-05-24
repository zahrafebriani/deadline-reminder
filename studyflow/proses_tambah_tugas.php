<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $user_id     = $_SESSION['user_id'];
    $judul       = mysqli_real_escape_string($conn, $_POST['judul']);
    $mata_kuliah = mysqli_real_escape_string($conn, $_POST['mata_kuliah']);
    $deadline    = $_POST['deadline'];
    $prioritas   = mysqli_real_escape_string($conn, $_POST['prioritas']);
    $status      = mysqli_real_escape_string($conn, $_POST['status']);
    $deskripsi   = mysqli_real_escape_string($conn, $_POST['deskripsi'] ?? '');

    // Validasi sederhana
    if (empty($judul) || empty($mata_kuliah) || empty($deadline)) {
        echo "<script>
            alert('Judul, Mata Kuliah, dan Deadline tidak boleh kosong!');
            window.history.back();
        </script>";
        exit;
    }

    $query = "INSERT INTO tugas (user_id, judul, deskripsi, mata_kuliah, deadline, prioritas, status) 
              VALUES ('$user_id', '$judul', '$deskripsi', '$mata_kuliah', '$deadline', '$prioritas', '$status')";

    if (mysqli_query($conn, $query)) {
        echo "<script>
            alert('✅ Tugas berhasil ditambahkan!');
            window.location.href = 'daftar-tugas.php';
        </script>";
    } else {
        echo "<script>
            alert('❌ Gagal menambahkan tugas: " . mysqli_error($conn) . "');
            window.history.back();
        </script>";
    }
} else {
    header("Location: tambah-tugas.php");
}
?>