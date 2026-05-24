<?php
session_start();
include 'koneksi.php';

if (!isset($_SESSION['user_id'])) {
    header("Location: index.php");
    exit;
}

$user_id = $_SESSION['user_id'];

// Ambil data user terbaru
$query = mysqli_query($conn, "SELECT * FROM users WHERE id = $user_id");
$user = mysqli_fetch_assoc($query);

// Proses Upload Foto
if (isset($_POST['upload_foto'])) {
    if (isset($_FILES['foto']) && $_FILES['foto']['error'] == 0) {
        $target_dir = "assets/foto_profil/";
        if (!is_dir($target_dir)) {
            mkdir($target_dir, 0777, true);
        }

        $file_ext = strtolower(pathinfo($_FILES['foto']['name'], PATHINFO_EXTENSION));
        $new_name = "user_" . $user_id . "_" . time() . "." . $file_ext;
        $target_file = $target_dir . $new_name;

        $allowed = ['jpg', 'jpeg', 'png'];
        if (in_array($file_ext, $allowed)) {
            if (move_uploaded_file($_FILES['foto']['tmp_name'], $target_file)) {
                // Hapus foto lama jika ada
                if (!empty($user['foto_profil']) && file_exists($user['foto_profil'])) {
                    unlink($user['foto_profil']);
                }
                
                mysqli_query($conn, "UPDATE users SET foto_profil = '$target_file' WHERE id = $user_id");
                echo "<script>alert('✅ Foto profil berhasil disimpan!'); window.location='profil.php';</script>";
            }
        } else {
            echo "<script>alert('Hanya boleh file JPG, JPEG, atau PNG!');</script>";
        }
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyFlow - Profil</title>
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
            <a href="prioritas.php" class="flex items-center gap-3 px-4 py-3 text-gray-700 hover:bg-gray-100 rounded-xl">
                <i class="fa-solid fa-flag w-5"></i> Prioritas
            </a>
            <a href="profil.php" class="flex items-center gap-3 px-4 py-3 bg-blue-600 text-white rounded-xl">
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
            <h2 class="text-2xl font-semibold">Profil</h2>
        </header>

        <div class="flex-1 overflow-auto p-8">
            <div class="max-w-lg mx-auto bg-white rounded-3xl shadow-sm p-10 text-center">
                <form method="POST" enctype="multipart/form-data">
                    <div class="relative inline-block mb-8">
                        <img id="preview" 
                             src="<?= !empty($user['foto_profil']) ? $user['foto_profil'] : 'https://i.pravatar.cc/150?img=68' ?>" 
                             class="w-44 h-44 rounded-3xl object-cover border-4 border-white shadow-xl">
                        <label for="foto" class="absolute bottom-3 right-3 bg-blue-600 text-white p-3 rounded-2xl cursor-pointer hover:bg-blue-700 shadow">
                            <i class="fa-solid fa-camera"></i>
                        </label>
                        <input type="file" name="foto" id="foto" accept="image/*" class="hidden" onchange="previewImage(event)">
                    </div>

                    <button type="submit" name="upload_foto" 
                            class="w-full bg-blue-600 hover:bg-blue-700 text-white py-4 rounded-2xl font-medium text-lg">
                        Upload & Simpan Foto Profil
                    </button>
                </form>

                <div class="mt-12 space-y-6 text-left">
                    <div>
                        <p class="text-gray-500">Nama Lengkap</p>
                        <p class="text-xl font-semibold"><?= htmlspecialchars($user['nama']) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500">NIM</p>
                        <p class="text-xl font-semibold"><?= htmlspecialchars($user['nim']) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500">Email</p>
                        <p class="text-xl font-semibold"><?= htmlspecialchars($user['email']) ?></p>
                    </div>
                    <div>
                        <p class="text-gray-500">Semester</p>
                        <p class="text-xl font-semibold"><?= $user['semester'] ?></p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        function previewImage(event) {
            const reader = new FileReader();
            reader.onload = function() {
                document.getElementById('preview').src = reader.result;
            }
            reader.readAsDataURL(event.target.files[0]);
        }
    </script>
</body>
</html>