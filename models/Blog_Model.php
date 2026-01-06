<?php
require_once "Database.php";

/**
 * Classe BlogModel - Gestion des billets de blog
 * Responsabilité : Interaction avec la table "t_billet" de la base de données
 */
class BlogModel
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
     * Récupère tous les billets, triés par date de publication décroissante
     * @return array Tableau associatif contenant tous les billets
     */
    public function getAll()
    {
        $stmt = $this->pdo->query(
            'SELECT BIL_ID AS id, BIL_DATE AS date,
            BIL_TITRE AS titre, BIL_CONTENU AS contenu
            FROM t_billet
            ORDER BY BIL_ID DESC'
        );

        return $stmt->fetchAll();
    }

    /**
     * Récupère un billet spécifique par son ID
     * @param int $id L'identifiant du billet
     * @return array|false Tableau associatif du billet ou false si non trouvé
     */
    public function getById($id)
    {
        $stmt = $this->pdo->prepare(
            'SELECT BIL_ID AS id, BIL_DATE AS date,
            BIL_TITRE AS titre, BIL_CONTENU AS contenu
            FROM t_billet
            WHERE BIL_ID = ?'
        );
        $stmt->execute([$id]);
        return $stmt->fetch();
    }
}