<?php

// Controller cha của mọi trang quản trị: chỉ admin mới được vào
class AdminBaseController extends Controller
{
    protected array $admin;

    public function __construct()
    {
        parent::__construct();
        $this->admin = $this->requireAdmin();
    }
}
