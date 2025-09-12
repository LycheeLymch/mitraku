<?php

error_reporting(E_ALL);
ini_set('display_errors', 1);

include '../config/config.php';
include '../auth/auth.php';
include '../templates/sidebar.php';

// --- Statistik jumlah ---
$totalPelamar  = $conn->query("SELECT COUNT(*) as jml FROM pelamar")->fetch_assoc()['jml'];
$totalLowongan = $conn->query("SELECT COUNT(*) as jml FROM lowongan")->fetch_assoc()['jml'];
$totalLamaran  = $conn->query("SELECT COUNT(*) as jml FROM lamaran")->fetch_assoc()['jml'];
$totalClient   = $conn->query("SELECT COUNT(*) as jml FROM client")->fetch_assoc()['jml'];

$recentPelamar = $conn->query("SELECT nama, email, created_at FROM pelamar ORDER BY created_at DESC LIMIT 5");

?>
<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Dashboard Admin</title>

    <link rel="icon" type="logo/png" sizes="32x32" href="/Mitra Karsa Utama/assetsmku/Logomku.png">
    <link rel="icon" type="logo/png" sizes="16x16" href="/Mitra Karsa Utama/assetsmku/Logomku.png">
    <link rel="apple-touch-icon" href="/Mitra Karsa Utama/assetsmku/Logomku.png">

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.5/font/bootstrap-icons.css" rel="stylesheet" />
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet" />

    <style>
        body {
            background: #f8f9fa;
            min-height: 100vh;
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

        /* Toggle button for mobile */
        .toggle-btn {
            display: none;
            background: #212529;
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

        /* Responsive */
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
        }

        /* Statistik cards */
        .stat-card {
            border-radius: 0.75rem;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.1);
            background: #fff;
            padding: 1.75rem 2rem;
            display: flex;
            align-items: center;
            gap: 1.5rem;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        .stat-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.15);
        }

        .stat-icon {
            font-size: 3.5rem;
            flex-shrink: 0;
        }

        .stat-info h5 {
            font-weight: 600;
            font-size: 1.1rem;
            color: #495057;
            margin-bottom: 0.25rem;
        }

        .stat-info h2 {
            font-weight: 700;
            font-size: 2.5rem;
            color: #212529;
            margin: 0;
        }
    </style>
</head>

<body>

    <!-- Toggle button for mobile -->
    <button class="toggle-btn" onclick="toggleSidebar()" aria-label="Toggle sidebar">
        <i class="bi bi-list"></i>
    </button>

    <!-- Sidebar -->
    <nav class="sidebar">
        <h4>Mitra Karsa Utama</h4>
        <a href="dashboard.php" class="active mb-2"><i class="bi bi-speedometer2 me-2"></i> Dashboard</a>
        <a href="pelamar.php" class="mb-2"><i class="bi bi-people-fill me-2"></i> Pelamar</a>
        <a href="lowongan.php" class="mb-2"><i class="bi bi-briefcase-fill me-2"></i> Lowongan</a>
        <a href="timeline.php" class="mb-2"><i class="bi bi-file-earmark-text-fill me-2"></i>About Us</a>

        <a href="gallery.php" class="mb-2"><i class="bi bi-image-fill me-2"></i> Gallery</a>
        <a href="client.php" class="mb-2"><i class="bi bi-building-fill me-2"></i>Client</a>
        <a href="news.php" class="mb-2"><i class="bi bi-newspaper me-2"></i> News</a>

        <div class="mt-auto">
            <a href="../auth/logout.php" class="text-danger" onclick="return confirm('Yakin ingin logout?')">
                <i class="bi bi-box-arrow-right me-2"></i> Logout
            </a>
        </div>
    </nav>

    <!-- Main content -->
    <main class="content">
        <h1 class="mb-4 fw-bold text-primary">Dashboard Admin Mitra-KU</h1>

        <div class="container-fluid px-4">

            <p>Selamat datang, <b><?= $_SESSION['username']; ?></b> 👋</p>

            <div class="row">
                <!-- Card Pelamar -->
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-primary text-white mb-4">
                        <div class="card-body">
                            <i class="fas fa-users"></i> Total Pelamar
                            <h3><?= number_format($totalPelamar); ?></h3>
                        </div>
                    </div>
                </div>
                <!-- Card Lowongan -->
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-success text-white mb-4">
                        <div class="card-body">
                            <i class="fas fa-briefcase"></i> Total Lowongan
                            <h3><?= number_format($totalLowongan); ?></h3>
                        </div>
                    </div>
                </div>
                <!-- Card Lamaran -->
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-warning text-white mb-4">
                        <div class="card-body">
                            <i class="fas fa-file-alt"></i> Total Lamaran
                            <h3><?= number_format($totalLamaran); ?></h3>
                        </div>
                    </div>
                </div>
                <!-- Card Client -->
                <div class="col-xl-3 col-md-6">
                    <div class="card bg-info text-white mb-4">
                        <div class="card-body">
                            <i class="fas fa-building"></i> Total Client
                            <h3><?= number_format($totalClient); ?></h3>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Grafik & Recent Activity -->
            <div class="row">
                <!-- Grafik -->
                <div class="col-lg-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-chart-bar"></i> Statistik Pelamar per Bulan
                        </div>
                        <div class="card-body">
                            <canvas id="pelamarChart" width="100%" height="50"></canvas>
                        </div>
                    </div>
                </div>

                <!-- Recent Activity -->
                <div class="col-lg-6">
                    <div class="card mb-4">
                        <div class="card-header">
                            <i class="fas fa-clock"></i> Pelamar Terbaru
                        </div>
                        <div class="card-body">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Nama</th>
                                        <th>Email</th>
                                        <th>Tanggal</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php while ($row = $recentPelamar->fetch_assoc()) { ?>
                                        <tr>
                                            <td><?= htmlspecialchars($row['nama']); ?></td>
                                            <td><?= htmlspecialchars($row['email']); ?></td>
                                            <td><?= date("d-m-Y", strtotime($row['created_at'])); ?></td>
                                        </tr>
                                    <?php } ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Chart.js -->
        <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
        <script>
            const ctx = document.getElementById('pelamarChart');
            new Chart(ctx, {
                type: 'line',
                data: {
                    labels: ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun'], // bisa diganti query dinamis
                    datasets: [{
                        label: 'Jumlah Pelamar',
                        data: [12, 19, 3, 5, 2, 3], // ini dummy, nanti diganti query PHP
                        borderColor: 'rgba(75, 192, 192, 1)',
                        backgroundColor: 'rgba(75, 192, 192, 0.2)',
                        fill: true,
                        tension: 0.3
                    }]
                },
                options: {
                    responsive: true,
                    plugins: {
                        legend: {
                            position: 'top'
                        }
                    }
                }
            });
        </script>

    </main>

    <script>
        function toggleSidebar() {
            document.querySelector('.sidebar').classList.toggle('active');
        }
    </script>
</body>