<?php


class ClothingItem {
    private $bdd;

    public function __construct($bdd) {
        $this->bdd = $bdd;
    }

    // Récupérer tous les articles avec nom vendeur et catégorie
    public function getAllItems() {
        $req = $this->bdd->query('
            SELECT ci.*, u.name AS seller_name, c.name AS category_name
            FROM clothing_item ci
            JOIN users u ON ci.user_id = u.user_id
            JOIN category c ON ci.category_id = c.category_id
            ORDER BY ci.created_at DESC
        ');
        return $req->fetchAll();
    }

    // Récupérer un article par son ID
    public function getItemById($id) {
        $req = $this->bdd->prepare('
            SELECT ci.*, u.name AS seller_name, c.name AS category_name
            FROM clothing_item ci
            JOIN users u ON ci.user_id = u.user_id
            JOIN category c ON ci.category_id = c.category_id
            WHERE ci.item_id = :id
        ');
        $req->execute([':id' => $id]);
        return $req->fetch();
    }

    // Rechercher articles par titre ou catégorie
    public function searchItems($keyword) {
        $req = $this->bdd->prepare('
            SELECT ci.*, u.name AS seller_name, c.name AS category_name
            FROM clothing_item ci
            JOIN users u ON ci.user_id = u.user_id
            JOIN category c ON ci.category_id = c.category_id
            WHERE ci.title LIKE :keyword
            OR c.name LIKE :keyword
            ORDER BY ci.price ASC
        ');
        $req->execute([':keyword' => '%' . $keyword . '%']);
        return $req->fetchAll();
    }

    // Récupérer articles par catégorie
    public function getItemsByCategory($category_id) {
        $req = $this->bdd->prepare('
            SELECT ci.*, u.name AS seller_name, c.name AS category_name
            FROM clothing_item ci
            JOIN users u ON ci.user_id = u.user_id
            JOIN category c ON ci.category_id = c.category_id
            WHERE ci.category_id = :category_id
            AND ci.status = "AVAILABLE"
        ');
        $req->execute([':category_id' => $category_id]);
        return $req->fetchAll();
    }

    // Récupérer articles d'un vendeur
    public function getItemsBySeller($user_id) {
        $req = $this->bdd->prepare('
            SELECT ci.*, c.name AS category_name
            FROM clothing_item ci
            JOIN category c ON ci.category_id = c.category_id
            WHERE ci.user_id = :user_id
            ORDER BY ci.created_at DESC
        ');
        $req->execute([':user_id' => $user_id]);
        return $req->fetchAll();
    }

    // Ajouter un article
    public function addItem($user_id, $category_id, $title, 
                            $description, $price, $item_size, $item_condition) {
        $req = $this->bdd->prepare('
            INSERT INTO clothing_item
            (user_id, category_id, title, description, 
             price, item_size, item_condition, status)
            VALUES
            (:user_id, :category_id, :title, :description,
             :price, :item_size, :item_condition, "AVAILABLE")
        ');
        $req->execute([
            ':user_id'        => $user_id,
            ':category_id'    => $category_id,
            ':title'          => $title,
            ':description'    => $description,
            ':price'          => $price,
            ':item_size'      => $item_size,
            ':item_condition' => $item_condition
        ]);
    }

    // Modifier un article
    public function updateItem($id, $title, $description, 
                                $price, $item_size, $item_condition) {
        $req = $this->bdd->prepare('
            UPDATE clothing_item
            SET title          = :title,
                description    = :description,
                price          = :price,
                item_size      = :item_size,
                item_condition = :item_condition
            WHERE item_id = :id
        ');
        $req->execute([
            ':title'          => $title,
            ':description'    => $description,
            ':price'          => $price,
            ':item_size'      => $item_size,
            ':item_condition' => $item_condition,
            ':id'             => $id
        ]);
    }

    // Supprimer un article
    public function deleteItem($id) {
        $req = $this->bdd->prepare('
            DELETE FROM clothing_item
            WHERE item_id = :id
        ');
        $req->execute([':id' => $id]);
    }

    // Statistiques par catégorie
    public function getStatsByCategory() {
        $req = $this->bdd->query('
            SELECT c.name AS category_name,
                   COUNT(ci.item_id) AS total_items,
                   AVG(ci.price) AS avg_price
            FROM category c
            LEFT JOIN clothing_item ci ON c.category_id = ci.category_id
            GROUP BY c.name
            ORDER BY total_items DESC
        ');
        return $req->fetchAll();
    }
}
?>