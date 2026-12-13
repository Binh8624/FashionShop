<?php

class ReviewModel extends Model
{
    public function approvedForProduct(int $productId): array
    {
        return $this->fetchAll(
            "SELECT r.*, u.full_name FROM reviews r JOIN users u ON u.id = r.user_id
             WHERE r.product_id = ? AND r.status = 'approved' ORDER BY r.id DESC",
            [$productId]
        );
    }

    // Điểm trung bình và số lượt đánh giá đã duyệt
    public function stats(int $productId): array
    {
        $row = $this->fetchOne(
            "SELECT COUNT(*) AS total, COALESCE(AVG(rating),0) AS avg_rating FROM reviews WHERE product_id = ? AND status = 'approved'",
            [$productId]
        );
        return ['total' => (int) $row['total'], 'avg' => round((float) $row['avg_rating'], 1)];
    }

    // Chỉ người đã mua (đơn hoàn thành) và chưa đánh giá sản phẩm này mới được đánh giá.
    // Trả về id order_item hợp lệ hoặc null.
    public function reviewableOrderItem(int $userId, int $productId): ?int
    {
        $already = (int) $this->fetchValue('SELECT COUNT(*) FROM reviews WHERE user_id = ? AND product_id = ?', [$userId, $productId]);
        if ($already > 0) {
            return null;
        }
        $id = $this->fetchValue(
            "SELECT oi.id FROM order_items oi
             JOIN orders o ON o.id = oi.order_id
             JOIN product_variants v ON v.id = oi.variant_id
             WHERE o.user_id = ? AND o.order_status = 'completed' AND v.product_id = ?
             ORDER BY oi.id DESC LIMIT 1",
            [$userId, $productId]
        );
        return $id ? (int) $id : null;
    }

    public function hasReviewed(int $userId, int $productId): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM reviews WHERE user_id = ? AND product_id = ?', [$userId, $productId]) > 0;
    }

    public function create(int $productId, int $userId, int $orderItemId, int $rating, ?string $comment): void
    {
        $this->execute(
            "INSERT INTO reviews (product_id, user_id, order_item_id, rating, comment, status) VALUES (?,?,?,?,?, 'pending')",
            [$productId, $userId, $orderItemId, $rating, $comment]
        );
    }

    // ----- Trang quản trị -----
    public function adminSearch(string $status, int $page, int $perPage): array
    {
        $where = '1=1';
        $params = [];
        if (in_array($status, ['pending', 'approved', 'hidden'], true)) {
            $where = 'r.status = ?';
            $params[] = $status;
        }
        $total = (int) $this->fetchValue("SELECT COUNT(*) FROM reviews r WHERE $where", $params);
        $offset = max(0, ($page - 1) * $perPage);
        $items = $this->fetchAll(
            "SELECT r.*, u.full_name, p.name AS product_name
             FROM reviews r JOIN users u ON u.id = r.user_id JOIN products p ON p.id = r.product_id
             WHERE $where ORDER BY r.id DESC LIMIT " . (int) $perPage . ' OFFSET ' . (int) $offset,
            $params
        );
        return [$items, $total];
    }

    public function setStatus(int $id, string $status): void
    {
        $this->execute('UPDATE reviews SET status = ? WHERE id = ?', [$status, $id]);
    }

    public function delete(int $id): void
    {
        $this->execute('DELETE FROM reviews WHERE id = ?', [$id]);
    }

    public function countPending(): int
    {
        return (int) $this->fetchValue("SELECT COUNT(*) FROM reviews WHERE status = 'pending'");
    }
}
