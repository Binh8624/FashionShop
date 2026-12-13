<?php

class CouponModel extends Model
{
    public function findByCode(string $code): ?array
    {
        return $this->fetchOne('SELECT * FROM coupons WHERE code = ?', [strtoupper($code)]);
    }

    // Kiểm tra mã giảm giá cho một đơn hàng.
    // Trả về ['ok'=>bool, 'message'=>string, 'coupon'=>?array, 'discount'=>float]
    public function check(string $code, float $subtotal, int $userId): array
    {
        $fail = fn(string $m) => ['ok' => false, 'message' => $m, 'coupon' => null, 'discount' => 0.0];

        $c = $this->findByCode($code);
        if (!$c || $c['status'] !== 'active') {
            return $fail('Mã giảm giá không tồn tại hoặc đã ngừng áp dụng.');
        }
        $now = date('Y-m-d H:i:s');
        if (!empty($c['starts_at']) && $now < $c['starts_at']) {
            return $fail('Mã giảm giá chưa đến thời gian áp dụng.');
        }
        if (!empty($c['expires_at']) && $now > $c['expires_at']) {
            return $fail('Mã giảm giá đã hết hạn.');
        }
        if ($c['usage_limit'] !== null && (int) $c['used_count'] >= (int) $c['usage_limit']) {
            return $fail('Mã giảm giá đã hết lượt sử dụng.');
        }
        if ($subtotal < (float) $c['min_order_value']) {
            return $fail('Đơn hàng cần tối thiểu ' . money($c['min_order_value']) . ' để dùng mã này.');
        }
        $used = (int) $this->fetchValue('SELECT COUNT(*) FROM coupon_usages WHERE coupon_id = ? AND user_id = ?', [$c['id'], $userId]);
        if ($used > 0) {
            return $fail('Bạn đã sử dụng mã giảm giá này rồi.');
        }

        if ($c['discount_type'] === 'percent') {
            $discount = $subtotal * (float) $c['discount_value'] / 100;
            if ($c['max_discount'] !== null && (float) $c['max_discount'] > 0) {
                $discount = min($discount, (float) $c['max_discount']);
            }
        } else {
            $discount = (float) $c['discount_value'];
        }
        $discount = floor(min($discount, $subtotal));

        return ['ok' => true, 'message' => 'Áp dụng mã giảm giá thành công.', 'coupon' => $c, 'discount' => $discount];
    }

    // ----- Trang quản trị -----
    public function all(): array
    {
        return $this->fetchAll('SELECT * FROM coupons ORDER BY id DESC');
    }

    public function find(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM coupons WHERE id = ?', [$id]);
    }

    public function codeExists(string $code, int $exceptId = 0): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM coupons WHERE code = ? AND id <> ?', [$code, $exceptId]) > 0;
    }

    public function save(int $id, array $d): void
    {
        $vals = [$d['code'], $d['discount_type'], $d['discount_value'], $d['min_order_value'], $d['max_discount'],
                 $d['usage_limit'], $d['starts_at'], $d['expires_at'], $d['status']];
        if ($id > 0) {
            $this->execute(
                'UPDATE coupons SET code=?, discount_type=?, discount_value=?, min_order_value=?, max_discount=?, usage_limit=?, starts_at=?, expires_at=?, status=? WHERE id=?',
                array_merge($vals, [$id])
            );
        } else {
            $this->execute(
                'INSERT INTO coupons (code, discount_type, discount_value, min_order_value, max_discount, usage_limit, starts_at, expires_at, status) VALUES (?,?,?,?,?,?,?,?,?)',
                $vals
            );
        }
    }

    public function isUsed(int $id): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM coupon_usages WHERE coupon_id = ?', [$id]) > 0
            || (int) $this->fetchValue('SELECT COUNT(*) FROM orders WHERE coupon_id = ?', [$id]) > 0;
    }

    public function delete(int $id): void
    {
        $this->execute('DELETE FROM coupons WHERE id = ?', [$id]);
    }
}
