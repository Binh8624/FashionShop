<section class="container section-space-sm">
    <div class="auth-box">
        <h1 class="page-title">Đăng ký tài khoản</h1>
        <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
        <form method="post" action="<?= url('/register') ?>" novalidate>
            <?= csrf_field() ?>
            <div class="mb-3"><label class="form-label">Họ và tên</label><input type="text" name="full_name" class="form-control" value="<?= e($_POST['full_name'] ?? '') ?>" required></div>
            <div class="mb-3"><label class="form-label">Email</label><input type="email" name="email" class="form-control" value="<?= e($_POST['email'] ?? '') ?>" required></div>
            <div class="mb-3"><label class="form-label">Số điện thoại (không bắt buộc)</label><input type="text" name="phone" class="form-control" value="<?= e($_POST['phone'] ?? '') ?>"></div>
            <div class="mb-3"><label class="form-label">Mật khẩu (ít nhất 6 ký tự)</label><input type="password" name="password" class="form-control" required></div>
            <div class="mb-3"><label class="form-label">Nhập lại mật khẩu</label><input type="password" name="password_confirm" class="form-control" required></div>
            <button class="btn btn-dark w-100 rounded-0">Đăng ký</button>
        </form>
        <p class="mt-3 mb-0 text-center small">Đã có tài khoản? <a href="<?= url('/login') ?>">Đăng nhập</a></p>
    </div>
</section>
