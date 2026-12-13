<?php
$final = effective_price($product);
$onSale = $final < (float) $product['price'];
$img = product_image_url($product['image']);
$available = array_filter($variants, fn($v) => (int) $v['stock_quantity'] > 0);
$canBuy = $product['status'] === 'active' && $available;
?>
<section class="container section-space-sm">
    <nav class="small mb-3"><a href="<?= url('/') ?>">Trang chủ</a> / <a href="<?= url('/products') ?>">Sản phẩm</a> / <?= e($product['category_name']) ?></nav>
    <div class="row g-4">
        <div class="col-md-5">
            <div class="detail-thumb"><?php if ($img): ?><img src="<?= e($img) ?>" alt="<?= e($product['name']) ?>"><?php else: ?><span class="thumb-empty">FS</span><?php endif; ?></div>
        </div>
        <div class="col-md-7">
            <h1 class="page-title"><?= e($product['name']) ?></h1>
            <div class="mb-2 text-secondary small"><?= e($product['category_name']) ?> · <?= e(gender_label($product['gender'])) ?>
                <?php if ($stats['total'] > 0): ?> · ★ <?= number_format($stats['avg'], 1) ?>/5 (<?= $stats['total'] ?> đánh giá)<?php endif; ?></div>
            <div class="detail-price"><b><?= money($final) ?></b><?php if ($onSale): ?> <s><?= money($product['price']) ?></s><?php endif; ?></div>
            <p class="mt-3"><?= nl2br(e($product['description'] ?? 'Chưa có mô tả.')) ?></p>

            <?php if ($canBuy): ?>
            <form action="<?= url('/cart/add') ?>" method="post" class="mt-3">
                <?= csrf_field() ?>
                <input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
                <div class="mb-3">
                    <label class="form-label fw-bold">Kích thước / Màu sắc</label>
                    <select name="variant_id" class="form-select" required>
                        <option value="">-- Chọn phiên bản --</option>
                        <?php foreach ($variants as $v): $out = (int) $v['stock_quantity'] < 1; ?>
                            <option value="<?= (int) $v['id'] ?>" <?= $out ? 'disabled' : '' ?>>
                                Size <?= e($v['size_name']) ?> – <?= e($v['color_name']) ?> (<?= $out ? 'hết hàng' : 'còn ' . (int) $v['stock_quantity'] ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>
                <div class="mb-3" style="max-width:140px">
                    <label class="form-label fw-bold">Số lượng</label>
                    <input type="number" name="quantity" class="form-control" value="1" min="1" max="99" required>
                </div>
                <button class="btn btn-dark btn-lg rounded-0 px-4">Thêm vào giỏ hàng</button>
            </form>
            <?php else: ?>
                <div class="alert alert-secondary mt-3">Sản phẩm hiện đã hết hàng hoặc tạm ngừng bán.</div>
            <?php endif; ?>
        </div>
    </div>

    <hr class="my-5">
    <h2 class="h4 mb-3">Đánh giá sản phẩm</h2>
    <?php if ($reviews): foreach ($reviews as $r): ?>
        <div class="review-item">
            <b><?= e($r['full_name']) ?></b> <span class="text-warning"><?= str_repeat('★', (int) $r['rating']) . str_repeat('☆', 5 - (int) $r['rating']) ?></span>
            <small class="text-secondary"><?= e(substr($r['created_at'], 0, 10)) ?></small>
            <?php if ($r['comment']): ?><p class="mb-0"><?= nl2br(e($r['comment'])) ?></p><?php endif; ?>
        </div>
    <?php endforeach; else: ?><p class="text-secondary">Chưa có đánh giá nào.</p><?php endif; ?>

    <?php if ($canReview): ?>
        <form action="<?= url('/review') ?>" method="post" class="mt-3 filter-box" style="max-width:520px">
            <?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $product['id'] ?>">
            <h3 class="h6">Viết đánh giá của bạn</h3>
            <select name="rating" class="form-select mb-2" required>
                <option value="">-- Chọn số sao --</option>
                <?php for ($i = 5; $i >= 1; $i--): ?><option value="<?= $i ?>"><?= $i ?> sao</option><?php endfor; ?>
            </select>
            <textarea name="comment" rows="3" maxlength="1000" class="form-control mb-2" placeholder="Nhận xét của bạn..."></textarea>
            <button class="btn btn-dark rounded-0">Gửi đánh giá</button>
        </form>
    <?php elseif ($hasReviewed): ?><p class="small text-secondary mt-2">Bạn đã gửi đánh giá cho sản phẩm này.</p>
    <?php else: ?><p class="small text-secondary mt-2">Chỉ khách đã mua sản phẩm (đơn hoàn thành) mới có thể đánh giá.</p><?php endif; ?>

    <?php if ($related): ?>
        <h2 class="h4 mt-5 mb-3">Sản phẩm cùng danh mục</h2>
        <div class="row g-3"><?php foreach ($related as $p): partial('product_card', ['p' => $p]); endforeach; ?></div>
    <?php endif; ?>
</section>
