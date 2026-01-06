<?php
require_once "Database.php";

/**
 * Classe ArticleModel - Gestion des articles
 * Responsabilité : Interaction avec la table "articles" de la base de données
 */
class ArticleModel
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
     * Récupère tous les articles, triés par date de publication décroissante
     * @return array Tableau associatif contenant tous les articles
     */
    public function getAll()
    {
        $stmt = $this->pdo->query("SELECT * FROM articles ORDER BY date_publication DESC");
        return $stmt->fetchAll();
    }

    /**
     * Récupère un article spécifique par son ID
     * @param int $id L'identifiant de l'article
     * @return array|false Tableau associatif de l'article ou false si non trouvé
     */
    public function getById($id)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM articles WHERE id = ?");
        $stmt->execute([$id]);
        return $stmt->fetch();
    }

    /**
     * Compte le nombre total d'articles
     * @return int Nombre total d'articles
     */
    public function count()
    {
        $stmt = $this->pdo->query("SELECT COUNT(*) as total FROM articles");
        $result = $stmt->fetch();
        return (int) $result['total'];
    }

    /**
     * Récupère les articles par catégorie
     * @param string $categorie Nom de la catégorie
     * @return array Tableau des articles de cette catégorie
     */
    public function getByCategory($categorie)
    {
        $stmt = $this->pdo->prepare("SELECT * FROM articles WHERE categorie = ? ORDER BY date_publication DESC");
        $stmt->execute([$categorie]);
        return $stmt->fetchAll();
    }
}
