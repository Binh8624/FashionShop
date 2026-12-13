<?php

class OrderController extends Controller
{
    // Lịch sử mua hàng
    public function index(): void
    {
        $user = $this->requireLogin();
        $this->view('orders/index', [
            'title' => 'Đơn hàng của tôi - FashionShop',
            'orders' => (new OrderModel())->byUser((int) $user['id']),
        ]);
    }

    public function show(): void
    {
        $user = $this->requireLogin();
        $orders = new OrderModel();
        $order = $orders->find($this->intInput('id'));
        if (!$order || (int) $order['user_id'] !== (int) $user['id']) {
            $this->notFound();
        }
        $this->view('orders/show', [
            'title' => 'Đơn hàng ' . $order['order_code'] . ' - FashionShop',
            'order' => $order,
            'items' => $orders->items((int) $order['id']),
            'payments' => $orders->payments((int) $order['id']),
        ]);
    }

    // Khách chỉ được hủy khi đơn còn "Chờ xác nhận"
    public function cancel(): void
    {
        $user = $this->requireLogin();
        $orders = new OrderModel();
        $order = $orders->find($this->intInput('id'));
        if (!$order || (int) $order['user_id'] !== (int) $user['id']) {
            $this->notFound();
        }
        if ($order['order_status'] !== 'pending') {
            flash('danger', 'Chỉ có thể hủy đơn hàng đang ở trạng thái "Chờ xác nhận".');
        } elseif ($orders->cancel((int) $order['id'])) {
            flash('success', 'Đã hủy đơn hàng ' . $order['order_code'] . '.');
        } else {
            flash('danger', 'Không thể hủy đơn hàng này.');
        }
        $this->redirect('/order?id=' . $order['id']);
    }
}
