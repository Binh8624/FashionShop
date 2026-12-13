<?php

class AuthController extends Controller
{
    public function loginForm(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
        }
        $this->view('auth/login', ['title' => 'Đăng nhập - FashionShop', 'errors' => []]);
    }

    public function login(): void
    {
        $email = strtolower($this->input('email'));
        $password = $_POST['password'] ?? '';
        $errors = [];

        if ($email === '' || $password === '') {
            $errors[] = 'Vui lòng nhập email và mật khẩu.';
        } else {
            $user = (new UserModel())->findByEmail($email);
            if (!$user || !password_verify((string) $password, $user['password'])) {
                $errors[] = 'Email hoặc mật khẩu không đúng.';
            } elseif ($user['status'] !== 'active') {
                $errors[] = 'Tài khoản của bạn đã bị khóa. Vui lòng liên hệ cửa hàng.';
            }
        }

        if ($errors) {
            $this->view('auth/login', ['title' => 'Đăng nhập - FashionShop', 'errors' => $errors]);
            return;
        }

        Auth::login($user);
        flash('success', 'Đăng nhập thành công. Xin chào ' . $user['full_name'] . '!');
        $to = $_SESSION['after_login'] ?? ($user['role'] === 'admin' ? '/admin' : '/');
        unset($_SESSION['after_login']);
        $this->redirect($to);
    }

    public function registerForm(): void
    {
        if (Auth::check()) {
            $this->redirect('/');
        }
        $this->view('auth/register', ['title' => 'Đăng ký - FashionShop', 'errors' => []]);
    }

    public function register(): void
    {
        $name = $this->input('full_name');
        $email = strtolower($this->input('email'));
        $phone = $this->input('phone');
        $password = (string) ($_POST['password'] ?? '');
        $confirm = (string) ($_POST['password_confirm'] ?? '');
        $users = new UserModel();
        $errors = [];

        if ($name === '' || mb_strlen($name) > 150) {
            $errors[] = 'Họ tên không được để trống (tối đa 150 ký tự).';
        }
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Email không hợp lệ.';
        } elseif ($users->emailExists($email)) {
            $errors[] = 'Email này đã được đăng ký.';
        }
        if ($phone !== '' && !preg_match('/^(0|\+84)[0-9]{9,10}$/', $phone)) {
            $errors[] = 'Số điện thoại không hợp lệ.';
        }
        if (strlen($password) < 6) {
            $errors[] = 'Mật khẩu phải có ít nhất 6 ký tự.';
        }
        if ($password !== $confirm) {
            $errors[] = 'Mật khẩu nhập lại không khớp.';
        }

        if ($errors) {
            $this->view('auth/register', ['title' => 'Đăng ký - FashionShop', 'errors' => $errors]);
            return;
        }

        $users->create($name, $email, $phone ?: null, password_hash($password, PASSWORD_DEFAULT));
        flash('success', 'Đăng ký thành công! Hãy đăng nhập để mua sắm.');
        $this->redirect('/login');
    }

    public function logout(): void
    {
        Auth::logout();
        flash('success', 'Bạn đã đăng xuất.');
        $this->redirect('/');
    }
}
