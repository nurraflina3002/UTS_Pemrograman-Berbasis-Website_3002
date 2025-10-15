<?php
require_once 'config.php';

// CREATE - Tambah Booking
if(isset($_POST['tambah'])) {
    $customer_id = clean_input($_POST['customer_id']);
    $layanan_id = clean_input($_POST['layanan_id']);
    $tanggal_booking = clean_input($_POST['tanggal_booking']);
    $waktu_booking = clean_input($_POST['waktu_booking']);
    $status = clean_input($_POST['status']);
    $catatan = clean_input($_POST['catatan']);
    
    $query = "INSERT INTO booking (customer_id, layanan_id, tanggal_booking, waktu_booking, status, catatan) 
              VALUES ('$customer_id', '$layanan_id', '$tanggal_booking', '$waktu_booking', '$status', '$catatan')";
    if(mysqli_query($conn, $query)) {
        $success = "Booking berhasil ditambahkan!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// UPDATE - Edit Booking
if(isset($_POST['edit'])) {
    $id = clean_input($_POST['id']);
    $customer_id = clean_input($_POST['customer_id']);
    $layanan_id = clean_input($_POST['layanan_id']);
    $tanggal_booking = clean_input($_POST['tanggal_booking']);
    $waktu_booking = clean_input($_POST['waktu_booking']);
    $status = clean_input($_POST['status']);
    $catatan = clean_input($_POST['catatan']);
    
    $query = "UPDATE booking SET customer_id='$customer_id', layanan_id='$layanan_id', 
              tanggal_booking='$tanggal_booking', waktu_booking='$waktu_booking', 
              status='$status', catatan='$catatan' WHERE id=$id";
    if(mysqli_query($conn, $query)) {
        $success = "Booking berhasil diupdate!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// DELETE - Hapus Booking
if(isset($_GET['delete'])) {
    $id = clean_input($_GET['delete']);
    $query = "DELETE FROM booking WHERE id=$id";
    if(mysqli_query($conn, $query)) {
        $success = "Booking berhasil dihapus!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// READ - Ambil data booking untuk edit
$edit_booking = null;
if(isset($_GET['edit'])) {
    $id = clean_input($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM booking WHERE id=$id");
    $edit_booking = mysqli_fetch_assoc($result);
}

// READ - Ambil semua data booking dengan JOIN
$booking = mysqli_query($conn, "SELECT b.*, c.nama as customer_nama, l.nama_layanan, l.harga, l.durasi
                                 FROM booking b
                                 JOIN customers c ON b.customer_id = c.id
                                 JOIN layanan l ON b.layanan_id = l.id
                                 ORDER BY b.tanggal_booking DESC, b.waktu_booking DESC");

// Ambil data customers dan layanan untuk dropdown
$customers_list = mysqli_query($conn, "SELECT id, nama, email FROM customers ORDER BY nama");
$layanan_list = mysqli_query($conn, "SELECT id, nama_layanan, harga, durasi FROM layanan ORDER BY nama_layanan");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Booking - Sistem Booking Salon</title>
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
                    <a href="index.php"><i class="bi bi-speedometer2"></i> Dashboard</a>
                    <a href="customers.php"><i class="bi bi-people"></i> Data Customers</a>
                    <a href="layanan.php"><i class="bi bi-list-check"></i> Data Layanan</a>
                    <a href="booking.php" class="active"><i class="bi bi-calendar-check"></i> Data Booking</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-0">
                <!-- Navbar -->
                <nav class="navbar navbar-custom px-4">
                    <span class="navbar-brand mb-0 h1">Data Booking</span>
                    <a href="index.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left"></i> Kembali</a>
                </nav>

                <!-- Content -->
                <div class="container-fluid p-4">
                    <?php if(isset($success)): ?>
                        <div class="alert alert-success alert-dismissible fade show" role="alert">
                            <i class="bi bi-check-circle"></i> <?= $success ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>
                    
                    <?php if(isset($error)): ?>
                        <div class="alert alert-danger alert-dismissible fade show" role="alert">
                            <i class="bi bi-exclamation-circle"></i> <?= $error ?>
                            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                        </div>
                    <?php endif; ?>

                    <!-- Form Tambah/Edit Booking -->
                    <div class="card shadow border-0 mb-4">
                        <div class="card-header bg-info text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-<?= $edit_booking ? 'pencil-square' : 'plus-circle' ?>"></i> 
                                <?= $edit_booking ? 'Edit Booking' : 'Tambah Booking Baru' ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <?php if($edit_booking): ?>
                                    <input type="hidden" name="id" value="<?= $edit_booking['id'] ?>">
                                <?php endif; ?>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Customer *</label>
                                        <select name="customer_id" class="form-select" required>
                                            <option value="">-- Pilih Customer --</option>
                                            <?php 
                                            mysqli_data_seek($customers_list, 0);
                                            while($c = mysqli_fetch_assoc($customers_list)): 
                                            ?>
                                                <option value="<?= $c['id'] ?>" 
                                                    <?= ($edit_booking && $edit_booking['customer_id'] == $c['id']) ? 'selected' : '' ?>>
                                                    <?= $c['nama'] ?> (<?= $c['email'] ?>)
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Layanan *</label>
                                        <select name="layanan_id" class="form-select" required>
                                            <option value="">-- Pilih Layanan --</option>
                                            <?php 
                                            mysqli_data_seek($layanan_list, 0);
                                            while($l = mysqli_fetch_assoc($layanan_list)): 
                                            ?>
                                                <option value="<?= $l['id'] ?>" 
                                                    <?= ($edit_booking && $edit_booking['layanan_id'] == $l['id']) ? 'selected' : '' ?>>
                                                    <?= $l['nama_layanan'] ?> - <?= format_rupiah($l['harga']) ?> (<?= $l['durasi'] ?> menit)
                                                </option>
                                            <?php endwhile; ?>
                                        </select>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Tanggal Booking *</label>
                                        <input type="date" name="tanggal_booking" class="form-control" 
                                               value="<?= $edit_booking['tanggal_booking'] ?? '' ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Waktu Booking *</label>
                                        <input type="time" name="waktu_booking" class="form-control" 
                                               value="<?= $edit_booking['waktu_booking'] ?? '' ?>" required>
                                    </div>
                                    <div class="col-md-4">
                                        <label class="form-label">Status *</label>
                                        <select name="status" class="form-select" required>
                                            <option value="pending" <?= ($edit_booking && $edit_booking['status'] == 'pending') ? 'selected' : '' ?>>Pending</option>
                                            <option value="confirmed" <?= ($edit_booking && $edit_booking['status'] == 'confirmed') ? 'selected' : '' ?>>Confirmed</option>
                                            <option value="completed" <?= ($edit_booking && $edit_booking['status'] == 'completed') ? 'selected' : '' ?>>Completed</option>
                                            <option value="cancelled" <?= ($edit_booking && $edit_booking['status'] == 'cancelled') ? 'selected' : '' ?>>Cancelled</option>
                                        </select>
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Catatan</label>
                                        <textarea name="catatan" class="form-control" rows="2"><?= $edit_booking['catatan'] ?? '' ?></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" name="<?= $edit_booking ? 'edit' : 'tambah' ?>" 
                                                class="btn btn-<?= $edit_booking ? 'warning' : 'info' ?>">
                                            <i class="bi bi-save"></i> <?= $edit_booking ? 'Update' : 'Simpan' ?>
                                        </button>
                                        <?php if($edit_booking): ?>
                                            <a href="booking.php" class="btn btn-secondary">
                                                <i class="bi bi-x-circle"></i> Batal
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Tabel Data Booking -->
                    <div class="card shadow border-0">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-table"></i> Daftar Booking</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Customer</th>
                                            <th>Layanan</th>
                                            <th>Tanggal</th>
                                            <th>Waktu</th>
                                            <th>Durasi</th>
                                            <th>Harga</th>
                                            <th>Status</th>
                                            <th>Catatan</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = mysqli_fetch_assoc($booking)): 
                                            $badge_class = [
                                                'pending' => 'warning',
                                                'confirmed' => 'info',
                                                'completed' => 'success',
                                                'cancelled' => 'danger'
                                            ];
                                        ?>
                                        <tr>
                                            <td><?= $row['id'] ?></td>
                                            <td><strong><?= $row['customer_nama'] ?></strong></td>
                                            <td><?= $row['nama_layanan'] ?></td>
                                            <td><?= date('d/m/Y', strtotime($row['tanggal_booking'])) ?></td>
                                            <td><?= date('H:i', strtotime($row['waktu_booking'])) ?></td>
                                            <td><?= $row['durasi'] ?> menit</td>
                                            <td><?= format_rupiah($row['harga']) ?></td>
                                            <td><span class="badge bg-<?= $badge_class[$row['status']] ?>"><?= ucfirst($row['status']) ?></span></td>
                                            <td><?= $row['catatan'] ?: '-' ?></td>
                                            <td>
                                                <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Yakin ingin menghapus booking ini?')">
                                                    <i class="bi bi-trash"></i>
                                                </a>
                                            </td>
                                        </tr>
                                        <?php endwhile; ?>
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