<?php
require_once 'config.php';

// Hitung statistik
$total_customers = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM customers"))['total'];
$total_layanan = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM layanan"))['total'];
$total_booking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM booking"))['total'];
$pending_booking = mysqli_fetch_assoc(mysqli_query($conn, "SELECT COUNT(*) as total FROM booking WHERE status='pending'"))['total'];
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - Sistem Booking Salon</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar a {
            color: white;
            text-decoration: none;
            padding: 12px 20px;
            display: block;
            transition: all 0.3s;
        }
        .sidebar a:hover, .sidebar a.active {
            background: rgba(255,255,255,0.2);
            border-radius: 5px;
        }
        .stat-card {
            border-radius: 15px;
            transition: transform 0.3s;
        }
        .stat-card:hover {
            transform: translateY(-5px);
        }
        .navbar-custom {
            background: white;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }
    </style>
</head>
<body class="bg-light">
    <div class="container-fluid">
        <div class="row">
            <!-- Sidebar -->
            <div class="col-md-2 sidebar p-3">
                <h4 class="text-white mb-4"><i class="bi bi-scissors"></i> Salon Booking</h4>
                <nav>
                    <a href="index.php" class="active"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <a href="customers.php"><i class="bi bi-people"></i> Data Customers</a>
                    <a href="layanan.php"><i class="bi bi-list-check"></i> Data Layanan</a>
                    <a href="booking.php"><i class="bi bi-calendar-check"></i> Data Booking</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-0">
                <!-- Navbar -->
                <nav class="navbar navbar-custom px-4">
                    <span class="navbar-brand mb-0 h1">Dashboard</span>
                    <span class="text-muted"><i class="bi bi-clock"></i> <?= date('d F Y, H:i') ?></span>
                </nav>

                <!-- Content -->
                <div class="container-fluid p-4">
                    <h2 class="mb-4">Selamat Datang di Sistem Booking Salon</h2>
                    
                    <!-- Statistik Cards -->
                    <div class="row g-4 mb-4">
                        <div class="col-md-3">
                            <div class="card stat-card bg-primary text-white border-0 shadow">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">Total Customers</h6>
                                            <h2 class="mb-0"><?= $total_customers ?></h2>
                                        </div>
                                        <i class="bi bi-people" style="font-size: 3rem; opacity: 0.5;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card stat-card bg-success text-white border-0 shadow">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">Total Layanan</h6>
                                            <h2 class="mb-0"><?= $total_layanan ?></h2>
                                        </div>
                                        <i class="bi bi-list-check" style="font-size: 3rem; opacity: 0.5;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card stat-card bg-info text-white border-0 shadow">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">Total Booking</h6>
                                            <h2 class="mb-0"><?= $total_booking ?></h2>
                                        </div>
                                        <i class="bi bi-calendar-check" style="font-size: 3rem; opacity: 0.5;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-md-3">
                            <div class="card stat-card bg-warning text-white border-0 shadow">
                                <div class="card-body">
                                    <div class="d-flex justify-content-between align-items-center">
                                        <div>
                                            <h6 class="mb-1">Pending Booking</h6>
                                            <h2 class="mb-0"><?= $pending_booking ?></h2>
                                        </div>
                                        <i class="bi bi-clock-history" style="font-size: 3rem; opacity: 0.5;"></i>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Booking Terbaru -->
                    <div class="card shadow border-0">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-calendar-event"></i> Booking Terbaru</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover">
                                    <thead class="table-light">
                                        <tr>
                                            <th>ID</th>
                                            <th>Customer</th>
                                            <th>Layanan</th>
                                            <th>Tanggal & Waktu</th>
                                            <th>Status</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                        $query = "SELECT b.*, c.nama as customer_nama, l.nama_layanan 
                                                  FROM booking b
                                                  JOIN customers c ON b.customer_id = c.id
                                                  JOIN layanan l ON b.layanan_id = l.id
                                                  ORDER BY b.created_at DESC LIMIT 5";
                                        $result = mysqli_query($conn, $query);
                                        
                                        while($row = mysqli_fetch_assoc($result)) {
                                            $badge_class = [
                                                'pending' => 'warning',
                                                'confirmed' => 'info',
                                                'completed' => 'success',
                                                'cancelled' => 'danger'
                                            ];
                                            ?>
                                            <tr>
                                                <td><?= $row['id'] ?></td>
                                                <td><?= $row['customer_nama'] ?></td>
                                                <td><?= $row['nama_layanan'] ?></td>
                                                <td><?= format_tanggal($row['tanggal_booking']) ?>, <?= date('H:i', strtotime($row['waktu_booking'])) ?></td>
                                                <td><span class="badge bg-<?= $badge_class[$row['status']] ?>"><?= ucfirst($row['status']) ?></span></td>
                                            </tr>
                                        <?php } ?>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>