<?php
session_start();
//if (isset($_SESSION['user_id'])) {
//    header("Location: dashboard.php");
//    exit;
//}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>StudyFlow - Login</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        .login-bg {
            background-image: linear-gradient(rgba(0,0,0,0.55), rgba(0,0,0,0.55)), 
                             url('assets/images/background.jpg');
            background-size: cover;
            background-position: center;
        }
    </style>
</head>
<body class="login-bg min-h-screen flex items-center justify-center">
    <div class="max-w-md w-full mx-4 bg-white/95 backdrop-blur-xl rounded-3xl shadow-2xl p-10">
        <div class="text-center mb-10">
            <div class="flex justify-center mb-6">
                <div class="w-20 h-20 bg-blue-600 rounded-3xl flex items-center justify-center text-white text-5xl">📚</div>
            </div>
            <h1 class="text-4xl font-bold">StudyFlow</h1>
            <p class="text-gray-600 mt-3">Atur tugas kuliahmu lebih terorganisir dan tepat waktu.</p>
        </div>

        <form action="proses_login.php" method="POST">
            <div class="space-y-6">
                <div>
                    <label class="block text-sm font-medium mb-2">Email atau NIM</label>
                    <input type="text" name="username" required class="w-full px-6 py-5 border border-gray-300 rounded-3xl focus:outline-none focus:border-blue-500">
                </div>
                <div>
                    <label class="block text-sm font-medium mb-2">Password</label>
                    <input type="password" name="password" required class="w-full px-6 py-5 border border-gray-300 rounded-3xl focus:outline-none focus:border-blue-500">
                </div>

                <button type="submit" class="w-full bg-blue-600 hover:bg-blue-700 text-white py-5 rounded-3xl font-semibold text-lg">
                    Login
                </button>
            </div>
        </form>
    </div>
</body>
</html>