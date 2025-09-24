<?php
session_start();

// Redirect if already logged in
if (isset($_SESSION['user_id']) || isset($_SESSION['admin_id'])) {
    header("Location: index.php");
    exit();
}

$page_title = "Login";
include 'includes/header.php';
include 'config/database.php';

$error = '';

if ($_POST) {
    $username = trim($_POST['username']);
    $password = $_POST['password'];
    $login_type = $_POST['login_type'];
    
    if (!empty($username) && !empty($password)) {
        $database = new Database();
        $db = $database->getConnection();
        
        // Both admin and user use the same tb_user table
        $query = "SELECT * FROM tb_user WHERE username = ? LIMIT 1";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $username);
        $stmt->execute();
        
        if ($stmt->rowCount() > 0) {
            $user = $stmt->fetch(PDO::FETCH_ASSOC);
            if (password_verify($password, $user['password'])) {
                if ($login_type == 'admin') {
                    // Check if this is an admin user (username = 'admin' for admin)
                    if ($user['username'] == 'admin') {
                        $_SESSION['admin_id'] = $user['useri_id'];
                        $_SESSION['admin_name'] = $user['name'];
                        header("Location: admin/dashboard.php");
                        exit();
                    } else {
                        $error = "Akses ditolak! Anda bukan admin.";
                    }
                } else {
                    // Regular user login
                    if ($user['username'] != 'admin') { // Regular users cannot be admin
                        $_SESSION['user_id'] = $user['useri_id'];
                        $_SESSION['user_name'] = $user['name'];
                        header("Location: index.php");
                        exit();
                    } else {
                        $error = "Silakan login sebagai admin.";
                    }
                }
            } else {
                $error = "Username atau password salah!";
            }
        } else {
            $error = "Username atau password salah!";
        }
    } else {
        $error = "Semua field harus diisi!";
    }
}
?>

<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card login-card">
                <div class="card-body p-5">
                    <div class="text-center mb-4">
                        <h2 class="text-primary">
                            <i class="fas fa-heart me-2"></i>Login
                        </h2>
                        <p class="text-muted">Masuk ke akun Anda</p>
                    </div>
                    
                    <?php if (!empty($error)): ?>
                    <div class="alert alert-danger"><?php echo $error; ?></div>
                    <?php endif; ?>
                    
                    <form method="POST" class="needs-validation" novalidate>
                        <div class="mb-3">
                            <label for="login_type" class="form-label">Tipe Login</label>
                            <select class="form-select" id="login_type" name="login_type" required>
                                <option value="">Pilih Tipe Login</option>
                                <option value="user">User</option>
                                <option value="admin">Admin</option>
                            </select>
                            <div class="invalid-feedback">Pilih tipe login!</div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="username" class="form-label">Username</label>
                            <input type="text" class="form-control" id="username" name="username" required>
                            <div class="invalid-feedback">Username harus diisi!</div>
                        </div>
                        
                        <div class="mb-4">
                            <label for="password" class="form-label">Password</label>
                            <input type="password" class="form-control" id="password" name="password" required>
                            <div class="invalid-feedback">Password harus diisi!</div>
                        </div>
                        
                        <button type="submit" class="btn btn-primary w-100 mb-3">
                            <i class="fas fa-sign-in-alt me-2"></i>Login
                        </button>
                    </form>
                    
                    <div class="text-center">
                        <p class="mb-0">Belum punya akun? <a href="register.php" class="text-primary">Daftar di sini</a></p>
                    </div>
                    
                    <div class="mt-4 p-3 bg-light rounded">
                        <small class="text-muted">
                            <strong>Demo Account:</strong><br>
                            Admin: admin / admin123<br>
                            User: user / user123
                        </small>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
// Form validation
(function() {
    'use strict';
    window.addEventListener('load', function() {
        var forms = document.getElementsByClassName('needs-validation');
        var validation = Array.prototype.filter.call(forms, function(form) {
            form.addEventListener('submit', function(event) {
                if (form.checkValidity() === false) {
                    event.preventDefault();
                    event.stopPropagation();
                }
                form.classList.add('was-validated');
            }, false);
        });
    }, false);
})();
</script>

<?php include 'includes/footer.php'; ?>