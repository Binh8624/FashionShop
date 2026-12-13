<?php

class AdminCouponController extends AdminBaseController
{
    public function index(): void
    {
        $this->adminView('admin/coupons/index', [
            'title' => 'Mã giảm giá - Quản trị', 'active' => 'coupons',
            'coupons' => (new CouponModel())->all(),
        ]);
    }

    public function form(): void
    {
        $id = $this->intInput('id');
        $coupon = $id > 0 ? (new CouponModel())->find($id) : null;
        if ($id > 0 && !$coupon) {
            $this->notFound();
        }
        $this->adminView('admin/coupons/form', [
            'title' => ($coupon ? 'Sửa' : 'Thêm') . ' mã giảm giá - Quản trị', 'active' => 'coupons',
            'coupon' => $coupon, 'errors' => [],
        ]);
    }

    public function save(): void
    {
        $coupons = new CouponModel();
        $id = $this->intInput('id');
        $d = [
            'code' => strtoupper($this->input('code')),
            'discount_type' => $this->input('discount_type'),
            'discount_value' => $this->input('discount_value'),
            'min_order_value' => $this->input('min_order_value', '0') ?: '0',
            'max_discount' => $this->input('max_discount'),
            'usage_limit' => $this->input('usage_limit'),
            'starts_at' => $this->input('starts_at'),
            'expires_at' => $this->input('expires_at'),
            'status' => $this->input('status'),
        ];
        $errors = [];

        if (!preg_match('/^[A-Z0-9_-]{3,50}$/', $d['code'])) {
            $errors[] = 'Mã giảm giá gồm 3-50 ký tự chữ, số, gạch ngang hoặc gạch dưới.';
        } elseif ($coupons->codeExists($d['code'], $id)) {
            $errors[] = 'Mã giảm giá này đã tồn tại.';
        }
        if (!in_array($d['discount_type'], ['percent', 'fixed'], true)) {
            $errors[] = 'Loại giảm giá không hợp lệ.';
        }
        if (!is_numeric($d['discount_value']) || (float) $d['discount_value'] <= 0) {
            $errors[] = 'Giá trị giảm phải lớn hơn 0.';
        } elseif ($d['discount_type'] === 'percent' && (float) $d['discount_value'] > 100) {
            $errors[] = 'Giảm theo phần trăm không được quá 100%.';
        }
        if (!is_numeric($d['min_order_value']) || (float) $d['min_order_value'] < 0) {
            $errors[] = 'Giá trị đơn tối thiểu không hợp lệ.';
        }
        if ($d['max_discount'] !== '' && (!is_numeric($d['max_discount']) || (float) $d['max_discount'] <= 0)) {
            $errors[] = 'Mức giảm tối đa không hợp lệ.';
        }
        if ($d['usage_limit'] !== '' && !ctype_digit($d['usage_limit'])) {
            $errors[] = 'Số lượt sử dụng phải là số nguyên không âm.';
        }
        foreach (['starts_at', 'expires_at'] as $f) {
            if ($d[$f] !== '' && !strtotime($d[$f])) {
                $errors[] = 'Ngày giờ không hợp lệ.';
                break;
            }
        }
        if ($d['starts_at'] !== '' && $d['expires_at'] !== '' && strtotime($d['expires_at']) <= strtotime($d['starts_at'])) {
            $errors[] = 'Ngày hết hạn phải sau ngày bắt đầu.';
        }
        if (!in_array($d['status'], ['active', 'inactive'], true)) {
            $errors[] = 'Trạng thái không hợp lệ.';
        }

        if ($errors) {
            $this->adminView('admin/coupons/form', [
                'title' => 'Mã giảm giá - Quản trị', 'active' => 'coupons',
                'coupon' => $d + ['id' => $id], 'errors' => $errors,
            ]);
            return;
        }

        $d['discount_value'] = (float) $d['discount_value'];
        $d['min_order_value'] = (float) $d['min_order_value'];
        $d['max_discount'] = $d['max_discount'] === '' ? null : (float) $d['max_discount'];
        $d['usage_limit'] = $d['usage_limit'] === '' ? null : (int) $d['usage_limit'];
        $d['starts_at'] = $d['starts_at'] === '' ? null : date('Y-m-d H:i:s', strtotime($d['starts_at']));
        $d['expires_at'] = $d['expires_at'] === '' ? null : date('Y-m-d H:i:s', strtotime($d['expires_at']));

        $coupons->save($id, $d);
        flash('success', $id > 0 ? 'Đã cập nhật mã giảm giá.' : 'Đã thêm mã giảm giá.');
        $this->redirect('/admin/coupons');
    }

    public function delete(): void
    {
        $coupons = new CouponModel();
        $id = $this->intInput('id');
        if (!$coupons->find($id)) {
            $this->notFound();
        }
        if ($coupons->isUsed($id)) {
            flash('danger', 'Mã đã được sử dụng trong đơn hàng nên không thể xóa. Hãy chuyển sang trạng thái "Ngừng".');
        } else {
            $coupons->delete($id);
            flash('success', 'Đã xóa mã giảm giá.');
        }
        $this->redirect('/admin/coupons');
    }
}
