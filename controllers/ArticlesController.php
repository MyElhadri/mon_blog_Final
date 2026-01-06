<?php
require_once "models/Article_Model.php";
require_once "models/Commentaire_Model.php";

/**
 * Classe ArticlesController - Contrôleur des articles
 * Responsabilité : Préparer les données et appeler les vues
 */
class ArticlesController
{
    // Propriété pour le modèle Article
    private $articleModel;

    // Propriété pour le modèle Commentaire
    private $commentaireModel;

    /**
     * Constructeur : initialise le modèle Article
     */
    public function __construct()
    {
        $this->articleModel = new ArticleModel();
        $this->commentaireModel = new CommentaireModel();
    }

    /**
     * Action : afficher la liste de tous les articles
     * Route : /articles ou /blog
     */
    public function index()
    {
        // Récupérer tous les articles depuis le modèle
        $articles = $this->articleModel->getAll();

        // Passer les données à la vue
        require "views/vueArticle.php";
    }

    /**
     * Action : afficher le détail d'un article spécifique
     * Route : /article?id=X
     */
    public function show()
    {
        // Vérifier que l'ID est présent dans l'URL
        if (!isset($_GET['id'])) {
            throw new Exception("ID article manquant");
        }

        // Sécuriser l'ID (conversion en entier)
        $id = intval($_GET['id']);

        // Récupérer l'article depuis le modèle
        $article = $this->articleModel->getById($id);

        // Vérifier que l'article existe
        if (!$article) {
            throw new Exception("Article introuvable");
        }

        // Récupérer les commentaires de cet article
        $commentaires = $this->commentaireModel->getByArticle($id, 'article');
        $nbCommentaires = count($commentaires);

        // Vérifier si un commentaire vient d'être ajouté
        $success = isset($_GET['success']) && $_GET['success'] == 1;

        // Passer les données à la vue
        require "views/vueArticleDetail.php";
    }
}

