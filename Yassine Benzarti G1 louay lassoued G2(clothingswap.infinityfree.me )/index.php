<?php
// Reçoit toutes les requêtes et les redirige vers le bon contrôleur

// Démarrer la session
session_start();

// Récupérer la page demandée
$page = isset($_GET['page']) ? $_GET['page'] : 'items';

// Router vers le bon contrôleur
switch($page) {

    // AUTHENTIFICATION
    case 'auth':
        require_once 'controllers/AuthController.php';
        break;

    // ARTICLES
    case 'items':
        require_once 'controllers/ItemController.php';
        break;

    // ADMIN
    case 'admin':
        // Vérifier que l'utilisateur est admin
        if(!isset($_SESSION['user_id']) || 
           $_SESSION['user_type'] != 'ADMIN') {
            header('Location: index.php?page=auth&action=login');
            exit();
        }
        require_once 'controllers/AdminController.php';
        break;

    // PAGE PAR DEFAUT
    default:
        require_once 'controllers/ItemController.php';
        break;
}
?>