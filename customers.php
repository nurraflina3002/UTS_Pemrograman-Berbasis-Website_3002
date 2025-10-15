<?php
require_once 'config.php';

// CREATE - Tambah Customer
if(isset($_POST['tambah'])) {
    $nama = clean_input($_POST['nama']);
    $email = clean_input($_POST['email']);
    $telepon = clean_input($_POST['telepon']);
    $alamat = clean_input($_POST['alamat']);
    
    $query = "INSERT INTO customers (nama, email, telepon, alamat) VALUES ('$nama', '$email', '$telepon', '$alamat')";
    if(mysqli_query($conn, $query)) {
        $success = "Customer berhasil ditambahkan!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// UPDATE - Edit Customer
if(isset($_POST['edit'])) {
    $id = clean_input($_POST['id']);
    $nama = clean_input($_POST['nama']);
    $email = clean_input($_POST['email']);
    $telepon = clean_input($_POST['telepon']);
    $alamat = clean_input($_POST['alamat']);
    
    $query = "UPDATE customers SET nama='$nama', email='$email', telepon='$telepon', alamat='$alamat' WHERE id=$id";
    if(mysqli_query($conn, $query)) {
        $success = "Customer berhasil diupdate!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// DELETE - Hapus Customer
if(isset($_GET['delete'])) {
    $id = clean_input($_GET['delete']);
    $query = "DELETE FROM customers WHERE id=$id";
    if(mysqli_query($conn, $query)) {
        $success = "Customer berhasil dihapus!";
    } else {
        $error = "Error: " . mysqli_error($conn);
    }
}

// READ - Ambil data customer untuk edit
$edit_customer = null;
if(isset($_GET['edit'])) {
    $id = clean_input($_GET['edit']);
    $result = mysqli_query($conn, "SELECT * FROM customers WHERE id=$id");
    $edit_customer = mysqli_fetch_assoc($result);
}

// READ - Ambil semua data customers
$customers = mysqli_query($conn, "SELECT * FROM customers ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Data Customers - Sistem Booking Salon</title>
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
                    <a href="customers.php" class="active"><i class="bi bi-people"></i> Data Customers</a>
                    <a href="layanan.php"><i class="bi bi-list-check"></i> Data Layanan</a>
                    <a href="booking.php"><i class="bi bi-calendar-check"></i> Data Booking</a>
                </nav>
            </div>

            <!-- Main Content -->
            <div class="col-md-10 p-0">
                <!-- Navbar -->
                <nav class="navbar navbar-custom px-4">
                    <span class="navbar-brand mb-0 h1">Data Customers</span>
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

                    <!-- Form Tambah/Edit Customer -->
                    <div class="card shadow border-0 mb-4">
                        <div class="card-header bg-primary text-white">
                            <h5 class="mb-0">
                                <i class="bi bi-<?= $edit_customer ? 'pencil-square' : 'plus-circle' ?>"></i> 
                                <?= $edit_customer ? 'Edit Customer' : 'Tambah Customer Baru' ?>
                            </h5>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <?php if($edit_customer): ?>
                                    <input type="hidden" name="id" value="<?= $edit_customer['id'] ?>">
                                <?php endif; ?>
                                
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label">Nama Lengkap *</label>
                                        <input type="text" name="nama" class="form-control" 
                                               value="<?= $edit_customer['nama'] ?? '' ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Email *</label>
                                        <input type="email" name="email" class="form-control" 
                                               value="<?= $edit_customer['email'] ?? '' ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Nomor Telepon *</label>
                                        <input type="text" name="telepon" class="form-control" 
                                               value="<?= $edit_customer['telepon'] ?? '' ?>" required>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label">Alamat</label>
                                        <textarea name="alamat" class="form-control" rows="1"><?= $edit_customer['alamat'] ?? '' ?></textarea>
                                    </div>
                                    <div class="col-12">
                                        <button type="submit" name="<?= $edit_customer ? 'edit' : 'tambah' ?>" 
                                                class="btn btn-<?= $edit_customer ? 'warning' : 'primary' ?>">
                                            <i class="bi bi-save"></i> <?= $edit_customer ? 'Update' : 'Simpan' ?>
                                        </button>
                                        <?php if($edit_customer): ?>
                                            <a href="customers.php" class="btn btn-secondary">
                                                <i class="bi bi-x-circle"></i> Batal
                                            </a>
                                        <?php endif; ?>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>

                    <!-- Tabel Data Customers -->
                    <div class="card shadow border-0">
                        <div class="card-header bg-white">
                            <h5 class="mb-0"><i class="bi bi-table"></i> Daftar Customers</h5>
                        </div>
                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-hover table-striped">
                                    <thead class="table-dark">
                                        <tr>
                                            <th>ID</th>
                                            <th>Nama</th>
                                            <th>Email</th>
                                            <th>Telepon</th>
                                            <th>Alamat</th>
                                            <th>Terdaftar</th>
                                            <th>Aksi</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php while($row = mysqli_fetch_assoc($customers)): ?>
                                        <tr>
                                            <td><?= $row['id'] ?></td>
                                            <td><strong><?= $row['nama'] ?></strong></td>
                                            <td><?= $row['email'] ?></td>
                                            <td><?= $row['telepon'] ?></td>
                                            <td><?= $row['alamat'] ?: '-' ?></td>
                                            <td><?= date('d/m/Y', strtotime($row['created_at'])) ?></td>
                                            <td>
                                                <a href="?edit=<?= $row['id'] ?>" class="btn btn-warning btn-sm">
                                                    <i class="bi bi-pencil"></i>
                                                </a>
                                                <a href="?delete=<?= $row['id'] ?>" class="btn btn-danger btn-sm" 
                                                   onclick="return confirm('Yakin ingin menghapus customer ini?')">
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