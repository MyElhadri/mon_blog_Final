<?php
require_once "models/Blog_Model.php";
require_once "models/Commentaire_Model.php";

/**
 * Classe BlogController - Contrôleur des billets de blog
 * Responsabilité : Préparer les données et appeler les vues
 */
class BlogController
{
    // Propriété pour le modèle Blog
    private $blogModel;

    // Propriété pour le modèle Commentaire
    private $commentaireModel;

    /**
     * Constructeur : initialise le modèle Blog
     */
    public function __construct()
    {
        $this->blogModel = new BlogModel();
        $this->commentaireModel = new CommentaireModel();
    }

    /**
     * Action : afficher la liste de tous les billets
     * Route : /blog
     */
    public function index()
    {
        // Récupérer tous les billets depuis le modèle
        $billets = $this->blogModel->getAll();

        // Passer les données à la vue
        require "views/vueBlog.php";
    }

    /**
     * Action : afficher le détail d'un billet spécifique
     * Route : /billetDetail?id=X
     */
    public function show()
    {
        // Vérifier que l'ID est présent dans l'URL
        if (!isset($_GET['id'])) {
            throw new Exception("ID billet manquant");
        }

        // Sécuriser l'ID (conversion en entier)
        $id = intval($_GET['id']);

        // Récupérer le billet depuis le modèle
        $billet = $this->blogModel->getById($id);

        // Vérifier que le billet existe
        if (!$billet) {
            throw new Exception("Billet introuvable");
        }

        // Récupérer les commentaires de ce billet
        $commentaires = $this->commentaireModel->getByArticle($id, 'billet');
        $nbCommentaires = count($commentaires);

        // Vérifier si un commentaire vient d'être ajouté
        $success = isset($_GET['success']) && $_GET['success'] == 1;

        // Passer les données à la vue
        require "views/vueBilletDetail.php";
    }
}
