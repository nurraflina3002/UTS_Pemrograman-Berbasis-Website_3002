<?php
require_once 'config.php';

// CREATE - Tambah Layanan
if(isset($_POST['tambah'])) {
    $nama_layanan = clean_input($_POST['nama_layanan']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $harga = clean_input($_POST['harga']);
    $durasi = clean_input($_POST['durasi']);
    
    $query = "INSERT INTO layanan (nama_layanan, deskripsi, harga, durasi) 
              VALUES ('$nama_layanan', '$deskripsi', '$harga', '$durasi')";
    if(mysqli_query($conn, $query)) {
        $success = "Layanan berhasil ditambahkan!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// UPDATE - Edit Layanan
if(isset($_POST['edit'])) {
    $id = clean_input($_POST['id']);
    $nama_layanan = clean_input($_POST['nama_layanan']);
    $deskripsi = clean_input($_POST['deskripsi']);
    $harga = clean_input($_POST['harga']);
    $durasi = clean_input($_POST['durasi']);
    
    $query = "UPDATE layanan SET nama_layanan='$nama_layanan', deskripsi='$deskripsi', 
              harga='$harga', durasi='$durasi' WHERE id=$id";
    if(mysqli_query($conn, $query)) {
        $success = "Layanan berhasil diupdate!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// DELETE - Hapus Layanan
if(isset($_GET['delete'])) {
    $id = clean_input($_GET['delete']);
    $query = "DELETE FROM layanan WHERE id=$id";
    if(mysqli_query($conn, $query)) {
        $success = "Layanan berhasil dihapus!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// READ - Ambil data layanan untuk edit
$edit_layanan = null;
if(isset($_GET['edit'])) {
    $id = clean_input($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM layanan WHERE id=$id");
    $edit_layanan = mysqli_fetch_assoc($result);
}

// READ - Ambil semua data layanan
$layanan = mysqli_query($conn, "SELECT * FROM layanan ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Layanan - Sistem Booking Salon</title>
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
                    <a href="layanan.php" class="active"><i class="bi bi-list-check"></i> Data Layanan</a>
                    <a href="booking.php"><i class="bi bi-calendar-check"></i> Data Booking</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-0">
                <!-- Navbar -->
                <nav class="navbar navbar-custom px-4">
                    <span class="navbar-brand mb-0 h1">Data Layanan</span>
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

                    <!-- Form Tambah/Edit Layanan -->
                    <div class="card shadow border-0 mb-4">
                        <div class="card-header bg-success text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-<?= $edit_layanan ? 'pencil-square' : 'plus-circle' ?>"></i> 
                                <?= $edit_layanan ? 'Edit Layanan' : 'Tambah Layanan Baru' ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <?php if($edit_layanan): ?>
                                    <input type="hidden" name="id" value="<?= $edit_layanan['id'] ?>">
                                <?php endif; ?>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Layanan *</label>
                                        <input type="text" name="nama_layanan" class="form-control" 
                                               value="<?= $edit_layanan['nama_layanan'] ?? '' ?>" required>
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Harga (Rp) *</label>
                                        <input type="number" name="harga" class="form-control" 
                                               value="<?= $edit_layanan['harga'] ?? '' ?>" required min="0" step="1000">
                                    </div>
                                    <div class="col-md-3">
                                        <label class="form-label">Durasi (Menit) *</label>
                                        <input type="number" name="durasi" class="form-control" 
                                               value="<?= $edit_layanan['durasi'] ?? '' ?>" required min="15" step="15">
                                    </div>
                                    <div class="col-12">
                                        <label class="form-label">Deskripsi</label>
                                        <textarea name="deskripsi" class="form-control" rows="3"><?= $edit_layanan['deskripsi'] ?? '' ?></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" name="<?= $edit_layanan ? 'edit' : 'tambah' ?>" 
                                                class="btn btn-<?= $edit_layanan ? 'warning' : 'success' ?>">
                                            <i class="bi bi-save"></i> <?= $edit_layanan ? 'Update' : 'Simpan' ?>
                                        </button>
                                        <?php if($edit_layanan): ?>
                                            <a href="layanan.php" class="btn btn-secondary">
                                                <i class="bi bi-x-circle"></i> Batal
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Tabel Data Layanan -->
                    <div class="card shadow border-0">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-table"></i> Daftar Layanan</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Nama Layanan</th>
                                            <th>Deskripsi</th>
                                            <th>Harga</th>
                                            <th>Durasi</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = mysqli_fetch_assoc($layanan)): ?>
                                        <tr>
                                            <td><?= $row['id'] ?></td>
                                            <td><strong><?= $row['nama_layanan'] ?></strong></td>
                                            <td><?= $row['deskripsi'] ?: '-' ?></td>
                                            <td><span class="badge bg-success"><?= format_rupiah($row['harga']) ?></span></td>
                                            <td><?= $row['durasi'] ?> menit</td>
                                            <td>
                                                <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Yakin ingin menghapus layanan ini?')">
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
</html