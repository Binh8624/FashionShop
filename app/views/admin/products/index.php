<div class="d-flex flex-wrap justify-content-between gap-2 mb-3"><h1 class="h4 mb-0">Danh sách sản phẩm</h1><a href="<?= url('/admin/products/form') ?>" class="btn btn-dark btn-sm">+ Thêm sản phẩm</a></div>
<form method="get" class="d-flex flex-wrap gap-2 mb-3">
    <input type="text" name="q" value="<?= e($q) ?>" class="form-control" style="max-width:260px" placeholder="Tìm theo tên...">
    <select name="status" class="form-select" style="max-width:180px"><option value="">Tất cả trạng thái</option>
        <?php foreach (['active', 'inactive', 'out_of_stock'] as $s): ?><option value="<?= $s ?>" <?= $status === $s ? 'selected' : '' ?>><?= product_status_label($s) ?></option><?php endforeach; ?></select>
    <button class="btn btn-outline-dark">Lọc</button>
</form>
<div class="table-responsive"><table class="table table-bordered align-middle bg-white">
<thead class="table-light"><tr><th>ID</th><th>Ảnh</th><th>Tên sản phẩm</th><th>Danh mục</th><th>Giá</th><th>Tồn kho</th><th>Trạng thái</th><th style="width:210px"></th></tr></thead>
<tbody><?php foreach ($products as $p): $img = product_image_url($p['image']); ?>
<tr><td><?= (int) $p['id'] ?></td><td><div class="cart-thumb" style="width:44px;height:56px"><?php if ($img): ?><img src="<?= e($img) ?>" alt=""><?php else: ?><span class="thumb-empty">FS</span><?php endif; ?></div></td>
    <td><?= e($p['name']) ?></td><td><?= e($p['category_name']) ?></td>
    <td><?= money(effective_price($p)) ?><?php if (effective_price($p) < (float) $p['price']): ?> <s class="small text-secondary"><?= money($p['price']) ?></s><?php endif; ?></td>
    <td><?= (int) $p['total_stock'] ?></td>
    <td><span class="badge <?= ['active' => 'bg-success', 'inactive' => 'bg-secondary', 'out_of_stock' => 'bg-warning text-dark'][$p['status']] ?>"><?= e(product_status_label($p['status'])) ?></span></td>
    <td><a class="btn btn-outline-dark btn-sm" href="<?= url('/admin/products/form?id=' . (int) $p['id']) ?>">Sửa</a>
        <form class="d-inline" method="post" action="<?= url('/admin/products/status') ?>"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $p['id'] ?>">
            <?php if ($p['status'] === 'inactive'): ?><button name="status" value="active" class="btn btn-outline-success btn-sm">Hiện</button>
            <?php else: ?><button name="status" value="inactive" class="btn btn-outline-secondary btn-sm" onclick="return confirm('Ẩn sản phẩm này khỏi cửa hàng?')">Ẩn</button><?php endif; ?></form></td></tr>
<?php endforeach; if (!$products): ?><tr><td colspan="8" class="text-center text-secondary">Không có sản phẩm.</td></tr><?php endif; ?></tbody></table></div>
<?php partial('pagination', ['page' => $page, 'pages' => $pages, 'base' => '/admin/products']); ?>
