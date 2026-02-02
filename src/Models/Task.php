<?php
declare(strict_types=1);

namespace Startopdracht\Models;

use PDO;

class Task
{
    public static function all(PDO $pdo, array $filters = []): array
    {
        $sql = 'SELECT t.id, t.title, t.description, t.status, t.due_date, t.category_id, c.name AS category_name
                FROM tasks t
                JOIN categories c ON c.id = t.category_id';

        $conditions = [];
        $params = [];

        if (!empty($filters['status'])) {
            $conditions[] = 't.status = :status';
            $params[':status'] = $filters['status'];
        }

        if (!empty($filters['category_id'])) {
            $conditions[] = 't.category_id = :category_id';
            $params[':category_id'] = (int) $filters['category_id'];
        }

        if (!empty($filters['q'])) {
            $conditions[] = '(t.title LIKE :q OR t.description LIKE :q)';
            $params[':q'] = '%' . $filters['q'] . '%';
        }

        if ($conditions) {
            $sql .= ' WHERE ' . implode(' AND ', $conditions);
        }

        $sql .= ' ORDER BY t.due_date ASC, t.id DESC';

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        return $stmt->fetchAll();
    }

    public static function find(PDO $pdo, int $id): ?array
    {
        $stmt = $pdo->prepare('SELECT id, title, description, status, due_date, category_id FROM tasks WHERE id = :id');
        $stmt->execute([':id' => $id]);
        $task = $stmt->fetch();
        return $task ?: null;
    }

    public static function create(PDO $pdo, array $data): int
    {
        $stmt = $pdo->prepare(
            'INSERT INTO tasks (title, description, status, due_date, category_id)
             VALUES (:title, :description, :status, :due_date, :category_id)'
        );
        $stmt->execute([
            ':title' => $data['title'],
            ':description' => $data['description'],
            ':status' => $data['status'],
            ':due_date' => $data['due_date'],
            ':category_id' => (int) $data['category_id'],
        ]);

        return (int) $pdo->lastInsertId();
    }

    public static function update(PDO $pdo, int $id, array $data): void
    {
        $stmt = $pdo->prepare(
            'UPDATE tasks
             SET title = :title, description = :description, status = :status, due_date = :due_date, category_id = :category_id
             WHERE id = :id'
        );
        $stmt->execute([
            ':title' => $data['title'],
            ':description' => $data['description'],
            ':status' => $data['status'],
            ':due_date' => $data['due_date'],
            ':category_id' => (int) $data['category_id'],
            ':id' => $id,
        ]);
    }

    public static function delete(PDO $pdo, int $id): void
    {
        $stmt = $pdo->prepare('DELETE FROM tasks WHERE id = :id');
        $stmt->execute([':id' => $id]);
    }
}
