<?php

class DecisionWorkflowService
{
    private const TRANSITIONS = [
        'draft' => ['pending', 'cancelled'],
        'pending' => ['approved', 'rejected', 'cancelled'],
        'rejected' => ['draft'],
        'approved' => [],
        'cancelled' => [],
    ];

    private Decision $decisionModel;
    private DecisionLog $decisionLogModel;

    public function __construct()
    {
        $this->decisionModel = new Decision();
        $this->decisionLogModel = new DecisionLog();
    }

    public static function labels(): array
    {
        return [
            'draft' => 'Brouillon',
            'pending' => 'En validation',
            'approved' => 'Approuvée',
            'rejected' => 'Rejetée',
            'cancelled' => 'Annulée',
        ];
    }

    public function getAvailableActions(string $status): array
    {
        return self::TRANSITIONS[$status] ?? [];
    }

    public function canEditContent(string $status): bool
    {
        return $status === 'draft';
    }

    public function createDraft(int $projectId, int $userId, string $title, string $description): int
    {
        $pdo = $this->decisionModel->getPdo();
        $pdo->beginTransaction();

        try {
            $decisionId = $this->decisionModel->create([
                'project_id' => $projectId,
                'user_id' => $userId,
                'title' => $title,
                'description' => $description,
                'status' => 'draft',
                'response_comment' => null,
                'validated_at' => null,
            ]);

            $this->decisionLogModel->create([
                'decision_id' => $decisionId,
                'user_id' => $userId,
                'from_status' => 'created',
                'to_status' => 'draft',
                'message' => 'Décision créée en brouillon.',
            ]);

            $pdo->commit();

            return $decisionId;
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    public function updateDraft(array $decision, int $userId, string $title, string $description): void
    {
        if (!$this->canEditContent($decision['status'])) {
            throw new DomainException('Seules les décisions en brouillon peuvent être modifiées.');
        }

        if ($decision['status'] === 'approved') {
            throw new DomainException('Une décision approuvée ne peut plus être modifiée.');
        }

        $this->decisionModel->updateContent((int) $decision['id'], [
            'title' => $title,
            'description' => $description,
        ]);
    }

    public function transition(array $decision, int $userId, string $toStatus, string $actorName, ?string $responseComment = null): void
    {
        $fromStatus = $decision['status'];
        $allowedTransitions = $this->getAvailableActions($fromStatus);

        if (!in_array($toStatus, $allowedTransitions, true)) {
            throw new DomainException('Transition de statut interdite.');
        }

        if ($fromStatus === 'approved') {
            throw new DomainException('Une décision approuvée est définitive.');
        }

        $validatedAt = in_array($toStatus, ['approved', 'rejected'], true) ? date('Y-m-d H:i:s') : null;
        $message = $this->buildTransitionMessage($toStatus, $actorName, $responseComment);

        $pdo = $this->decisionModel->getPdo();
        $pdo->beginTransaction();

        try {
            $this->decisionModel->updateStatus((int) $decision['id'], [
                'status' => $toStatus,
                'response_comment' => $responseComment !== '' ? $responseComment : null,
                'validated_at' => $validatedAt,
            ]);

            $this->decisionLogModel->create([
                'decision_id' => (int) $decision['id'],
                'user_id' => $userId,
                'from_status' => $fromStatus,
                'to_status' => $toStatus,
                'message' => $message,
            ]);

            $pdo->commit();
        } catch (Throwable $e) {
            if ($pdo->inTransaction()) {
                $pdo->rollBack();
            }
            throw $e;
        }
    }

    private function buildTransitionMessage(string $toStatus, string $actorName, ?string $comment): string
    {
        $base = match ($toStatus) {
            'pending' => 'Décision envoyée en validation.',
            'approved' => 'Décision approuvée par ' . $actorName . '.',
            'rejected' => 'Décision rejetée par ' . $actorName . '.',
            'cancelled' => 'Décision annulée par ' . $actorName . '.',
            'draft' => 'Décision repassée en brouillon par ' . $actorName . '.',
            default => 'Transition enregistrée.',
        };

        $comment = trim((string) $comment);
        if ($comment !== '') {
            $base .= ' Commentaire : ' . $comment;
        }

        return $base;
    }
}
