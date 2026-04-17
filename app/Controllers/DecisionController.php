<?php

class DecisionController extends Controller
{
    private Project $projectModel;
    private Decision $decisionModel;
    private DecisionLog $decisionLogModel;
    private DecisionWorkflowService $workflowService;

    public function __construct()
    {
        $this->projectModel = new Project();
        $this->decisionModel = new Decision();
        $this->decisionLogModel = new DecisionLog();
        $this->workflowService = new DecisionWorkflowService();
    }

    public function index($projectId): void
    {
        $userId = $this->requireAuth();
        $project = $this->projectModel->getByIdForUser((int) $projectId, $userId);

        if (!$project) {
            $this->notFound();
        }

        $decisions = $this->decisionModel->getByProjectIdForUser((int) $projectId, $userId);

        $this->view('decisions/index', [
            'project' => $project,
            'decisions' => $decisions,
            'decisionLabels' => DecisionWorkflowService::labels(),
        ]);
    }

    public function create($projectId): void
    {
        $userId = $this->requireAuth();
        $project = $this->projectModel->getByIdForUser((int) $projectId, $userId);

        if (!$project) {
            $this->notFound();
        }

        $this->view('decisions/create', ['project' => $project]);
    }

    public function store($projectId): void
    {
        $userId = $this->requireAuth();
        $project = $this->projectModel->getByIdForUser((int) $projectId, $userId);

        if (!$project) {
            $this->notFound();
        }

        $validator = Validator::make($_POST, [
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:5',
        ]);

        if ($validator->fails()) {
            Notification::setFlash('error', implode("\n", $validator->errors()));
            $this->redirect('/projects/' . (int) $projectId . '/decisions/create');
        }

        $data = $validator->validated();

        try {
            $decisionId = $this->workflowService->createDraft((int) $projectId, $userId, $data['title'], $data['description']);
        } catch (Throwable $e) {
            Notification::setFlash('error', 'Impossible de créer la décision.');
            $this->redirect('/projects/' . (int) $projectId . '/decisions/create');
        }

        Notification::setFlash('success', 'Décision créée en brouillon.');
        $this->redirect('/decisions/' . $decisionId);
    }

    public function show($id): void
    {
        $userId = $this->requireAuth();
        $decision = $this->decisionModel->getByIdForUser((int) $id, $userId);

        if (!$decision) {
            $this->notFound();
        }

        $logs = $this->decisionLogModel->getByDecisionIdForUser((int) $id, $userId);

        $this->view('decisions/show', [
            'decision' => $decision,
            'logs' => $logs,
            'decisionLabels' => DecisionWorkflowService::labels(),
            'availableActions' => $this->workflowService->getAvailableActions($decision['status']),
            'canEditContent' => $this->workflowService->canEditContent($decision['status']),
        ]);
    }

    public function edit($id): void
    {
        $userId = $this->requireAuth();
        $decision = $this->decisionModel->getByIdForUser((int) $id, $userId);

        if (!$decision) {
            $this->notFound();
        }

        if (!$this->workflowService->canEditContent($decision['status'])) {
            Notification::setFlash('error', 'Cette décision ne peut pas être modifiée dans son état actuel.');
            $this->redirect('/decisions/' . (int) $id);
        }

        $this->view('decisions/edit', ['decision' => $decision]);
    }

    public function update($id): void
    {
        $userId = $this->requireAuth();
        $decision = $this->decisionModel->getByIdForUser((int) $id, $userId);

        if (!$decision) {
            $this->notFound();
        }

        $validator = Validator::make($_POST, [
            'title' => 'required|min:3|max:255',
            'description' => 'required|min:5',
        ]);

        if ($validator->fails()) {
            Notification::setFlash('error', implode("\n", $validator->errors()));
            $this->redirect('/decisions/' . (int) $id . '/edit');
        }

        $data = $validator->validated();

        try {
            $this->workflowService->updateDraft($decision, $userId, $data['title'], $data['description']);
        } catch (DomainException $e) {
            Notification::setFlash('error', $e->getMessage());
            $this->redirect('/decisions/' . (int) $id);
        }

        Notification::setFlash('success', 'Décision mise à jour.');
        $this->redirect('/decisions/' . (int) $id);
    }

    public function transition($id): void
    {
        $userId = $this->requireAuth();
        $decision = $this->decisionModel->getByIdForUser((int) $id, $userId);

        if (!$decision) {
            $this->notFound();
        }

        $toStatus = trim($_POST['to_status'] ?? '');
        $comment = trim($_POST['response_comment'] ?? '');
        $actorName = Auth::user()['name'] ?? 'Utilisateur';

        try {
            $this->workflowService->transition($decision, $userId, $toStatus, $actorName, $comment);
        } catch (DomainException $e) {
            Notification::setFlash('error', $e->getMessage());
            $this->redirect('/decisions/' . (int) $id);
        } catch (Throwable $e) {
            Notification::setFlash('error', 'Impossible d’enregistrer cette transition.');
            $this->redirect('/decisions/' . (int) $id);
        }

        Notification::setFlash('success', 'Transition enregistrée avec succès.');
        $this->redirect('/decisions/' . (int) $id);
    }
}
