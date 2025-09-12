<?php
include '../config/config.php';
include '../auth/auth.php';

// Ambil data gallery berdasarkan ID
$id = intval($_GET['id']);
$result = $conn->prepare("SELECT * FROM gallery WHERE id = ?");
$result->bind_param("i", $id);
$result->execute();
$data = $result->get_result()->fetch_assoc();

if (!$data) {
    die("Data tidak ditemukan.");
}

// Update data gallery
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $kategori = htmlspecialchars($_POST['kategori']);

    // Jika ada gambar baru
    if (!empty($_FILES['gambar']['name'])) {
        $targetDir = "../uploads/gallery/";
        $fileName = time() . "_" . basename($_FILES["gambar"]["name"]);
        $targetFile = $targetDir . $fileName;

        $check = getimagesize($_FILES["gambar"]["tmp_name"]);
        if ($check === false) {
            die("File bukan gambar!");
        }

        if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFile)) {
            // Hapus gambar lama
            if (!empty($data['gambar']) && file_exists($targetDir . $data['gambar'])) {
                unlink($targetDir . $data['gambar']);
            }
            $gambar = $fileName;
        }
    } else {
        $gambar = $data['gambar'];
    }

    $stmt = $conn->prepare("UPDATE gallery SET kategori=?, gambar=? WHERE id=?");
    $stmt->bind_param("ssi", $kategori, $gambar, $id);
    $stmt->execute();
    $stmt->close();

    header("Location: ../views/gallery.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Gallery</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
</head>

<body class="bg-light p-4">
    <div class="container">
        <h3 class="mb-4">Edit Gallery</h3>

        <form method="POST" enctype="multipart/form-data">
            <!-- Input kategori -->
            <div class="mb-3">
                <label for="kategori" class="form-label">Kategori</label>
                <select name="kategori" id="kategori" class="form-control" required>
                    <option value="">-- Pilih Kategori --</option>
                    <option value="Operational Activity" <?= $data['kategori'] == 'Operational Activity' ? 'selected' : '' ?>>Operational Activity</option>
                    <option value="Project" <?= $data['kategori'] == 'Project' ? 'selected' : '' ?>>Project</option>
                    <option value="Facilities" <?= $data['kategori'] == 'Facilities' ? 'selected' : '' ?>>Facilities</option>
                </select>
            </div>

            <!-- Input ganti gambar -->
            <div class="mb-3">
                <label for="gambar" class="form-label">Ganti Gambar</label>
                <input type="file" name="gambar" id="gambar" class="form-control" accept="image/*">
                <div class="mt-2">
                    <img src="../uploads/gallery/<?= htmlspecialchars($data['gambar']) ?>" width="200" class="rounded shadow">
                </div>
            </div>

            <button type="submit" class="btn btn-primary"><i class="bi bi-save me-1"></i> Simpan</button>
            <a href="../views/gallery.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>

</html>