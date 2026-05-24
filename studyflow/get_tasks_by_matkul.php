<?php
include 'koneksi.php';
session_start();

$matkul = mysqli_real_escape_string($conn, $_GET['matkul'] ?? '');
$user_id = $_SESSION['user_id'];

$query = mysqli_query($conn, "SELECT * FROM tugas 
                              WHERE user_id = $user_id 
                              AND mata_kuliah = '$matkul' 
                              ORDER BY deadline ASC");

if (mysqli_num_rows($query) == 0) {
    echo "<p class='text-gray-500 text-center py-10'>Belum ada tugas untuk mata kuliah ini.</p>";
    exit;
}
?>

<div class="space-y-4">
    <?php while($row = mysqli_fetch_assoc($query)): ?>
    <div class="border rounded-2xl p-5 flex justify-between items-center">
        <div>
            <p class="font-medium"><?= htmlspecialchars($row['judul']) ?></p>
            <p class="text-sm text-gray-500"><?= date('d M Y', strtotime($row['deadline'])) ?></p>
        </div>
        <div class="text-right">
            <span class="px-4 py-1 text-sm rounded-3xl 
                <?= $row['status'] == 'Selesai' ? 'bg-green-100 text-green-600' : 
                   ($row['status'] == 'Sedang Dikerjakan' ? 'bg-yellow-100 text-yellow-600' : 'bg-red-100 text-red-600') ?>">
                <?= $row['status'] ?>
            </span>
        </div>
    </div>
    <?php endwhile; ?>
</div>