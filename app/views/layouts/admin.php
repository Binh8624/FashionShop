<!doctype html>
<html lang="vi">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= e($title ?? 'Quản trị FashionShop') ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="<?= ASSET_URL ?>/css/style.css">
</head>
<body class="admin-body">
<?php
$menu = [
    'dashboard' => ['/admin', 'Tổng quan'], 'products' => ['/admin/products', 'Sản phẩm'],
    'categories' => ['/admin/categories', 'Danh mục'], 'sizes' => ['/admin/sizes', 'Kích thước'],
    'colors' => ['/admin/colors', 'Màu sắc'], 'orders' => ['/admin/orders', 'Đơn hàng'],
    'users' => ['/admin/users', 'Tài khoản'], 'coupons' => ['/admin/coupons', 'Mã giảm giá'],
    'reviews' => ['/admin/reviews', 'Đánh giá'],
];
?>
<div class="admin-wrap">
    <aside class="admin-side">
        <a class="brand admin-brand" href="<?= url('/admin') ?>">FASHION<span>SHOP</span></a>
        <div class="admin-sub">QUẢN TRỊ</div>
        <nav class="admin-nav">
            <?php foreach ($menu as $key => [$link, $label]): ?>
                <a href="<?= url($link) ?>" class="<?= ($active ?? '') === $key ? 'active' : '' ?>"><?= $label ?></a>
            <?php endforeach; ?>
            <a href="<?= url('/') ?>" class="mt-3">← Xem website</a>
        </nav>
    </aside>
    <div class="admin-main">
        <div class="admin-top">
            <span class="fw-bold"><?= e($title ?? '') ?></span>
            <div class="d-flex align-items-center gap-2">
                <span class="small text-secondary"><?= e(Auth::user()['full_name'] ?? '') ?></span>
                <form action="<?= url('/logout') ?>" method="post"><?= csrf_field() ?><button class="btn btn-outline-dark btn-sm">Đăng xuất</button></form>
            </div>
        </div>
        <div class="admin-content">
            <?php foreach (pull_flash() as $f): ?>
                <div class="alert alert-<?= e($f['type']) ?> alert-dismissible fade show"><?= e($f['message']) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Đóng"></button></div>
            <?php endforeach; ?>
            <?= $content ?>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
