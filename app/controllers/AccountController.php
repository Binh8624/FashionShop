<?php

class AccountController extends Controller
{
    public function profile(): void
    {
        $this->requireLogin();
        $this->view('account/profile', ['title' => 'Tài khoản - FashionShop', 'errors' => [], 'pwErrors' => []]);
    }

    public function updateProfile(): void
    {
        $user = $this->requireLogin();
        $name = $this->input('full_name');
        $phone = $this->input('phone');
        $errors = [];

        if ($name === '' || mb_strlen($name) > 150) {
            $errors[] = 'Họ tên không được để trống (tối đa 150 ký tự).';
        }
        if ($phone !== '' && !preg_match('/^(0|\+84)[0-9]{9,10}$/', $phone)) {
            $errors[] = 'Số điện thoại không hợp lệ.';
        }
        if ($errors) {
            $this->view('account/profile', ['title' => 'Tài khoản - FashionShop', 'errors' => $errors, 'pwErrors' => []]);
            return;
        }
        (new UserModel())->updateProfile((int) $user['id'], $name, $phone ?: null);
        flash('success', 'Đã cập nhật thông tin cá nhân.');
        $this->redirect('/profile');
    }

    public function changePassword(): void
    {
        $user = $this->requireLogin();
        $old = (string) ($_POST['old_password'] ?? '');
        $new = (string) ($_POST['new_password'] ?? '');
        $confirm = (string) ($_POST['new_password_confirm'] ?? '');
        $errors = [];

        if (!password_verify($old, $user['password'])) {
            $errors[] = 'Mật khẩu hiện tại không đúng.';
        }
        if (strlen($new) < 6) {
            $errors[] = 'Mật khẩu mới phải có ít nhất 6 ký tự.';
        }
        if ($new !== $confirm) {
            $errors[] = 'Mật khẩu nhập lại không khớp.';
        }
        if ($errors) {
            $this->view('account/profile', ['title' => 'Tài khoản - FashionShop', 'errors' => [], 'pwErrors' => $errors]);
            return;
        }
        (new UserModel())->updatePassword((int) $user['id'], password_hash($new, PASSWORD_DEFAULT));
        flash('success', 'Đổi mật khẩu thành công.');
        $this->redirect('/profile');
    }
}
