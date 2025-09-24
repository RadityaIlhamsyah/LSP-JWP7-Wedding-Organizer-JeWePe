// package-detail.php

<?php
session_start();
$page_title = "Detail Paket";
include 'includes/header.php';
include 'config/database.php';

$error = '';
$success = '';

// Get package details
if (!isset($_GET['id']) || empty($_GET['id'])) {
    header("Location: packages.php");
    exit();
}

$package_id = $_GET['id'];
$database = new Database();
$db = $database->getConnection();

$query = "SELECT * FROM tb_catalogues WHERE catalogue_id = ? AND status_publish = 'Y'";
$stmt = $db->prepare($query);
$stmt->bindParam(1, $package_id);
$stmt->execute();

if ($stmt->rowCount() == 0) {
    header("Location: packages.php");
    exit();
}

$package = $stmt->fetch(PDO::FETCH_ASSOC);

// Handle order submission
if ($_POST && isset($_SESSION['user_id'])) {
    $name = trim($_POST['name']);
    $email = trim($_POST['email']);
    $phone = trim($_POST['phone_number']);
    $wedding_date = $_POST['wedding_date'];
    
    if (!empty($name) && !empty($email) && !empty($phone) && !empty($wedding_date)) {
        $created_at = date('Y-m-d H:i:s');
        $status = 'requested';
        
        $order_query = "INSERT INTO tb_order (catalogue_id, name, email, phone_number, wedding_date, status, user_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?, ?)";
        $order_stmt = $db->prepare($order_query);
        $order_stmt->bindParam(1, $package_id);
        $order_stmt->bindParam(2, $name);
        $order_stmt->bindParam(3, $email);
        $order_stmt->bindParam(4, $phone);
        $order_stmt->bindParam(5, $wedding_date);
        $order_stmt->bindParam(6, $status);
        $order_stmt->bindParam(7, $_SESSION['user_id']);
        $order_stmt->bindParam(8, $created_at);
        
        if ($order_stmt->execute()) {
            $success = "Pesanan berhasil dikirim! Kami akan menghubungi Anda segera.";
        } else {
            $error = "Terjadi kesalahan saat mengirim pesanan!";
        }
    } else {
        $error = "Semua field harus diisi!";
    }
}
?>

<div class="container py-5">
    <div class="row">
        <div class="col-md-8">
            <div class="card">
                <img src="<?php echo !empty($package['images']) ? 'uploads/' . $package['images'] : 'https://images.pexels.com/photos/1616113/pexels-photo-1616113.jpeg?auto=compress&cs=tinysrgb&w=1200'; ?>" 
                     class="card-img-top" alt="<?php echo htmlspecialchars($package['package_name']); ?>" style="height: 400px; object-fit: cover;">
                <div class="card-body">
                    <h2 class="card-title text-primary"><?php echo htmlspecialchars($package['package_name']); ?></h2>
                    <div class="price-tag mb-4">Rp <?php echo number_format($package['price'], 0, ',', '.'); ?></div>
                    <p class="card-text"><?php echo nl2br(htmlspecialchars($package['description'])); ?></p>
                </div>
            </div>
        </div>
        
        <div class="col-md-4">
            <div class="card">
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0"><i class="fas fa-shopping-cart me-2"></i>Pesan Paket Ini</h5>
                </div>
                <div class="card-body">
                    <?php if (!isset($_SESSION['user_id'])): ?>
                        <div class="text-center">
                            <p class="text-muted mb-3">Silakan login untuk memesan paket ini</p>
                            <a href="login.php" class="btn btn-primary">
                                <i class="fas fa-sign-in-alt me-2"></i>Login
                            </a>
                        </div>
                    <?php else: ?>
                        <?php if (!empty($error)): ?>
                        <div class="alert alert-danger"><?php echo $error; ?></div>
                        <?php endif; ?>
                        
                        <?php if (!empty($success)): ?>
                        <div class="alert alert-success"><?php echo $success; ?></div>
                        <?php else: ?>
                        <form method="POST" class="needs-validation" novalidate>
                            <div class="mb-3">
                                <label for="name" class="form-label">Nama Lengkap</label>
                                <input type="text" class="form-control" id="name" name="name" required>
                                <div class="invalid-feedback">Nama lengkap harus diisi!</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="email" class="form-label">Email</label>
                                <input type="email" class="form-control" id="email" name="email" required>
                                <div class="invalid-feedback">Email harus diisi dengan format yang benar!</div>
                            </div>
                            
                            <div class="mb-3">
                                <label for="phone_number" class="form-label">Nomor Telepon</label>
                                <input type="tel" class="form-control" id="phone_number" name="phone_number" required>
                                <div class="invalid-feedback">Nomor telepon harus diisi!</div>
                            </div>
                            
                            <div class="mb-4">
                                <label for="wedding_date" class="form-label">Tanggal Pernikahan</label>
                                <input type="date" class="form-control" id="wedding_date" name="wedding_date" min="<?php echo date('Y-m-d', strtotime('+1 month')); ?>" required>
                                <div class="invalid-feedback">Tanggal pernikahan harus diisi!</div>
                            </div>
                            
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Pesanan
                            </button>
                        </form>
                        <?php endif; ?>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>