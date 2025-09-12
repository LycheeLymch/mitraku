<?php
include '../config/config.php';
include '../auth/auth.php';
include '../templates/sidebar.php';

// Tambah lowongan baru
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $jenis       = htmlspecialchars($_POST['jenis']);
    $judul       = htmlspecialchars($_POST['judul']);
    $area        = htmlspecialchars($_POST['area']);
    $requirement = htmlspecialchars($_POST['requirement']);
    $pic         = htmlspecialchars($_POST['pic']);
    $nama_pic    = htmlspecialchars($_POST['nama_pic']);

    // Upload Gambar
    $targetDir = "../uploads/lowongan/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = time() . "_" . basename($_FILES["gambar"]["name"]);
    $targetFile = $targetDir . $fileName;

    // Validasi file gambar
    $check = getimagesize($_FILES["gambar"]["tmp_name"]);
    if ($check === false) {
        die("File yang diupload bukan gambar!");
    }

    if (move_uploaded_file($_FILES["gambar"]["tmp_name"], $targetFile)) {
        $stmt = $conn->prepare("INSERT INTO lowongan (gambar, jenis, judul, area, requirement, pic, nama_pic, created_at) VALUES (?, ?, ?, ?, ?, ?, NOW())");
        $stmt->bind_param("ssssss", $fileName, $jenis, $judul, $area, $requirement, $pic, $nama_pic);
        $stmt->execute();
        $stmt->close();

        header("Location: lowongan.php");
        exit;
    } else {
        die("Gagal upload gambar.");
    }
}

// Ambil daftar lowongan
$lowongan = $conn->query("SELECT * FROM lowongan ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Lowongan - Mitra Karsa Utama</title>
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <!-- Bootstrap Icons -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            background: #f5f6fa;
        }

        .sidebar {
            height: 100vh;
            width: 220px;
            position: fixed;
            top: 0;
            left: 0;
            background: #343a40;
            color: #fff;
            transition: transform 0.3s ease;
            z-index: 1000;
            display: flex;
            flex-direction: column;
        }

        .sidebar h4 {
            padding: 1rem 1rem;
            font-weight: 700;
            font-size: 1.25rem;
            border-bottom: 1px solid #495057;
        }

        .sidebar a {
            color: #adb5bd;
            text-decoration: none;
            display: block;
            padding: 0.75rem 1rem;
            font-weight: 500;
            transition: background-color 0.2s, color 0.2s;
        }

        .sidebar a:hover,
        .sidebar a.active {
            background: #495057;
            color: #fff;
        }

        .sidebar .mt-auto {
            margin-top: auto;
            padding: 1rem;
            border-top: 1px solid #495057;
        }

        .content {
            margin-left: 220px;
            padding: 2rem 2.5rem;
            transition: margin-left 0.3s ease;
            min-height: 100vh;
        }

        /* Tombol toggle sidebar untuk mobile */
        .toggle-btn {
            display: none;
            background: #343a40;
            color: #fff;
            border: none;
            padding: 0.5rem 1rem;
            font-size: 1.5rem;
            cursor: pointer;
            position: fixed;
            top: 1rem;
            left: 1rem;
            z-index: 1101;
            border-radius: 0.375rem;
            box-shadow: 0 2px 6px rgb(0 0 0 / 0.3);
        }

        /* Responsif untuk tablet & hp */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
                position: fixed;
                top: 0;
                left: 0;
                height: 100vh;
                width: 220px;
                z-index: 1050;
            }

            .sidebar.active {
                transform: translateX(0);
                box-shadow: 2px 0 12px rgb(0 0 0 / 0.3);
            }

            .content {
                margin-left: 0;
                padding: 1.5rem 1rem;
            }

            .toggle-btn {
                display: inline-block;
            }

            /* Tabel responsif jadi card */
            .table thead {
                display: none;
            }

            .table,
            .table tbody,
            .table tr,
            .table td {
                display: block;
                width: 100%;
            }

            .table tr {
                margin-bottom: 1rem;
                background: #fff;
                padding: 1rem;
                border-radius: 0.5rem;
                box-shadow: 0 2px 6px rgb(0 0 0 / 0.1);
            }

            .table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
                white-space: normal;
            }

            .table td::before {
                content: attr(data-label);
                position: absolute;
                left: 1rem;
                width: 45%;
                text-align: left;
                font-weight: 600;
                color: #495057;
                white-space: nowrap;
            }
        }
    </style>
</head>

<body class="bg-light">
    <!-- Tombol toggle untuk mobile -->
    <button class="toggle-btn" onclick="toggleSidebar()" aria-label="Toggle sidebar">☰</button>

    <nav class="sidebar">
        <h4>Mitra Karsa Utama</h4>
        <a href="dashboard.php" class="mb-2"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="pelamar.php" class="mb-2"><i class="bi bi-people-fill me-2"></i> Pelamar</a>
        <a href="lowongan.php" class="active mb-2"><i class="bi bi-briefcase-fill me-2"></i> Lowongan</a>
        <a href="timeline.php" class="mb-2"><i class="bi bi-file-earmark-text-fill me-2"></i>About Us</a>

        <a href="gallery.php" class="mb-2"><i class="bi bi-image-fill me-2"></i> Gallery</a>
        <a href="client.php" class="mb-2"><i class="bi bi-building-fill me-2"></i>Client</a>
        <a href="news.php" class="mb-2"><i class="bi bi-newspaper me-2"></i>News</a>


        <div class="mt-auto">
            <a href="../auth/logout.php" class="text-danger" onclick="return confirm('Yakin ingin logout?')">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </div>
    </nav>

    <main class="content">
        <h3 class="mb-4">Daftar Lowongan</h3>

        <!-- Form Tambah Lowongan -->
        <form method="POST" enctype="multipart/form-data" class="mb-4">
            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar</label>
                <input type="file" id="gambar" name="gambar" class="form-control" accept="image/*" required onchange="previewImage(event)" />
                <img id="imgPreview" src="" alt="Preview Gambar" class="img-thumbnail mt-2" style="max-width: 300px; display: none;" />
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
                <label for="judul" class="form-label">Judul Lowongan</label>
                <input type="text" id="judul" name="judul" class="form-control" required />
            </div>

            <div class="mb-3">
                <label for="area" class="form-label">Area</label>
                <input type="text" id="area" name="area" class="form-control" required />
            </div>

            <div class="mb-3">
                <label for="requirement" class="form-label">Requirement</label>
                <textarea id="requirement" name="requirement" class="form-control" rows="3" required></textarea>
            </div>

            <div class="mb-3">
                <label for="pic" class="form-label">PIC (No WhatsApp)</label>
                <input type="text" id="pic" name="pic" class="form-control" placeholder="08xxxxxxxxxx" required />
            </div>

            <div class="mb-3">
                <label for="nama_pic" class="form-label">Nama PIC</label>
                <input type="text" id="nama_pic" name="nama_pic" class="form-control" placeholder="Nama PIC" required />
            </div>

            <button type="submit" class="btn btn-primary">
                <i class="bi bi-plus-circle me-1"></i> Tambah
            </button>
        </form>

        <!-- Tabel Lowongan -->
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Gambar</th>
                                <th>Jenis</th>
                                <th>Judul</th>
                                <th>Area</th>
                                <th>Requirement</th>
                                <th>PIC</th>
                                <th>Nama PIC</th>
                                <th>Tanggal Dibuat</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $lowongan->fetch_assoc()): ?>
                                <tr>
                                    <td data-label="Gambar">
                                        <img src="../uploads/lowongan/<?= htmlspecialchars($row['gambar']) ?>" alt="Gambar Lowongan" width="100" class="rounded" loading="lazy" />
                                    </td>
                                    <td data-label="Jenis"><?= htmlspecialchars(ucwords($row['jenis'])) ?></td>
                                    <td data-label="Judul"><?= htmlspecialchars($row['judul']) ?></td>
                                    <td data-label="Area"><?= htmlspecialchars($row['area']) ?></td>
                                    <td data-label="Requirement"><?= htmlspecialchars(substr($row['requirement'], 0, 50)) ?>...</td>
                                    <td data-label="PIC">
                                        <a href="https://wa.me/62<?= ltrim(htmlspecialchars($row['pic']), '0') ?>" target="_blank" rel="noopener noreferrer">
                                            <?= htmlspecialchars($row['pic']) ?>
                                        </a>
                                    </td>
                                    <td data-label="Nama PIC"><?= htmlspecialchars($row['nama_pic']) ?></td>
                                    <td data-label="Tanggal Dibuat"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                                    <td data-label="Aksi" class="text-center">
                                        <a href="../controllers/edit_lowongan.php?id=<?= urlencode($row['id']) ?>" class="btn btn-sm btn-success" aria-label="Edit lowongan <?= htmlspecialchars($row['judul']) ?>">
                                            <i class="bi bi-pencil-square"></i>
                                        </a>
                                        <a href="../controllers/hapus_lowongan.php?id=<?= urlencode($row['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus lowongan ini?')" aria-label="Hapus lowongan <?= htmlspecialchars($row['judul']) ?>">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if ($lowongan->num_rows === 0): ?>
                                <tr>
                                    <td colspan="8" class="text-center text-muted py-4">Tidak ada data lowongan.</td>
                                </tr>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </main>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }

        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('imgPreview');

            if (input.files && input.files[0]) {
                const reader = new FileReader();

                reader.onload = function(e) {
                    preview.src = e.target.result;
                    preview.style.display = 'block';
                };

                reader.readAsDataURL(input.files[0]);
            } else {
                preview.src = '';
                preview.style.display = 'none';
            }
        }
    </script>
</body>

</html>