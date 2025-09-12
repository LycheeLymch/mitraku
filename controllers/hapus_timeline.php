<?php
include '../config/config.php';
$id = intval($_GET['id']);

// hapus logo fisik
$logos = $conn->query("SELECT logo FROM timeline_logos WHERE timeline_id=$id");
while ($logo = $logos->fetch_assoc()) {
    $filePath = "../uploads/timeline/" . $logo['logo'];
    if (file_exists($filePath)) unlink($filePath);
}

// hapus data di DB (otomatis cascade ke logos karena FK)
$conn->query("DELETE FROM timeline WHERE id=$id");

header("Location: ../views/timeline.php");
exit;
