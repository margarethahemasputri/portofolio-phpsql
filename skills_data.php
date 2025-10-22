<?php
header('Content-Type: application/json');

// Koneksi ke database
include 'db.php';

// Ambil data dari tabel skills_data (kolom skill & persen)
$sql = "SELECT skill, persen FROM skills_data ORDER BY persen DESC";
$result = $koneksi->query($sql);

$skill = [];
$persen = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $skill[] = $row['skill'];
        $persen[] = $row['persen'];
    }
}

// Kirim data JSON ke Chart.js
echo json_encode([
    "skill" => $skill,
    "persen" => $persen
]);

$koneksi->close();
?>
