<?php

class OrderModel extends Model
{
    // Tạo đơn hàng trong một transaction:
    // trừ kho -> ghi coupon -> lưu đơn + chi tiết + thanh toán -> xóa giỏ hàng.
    // Nếu có lỗi (hết hàng, hết lượt mã...) sẽ rollback và ném RuntimeException.
    public function create(int $userId, array $info, array $items, ?array $coupon, float $discount, float $shipping, string $method): array
    {
        $subtotal = array_sum(array_column($items, 'line_total'));
        $total = max(0, $subtotal - $discount + $shipping);
        $code = 'FS' . date('ymd') . strtoupper(bin2hex(random_bytes(3)));

        $this->db->beginTransaction();
        try {
            foreach ($items as $it) {
                $n = $this->execute(
                    'UPDATE product_variants SET stock_quantity = stock_quantity - ? WHERE id = ? AND stock_quantity >= ?',
                    [$it['quantity'], $it['variant_id'], $it['quantity']]
                );
                if ($n === 0) {
                    throw new RuntimeException('Sản phẩm "' . $it['name'] . '" (' . $it['size_name'] . ' / ' . $it['color_name'] . ') không đủ số lượng.');
                }
            }
            if ($coupon) {
                $n = $this->execute(
                    'UPDATE coupons SET used_count = used_count + 1 WHERE id = ? AND (usage_limit IS NULL OR used_count < usage_limit)',
                    [$coupon['id']]
                );
                if ($n === 0) {
                    throw new RuntimeException('Mã giảm giá đã hết lượt sử dụng.');
                }
            }

            $this->execute(
                "INSERT INTO orders (user_id, address_id, coupon_id, order_code, receiver_name, receiver_phone, shipping_address,
                    subtotal, discount_amount, shipping_fee, total_amount, payment_method, payment_status, order_status, note)
                 VALUES (?, NULL, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, 'pending', 'pending', ?)",
                [$userId, $coupon['id'] ?? null, $code, $info['receiver_name'], $info['receiver_phone'], $info['shipping_address'],
                 $subtotal, $discount, $shipping, $total, $method, $info['note'] ?: null]
            );
            $orderId = $this->lastId();

            foreach ($items as $it) {
                $this->execute(
                    'INSERT INTO order_items (order_id, variant_id, product_name, sku, size_name, color_name, unit_price, quantity, line_total)
                     VALUES (?,?,?,?,?,?,?,?,?)',
                    [$orderId, $it['variant_id'], $it['name'], $it['sku'], $it['size_name'], $it['color_name'],
                     $it['unit_price'], $it['quantity'], $it['line_total']]
                );
            }
            if ($coupon) {
                $this->execute('INSERT INTO coupon_usages (coupon_id, user_id, order_id) VALUES (?,?,?)', [$coupon['id'], $userId, $orderId]);
            }
            $this->execute(
                "INSERT INTO payments (order_id, payment_code, amount, method, status) VALUES (?,?,?,?, 'pending')",
                [$orderId, 'PAY' . $code, $total, $method]
            );
            $this->execute('DELETE FROM cart_items WHERE cart_id IN (SELECT id FROM carts WHERE user_id = ?)', [$userId]);

            $this->db->commit();
            return [$orderId, $code];
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    public function find(int $id): ?array
    {
        return $this->fetchOne('SELECT o.*, u.full_name AS user_name, u.email AS user_email FROM orders o JOIN users u ON u.id = o.user_id WHERE o.id = ?', [$id]);
    }

    public function items(int $orderId): array
    {
        return $this->fetchAll('SELECT * FROM order_items WHERE order_id = ? ORDER BY id', [$orderId]);
    }

    public function payments(int $orderId): array
    {
        return $this->fetchAll('SELECT * FROM payments WHERE order_id = ? ORDER BY id DESC', [$orderId]);
    }

    // Lịch sử mua hàng của khách
    public function byUser(int $userId): array
    {
        return $this->fetchAll(
            'SELECT o.*, (SELECT COALESCE(SUM(quantity),0) FROM order_items WHERE order_id = o.id) AS item_count
             FROM orders o WHERE o.user_id = ? ORDER BY o.id DESC',
            [$userId]
        );
    }

    // Danh sách đơn cho admin (lọc theo trạng thái, từ khóa)
    public function adminSearch(string $status, string $q, int $page, int $perPage): array
    {
        $where = ['1=1'];
        $params = [];
        if (in_array($status, ['pending', 'confirmed', 'shipping', 'completed', 'cancelled'], true)) {
            $where[] = 'o.order_status = ?';
            $params[] = $status;
        }
        if ($q !== '') {
            $where[] = '(o.order_code LIKE ? OR o.receiver_name LIKE ? OR o.receiver_phone LIKE ?)';
            array_push($params, "%$q%", "%$q%", "%$q%");
        }
        $whereSql = implode(' AND ', $where);
        $total = (int) $this->fetchValue("SELECT COUNT(*) FROM orders o WHERE $whereSql", $params);
        $offset = max(0, ($page - 1) * $perPage);
        $items = $this->fetchAll(
            "SELECT o.*, u.full_name AS user_name FROM orders o JOIN users u ON u.id = o.user_id
             WHERE $whereSql ORDER BY o.id DESC LIMIT " . (int) $perPage . ' OFFSET ' . (int) $offset,
            $params
        );
        return [$items, $total];
    }

    // Ghi nhận kết quả thanh toán mô phỏng
    public function recordMockPayment(int $orderId, bool $success): void
    {
        $order = $this->find($orderId);
        $status = $success ? 'success' : 'failed';
        $response = json_encode(['mock' => true, 'result' => $status, 'time' => date('c')]);
        $paidAt = $success ? date('Y-m-d H:i:s') : null;

        $this->db->beginTransaction();
        try {
            $pendingId = $this->fetchValue("SELECT id FROM payments WHERE order_id = ? AND status = 'pending' ORDER BY id DESC LIMIT 1", [$orderId]);
            if ($pendingId) {
                $this->execute('UPDATE payments SET status = ?, paid_at = ?, response_data = ? WHERE id = ?', [$status, $paidAt, $response, $pendingId]);
            } else {
                $this->execute(
                    'INSERT INTO payments (order_id, payment_code, amount, method, status, paid_at, response_data) VALUES (?,?,?,?,?,?,?)',
                    [$orderId, 'PAY' . $order['order_code'] . '-' . time(), $order['total_amount'], 'mock', $status, $paidAt, $response]
                );
            }
            $this->execute('UPDATE orders SET payment_status = ? WHERE id = ?', [$success ? 'paid' : 'failed', $orderId]);
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Hủy đơn: hoàn lại tồn kho, hoàn lượt dùng mã giảm giá. Trả về false nếu không hủy được.
    public function cancel(int $orderId): bool
    {
        $order = $this->find($orderId);
        if (!$order || in_array($order['order_status'], ['completed', 'cancelled'], true)) {
            return false;
        }
        $this->db->beginTransaction();
        try {
            foreach ($this->items($orderId) as $it) {
                if ($it['variant_id'] !== null) {
                    $this->execute('UPDATE product_variants SET stock_quantity = stock_quantity + ? WHERE id = ?', [$it['quantity'], $it['variant_id']]);
                }
            }
            if ($order['coupon_id'] !== null) {
                $this->execute('UPDATE coupons SET used_count = used_count - 1 WHERE id = ? AND used_count > 0', [$order['coupon_id']]);
                $this->execute('DELETE FROM coupon_usages WHERE order_id = ?', [$orderId]);
            }
            $paymentStatus = $order['payment_status'];
            if ($paymentStatus === 'paid') {
                $paymentStatus = 'refunded';
                $this->execute("UPDATE payments SET status = 'refunded' WHERE order_id = ? AND status = 'success'", [$orderId]);
            }
            $this->execute("UPDATE orders SET order_status = 'cancelled', payment_status = ? WHERE id = ?", [$paymentStatus, $orderId]);
            $this->db->commit();
            return true;
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // Đổi trạng thái đơn (không dùng cho 'cancelled' - dùng cancel())
    public function setStatus(int $orderId, string $status): void
    {
        $order = $this->find($orderId);
        $this->db->beginTransaction();
        try {
            $this->execute('UPDATE orders SET order_status = ? WHERE id = ?', [$status, $orderId]);
            // Đơn COD hoàn thành thì coi như đã thu tiền
            if ($status === 'completed' && $order['payment_method'] === 'cod' && $order['payment_status'] !== 'paid') {
                $this->execute("UPDATE orders SET payment_status = 'paid' WHERE id = ?", [$orderId]);
                $this->execute("UPDATE payments SET status = 'success', paid_at = ? WHERE order_id = ? AND status = 'pending'", [date('Y-m-d H:i:s'), $orderId]);
            }
            $this->db->commit();
        } catch (Throwable $e) {
            $this->db->rollBack();
            throw $e;
        }
    }

    // ----- Thống kê dashboard (doanh thu = đơn đã hoàn thành) -----
    public function stats(): array
    {
        return [
            'total' => (int) $this->fetchValue('SELECT COUNT(*) FROM orders'),
            'pending' => (int) $this->fetchValue("SELECT COUNT(*) FROM orders WHERE order_status = 'pending'"),
            'revenue' => (float) $this->fetchValue("SELECT COALESCE(SUM(total_amount),0) FROM orders WHERE order_status = 'completed'"),
        ];
    }

    // Doanh thu 6 tháng gần nhất: ['2026-07' => số tiền, ...]
    public function revenueByMonth(int $months = 6): array
    {
        $result = [];
        for ($i = $months - 1; $i >= 0; $i--) {
            $result[date('Y-m', strtotime("first day of -$i month"))] = 0.0;
        }
        $from = date('Y-m-01 00:00:00', strtotime('first day of -' . ($months - 1) . ' month'));
        $rows = $this->fetchAll("SELECT total_amount, created_at FROM orders WHERE order_status = 'completed' AND created_at >= ?", [$from]);
        foreach ($rows as $r) {
            $key = substr($r['created_at'], 0, 7);
            if (isset($result[$key])) {
                $result[$key] += (float) $r['total_amount'];
            }
        }
        return $result;
    }

    public function recent(int $limit = 5): array
    {
        return $this->fetchAll(
            'SELECT o.*, u.full_name AS user_name FROM orders o JOIN users u ON u.id = o.user_id ORDER BY o.id DESC LIMIT ' . (int) $limit
        );
    }
}
