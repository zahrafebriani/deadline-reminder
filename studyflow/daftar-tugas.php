<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
$nama = $_SESSION['nama'];

// Ambil semua tugas
$query = mysqli_query($conn, "SELECT * FROM tugas WHERE user_id = $user_id ORDER BY deadline ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyFlow - Daftar Tugas</title>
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
            <!-- Menu Tambah Tugas dihilangkan di sidebar saat di halaman Daftar Tugas -->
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
            <h2 class="text-2xl font-semibold">Daftar Tugas</h2>
            <a href="tambah-tugas.php" 
               class="bg-blue-600 text-white px-6 py-3 rounded-2xl flex items-center gap-2 hover:bg-blue-700 transition">
                <i class="fa-solid fa-plus"></i> Tambah Tugas
            </a>
        </header>

        <div class="flex-1 overflow-auto p-8">
            <div class="bg-white rounded-3xl shadow-sm overflow-hidden">
                <table class="w-full">
                    <thead class="bg-gray-50">
                        <tr>
                            <th class="py-6 px-8 text-left">Tugas</th>
                            <th class="py-6 px-8 text-left">Mata Kuliah</th>
                            <th class="py-6 px-8 text-left">Deadline</th>
                            <th class="py-6 px-8 text-left">Status</th>
                            <th class="py-6 px-8 text-left">Prioritas</th>
                            <th class="py-6 px-8 text-center">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y">
                        <?php if (mysqli_num_rows($query) > 0): ?>
                            <?php while($row = mysqli_fetch_assoc($query)): ?>
                            <tr class="hover:bg-gray-50">
                                <td class="py-6 px-8 font-medium"><?= htmlspecialchars($row['judul']) ?></td>
                                <td class="py-6 px-8 text-gray-600"><?= htmlspecialchars($row['mata_kuliah']) ?></td>
                                <td class="py-6 px-8"><?= date('d M Y', strtotime($row['deadline'])) ?></td>
                                <td class="py-6 px-8">
                                    <span class="px-4 py-1 text-sm rounded-3xl 
                                        <?= $row['status'] == 'Selesai' ? 'bg-green-100 text-green-600' : 
                                           ($row['status'] == 'Sedang Dikerjakan' ? 'bg-yellow-100 text-yellow-600' : 'bg-red-100 text-red-600') ?>">
                                        <?= $row['status'] ?>
                                    </span>
                                </td>
                                <td class="py-6 px-8">
                                    <span class="<?= $row['prioritas'] == 'Tinggi' ? 'text-red-500' : ($row['prioritas'] == 'Sedang' ? 'text-yellow-500' : 'text-gray-500') ?> font-medium">
                                        <?= $row['prioritas'] ?>
                                    </span>
                                </td>
                                <td class="py-6 px-8 text-center">
                                    <a href="edit-tugas.php?id=<?= $row['id'] ?>" class="text-blue-600 hover:text-blue-700 mx-2">
                                        <i class="fa-solid fa-pen"></i>
                                    </a>
                                    <a href="proses_hapus_tugas.php?id=<?= $row['id'] ?>" 
                                       onclick="return confirm('Yakin ingin menghapus tugas ini?')" 
                                       class="text-red-600 hover:text-red-700 mx-2">
                                        <i class="fa-solid fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                            <?php endwhile; ?>
                        <?php else: ?>
                            <tr>
                                <td colspan="6" class="py-20 text-center text-gray-500">
                                    Belum ada tugas. Klik tombol "Tambah Tugas" untuk menambahkan.
                                </td>
                            </tr>
                        <?php endif; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</body>
</html>