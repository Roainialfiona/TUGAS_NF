<?php
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nama = $_POST['nama'];
    $email = $_POST['email'];
    $nilai = $_POST['nilai'];

    echo "<h2>Hasil Evaluasi</h2>";
    echo "Nama: $nama<br>";
    echo "Email: $email<br>";
    echo "Nilai Ujian: $nilai<br>";

    // Struktur kendali
    if ($nilai > 70) {
        echo "<strong>Status: Lulus ✅</strong>";
    } else {
        echo "<strong>Status: Remedial ❌</strong>";
    }
}
?>