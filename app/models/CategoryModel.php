<?php

class CategoryModel extends Model
{
    public function find(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM categories WHERE id = ?', [$id]);
    }

    // Danh mục đang hiển thị, gom theo danh mục cha (dùng cho bộ lọc phía khách)
    public function tree(): array
    {
        $rows = $this->fetchAll("SELECT * FROM categories WHERE status = 'active' ORDER BY id");
        $parents = [];
        foreach ($rows as $r) {
            if ($r['parent_id'] === null) {
                $r['children'] = [];
                $parents[$r['id']] = $r;
            }
        }
        foreach ($rows as $r) {
            if ($r['parent_id'] !== null && isset($parents[$r['parent_id']])) {
                $parents[$r['parent_id']]['children'][] = $r;
            }
        }
        return array_values($parents);
    }

    // Tất cả danh mục kèm tên danh mục cha (trang quản trị)
    public function allWithParent(): array
    {
        return $this->fetchAll(
            'SELECT c.*, p.name AS parent_name,
                    (SELECT COUNT(*) FROM products WHERE category_id = c.id) AS product_count
             FROM categories c LEFT JOIN categories p ON p.id = c.parent_id
             ORDER BY COALESCE(c.parent_id, c.id), c.parent_id IS NOT NULL, c.id'
        );
    }

    public function parents(): array
    {
        return $this->fetchAll('SELECT * FROM categories WHERE parent_id IS NULL ORDER BY id');
    }

    public function slugExists(string $slug, int $exceptId = 0): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM categories WHERE slug = ? AND id <> ?', [$slug, $exceptId]) > 0;
    }

    public function save(int $id, ?int $parentId, string $name, string $slug, ?string $desc, string $status): int
    {
        if ($id > 0) {
            $this->execute(
                'UPDATE categories SET parent_id = ?, name = ?, slug = ?, description = ?, status = ? WHERE id = ?',
                [$parentId, $name, $slug, $desc, $status, $id]
            );
            return $id;
        }
        $this->execute(
            'INSERT INTO categories (parent_id, name, slug, description, status) VALUES (?, ?, ?, ?, ?)',
            [$parentId, $name, $slug, $desc, $status]
        );
        return $this->lastId();
    }

    public function hasProducts(int $id): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM products WHERE category_id = ?', [$id]) > 0;
    }

    public function hasChildren(int $id): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM categories WHERE parent_id = ?', [$id]) > 0;
    }

    public function delete(int $id): void
    {
        $this->execute('DELETE FROM categories WHERE id = ?', [$id]);
    }
}
