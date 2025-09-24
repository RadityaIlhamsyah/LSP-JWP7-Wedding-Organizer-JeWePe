// packages.php

<?php
session_start();
$page_title = "Paket Wedding";
include 'includes/header.php';
include 'config/database.php';

// Get all published packages
$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM tb_catalogues WHERE status_publish = 'Y' ORDER BY created_at DESC";
$stmt = $db->prepare($query);
$stmt->execute();
$packages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<div class="container py-5">
    <h1 class="section-title">Paket Wedding</h1>
    
    <div class="row">
        <?php foreach ($packages as $package): ?>
        <div class="col-md-4 mb-4">
            <div class="card package-card h-100">
                <img src="<?php echo !empty($package['images']) ? 'uploads/' . $package['images'] : 'https://images.pexels.com/photos/1444442/pexels-photo-1444442.jpeg?auto=compress&cs=tinysrgb&w=800'; ?>" 
                     class="card-img-top" alt="<?php echo htmlspecialchars($package['package_name']); ?>">
                <div class="card-body d-flex flex-column">
                    <h5 class="card-title"><?php echo htmlspecialchars($package['package_name']); ?></h5>
                    <p class="card-text flex-grow-1"><?php echo htmlspecialchars($package['description']); ?></p>
                    <div class="price-tag mb-3">Rp <?php echo number_format($package['price'], 0, ',', '.'); ?></div>
                    <a href="package-detail.php?id=<?php echo $package['catalogue_id']; ?>" class="btn btn-primary">
                        <i class="fas fa-shopping-cart me-2"></i>Pesan Sekarang
                    </a>
                </div>
            </div>
        </div>
        <?php endforeach; ?>
    </div>
    
    <?php if (empty($packages)): ?>
    <div class="text-center py-5">
        <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
        <h4 class="text-muted">Belum ada paket yang tersedia</h4>
        <p class="text-muted">Silakan kembali lagi nanti.</p>
    </div>
    <?php endif; ?>
</div>

<?php include 'includes/footer.php'; ?>