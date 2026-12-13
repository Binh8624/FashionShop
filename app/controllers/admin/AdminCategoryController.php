<?php

class AdminCategoryController extends AdminBaseController
{
    public function index(): void
    {
        $this->adminView('admin/categories/index', [
            'title' => 'Danh mục - Quản trị', 'active' => 'categories',
            'categories' => (new CategoryModel())->allWithParent(),
        ]);
    }

    public function form(): void
    {
        $cats = new CategoryModel();
        $id = $this->intInput('id');
        $category = $id > 0 ? $cats->find($id) : null;
        if ($id > 0 && !$category) {
            $this->notFound();
        }
        $this->renderForm($category, []);
    }

    private function renderForm(?array $category, array $errors): void
    {
        $this->adminView('admin/categories/form', [
            'title' => ($category ? 'Sửa' : 'Thêm') . ' danh mục - Quản trị', 'active' => 'categories',
            'category' => $category, 'errors' => $errors,
            'parents' => (new CategoryModel())->parents(),
        ]);
    }

    public function save(): void
    {
        $cats = new CategoryModel();
        $id = $this->intInput('id');
        $name = $this->input('name');
        $parentId = $this->intInput('parent_id') ?: null;
        $desc = $this->input('description');
        $status = $this->input('status');
        $errors = [];

        if ($name === '' || mb_strlen($name) > 120) {
            $errors[] = 'Tên danh mục không được để trống (tối đa 120 ký tự).';
        }
        if (!in_array($status, ['active', 'inactive'], true)) {
            $errors[] = 'Trạng thái không hợp lệ.';
        }
        if ($parentId !== null) {
            $parent = $cats->find($parentId);
            if (!$parent || $parent['parent_id'] !== null || $parentId === $id) {
                $errors[] = 'Danh mục cha không hợp lệ.';
            } elseif ($id > 0 && $cats->hasChildren($id)) {
                $errors[] = 'Danh mục này đang có danh mục con nên không thể đặt làm danh mục con.';
            }
        }

        $slug = slugify($name);
        $base = $slug;
        for ($i = 2; $cats->slugExists($slug, $id); $i++) {
            $slug = $base . '-' . $i;
        }

        if ($errors) {
            $this->renderForm(['id' => $id, 'name' => $name, 'parent_id' => $parentId, 'description' => $desc, 'status' => $status] ?: null, $errors);
            return;
        }
        $cats->save($id, $parentId, $name, $slug, $desc ?: null, $status);
        flash('success', $id > 0 ? 'Đã cập nhật danh mục.' : 'Đã thêm danh mục mới.');
        $this->redirect('/admin/categories');
    }

    public function delete(): void
    {
        $cats = new CategoryModel();
        $id = $this->intInput('id');
        if (!$cats->find($id)) {
            $this->notFound();
        }
        if ($cats->hasProducts($id)) {
            flash('danger', 'Không thể xóa: danh mục đang có sản phẩm. Hãy chuyển sản phẩm sang danh mục khác hoặc chuyển trạng thái sang "Ẩn".');
        } elseif ($cats->hasChildren($id)) {
            flash('danger', 'Không thể xóa: danh mục đang có danh mục con.');
        } else {
            $cats->delete($id);
            flash('success', 'Đã xóa danh mục.');
        }
        $this->redirect('/admin/categories');
    }
}
