<?php

// Đăng nhập quản trị (không kế thừa AdminBaseController vì chưa đăng nhập)
class AdminAuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::isAdmin()) {
            $this->redirect('/admin');
        }
        $this->view('admin/login', ['title' => 'Đăng nhập quản trị', 'errors' => []], 'layouts/blank');
    }

    public function login(): void
    {
        $email = strtolower($this->input('email'));
        $password = (string) ($_POST['password'] ?? '');
        $user = $email !== '' ? (new UserModel())->findByEmail($email) : null;
        $errors = [];

        if (!$user || !password_verify($password, $user['password'])) {
            $errors[] = 'Email hoặc mật khẩu không đúng.';
        } elseif ($user['status'] !== 'active') {
            $errors[] = 'Tài khoản đã bị khóa.';
        } elseif ($user['role'] !== 'admin') {
            $errors[] = 'Tài khoản này không có quyền quản trị.';
        }

        if ($errors) {
            $this->view('admin/login', ['title' => 'Đăng nhập quản trị', 'errors' => $errors], 'layouts/blank');
            return;
        }
        Auth::login($user);
        flash('success', 'Đăng nhập quản trị thành công.');
        $this->redirect('/admin');
    }
}
