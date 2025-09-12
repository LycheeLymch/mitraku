<?php
include '../config/config.php';

function uploadFile($file, $dir = '../assets/uploads/')
{
    if (!isset($file) || $file['error'] !== UPLOAD_ERR_OK) return null;
    if (!is_dir($dir)) mkdir($dir, 0777, true);
    $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
    $filename = time() . '_' . bin2hex(random_bytes(5)) . '.' . $ext;
    $target = $dir . $filename;
    if (move_uploaded_file($file['tmp_name'], $target)) return $filename;
    return null;
}

$nama       = $_POST['nama'];
$email      = $_POST['email'];
$telepon    = $_POST['telepon'];
$region     = $_POST['region'];
$pendidikan = $_POST['pendidikan'];
$pengalaman = $_POST['pengalaman'];
$id_lowongan = $_POST['id_lowongan'];

$cv_file    = uploadFile($_FILES['cv_file']);
$surat_file = uploadFile($_FILES['surat_file']);
$ktp_file   = uploadFile($_FILES['ktp_file']);

$sql = "INSERT INTO pelamar (nama,email,telepon,region,pendidikan,pengalaman,cv_file,surat_file,ktp_file,id_lowongan,created_at)
        VALUES (?,?,?,?,?,?,?,?,?,?,NOW())";
$stmt = $conn->prepare($sql);
$stmt->bind_param("sssssssssi", $nama, $email, $telepon, $region, $pendidikan, $pengalaman, $cv_file, $surat_file, $ktp_file, $id_lowongan);
$stmt->execute();
$id_pelamar = $stmt->insert_id;

$conn->query("INSERT INTO lamaran (id_pelamar,id_lowongan,status,created_at) VALUES ('$id_pelamar','$id_lowongan','Pending',NOW())");

$stmt->close();
header("Location: ../Field.php"); // redirect ke form
exit;
