CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(120) NOT NULL,
    email VARCHAR(190) NOT NULL UNIQUE,
    password VARCHAR(255) NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

INSERT INTO users (name, email, password) VALUES
('Demo User', 'demo@travo.test', '$2y$12$fK6FkVg9h36hkAZ1q33wg.t4HjH0ZyNR33Qwtdv.GcXABAqARIWDW'); -- Password: password123

CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    status VARCHAR(100) NOT NULL,
    description TEXT NOT NULL,
    progress INT NOT NULL DEFAULT 0,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_projects_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
);

INSERT INTO projects (user_id, title, status, description, progress) VALUES
(1, 'Rénovation cuisine', 'En cours', 'Remplacement du carrelage, reprise de la peinture et installation d’un nouvel îlot central.', 65),
(1, 'Réfection salle de bain', 'En attente', 'Travaux suspendus en attente de validation du choix de faïence par le propriétaire.', 35),
(1, 'Travaux électricité', 'Terminé', 'Mise aux normes du tableau électrique et remplacement de plusieurs prises murales.', 100),
(1, 'Aménagement des combles', 'En cours', 'Isolation, pose de cloisons et création d’un espace bureau sous toiture.', 50),
(1, 'Rénovation façade', 'En attente', 'Nettoyage, reprise des fissures et application d’un nouvel enduit extérieur.', 20),
(1, 'Pose de parquet salon', 'Terminé', 'Dépose de l’ancien revêtement et installation d’un parquet stratifié dans le séjour.', 100),
(1, 'Création terrasse extérieure', 'En cours', 'Préparation du sol, coulage de dalle et pose de carrelage extérieur.', 70),
(1, 'Remplacement des fenêtres', 'En attente', 'Commande des nouvelles menuiseries et planification de l’intervention.', 15),
(1, 'Réfection toiture', 'En cours', 'Remplacement de tuiles abîmées et amélioration de l’étanchéité générale.', 55),
(1, 'Peinture intérieure complète', 'Terminé', 'Préparation des murs, sous-couche et peinture des pièces principales.', 100);

CREATE TABLE project_updates (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    content TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_project_updates_project
        FOREIGN KEY (project_id) REFERENCES projects(id)
        ON DELETE CASCADE
);

INSERT INTO project_updates (project_id, title, content) VALUES
(2, 'Début du chantier', 'Installation de la zone de travail et protection des surfaces.'),
(2, 'Livraison des matériaux', 'Les premiers matériaux ont été réceptionnés ce matin.'),
(2, 'Travaux suspendus', 'Le chantier est en attente de validation du choix de faïence.'),
(3, 'Fin de l’intervention', 'Les travaux électriques sont terminés et validés.');

CREATE TABLE media (
    id INT AUTO_INCREMENT PRIMARY KEY,
    entity_type VARCHAR(100) NOT NULL,
    entity_id INT NOT NULL,
    category VARCHAR(50) NOT NULL,
    original_name VARCHAR(255) NOT NULL,
    stored_name VARCHAR(255) NOT NULL,
    mime_type VARCHAR(150) NOT NULL,
    extension VARCHAR(20) NOT NULL,
    file_size INT NOT NULL,
    uploaded_by INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE decisions (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    user_id INT NOT NULL,
    title VARCHAR(255) NOT NULL,
    description TEXT NOT NULL,
    status ENUM('draft', 'pending', 'approved', 'rejected', 'cancelled') NOT NULL DEFAULT 'draft',
    response_comment TEXT NULL,
    validated_at TIMESTAMP NULL DEFAULT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    updated_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
    CONSTRAINT fk_decisions_project
        FOREIGN KEY (project_id) REFERENCES projects(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_decisions_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
);

CREATE TABLE decision_logs (
    id INT AUTO_INCREMENT PRIMARY KEY,
    decision_id INT NOT NULL,
    user_id INT NOT NULL,
    from_status VARCHAR(50) NOT NULL,
    to_status VARCHAR(50) NOT NULL,
    message TEXT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    CONSTRAINT fk_decision_logs_decision
        FOREIGN KEY (decision_id) REFERENCES decisions(id)
        ON DELETE CASCADE,
    CONSTRAINT fk_decision_logs_user
        FOREIGN KEY (user_id) REFERENCES users(id)
        ON DELETE CASCADE
);

INSERT INTO decisions (project_id, user_id, title, description, status, response_comment, validated_at) VALUES
(2, 1, 'Validation du choix de faïence', 'Le client doit choisir entre la faïence beige et la faïence bleu nuit avant reprise du chantier.', 'pending', NULL, NULL),
(1, 1, 'Arbitrage budget îlot central', 'Un budget complémentaire est nécessaire pour remplacer le plan de travail initial par du quartz.', 'approved', 'Budget complémentaire validé après arbitrage.', NOW()),
(4, 1, 'Changement d’emplacement des prises', 'Le plan électrique des combles doit être revu après repositionnement du bureau.', 'rejected', 'Le plan doit être retravaillé avant nouvelle soumission.', NOW());

INSERT INTO decision_logs (decision_id, user_id, from_status, to_status, message) VALUES
(1, 1, 'created', 'draft', 'Décision créée en brouillon.'),
(1, 1, 'draft', 'pending', 'Décision envoyée en validation.'),
(2, 1, 'created', 'draft', 'Décision créée en brouillon.'),
(2, 1, 'draft', 'pending', 'Décision envoyée en validation.'),
(2, 1, 'pending', 'approved', 'Décision approuvée par Demo User. Commentaire : Budget complémentaire validé après arbitrage.'),
(3, 1, 'created', 'draft', 'Décision créée en brouillon.'),
(3, 1, 'draft', 'pending', 'Décision envoyée en validation.'),
(3, 1, 'pending', 'rejected', 'Décision rejetée par Demo User. Commentaire : Le plan doit être retravaillé avant nouvelle soumission.');
