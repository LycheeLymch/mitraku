<?php
include '../config/config.php';
$id = $_GET['id'];
$conn->query("DELETE FROM lowongan WHERE id=$id");
header("Location: ../views/lowongan.php?deleted=1");
exit;
