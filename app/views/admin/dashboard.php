<div class="row g-3 mb-4">
    <?php foreach ([
        ['Doanh thu (đơn hoàn thành)', money($orderStats['revenue'])],
        ['Tổng đơn hàng', $orderStats['total']],
        ['Đơn chờ xác nhận', $orderStats['pending']],
        ['Khách hàng', $customers],
        ['Sản phẩm', $productCount],
        ['Đánh giá chờ duyệt', $pendingReviews],
    ] as [$label, $val]): ?>
        <div class="col-6 col-lg-4 col-xl-2"><div class="stat-card"><small><?= e($label) ?></small><b><?= e($val) ?></b></div></div>
    <?php endforeach; ?>
</div>
<div class="row g-4">
    <div class="col-lg-6"><div class="filter-box">
        <h2 class="h6 mb-3">Doanh thu 6 tháng gần nhất</h2>
        <?php foreach ($monthly as $m => $amount): ?>
            <div class="bar-row"><span class="bar-label"><?= e(substr($m, 5) . '/' . substr($m, 0, 4)) ?></span>
                <div class="bar-track"><div class="bar-fill" style="width: <?= round($amount / $maxMonthly * 100) ?>%"></div></div>
                <span class="bar-val"><?= money($amount) ?></span></div>
        <?php endforeach; ?>
        <p class="small text-secondary mb-0 mt-2">Doanh thu tính theo các đơn có trạng thái "Hoàn thành".</p>
    </div></div>
    <div class="col-lg-6"><div class="filter-box">
        <h2 class="h6 mb-3">Sản phẩm bán chạy</h2>
        <?php if ($topSelling): ?><table class="table table-sm mb-0"><tbody><?php foreach ($topSelling as $t): ?>
            <tr><td><?= e($t['product_name']) ?></td><td class="text-end"><?= (int) $t['sold'] ?> đã bán</td></tr><?php endforeach; ?></tbody></table>
        <?php else: ?><p class="text-secondary mb-0">Chưa có dữ liệu bán hàng.</p><?php endif; ?>
    </div></div>
    <div class="col-lg-7"><div class="filter-box">
        <div class="d-flex justify-content-between"><h2 class="h6 mb-3">Đơn hàng mới nhất</h2><a href="<?= url('/admin/orders') ?>" class="small">Xem tất cả</a></div>
        <?php if ($recent): ?><div class="table-responsive"><table class="table table-sm align-middle mb-0"><tbody><?php foreach ($recent as $o): ?>
            <tr><td><a href="<?= url('/admin/order?id=' . (int) $o['id']) ?>"><?= e($o['order_code']) ?></a></td><td><?= e($o['user_name']) ?></td>
                <td><?= money($o['total_amount']) ?></td><td><span class="badge <?= order_status_class($o['order_status']) ?>"><?= e(order_status_label($o['order_status'])) ?></span></td></tr>
        <?php endforeach; ?></tbody></table></div><?php else: ?><p class="text-secondary mb-0">Chưa có đơn hàng.</p><?php endif; ?>
    </div></div>
    <div class="col-lg-5"><div class="filter-box">
        <h2 class="h6 mb-3">Sắp hết hàng (≤ 5)</h2>
        <?php if ($lowStock): ?><table class="table table-sm mb-0"><tbody><?php foreach ($lowStock as $l): ?>
            <tr><td><?= e($l['name']) ?> <small class="text-secondary">(<?= e($l['size_name']) ?>/<?= e($l['color_name']) ?>)</small></td><td class="text-end"><?= (int) $l['stock_quantity'] ?></td></tr>
        <?php endforeach; ?></tbody></table><?php else: ?><p class="text-secondary mb-0">Không có biến thể nào sắp hết.</p><?php endif; ?>
    </div></div>
</div>
