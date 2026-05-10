<?php
require_once 'config/database.php';
require_once 'models/ClothingItem.php';



$item = new ClothingItem($bdd);

// Récupérer l'action demandée
$action = isset($_GET['action']) ? $_GET['action'] : 'index';

switch($action) {

    // AFFICHER TOUS LES ARTICLES
    case 'index':
        $items = $item->getAllItems();
        require_once 'views/items/index.php';
        break;

    // AFFICHER UN ARTICLE
    case 'show':
        $id          = $_GET['id'];
        $single_item = $item->getItemById($id);
        require_once 'views/items/show.php';
        break;

    // RECHERCHER DES ARTICLES
    case 'search':
        $keyword = isset($_GET['keyword']) ? $_GET['keyword'] : '';
        $items   = $item->searchItems($keyword);
        require_once 'views/items/index.php';
        break;

    // FILTRER PAR CATEGORIE
    case 'category':
        $category_id = $_GET['category_id'];
        $items       = $item->getItemsByCategory($category_id);
        require_once 'views/items/index.php';
        break;

    // AFFICHER FORMULAIRE AJOUT
    case 'add':
        if(!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=auth&action=login');
            break;
        }
        require_once 'views/items/add.php';
        break;

    // TRAITER AJOUT
    case 'doAdd':
        if(!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=auth&action=login');
            break;
        }
        $item->addItem(
            $_SESSION['user_id'],
            $_POST['category_id'],
            $_POST['title'],
            $_POST['description'],
            $_POST['price'],
            $_POST['item_size'],
            $_POST['item_condition']
        );
        header('Location: index.php?page=items&action=index');
        break;

    // AFFICHER FORMULAIRE MODIFICATION
    case 'edit':
        if(!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=auth&action=login');
            break;
        }
        $id          = $_GET['id'];
        $single_item = $item->getItemById($id);
        require_once 'views/items/edit.php';
        break;

    // TRAITER MODIFICATION
    case 'doEdit':
        if(!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=auth&action=login');
            break;
        }
        $item->updateItem(
            $_POST['item_id'],
            $_POST['title'],
            $_POST['description'],
            $_POST['price'],
            $_POST['item_size'],
            $_POST['item_condition']
        );
        header('Location: index.php?page=items&action=index');
        break;

    // SUPPRIMER UN ARTICLE
    case 'delete':
        if(!isset($_SESSION['user_id'])) {
            header('Location: index.php?page=auth&action=login');
            break;
        }
        $id = $_GET['id'];
        $item->deleteItem($id);
        header('Location: index.php?page=items&action=index');
        break;
    // STATISTIQUES

    case 'stats':
        if(!isset($_SESSION['user_id']) || 
           $_SESSION['user_type'] != 'ADMIN') {
            header('Location: index.php?page=auth&action=login');
            break;
        }
        $stats = $item->getStatsByCategory();
        require_once 'views/items/stats.php';
        break;
}
?>