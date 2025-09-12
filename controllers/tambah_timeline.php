<?php
include '../config/config.php';
include '../auth/auth.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tahun = intval($_POST['tahun']);
    $employees = intval($_POST['employees']);
    $projects = intval($_POST['projects']);

    // insert data timeline
    $stmt = $conn->prepare("INSERT INTO timeline (tahun, employees, projects) VALUES (?, ?, ?)");
    $stmt->bind_param("iii", $tahun, $employees, $projects);
    $stmt->execute();
    $timeline_id = $stmt->insert_id;
    $stmt->close();

    // upload banyak logo
    $targetDir = "../uploads/timeline/";
    if (!is_dir($targetDir)) mkdir($targetDir, 0777, true);

    foreach ($_FILES['logos']['name'] as $key => $name) {
        if ($_FILES['logos']['error'][$key] === 0) {
            $fileName = time() . "_" . basename($name);
            $targetFile = $targetDir . $fileName;
            if (move_uploaded_file($_FILES['logos']['tmp_name'][$key], $targetFile)) {
                $stmt = $conn->prepare("INSERT INTO timeline_logos (timeline_id, logo) VALUES (?, ?)");
                $stmt->bind_param("is", $timeline_id, $fileName);
                $stmt->execute();
                $stmt->close();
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
    <title>Tambah Timeline</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
</head>

<body>
    <div class="container mt-4">
        <h3>Tambah Timeline</h3>
        <form method="POST" enctype="multipart/form-data">
            <label>Tahun</label>
            <input type="number" name="tahun" required class="form-control">

            <label>Employees</label>
            <input type="number" name="employees" required class="form-control">

            <label>Projects</label>
            <input type="number" name="projects" required class="form-control">

            <label>Logos (bisa pilih lebih dari 1)</label>
            <input type="file" name="logos[]" multiple accept="image/*" class="form-control" required>

            <button type="submit" class="btn btn-primary mt-3">Tambah Timeline</button>
        </form>
        <a href="../views/timeline.php" class="btn btn-secondary mt-3">Kembali ke Timeline</a>
    </div>
</body>