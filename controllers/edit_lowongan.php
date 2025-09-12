<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/config.php';

// Pastikan ID valid
if (!isset($_GET['id']) || !is_numeric($_GET['id'])) {
    header("Location: ../views/lowongan.php");
    exit;
}
$id = (int) $_GET['id'];

// Ambil data lama dengan prepared statement
$stmt = $conn->prepare("SELECT * FROM lowongan WHERE id=?");
$stmt->bind_param("i", $id);
$stmt->execute();
$result = $stmt->get_result();
$lowongan = $result->fetch_assoc();

if (!$lowongan) {
    header("Location: ../views/lowongan.php?error=notfound");
    exit;
}

// Proses update
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jenis       = htmlspecialchars($_POST['jenis']);
    $judul       = htmlspecialchars($_POST['judul']);
    $area        = htmlspecialchars($_POST['area']);
    $requirement = htmlspecialchars($_POST['requirement']);
    $pic         = htmlspecialchars($_POST['pic']);
    $nama_pic    = htmlspecialchars($_POST['nama_pic']);

    // Cek apakah admin mengupload gambar baru
    $fileName = $lowongan['gambar']; // default gambar lama
    if (isset($_FILES['gambar']) && $_FILES['gambar']['name'] != '') {
        $targetDir = "../uploads/lowongan/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $fileName = time() . "_" . basename($_FILES["gambar"]["name"]);
        $targetFile = $targetDir . $fileName;

        // Validasi gambar
        $check = getimagesize($_FILES["gambar"]["tmp_name"]);
        if ($check === false) {
            die("File yang diupload bukan gambar!");
        }

        if (!move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFile)) {
            die("Gagal upload gambar.");
        }

        // Hapus gambar lama jika ada
        if ($lowongan['gambar'] && file_exists($targetDir . $lowongan['gambar'])) {
            unlink($targetDir . $lowongan['gambar']);
        }
    }

    // Update database
    $stmt = $conn->prepare("UPDATE lowongan SET gambar=?, jenis=?, judul=?, area=?, requirement=?, pic=?, nama_pic=? WHERE id=?");
    $stmt->bind_param("sssssssi", $fileName, $jenis, $judul, $area, $requirement, $pic, $nama_pic, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: ../views/lowongan.php?success=1");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Edit Lowongan</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f6fa;
        }

        .form-container {
            max-width: 700px;
            margin: auto;
        }

        @media (max-width: 576px) {
            .form-container {
                padding: 15px;
            }

            h3 {
                font-size: 1.3rem;
            }

            button,
            a.btn {
                width: 100%;
                margin-top: 10px;
            }
        }
    </style>
</head>

<body class="bg-light">
    <div class="container mt-5 form-container">
        <h3 class="mb-4 text-center">Edit Lowongan</h3>
        <form method="POST" class="p-4 bg-white rounded shadow-sm" enctype="multipart/form-data">
            <div class="mb-3">
                <label class="form-label">Gambar</label>
                <input type="file" name="gambar" class="form-control" accept="image/*" onchange="previewImage(event)">
                <img id="imgPreview" src="../uploads/lowongan/<?= $lowongan['gambar'] ?>" alt="Preview Gambar"
                    style="margin-top:10px; max-width:300px;" class="img-thumbnail">
            </div>

            <div class="mb-3">
                <label for="jenis" class="form-label">Jenis Pekerjaan</label>
                <select id="jenis" name="jenis" class="form-control">
                    <option value="">-- Pilih Jenis Pekerjaan --</option>
                    <option value="careers telco">Careers Telco</option>
                    <option value="careers non-telco">Careers Non-Telco</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Judul Lowongan</label>
                <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($lowongan['judul']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Area</label>
                <input type="text" name="area" class="form-control" value="<?= htmlspecialchars($lowongan['area']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Requirement</label>
                <textarea name="requirement" class="form-control" rows="4" required><?= htmlspecialchars($lowongan['requirement']) ?></textarea>
            </div>
            <div class="mb-3">
                <label class="form-label">PIC (No WhatsApp)</label>
                <input type="text" name="pic" class="form-control" value="<?= htmlspecialchars($lowongan['pic']) ?>" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Nama PIC</label>
                <input type="text" name="nama_pic" class="form-control" value="<?= htmlspecialchars($lowongan['nama_pic']) ?>" required>
            </div>
            <div class="d-flex flex-wrap gap-2">
                <button type="submit" class="btn btn-success"><i class="bi bi-save"></i> Simpan Perubahan</button>
                <a href="../views/lowongan.php" class="btn btn-secondary"><i class="bi bi-arrow-left"></i> Batal</a>
            </div>
        </form>
    </div>
    <script>
        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('imgPreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.src = e.target.result;
                }
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>

</body>

</html>