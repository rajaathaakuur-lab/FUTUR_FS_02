<?php
/**
 * Lead data access
 */

require_once __DIR__ . '/../config/database.php';

function get_lead_stats(): array
{
    $pdo = db();
    $total = (int) $pdo->query('SELECT COUNT(*) FROM leads')->fetchColumn();
    $new = (int) $pdo->query("SELECT COUNT(*) FROM leads WHERE status = 'new'")->fetchColumn();
    $contacted = (int) $pdo->query("SELECT COUNT(*) FROM leads WHERE status = 'contacted'")->fetchColumn();
    $converted = (int) $pdo->query("SELECT COUNT(*) FROM leads WHERE status = 'converted'")->fetchColumn();
    $today = (int) $pdo->query("SELECT COUNT(*) FROM leads WHERE DATE(created_at) = CURDATE()")->fetchColumn();

    return [
        'total'     => $total,
        'new'       => $new,
        'contacted' => $contacted,
        'converted' => $converted,
        'today'     => $today,
        'rate'      => $total > 0 ? round(($converted / $total) * 100, 1) : 0,
    ];
}

function fetch_leads(array $filters = []): array
{
    $sql = 'SELECT * FROM leads WHERE 1=1';
    $params = [];

    if (!empty($filters['status']) && in_array($filters['status'], ['new', 'contacted', 'converted'], true)) {
        $sql .= ' AND status = ?';
        $params[] = $filters['status'];
    }

    if (!empty($filters['q'])) {
        $sql .= ' AND (name LIKE ? OR email LIKE ? OR source LIKE ? OR message LIKE ?)';
        $like = '%' . $filters['q'] . '%';
        $params = array_merge($params, [$like, $like, $like, $like]);
    }

    $sql .= ' ORDER BY created_at DESC';

    $stmt = db()->prepare($sql);
    $stmt->execute($params);
    return $stmt->fetchAll();
}

function fetch_lead(int $id): ?array
{
    $stmt = db()->prepare('SELECT * FROM leads WHERE id = ? LIMIT 1');
    $stmt->execute([$id]);
    $lead = $stmt->fetch();
    return $lead ?: null;
}

function create_lead(array $data): int
{
    $stmt = db()->prepare(
        'INSERT INTO leads (name, email, phone, source, status, message) VALUES (?, ?, ?, ?, ?, ?)'
    );
    $stmt->execute([
        $data['name'],
        $data['email'],
        $data['phone'] ?? null,
        $data['source'] ?? 'Website Contact Form',
        $data['status'] ?? 'new',
        $data['message'] ?? null,
    ]);
    return (int) db()->lastInsertId();
}

function update_lead_status(int $id, string $status): bool
{
    if (!in_array($status, ['new', 'contacted', 'converted'], true)) {
        return false;
    }
    $stmt = db()->prepare('UPDATE leads SET status = ? WHERE id = ?');
    return $stmt->execute([$status, $id]);
}

function delete_lead(int $id): bool
{
    $stmt = db()->prepare('DELETE FROM leads WHERE id = ?');
    return $stmt->execute([$id]);
}

function fetch_notes(int $leadId): array
{
    $stmt = db()->prepare(
        'SELECT n.*, u.username
         FROM notes n
         LEFT JOIN users u ON u.id = n.created_by
         WHERE n.lead_id = ?
         ORDER BY n.created_at DESC'
    );
    $stmt->execute([$leadId]);
    return $stmt->fetchAll();
}

function add_note(int $leadId, string $content, ?int $userId): int
{
    $stmt = db()->prepare('INSERT INTO notes (lead_id, content, created_by) VALUES (?, ?, ?)');
    $stmt->execute([$leadId, $content, $userId]);
    return (int) db()->lastInsertId();
}
