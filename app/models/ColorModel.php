<?php

class ColorModel extends Model
{
    public function all(): array
    {
        return $this->fetchAll('SELECT c.*, (SELECT COUNT(*) FROM product_variants WHERE color_id = c.id) AS used FROM colors c ORDER BY name');
    }

    public function nameExists(string $name, int $exceptId = 0): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM colors WHERE name = ? AND id <> ?', [$name, $exceptId]) > 0;
    }

    public function save(int $id, string $name, ?string $hex): void
    {
        if ($id > 0) {
            $this->execute('UPDATE colors SET name = ?, hex_code = ? WHERE id = ?', [$name, $hex, $id]);
        } else {
            $this->execute('INSERT INTO colors (name, hex_code) VALUES (?, ?)', [$name, $hex]);
        }
    }

    public function isUsed(int $id): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM product_variants WHERE color_id = ?', [$id]) > 0;
    }

    public function delete(int $id): void
    {
        $this->execute('DELETE FROM colors WHERE id = ?', [$id]);
    }
}
