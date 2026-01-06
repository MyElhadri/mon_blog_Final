<?php

/**
 * Front Controller - Point d'entrée unique de l'application
 * Responsabilité : Router les requêtes vers les bons contrôleurs
 */

try {
    // Récupération de l'action depuis l'URL (par défaut : 'accueil')
    $action = $_GET['action'] ?? 'accueil';

    // Routage : associer chaque action à un contrôleur et une méthode
    switch ($action) {
        case 'accueil':
            // Page d'accueil (vue statique)
            require "views/vueAccueil.php";
            break;

        case 'blog':
            // Liste des billets de blog
            require_once "controllers/Blog_Controller.php";
            $controller = new BlogController();
            $controller->index();
            break;

        case 'billetDetail':
            // Détail d'un billet de blog
            require_once "controllers/Blog_Controller.php";
            $controller = new BlogController();
            $controller->show();
            break;

        case 'article':
            // Liste des articles
            require_once "controllers/ArticlesController.php";
            $controller = new ArticlesController();
            $controller->index();
            break;

        case 'articleDetail':
            // Détail d'un article spécifique
            require_once "controllers/ArticlesController.php";
            $controller = new ArticlesController();
            $controller->show();
            break;

        case 'auteur':
            // Page auteur (vue statique)
            require "views/vueAuteur.php";
            break;

        case 'about':
            // Page à propos (vue statique)
            require "views/vueAbout.php";
            break;

        case 'team':
            // Page équipe (vue statique)
            require "views/vueTeam.php";
            break;

        case 'contact':
            // Page contact (vue statique)
            require "views/vueContact.php";
            break;

        case 'addComment':
            // Ajouter un commentaire
            require_once "controllers/CommentaireController.php";
            $controller = new CommentaireController();
            $controller->store();
            break;

        default:
            // Action inconnue → erreur 404
            throw new Exception('Page introuvable');
    }

} catch (Exception $e) {
    // Gestion globale des erreurs
    $messageErreur = $e->getMessage();
    require "views/vueError.php";
}



