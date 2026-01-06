<?php
require_once "Database.php";

/**
 * Classe CommentaireModel - Gestion des commentaires
 * Responsabilité : Interaction avec la table "commentaires" de la base de données
 */
class CommentaireModel
{
    // Propriété pour stocker la connexion PDO
    private $pdo;

    /**
     * Constructeur : initialise la connexion à la base de données
     */
    public function __construct()
    {
        $db = Database::getInstance();
        $this->pdo = $db->getPdo();
    }

    /**
     * Récupère tous les commentaires d'un article/billet spécifique
     * @param int $articleId L'identifiant de l'article ou du billet
     * @param string $type Type : 'article' ou 'billet'
     * @return array Tableau des commentaires triés par date décroissante
     */
    public function getByArticle($articleId, $type = 'article')
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM commentaires 
             WHERE article_id = ? AND type = ? 
             ORDER BY date_publication DESC"
        );
        $stmt->execute([$articleId, $type]);
        return $stmt->fetchAll();
    }

    /**
     * Compte le nombre de commentaires pour un article/billet
     * @param int $articleId L'identifiant de l'article ou du billet
     * @param string $type Type : 'article' ou 'billet'
     * @return int Nombre de commentaires
     */
    public function count($articleId, $type = 'article')
    {
        $stmt = $this->pdo->prepare(
            "SELECT COUNT(*) as total FROM commentaires 
             WHERE article_id = ? AND type = ?"
        );
        $stmt->execute([$articleId, $type]);
        $result = $stmt->fetch();
        return (int) $result['total'];
    }

    /**
     * Ajoute un nouveau commentaire
     * @param int $articleId L'identifiant de l'article ou du billet
     * @param string $type Type : 'article' ou 'billet'
     * @param string $auteur Nom de l'auteur du commentaire
     * @param string $contenu Contenu du commentaire
     * @return bool TRUE si succès, FALSE sinon
     */
    public function add($articleId, $type, $auteur, $contenu)
    {
        $stmt = $this->pdo->prepare(
            "INSERT INTO commentaires (article_id, type, auteur, contenu, date_publication) 
             VALUES (?, ?, ?, ?, NOW())"
        );
        return $stmt->execute([$articleId, $type, $auteur, $contenu]);
    }

    /**
     * Récupère les N derniers commentaires (tous types confondus)
     * @param int $limit Nombre de commentaires à récupérer
     * @return array Tableau des derniers commentaires
     */
    public function getRecent($limit = 5)
    {
        $stmt = $this->pdo->prepare(
            "SELECT * FROM commentaires 
             ORDER BY date_publication DESC 
             LIMIT ?"
        );
        $stmt->execute([$limit]);
        return $stmt->fetchAll();
    }
}
