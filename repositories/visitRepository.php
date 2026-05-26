<?php

include_once __DIR__ . "/baseRepository.php";

include_once __DIR__ . "/../models/visit.php";

class VisitRepository extends BaseRepository
{
    public function initTable(): void
    {
        $sql = "CREATE TABLE IF NOT EXISTS " . Visit::TABLE_NAME . " (

            id INTEGER PRIMARY KEY AUTOINCREMENT,

            ip TEXT NOT NULL,

            user_agent TEXT,

            visited_at DATETIME DEFAULT CURRENT_TIMESTAMP

        )";

        $this->pdo->exec($sql);
    }

    public function add($item = null): bool
    {
        $ip =
            $_SERVER['REMOTE_ADDR']
            ?? 'Unknown';

        $agent =
            $_SERVER['HTTP_USER_AGENT']
            ?? 'Unknown';

        $stmt = $this->pdo->prepare(
            "INSERT INTO " . Visit::TABLE_NAME . "
            (ip, user_agent)
            VALUES
            (:ip, :user_agent)"
        );

        $stmt->bindParam(':ip', $ip);

        $stmt->bindParam(
            ':user_agent',
            $agent
        );

        return $stmt->execute();
    }

    public function remove(int $id): bool
    {
        $stmt = $this->pdo->prepare(
            "DELETE FROM " . Visit::TABLE_NAME . "
            WHERE id = :id"
        );

        $stmt->bindParam(':id', $id);

        return $stmt->execute();
    }

    public function seed(): void
    {
    }

    public function getVisitsCount(): int
    {
        $stmt = $this->pdo->query(
            "SELECT COUNT(*)
             FROM " . Visit::TABLE_NAME
        );

        return (int)
            $stmt->fetchColumn();
    }

    public function getUniqueVisitorsCount(): int
    {
        $stmt = $this->pdo->query(
            "SELECT COUNT(DISTINCT ip)
             FROM " . Visit::TABLE_NAME
        );

        return (int)
            $stmt->fetchColumn();
    }
}