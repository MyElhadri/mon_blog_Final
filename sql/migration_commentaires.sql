-- Migration : Création de la table commentaires
-- Date : 2025-12-12

CREATE TABLE IF NOT EXISTS commentaires (
    id INT AUTO_INCREMENT PRIMARY KEY,
    article_id INT NOT NULL,
    type ENUM('article', 'billet') NOT NULL DEFAULT 'article',
    auteur VARCHAR(100) NOT NULL,
    contenu TEXT NOT NULL,
    date_publication DATETIME NOT NULL DEFAULT CURRENT_TIMESTAMP,
    INDEX idx_article_type (article_id, type)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- Insertion de commentaires d'exemple pour tester
INSERT INTO commentaires (article_id, type, auteur, contenu, date_publication) VALUES
(1, 'article', 'Amine', 'Super article ! Merci pour ce partage.', DATE_SUB(NOW(), INTERVAL 2 HOUR)),
(1, 'article', 'Sarah', 'Très inspirant, j\'ai hâte de lire la suite.', DATE_SUB(NOW(), INTERVAL 1 DAY)),
(1, 'billet', 'Mohammed', 'Excellent billet, très instructif !', DATE_SUB(NOW(), INTERVAL 3 HOUR)),
(1, 'billet', 'Fatima', 'Merci pour ces informations précieuses.', DATE_SUB(NOW(), INTERVAL 5 HOUR));
