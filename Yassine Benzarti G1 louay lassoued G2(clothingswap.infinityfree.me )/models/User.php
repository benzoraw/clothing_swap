<?php
class User {
    private $bdd;

    public function __construct($bdd) {
        $this->bdd = $bdd;
    }

    // Récupérer tous les utilisateurs
    public function getAllUsers() {
        $req = $this->bdd->query('
            SELECT * FROM users
            ORDER BY created_at DESC
        ');
        return $req->fetchAll();
    }

    // Récupérer un utilisateur par son ID
    public function getUserById($id) {
        $req = $this->bdd->prepare('
            SELECT * FROM users
            WHERE user_id = :id
        ');
        $req->execute([':id' => $id]);
        return $req->fetch();
    }

    // Récupérer un utilisateur par son email
    public function getUserByEmail($email) {
        $req = $this->bdd->prepare('
            SELECT * FROM users
            WHERE email = :email
        ');
        $req->execute([':email' => $email]);
        return $req->fetch();
    }

    // Ajouter un nouvel utilisateur
    public function addUser($name, $email, $password, $address, $user_type) {
        $req = $this->bdd->prepare('
            INSERT INTO users
            (name, email, password, address, user_type)
            VALUES
            (:name, :email, :password, :address, :user_type)
        ');
        $req->execute([
            ':name'      => $name,
            ':email'     => $email,
            ':password'  => md5($password),
            ':address'   => $address,
            ':user_type' => $user_type
        ]);
    }

    // Modifier un utilisateur
    public function updateUser($id, $name, $email, $address) {
        $req = $this->bdd->prepare('
            UPDATE users
            SET name    = :name,
                email   = :email,
                address = :address
            WHERE user_id = :id
        ');
        $req->execute([
            ':name'    => $name,
            ':email'   => $email,
            ':address' => $address,
            ':id'      => $id
        ]);
    }

    // Supprimer un utilisateur
    public function deleteUser($id) {
        $req = $this->bdd->prepare('
            DELETE FROM users
            WHERE user_id = :id
        ');
        $req->execute([':id' => $id]);
    }

    // Connexion utilisateur
    public function login($email, $password) {
        $req = $this->bdd->prepare('
            SELECT * FROM users
            WHERE email    = :email
            AND   password = :password
        ');
        $req->execute([
            ':email'    => $email,
            ':password' => md5($password)
        ]);
        return $req->fetch();
    }

    // Vérifier si email existe déjà
    public function emailExists($email) {
        $req = $this->bdd->prepare('
            SELECT COUNT(*) as nbr FROM users
            WHERE email = :email
        ');
        $req->execute([':email' => $email]);
        $result = $req->fetch();
        return $result['nbr'] > 0;
    }
}
?>