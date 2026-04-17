<?php

class Decision
{
    private PDO $pdo;

    public function __construct()
    {
        $this->pdo = Database::getConnection();
    }

    public function create(array $data): int
    {
        $sql = "INSERT INTO decisions (
                    project_id,
                    user_id,
                    title,
                    description,
                    status,
                    response_comment,
                    validated_at,
                    created_at,
                    updated_at
                ) VALUES (
                    :project_id,
                    :user_id,
                    :title,
                    :description,
                    :status,
                    :response_comment,
                    :validated_at,
                    NOW(),
                    NOW()
                )";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'project_id' => $data['project_id'],
            'user_id' => $data['user_id'],
            'title' => $data['title'],
            'description' => $data['description'],
            'status' => $data['status'],
            'response_comment' => $data['response_comment'] ?? null,
            'validated_at' => $data['validated_at'] ?? null,
        ]);

        return (int) $this->pdo->lastInsertId();
    }

    public function updateContent(int $id, array $data): bool
    {
        $sql = "UPDATE decisions
                SET title = :title,
                    description = :description,
                    updated_at = NOW()
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'title' => $data['title'],
            'description' => $data['description'],
        ]);
    }

    public function updateStatus(int $id, array $data): bool
    {
        $sql = "UPDATE decisions
                SET status = :status,
                    response_comment = :response_comment,
                    validated_at = :validated_at,
                    updated_at = NOW()
                WHERE id = :id";

        $stmt = $this->pdo->prepare($sql);

        return $stmt->execute([
            'id' => $id,
            'status' => $data['status'],
            'response_comment' => $data['response_comment'] ?? null,
            'validated_at' => $data['validated_at'] ?? null,
        ]);
    }

    public function getByProjectIdForUser(int $projectId, int $userId): array
    {
        $sql = "SELECT d.*, u.name AS author_name
                FROM decisions d
                INNER JOIN projects p ON p.id = d.project_id
                INNER JOIN users u ON u.id = d.user_id
                WHERE d.project_id = :project_id
                  AND p.user_id = :user_id
                ORDER BY d.created_at DESC, d.id DESC";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'project_id' => $projectId,
            'user_id' => $userId,
        ]);

        return $stmt->fetchAll();
    }

    public function getByIdForUser(int $id, int $userId): ?array
    {
        $sql = "SELECT d.*, p.title AS project_title, p.user_id AS project_owner_id, u.name AS author_name
                FROM decisions d
                INNER JOIN projects p ON p.id = d.project_id
                INNER JOIN users u ON u.id = d.user_id
                WHERE d.id = :id AND p.user_id = :user_id
                LIMIT 1";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'id' => $id,
            'user_id' => $userId,
        ]);

        $decision = $stmt->fetch();

        return $decision ?: null;
    }

    public function countByProjectIdForUser(int $projectId, int $userId): int
    {
        $sql = "SELECT COUNT(*)
                FROM decisions d
                INNER JOIN projects p ON p.id = d.project_id
                WHERE d.project_id = :project_id AND p.user_id = :user_id";

        $stmt = $this->pdo->prepare($sql);
        $stmt->execute([
            'project_id' => $projectId,
            'user_id' => $userId,
        ]);

        return (int) $stmt->fetchColumn();
    }

    public function getPdo(): PDO
    {
        return $this->pdo;
    }
}
