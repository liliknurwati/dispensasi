<?php
session_start();
if (!isset($_SESSION['akses'])) {
    header("Location: kode.php");
    exit;
}
include 'admin/config.php';

$tanggal_hari_ini = date("Y-m-d");

$query = "SELECT d.*, j.nama_jenis AS jenis_dispensasi, s.nama_siswa, k.nama_kelas AS kelas
          FROM dispensasi d
          JOIN jenis_dispensasi j ON d.id_jenis = j.id_jenis
          JOIN siswa s ON d.id_siswa = s.id_siswa
          JOIN kelas k ON s.id_kelas = k.id_kelas
          WHERE d.tanggal = '$tanggal_hari_ini'
          ORDER BY d.tanggal DESC";
$result = mysqli_query($conn, $query);
?>

<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <title>Realtime Dispensasi</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="p-6 bg-gray-100">
    <h1 class="text-2xl font-bold mb-4">Data Dispensasi Hari Ini (<?= $tanggal_hari_ini ?>)</h1>
    <table class="w-full border bg-white shadow-lg rounded-lg">
        <thead class="bg-gray-200">
            <tr>
                <th class="px-3 py-2">No</th>
                <th class="px-3 py-2">Jenis</th>
                <th class="px-3 py-2">Kelas</th>
                <th class="px-3 py-2">Nama Siswa</th>
                <th class="px-3 py-2">Tanggal</th>
                <th class="px-3 py-2">Keterangan</th>
            </tr>
        </thead>
        <tbody>
            <?php $no=1; while($row=mysqli_fetch_assoc($result)): ?>
                <tr class="border-b">
                    <td class="px-3 py-2 text-center"><?= $no++ ?></td>
                    <td class="px-3 py-2"><?= $row['jenis_dispensasi'] ?></td>
                    <td class="px-3 py-2"><?= $row['kelas'] ?></td>
                    <td class="px-3 py-2"><?= $row['nama_siswa'] ?></td>
                    <td class="px-3 py-2"><?= $row['tanggal'] ?></td>
                    <td class="px-3 py-2"><?= $row['keterangan'] ?></td>
                </tr>
            <?php endwhile; ?>
        </tbody>
    </table>
</body>
</html>
