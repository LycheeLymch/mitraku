<?php
include '../config/config.php';
include '../auth/auth.php';
include '../templates/sidebar.php';

// Tambah logo client
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    // Upload logo
    $targetDir = "../uploads/client/";
    if (!is_dir($targetDir)) {
        mkdir($targetDir, 0777, true);
    }

    $fileName = time() . "_" . basename($_FILES["logo"]["name"]);
    $targetFile = $targetDir . $fileName;

    $check = getimagesize($_FILES["logo"]["tmp_name"]);
    if ($check === false) {
        die("File yang diupload bukan gambar!");
    }

    if (move_uploaded_file($_FILES["logo"]["tmp_name"], $targetFile)) {
        $stmt = $conn->prepare("INSERT INTO client (logo, created_at) VALUES (?, NOW())");
        $stmt->bind_param("s", $fileName);
        $stmt->execute();
        $stmt->close();

        header("Location: client.php");
        exit;
    } else {
        die("Gagal upload logo.");
    }
}

// Ambil daftar client
$clients = $conn->query("SELECT * FROM client ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Client - Mitra Karsa Utama</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <style>
        body {
            background: #f5f6fa;
        }

        .client-card img {
            height: 150px;
            object-fit: contain;
            border-radius: 0.5rem;
            background: #fff;
            padding: 10px;
        }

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

        body {
            background: #f5f6fa;
        }

        .gallery-card img {
            height: 200px;
            object-fit: cover;
            border-radius: 0.5rem;
        }
    </style>
</head>

<body class="bg-light">
    <button class="toggle-btn" onclick="toggleSidebar()" aria-label="Toggle sidebar">☰</button>

    <nav class="sidebar">
        <h4>Mitra Karsa Utama</h4>
        <a href="dashboard.php" class="mb-2"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="pelamar.php" class="mb-2"><i class="bi bi-people-fill me-2"></i> Pelamar</a>
        <a href="lowongan.php" class="mb-2"><i class="bi bi-briefcase-fill me-2"></i> Lowongan</a>
        <a href="timeline.php" class="mb-2"><i class="bi bi-file-earmark-text-fill me-2"></i>About Us</a>

        <a href="gallery.php" class="mb-2"><i class="bi bi-image-fill me-2"></i> Gallery</a>
        <a href="client.php" class="active mb-2"><i class="bi bi-building-fill me-2"></i>Client</a>
        <a href="news.php" class="mb-2"><i class="bi bi-newspaper me-2"></i>News</a>

        <div class="mt-auto">
            <a href="../auth/logout.php" class="text-danger" onclick="return confirm('Yakin ingin logout?')">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </div>
    </nav>

    <main class="content">
        <h3 class="mb-4">Client</h3>

        <!-- Form tambah logo client -->
        <form method="POST" enctype="multipart/form-data" class="mb-4">
            <div class="mb-3">
                <label for="logo" class="form-label">Logo Client</label>
                <input type="file" id="logo" name="logo" class="form-control" accept="image/*" required onchange="previewImage(event)" />
                <img id="imgPreview" src="" alt="Preview" class="img-thumbnail mt-2" style="max-width: 200px; display: none;" />
            </div>
            <button type="submit" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> Tambah</button>
        </form>

        <!-- Daftar client -->
        <div class="row g-3">
            <?php while ($row = $clients->fetch_assoc()): ?>
                <div class="col-md-2 col-sm-4 col-6">
                    <div class="card client-card shadow-sm p-2">
                        <img src="../uploads/client/<?= htmlspecialchars($row['logo']) ?>" class="card-img-top" alt="Client">
                        <div class="text-center mt-2">
                            <a href="../controllers/hapus_client.php?id=<?= $row['id'] ?>" onclick="return confirm('Yakin hapus logo ini?')" class="btn btn-sm btn-danger"><i class="bi bi-trash"></i></a>
                        </div>
                    </div>
                </div>
            <?php endwhile; ?>

            <?php if ($clients->num_rows === 0): ?>
                <div class="col-12 text-center text-muted py-5">Belum ada client.</div>
            <?php endif; ?>
        </div>
    </main>

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }

        function previewImage(event) {
            const input = event.target;
            const preview = document.getElementById('imgPreview');
            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = e => {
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