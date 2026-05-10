<?php
// Interface de modification d'un article
require_once 'views/layouts/main.php';

$categories = $bdd->query('SELECT * FROM category')->fetchAll();
?>

<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h4>Edit Item</h4>
            </div>
            <div class="card-body">
                <form action="index.php?page=items&action=doEdit" 
                      method="POST">

                    <!-- Hidden item ID -->
                    <input type="hidden" 
                           name="item_id" 
                           value="<?= $single_item['item_id'] ?>">

                    <!-- Title -->
                    <div class="mb-3">
                        <label class="form-label">Title</label>
                        <input type="text" 
                               name="title" 
                               class="form-control" 
                               value="<?= $single_item['title'] ?>" 
                               required>
                    </div>

                    <!-- Description -->
                    <div class="mb-3">
                        <label class="form-label">Description</label>
                        <textarea name="description" 
                                  class="form-control" 
                                  rows="3">
                            <?= $single_item['description'] ?>
                        </textarea>
                    </div>

                    <!-- Price -->
                    <div class="mb-3">
                        <label class="form-label">Price (TND)</label>
                        <input type="number" 
                               name="price" 
                               class="form-control" 
                               step="0.01"
                               value="<?= $single_item['price'] ?>" 
                               required>
                    </div>

                    <!-- Size -->
                    <div class="mb-3">
                        <label class="form-label">Size</label>
                        <select name="item_size" class="form-control">
                            <?php 
                            $sizes = ['XS','S','M','L','XL'];
                            foreach($sizes as $s): ?>
                                <option value="<?= $s ?>" 
                                    <?= $single_item['item_size'] == $s 
                                        ? 'selected' : '' ?>>
                                    <?= $s ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Condition -->
                    <div class="mb-3">
                        <label class="form-label">Condition</label>
                        <select name="item_condition" class="form-control">
                            <?php 
                            $conditions = ['NEW','GOOD','FAIR','POOR'];
                            foreach($conditions as $c): ?>
                                <option value="<?= $c ?>"
                                    <?= $single_item['item_condition'] == $c 
                                        ? 'selected' : '' ?>>
                                    <?= $c ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <!-- Submit -->
                    <button type="submit" 
                            class="btn btn-dark w-100">
                        Save Changes
                    </button>
                </form>
            </div>
        </div>
    </div>
</div>

<?php require_once 'views/layouts/footer.php'; ?>