<?php
// Interface d'affichage d'un seul article
require_once 'views/layouts/main.php';
?>

<div class="row justify-content-center">
    <div class="col-md-8">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4><?= $single_item['title'] ?></h4>
            </div>
            <div class="card-body">
                <table class="table">
                    <tr>
                        <th>Category</th>
                        <td><?= $single_item['category_name'] ?></td>
                    </tr>
                    <tr>
                        <th>Price</th>
                        <td><?= $single_item['price'] ?> TND</td>
                    </tr>
                    <tr>
                        <th>Size</th>
                        <td><?= $single_item['item_size'] ?></td>
                    </tr>
                    <tr>
                        <th>Condition</th>
                        <td><?= $single_item['item_condition'] ?></td>
                    </tr>
                    <tr>
                        <th>Status</th>
                        <td>
                            <span class="badge 
                                <?= $single_item['status'] == 'AVAILABLE' 
                                    ? 'bg-success' 
                                    : 'bg-danger' ?>">
                                <?= $single_item['status'] ?>
                            </span>
                        </td>
                    </tr>
                    <tr>
                        <th>Seller</th>
                        <td><?= $single_item['seller_name'] ?></td>
                    </tr>
                    <tr>
                        <th>Description</th>
                        <td><?= $single_item['description'] ?></td>
                    </tr>
                </table>

                <!-- Back button -->
                <a href="index.php?page=items&action=index" 
                   class="btn btn-dark">
                    Back to items
                </a>

                <!-- Edit/Delete for owner or admin -->
                <?php if(isset($_SESSION['user_id']) && 
                         ($_SESSION['user_id'] == $single_item['user_id'] || 
                          $_SESSION['user_type'] == 'ADMIN')): ?>
                    <a href="index.php?page=items&action=edit&id=<?= $single_item['item_id'] ?>" 
                       class="btn btn-warning">
                        Edit
                    </a>
                    <a href="index.php?page=items&action=delete&id=<?= $single_item['item_id'] ?>" 
                       class="btn btn-danger"
                       onclick="return confirm('Delete this item?')">
                        Delete
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>
</div>

<?php require_once 'views/layouts/footer.php'; ?>