<?php

class ProjectController extends Controller {

    private Project $projectModel;
    private Media $mediaModel;
    private Decision $decisionModel;

    public function __construct()
    {
        $this->projectModel = new Project();
        $this->mediaModel = new Media();
        $this->decisionModel = new Decision();
    }

    public function index() {
        $userId = $this->requireAuth();
        $projects = $this->projectModel->getAllByUserId($userId);

        $this->view('projects/index', ['projects' => $projects]);
    }

    public function show($id): void
    {
        $userId = $this->requireAuth();
        $project = $this->projectModel->getByIdForUser((int) $id, $userId);

        if (!$project) {
            $this->notFound();
        }

        $photos = $this->mediaModel->getByEntity('project', (int) $id, 'photo');
        $documents = $this->mediaModel->getByEntity('project', (int) $id, 'document');
        $decisions = $this->decisionModel->getByProjectIdForUser((int) $id, $userId);

        $this->view('projects/show', [
            'project' => $project,
            'photos' => $photos,
            'documents' => $documents,
            'decisions' => $decisions,
            'decisionLabels' => DecisionWorkflowService::labels(),
        ]);
    }

    public function create(): void
    {
        $this->requireAuth();
        $this->view('projects/create');
    }

    public function store(): void
    {
        $userId = $this->requireAuth();

        $validator = Validator::make($_POST, [
            'title' => 'required|max:255',
            'status' => 'required|in:En cours,Terminé,En attente',
            'description' => 'required',
            'progress' => 'required|integer|between:0,100'
        ]);

        if ($validator->fails()) {
            Notification::setFlash('error', implode("\n", $validator->errors()));
            $this->redirect('/projects/create');
        }

        $data = $validator->validated();
        $data['user_id'] = $userId;

        if (!$this->projectModel->create($data)) {
            Notification::setFlash('error', 'Une erreur est survenue lors de la création du projet.');
            $this->redirect('/projects/create');
        }

        Notification::setFlash('success', 'Projet créé avec succès.');
        $this->redirect('/projects');
    }

    public function edit($id): void
    {
        $userId = $this->requireAuth();
        $project = $this->projectModel->getByIdForUser((int) $id, $userId);

        if (!$project) {
            $this->notFound();
        }

        $this->view('projects/edit', ['project' => $project]);
    }

    public function update($id): void
    {
        $userId = $this->requireAuth();
        $project = $this->projectModel->getByIdForUser((int) $id, $userId);

        if (!$project) {
            $this->notFound();
        }

        $validator = Validator::make($_POST, [
            'title' => 'required|max:255',
            'status' => 'required|in:En cours,Terminé,En attente',
            'description' => 'required',
            'progress' => 'required|integer|between:0,100'
        ]);

        if ($validator->fails()) {
            Notification::setFlash('error', implode("\n", $validator->errors()));
            $this->redirect('/projects/' . (int) $id . '/edit');
        }

        $this->projectModel->update((int) $id, $validator->validated());

        Notification::setFlash('success', 'Projet mis à jour avec succès.');
        $this->redirect('/projects/' . (int) $id);
    }

    public function destroy($id): void
    {
        $userId = $this->requireAuth();
        $project = $this->projectModel->getByIdForUser((int) $id, $userId);

        if (!$project) {
            $this->notFound();
        }

        $this->projectModel->delete((int) $id);

        Notification::setFlash('success', 'Projet supprimé avec succès.');
        $this->redirect('/projects');
    }
}
