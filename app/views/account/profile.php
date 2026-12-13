<?php $u = Auth::user(); ?>
<section class="container section-space-sm">
    <h1 class="page-title">Tài khoản của tôi</h1>
    <div class="row g-4">
        <div class="col-md-6">
            <form method="post" action="<?= url('/profile') ?>" class="filter-box" novalidate>
                <?= csrf_field() ?>
                <h2 class="h5 mb-3">Thông tin cá nhân</h2>
                <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
                <div class="mb-3"><label class="form-label">Email</label><input class="form-control" value="<?= e($u['email']) ?>" disabled></div>
                <div class="mb-3"><label class="form-label">Họ và tên</label><input type="text" name="full_name" class="form-control" value="<?= e($_POST['full_name'] ?? $u['full_name']) ?>" required></div>
                <div class="mb-3"><label class="form-label">Số điện thoại</label><input type="text" name="phone" class="form-control" value="<?= e($_POST['phone'] ?? $u['phone']) ?>"></div>
                <button class="btn btn-dark rounded-0">Lưu thay đổi</button>
            </form>
        </div>
        <div class="col-md-6">
            <form method="post" action="<?= url('/profile/password') ?>" class="filter-box" novalidate>
                <?= csrf_field() ?>
                <h2 class="h5 mb-3">Đổi mật khẩu</h2>
                <?php foreach ($pwErrors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
                <div class="mb-3"><label class="form-label">Mật khẩu hiện tại</label><input type="password" name="old_password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Mật khẩu mới (ít nhất 6 ký tự)</label><input type="password" name="new_password" class="form-control" required></div>
                <div class="mb-3"><label class="form-label">Nhập lại mật khẩu mới</label><input type="password" name="new_password_confirm" class="form-control" required></div>
                <button class="btn btn-dark rounded-0">Đổi mật khẩu</button>
            </form>
        </div>
    </div>
</section>
