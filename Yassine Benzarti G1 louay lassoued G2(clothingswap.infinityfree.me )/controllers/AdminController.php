<?php


require_once 'config/database.php';
require_once 'models/User.php';
require_once 'models/ClothingItem.php';



// Vérifier que l'utilisateur est admin
if(!isset($_SESSION['user_id']) || $_SESSION['user_type'] != 'ADMIN') {
    header('Location: index.php?page=auth&action=login');
    exit();
}

$userModel = new User($bdd);
$itemModel = new ClothingItem($bdd);

$action = isset($_GET['action']) ? $_GET['action'] : 'dashboard';

switch($action) {
    
    case 'dashboard':
        
        $total_users = $bdd->query('
            SELECT COUNT(*) as total FROM users
        ')->fetch()['total'];

        $total_items = $bdd->query('
            SELECT COUNT(*) as total FROM clothing_item
        ')->fetch()['total'];

        $total_orders = $bdd->query('
            SELECT COUNT(*) as total FROM orders
        ')->fetch()['total'];

        $total_disputes = $bdd->query('
            SELECT COUNT(*) as total FROM dispute
            WHERE status = "OPEN"
        ')->fetch()['total'];

        // Top sellers
        $top_sellers = $bdd->query('
            SELECT u.name, COUNT(ci.item_id) AS total_items
            FROM users u
            JOIN clothing_item ci ON u.user_id = ci.user_id
            GROUP BY u.name
            ORDER BY total_items DESC
            LIMIT 5
        ')->fetchAll();

        // Recent orders
        $recent_orders = $bdd->query('
            SELECT o.*, u.name AS buyer_name
            FROM orders o
            JOIN users u ON o.buyer_id = u.user_id
            ORDER BY o.created_at DESC
            LIMIT 5
        ')->fetchAll();

        require_once 'views/admin/dashboard.php';
        break;

    // GERER UTILISATEURS
    case 'users':
        $users = $userModel->getAllUsers();
        require_once 'views/admin/users.php';
        break;

    // SUPPRIMER UTILISATEUR
    case 'deleteUser':
        $id = $_GET['id'];
        $userModel->deleteUser($id);
        header('Location: index.php?page=admin&action=users');
        break;


    case 'stats':
        $stats_categories = $itemModel->getStatsByCategory();

        $stats_orders = $bdd->query('
            SELECT status, COUNT(*) AS total
            FROM orders
            GROUP BY status
        ')->fetchAll();

        $stats_users = $bdd->query('
            SELECT user_type, COUNT(*) AS total
            FROM users
            GROUP BY user_type
        ')->fetchAll();

        require_once 'views/admin/stats.php';
        break;
}
?>