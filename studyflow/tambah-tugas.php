<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama = $_SESSION['nama'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyFlow - Tambah Tugas</title>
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
            <a href="daftar-tugas.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-xl">
                <i class="fa-solid fa-list-check w-5"></i> Daftar Tugas
            </a>
            <a href="tambah-tugas.php" class="flex items-center gap-3 px-4 py-3 bg-blue-600 text-white rounded-xl">
                <i class="fa-solid fa-plus w-5"></i> Tambah Tugas
            </a>
            <a href="kalender.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-xl">
                <i class="fa-solid fa-calendar w-5"></i> Kalender
            </a>
            <a href="mata-kuliah.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-xl">
                <i class="fa-solid fa-book w-5"></i> Mata Kuliah
            </a>
            <a href="prioritas.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-xl">
                <i class="fa-solid fa-flag w-5"></i> Prioritas
            </a>
            <a href="profil.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-xl">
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
    <div class="flex-1 flex flex-col">
        <header class="bg-white border-b px-8 py-5 flex items-center justify-between">
            <h2 class="text-2xl font-semibold">Tambah Tugas Baru</h2>
            <div class="flex items-center gap-3">
                <span class="text-gray-600"><?= htmlspecialchars($nama) ?></span>
            </div>
        </header>

        <div class="flex-1 overflow-auto p-8">
            <div class="max-w-2xl mx-auto bg-white rounded-3xl shadow-sm p-10">
                <form action="proses_tambah_tugas.php" method="POST" class="space-y-8">
                    
                    <div>
                        <label class="block text-sm font-medium mb-2">Judul Tugas</label>
                        <input type="text" name="judul" required
                               class="w-full px-6 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-blue-500"
                               placeholder="Contoh: Membuat Wireframe Aplikasi">
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2">Mata Kuliah</label>
                            <select name="mata_kuliah" required
                                    class="w-full px-6 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-blue-500">
                                <option value="">Pilih Mata Kuliah</option>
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
                            <input type="date" name="deadline" required
                                   class="w-full px-6 py-4 border border-gray-300 rounded-2xl focus:outline-none focus:border-blue-500">
                        </div>
                    </div>

                    <div class="grid grid-cols-2 gap-6">
                        <div>
                            <label class="block text-sm font-medium mb-2">Prioritas</label>
                            <select name="prioritas" class="w-full px-6 py-4 border border-gray-300 rounded-2xl">
                                <option value="Tinggi">Tinggi</option>
                                <option value="Sedang" selected>Sedang</option>
                                <option value="Rendah">Rendah</option>
                            </select>
                        </div>
                        <div>
                            <label class="block text-sm font-medium mb-2">Status</label>
                            <select name="status" class="w-full px-6 py-4 border border-gray-300 rounded-2xl">
                                <option value="Belum Dikerjakan" selected>Belum Dikerjakan</option>
                                <option value="Sedang Dikerjakan">Sedang Dikerjakan</option>
                                <option value="Selesai">Selesai</option>
                            </select>
                        </div>
                    </div>

                    <div>
                        <label class="block text-sm font-medium mb-2">Deskripsi (Opsional)</label>
                        <textarea name="deskripsi" rows="4"
                                  class="w-full px-6 py-4 border border-gray-300 rounded-3xl focus:outline-none focus:border-blue-500"
                                  placeholder="Tulis deskripsi tugas..."></textarea>
                    </div>

                    <div class="flex gap-4 pt-6">
                        <a href="daftar-tugas.php" 
                           class="flex-1 py-4 text-center border border-gray-300 rounded-2xl font-medium hover:bg-gray-50">
                            Batal
                        </a>
                        <button type="submit" 
                                class="flex-1 py-4 bg-blue-600 text-white rounded-2xl font-medium hover:bg-blue-700">
                            Simpan Tugas
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</body>
</html>