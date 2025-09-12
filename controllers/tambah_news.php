<?php
include '../config/config.php';
include '../auth/auth.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $slug = strtolower(str_replace(" ", "-", $judul));
    $isi = $_POST['isi'];
    $kategori = $_POST['kategori'] ?: "News";

    $thumbnail = null;
    if (!empty($_FILES['thumbnail']['name'])) {
        $targetDir = "../uploads/news/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $thumbnail = time() . "_" . basename($_FILES["thumbnail"]["name"]);
        $targetFile = $targetDir . $thumbnail;
        move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $targetFile);
    }

    $stmt = $conn->prepare("INSERT INTO news (judul, slug, isi, thumbnail, kategori) VALUES (?,?,?,?,?)");
    $stmt->bind_param("sssss", $judul, $slug, $isi, $thumbnail, $kategori);
    $stmt->execute();
    $stmt->close();

    header("Location: ../views/news.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Tambah Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>
    <div class="container mt-4">
        <h3>Tambah Berita</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" required>
            </div>
            <div class="mb-3">
                <label>Isi</label>
                <textarea name="isi" class="form-control" rows="6" required></textarea>
            </div>
            <div class="mb-3">
                <label>Kategori</label>
                <input type="text" name="kategori" class="form-control" value="News">
            </div>
            <div class="mb-3">
                <label>Thumbnail</label>
                <input type="file" name="thumbnail" class="form-control" accept="image/*">
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="../views/news.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>

</html>