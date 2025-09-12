<?php
include '../config/config.php';
include '../auth/auth.php';

$id = intval($_GET['id']);

$stmt = $conn->prepare("DELETE FROM news WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$stmt->close();

header("Location: ../views/news.php");
exit;
