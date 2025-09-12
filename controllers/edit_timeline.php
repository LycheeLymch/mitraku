<?php
include '../config/config.php';
include '../auth/auth.php';

// Ambil data timeline berdasarkan ID
$id = intval($_GET['id']);
$result = $conn->prepare("SELECT * FROM timeline WHERE id = ?");
$result->bind_param("i", $id);
$result->execute();
$timeline = $result->get_result()->fetch_assoc();

if (!$timeline) {
    die("Data tidak ditemukan.");
}

// Ambil logos lama
$logos = $conn->query("SELECT * FROM timeline_logos WHERE timeline_id = $id");

// Jika form disubmit
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $employees = intval($_POST['employees']);
    $projects = intval($_POST['projects']);

    // Update timeline
    $stmt = $conn->prepare("UPDATE timeline SET employees=?, projects=? WHERE id=?");
    $stmt->bind_param("iii", $employees, $projects, $id);
    $stmt->execute();

    // Upload logo baru (jika ada)
    if (!empty($_FILES['logos']['name'][0])) {
        $uploadDir = "../uploads/timeline/";
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0777, true);
        }

        foreach ($_FILES['logos']['tmp_name'] as $key => $tmp_name) {
            $fileName = time() . "_" . basename($_FILES['logos']['name'][$key]);
            $targetFile = $uploadDir . $fileName;

            if (move_uploaded_file($tmp_name, $targetFile)) {
                $stmt = $conn->prepare("INSERT INTO timeline_logos (timeline_id, logo) VALUES (?, ?)");
                $stmt->bind_param("is", $id, $fileName);
                $stmt->execute();
            }
        }
    }

    header("Location: ../views/timeline.php");
    exit;
}
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Edit Timeline</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body class="bg-light p-4">
    <div class="container">
        <h3>Edit Timeline</h3>
        <form action="" method="POST" enctype="multipart/form-data">
            <div class="mb-3">
                <label for="employees" class="form-label">Employees</label>
                <input type="number" class="form-control" id="employees" name="employees" value="<?= $timeline['employees'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="projects" class="form-label">Projects</label>
                <input type="number" class="form-control" id="projects" name="projects" value="<?= $timeline['projects'] ?>" required>
            </div>
            <div class="mb-3">
                <label for="logos" class="form-label">Tambah Logo Baru (bisa lebih dari 1)</label>
                <input type="file" class="form-control" name="logos[]" id="logos" multiple>
            </div>

            <h5>Logo Lama:</h5>
            <div class="mb-3 d-flex flex-wrap">
                <?php while ($logo = $logos->fetch_assoc()): ?>
                    <div class="me-3 mb-3 text-center">
                        <img src="../uploads/timeline/<?= $logo['logo'] ?>" width="80" class="border rounded mb-2"><br>
                        <a href="hapus_logo.php?id=<?= $logo['id'] ?>&timeline_id=<?= $id ?>"
                            class="btn btn-sm btn-danger"
                            onclick="return confirm('Hapus logo ini?')">Hapus</a>
                    </div>
                <?php endwhile; ?>
            </div>

            <button type="submit" class="btn btn-success">Simpan Perubahan</button>
            <a href="../views/timeline.php" class="btn btn-secondary">Batal</a>
        </form>
    </div>
</body>

</html>