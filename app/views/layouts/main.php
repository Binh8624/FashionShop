<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
<<<<<<< HEAD
    <title><?= e($title ?? 'FashionShop') ?></title>
=======
    <title><?= htmlspecialchars($title ?? 'FashionShop', ENT_QUOTES, 'UTF-8') ?></title>
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc
    <meta name="description" content="FashionShop - Thời trang nam nữ hiện đại, dễ phối đồ mỗi ngày.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= ASSET_URL ?>/css/style.css">
</head>
<body>
<<<<<<< HEAD
<?php $path = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH); $path = substr($path, strlen(APP_BASE_URL)) ?: '/'; ?>
<header class="site-header">
    <div class="container">
        <nav class="navbar navbar-expand-lg py-3">
            <a class="navbar-brand brand" href="<?= url('/') ?>">FASHION<span>SHOP</span></a>
=======
<header class="site-header">
    <div class="container">
        <nav class="navbar navbar-expand-lg py-3">
            <a class="navbar-brand brand" href="<?= APP_BASE_URL ?>/">FASHION<span>SHOP</span></a>
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Mở menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
<<<<<<< HEAD
                <ul class="navbar-nav me-auto gap-lg-2">
                    <li class="nav-item"><a class="nav-link <?= $path === '/' ? 'active' : '' ?>" href="<?= url('/') ?>">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/products?gender=male') ?>">Nam</a></li>
                    <li class="nav-item"><a class="nav-link" href="<?= url('/products?gender=female') ?>">Nữ</a></li>
                    <li class="nav-item"><a class="nav-link <?= $path === '/products' && empty($_GET['gender']) ? 'active' : '' ?>" href="<?= url('/products') ?>">Tất cả sản phẩm</a></li>
                </ul>
                <form class="d-flex me-lg-3 my-2 my-lg-0" action="<?= url('/products') ?>" method="get">
                    <input class="form-control form-control-sm rounded-0" type="search" name="q" placeholder="Tìm sản phẩm..." value="<?= e($_GET['q'] ?? '') ?>">
                    <button class="btn btn-dark btn-sm rounded-0" type="submit">Tìm</button>
                </form>
                <div class="header-actions d-flex align-items-center gap-2">
                    <a class="btn btn-outline-dark btn-sm" href="<?= url('/cart') ?>">Giỏ hàng <span class="badge bg-dark"><?= cart_count() ?></span></a>
                    <?php if (Auth::check()): ?>
                        <?php if (Auth::isAdmin()): ?><a class="btn btn-outline-dark btn-sm" href="<?= url('/admin') ?>">Quản trị</a><?php endif; ?>
                        <a class="btn btn-outline-dark btn-sm" href="<?= url('/orders') ?>">Đơn hàng</a>
                        <a class="btn btn-outline-dark btn-sm" href="<?= url('/profile') ?>"><?= e(Auth::user()['full_name']) ?></a>
                        <form action="<?= url('/logout') ?>" method="post" class="d-inline"><?= csrf_field() ?><button class="btn btn-dark btn-sm">Đăng xuất</button></form>
                    <?php else: ?>
                        <a class="btn btn-outline-dark btn-sm" href="<?= url('/login') ?>">Đăng nhập</a>
                        <a class="btn btn-dark btn-sm" href="<?= url('/register') ?>">Đăng ký</a>
                    <?php endif; ?>
=======
                <ul class="navbar-nav mx-auto gap-lg-3">
                    <li class="nav-item"><a class="nav-link active" href="<?= APP_BASE_URL ?>/">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#categories">Danh mục</a></li>
                    <li class="nav-item"><a class="nav-link" href="#featured">Sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Giới thiệu</a></li>
                </ul>
                <div class="header-actions d-flex gap-2">
                    <a class="btn btn-outline-dark btn-sm" href="#" aria-label="Tài khoản">Tài khoản</a>
                    <a class="btn btn-dark btn-sm" href="#featured">Khám phá</a>
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc
                </div>
            </div>
        </nav>
    </div>
</header>

<main>
<<<<<<< HEAD
    <?php $flashes = pull_flash(); if ($flashes): ?>
        <div class="container pt-3"><?php foreach ($flashes as $f): ?>
            <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show mb-2" role="alert"><?= e($f['message']) ?>
                <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button></div>
        <?php endforeach; ?></div>
    <?php endif; ?>
=======
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc
    <?= $content ?>
</main>

<footer class="site-footer" id="about">
    <div class="container py-4">
        <div class="row gy-3 align-items-center">
            <div class="col-md-6">
<<<<<<< HEAD
                <a class="brand footer-brand" href="<?= url('/') ?>">FASHION<span>SHOP</span></a>
                <p class="mb-0 mt-2 text-secondary">Phong cách của bạn, lựa chọn của bạn.</p>
            </div>
            <div class="col-md-6 text-md-end text-secondary small">
                © <?= date('Y') ?> FashionShop – Đồ án môn học FPT Polytechnic.
=======
                <a class="brand footer-brand" href="<?= APP_BASE_URL ?>/">FASHION<span>SHOP</span></a>
                <p class="mb-0 mt-2 text-secondary">Phong cách của bạn, lựa chọn của bạn.</p>
            </div>
            <div class="col-md-6 text-md-end text-secondary small">
                © <?= date('Y') ?> FashionShop. All rights reserved.
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc
            </div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
