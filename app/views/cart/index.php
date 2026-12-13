<section class="container section-space-sm">
    <h1 class="page-title">Giỏ hàng</h1>
    <?php if (!$items): ?>
        <div class="empty-products"><div class="empty-icon">✦</div><h3>Giỏ hàng đang trống</h3><a href="<?= url('/products') ?>" class="btn btn-dark rounded-0 mt-2">Tiếp tục mua sắm</a></div>
    <?php else: ?>
    <div class="row g-4">
        <div class="col-lg-8">
            <div class="table-responsive">
            <table class="table align-middle">
                <thead><tr><th>Sản phẩm</th><th>Đơn giá</th><th style="width:150px">Số lượng</th><th class="text-end">Thành tiền</th><th></th></tr></thead>
                <tbody>
                <?php foreach ($items as $it): $img = product_image_url($it['image']); ?>
                <tr>
                    <td><div class="d-flex gap-2 align-items-center">
                        <div class="cart-thumb"><?php if ($img): ?><img src="<?= e($img) ?>" alt=""><?php else: ?><span class="thumb-empty">FS</span><?php endif; ?></div>
                        <div><a href="<?= url('/product?id=' . (int) $it['product_id']) ?>" class="fw-bold text-dark"><?= e($it['name']) ?></a>
                            <div class="small text-secondary">Size <?= e($it['size_name']) ?> · <?= e($it['color_name']) ?></div>
                            <?php if ($it['problem']): ?><div class="small text-danger"><?= e($it['problem']) ?></div><?php endif; ?></div></div></td>
                    <td><?= money($it['unit_price']) ?></td>
                    <td><form method="post" action="<?= url('/cart/update') ?>" class="d-flex gap-1"><?= csrf_field() ?>
                        <input type="hidden" name="cart_item_id" value="<?= (int) $it['cart_item_id'] ?>">
                        <input type="number" name="quantity" min="1" value="<?= (int) $it['quantity'] ?>" class="form-control form-control-sm">
                        <button class="btn btn-outline-dark btn-sm">Cập nhật</button></form></td>
                    <td class="text-end fw-bold"><?= money($it['line_total']) ?></td>
                    <td><form method="post" action="<?= url('/cart/remove') ?>"><?= csrf_field() ?>
                        <input type="hidden" name="cart_item_id" value="<?= (int) $it['cart_item_id'] ?>">
                        <button class="btn btn-link text-danger btn-sm" onclick="return confirm('Xóa sản phẩm này khỏi giỏ hàng?')">Xóa</button></form></td>
                </tr>
                <?php endforeach; ?>
                </tbody>
            </table></div>
        </div>
        <div class="col-lg-4">
            <div class="filter-box">
                <h2 class="h5">Mã giảm giá</h2>
                <?php if ($coupon): ?>
                    <p class="mb-2">Đang dùng: <b><?= e($coupon['code']) ?></b></p>
                    <form method="post" action="<?= url('/cart/coupon') ?>"><?= csrf_field() ?><input type="hidden" name="action" value="remove"><button class="btn btn-outline-dark btn-sm">Bỏ mã</button></form>
                <?php else: ?>
                    <form method="post" action="<?= url('/cart/coupon') ?>" class="d-flex gap-2"><?= csrf_field() ?>
                        <input type="text" name="code" class="form-control" placeholder="Nhập mã"><button class="btn btn-dark">Áp dụng</button></form>
                <?php endif; ?>
                <hr>
                <div class="sum-row"><span>Tạm tính</span><span><?= money($subtotal) ?></span></div>
                <div class="sum-row"><span>Giảm giá</span><span>- <?= money($discount) ?></span></div>
                <div class="sum-row"><span>Phí vận chuyển</span><span><?= $shipping > 0 ? money($shipping) : 'Miễn phí' ?></span></div>
                <div class="sum-row total"><span>Tổng cộng</span><span><?= money($total) ?></span></div>
                <?php if ($hasProblem): ?>
                    <div class="alert alert-warning small mt-3 mb-0">Vui lòng chỉnh sửa các sản phẩm bị cảnh báo trước khi đặt hàng.</div>
                <?php else: ?>
                    <a href="<?= url('/checkout') ?>" class="btn btn-dark w-100 rounded-0 mt-3">Tiến hành đặt hàng</a>
                <?php endif; ?>
                <p class="small text-secondary mt-2 mb-0">Miễn phí vận chuyển cho đơn từ <?= money(FREE_SHIP_FROM) ?>.</p>
            </div>
        </div>
    </div>
    <?php endif; ?>
</section>
