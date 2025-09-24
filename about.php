// about.php

<?php
session_start();
$page_title = "Tentang Kami";
include 'includes/header.php';
?>

<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <h1 class="section-title">Tentang JeWePe Wedding Organizer</h1>
            
            <div class="card mb-4">
                <div class="card-body p-5">
                    <h3 class="text-primary mb-4">Cerita Kami</h3>
                    <p class="lead">JeWePe Wedding Organizer didirikan dengan misi sederhana: mewujudkan pernikahan impian setiap pasangan.</p>
                    <p>Dengan pengalaman bertahun-tahun di industri pernikahan, kami memahami bahwa hari pernikahan adalah salah satu hari terpenting dalam hidup Anda. Itulah mengapa kami berdedikasi untuk memberikan layanan yang luar biasa dan menciptakan kenangan yang tak terlupakan.</p>
                    
                    <h3 class="text-primary mb-4 mt-5">Visi Kami</h3>
                    <p>Menjadi wedding organizer terdepan di Indonesia yang dikenal karena kreativitas, profesionalisme, dan komitmen terhadap keunggulan dalam menciptakan pengalaman pernikahan yang magis.</p>
                    
                    <h3 class="text-primary mb-4 mt-5">Misi Kami</h3>
                    <ul class="list-unstyled">
                        <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Menyediakan layanan perencanaan pernikahan yang komprehensif dengan perhatian pada detail</li>
                        <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Menawarkan konsep pernikahan yang inovatif dan kreatif</li>
                        <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Mempertahankan standar kualitas dan profesionalisme tertinggi</li>
                        <li class="mb-2"><i class="fas fa-star text-warning me-2"></i>Menciptakan pengalaman berkesan yang melampaui ekspektasi</li>
                    </ul>
                </div>
            </div>
            
            <div class="row">
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4 class="text-primary mb-3">Informasi Kontak</h4>
                            <div class="mb-3">
                                <i class="fas fa-phone text-primary me-2"></i>
                                <span>+62 812-3456-7890</span>
                            </div>
                            <div class="mb-3">
                                <i class="fas fa-envelope text-primary me-2"></i>
                                <span>info@jewepe.com</span>
                            </div>
                            <div class="mb-3">
                                <i class="fas fa-map-marker-alt text-primary me-2"></i>
                                <span>Jl. Raya Wedding No. 123, Jakarta, Indonesia</span>
                            </div>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h4 class="text-primary mb-3">Ikuti Kami</h4>
                            <div class="mb-3">
                                <i class="fab fa-facebook text-primary me-2"></i>
                                <span>@JeWePeWeddingOrganizer</span>
                            </div>
                            <div class="mb-3">
                                <i class="fab fa-instagram text-primary me-2"></i>
                                <span>@jewepe_wedding</span>
                            </div>
                            <div class="mb-3">
                                <i class="fab fa-youtube text-primary me-2"></i>
                                <span>JeWePe Wedding Channel</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            
            <div class="card">
                <div class="card-body text-center p-5">
                    <h4 class="text-primary mb-3">Siap Merencanakan Pernikahan Impian Anda?</h4>
                    <p class="mb-4">Hubungi kami hari ini untuk konsultasi gratis dan mulai merencanakan hari spesial Anda!</p>
                    <a href="packages.php" class="btn btn-primary btn-lg">
                        <i class="fas fa-shopping-cart me-2"></i>Lihat Paket Kami
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

<?php include 'includes/footer.php'; ?>