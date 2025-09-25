<?php
session_start();
include 'admin/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kode_input = $_POST['kode'];

    // cek apakah kode ada di tabel guru
    $query = "SELECT * FROM guru WHERE kode_guru = '$kode_input' LIMIT 1";
    $result = mysqli_query($conn, $query);

    if (mysqli_num_rows($result) > 0) {
        // kalau cocok, simpan info guru ke session
        $guru = mysqli_fetch_assoc($result);
        $_SESSION['akses'] = true;
        $_SESSION['id_guru'] = $guru['id_guru'];
        $_SESSION['nama_guru'] = $guru['nama_guru'];

        header("Location: menu.php");
        exit;
    } else {
        $error = "Kode tidak valid!";
    }
}
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Masukkan Kode</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="flex h-screen justify-center items-center bg-gray-100">
    <div class="bg-white shadow-lg rounded-lg p-8 w-96">
        <h1 class="text-xl font-bold mb-4 text-center">Masukkan Kode Akses</h1>
        <?php if (!empty($error)): ?>
            <div class="bg-red-100 text-red-700 p-2 rounded mb-4">
                <?= $error ?>
            </div>
        <?php endif; ?>
        <form method="POST">
            <input type="text" name="kode" maxlength="20" class="w-full border p-2 rounded mb-4" placeholder="Kode Guru" required>
            <button type="submit" class="w-full bg-blue-600 text-white p-2 rounded hover:bg-blue-700">Masuk</button>
        </form>
    </div>
</body>
</html>
