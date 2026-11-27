<?php
namespace App\Models;

use Core\Model;

/**
 * Indu Printers - Admin Model
 */
class Admin extends Model
{
    public function findByUsernameOrEmail(string $identifier): ?array
    {
        $stmt = $this->db->prepare(
            'SELECT * FROM admins WHERE username = :username OR email = :email LIMIT 1'
        );
        $stmt->execute([
            'username' => $identifier,
            'email' => $identifier,
        ]);

        $admin = $stmt->fetch();
        return $admin ?: null;
    }

    public function findById(int $id): ?array
    {
        $stmt = $this->db->prepare('SELECT id, name, username, email, role, last_login_at, created_at FROM admins WHERE id = :id LIMIT 1');
        $stmt->execute(['id' => $id]);

        $admin = $stmt->fetch();
        return $admin ?: null;
    }

    public function recordLogin(int $id): void
    {
        $stmt = $this->db->prepare('UPDATE admins SET last_login_at = NOW() WHERE id = :id');
        $stmt->execute(['id' => $id]);
    }
}
