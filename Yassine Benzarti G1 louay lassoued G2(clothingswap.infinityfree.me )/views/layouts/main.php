<?php
// Template principal - header et footer
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Clothing Swap & Resale Platform</title>
    <!-- Bootstrap CSS -->
    <link rel="stylesheet" 
          href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="public/css/style.css">
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="index.php">
            ClothingSwap
            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" fill="currentColor" class="bi bi-box-seam-fill" viewBox="0 0 16 16">
  <path fill-rule="evenodd" d="M15.528 2.973a.75.75 0 0 1 .472.696v8.662a.75.75 0 0 1-.472.696l-7.25 2.9a.75.75 0 0 1-.557 0l-7.25-2.9A.75.75 0 0 1 0 12.331V3.669a.75.75 0 0 1 .471-.696L7.443.184l.01-.003.268-.108a.75.75 0 0 1 .558 0l.269.108.01.003zM10.404 2 4.25 4.461 1.846 3.5 1 3.839v.4l6.5 2.6v7.922l.5.2.5-.2V6.84l6.5-2.6v-.4l-.846-.339L8 5.961 5.596 5l6.154-2.461z"/>
</svg>
        </a>
        <div class="navbar-nav ms-auto">
            <!-- Public links -->
            <a class="nav-link" 
               href="index.php?page=items&action=index">
               Browse Items
            </a>

            <?php if(isset($_SESSION['user_id'])): ?>
                <!-- Logged in links -->
                <a class="nav-link" 
                   href="index.php?page=items&action=add">
                   Add Item
                </a>

                <?php if($_SESSION['user_type'] == 'ADMIN'): ?>
                    <!-- Admin links -->
                    <a class="nav-link" 
                       href="index.php?page=admin&action=dashboard">
                       Admin
                    </a>
                <?php endif; ?>

                <a class="nav-link" 
                   href="index.php?page=auth&action=logout">
                   Logout (<?= $_SESSION['user_name'] ?>)
                </a>
            <?php else: ?>
                <!-- Guest links -->
                <a class="nav-link" 
                   href="index.php?page=auth&action=login">
                   Login
                </a>
                <a class="nav-link" 
                   href="index.php?page=auth&action=register">
                   Register
                </a>
            <?php endif; ?>
        </div>
    </div>
</nav>

<!-- MAIN CONTENT -->
<div class="container mt-4">
    <?php if(isset($error)): ?>
        <div class="alert alert-danger">
            <?= $error ?>
        </div>
    <?php endif; ?>

    <?php if(isset($success)): ?>
        <div class="alert alert-success">
            <?= $success ?>
        </div>
    <?php endif; ?>

    