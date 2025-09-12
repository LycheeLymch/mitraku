<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/config.php';

$id = $_GET['id'] ?? 0;

// Ambil data pelamar + lowongan + lamaran
$sql = "SELECT p.*, l.judul AS posisi, l.lokasi, lm.status, lm.notes
        FROM pelamar p
        LEFT JOIN lowongan l ON l.id = p.id_lowongan
        LEFT JOIN lamaran lm ON lm.id_pelamar = p.id
        WHERE p.id = ?";
$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $id);
$stmt->execute();
$res = $stmt->get_result();
$pelamar = $res->fetch_assoc();

if (!$pelamar) {
    echo "<p>Data tidak ditemukan</p>";
    exit;
}
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Review Pelamar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body {
            background: #f5f6fa;
        }

        .card {
            max-width: 800px;
            margin: auto;
        }

        @media (max-width: 576px) {
            h4 {
                font-size: 1.2rem;
            }

            .btn,
            select,
            textarea {
                width: 100%;
            }
        }
    </style>
</head>

<body class="bg-light">
    <div class="container mt-4">
        <a href="dashboard.php" class="btn btn-secondary mb-3">&larr; Kembali</a>
        <div class="card shadow-sm">
            <div class="card-header bg-dark text-white">Detail Pelamar</div>
            <div class="card-body">
                <h4><?= htmlspecialchars($pelamar['nama']) ?></h4>
                <p><b>Email:</b> <?= htmlspecialchars($pelamar['email']) ?></p>
                <p><b>Telepon:</b> <?= htmlspecialchars($pelamar['telepon']) ?></p>
                <p><b>Region:</b> <?= htmlspecialchars($pelamar['region']) ?></p>
                <p><b>Pendidikan:</b> <?= htmlspecialchars($pelamar['pendidikan']) ?></p>
                <p><b>Pengalaman:</b> <?= nl2br(htmlspecialchars($pelamar['pengalaman'])) ?></p>
                <p><b>Posisi:</b> <?= htmlspecialchars($pelamar['posisi']) ?> (<?= htmlspecialchars($pelamar['lokasi']) ?>)</p>
                <p><b>Tanggal Lamar:</b> <?= date('d M Y', strtotime($pelamar['created_at'])) ?></p>
                <p><b>CV:</b> <a href="../assets/uploads/<?= $pelamar['cv_file'] ?>" target="_blank">Lihat</a></p>
                <p><b>Surat Lamaran:</b> <a href="../assets/uploads/<?= $pelamar['surat_file'] ?>" target="_blank">Lihat</a></p>
                <p><b>KTP:</b> <a href="../assets/uploads/<?= $pelamar['ktp_file'] ?>" target="_blank">Lihat</a></p>

                <hr>
                <form action="../controllers/update_status.php" method="POST">
                    <input type="hidden" name="id_pelamar" value="<?= $pelamar['id'] ?>">
                    <div class="mb-3">
                        <label class="form-label">Status Lamaran</label>
                        <select name="status" class="form-select">
                            <option value="Pending" <?= ($pelamar['status'] == "Pending" ? "selected" : "") ?>>Pending</option>
                            <option value="Dalam Review" <?= ($pelamar['status'] == "Dalam Review" ? "selected" : "") ?>>Dalam Review</option>
                            <option value="Interview" <?= ($pelamar['status'] == "Interview" ? "selected" : "") ?>>Interview</option>
                            <option value="Diterima" <?= ($pelamar['status'] == "Diterima" ? "selected" : "") ?>>Diterima</option>
                            <option value="Ditolak" <?= ($pelamar['status'] == "Ditolak" ? "selected" : "") ?>>Ditolak</option>
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Catatan Review</label>
                        <textarea name="notes" class="form-control" rows="3"><?= htmlspecialchars($pelamar['notes'] ?? '') ?></textarea>
                    </div>
                    <button type="submit" class="btn btn-success">Simpan Perubahan</button>
                </form>
            </div>
        </div>
    </div>
</body>

</html>