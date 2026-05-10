<?php


require_once 'config/database.php';
require_once 'models/User.php';

$user = new User($bdd);

// Récupérer l'action demandée
$action = isset($_GET['action']) ? $_GET['action'] : 'login';

switch($action) {

    // AFFICHER FORMULAIRE LOGIN
    case 'login':
        require_once 'views/auth/login.php';
        break;

    // TRAITER LOGIN
    case 'doLogin':
        $email    = $_POST['email'];
        $password = $_POST['password'];

        // Vérifier les identifiants
        $result = $user->login($email, $password);

        if($result) {
            // Démarrer la session
            
            $_SESSION['user_id']   = $result['user_id'];
            $_SESSION['user_name'] = $result['name'];
            $_SESSION['user_type'] = $result['user_type'];

            // Rediriger selon le type d'utilisateur
            if($result['user_type'] == 'ADMIN') {
                header('Location: index.php?page=admin&action=dashboard');
            } else {
                header('Location: index.php?page=items&action=index');
            }
        } else {
            // Erreur de connexion
            $error = 'Email ou mot de passe incorrect!';
            require_once 'views/auth/login.php';
        }
        break;

    // AFFICHER FORMULAIRE INSCRIPTION
    case 'register':
        require_once 'views/auth/register.php';
        break;

    // TRAITER INSCRIPTION
    case 'doRegister':
        $name      = $_POST['name'];
        $email     = $_POST['email'];
        $password  = $_POST['password'];
        $address   = $_POST['address'];

        // Vérifier si email existe déjà
        if($user->emailExists($email)) {
            $error = 'Cet email existe déjà!';
            require_once 'views/auth/register.php';
        } else {
            // Ajouter l'utilisateur
            $user->addUser($name, $email, $password, $address, 'REGISTERED');

            // Rediriger vers login
            $success = 'Compte créé avec succès! Connectez-vous.';
            require_once 'views/auth/login.php';
        }
        break;

    // DÉCONNEXION
    case 'logout':
        
        session_destroy();
        header('Location: index.php?page=auth&action=login');
        break;
}
?>