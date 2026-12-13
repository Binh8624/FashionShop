<?php

class CartController extends Controller
{
    public function index(): void
    {
        $user = $this->requireLogin();
        $cart = new CartModel();
        $items = $cart->items((int) $user['id']);
        $subtotal = $cart->subtotal($items);

        // Mã giảm giá đang áp dụng (lưu trong session)
        $coupon = null;
        $discount = 0.0;
        if (!empty($_SESSION['coupon_code']) && $items) {
            $check = (new CouponModel())->check($_SESSION['coupon_code'], $subtotal, (int) $user['id']);
            if ($check['ok']) {
                $coupon = $check['coupon'];
                $discount = $check['discount'];
            } else {
                unset($_SESSION['coupon_code']);
                flash('warning', $check['message']);
            }
        }
        $shipping = $items ? ($subtotal >= FREE_SHIP_FROM ? 0 : SHIPPING_FEE) : 0;

        $this->view('cart/index', [
            'title' => 'Giỏ hàng - FashionShop',
            'items' => $items,
            'subtotal' => $subtotal,
            'coupon' => $coupon,
            'discount' => $discount,
            'shipping' => $shipping,
            'total' => max(0, $subtotal - $discount + $shipping),
            'hasProblem' => $cart->hasProblem($items),
        ]);
    }

    public function add(): void
    {
        $productId = $this->intInput('product_id');
        if (!Auth::check()) {
            $_SESSION['after_login'] = '/product?id=' . $productId;
            flash('warning', 'Vui lòng đăng nhập để thêm sản phẩm vào giỏ hàng.');
            $this->redirect('/login');
        }
        $variantId = $this->intInput('variant_id');
        $qty = $this->intInput('quantity', 1);

        if ($variantId < 1) {
            flash('danger', 'Vui lòng chọn kích thước và màu sắc.');
            $this->redirect('/product?id=' . $productId);
        }
        if ($qty < 1 || $qty > 99) {
            flash('danger', 'Số lượng không hợp lệ.');
            $this->redirect('/product?id=' . $productId);
        }
        [$ok, $msg] = (new CartModel())->add(Auth::id(), $variantId, $qty);
        flash($ok ? 'success' : 'danger', $msg);
        $this->redirect($ok ? '/cart' : '/product?id=' . $productId);
    }

    public function update(): void
    {
        $user = $this->requireLogin();
        [$ok, $msg] = (new CartModel())->updateQuantity((int) $user['id'], $this->intInput('cart_item_id'), $this->intInput('quantity'));
        flash($ok ? 'success' : 'danger', $msg);
        $this->redirect('/cart');
    }

    public function remove(): void
    {
        $user = $this->requireLogin();
        (new CartModel())->remove((int) $user['id'], $this->intInput('cart_item_id'));
        flash('success', 'Đã xóa sản phẩm khỏi giỏ hàng.');
        $this->redirect('/cart');
    }

    // Áp dụng hoặc bỏ mã giảm giá
    public function coupon(): void
    {
        $user = $this->requireLogin();
        if ($this->input('action') === 'remove') {
            unset($_SESSION['coupon_code']);
            flash('success', 'Đã bỏ mã giảm giá.');
            $this->redirect('/cart');
        }
        $code = strtoupper($this->input('code'));
        if ($code === '') {
            flash('danger', 'Vui lòng nhập mã giảm giá.');
            $this->redirect('/cart');
        }
        $cart = new CartModel();
        $subtotal = $cart->subtotal($cart->items((int) $user['id']));
        $check = (new CouponModel())->check($code, $subtotal, (int) $user['id']);
        if ($check['ok']) {
            $_SESSION['coupon_code'] = $code;
        }
        flash($check['ok'] ? 'success' : 'danger', $check['message']);
        $this->redirect('/cart');
    }
}
