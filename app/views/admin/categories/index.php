<div class="d-flex justify-content-between mb-3"><h1 class="h4 mb-0">Danh sách danh mục</h1><a href="<?= url('/admin/categories/form') ?>" class="btn btn-dark btn-sm">+ Thêm danh mục</a></div>
<div class="table-responsive"><table class="table table-bordered align-middle bg-white">
<thead class="table-light"><tr><th>ID</th><th>Tên</th><th>Danh mục cha</th><th>Slug</th><th>Số SP</th><th>Trạng thái</th><th style="width:150px"></th></tr></thead>
<tbody><?php foreach ($categories as $c): ?>
<tr><td><?= (int) $c['id'] ?></td><td><?= $c['parent_id'] ? '&nbsp;&nbsp;– ' : '<b>' ?><?= e($c['name']) ?><?= $c['parent_id'] ? '' : '</b>' ?></td>
    <td><?= e($c['parent_name'] ?? '—') ?></td><td><?= e($c['slug']) ?></td><td><?= (int) $c['product_count'] ?></td>
    <td><span class="badge <?= $c['status'] === 'active' ? 'bg-success' : 'bg-secondary' ?>"><?= $c['status'] === 'active' ? 'Hiển thị' : 'Ẩn' ?></span></td>
    <td><a class="btn btn-outline-dark btn-sm" href="<?= url('/admin/categories/form?id=' . (int) $c['id']) ?>">Sửa</a>
        <form class="d-inline" method="post" action="<?= url('/admin/categories/delete') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $c['id'] ?>">
            <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Xóa danh mục này?')">Xóa</button></form></td></tr>
<?php endforeach; ?></tbody></table></div>
