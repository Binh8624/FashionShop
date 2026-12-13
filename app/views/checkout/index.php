<?php $u = Auth::user(); $v = fn($k, $d = '') => e($_POST[$k] ?? $d); ?>
<section class="container section-space-sm">
    <h1 class="page-title">Đặt hàng</h1>
    <?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
    <form method="post" action="<?= url('/checkout') ?>" novalidate>
        <?= csrf_field() ?>
        <div class="row g-4">
            <div class="col-lg-7">
                <div class="filter-box">
                    <h2 class="h5 mb-3">Thông tin nhận hàng</h2>
                    <div class="row g-3">
                        <div class="col-md-6"><label class="form-label">Người nhận</label><input type="text" name="receiver_name" class="form-control" value="<?= $v('receiver_name', $u['full_name']) ?>" required></div>
                        <div class="col-md-6"><label class="form-label">Số điện thoại</label><input type="text" name="receiver_phone" class="form-control" value="<?= $v('receiver_phone', $u['phone'] ?? '') ?>" required></div>
                        <div class="col-md-4"><label class="form-label">Tỉnh / Thành phố</label><input type="text" name="province" class="form-control" value="<?= $v('province') ?>" required></div>
                        <div class="col-md-4"><label class="form-label">Quận / Huyện</label><input type="text" name="district" class="form-control" value="<?= $v('district') ?>" required></div>
                        <div class="col-md-4"><label class="form-label">Phường / Xã</label><input type="text" name="ward" class="form-control" value="<?= $v('ward') ?>" required></div>
                        <div class="col-12"><label class="form-label">Địa chỉ chi tiết</label><input type="text" name="address_detail" class="form-control" placeholder="Số nhà, tên đường..." value="<?= $v('address_detail') ?>" required></div>
                        <div class="col-12"><label class="form-label">Ghi chú (không bắt buộc)</label><textarea name="note" rows="2" maxlength="500" class="form-control"><?= $v('note') ?></textarea></div>
                    </div>
                </div>
                <div class="filter-box mt-3">
                    <h2 class="h5 mb-3">Phương thức thanh toán</h2>
                    <?php $pm = $_POST['payment_method'] ?? 'cod'; ?>
                    <div class="form-check mb-2"><input class="form-check-input" type="radio" name="payment_method" id="pm1" value="cod" <?= $pm === 'cod' ? 'checked' : '' ?>><label class="form-check-label" for="pm1">Thanh toán khi nhận hàng (COD)</label></div>
                    <div class="form-check"><input class="form-check-input" type="radio" name="payment_method" id="pm2" value="mock" <?= $pm === 'mock' ? 'checked' : '' ?>><label class="form-check-label" for="pm2">Thanh toán mô phỏng <small class="text-secondary">(chỉ để demo, không trừ tiền thật)</small></label></div>
                </div>
            </div>
            <div class="col-lg-5">
                <div class="filter-box">
                    <h2 class="h5 mb-3">Đơn hàng của bạn</h2>
                    <?php foreach ($items as $it): ?>
                        <div class="sum-row"><span><?= e($it['name']) ?> <small class="text-secondary">(<?= e($it['size_name']) ?>/<?= e($it['color_name']) ?>) × <?= (int) $it['quantity'] ?></small></span><span><?= money($it['line_total']) ?></span></div>
                    <?php endforeach; ?>
                    <hr>
                    <div class="sum-row"><span>Tạm tính</span><span><?= money($subtotal) ?></span></div>
                    <div class="sum-row"><span>Giảm giá<?= $coupon ? ' (' . e($coupon['code']) . ')' : '' ?></span><span>- <?= money($discount) ?></span></div>
                    <div class="sum-row"><span>Phí vận chuyển</span><span><?= $shipping > 0 ? money($shipping) : 'Miễn phí' ?></span></div>
                    <div class="sum-row total"><span>Tổng thanh toán</span><span><?= money($total) ?></span></div>
                    <button class="btn btn-dark w-100 rounded-0 mt-3">Đặt hàng</button>
                    <a href="<?= url('/cart') ?>" class="btn btn-link w-100 text-secondary">Quay lại giỏ hàng</a>
                </div>
            </div>
        </div>
    </form>
</section>
