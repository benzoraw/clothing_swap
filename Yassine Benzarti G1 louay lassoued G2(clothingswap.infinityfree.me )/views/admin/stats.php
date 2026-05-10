<?php
// Interface des statistiques
require_once 'views/layouts/main.php';
?>

<h2 class="mb-4">Statistics & Reports</h2>

<div class="row">
    <!-- Stats by category -->
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5>Items by Category</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Category</th>
                            <th>Items</th>
                            <th>Avg Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($stats_categories as $s): ?>
                            <tr>
                                <td><?= $s['category_name'] ?></td>
                                <td><?= $s['total_items'] ?></td>
                                <td>
                                    <?= number_format($s['avg_price'], 2) ?> 
                                    TND
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Stats by order status -->
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5>Orders by Status</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Status</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($stats_orders as $o): ?>
                            <tr>
                                <td>
                                    <span class="badge
                                        <?= $o['status'] == 'DELIVERED'
                                            ? 'bg-success'
                                            : 'bg-warning' ?>">
                                        <?= $o['status'] ?>
                                    </span>
                                </td>
                                <td><?= $o['total'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Stats by user type -->
    <div class="col-md-4">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5>Users by Type</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Type</th>
                            <th>Total</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($stats_users as $u): ?>
                            <tr>
                                <td>
                                    <span class="badge
                                        <?= $u['user_type'] == 'ADMIN'
                                            ? 'bg-danger'
                                            : ($u['user_type'] == 'LOYAL'
                                                ? 'bg-success'
                                                : 'bg-secondary') ?>">
                                        <?= $u['user_type'] ?>
                                    </span>
                                </td>
                                <td><?= $u['total'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<div class="mt-4">
    <a href="index.php?page=admin&action=dashboard" 
       class="btn btn-dark">
        Back to Dashboard
    </a>
</div>

<?php require_once 'views/layouts/footer.php'; ?>