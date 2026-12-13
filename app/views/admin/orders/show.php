<a href="<?= url('/admin/orders') ?>" class="small">← Danh sách đơn hàng</a>
<h1 class="h4 mt-2 mb-3">Đơn hàng <?= e($order['order_code']) ?></h1>
<div class="row g-4">
<div class="col-lg-8">
    <div class="table-responsive"><table class="table table-bordered align-middle bg-white"><thead class="table-light"><tr><th>Sản phẩm</th><th>SKU</th><th>Đơn giá</th><th>SL</th><th class="text-end">Thành tiền</th></tr></thead>
    <tbody><?php foreach ($items as $it): ?><tr><td><b><?= e($it['product_name']) ?></b><div class="small text-secondary">Size <?= e($it['size_name']) ?> · <?= e($it['color_name']) ?></div></td><td><small><?= e($it['sku']) ?></small></td>
        <td><?= money($it['unit_price']) ?></td><td><?= (int) $it['quantity'] ?></td><td class="text-end"><?= money($it['line_total']) ?></td></tr><?php endforeach; ?></tbody></table></div>
    <div class="filter-box ms-auto" style="max-width:380px">
        <div class="sum-row"><span>Tạm tính</span><span><?= money($order['subtotal']) ?></span></div>
        <div class="sum-row"><span>Giảm giá</span><span>- <?= money($order['discount_amount']) ?></span></div>
        <div class="sum-row"><span>Phí vận chuyển</span><span><?= money($order['shipping_fee']) ?></span></div>
        <div class="sum-row total"><span>Tổng cộng</span><span><?= money($order['total_amount']) ?></span></div></div>
    <h2 class="h6 mt-4">Lịch sử thanh toán</h2>
    <table class="table table-sm bg-white"><thead class="table-light"><tr><th>Mã GD</th><th>Phương thức</th><th>Số tiền</th><th>Trạng thái</th><th>Thời gian thanh toán</th></tr></thead>
    <tbody><?php foreach ($payments as $pm): ?><tr><td><small><?= e($pm['payment_code']) ?></small></td><td><?= e($pm['method']) ?></td><td><?= money($pm['amount']) ?></td><td><?= e($pm['status']) ?></td><td><?= e($pm['paid_at'] ?? '—') ?></td></tr><?php endforeach; ?></tbody></table>
</div>
<div class="col-lg-4"><div class="filter-box">
    <p class="mb-1">Trạng thái: <span class="badge <?= order_status_class($order['order_status']) ?>"><?= e(order_status_label($order['order_status'])) ?></span></p>
    <p class="mb-1">Thanh toán: <?= e(payment_method_label($order['payment_method'])) ?> – <b><?= e(payment_status_label($order['payment_status'])) ?></b></p>
    <p class="mb-1">Ngày đặt: <?= e(substr($order['created_at'], 0, 16)) ?></p><hr>
    <p class="mb-1"><b>Tài khoản:</b> <?= e($order['user_name']) ?> (<?= e($order['user_email']) ?>)</p>
    <p class="mb-1"><b>Người nhận:</b> <?= e($order['receiver_name']) ?> – <?= e($order['receiver_phone']) ?></p>
    <p class="mb-1"><b>Địa chỉ:</b> <?= e($order['shipping_address']) ?></p>
    <?php if ($order['note']): ?><p class="mb-1"><b>Ghi chú:</b> <?= e($order['note']) ?></p><?php endif; ?>
    <?php if ($nextStatuses): ?><hr><form method="post" action="<?= url('/admin/order/status') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
        <label class="form-label fw-bold">Cập nhật trạng thái</label>
        <div class="d-grid gap-2"><?php foreach ($nextStatuses as $s): ?>
            <button name="status" value="<?= $s ?>" class="btn <?= $s === 'cancelled' ? 'btn-outline-danger' : 'btn-dark' ?> rounded-0" <?= $s === 'cancelled' ? 'onclick="return confirm(\'Hủy đơn hàng này?\')"' : '' ?>><?= $s === 'cancelled' ? 'Hủy đơn' : '→ ' . e(order_status_label($s)) ?></button>
        <?php endforeach; ?></div></form>
    <?php else: ?><p class="small text-secondary mt-3 mb-0">Đơn hàng đã kết thúc, không thể đổi trạng thái.</p><?php endif; ?>
</div></div></div>
