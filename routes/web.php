<?php
declare(strict_types=1);

$router = new Router();
<<<<<<< HEAD

// ===== Khách hàng =====
$router->get('/', [HomeController::class, 'index']);
$router->get('/products', [ProductController::class, 'index']);
$router->get('/product', [ProductController::class, 'show']);
$router->post('/review', [ReviewController::class, 'store']);

$router->get('/login', [AuthController::class, 'loginForm']);
$router->post('/login', [AuthController::class, 'login']);
$router->get('/register', [AuthController::class, 'registerForm']);
$router->post('/register', [AuthController::class, 'register']);
$router->post('/logout', [AuthController::class, 'logout']);

$router->get('/profile', [AccountController::class, 'profile']);
$router->post('/profile', [AccountController::class, 'updateProfile']);
$router->post('/profile/password', [AccountController::class, 'changePassword']);

$router->get('/cart', [CartController::class, 'index']);
$router->post('/cart/add', [CartController::class, 'add']);
$router->post('/cart/update', [CartController::class, 'update']);
$router->post('/cart/remove', [CartController::class, 'remove']);
$router->post('/cart/coupon', [CartController::class, 'coupon']);

$router->get('/checkout', [CheckoutController::class, 'index']);
$router->post('/checkout', [CheckoutController::class, 'place']);

$router->get('/payment/mock', [PaymentController::class, 'mockForm']);
$router->post('/payment/mock', [PaymentController::class, 'mockPay']);

$router->get('/orders', [OrderController::class, 'index']);
$router->get('/order', [OrderController::class, 'show']);
$router->post('/order/cancel', [OrderController::class, 'cancel']);

// ===== Quản trị =====
$router->get('/admin/login', [AdminAuthController::class, 'loginForm']);
$router->post('/admin/login', [AdminAuthController::class, 'login']);
$router->get('/admin', [AdminDashboardController::class, 'index']);

$router->get('/admin/categories', [AdminCategoryController::class, 'index']);
$router->get('/admin/categories/form', [AdminCategoryController::class, 'form']);
$router->post('/admin/categories/save', [AdminCategoryController::class, 'save']);
$router->post('/admin/categories/delete', [AdminCategoryController::class, 'delete']);

$router->get('/admin/products', [AdminProductController::class, 'index']);
$router->get('/admin/products/form', [AdminProductController::class, 'form']);
$router->post('/admin/products/save', [AdminProductController::class, 'save']);
$router->post('/admin/products/status', [AdminProductController::class, 'status']);
$router->post('/admin/variants/save', [AdminProductController::class, 'saveVariant']);
$router->post('/admin/variants/update', [AdminProductController::class, 'updateVariant']);
$router->post('/admin/variants/delete', [AdminProductController::class, 'deleteVariant']);

$router->get('/admin/sizes', [AdminAttributeController::class, 'sizes']);
$router->post('/admin/sizes/save', [AdminAttributeController::class, 'saveSize']);
$router->post('/admin/sizes/delete', [AdminAttributeController::class, 'deleteSize']);
$router->get('/admin/colors', [AdminAttributeController::class, 'colors']);
$router->post('/admin/colors/save', [AdminAttributeController::class, 'saveColor']);
$router->post('/admin/colors/delete', [AdminAttributeController::class, 'deleteColor']);

$router->get('/admin/orders', [AdminOrderController::class, 'index']);
$router->get('/admin/order', [AdminOrderController::class, 'show']);
$router->post('/admin/order/status', [AdminOrderController::class, 'updateStatus']);

$router->get('/admin/users', [AdminUserController::class, 'index']);
$router->post('/admin/users/update', [AdminUserController::class, 'update']);

$router->get('/admin/coupons', [AdminCouponController::class, 'index']);
$router->get('/admin/coupons/form', [AdminCouponController::class, 'form']);
$router->post('/admin/coupons/save', [AdminCouponController::class, 'save']);
$router->post('/admin/coupons/delete', [AdminCouponController::class, 'delete']);

$router->get('/admin/reviews', [AdminReviewController::class, 'index']);
$router->post('/admin/reviews/update', [AdminReviewController::class, 'update']);
$router->post('/admin/reviews/delete', [AdminReviewController::class, 'delete']);
=======
$router->get('/', [HomeController::class, 'index']);
>>>>>>> 059dce06aba587c02473ce320094788820a88ecc

return $router;
