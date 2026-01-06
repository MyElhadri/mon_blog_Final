<?php
require_once "models/Commentaire_Model.php";

/**
 * Classe CommentaireController - Contrôleur des commentaires
 * Responsabilité : Traiter l'ajout de commentaires
 */
class CommentaireController
{
    // Propriété pour le modèle Commentaire
    private $commentaireModel;

    /**
     * Constructeur : initialise le modèle Commentaire
     */
    public function __construct()
    {
        $this->commentaireModel = new CommentaireModel();
    }

    /**
     * Action : enregistrer un nouveau commentaire
     * Route : POST /addComment
     */
    public function store()
    {
        // Vérifier que c'est une requête POST
        if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
            throw new Exception("Méthode non autorisée");
        }

        // Récupérer et valider les données du formulaire
        $articleId = isset($_POST['article_id']) ? intval($_POST['article_id']) : 0;
        $type = isset($_POST['type']) ? $_POST['type'] : 'article';
        $auteur = isset($_POST['auteur']) ? trim($_POST['auteur']) : '';
        $contenu = isset($_POST['contenu']) ? trim($_POST['contenu']) : '';

        // Validation
        if ($articleId <= 0) {
            throw new Exception("ID article invalide");
        }

        if (empty($auteur)) {
            throw new Exception("Le nom est obligatoire");
        }

        if (empty($contenu)) {
            throw new Exception("Le commentaire ne peut pas être vide");
        }

        if (!in_array($type, ['article', 'billet'])) {
            throw new Exception("Type invalide");
        }

        // Sécurité : limiter la longueur
        if (strlen($auteur) > 100) {
            throw new Exception("Le nom est trop long (max 100 caractères)");
        }

        if (strlen($contenu) > 1000) {
            throw new Exception("Le commentaire est trop long (max 1000 caractères)");
        }

        // Enregistrer le commentaire
        $success = $this->commentaireModel->add(
            $articleId,
            $type,
            htmlspecialchars($auteur, ENT_QUOTES, 'UTF-8'),
            htmlspecialchars($contenu, ENT_QUOTES, 'UTF-8')
        );

        if ($success) {
            // Rediriger vers la page de l'article avec un message de succès
            $action = ($type === 'billet') ? 'billetDetail' : 'articleDetail';
            header("Location: index.php?action=$action&id=$articleId&success=1");
            exit();
        } else {
            throw new Exception("Erreur lors de l'enregistrement du commentaire");
        }
    }
}
