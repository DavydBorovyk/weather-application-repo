<?php

include_once "baseRepository.php";

class VisitorStatisticsRepository extends BaseRepository
{
    private string $tableName = "visitor_statistics";

    public function initTable(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS " . $this->tableName . " (
            id INTEGER PRIMARY KEY AUTOINCREMENT,
            ip TEXT UNIQUE,
            visit_count INTEGER DEFAULT 1,
            last_visit DATETIME DEFAULT CURRENT_TIMESTAMP
        )";

        $this->pdo->exec($sql);
    }

    public function add($item = null): bool
    {
        return false;
    }

    public function remove(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM " . $this->tableName . "
            WHERE id = :id"
        );

        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    public function seed(): void
    {
    }

    public function updateVisitorStatistics(): void
    {
        $ip = $_SERVER['REMOTE_ADDR'] ?? 'Unknown';

        $stmt = $this->pdo->prepare(
            "SELECT * FROM " . $this->tableName . "
             WHERE ip = :ip"
        );

        $stmt->bindParam(':ip', $ip);

        $stmt->execute();

        $visitor = $stmt->fetch(PDO::FETCH_ASSOC);

        if ($visitor) {

            $newCount = $visitor['visit_count'] + 1;

            $updateStmt = $this->pdo->prepare(
                "UPDATE " . $this->tableName . "
                 SET visit_count = :visit_count,
                     last_visit = CURRENT_TIMESTAMP
                 WHERE ip = :ip"
            );

            $updateStmt->bindParam(':visit_count', $newCount);

            $updateStmt->bindParam(':ip', $ip);

            $updateStmt->execute();

        } else {

            $insertStmt = $this->pdo->prepare(
                "INSERT INTO " . $this->tableName . "
                 (ip)
                 VALUES
                 (:ip)"
            );

            $insertStmt->bindParam(':ip', $ip);

            $insertStmt->execute();
        }
    }

    public function getAllStatistics(): array
    {
        $stmt = $this->pdo->query(
            "SELECT *
             FROM " . $this->tableName . "
             ORDER BY visit_count DESC"
        );

        return $stmt->fetchAll(PDO::FETCH_ASSOC);
    }
}