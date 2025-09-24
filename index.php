// index.php

<?php
session_start();
$page_title = "Beranda";
include 'includes/header.php';
include 'config/database.php';

// Get featured packages
$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM tb_catalogues WHERE status_publish = 'Y' ORDER BY created_at DESC LIMIT 3";
$stmt = $db->prepare($query);
$stmt->execute();
$featured_packages = $stmt->fetchAll(PDO::FETCH_ASSOC);
?>

<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <h1>Wujudkan Pernikahan Impian Anda</h1>
        <p class="lead">JeWePe Wedding Organizer menyediakan layanan pernikahan lengkap untuk membuat hari spesial Anda tak terlupakan</p>
        <a href="packages.php" class="btn btn-light btn-lg">
            <i class="fas fa-shopping-cart me-2"></i>Lihat Paket
        </a>
    </div>
</section>

<!-- Features Section -->
<section class="py-5 bg-light">
    <div class="container">
        <h2 class="section-title">Mengapa Memilih JeWePe?</h2>
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-camera"></i>
                    </div>
                    <h4>Fotografi Profesional</h4>
                    <p class="text-muted">Abadikan setiap momen berharga dengan tim fotografi profesional kami</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-award"></i>
                    </div>
                    <h4>Kualitas Premium</h4>
                    <p class="text-muted">Kami menyediakan layanan dan dekorasi berkualitas terbaik</p>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="text-center">
                    <div class="feature-icon">
                        <i class="fas fa-users"></i>
                    </div>
                    <h4>Tim Berpengalaman</h4>
                    <p class="text-muted">Tim kami memiliki pengalaman bertahun-tahun dalam mengorganisir pernikahan</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Packages -->
<section class="py-5">
    <div class="container">
        <h2 class="section-title">Paket Unggulan</h2>
        <div class="row">
            <?php foreach ($featured_packages as $package): ?>
            <div class="col-md-4 mb-4">
                <div class="card package-card h-100">
                    <img src="<?php echo !empty($package['images']) ? 'uploads/' . $package['images'] : 'https://images.pexels.com/photos/1024993/pexels-photo-1024993.jpeg?auto=compress&cs=tinysrgb&w=800'; ?>" 
                         class="card-img-top" alt="<?php echo htmlspecialchars($package['package_name']); ?>">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title"><?php echo htmlspecialchars($package['package_name']); ?></h5>
                        <p class="card-text flex-grow-1"><?php echo htmlspecialchars(substr($package['description'], 0, 100)) . '...'; ?></p>
                        <div class="price-tag mb-3">Rp <?php echo number_format($package['price'], 0, ',', '.'); ?></div>
                        <a href="package-detail.php?id=<?php echo $package['catalogue_id']; ?>" class="btn btn-primary">Pesan Sekarang</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
        
        <?php if (empty($featured_packages)): ?>
        <div class="text-center">
            <p class="text-muted">Belum ada paket yang tersedia.</p>
        </div>
        <?php endif; ?>
    </div>
</section>

<?php include 'includes/footer.php'; ?>