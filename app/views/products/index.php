<?php
$gl = ['male' => 'Nam', 'female' => 'Nữ'];
$heading = $filters['gender'] && isset($gl[$filters['gender']]) ? 'Thời trang ' . $gl[$filters['gender']] : 'Tất cả sản phẩm';
if ($filters['q'] !== '') { $heading = 'Kết quả tìm kiếm: "' . $filters['q'] . '"'; }
?>
<section class="container section-space-sm">
    <div class="d-flex flex-wrap justify-content-between align-items-end mb-3 gap-2">
        <div><h1 class="page-title"><?= e($heading) ?></h1><span class="text-secondary small"><?= (int) $total ?> sản phẩm</span></div>
    </div>
    <div class="row g-4">
        <aside class="col-lg-3">
            <form method="get" action="<?= url('/products') ?>" class="filter-box">
                <?php if ($filters['gender']): ?><input type="hidden" name="gender" value="<?= e($filters['gender']) ?>"><?php endif; ?>
                <div class="mb-3"><label class="form-label fw-bold">Từ khóa</label>
                    <input type="text" name="q" class="form-control" value="<?= e($filters['q']) ?>" placeholder="Tên sản phẩm..."></div>
                <div class="mb-3"><label class="form-label fw-bold">Danh mục</label>
                    <select name="category" class="form-select"><option value="">Tất cả</option>
                    <?php foreach ($categories as $parent): ?>
                        <option value="<?= (int) $parent['id'] ?>" <?= $filters['category'] == $parent['id'] ? 'selected' : '' ?>><?= e($parent['name']) ?></option>
                        <?php foreach ($parent['children'] as $c): ?>
                            <option value="<?= (int) $c['id'] ?>" <?= $filters['category'] == $c['id'] ? 'selected' : '' ?>>&nbsp;&nbsp;– <?= e($c['name']) ?></option>
                        <?php endforeach; ?>
                    <?php endforeach; ?></select></div>
                <div class="mb-3"><label class="form-label fw-bold">Khoảng giá (₫)</label>
                    <div class="d-flex gap-2">
                        <input type="number" min="0" name="min_price" class="form-control" placeholder="Từ" value="<?= e($filters['min_price']) ?>">
                        <input type="number" min="0" name="max_price" class="form-control" placeholder="Đến" value="<?= e($filters['max_price']) ?>">
                    </div></div>
                <div class="mb-3"><label class="form-label fw-bold">Kích thước</label>
                    <select name="size" class="form-select"><option value="">Tất cả</option>
                    <?php foreach ($sizes as $s): ?><option value="<?= (int) $s['id'] ?>" <?= $filters['size'] == $s['id'] ? 'selected' : '' ?>><?= e($s['name']) ?></option><?php endforeach; ?></select></div>
                <div class="mb-3"><label class="form-label fw-bold">Màu sắc</label>
                    <select name="color" class="form-select"><option value="">Tất cả</option>
                    <?php foreach ($colors as $c): ?><option value="<?= (int) $c['id'] ?>" <?= $filters['color'] == $c['id'] ? 'selected' : '' ?>><?= e($c['name']) ?></option><?php endforeach; ?></select></div>
                <div class="mb-3"><label class="form-label fw-bold">Sắp xếp</label>
                    <select name="sort" class="form-select">
                        <?php foreach (['newest' => 'Mới nhất', 'price_asc' => 'Giá tăng dần', 'price_desc' => 'Giá giảm dần', 'name' => 'Tên A-Z'] as $k => $v): ?>
                            <option value="<?= $k ?>" <?= $filters['sort'] === $k ? 'selected' : '' ?>><?= $v ?></option>
                        <?php endforeach; ?></select></div>
                <button class="btn btn-dark w-100 rounded-0">Lọc sản phẩm</button>
                <a href="<?= url('/products') ?>" class="btn btn-link w-100 text-secondary">Xóa bộ lọc</a>
            </form>
        </aside>
        <div class="col-lg-9">
            <?php if ($products): ?>
                <div class="row g-3"><?php foreach ($products as $p): partial('product_card', ['p' => $p]); endforeach; ?></div>
                <?php partial('pagination', ['page' => $page, 'pages' => $pages, 'base' => '/products']); ?>
            <?php else: ?>
                <div class="empty-products"><div class="empty-icon">✦</div><h3>Không tìm thấy sản phẩm</h3><p class="mb-0">Hãy thử đổi từ khóa hoặc bỏ bớt bộ lọc.</p></div>
            <?php endif; ?>
        </div>
    </div>
</section>
