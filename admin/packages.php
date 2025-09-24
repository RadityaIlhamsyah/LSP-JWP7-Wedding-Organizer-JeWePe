// admin/packages.php

<?php
session_start();

// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

$page_title = "Kelola Paket";
include '../includes/header.php';
include '../config/database.php';

$database = new Database();
$db = $database->getConnection();

$success = '';
$error = '';

// Handle form submissions
if ($_POST) {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'add':
                $package_name = trim($_POST['package_name']);
                $description = trim($_POST['description']);
                $price = $_POST['price'];
                $status_publish = $_POST['status_publish'];
                $created_at = date('Y-m-d H:i:s');
                
                // Handle file upload
                $images = '';
                if (isset($_FILES['images']) && $_FILES['images']['error'] == 0) {
                    $upload_dir = '../uploads/';
                    if (!file_exists($upload_dir)) {
                        mkdir($upload_dir, 0777, true);
                    }
                    
                    $file_extension = pathinfo($_FILES['images']['name'], PATHINFO_EXTENSION);
                    $images = time() . '_' . uniqid() . '.' . $file_extension;
                    $upload_path = $upload_dir . $images;
                    
                    if (!move_uploaded_file($_FILES['images']['tmp_name'], $upload_path)) {
                        $images = '';
                    }
                }
                
                $query = "INSERT INTO tb_catalogues (images, package_name, description, price, status_publish, user_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)";
                $stmt = $db->prepare($query);
                $stmt->bindParam(1, $images);
                $stmt->bindParam(2, $package_name);
                $stmt->bindParam(3, $description);
                $stmt->bindParam(4, $price);
                $stmt->bindParam(5, $status_publish);
                $stmt->bindParam(6, $_SESSION['admin_id']);
                $stmt->bindParam(7, $created_at);
                
                if ($stmt->execute()) {
                    $success = "Paket berhasil ditambahkan!";
                } else {
                    $error = "Gagal menambahkan paket!";
                }
                break;
                
            case 'delete':
                $catalogue_id = $_POST['catalogue_id'];
                
                // Get image filename to delete
                $query = "SELECT images FROM tb_catalogues WHERE catalogue_id = ?";
                $stmt = $db->prepare($query);
                $stmt->bindParam(1, $catalogue_id);
                $stmt->execute();
                $package = $stmt->fetch(PDO::FETCH_ASSOC);
                
                // Delete package
                $query = "DELETE FROM tb_catalogues WHERE catalogue_id = ?";
                $stmt = $db->prepare($query);
                $stmt->bindParam(1, $catalogue_id);
                
                if ($stmt->execute()) {
                    // Delete image file
                    if (!empty($package['images']) && file_exists('../uploads/' . $package['images'])) {
                        unlink('../uploads/' . $package['images']);
                    }
                    $success = "Paket berhasil dihapus!";
                } else {
                    $error = "Gagal menghapus paket!";
                }
                break;
        }
    }
}

// Get all packages
$query = "SELECT * FROM tb_catalogues ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$packages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container-fluid">
    <div class="row">
        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 px-0">
            <div class="admin-sidebar">
                <div class="p-3">
                    <h5 class="text-white mb-4">
                        <i class="fas fa-user-shield me-2"></i>Admin Panel
                    </h5>
                    <nav class="nav flex-column">
                        <a class="nav-link" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                        <a class="nav-link active" href="packages.php">
                            <i class="fas fa-box me-2"></i>Kelola Paket
                        </a>
                        <a class="nav-link" href="orders.php">
                            <i class="fas fa-shopping-cart me-2"></i>Kelola Pesanan
                        </a>
                        <a class="nav-link" href="../index.php">
                            <i class="fas fa-home me-2"></i>Kembali ke Website
                        </a>
                    </nav>
                </div>
            </div>
        </div>
        
        <!-- Main Content -->
        <div class="col-md-9 col-lg-10">
            <div class="p-4">
                <div class="d-flex justify-content-between align-items-center mb-4">
                    <h1>Kelola Paket</h1>
                    <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#addPackageModal">
                        <i class="fas fa-plus me-2"></i>Tambah Paket
                    </button>
                </div>
                
                <?php if (!empty($success)): ?>
                <div class="alert alert-success"><?php echo $success; ?></div>
                <?php endif; ?>
                
                <?php if (!empty($error)): ?>
                <div class="alert alert-danger"><?php echo $error; ?></div>
                <?php endif; ?>
                
                <div class="card">
                    <div class="card-body">
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Gambar</th>
                                        <th>Nama Paket</th>
                                        <th>Harga</th>
                                        <th>Status</th>
                                        <th>Tanggal Dibuat</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($packages as $package): ?>
                                    <tr>
                                        <td><?php echo $package['catalogue_id']; ?></td>
                                        <td>
                                            <?php if (!empty($package['images'])): ?>
                                            <img src="../uploads/<?php echo $package['images']; ?>" alt="Package" style="width: 50px; height: 50px; object-fit: cover;" class="rounded">
                                            <?php else: ?>
                                            <div class="bg-light rounded d-flex align-items-center justify-content-center" style="width: 50px; height: 50px;">
                                                <i class="fas fa-image text-muted"></i>
                                            </div>
                                            <?php endif; ?>
                                        </td>
                                        <td><?php echo htmlspecialchars($package['package_name']); ?></td>
                                        <td>Rp <?php echo number_format($package['price'], 0, ',', '.'); ?></td>
                                        <td>
                                            <span class="badge <?php echo $package['status_publish'] == 'Y' ? 'bg-success' : 'bg-secondary'; ?>">
                                                <?php echo $package['status_publish'] == 'Y' ? 'Aktif' : 'Tidak Aktif'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y', strtotime($package['created_at'])); ?></td>
                                        <td>
                                            <form method="POST" style="display: inline;" onsubmit="return confirmDelete()">
                                                <input type="hidden" name="action" value="delete">
                                                <input type="hidden" name="catalogue_id" value="<?php echo $package['catalogue_id']; ?>">
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        
                        <?php if (empty($packages)): ?>
                        <div class="text-center py-4">
                            <p class="text-muted">Belum ada paket yang tersedia.</p>
                        </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Package Modal -->
<div class="modal fade" id="addPackageModal" tabindex="-1">
    <div class="modal-dialog modal-lg">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tambah Paket Baru</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" enctype="multipart/form-data" class="needs-validation" novalidate>
                <div class="modal-body">
                    <input type="hidden" name="action" value="add">
                    
                    <div class="mb-3">
                        <label for="package_name" class="form-label">Nama Paket</label>
                        <input type="text" class="form-control" id="package_name" name="package_name" required>
                        <div class="invalid-feedback">Nama paket harus diisi!</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="description" class="form-label">Deskripsi</label>
                        <textarea class="form-control" id="description" name="description" rows="4" required></textarea>
                        <div class="invalid-feedback">Deskripsi harus diisi!</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="price" class="form-label">Harga</label>
                        <input type="number" class="form-control" id="price" name="price" min="0" required>
                        <div class="invalid-feedback">Harga harus diisi!</div>
                    </div>
                    
                    <div class="mb-3">
                        <label for="images" class="form-label">Gambar</label>
                        <input type="file" class="form-control" id="images" name="images" accept="image/*">
                    </div>
                    
                    <div class="mb-3">
                        <label for="status_publish" class="form-label">Status</label>
                        <select class="form-select" id="status_publish" name="status_publish" required>
                            <option value="">Pilih Status</option>
                            <option value="Y">Aktif</option>
                            <option value="N">Tidak Aktif</option>
                        </select>
                        <div class="invalid-feedback">Status harus dipilih!</div>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Simpan</button>
                </div>
            </form>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>