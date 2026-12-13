<?php

class AdminProductController extends AdminBaseController
{
    public function index(): void
    {
        $q = $this->input('q');
        $status = $this->input('status');
        $page = max(1, $this->intInput('page', 1));
        [$products, $total] = (new ProductModel())->adminSearch($q, $status, $page, ADMIN_PER_PAGE);

        $this->adminView('admin/products/index', [
            'title' => 'Sản phẩm - Quản trị', 'active' => 'products',
            'products' => $products, 'total' => $total, 'page' => $page,
            'pages' => max(1, (int) ceil($total / ADMIN_PER_PAGE)), 'q' => $q, 'status' => $status,
        ]);
    }

    public function form(): void
    {
        $id = $this->intInput('id');
        $product = $id > 0 ? (new ProductModel())->find($id) : null;
        if ($id > 0 && !$product) {
            $this->notFound();
        }
        $this->renderForm($product, []);
    }

    private function renderForm(?array $product, array $errors): void
    {
        $variants = ($product && !empty($product['id'])) ? (new VariantModel())->forProduct((int) $product['id']) : [];
        $this->adminView('admin/products/form', [
            'title' => ($product && !empty($product['id']) ? 'Sửa' : 'Thêm') . ' sản phẩm - Quản trị', 'active' => 'products',
            'product' => $product, 'errors' => $errors, 'variants' => $variants,
            'categories' => (new CategoryModel())->allWithParent(),
            'sizes' => (new SizeModel())->all(), 'colors' => (new ColorModel())->all(),
        ]);
    }

    public function save(): void
    {
        $products = new ProductModel();
        $id = $this->intInput('id');
        $old = $id > 0 ? $products->find($id) : null;
        if ($id > 0 && !$old) {
            $this->notFound();
        }

        $d = [
            'category_id' => $this->intInput('category_id'),
            'name' => $this->input('name'),
            'description' => $this->input('description'),
            'price' => $this->input('price'),
            'sale_price' => $this->input('sale_price'),
            'gender' => $this->input('gender'),
            'status' => $this->input('status'),
            'image' => $old['image'] ?? null,
        ];
        $errors = [];

        if ($d['name'] === '' || mb_strlen($d['name']) > 200) {
            $errors[] = 'Tên sản phẩm không được để trống (tối đa 200 ký tự).';
        }
        if (!(new CategoryModel())->find($d['category_id'])) {
            $errors[] = 'Vui lòng chọn danh mục.';
        }
        if (!is_numeric($d['price']) || (float) $d['price'] <= 0) {
            $errors[] = 'Giá bán phải là số lớn hơn 0.';
        }
        if ($d['sale_price'] !== '' && (!is_numeric($d['sale_price']) || (float) $d['sale_price'] <= 0 || (float) $d['sale_price'] >= (float) $d['price'])) {
            $errors[] = 'Giá khuyến mãi phải lớn hơn 0 và nhỏ hơn giá bán.';
        }
        if (!in_array($d['gender'], ['male', 'female', 'unisex'], true)) {
            $errors[] = 'Giới tính không hợp lệ.';
        }
        if (!in_array($d['status'], ['active', 'inactive', 'out_of_stock'], true)) {
            $errors[] = 'Trạng thái không hợp lệ.';
        }

        // Xử lý ảnh tải lên
        $newImage = null;
        if (!empty($_FILES['image']['name'])) {
            [$newImage, $imgError] = $this->uploadImage($_FILES['image']);
            if ($imgError) {
                $errors[] = $imgError;
            }
        }

        if ($errors) {
            $this->renderForm($old ? array_merge($old, $d, ['id' => $id]) : $d, $errors);
            return;
        }

        if ($newImage) {
            $this->deleteImage($old['image'] ?? null);
            $d['image'] = $newImage;
        }
        $d['price'] = (float) $d['price'];
        $d['sale_price'] = $d['sale_price'] === '' ? null : (float) $d['sale_price'];
        $d['description'] = $d['description'] ?: null;

        $slug = slugify($d['name']);
        $base = $slug;
        for ($i = 2; $products->slugExists($slug, $id); $i++) {
            $slug = $base . '-' . $i;
        }
        $d['slug'] = $slug;

        $newId = $products->save($id, $d);
        if ($id > 0) {
            flash('success', 'Đã cập nhật sản phẩm.');
            $this->redirect('/admin/products');
        }
        flash('success', 'Đã thêm sản phẩm. Hãy thêm kích thước, màu sắc và số lượng tồn kho bên dưới.');
        $this->redirect('/admin/products/form?id=' . $newId);
    }

    public function status(): void
    {
        $products = new ProductModel();
        $product = $products->find($this->intInput('id'));
        $status = $this->input('status');
        if (!$product || !in_array($status, ['active', 'inactive', 'out_of_stock'], true)) {
            $this->notFound();
        }
        $products->setStatus((int) $product['id'], $status);
        flash('success', 'Đã chuyển trạng thái sản phẩm sang "' . product_status_label($status) . '".');
        $this->redirect('/admin/products');
    }

    // ----- Biến thể (kích thước + màu + tồn kho) -----
    public function saveVariant(): void
    {
        $variants = new VariantModel();
        $productId = $this->intInput('product_id');
        $product = (new ProductModel())->find($productId);
        if (!$product) {
            $this->notFound();
        }
        $back = '/admin/products/form?id=' . $productId;
        $sizeId = $this->intInput('size_id');
        $colorId = $this->intInput('color_id');
        $stock = $this->input('stock_quantity');

        if ($sizeId < 1 || $colorId < 1) {
            flash('danger', 'Vui lòng chọn kích thước và màu sắc.');
        } elseif (!ctype_digit($stock)) {
            flash('danger', 'Số lượng tồn kho phải là số nguyên không âm.');
        } elseif ($variants->exists($productId, $sizeId, $colorId)) {
            flash('danger', 'Biến thể (kích thước + màu) này đã tồn tại. Hãy sửa số lượng ở bảng bên dưới.');
        } else {
            $sku = strtoupper('SP' . $productId . '-S' . $sizeId . '-C' . $colorId);
            for ($i = 2; $variants->skuExists($sku); $i++) {
                $sku = strtoupper('SP' . $productId . '-S' . $sizeId . '-C' . $colorId . '-' . $i);
            }
            $variants->create($productId, $sizeId, $colorId, $sku, (int) $stock);
            flash('success', 'Đã thêm biến thể.');
        }
        $this->redirect($back);
    }

    public function updateVariant(): void
    {
        $variants = new VariantModel();
        $variant = $variants->find($this->intInput('id'));
        if (!$variant) {
            $this->notFound();
        }
        $stock = $this->input('stock_quantity');
        if (!ctype_digit($stock)) {
            flash('danger', 'Số lượng tồn kho phải là số nguyên không âm.');
        } else {
            $variants->updateStock((int) $variant['id'], (int) $stock);
            flash('success', 'Đã cập nhật tồn kho.');
        }
        $this->redirect('/admin/products/form?id=' . $variant['product_id']);
    }

    public function deleteVariant(): void
    {
        $variants = new VariantModel();
        $variant = $variants->find($this->intInput('id'));
        if (!$variant) {
            $this->notFound();
        }
        $variants->delete((int) $variant['id']);
        flash('success', 'Đã xóa biến thể.');
        $this->redirect('/admin/products/form?id=' . $variant['product_id']);
    }

    // ----- Ảnh -----
    // Trả về [đường dẫn tương đối, thông báo lỗi]
    private function uploadImage(array $file): array
    {
        if ($file['error'] !== UPLOAD_ERR_OK) {
            return [null, 'Tải ảnh lên không thành công.'];
        }
        if ($file['size'] > MAX_UPLOAD_SIZE) {
            return [null, 'Ảnh quá lớn (tối đa 2MB).'];
        }
        $mime = (new finfo(FILEINFO_MIME_TYPE))->file($file['tmp_name']);
        $allowed = ['image/jpeg' => 'jpg', 'image/png' => 'png', 'image/webp' => 'webp'];
        if (!isset($allowed[$mime])) {
            return [null, 'Chỉ chấp nhận ảnh JPG, PNG hoặc WEBP.'];
        }
        if (!is_dir(UPLOAD_DIR)) {
            mkdir(UPLOAD_DIR, 0775, true);
        }
        $fileName = bin2hex(random_bytes(8)) . '.' . $allowed[$mime];
        if (!move_uploaded_file($file['tmp_name'], UPLOAD_DIR . $fileName)) {
            return [null, 'Không lưu được ảnh lên máy chủ.'];
        }
        return ['uploads/products/' . $fileName, null];
    }

    private function deleteImage(?string $path): void
    {
        // Chỉ xóa ảnh do người dùng tải lên (tên ngẫu nhiên 16 ký tự hex), giữ lại ảnh mẫu
        if ($path && preg_match('#^uploads/products/[0-9a-f]{16}\.(jpg|png|webp)$#', $path)) {
            @unlink(__DIR__ . '/../../../public/' . $path);
        }
    }
}
