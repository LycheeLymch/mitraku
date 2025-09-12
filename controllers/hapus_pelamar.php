<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/config.php';

$id = $_GET['id'] ?? 0;

// ambil nama file dulu
$res = $conn->query("SELECT cv_file, surat_file, ktp_file FROM pelamar WHERE id='$id'");
if ($res->num_rows > 0) {
    $files = $res->fetch_assoc();
    foreach ($files as $f) {
        if ($f && file_exists("../assets/uploads/" . $f)) {
            unlink("../assets/uploads/" . $f); // hapus file fisik
        }
    }
}

// hapus lamaran & pelamar
$conn->query("DELETE FROM lamaran WHERE id_pelamar='$id'");
$conn->query("DELETE FROM pelamar WHERE id='$id'");

header("Location: ../views/dashboard.php?deleted=1");
exit;
