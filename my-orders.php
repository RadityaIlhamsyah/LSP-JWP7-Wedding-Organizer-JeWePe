// my-orders.php

<?php
session_start();

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$page_title = "Pesanan Saya";
include 'includes/header.php';
include 'config/database.php';

// Get user orders
$database = new Database();
$db = $database->getConnection();

$query = "SELECT o.*, c.package_name, c.price FROM tb_order o 
          JOIN tb_catalogues c ON o.catalogue_id = c.catalogue_id 
          WHERE o.user_id = ? ORDER BY o.created_at DESC";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $_SESSION['user_id']);
$stmt->execute();
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-5">
    <h1 class="section-title">Pesanan Saya</h1>
    
    <?php if (!empty($orders)): ?>
    <div class="row">
        <?php foreach ($orders as $order): ?>
        <div class="col-md-6 mb-4">
            <div class="card">
                <div class="card-body">
                    <div class="d-flex justify-content-between align-items-start mb-3">
                        <h5 class="card-title"><?php echo htmlspecialchars($order['package_name']); ?></h5>
                        <span class="order-status status-<?php echo $order['status']; ?>">
                            <?php echo $order['status'] == 'requested' ? 'Menunggu' : 'Disetujui'; ?>
                        </span>
                    </div>
                    
                    <div class="mb-2">
                        <strong>Harga:</strong> Rp <?php echo number_format($order['price'], 0, ',', '.'); ?>
                    </div>
                    <div class="mb-2">
                        <strong>Tanggal Pernikahan:</strong> <?php echo date('d F Y', strtotime($order['wedding_date'])); ?>
                    </div>
                    <div class="mb-2">
                        <strong>Tanggal Pesan:</strong> <?php echo date('d F Y', strtotime($order['created_at'])); ?>
                    </div>
                    <div class="mb-3">
                        <strong>Kontak:</strong> <?php echo htmlspecialchars($order['phone_number']); ?>
                    </div>
                    
                    <?php if ($order['status'] == 'approved'): ?>
                    <div class="alert alert-success">
                        <i class="fas fa-check-circle me-2"></i>
                        Pesanan Anda telah disetujui! Kami akan menghubungi Anda segera.
                    </div>
                    <?php else: ?>
                    <div class="alert alert-warning">
                        <i class="fas fa-clock me-2"></i>
                        Pesanan Anda sedang diproses. Mohon tunggu konfirmasi dari kami.
                    </div>
                    <?php endif; ?>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    <?php else: ?>
    <div class="text-center py-5">
        <i class="fas fa-shopping-cart fa-3x text-muted mb-3"></i>
        <h4 class="text-muted">Belum ada pesanan</h4>
        <p class="text-muted">Anda belum melakukan pemesanan paket wedding.</p>
        <a href="packages.php" class="btn btn-primary">
            <i class="fas fa-shopping-cart me-2"></i>Lihat Paket
        </a>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>