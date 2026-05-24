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
    <title>StudyFlow - Prioritas</title>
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
            <a href="mata-kuliah.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-xl">
                <i class="fa-solid fa-book w-5"></i> Mata Kuliah
            </a>
            <a href="prioritas.php" class="flex items-center gap-3 px-4 py-3 bg-blue-600 text-white rounded-xl">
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
        <header class="bg-white border-b px-8 py-5">
            <h2 class="text-2xl font-semibold">Prioritas</h2>
        </header>

        <div class="flex-1 overflow-auto p-8">
            <div class="grid grid-cols-3 gap-6">

                <!-- Prioritas Tinggi -->
                <div class="bg-white rounded-3xl p-8 border border-red-100">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 bg-red-100 rounded-2xl flex items-center justify-center text-3xl">🔴</div>
                        <div>
                            <h3 class="font-bold text-2xl text-red-600">Tinggi</h3>
                            <p class="text-sm text-gray-500">Harus diselesaikan secepat mungkin</p>
                        </div>
                    </div>
                    <div class="space-y-3" id="prioritas-tinggi">
                        <!-- Di-load oleh PHP -->
                    </div>
                </div>

                <!-- Prioritas Sedang -->
                <div class="bg-white rounded-3xl p-8 border border-yellow-100">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 bg-yellow-100 rounded-2xl flex items-center justify-center text-3xl">🟡</div>
                        <div>
                            <h3 class="font-bold text-2xl text-yellow-600">Sedang</h3>
                            <p class="text-sm text-gray-500">Dikerjakan sesuai jadwal</p>
                        </div>
                    </div>
                    <div class="space-y-3" id="prioritas-sedang">
                        <!-- Di-load oleh PHP -->
                    </div>
                </div>

                <!-- Prioritas Rendah -->
                <div class="bg-white rounded-3xl p-8 border border-green-100">
                    <div class="flex items-center gap-4 mb-6">
                        <div class="w-12 h-12 bg-green-100 rounded-2xl flex items-center justify-center text-3xl">🟢</div>
                        <div>
                            <h3 class="font-bold text-2xl text-green-600">Rendah</h3>
                            <p class="text-sm text-gray-500">Dikerjakan jika ada waktu luang</p>
                        </div>
                    </div>
                    <div class="space-y-3" id="prioritas-rendah">
                        <!-- Di-load oleh PHP -->
                    </div>
                </div>

            </div>
        </div>
    </div>

    <script>
        // Optional: close modal if any
    </script>
</body>

<?php
// Ambil tugas berdasarkan prioritas
$prioritas = ['Tinggi', 'Sedang', 'Rendah'];

foreach ($prioritas as $p) {
    $result = mysqli_query($conn, "SELECT * FROM tugas 
                                   WHERE user_id = $user_id 
                                   AND prioritas = '$p' 
                                   ORDER BY deadline ASC");
    
    echo "<script>document.getElementById('prioritas-" . strtolower($p) . "').innerHTML = `";
    
    if (mysqli_num_rows($result) > 0) {
        while ($row = mysqli_fetch_assoc($result)) {
            $status_color = $row['status'] == 'Selesai' ? 'green' : ($row['status'] == 'Sedang Dikerjakan' ? 'yellow' : 'red');
            echo "
            <div class='bg-gray-50 p-4 rounded-2xl'>
                <p class='font-medium'>" . htmlspecialchars($row['judul']) . "</p>
                <p class='text-sm text-gray-500'>" . htmlspecialchars($row['mata_kuliah']) . " • " . date('d M', strtotime($row['deadline'])) . "</p>
                <span class='text-xs px-3 py-1 rounded-full bg-{$status_color}-100 text-{$status_color}-600 mt-2 inline-block'>
                    " . $row['status'] . "
                </span>
            </div>";
        }
    } else {
        echo "<p class='text-gray-400 text-center py-6'>Tidak ada tugas dengan prioritas $p</p>";
    }
    
    echo "`;</script>";
}
?>

</html>