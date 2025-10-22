<?php
header('Content-Type: application/json');
include 'db.php';

$sql = "SELECT * FROM portofolio_data ORDER BY id ASC";
$result = $koneksi->query($sql);

$portofolio = [];

if ($result && $result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $portofolio[] = $row;
    }
}

echo json_encode($portofolio);
$koneksi->close();
?>
