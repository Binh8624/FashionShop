<?php

class CartModel extends Model
{
    private function cartId(int $userId): int
    {
        $id = $this->fetchValue('SELECT id FROM carts WHERE user_id = ?', [$userId]);
        if ($id) {
            return (int) $id;
        }
        $this->execute('INSERT INTO carts (user_id) VALUES (?)', [$userId]);
        return $this->lastId();
    }

    public function countItems(int $userId): int
    {
        return (int) $this->fetchValue(
            'SELECT COALESCE(SUM(ci.quantity),0) FROM carts ct JOIN cart_items ci ON ci.cart_id = ct.id WHERE ct.user_id = ?',
            [$userId]
        );
    }

    // Lấy sản phẩm trong giỏ, tính đơn giá, thành tiền và cảnh báo (nếu có)
    public function items(int $userId): array
    {
        $rows = $this->fetchAll(
            'SELECT ci.id AS cart_item_id, ci.quantity, v.id AS variant_id, v.sku, v.stock_quantity,
                    p.id AS product_id, p.name, p.image, p.price, p.sale_price, p.status AS product_status,
                    s.name AS size_name, c.name AS color_name
             FROM carts ct
             JOIN cart_items ci ON ci.cart_id = ct.id
             JOIN product_variants v ON v.id = ci.variant_id
             JOIN products p ON p.id = v.product_id
             JOIN sizes s ON s.id = v.size_id
             JOIN colors c ON c.id = v.color_id
             WHERE ct.user_id = ? ORDER BY ci.id',
            [$userId]
        );
        foreach ($rows as &$r) {
            $r['quantity'] = (int) $r['quantity'];
            $r['unit_price'] = effective_price($r);
            $r['line_total'] = $r['unit_price'] * $r['quantity'];
            $r['problem'] = '';
            if ($r['product_status'] !== 'active') {
                $r['problem'] = 'Sản phẩm hiện không còn bán.';
            } elseif ((int) $r['stock_quantity'] < $r['quantity']) {
                $r['problem'] = 'Chỉ còn ' . (int) $r['stock_quantity'] . ' sản phẩm trong kho.';
            }
        }
        return $rows;
    }

    public function subtotal(array $items): float
    {
        return array_sum(array_column($items, 'line_total'));
    }

    public function hasProblem(array $items): bool
    {
        foreach ($items as $i) {
            if ($i['problem'] !== '') {
                return true;
            }
        }
        return false;
    }

    // Thêm vào giỏ. Trả về [thành công?, thông báo]
    public function add(int $userId, int $variantId, int $qty): array
    {
        $v = $this->fetchOne(
            'SELECT v.id, v.stock_quantity, p.status FROM product_variants v JOIN products p ON p.id = v.product_id WHERE v.id = ?',
            [$variantId]
        );
        if (!$v || $v['status'] !== 'active') {
            return [false, 'Sản phẩm không tồn tại hoặc đã ngừng bán.'];
        }
        $stock = (int) $v['stock_quantity'];
        if ($stock < 1) {
            return [false, 'Phiên bản này đã hết hàng.'];
        }
        $cartId = $this->cartId($userId);
        $current = (int) $this->fetchValue('SELECT quantity FROM cart_items WHERE cart_id = ? AND variant_id = ?', [$cartId, $variantId]);
        $newQty = $current + $qty;
        if ($newQty > $stock) {
            return [false, "Trong giỏ đã có $current sản phẩm, kho chỉ còn $stock. Không thể thêm."];
        }
        if ($current > 0) {
            $this->execute('UPDATE cart_items SET quantity = ? WHERE cart_id = ? AND variant_id = ?', [$newQty, $cartId, $variantId]);
        } else {
            $this->execute('INSERT INTO cart_items (cart_id, variant_id, quantity) VALUES (?, ?, ?)', [$cartId, $variantId, $qty]);
        }
        return [true, 'Đã thêm sản phẩm vào giỏ hàng.'];
    }

    // Cập nhật số lượng (không vượt quá tồn kho)
    public function updateQuantity(int $userId, int $cartItemId, int $qty): array
    {
        $row = $this->fetchOne(
            'SELECT ci.id, v.stock_quantity FROM cart_items ci
             JOIN carts ct ON ct.id = ci.cart_id JOIN product_variants v ON v.id = ci.variant_id
             WHERE ci.id = ? AND ct.user_id = ?',
            [$cartItemId, $userId]
        );
        if (!$row) {
            return [false, 'Không tìm thấy sản phẩm trong giỏ.'];
        }
        if ($qty < 1) {
            return [false, 'Số lượng phải từ 1 trở lên.'];
        }
        if ($qty > (int) $row['stock_quantity']) {
            return [false, 'Số lượng vượt quá tồn kho (còn ' . (int) $row['stock_quantity'] . ').'];
        }
        $this->execute('UPDATE cart_items SET quantity = ? WHERE id = ?', [$qty, $cartItemId]);
        return [true, 'Đã cập nhật giỏ hàng.'];
    }

    public function remove(int $userId, int $cartItemId): void
    {
        $this->execute(
            'DELETE FROM cart_items WHERE id = ? AND cart_id IN (SELECT id FROM carts WHERE user_id = ?)',
            [$cartItemId, $userId]
        );
    }
}
