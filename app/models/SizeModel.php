<?php

class SizeModel extends Model
{
    public function all(): array
    {
        return $this->fetchAll('SELECT s.*, (SELECT COUNT(*) FROM product_variants WHERE size_id = s.id) AS used FROM sizes s ORDER BY sort_order, id');
    }

    public function nameExists(string $name, int $exceptId = 0): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM sizes WHERE name = ? AND id <> ?', [$name, $exceptId]) > 0;
    }

    public function save(int $id, string $name, int $sort): void
    {
        if ($id > 0) {
            $this->execute('UPDATE sizes SET name = ?, sort_order = ? WHERE id = ?', [$name, $sort, $id]);
        } else {
            $this->execute('INSERT INTO sizes (name, sort_order) VALUES (?, ?)', [$name, $sort]);
        }
    }

    public function isUsed(int $id): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM product_variants WHERE size_id = ?', [$id]) > 0;
    }

    public function delete(int $id): void
    {
        $this->execute('DELETE FROM sizes WHERE id = ?', [$id]);
    }
}
