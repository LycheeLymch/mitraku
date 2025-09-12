<?php
include '../config/config.php';
include '../auth/auth.php';

if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../views/client.php");
    exit;
}

$id = (int) $_GET['id'];

// Ambil logo lama
$stmt = $conn->prepare("SELECT logo FROM client WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$data = $result->fetch_assoc();
$stmt->close();

if ($data) {
    $filePath = "../uploads/client/" . $data['logo'];
    if (file_exists($filePath)) {
        unlink($filePath);
    }

    $stmt = $conn->prepare("DELETE FROM client WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $stmt->close();
}

header("Location: ../views/client.php");
exit;
