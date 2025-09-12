<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include 'config/config.php';


// --- Statistik jumlah ---
$totalPelamar  = $conn->query("SELECT COUNT(*) as jml FROM pelamar")->fetch_assoc()['jml'];
$totalLowongan = $conn->query("SELECT COUNT(*) as jml FROM lowongan")->fetch_assoc()['jml'];
$totalLamaran  = $conn->query("SELECT COUNT(*) as jml FROM lamaran")->fetch_assoc()['jml'];

// --- Pencarian & Filter ---
$search = isset($_GET['search']) ? $_GET['search'] : '';
$statusFilter = isset($_GET['status']) ? $_GET['status'] : '';

// Query dasar
$where = "WHERE 1=1";
if ($search != '') {
    $searchEsc = $conn->real_escape_string($search);
    $where .= " AND (p.nama LIKE '%$searchEsc%' OR p.email LIKE '%$searchEsc%')";
}
if ($statusFilter != '') {
    $statusEsc = $conn->real_escape_string($statusFilter);
    $where .= " AND lm.status = '$statusEsc'";
}

// --- Pagination ---
$limit = 5;
$page = isset($_GET['page']) ? (int)$_GET['page'] : 1;
$offset = ($page - 1) * $limit;

// Hitung total data
$totalRows = $conn->query("SELECT COUNT(*) as jml 
                           FROM pelamar p
                           LEFT JOIN lamaran lm ON lm.id_pelamar = p.id
                           $where")->fetch_assoc()['jml'];
$totalPages = ceil($totalRows / $limit);

// Ambil data sesuai filter + pencarian
$pelamar = $conn->query("SELECT p.id, p.nama, p.email, l.judul AS posisi, l.lokasi AS region, 
                                p.created_at, lm.status
                         FROM pelamar p
                         LEFT JOIN lowongan l ON p.id_lowongan = l.id
                         LEFT JOIN lamaran lm ON lm.id_pelamar = p.id
                         $where
                         ORDER BY p.created_at DESC
                         LIMIT $limit OFFSET $offset");
?>

<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Daftar Pelamar</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">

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
        }

        .sidebar h4 {
            padding: 15px;
        }

        .sidebar a {
            color: #fff;
            text-decoration: none;
            display: block;
            padding: 10px 15px;
        }

        .sidebar a:hover {
            background: #495057;
        }

        .content {
            margin-left: 220px;
            padding: 20px;
            transition: margin-left 0.3s ease;
        }

        /* Tombol toggle sidebar */
        .toggle-btn {
            display: none;
            background: #343a40;
            color: #fff;
            border: none;
            padding: 10px 15px;
            font-size: 20px;
            cursor: pointer;
            position: fixed;
            top: 10px;
            left: 10px;
            z-index: 1101;
            border-radius: 5px;
        }

        /* 📱 Responsif untuk tablet & hp */
        @media (max-width: 768px) {
            .sidebar {
                transform: translateX(-100%);
            }

            .sidebar.active {
                transform: translateX(0);
            }

            .content {
                margin-left: 0;
            }

            .toggle-btn {
                display: inline-block;
            }

            /* tabel jadi card view */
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
                padding: 10px;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, .1);
            }

            .table td {
                text-align: right;
                padding-left: 50%;
                position: relative;
            }

            .table td::before {
                content: attr(data-label);
                position: absolute;
                left: 10px;
                width: 45%;
                text-align: left;
                font-weight: bold;
                color: #555;
            }
        }
    </style>
</head>

<body class="bg-light">
    <div class="card mt-4">
        <div class="card-header bg-dark text-white d-flex justify-content-between align-items-center">
            <span>Daftar Pelamar</span>
            <form method="GET" class="d-flex">
                <input type="text" name="search" value="<?= htmlspecialchars($search) ?>"
                    class="form-control form-control-sm me-2" placeholder="Cari pelamar...">
                <select name="status" class="form-select form-select-sm me-2">
                    <option value="">Filter Status</option>
                    <option value="Pending" <?= ($statusFilter == "Pending" ? "selected" : "") ?>>Baru</option>
                    <option value="Dalam Review" <?= ($statusFilter == "Dalam Review" ? "selected" : "") ?>>Dalam Review</option>
                    <option value="Interview" <?= ($statusFilter == "Interview" ? "selected" : "") ?>>Interview</option>
                    <option value="Diterima" <?= ($statusFilter == "Diterima" ? "selected" : "") ?>>Diterima</option>
                    <option value="Ditolak" <?= ($statusFilter == "Ditolak" ? "selected" : "") ?>>Ditolak</option>
                </select>
                <button type="submit" class="btn btn-sm btn-primary">Filter</button>
            </form>
        </div>

        <div class="card-body">
            <table class="table table-hover align-middle">
                <thead class="table-light">
                    <tr>
                        <th>Nama</th>
                        <th>Posisi</th>
                        <th>Region</th>
                        <th>Tanggal Lamar</th>
                        <th>Status</th>

                    </tr>
                </thead>
                <tbody>
                    <?php if ($pelamar->num_rows > 0): ?>
                        <?php while ($row = $pelamar->fetch_assoc()) : ?>
                            <tr>
                                <td>
                                    <img src="https://ui-avatars.com/api/?name=<?= urlencode($row['nama']) ?>&background=random"
                                        alt="avatar" class="rounded-circle me-2" width="40" height="40">
                                    <span class="fw-bold"><?= $row['nama'] ?></span><br>
                                </td>
                                <td><?= $row['posisi'] ?></td>
                                <td><?= $row['region'] ?></td>
                                <td><?= date('d M Y', strtotime($row['created_at'])) ?></td>
                                <td>
                                    <?php
                                    $status = $row['status'] ?: "Pending";
                                    $badgeClass = "secondary";
                                    if ($status == "Pending") $badgeClass = "primary";
                                    if ($status == "Dalam Review") $badgeClass = "warning text-dark";
                                    if ($status == "Interview") $badgeClass = "info text-dark";
                                    if ($status == "Diterima") $badgeClass = "success";
                                    if ($status == "Ditolak") $badgeClass = "danger";
                                    ?>
                                    <span class="badge bg-<?= $badgeClass ?>"><?= $status ?></span>
                                </td>

                            </tr>
                        <?php endwhile; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="6" class="text-center text-muted">Tidak ada data pelamar</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>

            <!-- Pagination -->
            <nav>
                <ul class="pagination justify-content-center">
                    <li class="page-item <?= ($page <= 1) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page - 1 ?>&search=<?= $search ?>&status=<?= $statusFilter ?>">Previous</a>
                    </li>
                    <?php for ($i = 1; $i <= $totalPages; $i++): ?>
                        <li class="page-item <?= ($i == $page) ? 'active' : '' ?>">
                            <a class="page-link" href="?page=<?= $i ?>&search=<?= $search ?>&status=<?= $statusFilter ?>"><?= $i ?></a>
                        </li>
                    <?php endfor; ?>
                    <li class="page-item <?= ($page >= $totalPages) ? 'disabled' : '' ?>">
                        <a class="page-link" href="?page=<?= $page + 1 ?>&search=<?= $search ?>&status=<?= $statusFilter ?>">Next</a>
                    </li>
                </ul>
            </nav>
        </div>
    </div>
    </div>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
    </script>

</body>

</html>