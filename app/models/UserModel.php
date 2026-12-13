<?php

class UserModel extends Model
{
    public function findById(int $id): ?array
    {
        return $this->fetchOne('SELECT * FROM users WHERE id = ?', [$id]);
    }

    public function findByEmail(string $email): ?array
    {
        return $this->fetchOne('SELECT * FROM users WHERE email = ?', [$email]);
    }

    public function emailExists(string $email, int $exceptId = 0): bool
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM users WHERE email = ? AND id <> ?', [$email, $exceptId]) > 0;
    }

    public function create(string $name, string $email, ?string $phone, string $passwordHash): int
    {
        $this->execute(
            "INSERT INTO users (full_name, email, phone, password, role, status) VALUES (?, ?, ?, ?, 'customer', 'active')",
            [$name, $email, $phone, $passwordHash]
        );
        return $this->lastId();
    }

    public function updateProfile(int $id, string $name, ?string $phone): void
    {
        $this->execute('UPDATE users SET full_name = ?, phone = ? WHERE id = ?', [$name, $phone, $id]);
    }

    public function updatePassword(int $id, string $hash): void
    {
        $this->execute('UPDATE users SET password = ? WHERE id = ?', [$hash, $id]);
    }

    // ----- Dùng cho trang quản trị -----
    public function search(string $q, int $page, int $perPage): array
    {
        $where = '1=1';
        $params = [];
        if ($q !== '') {
            $where = '(full_name LIKE ? OR email LIKE ? OR phone LIKE ?)';
            $params = ['%' . $q . '%', '%' . $q . '%', '%' . $q . '%'];
        }
        $total = (int) $this->fetchValue("SELECT COUNT(*) FROM users WHERE $where", $params);
        $offset = max(0, ($page - 1) * $perPage);
        $items = $this->fetchAll(
            "SELECT * FROM users WHERE $where ORDER BY id DESC LIMIT " . (int) $perPage . ' OFFSET ' . (int) $offset,
            $params
        );
        return [$items, $total];
    }

    public function setStatus(int $id, string $status): void
    {
        $this->execute('UPDATE users SET status = ? WHERE id = ?', [$status, $id]);
    }

    public function setRole(int $id, string $role): void
    {
        $this->execute('UPDATE users SET role = ? WHERE id = ?', [$role, $id]);
    }

    public function countByRole(string $role): int
    {
        return (int) $this->fetchValue('SELECT COUNT(*) FROM users WHERE role = ?', [$role]);
    }
}
