<?php

class TicketRepository {
    private PDO $pdo;

    public function __construct(PDO $pdo) {
        $this->pdo = $pdo;
    }

    public function getAll(?string $status = null): array {
        $sql = "SELECT t.*, u.name AS author_name 
                FROM tickets t 
                JOIN users u ON t.user_id = u.id";

        if ($status && in_array($status, ['new', 'in_progress', 'resolved'])) {
            $sql .= " WHERE t.status = :status ORDER BY t.created_at DESC";
            $stmt = $this->pdo->prepare($sql);
            $stmt->execute(['status' => $status]);
        } else {
            $sql .= " ORDER BY t.created_at DESC";
            $stmt = $this->pdo->query($sql);
        }

        return $stmt->fetchAll();
    }

    public function create(int $userId, string $title, string $description, string $priority): bool {
        $stmt = $this->pdo->prepare(
            "INSERT INTO tickets (user_id, title, description, priority) VALUES (:user_id, :title, :description, :priority)"
        );
        return $stmt->execute([
            'user_id' => $userId,
            'title' => trim($title),
            'description' => trim($description),
            'priority' => $priority
        ]);
    }

    public function updateStatus(int $id, string $status): bool {
        if (!in_array($status, ['new', 'in_progress', 'resolved'])) {
            return false;
        }
        $stmt = $this->pdo->prepare("UPDATE tickets SET status = :status WHERE id = :id");
        return $stmt->execute(['status' => $status, 'id' => $id]);
    }
    public function delete(int $id): bool {
        $stmt = $this->pdo->prepare("DELETE FROM tickets WHERE id = :id");
        return $stmt->execute(['id' => $id]);
    }
}