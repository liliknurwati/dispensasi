<?php
session_start();
if (!isset($_SESSION['akses'])) {
    header("Location: kode.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Menu Dispensasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex h-screen justify-center items-center bg-gray-100">
    <div class="bg-white shadow-lg rounded-lg p-8 w-96">
        <h1 class="text-xl font-bold mb-4 text-center">Pilih Halaman</h1>
        <div class="flex flex-col gap-4">
            <a href="realtime.php" class="bg-green-600 text-white p-3 rounded text-center hover:bg-green-700">Realtime Dispensasi Hari Ini</a>
            <a href="semua.php" class="bg-blue-600 text-white p-3 rounded text-center hover:bg-blue-700">Semua Data Dispensasi</a>
            <a href="logout.php" class="bg-red-600 text-white p-3 rounded text-center hover:bg-red-700">Logout</a>
        </div>
    </div>
</body>
</html>
