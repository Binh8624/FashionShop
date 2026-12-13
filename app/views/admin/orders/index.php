<h1 class="h4 mb-3">Quản lý đơn hàng</h1>
<form method="get" class="d-flex flex-wrap gap-2 mb-3">
    <input type="text" name="q" value="<?= e($q) ?>" class="form-control" style="max-width:260px" placeholder="Mã đơn, tên, số điện thoại...">
    <select name="status" class="form-select" style="max-width:200px"><option value="">Tất cả trạng thái</option>
        <?php foreach (['pending', 'confirmed', 'shipping', 'completed', 'cancelled'] as $s): ?><option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= order_status_label($s) ?></option><?php endforeach; ?></select>
    <button class="btn btn-outline-dark">Lọc</button>
</form>
<div class="table-responsive"><table class="table table-bordered align-middle bg-white">
<thead class="table-light"><tr><th>Mã đơn</th><th>Khách hàng</th><th>Ngày đặt</th><th>Tổng tiền</th><th>Thanh toán</th><th>Trạng thái</th><th></th></tr></thead>
<tbody><?php foreach ($orders as $o): ?>
<tr><td class="fw-bold"><?= e($o['order_code']) ?></td><td><?= e($o['receiver_name']) ?><div class="small text-secondary"><?= e($o['user_name']) ?></div></td><td><?= e(substr($o['created_at'], 0, 16)) ?></td>
<td><?= money($o['total_amount']) ?></td><td><?= e(payment_status_label($o['payment_status'])) ?><div class="small text-secondary"><?= $o['payment_method'] === 'cod' ? 'COD' : 'Mô phỏng' ?></div></td>
<td><span class="badge <?= order_status_class($o['order_status']) ?>"><?= e(order_status_label($o['order_status'])) ?></span></td>
<td><a class="btn btn-outline-dark btn-sm" href="<?= url('/admin/order?id=' . (int) $o['id']) ?>">Chi tiết</a></td></tr>
<?php endforeach; if (!$orders): ?><tr><td colspan="7" class="text-center text-secondary">Không có đơn hàng.</td></tr><?php endif; ?></tbody></table></div>
<?php partial('pagination', ['page' => $page, 'pages' => $pages, 'base' => '/admin/orders']); ?>
