<?php
include 'config.php';

// Proses simpan data
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $jenis = $_POST['jenis_dispensasi']; // id_jenis
    $siswa = $_POST['siswa'];            // array id_siswa
    $tanggal = $_POST['tanggal'];
    $guru = $_POST['guru'];             // id_guru
    $jam_mulai = $_POST['jam_mulai'];
    $sampai_jam = $_POST['sampai_jam'];
    $keterangan = $_POST['keterangan'];

    if (!empty($siswa)) {
        foreach ($siswa as $id_siswa) {
            $sql = "INSERT INTO dispensasi 
                        (id_siswa, id_jenis, id_guru, tanggal, jam_mulai, sampai_jam, keterangan) 
                    VALUES 
                        ('$id_siswa', '$jenis', '$guru', '$tanggal', '$jam_mulai', '$sampai_jam', '$keterangan')";

            mysqli_query($conn, $sql);
        }
        echo "Data berhasil disimpan.";
    } else {
        echo "Tidak ada siswa yang dipilih.";
    }
}


// Ambil data untuk tabel
$result = mysqli_query($conn, "SELECT * FROM dispensasi ORDER BY tanggal DESC, jam_mulai ASC");
$result2 = mysqli_query($conn,"SELECT d.*, j.nama_jenis AS jenis_dispensasi, s.nama_siswa, k.nama_kelas AS kelas FROM dispensasi d JOIN jenis_dispensasi j ON d.id_jenis = j.id_jenis JOIN siswa s ON d.id_siswa = s.id_siswa JOIN kelas k ON s.id_kelas = k.id_kelas ORDER BY d.tanggal DESC;
");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Aplikasi Dispensasi Siswa</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        // Ambil daftar siswa berdasarkan kelas
        function loadSiswa() {
            var kelas = document.getElementById("kelasSelect").value;
            var xhr = new XMLHttpRequest();
            xhr.open("GET", "load_siswa.php?kelas=" + kelas, true);
            xhr.onload = function () {
                if (xhr.status === 200) {
                    document.getElementById("siswaCheckbox").innerHTML = xhr.responseText;
                }
            };
            xhr.send();
        }
    </script>
</head>

<body class="bg-gray-100 min-h-screen flex flex-col items-center p-6">
    <div class="w-full max-w-5xl bg-white rounded-2xl shadow-lg p-6">
        <h1 class="text-2xl font-bold text-center text-indigo-600 mb-6">Aplikasi Dispensasi Siswa</h1>

        <!-- Form Input -->
        <form method="POST" class="grid grid-cols-1 md:grid-cols-2 gap-4 mb-6">
            <div>
                <label class="block text-sm font-medium mb-1">Jenis Dispensasi</label>
                <select name="jenis_dispensasi" class="w-full border rounded-lg px-3 py-2" required>
                    <option value="">-- Pilih Jenis Dispensasi --</option>
                    <?php
                    $kelasQuery = mysqli_query($conn, "SELECT * FROM jenis_dispensasi");
                    while ($k = mysqli_fetch_assoc($kelasQuery)) {
                        echo '<option value="' . $k['id_jenis'] . '">' . $k['nama_jenis'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Kelas</label>
                <select name="kelas" id="kelasSelect" onchange="loadSiswa()" class="w-full border rounded-lg px-3 py-2"
                    required>
                    <option value="">-- Pilih Kelas --</option>
                    <?php
                    $kelasQuery = mysqli_query($conn, "SELECT * FROM kelas ORDER BY nama_kelas ASC");
                    while ($k = mysqli_fetch_assoc($kelasQuery)) {
                        echo '<option value="' . $k['id_kelas'] . '">' . $k['nama_kelas'] . '</option>';
                    }
                    ?>
                </select>
            </div>

            <div>
                <label class="block text-sm font-medium mb-1">Tanggal</label>
                <input type="date" name="tanggal" class="w-full border rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Guru Piket</label>
                <select name="guru" class="w-full border rounded-lg px-3 py-2" required>
                    <option value="">-- Pilih Guru Piket --</option>
                    <?php
                    $guruQuery = mysqli_query($conn, "SELECT * FROM guru");
                    while ($k = mysqli_fetch_assoc($guruQuery)) {
                        echo '<option value="' . $k['id_guru'] . '">' . $k['nama_guru'] . '</option>';
                    }
                    ?>
                </select>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Jam Mulai</label>
                <input type="number" name="jam_mulai" class="w-full border rounded-lg px-3 py-2" required>
            </div>
            <div>
                <label class="block text-sm font-medium mb-1">Sampai Jam</label>
                <input type="number" name="sampai_jam" class="w-full border rounded-lg px-3 py-2" required>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Pilih Siswa</label>
                <div id="siswaCheckbox" class="grid grid-cols-2 gap-2 border rounded-lg p-3 bg-gray-50">
                    <p class="text-gray-500 text-sm">Pilih kelas terlebih dahulu</p>
                </div>
            </div>
            <div class="md:col-span-2">
                <label class="block text-sm font-medium mb-1">Keterangan</label>
                <textarea name="keterangan" rows="3" class="w-full border rounded-lg px-3 py-2"></textarea>
            </div>
            <div class="md:col-span-2 text-center">
                <button type="submit"
                    class="bg-indigo-600 text-white px-6 py-2 rounded-lg hover:bg-indigo-700">Simpan</button>
            </div>
        </form>

        <!-- Tabel Data -->
        <h2 class="text-xl font-semibold text-indigo-600 mb-3">Data Dispensasi</h2>
        <div class="overflow-x-auto">
            <table class="min-w-full border border-gray-300 rounded-lg overflow-hidden">
                <thead class="bg-indigo-600 text-white">
                    <tr>
                        <th class="px-3 py-2">No</th>
                        <th class="px-3 py-2">Jenis</th>
                        <th class="px-3 py-2">Kelas</th>
                        <th class="px-3 py-2">Nama</th>
                        <th class="px-3 py-2">Tanggal</th>
                        <th class="px-3 py-2">Jam</th>
                        <th class="px-3 py-2">Keterangan</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                    $no = 1;
                    while ($row = mysqli_fetch_assoc($result2)) {
                        ?>
                        <tr class="border-b">
                            <td class="px-3 py-2 text-center"><?= $no++ ?></td>
                            <td class="px-3 py-2"><?= $row['jenis_dispensasi'] ?></td>
                            <td class="px-3 py-2"><?= $row['kelas'] ?></td>
                            <td class="px-3 py-2"><?= $row['nama_siswa'] ?></td>
                            <td class="px-3 py-2"><?= $row['tanggal'] ?></td>
                            <td class="px-3 py-2"><?= $row['jam_mulai'] ?> - <?= $row['sampai_jam'] ?></td>
                            <td class="px-3 py-2"><?= $row['keterangan'] ?></td>
                        </tr>
                    <?php } ?>
                </tbody>
            </table>
        </div>

    </div>
</body>

</html>