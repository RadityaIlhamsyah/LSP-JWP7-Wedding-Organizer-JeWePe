// admin/dashboard.php

<?php
session_start();


// Check if admin is logged in
if (!isset($_SESSION['admin_id'])) {
    header("Location: ../login.php");
    exit();
}

$page_title = "Dashboard Admin";
include '../includes/header.php';
include '../config/database.php';

// Get statistics
$database = new Database();
$db = $database->getConnection();

// Total packages
$query = "SELECT COUNT(*) as total FROM tb_catalogues";
$stmt = $db->prepare($query);
$stmt->execute();
$total_packages = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Total orders
$query = "SELECT COUNT(*) as total FROM tb_order";
$stmt = $db->prepare($query);
$stmt->execute();
$total_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Pending orders
$query = "SELECT COUNT(*) as total FROM tb_order WHERE status = 'requested'";
$stmt = $db->prepare($query);
$stmt->execute();
$pending_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Approved orders
$query = "SELECT COUNT(*) as total FROM tb_order WHERE status = 'approved'";
$stmt = $db->prepare($query);
$stmt->execute();
$approved_orders = $stmt->fetch(PDO::FETCH_ASSOC)['total'];

// Recent orders
$query = "SELECT o.*, c.package_name FROM tb_order o 
          JOIN tb_catalogues c ON o.catalogue_id = c.catalogue_id 
          ORDER BY o.created_at DESC LIMIT 5";
$stmt = $db->prepare($query);
$stmt->execute();
$recent_orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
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
                        <a class="nav-link active" href="dashboard.php">
                            <i class="fas fa-tachometer-alt me-2"></i>Dashboard
                        </a>
                        <a class="nav-link" href="packages.php">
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
                <h1 class="mb-4">Dashboard</h1>
                
                <!-- Statistics Cards -->
                <div class="row mb-4">
                    <div class="col-md-3 mb-3">
                        <div class="stats-card">
                            <div class="mb-2">
                                <i class="fas fa-box fa-2x"></i>
                            </div>
                            <h3><?php echo $total_packages; ?></h3>
                            <p class="mb-0">Total Paket</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card info">
                            <div class="mb-2">
                                <i class="fas fa-shopping-cart fa-2x"></i>
                            </div>
                            <h3><?php echo $total_orders; ?></h3>
                            <p class="mb-0">Total Pesanan</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card warning">
                            <div class="mb-2">
                                <i class="fas fa-clock fa-2x"></i>
                            </div>
                            <h3><?php echo $pending_orders; ?></h3>
                            <p class="mb-0">Menunggu Persetujuan</p>
                        </div>
                    </div>
                    <div class="col-md-3 mb-3">
                        <div class="stats-card success">
                            <div class="mb-2">
                                <i class="fas fa-check-circle fa-2x"></i>
                            </div>
                            <h3><?php echo $approved_orders; ?></h3>
                            <p class="mb-0">Pesanan Disetujui</p>
                        </div>
                    </div>
                </div>
                
                <!-- Recent Orders -->
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Pesanan Terbaru</h5>
                    </div>
                    <div class="card-body">
                        <?php if (!empty($recent_orders)): ?>
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>ID</th>
                                        <th>Nama</th>
                                        <th>Paket</th>
                                        <th>Tanggal Wedding</th>
                                        <th>Status</th>
                                        <th>Tanggal Pesan</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    <?php foreach ($recent_orders as $order): ?>
                                    <tr>
                                        <td>#<?php echo $order['order_id']; ?></td>
                                        <td><?php echo htmlspecialchars($order['name']); ?></td>
                                        <td><?php echo htmlspecialchars($order['package_name']); ?></td>
                                        <td><?php echo date('d/m/Y', strtotime($order['wedding_date'])); ?></td>
                                        <td>
                                            <span class="order-status status-<?php echo $order['status']; ?>">
                                                <?php echo $order['status'] == 'requested' ? 'Menunggu' : 'Disetujui'; ?>
                                            </span>
                                        </td>
                                        <td><?php echo date('d/m/Y', strtotime($order['created_at'])); ?></td>
                                    </tr>
                                    <?php endforeach; ?>
                                </tbody>
                            </table>
                        </div>
                        <?php else: ?>
                        <p class="text-muted text-center">Belum ada pesanan.</p>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include '../includes/footer.php'; ?>