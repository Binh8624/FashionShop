<div class="d-flex justify-content-between mb-3"><h1 class="h4 mb-0">Mã giảm giá</h1><a href="<?= url('/admin/coupons/form') ?>" class="btn btn-dark btn-sm">+ Thêm mã</a></div>
<div class="table-responsive"><table class="table table-bordered align-middle bg-white">
<thead class="table-light"><tr><th>Mã</th><th>Giảm</th><th>Đơn tối thiểu</th><th>Đã dùng</th><th>Thời hạn</th><th>Trạng thái</th><th style="width:150px"></th></tr></thead>
<tbody><?php foreach ($coupons as $c): ?>
<tr><td class="fw-bold"><?= e($c['code']) ?></td>
<td><?= $c['discount_type'] === 'percent' ? rtrim(rtrim(number_format((float) $c['discount_value'], 2), '0'), '.') . '%' . ($c['max_discount'] ? ' (tối đa ' . money($c['max_discount']) . ')' : '') : money($c['discount_value']) ?></td>
<td><?= money($c['min_order_value']) ?></td><td><?= (int) $c['used_count'] ?><?= $c['usage_limit'] !== null ? ' / ' . (int) $c['usage_limit'] : '' ?></td>
<td class="small"><?= e($c['starts_at'] ? substr($c['starts_at'], 0, 10) : '—') ?> → <?= e($c['expires_at'] ? substr($c['expires_at'], 0, 10) : '—') ?></td>
<td><span class="badge <?= $c['status'] === 'active' ? 'bg-success' : 'bg-secondary' ?>"><?= $c['status'] === 'active' ? 'Đang áp dụng' : 'Ngừng' ?></span></td>
<td><a class="btn btn-outline-dark btn-sm" href="<?= url('/admin/coupons/form?id=' . (int) $c['id']) ?>">Sửa</a>
<form class="d-inline" method="post" action="<?= url('/admin/coupons/delete') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $c['id'] ?>"><button class="btn btn-outline-danger btn-sm" onclick="return confirm('Xóa mã giảm giá này?')">Xóa</button></form></td></tr>
<?php endforeach; if (!$coupons): ?><tr><td colspan="7" class="text-center text-secondary">Chưa có mã giảm giá.</td></tr><?php endif; ?></tbody></table></div>
