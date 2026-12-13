<?php

// Biến thể sản phẩm = sản phẩm + kích thước + màu sắc (có số lượng tồn kho riêng)
class VariantModel extends Model
{
    public function forProduct(int $productId): array
    {
        return $this->fetchAll(
            'SELECT v.*, s.name AS size_name, c.name AS color_name, c.hex_code
             FROM product_variants v
             JOIN sizes s ON s.id = v.size_id JOIN colors c ON c.id = v.color_id
             WHERE v.product_id = ? ORDER BY s.sort_order, c.name',
            [$productId]
        );
    }

    public function find(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM product_variants WHERE id = ?', [$id]);
    }

    public function exists(int $productId, int $sizeId, int $colorId): bool
    {
        return (int) $this->fetchValue(
            'SELECT COUNT(*) FROM product_variants WHERE product_id = ? AND size_id = ? AND color_id = ?',
            [$productId, $sizeId, $colorId]
        ) > 0;
    }

    public function create(int $productId, int $sizeId, int $colorId, string $sku, int $stock): void
    {
        $this->execute(
            'INSERT INTO product_variants (product_id, size_id, color_id, sku, stock_quantity) VALUES (?,?,?,?,?)',
            [$productId, $sizeId, $colorId, $sku, $stock]
        );
    }

    public function skuExists(string $sku): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM product_variants WHERE sku = ?', [$sku]) > 0;
    }

    public function updateStock(int $id, int $stock): void
    {
        $this->execute('UPDATE product_variants SET stock_quantity = ? WHERE id = ?', [$stock, $id]);
    }

    public function delete(int $id): void
    {
        // Xóa khỏi giỏ hàng trước (khóa ngoại cart_items); order_items tự về NULL
        $this->execute('DELETE FROM cart_items WHERE variant_id = ?', [$id]);
        $this->execute('DELETE FROM product_variants WHERE id = ?', [$id]);
    }

    public function lowStock(int $limit = 5): array
    {
        return $this->fetchAll(
            'SELECT v.stock_quantity, p.name, s.name AS size_name, c.name AS color_name
             FROM product_variants v JOIN products p ON p.id = v.product_id
             JOIN sizes s ON s.id = v.size_id JOIN colors c ON c.id = v.color_id
             WHERE v.stock_quantity <= 5 ORDER BY v.stock_quantity, p.name LIMIT ' . (int) $limit
        );
    }
}
