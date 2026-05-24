<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil bulan & tahun
$month = isset($_GET['month']) ? (int)$_GET['month'] : date('n');
$year  = isset($_GET['year']) ? (int)$_GET['year'] : date('Y');

if ($month < 1) { $month = 12; $year--; }
if ($month > 12) { $month = 1; $year++; }

// Ambil semua tugas di bulan tersebut
$query = mysqli_query($conn, "SELECT * FROM tugas 
                              WHERE user_id = $user_id 
                              AND MONTH(deadline) = $month 
                              AND YEAR(deadline) = $year 
                              ORDER BY deadline ASC");
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyFlow - Kalender</title>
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
            <a href="kalender.php" class="flex items-center gap-3 px-4 py-3 bg-blue-600 text-white rounded-xl">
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
        <header class="bg-white border-b px-8 py-5">
            <h2 class="text-2xl font-semibold">Kalender</h2>
        </header>

        <div class="flex-1 p-8 overflow-auto">
            <div class="grid grid-cols-12 gap-6">
                
                <!-- Kalender -->
                <div class="col-span-7 bg-white rounded-3xl p-8 shadow-sm">
                    <div class="flex justify-between items-center mb-8">
                        <a href="kalender.php?month=<?= $month-1 ?>&year=<?= $month==1 ? $year-1 : $year ?>" 
                           class="px-6 py-3 hover:bg-gray-100 rounded-2xl text-2xl">←</a>
                        <h3 class="text-3xl font-semibold"><?= date('F Y', strtotime("$year-$month-01")) ?></h3>
                        <a href="kalender.php?month=<?= $month+1 ?>&year=<?= $month==12 ? $year+1 : $year ?>" 
                           class="px-6 py-3 hover:bg-gray-100 rounded-2xl text-2xl">→</a>
                    </div>

                    <div class="grid grid-cols-7 gap-3 text-center">
                        <?php
                        $firstDay = date('w', strtotime("$year-$month-01"));
                        $daysInMonth = date('t', strtotime("$year-$month-01"));

                        $hari = ['Min','Sen','Sel','Rab','Kam','Jum','Sab'];
                        foreach ($hari as $h) echo "<div class='font-medium text-gray-500 py-2'>$h</div>";

                        for ($i = 0; $i < $firstDay; $i++) echo "<div class='h-24'></div>";

                        for ($day = 1; $day <= $daysInMonth; $day++) {
                            $highlight = 'hover:bg-gray-100';
                            if ($day == date('j') && $month == date('n') && $year == date('Y')) {
                                $highlight = 'bg-blue-100 border-2 border-blue-500';
                            }
                            echo "<div class='h-24 border rounded-2xl flex flex-col items-center justify-center $highlight p-1 text-sm relative'>";
                            echo $day;
                            echo "</div>";
                        }
                        ?>
                    </div>
                </div>

                <!-- Tugas Bulan Ini -->
                <div class="col-span-5">
                    <div class="bg-white rounded-3xl p-8 shadow-sm">
                        <h3 class="font-semibold text-lg mb-4">Tugas Bulan Ini</h3>
                        <div class="space-y-4 max-h-[600px] overflow-auto">
                            <?php 
                            mysqli_data_seek($query, 0); // Reset pointer
                            if(mysqli_num_rows($query) > 0): 
                                while($row = mysqli_fetch_assoc($query)): 
                            ?>
                            <div class="flex items-center gap-4 bg-gray-50 p-4 rounded-2xl">
                                <div class="w-2 h-2 rounded-full <?= $row['prioritas']=='Tinggi' ? 'bg-red-500' : 'bg-yellow-500' ?>"></div>
                                <div class="flex-1">
                                    <p class="font-medium"><?= htmlspecialchars($row['judul']) ?></p>
                                    <p class="text-sm text-gray-500"><?= htmlspecialchars($row['mata_kuliah']) ?></p>
                                </div>
                                <div class="text-right">
                                    <p class="text-sm"><?= date('d M', strtotime($row['deadline'])) ?></p>
                                    <span class="text-xs px-3 py-1 rounded-full 
                                        <?= $row['status'] == 'Selesai' ? 'bg-green-100 text-green-600' : 'bg-yellow-100 text-yellow-600' ?>">
                                        <?= $row['status'] ?>
                                    </span>
                                </div>
                            </div>
                            <?php endwhile; else: ?>
                                <p class="text-gray-500 text-center py-10">Tidak ada tugas di bulan ini</p>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>