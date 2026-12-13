<?php

class AdminReviewController extends AdminBaseController
{
    public function index(): void
    {
        $status = $this->input('status');
        $page = max(1, $this->intInput('page', 1));
        [$reviews, $total] = (new ReviewModel())->adminSearch($status, $page, ADMIN_PER_PAGE);

        $this->adminView('admin/reviews/index', [
            'title' => 'Đánh giá - Quản trị', 'active' => 'reviews',
            'reviews' => $reviews, 'total' => $total, 'page' => $page,
            'pages' => max(1, (int) ceil($total / ADMIN_PER_PAGE)), 'status' => $status,
        ]);
    }

    public function update(): void
    {
        $status = $this->input('status');
        if (in_array($status, ['approved', 'hidden', 'pending'], true)) {
            (new ReviewModel())->setStatus($this->intInput('id'), $status);
            flash('success', 'Đã cập nhật trạng thái đánh giá.');
        }
        $this->redirect('/admin/reviews');
    }

    public function delete(): void
    {
        (new ReviewModel())->delete($this->intInput('id'));
        flash('success', 'Đã xóa đánh giá.');
        $this->redirect('/admin/reviews');
    }
}
