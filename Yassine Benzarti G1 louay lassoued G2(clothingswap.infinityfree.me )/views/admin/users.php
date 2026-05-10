<?php
// Interface de gestion des utilisateurs
require_once 'views/layouts/main.php';
?>

<h2 class="mb-4">Manage Users</h2>

<div class="card shadow">
    <div class="card-body">
        <table class="table table-striped">
            <thead class="table-dark">
                <tr>
                    <th>#</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Address</th>
                    <th>Type</th>
                    <th>Joined</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach($users as $u): ?>
                    <tr>
                        <td><?= $u['user_id'] ?></td>
                        <td><?= $u['name'] ?></td>
                        <td><?= $u['email'] ?></td>
                        <td><?= $u['address'] ?></td>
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
                        <td><?= $u['created_at'] ?></td>
                        <td>
                            <?php if($u['user_type'] != 'ADMIN'): ?>
                                <a href="index.php?page=admin&action=deleteUser&id=<?= $u['user_id'] ?>"
                                   class="btn btn-sm btn-danger"
                                   onclick="return confirm('Delete this user?')">
                                    Delete
                                </a>
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

<?php require_once 'views/layouts/footer.php'; ?>