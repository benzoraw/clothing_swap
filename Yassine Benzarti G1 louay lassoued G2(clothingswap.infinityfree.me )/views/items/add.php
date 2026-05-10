<?php
// Interface d'ajout d'un article
require_once 'views/layouts/main.php';

require_once 'models/ClothingItem.php';
$itemModel  = new ClothingItem($bdd);
$categories = $bdd->query('SELECT * FROM category')->fetchAll();
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4>Add New Item</h4>
            </div>
            <div class="card-body">
                <form action="index.php?page=items&action=doAdd" 
                      method="POST">

                    <!-- Title -->
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" 
                               name="title" 
                               class="form-control" 
                               required>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" 
                                  class="form-control" 
                                  rows="3"></textarea>
                    </div>

                    <!-- Category -->
                    <div class="mb-3">
                        <label class="form-label">Category</label>
                        <select name="category_id" 
                                class="form-control" 
                                required>
                            <?php foreach($categories as $cat): ?>
                                <option value="<?= $cat['category_id'] ?>">
                                    <?= $cat['name'] ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Price -->
                    <div class="mb-3">
                        <label class="form-label">Price (TND)</label>
                        <input type="number" 
                               name="price" 
                               class="form-control" 
                               step="0.01" 
                               required>
                    </div>

                    <!-- Size -->
                    <div class="mb-3">
                        <label class="form-label">Size</label>
                        <select name="item_size" class="form-control">
                            <option value="XS">XS</option>
                            <option value="S">S</option>
                            <option value="M">M</option>
                            <option value="L">L</option>
                            <option value="XL">XL</option>
                        </select>
                    </div>

                    <!-- Condition -->
                    <div class="mb-3">
                        <label class="form-label">Condition</label>
                        <select name="item_condition" class="form-control">
                            <option value="NEW">New</option>
                            <option value="GOOD">Good</option>
                            <option value="FAIR">Fair</option>
                            <option value="POOR">Poor</option>
                        </select>
                    </div>

                    <!-- Submit -->
                    <button type="submit" 
                            class="btn btn-dark w-100">
                        Add Item
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'views/layouts/footer.php'; ?>