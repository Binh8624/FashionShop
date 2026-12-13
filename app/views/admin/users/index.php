<h1 class="h4 mb-3">Quản lý tài khoản</h1>
<form method="get" class="d-flex gap-2 mb-3"><input type="text" name="q" value="<?= e($q) ?>" class="form-control" style="max-width:300px" placeholder="Tìm theo tên, email, SĐT..."><button class="btn btn-outline-dark">Tìm</button></form>
<div class="table-responsive"><table class="table table-bordered align-middle bg-white">
<thead class="table-light"><tr><th>ID</th><th>Họ tên</th><th>Email</th><th>SĐT</th><th>Quyền</th><th>Trạng thái</th><th>Ngày tạo</th><th style="width:240px"></th></tr></thead>
<tbody><?php foreach ($users as $u): $self = (int) $u['id'] === Auth::id(); ?>
<tr><td><?= (int) $u['id'] ?></td><td><?= e($u['full_name']) ?></td><td><?= e($u['email']) ?></td><td><?= e($u['phone'] ?? '') ?></td>
<td><span class="badge <?= $u['role'] === 'admin' ? 'bg-dark' : 'bg-secondary' ?>"><?= $u['role'] === 'admin' ? 'Quản trị' : 'Khách hàng' ?></span></td>
<td><span class="badge <?= $u['status'] === 'active' ? 'bg-success' : 'bg-danger' ?>"><?= $u['status'] === 'active' ? 'Hoạt động' : 'Bị khóa' ?></span></td><td><?= e(substr($u['created_at'], 0, 10)) ?></td>
<td><?php if ($self): ?><small class="text-secondary">(tài khoản của bạn)</small><?php else: ?>
<form method="post" action="<?= url('/admin/users/update') ?>" class="d-flex flex-wrap gap-1"><?= csrf_field() ?><input type="hidden" name="id" value="<?= (int) $u['id'] ?>">
<?php if ($u['status'] === 'active'): ?><button name="do" value="lock" class="btn btn-outline-danger btn-sm" onclick="return confirm('Khóa tài khoản này?')">Khóa</button>
<?php else: ?><button name="do" value="unlock" class="btn btn-outline-success btn-sm">Mở khóa</button><?php endif; ?>
<?php if ($u['role'] === 'customer'): ?><button name="do" value="make_admin" class="btn btn-outline-dark btn-sm" onclick="return confirm('Cấp quyền quản trị cho tài khoản này?')">Cấp quyền admin</button>
<?php else: ?><button name="do" value="make_customer" class="btn btn-outline-dark btn-sm">Về khách hàng</button><?php endif; ?></form><?php endif; ?></td></tr>
<?php endforeach; ?></tbody></table></div>
<?php partial('pagination', ['page' => $page, 'pages' => $pages, 'base' => '/admin/users']); ?>
