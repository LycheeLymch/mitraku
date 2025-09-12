<?php
include '../config/config.php';
include '../auth/auth.php';

$result = $conn->query("SELECT * FROM timeline ORDER BY tahun ASC");
?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Timeline - Mitra Karsa Utama</title>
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
        <a href="lowongan.php" class="mb-2"><i class="bi bi-briefcase-fill me-2"></i> Lowongan</a>
        <a href="timeline.php" class="active mb-2"><i class="bi bi-file-earmark-text-fill me-2"></i>About Us</a>

        <a href="gallery.php" class="mb-2"><i class="bi bi-image-fill me-2"></i> Gallery</a>
        <a href="client.php" class="mb-2"><i class="bi bi-building-fill me-2"></i>Client</a>
        <a href="news.php" class="mb-2"><i class="bi bi-newspaper me-2"></i>News</a>


        <div class="mt-auto">
            <a href="../auth/logout.php" class="text-danger" onclick="return confirm('Yakin ingin logout?')">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </div>
    </nav>

    <div class="content">
        <h3>Timeline</h3>
        <a href="../controllers/tambah_timeline.php" class="btn btn-primary mb-3">+ Tambah Timeline</a>

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Tahun</th>
                    <th>Employees</th>
                    <th>Projects</th>
                    <th>Logos</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= $row['tahun'] ?></td>
                        <td><?= number_format($row['employees']) ?></td>
                        <td><?= number_format($row['projects']) ?></td>
                        <td>
                            <?php
                            $logos = $conn->query("SELECT logo FROM timeline_logos WHERE timeline_id=" . $row['id']);
                            while ($logo = $logos->fetch_assoc()):
                            ?>
                                <img src="../uploads/timeline/<?= $logo['logo'] ?>" width="60" class="me-2 mb-2">
                            <?php endwhile; ?>
                        </td>
                        <td>
                            <a href="../controllers/edit_timeline.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-success">Edit</a>
                            <a href="../controllers/hapus_timeline.php?id=<?= $row['id'] ?>" class="btn btn-sm btn-danger" onclick="return confirm('Hapus data ini?')">Hapus</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>
    </main>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
    </script>

</html>
</body>