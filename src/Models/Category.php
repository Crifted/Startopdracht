<?php
declare(strict_types=1);

namespace Startopdracht\Models;

use PDO;

class Category
{
    public int $id;
    public string $name;

    public static function all(PDO $pdo): array
    {
        $stmt = $pdo->query('SELECT id, name FROM categories ORDER BY name');
        return $stmt->fetchAll();
    }
}
