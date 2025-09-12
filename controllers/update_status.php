<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/config.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $id_pelamar = $_POST['id_pelamar'];
    $status     = $_POST['status'];
    $notes      = $_POST['notes'];

    $cek = $conn->query("SELECT * FROM lamaran WHERE id_pelamar='$id_pelamar'");
    if ($cek->num_rows > 0) {
        $stmt = $conn->prepare("UPDATE lamaran SET status=?, notes=?, status_changed_at=NOW() WHERE id_pelamar=?");
        $stmt->bind_param("ssi", $status, $notes, $id_pelamar);
        $stmt->execute();
    } else {
        $stmt = $conn->prepare("INSERT INTO lamaran (id_pelamar, status, notes, status_changed_at) VALUES (?,?,?,NOW())");
        $stmt->bind_param("iss", $id_pelamar, $status, $notes);
        $stmt->execute();
    }

    header("Location: ../views/view_pelamar.php?id=$id_pelamar&updated=1");
    exit;
}
