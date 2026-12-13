<?php

class AdminUserController extends AdminBaseController
{
    public function index(): void
    {
        $q = $this->input('q');
        $page = max(1, $this->intInput('page', 1));
        [$users, $total] = (new UserModel())->search($q, $page, ADMIN_PER_PAGE);

        $this->adminView('admin/users/index', [
            'title' => 'Tài khoản - Quản trị', 'active' => 'users',
            'users' => $users, 'total' => $total, 'page' => $page,
            'pages' => max(1, (int) ceil($total / ADMIN_PER_PAGE)), 'q' => $q,
        ]);
    }

    // Khóa/mở khóa hoặc đổi quyền. Không cho phép tự thay đổi chính mình.
    public function update(): void
    {
        $users = new UserModel();
        $user = $users->findById($this->intInput('id'));
        $do = $this->input('do');
        if (!$user) {
            $this->notFound();
        }
        if ((int) $user['id'] === Auth::id()) {
            flash('danger', 'Bạn không thể thay đổi chính tài khoản đang đăng nhập.');
        } elseif ($do === 'lock') {
            $users->setStatus((int) $user['id'], 'locked');
            flash('success', 'Đã khóa tài khoản ' . $user['email'] . '.');
        } elseif ($do === 'unlock') {
            $users->setStatus((int) $user['id'], 'active');
            flash('success', 'Đã mở khóa tài khoản ' . $user['email'] . '.');
        } elseif ($do === 'make_admin') {
            $users->setRole((int) $user['id'], 'admin');
            flash('success', 'Đã cấp quyền quản trị cho ' . $user['email'] . '.');
        } elseif ($do === 'make_customer') {
            $users->setRole((int) $user['id'], 'customer');
            flash('success', 'Đã chuyển ' . $user['email'] . ' về khách hàng.');
        }
        $this->redirect('/admin/users');
    }
}
