<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id']) || !isset($_GET['id'])) {
    header("Location: daftar-tugas.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$tugas_id = $_GET['id'];

$query = mysqli_query($conn, "SELECT * FROM tugas WHERE id = $tugas_id AND user_id = $user_id");
$tugas = mysqli_fetch_assoc($query);

if (!$tugas) {
    echo "<script>alert('Tugas tidak ditemukan!'); window.location='daftar-tugas.php';</script>";
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyFlow - Edit Tugas</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.6.0/css/all.min.css">
</head>
<body class="bg-gray-50 flex h-screen overflow-hidden">

    <!-- Sidebar -->
    <div class="w-64 bg-white border-r shadow-sm flex flex-col">
        <div class="p-6 border-b">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 bg-blue-600 rounded-xl flex items-center justify-center text-white text-2xl">📚</div>
                <h1 class="text-2xl font-bold">StudyFlow</h1>
            </div>
        </div>
        
        <nav class="flex-1 p-4 space-y-1">
            <a href="dashboard.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-xl">
                <i class="fa-solid fa-house w-5"></i> Dashboard
            </a>
            <a href="daftar-tugas.php" class="flex items-center gap-3 px-4 py-3 bg-blue-600 text-white rounded-xl">
                <i class="fa-solid fa-list-check w-5"></i> Daftar Tugas
            </a>
            <a href="tambah-tugas.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-xl">
                <i class="fa-solid fa-plus w-5"></i> Tambah Tugas
            </a>
        </nav>

        <div class="p-4 border-t">
            <a href="logout.php" class="flex items-center justify-center gap-2 py-3 text-red-600 hover:bg-red-50 rounded-xl">
                <i class="fa-solid fa-right-from-bracket"></i> Keluar
            </a>
        </div>
    </div>

    <!-- Main Content -->
    <div class="flex-1 flex flex-col">
        <header class="bg-white border-b px-8 py-5">
            <h2 class="text-2xl font-semibold">Edit Tugas</h2>
        </header>

        <div class="flex-1 overflow-auto p-8">
            <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-sm p-10">
                <form action="proses_edit_tugas.php" method="POST" class="space-y-8">
                    <input type="hidden" name="id" value="<?= $tugas['id'] ?>">

                    <div>
                        <label class="block text-sm font-medium mb-2">Judul Tugas</label>
                        <input type="text" name="judul" value="<?= htmlspecialchars($tugas['judul']) ?>" required
                               class="w-full px-6 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-blue-500">
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2">Mata Kuliah</label>
                            <select name="mata_kuliah" required class="w-full px-6 py-4 border border-gray-300 rounded-2xl">
                                <option value="<?= htmlspecialchars($tugas['mata_kuliah']) ?>" selected><?= htmlspecialchars($tugas['mata_kuliah']) ?></option>
                                <option>UI/UX Design</option>
                                <option>Basis Data</option>
                                <option>Pemrograman Web</option>
                                <option>Analisis dan Perancangan SI</option>
                                <option>Bahasa Indonesia</option>
                                <option>Manajemen Proses Bisnis</option>
                                <option>Kecerdasan Buatan</option>
                                <option>Arsitektur Enterprise</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Deadline</label>
                            <input type="date" name="deadline" value="<?= $tugas['deadline'] ?>" required
                                   class="w-full px-6 py-4 border border-gray-300 rounded-2xl">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2">Prioritas</label>
                            <select name="prioritas" class="w-full px-6 py-4 border border-gray-300 rounded-2xl">
                                <option value="Tinggi" <?= $tugas['prioritas']=='Tinggi'?'selected':'' ?>>Tinggi</option>
                                <option value="Sedang" <?= $tugas['prioritas']=='Sedang'?'selected':'' ?>>Sedang</option>
                                <option value="Rendah" <?= $tugas['prioritas']=='Rendah'?'selected':'' ?>>Rendah</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Status</label>
                            <select name="status" class="w-full px-6 py-4 border border-gray-300 rounded-2xl">
                                <option value="Belum Dikerjakan" <?= $tugas['status']=='Belum Dikerjakan'?'selected':'' ?>>Belum Dikerjakan</option>
                                <option value="Sedang Dikerjakan" <?= $tugas['status']=='Sedang Dikerjakan'?'selected':'' ?>>Sedang Dikerjakan</option>
                                <option value="Selesai" <?= $tugas['status']=='Selesai'?'selected':'' ?>>Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Deskripsi</label>
                        <textarea name="deskripsi" rows="4" class="w-full px-6 py-4 border border-gray-300 rounded-3xl"><?= htmlspecialchars($tugas['deskripsi'] ?? '') ?></textarea>
                    </div>

                    <div class="flex gap-4 pt-6">
                        <a href="daftar-tugas.php" class="flex-1 py-4 text-center border border-gray-300 rounded-2xl font-medium hover:bg-gray-50">Batal</a>
                        <button type="submit" class="flex-1 py-4 bg-blue-600 text-white rounded-2xl font-medium hover:bg-blue-700">Simpan Perubahan</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>