<?php
// Database setup script
include 'config/database.php';

$database = new Database();
$db = $database->getConnection();

try {
    // Create admin user
    $admin_password = password_hash('admin123', PASSWORD_DEFAULT);
    $admin_created_at = date('Y-m-d H:i:s');
    
    $query = "INSERT INTO tb_user (name, username, password, created_at) VALUES (?, ?, ?, ?)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $admin_name = 'Administrator');
    $stmt->bindParam(2, $admin_username = 'admin');
    $stmt->bindParam(3, $admin_password);
    $stmt->bindParam(4, $admin_created_at);
    $stmt->execute();
    
    // Create demo user
    $user_password = password_hash('user123', PASSWORD_DEFAULT);
    $user_created_at = date('Y-m-d H:i:s');
    
    $query = "INSERT INTO tb_user (name, username, password, created_at) VALUES (?, ?, ?, ?)";
    $stmt = $db->prepare($query);
    $stmt->bindParam(1, $user_name = 'Demo User');
    $stmt->bindParam(2, $user_username = 'user');
    $stmt->bindParam(3, $user_password);
    $stmt->bindParam(4, $user_created_at);
    $stmt->execute();
    
    // Get admin user ID
    $query = "SELECT useri_id FROM tb_user WHERE username = 'admin'";
    $stmt = $db->prepare($query);
    $stmt->execute();
    $admin_id = $stmt->fetch(PDO::FETCH_ASSOC)['useri_id'];
    
    // Create sample packages
    $packages = [
        [
            'package_name' => 'Paket Premium Wedding',
            'description' => 'Paket pernikahan lengkap dengan dekorasi mewah, fotografi profesional, katering untuk 200 tamu, dan hiburan musik live.',
            'price' => 25000000,
            'status_publish' => 'Y'
        ],
        [
            'package_name' => 'Paket Standard Wedding',
            'description' => 'Paket pernikahan sempurna dengan dekorasi elegan, fotografi, katering untuk 150 tamu, dan hiburan DJ.',
            'price' => 18000000,
            'status_publish' => 'Y'
        ],
        [
            'package_name' => 'Paket Intimate Wedding',
            'description' => 'Paket pernikahan intim yang nyaman untuk acara kecil dengan dekorasi indah dan fotografi profesional.',
            'price' => 12000000,
            'status_publish' => 'Y'
        ]
    ];
    
    foreach ($packages as $package) {
        $created_at = date('Y-m-d H:i:s');
        $query = "INSERT INTO tb_catalogues (images, package_name, description, price, status_publish, user_id, created_at) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $db->prepare($query);
        $stmt->bindParam(1, $images = '');
        $stmt->bindParam(2, $package['package_name']);
        $stmt->bindParam(3, $package['description']);
        $stmt->bindParam(4, $package['price']);
        $stmt->bindParam(5, $package['status_publish']);
        $stmt->bindParam(6, $admin_id);
        $stmt->bindParam(7, $created_at);
        $stmt->execute();
    }
    
    echo "Database setup completed successfully!\n";
    echo "Admin login: admin / admin123\n";
    echo "User login: user / user123\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>