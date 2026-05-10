<?php
// Interface d'affichage de tous les articles
require_once 'views/layouts/main.php';
?>

<div class="row">
    <!-- Title -->
    <div class="col-12 mb-3">
        <h2>Browse Items</h2>
    </div>

    <!-- Search bar -->
    <div class="col-12 mb-4">
        <form action="index.php" method="GET" class="d-flex">
            <input type="hidden" name="page" value="items">
            <input type="hidden" name="action" value="search">
            <input type="text" 
                   name="keyword" 
                   class="form-control me-2" 
                   placeholder="Search items...">
            <button type="submit" 
                    class="btn btn-dark">
                Search
            </button>
        </form>
    </div>

    <!-- Items list -->
    <?php if(empty($items)): ?>
        <div class="col-12">
            <div class="alert alert-info">
                No items found.
            </div>
        </div>
    <?php else: ?>
        <?php foreach($items as $i): ?>
            <div class="col-md-4 mb-4">
                <div class="card shadow h-100">
                    <div class="card-body">
                        <!-- Title -->
                        <h5 class="card-title">
                            <?= $i['title'] ?>
                        </h5>
                        <!-- Category badge -->
                        <span class="badge bg-secondary mb-2">
                            <?= $i['category_name'] ?>
                        </span>
                        <!-- Details -->
                        <p class="card-text">
                            <strong>Price:</strong> 
                            <?= $i['price'] ?> TND<br>
                            <strong>Size:</strong> 
                            <?= $i['item_size'] ?><br>
                            <strong>Condition:</strong> 
                            <?= $i['item_condition'] ?><br>
                            <strong>Seller:</strong> 
                            <?= $i['seller_name'] ?>
                        </p>
                        <!-- Status badge -->
                        <span class="badge 
                            <?= $i['status'] == 'AVAILABLE' 
                                ? 'bg-success' 
                                : 'bg-danger' ?>">
                            <?= $i['status'] ?>
                        </span>
                    </div>
                    <div class="card-footer d-flex justify-content-between">
                        <!-- View button -->
                        <a href="index.php?page=items&action=show&id=<?= $i['item_id'] ?>" 
                           class="btn btn-sm btn-dark">
                            View
                        </a>
                        <!-- Edit/Delete for logged in users -->
                        <?php if(isset($_SESSION['user_id']) && 
                                 ($_SESSION['user_id'] == $i['user_id'] || 
                                  $_SESSION['user_type'] == 'ADMIN')): ?>
                            <a href="index.php?page=items&action=edit&id=<?= $i['item_id'] ?>" 
                               class="btn btn-sm btn-warning">
                                Edit
                            </a>
                            <a href="index.php?page=items&action=delete&id=<?= $i['item_id'] ?>" 
                               class="btn btn-sm btn-danger"
                               onclick="return confirm('Delete this item?')">
                                Delete
                            </a>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
</div>

<?php require_once 'views/layouts/footer.php'; ?>