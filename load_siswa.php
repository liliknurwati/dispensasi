<?php
include 'config.php';

if (isset($_GET['kelas'])) {
    $id_kelas = intval($_GET['kelas']); // lebih aman pakai intval
    $result = mysqli_query($conn, "SELECT * FROM siswa WHERE id_kelas='$id_kelas' ORDER BY nama_siswa ASC");

    while ($row = mysqli_fetch_assoc($result)) {
        echo '<label class="flex items-center space-x-2">
                <input type="checkbox" name="siswa[]" value="'.$row['nama_siswa'].'" class="accent-indigo-600">
                <span>'.$row['nama_siswa'].'</span>
              </label>';
    }
}
?>
