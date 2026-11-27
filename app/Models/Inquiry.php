<?php
namespace App\Models;

use Core\Model;

/**
 * Indu Printers - Inquiry Model
 */
class Inquiry extends Model
{
    public function create(array $data): int
    {
        $stmt = $this->db->prepare(
            'INSERT INTO inquiries (name, email, phone, service, message)
             VALUES (:name, :email, :phone, :service, :message)'
        );

        $stmt->execute([
            'name' => $data['name'],
            'email' => $data['email'],
            'phone' => $data['phone'],
            'service' => $data['service'],
            'message' => $data['message'],
        ]);

        return (int) $this->db->lastInsertId();
    }

    public function getAll(?string $status = null, string $search = ''): array
    {
        $sql = 'SELECT * FROM inquiries WHERE 1=1';
        $params = [];

        if ($status !== null && $status !== '' && $status !== 'all') {
            $sql .= ' AND status = :status';
            $params['status'] = $status;
        }

        if ($search !== '') {
            $sql .= ' AND (name LIKE :searchName OR email LIKE :searchEmail OR phone LIKE :searchPhone OR service LIKE :searchService)';
            $term = '%' . $search . '%';
            $params['searchName'] = $term;
            $params['searchEmail'] = $term;
            $params['searchPhone'] = $term;
            $params['searchService'] = $term;
        }

        $sql .= ' ORDER BY created_at DESC, id DESC';

        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);

        return $stmt->fetchAll();
    }

    public function getRecent(int $limit = 6): array
    {
        $limit = max(1, min(50, $limit));
        $stmt = $this->db->prepare('SELECT * FROM inquiries ORDER BY created_at DESC, id DESC LIMIT :limit');
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        return $stmt->fetchAll();
    }

    public function getStats(): array
    {
        $stmt = $this->db->query(
            "SELECT
                COUNT(*) AS total,
                SUM(status = 'new') AS new_count,
                SUM(status = 'in_progress') AS in_progress_count,
                SUM(status = 'quoted') AS quoted_count,
                SUM(status = 'completed') AS completed_count
             FROM inquiries"
        );

        $row = $stmt->fetch();
        return [
            'total' => (int) ($row['total'] ?? 0),
            'new' => (int) ($row['new_count'] ?? 0),
            'in_progress' => (int) ($row['in_progress_count'] ?? 0),
            'quoted' => (int) ($row['quoted_count'] ?? 0),
            'completed' => (int) ($row['completed_count'] ?? 0),
        ];
    }

    public function getServiceStats(int $limit = 6): array
    {
        $totalStmt = $this->db->query('SELECT COUNT(*) AS cnt FROM inquiries');
        $total = (int) ($totalStmt->fetch()['cnt'] ?? 0);

        if ($total === 0) {
            return [];
        }

        $limit = max(1, min(20, $limit));
        $stmt = $this->db->prepare(
            'SELECT service, COUNT(*) AS cnt
             FROM inquiries
             GROUP BY service
             ORDER BY cnt DESC
             LIMIT :limit'
        );
        $stmt->bindValue(':limit', $limit, \PDO::PARAM_INT);
        $stmt->execute();

        $colors = ['#00CFFF', '#FF00AA', '#FFD500', '#4F46E5', '#16A34A', '#EA580C'];
        $rows = $stmt->fetchAll();
        $result = [];

        foreach ($rows as $i => $row) {
            $count = (int) $row['cnt'];
            $result[] = [
                'service' => $row['service'],
                'count' => $count,
                'percentage' => (int) round(($count / $total) * 100),
                'color' => $colors[$i % count($colors)],
            ];
        }

        return $result;
    }

    public function updateStatus(int $id, string $status, ?string $notes = null): bool
    {
        $allowed = ['new', 'in_progress', 'quoted', 'completed'];
        if (!in_array($status, $allowed, true)) {
            return false;
        }

        if ($notes !== null) {
            $stmt = $this->db->prepare(
                'UPDATE inquiries SET status = :status, admin_notes = :notes WHERE id = :id'
            );
            return $stmt->execute([
                'id' => $id,
                'status' => $status,
                'notes' => $notes,
            ]);
        }

        $stmt = $this->db->prepare('UPDATE inquiries SET status = :status WHERE id = :id');
        return $stmt->execute([
            'id' => $id,
            'status' => $status,
        ]);
    }

    public function delete(int $id): bool
    {
        $stmt = $this->db->prepare('DELETE FROM inquiries WHERE id = :id');
        return $stmt->execute(['id' => $id]);
    }
}
