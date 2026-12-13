<h1 class="h4 mb-3">Quản lý đánh giá</h1>
<form method="get" class="d-flex gap-2 mb-3"><select name="status" class="form-select" style="max-width:220px"><option value="">Tất cả</option>
<?php foreach (['pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt', 'hidden' => 'Đã ẩn'] as $k => $v): ?><option value="<?= $k ?>" <?= $status === $k ? 'selected' : '' ?>><?= $v ?></option><?php endforeach; ?></select><button class="btn btn-outline-dark">Lọc</button></form>
<div class="table-responsive"><table class="table table-bordered align-middle bg-white">
<thead class="table-light"><tr><th>Sản phẩm</th><th>Khách</th><th>Sao</th><th>Nhận xét</th><th>Trạng thái</th><th style="width:230px"></th></tr></thead>
<tbody><?php foreach ($reviews as $r): ?>
<tr><td><?= e($r['product_name']) ?></td><td><?= e($r['full_name']) ?></td><td class="text-warning"><?= str_repeat('★', (int) $r['rating']) ?></td><td><?= e($r['comment'] ?? '') ?></td>
<td><span class="badge <?= ['pending' => 'bg-warning text-dark', 'approved' => 'bg-success', 'hidden' => 'bg-secondary'][$r['status']] ?>"><?= ['pending' => 'Chờ duyệt', 'approved' => 'Đã duyệt', 'hidden' => 'Đã ẩn'][$r['status']] ?></span></td>
<td><form method="post" action="<?= url('/admin/reviews/update') ?>" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>">
<?php if ($r['status'] !== 'approved'): ?><button name="status" value="approved" class="btn btn-outline-success btn-sm">Duyệt</button><?php endif; ?>
<?php if ($r['status'] !== 'hidden'): ?><button name="status" value="hidden" class="btn btn-outline-secondary btn-sm">Ẩn</button><?php endif; ?></form>
<form method="post" action="<?= url('/admin/reviews/delete') ?>" class="d-inline"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $r['id'] ?>"><button class="btn btn-outline-danger btn-sm" onclick="return confirm('Xóa đánh giá này?')">Xóa</button></form></td></tr>
<?php endforeach; if (!$reviews): ?><tr><td colspan="6" class="text-center text-secondary">Chưa có đánh giá.</td></tr><?php endif; ?></tbody></table></div>
<?php partial('pagination', ['page' => $page, 'pages' => $pages, 'base' => '/admin/reviews']); ?>
