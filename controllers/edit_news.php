<?php
include '../config/config.php';
include '../auth/auth.php';

$id = intval($_GET['id']);
$result = $conn->prepare("SELECT * FROM news WHERE id = ?");
$result->bind_param("i", $id);
$result->execute();
$data = $result->get_result()->fetch_assoc();

if (!$data) die("Berita tidak ditemukan");

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $judul = $_POST['judul'];
    $slug = strtolower(str_replace(" ", "-", $judul));
    $isi = $_POST['isi'];
    $kategori = $_POST['kategori'] ?: "News";

    $thumbnail = $data['thumbnail'];
    if (!empty($_FILES['thumbnail']['name'])) {
        $targetDir = "../uploads/news/";
        if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

        $thumbnail = time() . "_" . basename($_FILES["thumbnail"]["name"]);
        $targetFile = $targetDir . $thumbnail;
        move_uploaded_file($_FILES["thumbnail"]["tmp_name"], $targetFile);
    }

    $stmt = $conn->prepare("UPDATE news SET judul=?, slug=?, isi=?, kategori=?, thumbnail=? WHERE id=?");
    $stmt->bind_param("sssssi", $judul, $slug, $isi, $kategori, $thumbnail, $id);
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
    <title>Edit Berita</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>
    <div class="container mt-4">
        <h3>Edit Berita</h3>
        <form method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label>Judul</label>
                <input type="text" name="judul" class="form-control" value="<?= htmlspecialchars($data['judul']) ?>" required>
            </div>
            <div class="mb-3">
                <label>Isi</label>
                <textarea name="isi" class="form-control" rows="6" required><?= htmlspecialchars($data['isi']) ?></textarea>
            </div>
            <div class="mb-3">
                <label>Kategori</label>
                <input type="text" name="kategori" class="form-control" value="<?= htmlspecialchars($data['kategori']) ?>">
            </div>
            <div class="mb-3">
                <label>Thumbnail</label><br>
                <?php if ($data['thumbnail']): ?>
                    <img src="../uploads/news/<?= $data['thumbnail'] ?>" width="120" class="mb-2"><br>
                <?php endif; ?>
                <input type="file" name="thumbnail" class="form-control" accept="image/*">
            </div>
            <button type="submit" class="btn btn-success">Update</button>
            <a href="../views/news.php" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
</body>

</html>