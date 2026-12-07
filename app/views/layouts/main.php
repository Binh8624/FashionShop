<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= htmlspecialchars($title ?? 'FashionShop', ENT_QUOTES, 'UTF-8') ?></title>
    <meta name="description" content="FashionShop - Thời trang nam nữ hiện đại, dễ phối đồ mỗi ngày.">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= ASSET_URL ?>/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container">
        <nav class="navbar navbar-expand-lg py-3">
            <a class="navbar-brand brand" href="<?= APP_BASE_URL ?>/">FASHION<span>SHOP</span></a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Mở menu">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto gap-lg-3">
                    <li class="nav-item"><a class="nav-link active" href="<?= APP_BASE_URL ?>/">Trang chủ</a></li>
                    <li class="nav-item"><a class="nav-link" href="#categories">Danh mục</a></li>
                    <li class="nav-item"><a class="nav-link" href="#featured">Sản phẩm</a></li>
                    <li class="nav-item"><a class="nav-link" href="#about">Giới thiệu</a></li>
                </ul>
                <div class="header-actions d-flex gap-2">
                    <a class="btn btn-outline-dark btn-sm" href="#" aria-label="Tài khoản">Tài khoản</a>
                    <a class="btn btn-dark btn-sm" href="#featured">Khám phá</a>
                </div>
            </div>
        </nav>
    </div>
</header>

<main>
    <?= $content ?>
</main>

<footer class="site-footer" id="about">
    <div class="container py-4">
        <div class="row gy-3 align-items-center">
            <div class="col-md-6">
                <a class="brand footer-brand" href="<?= APP_BASE_URL ?>/">FASHION<span>SHOP</span></a>
                <p class="mb-0 mt-2 text-secondary">Phong cách của bạn, lựa chọn của bạn.</p>
            </div>
            <div class="col-md-6 text-md-end text-secondary small">
                © <?= date('Y') ?> FashionShop. All rights reserved.
            </div>
        </div>
    </div>
</footer>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
