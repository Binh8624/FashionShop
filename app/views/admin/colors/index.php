<h1 class="h4 mb-3">Quản lý màu sắc</h1>
<div class="row g-4"><div class="col-lg-7"><div class="table-responsive"><table class="table table-bordered align-middle bg-white">
<thead class="table-light"><tr><th>ID</th><th>Màu</th><th>Mã màu</th><th>Đang dùng</th><th style="width:150px"></th></tr></thead>
<tbody><?php foreach ($colors as $c): ?><tr><td><?= (int) $c['id'] ?></td><td><span class="color-dot" style="background:<?= e($c['hex_code'] ?? '#ccc') ?>"></span> <?= e($c['name']) ?></td><td><?= e($c['hex_code'] ?? '') ?></td><td><?= (int) $c['used'] ?> biến thể</td>
<td><a class="btn btn-outline-dark btn-sm" href="<?= url('/admin/colors?edit=' . (int) $c['id']) ?>">Sửa</a>
<form class="d-inline" method="post" action="<?= url('/admin/colors/delete') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $c['id'] ?>"><button class="btn btn-outline-danger btn-sm" onclick="return confirm('Xóa màu này?')">Xóa</button></form></td></tr>
<?php endforeach; ?></tbody></table></div></div>
<div class="col-lg-5"><?php $cur = null; foreach ($colors as $c) { if ($edit && $c['id'] == $edit) { $cur = $c; } } ?>
<form method="post" action="<?= url('/admin/colors/save') ?>" class="filter-box"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) ($cur['id'] ?? 0) ?>">
<h2 class="h6"><?= $cur ? 'Sửa màu sắc' : 'Thêm màu sắc' ?></h2>
<div class="mb-3"><label class="form-label">Tên màu</label><input type="text" name="name" class="form-control" value="<?= e($cur['name'] ?? '') ?>" required></div>
<div class="mb-3"><label class="form-label">Mã màu (#RRGGBB)</label><input type="text" name="hex_code" class="form-control" placeholder="#000000" value="<?= e($cur['hex_code'] ?? '') ?>"></div>
<button class="btn btn-dark">Lưu</button> <?php if ($cur): ?><a href="<?= url('/admin/colors') ?>" class="btn btn-outline-secondary">Hủy</a><?php endif; ?></form></div></div>
