<?php
header('Content-Type: application/json');

// Include koneksi
include 'datasheet.php';

// Query ambil data dari tabel total_skill
$sql = "SELECT skill, persen FROM total_skill ORDER BY skill ASC";
$result = $koneksi->query($sql);

$skill = [];
$persen = [];

if ($result->num_rows > 0) {
    while ($row = $result->fetch_assoc()) {
        $skill[] = $row['skill'];
        $persen[] = $row['persen'];
    }
}

// Kirim data dalam format JSON
echo json_encode([
    "skill" => $skill,
    "persen" => $persen
]);

$koneksi->close();
?>
