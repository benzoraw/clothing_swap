<?php
try {
    $bdd = new PDO(
        'mysql:host=localhost;dbname=clothing_swap;charset=utf8',
        'root',
        ''
    );
} catch (Exception $e) {
    die('Erreur : ' . $e->getMessage());
}
?>