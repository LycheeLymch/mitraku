<?php
include '../config/config.php';
include '../auth/auth.php';
include '../templates/sidebar.php';

// Ambil data pelamar
$pelamar = $conn->query("SELECT p.id, p.nama, p.email, l.judul AS posisi, l.area AS region, 
                                p.created_at, lm.status
                         FROM pelamar p
                         LEFT JOIN lowongan l ON p.id_lowongan = l.id
                         LEFT JOIN lamaran lm ON lm.id_pelamar = p.id
                         ORDER BY p.created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Daftar Pelamar - Mitra Karsa Utama</title>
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

            /* Tabel jadi card view */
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
        <a href="pelamar.php" class="active mb-2"><i class="bi bi-people-fill me-2"></i> Pelamar</a>
        <a href="lowongan.php" class="mb-2"><i class="bi bi-briefcase-fill me-2"></i> Lowongan</a>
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
        <h3 class="mb-4">Daftar Pelamar</h3>
        <div class="card shadow-sm">
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-striped table-hover align-middle mb-0">
                        <thead class="table-dark">
                            <tr>
                                <th>Nama</th>
                                <th>Posisi</th>
                                <th>Region</th>
                                <th>Tanggal Lamar</th>
                                <th>Status</th>
                                <th class="text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php while ($row = $pelamar->fetch_assoc()): ?>
                                <tr>
                                    <td data-label="Nama">
                                        <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['nama']) ?>&background=random"
                                            alt="avatar" class="rounded-circle me-2" width="40" height="40" loading="lazy" />
                                        <span class="fw-semibold"><?= htmlspecialchars($row['nama']) ?></span><br />
                                        <small class="text-muted"><?= htmlspecialchars($row['email']) ?></small>
                                    </td>
                                    <td data-label="Posisi"><?= htmlspecialchars($row['posisi']) ?></td>
                                    <td data-label="Region"><?= htmlspecialchars($row['region']) ?></td>
                                    <td data-label="Tanggal Lamar"><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                                    <td data-label="Status">
                                        <?php
                                        $status = $row['status'] ?: 'Pending';
                                        $badgeClass = 'secondary';
                                        if ($status === "Pending") $badgeClass = "primary";
                                        else if ($status === "Dalam Review") $badgeClass = "warning text-dark";
                                        else if ($status === "Interview") $badgeClass = "info text-dark";
                                        else if ($status === "Diterima") $badgeClass = "success";
                                        else if ($status === "Ditolak") $badgeClass = "danger";
                                        ?>
                                        <span class="badge bg-<?= $badgeClass ?>"><?= htmlspecialchars($status) ?></span>
                                    </td>
                                    <td data-label="Aksi" class="text-center">
                                        <a href="view_pelamar.php?id=<?= urlencode($row['id']) ?>" class="btn btn-sm btn-primary" aria-label="Lihat detail pelamar <?= htmlspecialchars($row['nama']) ?>">
                                            <i class="bi bi-eye"></i>
                                        </a>
                                        <a href="../controllers/hapus_pelamar.php?id=<?= urlencode($row['id']) ?>" class="btn btn-sm btn-danger" onclick="return confirm('Yakin hapus data ini?')" aria-label="Hapus pelamar <?= htmlspecialchars($row['nama']) ?>">
                                            <i class="bi bi-trash"></i>
                                        </a>
                                    </td>
                                </tr>
                            <?php endwhile; ?>
                            <?php if ($pelamar->num_rows === 0): ?>
                                <tr>
                                    <td colspan="6" class="text-center text-muted py-4">Tidak ada data pelamar.</td>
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
    </script>
</body>

</html>