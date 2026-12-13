<?php $isEdit = !empty($product['id']); $p = $product ?? []; ?>
<h1 class="h4 mb-3"><?= $isEdit ? 'Sửa sản phẩm' : 'Thêm sản phẩm' ?></h1>
<?php foreach ($errors as $er): ?><div class="alert alert-danger py-2"><?= e($er) ?></div><?php endforeach; ?>
<form method="post" action="<?= url('/admin/products/save') ?>" enctype="multipart/form-data" class="filter-box" novalidate>
    <?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) ($p['id'] ?? 0) ?>">
    <div class="row g-3">
        <div class="col-md-8"><label class="form-label">Tên sản phẩm</label><input type="text" name="name" class="form-control" value="<?= e($p['name'] ?? '') ?>" required></div>
        <div class="col-md-4"><label class="form-label">Danh mục</label><select name="category_id" class="form-select" required><option value="">-- Chọn --</option>
            <?php foreach ($categories as $c): ?><option value="<?= (int) $c['id'] ?>" <?= ($p['category_id'] ?? 0) == $c['id'] ? 'selected' : '' ?>><?= $c['parent_name'] ? e($c['parent_name']) . ' › ' : '' ?><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><label class="form-label">Giá bán (₫)</label><input type="number" min="0" name="price" class="form-control" value="<?= e($p['price'] ?? '') ?>" required></div>
        <div class="col-md-3"><label class="form-label">Giá khuyến mãi (₫)</label><input type="number" min="0" name="sale_price" class="form-control" value="<?= e($p['sale_price'] ?? '') ?>"></div>
        <div class="col-md-3"><label class="form-label">Dành cho</label><select name="gender" class="form-select">
            <?php foreach (['male', 'female', 'unisex'] as $g): ?><option value="<?= $g ?>" <?= ($p['gender'] ?? 'unisex') === $g ? 'selected' : '' ?>><?= gender_label($g) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><label class="form-label">Trạng thái</label><select name="status" class="form-select">
            <?php foreach (['active', 'inactive', 'out_of_stock'] as $s): ?><option value="<?= $s ?>" <?= ($p['status'] ?? 'active') === $s ? 'selected' : '' ?>><?= product_status_label($s) ?></option><?php endforeach; ?></select></div>
        <div class="col-12"><label class="form-label">Mô tả</label><textarea name="description" rows="4" class="form-control"><?= e($p['description'] ?? '') ?></textarea></div>
        <div class="col-md-6"><label class="form-label">Hình ảnh (JPG/PNG/WEBP, tối đa 2MB)</label><input type="file" name="image" accept="image/jpeg,image/png,image/webp" class="form-control">
            <?php if (!empty($p['image'])): ?><div class="mt-2"><img src="<?= e(product_image_url($p['image'])) ?>" alt="" style="height:90px"></div><?php endif; ?></div>
    </div>
    <div class="mt-3"><button class="btn btn-dark">Lưu sản phẩm</button> <a href="<?= url('/admin/products') ?>" class="btn btn-outline-secondary">Quay lại</a></div>
</form>

<?php if ($isEdit): ?>
<div class="filter-box mt-4">
    <h2 class="h5 mb-3">Kích thước, màu sắc và tồn kho</h2>
    <div class="table-responsive"><table class="table table-bordered align-middle bg-white">
        <thead class="table-light"><tr><th>Kích thước</th><th>Màu</th><th>SKU</th><th style="width:230px">Tồn kho</th><th style="width:80px"></th></tr></thead>
        <tbody><?php foreach ($variants as $v): ?>
        <tr><td><?= e($v['size_name']) ?></td><td><span class="color-dot" style="background:<?= e($v['hex_code'] ?? '#ccc') ?>"></span> <?= e($v['color_name']) ?></td><td><small><?= e($v['sku']) ?></small></td>
            <td><form method="post" action="<?= url('/admin/variants/update') ?>" class="d-flex gap-2"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $v['id'] ?>">
                <input type="number" min="0" name="stock_quantity" value="<?= (int) $v['stock_quantity'] ?>" class="form-control form-control-sm"><button class="btn btn-outline-dark btn-sm">Lưu</button></form></td>
            <td><form method="post" action="<?= url('/admin/variants/delete') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $v['id'] ?>">
                <button class="btn btn-outline-danger btn-sm" onclick="return confirm('Xóa biến thể này?')">Xóa</button></form></td></tr>
        <?php endforeach; if (!$variants): ?><tr><td colspan="5" class="text-center text-secondary">Chưa có biến thể. Hãy thêm bên dưới.</td></tr><?php endif; ?></tbody></table></div>
    <form method="post" action="<?= url('/admin/variants/save') ?>" class="row g-2 align-items-end"><?= csrf_field() ?><input type="hidden" name="product_id" value="<?= (int) $p['id'] ?>">
        <div class="col-md-3"><label class="form-label">Kích thước</label><select name="size_id" class="form-select" required><option value="">-- Chọn --</option>
            <?php foreach ($sizes as $s): ?><option value="<?= (int) $s['id'] ?>"><?= e($s['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><label class="form-label">Màu sắc</label><select name="color_id" class="form-select" required><option value="">-- Chọn --</option>
            <?php foreach ($colors as $c): ?><option value="<?= (int) $c['id'] ?>"><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
        <div class="col-md-3"><label class="form-label">Số lượng</label><input type="number" min="0" name="stock_quantity" value="0" class="form-control" required></div>
        <div class="col-md-3"><button class="btn btn-dark w-100">+ Thêm biến thể</button></div>
    </form>
</div>
<?php endif; ?>
