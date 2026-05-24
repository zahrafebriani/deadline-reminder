<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyFlow - Mata Kuliah</title>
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
            <a href="kalender.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-xl">
                <i class="fa-solid fa-calendar w-5"></i> Kalender
            </a>
            <a href="mata-kuliah.php" class="flex items-center gap-3 px-4 py-3 bg-blue-600 text-white rounded-xl">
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
            <h2 class="text-2xl font-semibold">Mata Kuliah</h2>
        </header>

        <div class="flex-1 overflow-auto p-8">
            <div class="grid grid-cols-3 gap-6" id="matkul-grid">
                <!-- Data akan di-load oleh PHP -->
                <?php
                $matkul_query = mysqli_query($conn, "
                    SELECT mata_kuliah, COUNT(*) as jumlah 
                    FROM tugas 
                    WHERE user_id = $user_id 
                    GROUP BY mata_kuliah
                ");

                $matkul_data = [];
                while ($row = mysqli_fetch_assoc($matkul_query)) {
                    $matkul_data[$row['mata_kuliah']] = $row['jumlah'];
                }

                $all_matkul = [
                    "UI/UX Design", "Basis Data", "Pemrograman Web",
                    "Analisis dan Perancangan SI", "Bahasa Indonesia",
                    "Manajemen Proses Bisnis", "Kecerdasan Buatan", 
                    "Arsitektur Enterprise"
                ];

                foreach ($all_matkul as $matkul):
                    $jumlah = $matkul_data[$matkul] ?? 0;
                ?>
                <div onclick="showTasks('<?= addslashes($matkul) ?>')" 
                     class="bg-white rounded-3xl p-8 shadow-sm hover:shadow-lg transition cursor-pointer">
                    <div class="w-16 h-16 bg-gradient-to-br from-blue-100 to-indigo-100 rounded-2xl flex items-center justify-center text-4xl mb-6">
                        <?= getMatkulIcon($matkul) ?>
                    </div>
                    <h3 class="font-semibold text-xl"><?= htmlspecialchars($matkul) ?></h3>
                    <p class="text-gray-500 mt-1"><?= $jumlah ?> tugas</p>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>

    <!-- Modal Tugas per Mata Kuliah -->
    <div id="taskModal" class="hidden fixed inset-0 bg-black/50 flex items-center justify-center z-50">
        <div class="bg-white rounded-3xl w-full max-w-2xl mx-4 max-h-[90vh] overflow-hidden">
            <div class="p-6 border-b flex justify-between items-center">
                <h3 id="modalTitle" class="text-2xl font-semibold"></h3>
                <button onclick="closeModal()" class="text-3xl text-gray-400 hover:text-gray-600">×</button>
            </div>
            <div class="p-6 overflow-auto max-h-[70vh]" id="modalContent">
                <!-- Tugas akan dimuat di sini -->
            </div>
        </div>
    </div>

    <script>
        function showTasks(matkul) {
            document.getElementById('modalTitle').textContent = matkul;
            document.getElementById('taskModal').classList.remove('hidden');

            fetch(`get_tasks_by_matkul.php?matkul=${encodeURIComponent(matkul)}`)
                .then(r => r.text())
                .then(html => {
                    document.getElementById('modalContent').innerHTML = html;
                });
        }

        function closeModal() {
            document.getElementById('taskModal').classList.add('hidden');
        }
    </script>
</body>
</html>

<?php
function getMatkulIcon($matkul) {
    $icons = [
        "UI/UX Design" => "📱",
        "Basis Data" => "💾",
        "Pemrograman Web" => "💻",
        "Analisis dan Perancangan SI" => "📊",
        "Bahasa Indonesia" => "🇮🇩",
        "Manajemen Proses Bisnis" => "🔄",
        "Kecerdasan Buatan" => "🧠",
        "Arsitektur Enterprise" => "🏢"
    ];
    return $icons[$matkul] ?? "📚";
}
?>