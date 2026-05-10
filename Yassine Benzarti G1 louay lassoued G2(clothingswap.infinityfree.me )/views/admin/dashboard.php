<?php
// Tableau de bord admin
require_once 'views/layouts/main.php';
?>

<h2 class="mb-4">Admin Dashboard</h2>

<!-- Stats cards -->
<div class="row mb-4">
    <div class="col-md-3">
        <div class="card bg-dark text-white text-center shadow">
            <div class="card-body">
                <h1><?= $total_users ?></h1>
                <p>Total Users</p>
                <a href="index.php?page=admin&action=users" 
                   class="btn btn-light btn-sm">
                   Manage
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-success text-white text-center shadow">
            <div class="card-body">
                <h1><?= $total_items ?></h1>
                <p>Total Items</p>
                <a href="index.php?page=items&action=index" 
                   class="btn btn-light btn-sm">
                   View
                </a>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-primary text-white text-center shadow">
            <div class="card-body">
                <h1><?= $total_orders ?></h1>
                <p>Total Orders</p>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card bg-danger text-white text-center shadow">
            <div class="card-body">
                <h1><?= $total_disputes ?></h1>
                <p>Open Disputes</p>
            </div>
        </div>
    </div>
</div>

<div class="row">
    <!-- Top sellers -->
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5>Top Sellers</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>Seller</th>
                            <th>Items</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($top_sellers as $s): ?>
                            <tr>
                                <td><?= $s['name'] ?></td>
                                <td><?= $s['total_items'] ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Recent orders -->
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-dark text-white">
                <h5>Recent Orders</h5>
            </div>
            <div class="card-body">
                <table class="table table-striped">
                    <thead>
                        <tr>
                            <th>#</th>
                            <th>Buyer</th>
                            <th>Status</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach($recent_orders as $o): ?>
                            <tr>
                                <td><?= $o['order_id'] ?></td>
                                <td><?= $o['buyer_name'] ?></td>
                                <td>
                                    <span class="badge 
                                        <?= $o['status'] == 'DELIVERED' 
                                            ? 'bg-success' 
                                            : 'bg-warning' ?>">
                                        <?= $o['status'] ?>
                                    </span>
                                </td>
                                <td><?= $o['total_price'] ?> TND</td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Stats link -->
<div class="mt-4">
    <a href="index.php?page=admin&action=stats" 
       class="btn btn-dark">
        View Full Statistics
    </a>
</div>

<?php require_once 'views/layouts/footer.php'; ?>