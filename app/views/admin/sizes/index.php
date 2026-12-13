<h1 class="h4 mb-3">Quản lý kích thước</h1>
<div class="row g-4"><div class="col-lg-7"><div class="table-responsive"><table class="table table-bordered align-middle bg-white">
<thead class="table-light"><tr><th>ID</th><th>Kích thước</th><th>Thứ tự</th><th>Đang dùng</th><th style="width:150px"></th></tr></thead>
<tbody><?php foreach ($sizes as $s): ?><tr><td><?= (int) $s['id'] ?></td><td><?= e($s['name']) ?></td><td><?= (int) $s['sort_order'] ?></td><td><?= (int) $s['used'] ?> biến thể</td>
<td><a class="btn btn-outline-dark btn-sm" href="<?= url('/admin/sizes?edit=' . (int) $s['id']) ?>">Sửa</a>
<form class="d-inline" method="post" action="<?= url('/admin/sizes/delete') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $s['id'] ?>"><button class="btn btn-outline-danger btn-sm" onclick="return confirm('Xóa kích thước này?')">Xóa</button></form></td></tr>
<?php endforeach; ?></tbody></table></div></div>
<div class="col-lg-5"><?php $cur = null; foreach ($sizes as $s) { if ($edit && $s['id'] == $edit) { $cur = $s; } } ?>
<form method="post" action="<?= url('/admin/sizes/save') ?>" class="filter-box"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) ($cur['id'] ?? 0) ?>">
<h2 class="h6"><?= $cur ? 'Sửa kích thước' : 'Thêm kích thước' ?></h2>
<div class="mb-3"><label class="form-label">Tên (ví dụ: M, L, XL)</label><input type="text" name="name" class="form-control" value="<?= e($cur['name'] ?? '') ?>" required></div>
<div class="mb-3"><label class="form-label">Thứ tự hiển thị</label><input type="number" min="0" name="sort_order" class="form-control" value="<?= (int) ($cur['sort_order'] ?? 0) ?>"></div>
<button class="btn btn-dark">Lưu</button> <?php if ($cur): ?><a href="<?= url('/admin/sizes') ?>" class="btn btn-outline-secondary">Hủy</a><?php endif; ?></form></div></div>
