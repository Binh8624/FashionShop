<?php
// Thẻ sản phẩm. Cần biến $p (một dòng sản phẩm)
$final = effective_price($p);
$onSale = $final < (float) $p['price'];
$img = product_image_url($p['image'] ?? null);
?>
<div class="col-6 col-md-4 col-lg-3">
    <a class="product-card" href="<?= url('/product?id=' . (int) $p['id']) ?>">
        <div class="product-thumb">
            <?php if ($img): ?><img src="<?= e($img) ?>" alt="<?= e($p['name']) ?>" loading="lazy"><?php else: ?><span class="thumb-empty">FS</span><?php endif; ?>
            <?php if ($p['status'] === 'out_of_stock'): ?><span class="tag tag-out">Hết hàng</span>
            <?php elseif ($onSale): ?><span class="tag">-<?= round((1 - $final / (float) $p['price']) * 100) ?>%</span><?php endif; ?>
        </div>
        <div class="product-info">
            <small class="text-secondary"><?= e($p['category_name'] ?? '') ?></small>
            <h3><?= e($p['name']) ?></h3>
            <div class="price"><b><?= money($final) ?></b><?php if ($onSale): ?> <s><?= money($p['price']) ?></s><?php endif; ?></div>
        </div>
    </a>
</div>
