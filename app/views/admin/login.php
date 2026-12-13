<div class="container py-5">
    <div class="auth-box">
        <div class="text-center mb-3"><span class="brand">FASHION<span>SHOP</span></span><div class="admin-sub">ĐĂNG NHẬP QUẢN TRỊ</div></div>
        <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
        <form method="post" action="<?= url('/admin/login') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Email quản trị</label><input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required autofocus></div>
            <div class="mb-3"><label class="form-label">Mật khẩu</label><input type="password" name="password" class="form-control" required></div>
            <button class="btn btn-dark w-100 rounded-0">Đăng nhập</button>
        </form>
        <p class="text-center small mt-3 mb-0"><a href="<?= url('/') ?>">← Về trang chủ</a></p>
    </div>
</div>
