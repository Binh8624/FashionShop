<section class="container section-space-sm">
    <h1 class="page-title">Lịch sử đơn hàng</h1>
    <?php if (!$orders): ?>
        <div class="empty-products"><div class="empty-icon">✦</div><h3>Bạn chưa có đơn hàng nào</h3><a href="<?= url('/products') ?>" class="btn btn-dark rounded-0 mt-2">Mua sắm ngay</a></div>
    <?php else: ?>
    <div class="table-responsive"><table class="table align-middle">
        <thead><tr><th>Mã đơn</th><th>Ngày đặt</th><th>Số SP</th><th>Tổng tiền</th><th>Thanh toán</th><th>Trạng thái</th><th></th></tr></thead>
        <tbody><?php foreach ($orders as $o): ?>
            <tr><td class="fw-bold"><?= e($o['order_code']) ?></td><td><?= e(substr($o['created_at'], 0, 16)) ?></td><td><?= (int) $o['item_count'] ?></td>
                <td><?= money($o['total_amount']) ?></td><td><?= e(payment_status_label($o['payment_status'])) ?></td>
                <td><span class="badge <?= order_status_class($o['order_status']) ?>"><?= e(order_status_label($o['order_status'])) ?></span></td>
                <td><a class="btn btn-outline-dark btn-sm" href="<?= url('/order?id=' . (int) $o['id']) ?>">Chi tiết</a></td></tr>
        <?php endforeach; ?></tbody></table></div>
    <?php endif; ?>
</section>
