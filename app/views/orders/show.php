<section class="container section-space-sm">
    <a href="<?= url('/orders') ?>" class="small">← Danh sách đơn hàng</a>
    <h1 class="page-title mt-2">Đơn hàng <?= e($order['order_code']) ?></h1>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="table-responsive"><table class="table align-middle">
                <thead><tr><th>Sản phẩm</th><th>Đơn giá</th><th>SL</th><th class="text-end">Thành tiền</th></tr></thead>
                <tbody><?php foreach ($items as $it): ?>
                    <tr><td><b><?= e($it['product_name']) ?></b><div class="small text-secondary">Size <?= e($it['size_name']) ?> · <?= e($it['color_name']) ?></div></td>
                        <td><?= money($it['unit_price']) ?></td><td><?= (int) $it['quantity'] ?></td><td class="text-end"><?= money($it['line_total']) ?></td></tr>
                <?php endforeach; ?></tbody></table></div>
            <div class="filter-box ms-auto" style="max-width:380px">
                <div class="sum-row"><span>Tạm tính</span><span><?= money($order['subtotal']) ?></span></div>
                <div class="sum-row"><span>Giảm giá</span><span>- <?= money($order['discount_amount']) ?></span></div>
                <div class="sum-row"><span>Phí vận chuyển</span><span><?= (float) $order['shipping_fee'] > 0 ? money($order['shipping_fee']) : 'Miễn phí' ?></span></div>
                <div class="sum-row total"><span>Tổng cộng</span><span><?= money($order['total_amount']) ?></span></div>
            </div>
        </div>
        <div class="col-lg-4">
            <div class="filter-box">
                <p class="mb-1">Trạng thái: <span class="badge <?= order_status_class($order['order_status']) ?>"><?= e(order_status_label($order['order_status'])) ?></span></p>
                <p class="mb-1">Ngày đặt: <?= e(substr($order['created_at'], 0, 16)) ?></p>
                <p class="mb-1">Thanh toán: <?= e(payment_method_label($order['payment_method'])) ?></p>
                <p class="mb-3">Tình trạng: <b><?= e(payment_status_label($order['payment_status'])) ?></b></p>
                <hr>
                <p class="mb-1"><b>Người nhận:</b> <?= e($order['receiver_name']) ?> – <?= e($order['receiver_phone']) ?></p>
                <p class="mb-1"><b>Địa chỉ:</b> <?= e($order['shipping_address']) ?></p>
                <?php if ($order['note']): ?><p class="mb-1"><b>Ghi chú:</b> <?= e($order['note']) ?></p><?php endif; ?>
                <div class="d-grid gap-2 mt-3">
                <?php if ($order['payment_method'] === 'mock' && $order['order_status'] === 'pending' && in_array($order['payment_status'], ['pending', 'failed'], true)): ?>
                    <a class="btn btn-dark rounded-0" href="<?= url('/payment/mock?order=' . (int) $order['id']) ?>">Thanh toán mô phỏng</a>
                <?php endif; ?>
                <?php if ($order['order_status'] === 'pending'): ?>
                    <form method="post" action="<?= url('/order/cancel') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $order['id'] ?>">
                        <button class="btn btn-outline-danger rounded-0 w-100" onclick="return confirm('Bạn chắc chắn muốn hủy đơn hàng này?')">Hủy đơn hàng</button></form>
                <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
