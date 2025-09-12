<?php
include '../config/config.php';
include '../auth/auth.php';

if (isset($_GET['id'])) {
    $id = intval($_GET['id']);

    // Cari data gallery
    $stmt = $conn->prepare("SELECT gambar FROM gallery WHERE id=?");
    $stmt->bind_param("i", $id);
    $stmt->execute();
    $result = $stmt->get_result()->fetch_assoc();
    $stmt->close();

    if ($result) {
        $filePath = "../uploads/gallery/" . $result['gambar'];
        if (file_exists($filePath)) {
            unlink($filePath);
        }

        $stmt = $conn->prepare("DELETE FROM gallery WHERE id=?");
        $stmt->bind_param("i", $id);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: ../views/gallery.php");
exit;
