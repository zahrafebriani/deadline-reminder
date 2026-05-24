<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama = $_SESSION['nama'] ?? 'User';

// Ambil data statistik
$query_total = mysqli_query($conn, "SELECT COUNT(*) as total FROM tugas WHERE user_id = $user_id");
$total = mysqli_fetch_assoc($query_total)['total'];

$query_belum = mysqli_query($conn, "SELECT COUNT(*) as belum FROM tugas WHERE user_id = $user_id AND status != 'Selesai'");
$belum = mysqli_fetch_assoc($query_belum)['belum'];

$query_selesai = mysqli_query($conn, "SELECT COUNT(*) as selesai FROM tugas WHERE user_id = $user_id AND status = 'Selesai'");
$selesai = mysqli_fetch_assoc($query_selesai)['selesai'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyFlow - Dashboard</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body class="bg-gray-50">
    <div class="flex h-screen">
        <!-- Sidebar -->
        <!-- Sidebar -->
<div class="w-64 bg-white border-r shadow-sm flex flex-col">
    <div class="p-6 border-b">
        <div class="flex items-center gap-3">
            <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center text-white text-2xl">📚</div>
            <h1 class="text-2xl font-bold">StudyFlow</h1>
        </div>
    </div>
    
    <nav class="flex-1 p-4 space-y-1">
        <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 rounded-xl <?= basename($_SERVER['PHP_SELF']) == 'dashboard.php' ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' ?>">
            <i class="fa-solid fa-house w-5"></i> Dashboard
        </a>
        <a href="daftar-tugas.php" class="flex items-center gap-3 px-4 py-3 rounded-xl <?= basename($_SERVER['PHP_SELF']) == 'daftar-tugas.php' ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' ?>">
            <i class="fa-solid fa-list-check w-5"></i> Daftar Tugas
        </a>
        <a href="kalender.php" class="flex items-center gap-3 px-4 py-3 rounded-xl <?= basename($_SERVER['PHP_SELF']) == 'kalender.php' ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' ?>">
            <i class="fa-solid fa-calendar w-5"></i> Kalender
        </a>
        <a href="mata-kuliah.php" class="flex items-center gap-3 px-4 py-3 rounded-xl <?= basename($_SERVER['PHP_SELF']) == 'mata-kuliah.php' ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' ?>">
            <i class="fa-solid fa-book w-5"></i> Mata Kuliah
        </a>
        <a href="prioritas.php" class="flex items-center gap-3 px-4 py-3 rounded-xl <?= basename($_SERVER['PHP_SELF']) == 'prioritas.php' ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' ?>">
            <i class="fa-solid fa-flag w-5"></i> Prioritas
        </a>
        <a href="profil.php" class="flex items-center gap-3 px-4 py-3 rounded-xl <?= basename($_SERVER['PHP_SELF']) == 'profil.php' ? 'bg-blue-600 text-white' : 'text-gray-700 hover:bg-gray-100' ?>">
            <i class="fa-solid fa-user w-5"></i> Profil
        </a>
    </nav>

    <div class="p-4 border-t">
        <a href="logout.php" class="flex items-center justify-center gap-2 py-3 text-red-600 hover:bg-red-50 rounded-xl">
            <i class="fa-solid fa-right-from-bracket"></i> Keluar
        </a>
    </div>
</div>

        <!-- Main Content -->
        <div class="flex-1 p-8">
            <h1 class="text-4xl font-bold">Halo, <?= htmlspecialchars($nama) ?> 👋</h1>
            <p class="text-gray-600 mt-2">Semangat mengerjakan tugas hari ini!</p>

            <div class="grid grid-cols-3 gap-6 mt-10">
                <div class="bg-white p-6 rounded-3xl shadow">
                    <p class="text-gray-500">Total Tugas</p>
                    <p class="text-5xl font-bold mt-2"><?= $total ?></p>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow">
                    <p class="text-gray-500">Belum Selesai</p>
                    <p class="text-5xl font-bold text-orange-500 mt-2"><?= $belum ?></p>
                </div>
                <div class="bg-white p-6 rounded-3xl shadow">
                    <p class="text-gray-500">Selesai</p>
                    <p class="text-5xl font-bold text-green-500 mt-2"><?= $selesai ?></p>
                </div>
            </div>

        </div>
    </div>
</body>
</html>