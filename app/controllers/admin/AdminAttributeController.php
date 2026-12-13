<?php

// Quản lý kích thước (sizes) và màu sắc (colors)
class AdminAttributeController extends AdminBaseController
{
    public function sizes(): void
    {
        $this->adminView('admin/sizes/index', [
            'title' => 'Kích thước - Quản trị', 'active' => 'sizes',
            'sizes' => (new SizeModel())->all(),
            'edit' => $this->intInput('edit') ?: null,
        ]);
    }

    public function saveSize(): void
    {
        $sizes = new SizeModel();
        $id = $this->intInput('id');
        $name = strtoupper($this->input('name'));
        $sort = $this->input('sort_order', '0');

        if ($name === '' || mb_strlen($name) > 30) {
            flash('danger', 'Tên kích thước không được để trống (tối đa 30 ký tự).');
        } elseif (!ctype_digit($sort)) {
            flash('danger', 'Thứ tự phải là số nguyên không âm.');
        } elseif ($sizes->nameExists($name, $id)) {
            flash('danger', 'Kích thước này đã tồn tại.');
        } else {
            $sizes->save($id, $name, (int) $sort);
            flash('success', $id > 0 ? 'Đã cập nhật kích thước.' : 'Đã thêm kích thước.');
        }
        $this->redirect('/admin/sizes');
    }

    public function deleteSize(): void
    {
        $sizes = new SizeModel();
        $id = $this->intInput('id');
        if ($sizes->isUsed($id)) {
            flash('danger', 'Không thể xóa: kích thước đang được dùng trong sản phẩm.');
        } else {
            $sizes->delete($id);
            flash('success', 'Đã xóa kích thước.');
        }
        $this->redirect('/admin/sizes');
    }

    public function colors(): void
    {
        $this->adminView('admin/colors/index', [
            'title' => 'Màu sắc - Quản trị', 'active' => 'colors',
            'colors' => (new ColorModel())->all(),
            'edit' => $this->intInput('edit') ?: null,
        ]);
    }

    public function saveColor(): void
    {
        $colors = new ColorModel();
        $id = $this->intInput('id');
        $name = $this->input('name');
        $hex = $this->input('hex_code');

        if ($name === '' || mb_strlen($name) > 60) {
            flash('danger', 'Tên màu không được để trống (tối đa 60 ký tự).');
        } elseif ($hex !== '' && !preg_match('/^#[0-9A-Fa-f]{6}$/', $hex)) {
            flash('danger', 'Mã màu phải có dạng #RRGGBB, ví dụ #FF0000.');
        } elseif ($colors->nameExists($name, $id)) {
            flash('danger', 'Màu này đã tồn tại.');
        } else {
            $colors->save($id, $name, $hex ?: null);
            flash('success', $id > 0 ? 'Đã cập nhật màu sắc.' : 'Đã thêm màu sắc.');
        }
        $this->redirect('/admin/colors');
    }

    public function deleteColor(): void
    {
        $colors = new ColorModel();
        $id = $this->intInput('id');
        if ($colors->isUsed($id)) {
            flash('danger', 'Không thể xóa: màu đang được dùng trong sản phẩm.');
        } else {
            $colors->delete($id);
            flash('success', 'Đã xóa màu sắc.');
        }
        $this->redirect('/admin/colors');
    }
}
