<?php
include 'config/config.php';
$lowongan = $conn->query("SELECT * FROM lowongan ORDER BY judul ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Form Pelamar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
</head>

<body>
    <div class="container mt-5">
        <form action="controllers/proses_pelamar.php" method="POST" enctype="multipart/form-data"
            class="p-4 bg-white rounded shadow" style="max-width: 700px; margin:auto;">
            <h3 class="mb-3">Ajukan Lamaran</h3>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Nama Lengkap</label>
                    <input type="text" name="nama" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Email</label>
                    <input type="email" name="email" class="form-control" required>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">No. Telepon</label>
                    <input type="text" name="telepon" class="form-control" required>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Posisi yang Dilamar</label>
                    <select name="id_lowongan" class="form-select" required>
                        <option value="">Pilih posisi</option>
                        <?php while ($row = $lowongan->fetch_assoc()): ?>
                            <option value="<?= $row['id'] ?>"><?= $row['judul'] ?> - <?= $row['lokasi'] ?></option>
                        <?php endwhile; ?>
                    </select>
                </div>
            </div>

            <div class="row mb-3">
                <div class="col-md-6">
                    <label class="form-label">Region yang diharapkan</label>
                    <select name="region" class="form-select" required>
                        <option value="">Pilih Region</option>
                        <option>Jakarta</option>
                        <option>Semarang</option>
                        <option>Kalimantan</option>
                        <option>Bali</option>
                        <option>Sulawesi</option>
                    </select>
                </div>
                <div class="col-md-6">
                    <label class="form-label">Pendidikan Terakhir</label>
                    <select name="pendidikan" class="form-select" required>
                        <option value="">Pilih Pendidikan Terakhir</option>
                        <option>SMA/Sederajat</option>
                        <option>SMK</option>
                        <option>D3</option>
                        <option>S1</option>
                        <option>S2</option>
                    </select>
                </div>
            </div>

            <div class="mb-3">
                <label class="form-label">Pengalaman Kerja</label>
                <textarea name="pengalaman" class="form-control" required></textarea>
            </div>

            <div class="mb-3">
                <label class="form-label">Unggah CV/Resume</label>
                <input type="file" name="cv_file" class="form-control" accept=".pdf,.doc,.docx" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Unggah Surat Lamaran</label>
                <input type="file" name="surat_file" class="form-control" accept=".pdf,.doc,.docx" required>
            </div>
            <div class="mb-3">
                <label class="form-label">Unggah Foto KTP</label>
                <input type="file" name="ktp_file" class="form-control" accept=".jpg,.jpeg,.png,.pdf" required>
            </div>

            <button type="submit" class="btn btn-primary">Ajukan Lamaran</button>
            <a href="frontend.php" class="btn btn-secondary ms-2">Status Pelamar</a>
        </form>
    </div>
</body>

</html>