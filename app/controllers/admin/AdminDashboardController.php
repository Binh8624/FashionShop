<?php

class AdminDashboardController extends AdminBaseController
{
    public function index(): void
    {
        $orders = new OrderModel();
        $monthly = $orders->revenueByMonth(6);

        $this->adminView('admin/dashboard', [
            'title' => 'Tổng quan - Quản trị',
            'active' => 'dashboard',
            'orderStats' => $orders->stats(),
            'customers' => (new UserModel())->countByRole('customer'),
            'productCount' => (new ProductModel())->countAll(),
            'pendingReviews' => (new ReviewModel())->countPending(),
            'monthly' => $monthly,
            'maxMonthly' => max($monthly) ?: 1,
            'recent' => $orders->recent(5),
            'lowStock' => (new VariantModel())->lowStock(5),
            'topSelling' => (new ProductModel())->topSelling(5),
        ]);
    }
}
