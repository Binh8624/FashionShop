<?php

class ReviewController extends Controller
{
    public function store(): void
    {
        $user = $this->requireLogin();
        $productId = $this->intInput('product_id');
        $rating = $this->intInput('rating');
        $comment = $this->input('comment');
        $reviews = new ReviewModel();

        $orderItemId = $reviews->reviewableOrderItem((int) $user['id'], $productId);
        if ($orderItemId === null) {
            flash('danger', 'Bạn chỉ có thể đánh giá sản phẩm đã mua (đơn hoàn thành) và chưa đánh giá trước đó.');
        } elseif ($rating < 1 || $rating > 5) {
            flash('danger', 'Vui lòng chọn số sao từ 1 đến 5.');
        } elseif (mb_strlen($comment) > 1000) {
            flash('danger', 'Nhận xét tối đa 1000 ký tự.');
        } else {
            $reviews->create($productId, (int) $user['id'], $orderItemId, $rating, $comment ?: null);
            flash('success', 'Cảm ơn bạn! Đánh giá đang chờ quản trị viên duyệt.');
        }
        $this->redirect('/product?id=' . $productId);
    }
}
