<?php

// Thanh toán MÔ PHỎNG: không kết nối cổng thanh toán thật, không nhận thông tin thẻ.
class PaymentController extends Controller
{
    private function loadOrder(array $user): array
    {
        $orders = new OrderModel();
        $order = $orders->find($this->intInput('order'));
        if (!$order || (int) $order['user_id'] !== (int) $user['id']) {
            $this->notFound();
        }
        return $order;
    }

    private function canPay(array $order): bool
    {
        return $order['payment_method'] === 'mock'
            && $order['order_status'] === 'pending'
            && in_array($order['payment_status'], ['pending', 'failed'], true);
    }

    public function mockForm(): void
    {
        $user = $this->requireLogin();
        $order = $this->loadOrder($user);
        if (!$this->canPay($order)) {
            flash('warning', 'Đơn hàng này không cần thanh toán thêm.');
            $this->redirect('/order?id=' . $order['id']);
        }
        $this->view('payment/mock', ['title' => 'Thanh toán mô phỏng - FashionShop', 'order' => $order]);
    }

    public function mockPay(): void
    {
        $user = $this->requireLogin();
        $order = $this->loadOrder($user);
        if (!$this->canPay($order)) {
            flash('warning', 'Đơn hàng này không cần thanh toán thêm.');
            $this->redirect('/order?id=' . $order['id']);
        }
        $success = $this->input('result') === 'success';
        (new OrderModel())->recordMockPayment((int) $order['id'], $success);
        if ($success) {
            flash('success', 'Thanh toán mô phỏng thành công. Cảm ơn bạn đã đặt hàng!');
        } else {
            flash('danger', 'Thanh toán mô phỏng thất bại. Bạn có thể thanh toán lại hoặc hủy đơn.');
        }
        $this->redirect('/order?id=' . $order['id']);
    }
}
