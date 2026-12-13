<?php

class ProductModel extends Model
{
    // Giá bán thực tế (giá khuyến mãi nếu hợp lệ)
    const FINAL_PRICE = 'CASE WHEN p.sale_price IS NOT NULL AND p.sale_price > 0 AND p.sale_price < p.price THEN p.sale_price ELSE p.price END';

    // Tìm kiếm + lọc + sắp xếp + phân trang cho trang khách
    public function search(array $f, int $page, int $perPage): array
    {
        $where = ["p.status IN ('active','out_of_stock')"];
        $params = [];

        if (($f['q'] ?? '') !== '') {
            $where[] = '(p.name LIKE ? OR p.description LIKE ?)';
            $params[] = '%' . $f['q'] . '%';
            $params[] = '%' . $f['q'] . '%';
        }
        if (!empty($f['category'])) {
            $where[] = 'p.category_id IN (SELECT id FROM categories WHERE id = ? OR parent_id = ?)';
            $params[] = (int) $f['category'];
            $params[] = (int) $f['category'];
        }
        if (in_array($f['gender'] ?? '', ['male', 'female'], true)) {
            $where[] = "(p.gender = ? OR p.gender = 'unisex')";
            $params[] = $f['gender'];
        }
        if (($f['min_price'] ?? '') !== '' && is_numeric($f['min_price'])) {
            $where[] = '(' . self::FINAL_PRICE . ') >= CAST(? AS DECIMAL(12,2))';
            $params[] = (float) $f['min_price'];
        }
        if (($f['max_price'] ?? '') !== '' && is_numeric($f['max_price'])) {
            $where[] = '(' . self::FINAL_PRICE . ') <= CAST(? AS DECIMAL(12,2))';
            $params[] = (float) $f['max_price'];
        }
        if (!empty($f['size']) || !empty($f['color'])) {
            $sub = 'EXISTS (SELECT 1 FROM product_variants v WHERE v.product_id = p.id AND v.stock_quantity > 0';
            if (!empty($f['size'])) {
                $sub .= ' AND v.size_id = ?';
                $params[] = (int) $f['size'];
            }
            if (!empty($f['color'])) {
                $sub .= ' AND v.color_id = ?';
                $params[] = (int) $f['color'];
            }
            $where[] = $sub . ')';
        }

        $orders = [
            'newest' => 'p.id DESC',
            'price_asc' => 'final_price ASC, p.id DESC',
            'price_desc' => 'final_price DESC, p.id DESC',
            'name' => 'p.name ASC',
        ];
        $orderBy = $orders[$f['sort'] ?? 'newest'] ?? $orders['newest'];
        $whereSql = implode(' AND ', $where);

        $total = (int) $this->fetchValue("SELECT COUNT(*) FROM products p WHERE $whereSql", $params);
        $offset = max(0, ($page - 1) * $perPage);
        $items = $this->fetchAll(
            'SELECT p.*, c.name AS category_name, (' . self::FINAL_PRICE . ') AS final_price
             FROM products p JOIN categories c ON c.id = p.category_id
             WHERE ' . $whereSql . ' ORDER BY ' . $orderBy . ' LIMIT ' . (int) $perPage . ' OFFSET ' . (int) $offset,
            $params
        );
        return [$items, $total];
    }

    public function latest(int $limit): array
    {
        return $this->fetchAll(
            "SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id
             WHERE p.status IN ('active','out_of_stock') ORDER BY p.id DESC LIMIT " . (int) $limit
        );
    }

    public function find(int $id): ?array
    {
        return $this->fetchOne(
            'SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id WHERE p.id = ?',
            [$id]
        );
    }

    // Sản phẩm cùng danh mục để gợi ý ở trang chi tiết
    public function related(array $product, int $limit = 4): array
    {
        return $this->fetchAll(
            "SELECT p.*, c.name AS category_name FROM products p JOIN categories c ON c.id = p.category_id
             WHERE p.category_id = ? AND p.id <> ? AND p.status IN ('active','out_of_stock')
             ORDER BY p.id DESC LIMIT " . (int) $limit,
            [$product['category_id'], $product['id']]
        );
    }

    // ----- Trang quản trị -----
    public function adminSearch(string $q, string $status, int $page, int $perPage): array
    {
        $where = ['1=1'];
        $params = [];
        if ($q !== '') {
            $where[] = '(p.name LIKE ?)';
            $params[] = '%' . $q . '%';
        }
        if (in_array($status, ['active', 'inactive', 'out_of_stock'], true)) {
            $where[] = 'p.status = ?';
            $params[] = $status;
        }
        $whereSql = implode(' AND ', $where);
        $total = (int) $this->fetchValue("SELECT COUNT(*) FROM products p WHERE $whereSql", $params);
        $offset = max(0, ($page - 1) * $perPage);
        $items = $this->fetchAll(
            "SELECT p.*, c.name AS category_name,
                    (SELECT COALESCE(SUM(stock_quantity),0) FROM product_variants WHERE product_id = p.id) AS total_stock
             FROM products p JOIN categories c ON c.id = p.category_id
             WHERE $whereSql ORDER BY p.id DESC LIMIT " . (int) $perPage . ' OFFSET ' . (int) $offset,
            $params
        );
        return [$items, $total];
    }

    public function slugExists(string $slug, int $exceptId = 0): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM products WHERE slug = ? AND id <> ?', [$slug, $exceptId]) > 0;
    }

    public function save(int $id, array $d): int
    {
        if ($id > 0) {
            $this->execute(
                'UPDATE products SET category_id=?, name=?, slug=?, description=?, price=?, sale_price=?, image=?, gender=?, status=? WHERE id=?',
                [$d['category_id'], $d['name'], $d['slug'], $d['description'], $d['price'], $d['sale_price'], $d['image'], $d['gender'], $d['status'], $id]
            );
            return $id;
        }
        $this->execute(
            'INSERT INTO products (category_id, name, slug, description, price, sale_price, image, gender, status) VALUES (?,?,?,?,?,?,?,?,?)',
            [$d['category_id'], $d['name'], $d['slug'], $d['description'], $d['price'], $d['sale_price'], $d['image'], $d['gender'], $d['status']]
        );
        return $this->lastId();
    }

    public function setStatus(int $id, string $status): void
    {
        $this->execute('UPDATE products SET status = ? WHERE id = ?', [$status, $id]);
    }

    // ----- Thống kê cho dashboard -----
    public function countAll(): int
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM products');
    }

    public function topSelling(int $limit = 5): array
    {
        return $this->fetchAll(
            "SELECT oi.product_name, SUM(oi.quantity) AS sold
             FROM order_items oi JOIN orders o ON o.id = oi.order_id
             WHERE o.order_status <> 'cancelled'
             GROUP BY oi.product_name ORDER BY sold DESC LIMIT " . (int) $limit
        );
    }
}
