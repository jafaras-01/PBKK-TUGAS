<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($title) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= base_url('assets/css/style.css') ?>">
</head>
<body>
    <nav class="navbar navbar-expand-lg bg-white sticky-top shadow-sm py-3">
        <div class="container">
            <a class="navbar-brand fw-bold text-teal" href="#"><i class="bi bi-bag-check-fill me-2"></i>ShopEase</a>
            <div class="collapse navbar-collapse" id="navMenu">
                <ul class="navbar-nav mx-auto gap-3">
                    <li class="nav-item"><a class="nav-link active" href="#">Home</a></li>
                    <li class="nav-item"><a class="nav-link" href="#categories">Categories</a></li>
                    <li class="nav-item"><a class="nav-link" href="#products">Products</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">About Us</a></li>
                </ul>
                <div class="d-flex align-items-center gap-3">
                    <a href="#" class="text-dark"><i class="bi bi-search"></i></a>
                    <a href="#" class="text-dark"><i class="bi bi-heart"></i></a>
                    <a href="#" class="text-dark"><i class="bi bi-cart3"></i></a>
                    <a href="/login" class="btn btn-teal btn-sm px-3">Login</a>
                </div>
            </div>
        </div>
    </nav>

    <section class="hero-section py-5">
        <div class="container py-4">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <span class="badge bg-mint text-teal mb-2 px-3 py-2">Welcome to ShopEase</span>
                    <h1 class="display-5 fw-bold mb-3">Upgrade Your <span class="text-teal">Digital Lifestyle</span> With ShopEase</h1>
                    <p class="text-muted mb-4">Explore cutting-edge tech, premium gadgets, and curated electronics designed for your everyday modern living.</p>
                    <div class="d-flex gap-3">
                        <a href="#products" class="btn btn-teal px-4 py-2">Explore Products</a>
                        <a href="#categories" class="btn btn-outline-secondary px-4 py-2">View Categories</a>
                    </div>
                </div>
                <div class="col-lg-6 text-center mt-4 mt-lg-0">
                    <img src="<?= base_url('assets/images/hero-electronics.png') ?>" alt="ShopEase Electronics" class="img-fluid rounded-4">
                </div>
            </div>
        </div>
    </section>

    <section class="py-4 bg-white border-top border-bottom">
        <div class="container">
            <div class="row text-center g-4">
                <div class="col-md-4"><i class="bi bi-truck fs-3 text-teal"></i><h6 class="fw-bold mt-2">Free Shipping</h6><small class="text-muted">Gratis ongkir untuk produk pilihan</small></div>
                <div class="col-md-4"><i class="bi bi-shield-check fs-3 text-teal"></i><h6 class="fw-bold mt-2">Secure Payment</h6><small class="text-muted">Transaksi terenkripsi dan aman</small></div>
                <div class="col-md-4"><i class="bi bi-headset fs-3 text-teal"></i><h6 class="fw-bold mt-2">24/7 Support</h6><small class="text-muted">Layanan bantuan pelanggan penuh</small></div>
            </div>
        </div>
    </section>

    <section id="products" class="py-5">
        <div class="container">
            <h3 class="fw-bold mb-4">Featured Products</h3>
            <div class="row g-4">
                <?php foreach ($products as $p): ?>
                <div class="col-md-3">
                    <div class="card h-100 border-0 shadow-sm rounded-4 p-3">
                        <img src="<?= base_url('assets/images/' . $p['img']) ?>" class="card-img-top rounded-3 mb-3" alt="<?= esc($p['name']) ?>">
                        <small class="text-muted"><?= esc($p['category']) ?></small>
                        <h6 class="fw-bold mt-1"><?= esc($p['name']) ?></h6>
                        <div class="d-flex justify-content-between align-items-center mt-auto pt-2">
                            <span class="fw-bold text-teal"><?= esc($p['price']) ?></span>
                            <button class="btn btn-sm btn-outline-dark"><i class="bi bi-cart-plus"></i> Add</button>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
        </div>
    </section>

    <footer class="bg-dark text-white py-4 mt-5">
        <div class="container text-center">
            <p class="mb-0 small">&copy; 2026 ShopEase Electronics Store | Jafar Abdurrahman Shidiq (5025241208) - PBKK-C</p>
        </div>
    </footer>
</body>
</html>
