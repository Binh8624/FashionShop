<?php

class CheckoutController extends Controller
{
    // Tính lại giỏ hàng, mã giảm giá, phí ship (dùng cho cả hiển thị và đặt hàng)
    private function summary(int $userId): array
    {
        $cart = new CartModel();
        $items = $cart->items($userId);
        $subtotal = $cart->subtotal($items);
        $coupon = null;
        $discount = 0.0;
        if (!empty($_SESSION['coupon_code']) && $items) {
            $check = (new CouponModel())->check($_SESSION['coupon_code'], $subtotal, $userId);
            if ($check['ok']) {
                $coupon = $check['coupon'];
                $discount = $check['discount'];
            } else {
                unset($_SESSION['coupon_code']);
            }
        }
        $shipping = $items ? ($subtotal >= FREE_SHIP_FROM ? 0 : SHIPPING_FEE) : 0;
        return [
            'items' => $items, 'subtotal' => $subtotal, 'coupon' => $coupon, 'discount' => $discount,
            'shipping' => $shipping, 'total' => max(0, $subtotal - $discount + $shipping),
            'hasProblem' => $cart->hasProblem($items),
        ];
    }

    public function index(): void
    {
        $user = $this->requireLogin();
        $s = $this->summary((int) $user['id']);
        if (!$s['items']) {
            flash('warning', 'Giỏ hàng đang trống.');
            $this->redirect('/cart');
        }
        if ($s['hasProblem']) {
            flash('danger', 'Giỏ hàng có sản phẩm không đủ số lượng. Vui lòng kiểm tra lại.');
            $this->redirect('/cart');
        }
        $this->view('checkout/index', $s + ['title' => 'Đặt hàng - FashionShop', 'errors' => []]);
    }

    public function place(): void
    {
        $user = $this->requireLogin();
        $userId = (int) $user['id'];
        $s = $this->summary($userId);
        if (!$s['items'] || $s['hasProblem']) {
            flash('danger', 'Giỏ hàng trống hoặc có sản phẩm không đủ số lượng.');
            $this->redirect('/cart');
        }

        $name = $this->input('receiver_name');
        $phone = $this->input('receiver_phone');
        $province = $this->input('province');
        $district = $this->input('district');
        $ward = $this->input('ward');
        $detail = $this->input('address_detail');
        $method = $this->input('payment_method');
        $note = $this->input('note');
        $errors = [];

        if ($name === '') {
            $errors[] = 'Vui lòng nhập tên người nhận.';
        }
        if (!preg_match('/^(0|\+84)[0-9]{9,10}$/', $phone)) {
            $errors[] = 'Số điện thoại người nhận không hợp lệ.';
        }
        if ($province === '' || $district === '' || $ward === '' || $detail === '') {
            $errors[] = 'Vui lòng nhập đầy đủ địa chỉ nhận hàng.';
        }
        if (!in_array($method, ['cod', 'mock'], true)) {
            $errors[] = 'Vui lòng chọn phương thức thanh toán.';
        }
        if (mb_strlen($note) > 500) {
            $errors[] = 'Ghi chú tối đa 500 ký tự.';
        }

        if ($errors) {
            $this->view('checkout/index', $s + ['title' => 'Đặt hàng - FashionShop', 'errors' => $errors]);
            return;
        }

        $info = [
            'receiver_name' => $name,
            'receiver_phone' => $phone,
            'shipping_address' => "$detail, $ward, $district, $province",
            'note' => $note,
        ];

        try {
            [$orderId, $code] = (new OrderModel())->create($userId, $info, $s['items'], $s['coupon'], $s['discount'], $s['shipping'], $method);
        } catch (RuntimeException $e) {
            flash('danger', $e->getMessage());
            $this->redirect('/cart');
        }

        unset($_SESSION['coupon_code']);
        if ($method === 'mock') {
            flash('success', "Đã tạo đơn hàng $code. Vui lòng hoàn tất thanh toán mô phỏng.");
            $this->redirect('/payment/mock?order=' . $orderId);
        }
        flash('success', "Đặt hàng thành công! Mã đơn hàng của bạn: $code");
        $this->redirect('/order?id=' . $orderId);
    }
}
