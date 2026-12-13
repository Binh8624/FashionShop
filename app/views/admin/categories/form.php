<?php $isEdit = !empty($category['id']); $c = $category ?? []; ?>
<h1 class="h4 mb-3"><?= $isEdit ? 'Sửa danh mục' : 'Thêm danh mục' ?></h1>
<?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" action="<?= url('/admin/categories/save') ?>" class="filter-box" style="max-width:640px" novalidate>
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) ($c['id'] ?? 0) ?>">
    <div class="mb-3"><label class="form-label">Tên danh mục</label><input type="text" name="name" class="form-control" value="<?= e($c['name'] ?? '') ?>" required></div>
    <div class="mb-3"><label class="form-label">Danh mục cha</label>
        <select name="parent_id" class="form-select"><option value="">— Không (danh mục gốc) —</option>
        <?php foreach ($parents as $p): if ($isEdit && $p['id'] == $c['id']) continue; ?>
            <option value="<?= (int) $p['id'] ?>" <?= ($c['parent_id'] ?? null) == $p['id'] ? 'selected' : '' ?>><?= e($p['name']) ?></option><?php endforeach; ?></select></div>
    <div class="mb-3"><label class="form-label">Mô tả</label><textarea name="description" rows="3" class="form-control"><?= e($c['description'] ?? '') ?></textarea></div>
    <div class="mb-3"><label class="form-label">Trạng thái</label>
        <select name="status" class="form-select"><option value="active" <?= ($c['status'] ?? 'active') === 'active' ? 'selected' : '' ?>>Hiển thị</option><option value="inactive" <?= ($c['status'] ?? '') === 'inactive' ? 'selected' : '' ?>>Ẩn</option></select></div>
    <button class="btn btn-dark">Lưu</button> <a href="<?= url('/admin/categories') ?>" class="btn btn-outline-secondary">Hủy</a>
</form>
