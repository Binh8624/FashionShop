<section class="container section-space-sm">
    <div class="auth-box" style="max-width:520px">
        <h1 class="page-title">Thanh toán mô phỏng</h1>
        <div class="alert alert-info small">Đây là trang <b>mô phỏng</b> để demo. Hệ thống không kết nối cổng thanh toán thật và không lưu thông tin thẻ.</div>
        <p class="mb-1">Mã đơn hàng: <b><?= e($order['order_code']) ?></b></p>
        <p class="mb-3">Số tiền cần thanh toán: <b><?= money($order['total_amount']) ?></b></p>
        <?php if ($order['payment_status'] === 'failed'): ?><div class="alert alert-danger py-2">Lần thanh toán trước thất bại. Bạn có thể thử lại.</div><?php endif; ?>
        <form method="post" action="<?= url('/payment/mock') ?>" class="d-grid gap-2">
            <?= csrf_field() ?><input type="hidden" name="order" value="<?= (int) $order['id'] ?>">
            <button name="result" value="success" class="btn btn-success rounded-0">Mô phỏng thanh toán THÀNH CÔNG</button>
            <button name="result" value="fail" class="btn btn-outline-danger rounded-0">Mô phỏng thanh toán THẤT BẠI</button>
        </form>
        <a href="<?= url('/order?id=' . (int) $order['id']) ?>" class="btn btn-link w-100 mt-2 text-secondary">Thanh toán sau</a>
    </div>
</section>
