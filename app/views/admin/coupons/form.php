<?php $isEdit = !empty($coupon['id']); $c = $coupon ?? [];
$dt = fn($v) => $v ? date('Y-m-d\TH:i', strtotime($v)) : ''; ?>
<h1 class="h4 mb-3"><?= $isEdit ? 'Sửa mã giảm giá' : 'Thêm mã giảm giá' ?></h1>
<?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" action="<?= url('/admin/coupons/save') ?>" class="filter-box" style="max-width:720px" novalidate>
<?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) ($c['id'] ?? 0) ?>">
<div class="row g-3">
<div class="col-md-6"><label class="form-label">Mã (chữ HOA, số)</label><input type="text" name="code" class="form-control" value="<?= e($c['code'] ?? '') ?>" required></div>
<div class="col-md-6"><label class="form-label">Loại giảm</label><select name="discount_type" class="form-select">
    <option value="percent" <?= ($c['discount_type'] ?? 'percent') === 'percent' ? 'selected' : '' ?>>Theo phần trăm (%)</option>
    <option value="fixed" <?= ($c['discount_type'] ?? '') === 'fixed' ? 'selected' : '' ?>>Số tiền cố định (₫)</option></select></div>
<div class="col-md-6"><label class="form-label">Giá trị giảm</label><input type="number" step="any" min="0" name="discount_value" class="form-control" value="<?= e($c['discount_value'] ?? '') ?>" required></div>
<div class="col-md-6"><label class="form-label">Giảm tối đa (₫, chỉ với loại %)</label><input type="number" min="0" name="max_discount" class="form-control" value="<?= e($c['max_discount'] ?? '') ?>"></div>
<div class="col-md-6"><label class="form-label">Đơn tối thiểu (₫)</label><input type="number" min="0" name="min_order_value" class="form-control" value="<?= e($c['min_order_value'] ?? 0) ?>"></div>
<div class="col-md-6"><label class="form-label">Số lượt dùng tối đa (để trống = không giới hạn)</label><input type="number" min="0" name="usage_limit" class="form-control" value="<?= e($c['usage_limit'] ?? '') ?>"></div>
<div class="col-md-6"><label class="form-label">Bắt đầu</label><input type="datetime-local" name="starts_at" class="form-control" value="<?= e($dt($c['starts_at'] ?? '')) ?>"></div>
<div class="col-md-6"><label class="form-label">Hết hạn</label><input type="datetime-local" name="expires_at" class="form-control" value="<?= e($dt($c['expires_at'] ?? '')) ?>"></div>
<div class="col-md-6"><label class="form-label">Trạng thái</label><select name="status" class="form-select"><option value="active" <?= ($c['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Đang áp dụng</option><option value="inactive" <?= ($c['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Ngừng</option></select></div>
</div><div class="mt-3"><button class="btn btn-dark">Lưu</button> <a href="<?= url('/admin/coupons') ?>" class="btn btn-outline-secondary">Hủy</a></div></form>
