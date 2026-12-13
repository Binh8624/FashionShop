<?php

class AdminOrderController extends AdminBaseController
{
    // Các bước chuyển trạng thái được phép
    private const NEXT = [
        'pending' => ['confirmed', 'cancelled'],
        'confirmed' => ['shipping', 'cancelled'],
        'shipping' => ['completed', 'cancelled'],
        'completed' => [],
        'cancelled' => [],
    ];

    public function index(): void
    {
        $status = $this->input('status');
        $q = $this->input('q');
        $page = max(1, $this->intInput('page', 1));
        [$orders, $total] = (new OrderModel())->adminSearch($status, $q, $page, ADMIN_PER_PAGE);

        $this->adminView('admin/orders/index', [
            'title' => 'Đơn hàng - Quản trị', 'active' => 'orders',
            'orders' => $orders, 'total' => $total, 'page' => $page,
            'pages' => max(1, (int) ceil($total / ADMIN_PER_PAGE)), 'status' => $status, 'q' => $q,
        ]);
    }

    public function show(): void
    {
        $orders = new OrderModel();
        $order = $orders->find($this->intInput('id'));
        if (!$order) {
            $this->notFound();
        }
        $this->adminView('admin/orders/show', [
            'title' => 'Đơn hàng ' . $order['order_code'] . ' - Quản trị', 'active' => 'orders',
            'order' => $order,
            'items' => $orders->items((int) $order['id']),
            'payments' => $orders->payments((int) $order['id']),
            'nextStatuses' => self::NEXT[$order['order_status']] ?? [],
        ]);
    }

    public function updateStatus(): void
    {
        $orders = new OrderModel();
        $order = $orders->find($this->intInput('id'));
        $new = $this->input('status');
        if (!$order) {
            $this->notFound();
        }
        $back = '/admin/order?id=' . $order['id'];

        if (!in_array($new, self::NEXT[$order['order_status']] ?? [], true)) {
            flash('danger', 'Không thể chuyển từ "' . order_status_label($order['order_status']) . '" sang trạng thái này.');
            $this->redirect($back);
        }
        // Đơn thanh toán mô phỏng phải thanh toán thành công trước khi xử lý
        if ($new !== 'cancelled' && $order['payment_method'] === 'mock' && $order['payment_status'] !== 'paid') {
            flash('danger', 'Đơn thanh toán mô phỏng chưa thanh toán thành công nên chưa thể xử lý.');
            $this->redirect($back);
        }

        if ($new === 'cancelled') {
            $orders->cancel((int) $order['id']);
            flash('success', 'Đã hủy đơn hàng và hoàn lại số lượng vào kho.');
        } else {
            $orders->setStatus((int) $order['id'], $new);
            flash('success', 'Đã cập nhật trạng thái đơn hàng.');
        }
        $this->redirect($back);
    }
}
