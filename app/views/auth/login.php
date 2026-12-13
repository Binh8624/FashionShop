<section class="container section-space-sm">
    <div class="auth-box">
        <h1 class="page-title">Đăng nhập</h1>
        <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
        <form method="post" action="<?= url('/login') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required autofocus></div>
            <div class="mb-3"><label class="form-label">Mật khẩu</label><input type="password" name="password" class="form-control" required></div>
            <button class="btn btn-dark w-100 rounded-0">Đăng nhập</button>
        </form>
        <p class="mt-3 mb-0 text-center small">Chưa có tài khoản? <a href="<?= url('/register') ?>">Đăng ký ngay</a></p>
    </div>
</section>
