<?php
// admin/categories.php - List, add, edit and deactivate/activate complaint categories.
// Reads: categories (+ count of complaints per category). Forms post to handlers/admin_category_save.php.
// Categories are never deleted (complaints reference them); they are deactivated instead.
require_once __DIR__ . '/../includes/auth.php';
require_role('Admin');
$baseUrl = BASE_URL;

$cats = $pdo->query(
    'SELECT cat.Category_ID, cat.Category_name, cat.Category_description, cat.Category_is_active,
            COUNT(c.Complaint_ID) AS complaint_count
     FROM categories cat LEFT JOIN complaints c ON c.Complaint_category_ID = cat.Category_ID
     GROUP BY cat.Category_ID, cat.Category_name, cat.Category_description, cat.Category_is_active
     ORDER BY cat.Category_is_active DESC, cat.Category_name'
)->fetchAll(PDO::FETCH_ASSOC);

$action = $baseUrl . '/handlers/admin_category_save.php';
$pageTitle = 'Manage Categories';
$success = $_SESSION['success_message'] ?? null;
$error = $_SESSION['error_message'] ?? null;
unset($_SESSION['success_message'], $_SESSION['error_message']);
$layoutRole = 'admin';
require __DIR__ . '/../includes/header.php';
?>
<div class="dashboard-layout">
<?php require __DIR__ . '/../includes/admin_sidebar.php'; ?>
<main class="dashboard-content admin-portal">
<?php if ($success): ?><div class="alert alert-success" role="status"><?= e($success) ?></div><?php endif; ?>
<?php if ($error): ?><div class="alert alert-danger" role="alert"><?= e($error) ?></div><?php endif; ?>
<h1 class="admin-title mb-3">Manage Categories</h1>
<p class="admin-subtitle">Manage the categories available to students when reporting issues.</p>

<div class="card mb-4">
    <div class="card-header"><strong>Add a category</strong></div>
    <div class="card-body">
        <form method="post" action="<?= e($action) ?>" class="row g-2">
            <?= csrf_field() ?>
            <input type="hidden" name="action" value="add">
            <div class="col-md-4"><input class="form-control" name="name" minlength="2" maxlength="100" aria-label="Category name" placeholder="Category name" required></div>
            <div class="col-md-6"><input class="form-control" name="description" maxlength="500" aria-label="Category description" placeholder="Description (optional)"></div>
            <div class="col-md-2"><button class="btn btn-primary w-100" type="submit"><i class="bi bi-plus-lg"></i> Add</button></div>
        </form>
    </div>
</div>

<div class="card">
    <div class="card-header"><strong>Category Records</strong></div>
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead><tr><th>Name</th><th>Description</th><th>Complaints</th><th>Status</th><th class="text-end">Actions</th></tr></thead>
            <tbody>
            <?php foreach ($cats as $c): $cid = (int)$c['Category_ID']; ?>
                <tr>
                    <td><?= e($c['Category_name']) ?></td>
                    <td class="text-muted"><?= e($c['Category_description'] ?? '') ?></td>
                    <td><?= (int)$c['complaint_count'] ?></td>
                    <td><?= $c['Category_is_active'] ? '<span class="admin-badge status-resolved">Active</span>' : '<span class="admin-badge status-withdrawn">Inactive</span>' ?></td>
                    <td class="text-end text-nowrap">
                        <button class="btn btn-outline-primary btn-sm" type="button" data-bs-toggle="collapse" data-bs-target="#edit-<?= $cid ?>">Edit</button>
                        <form method="post" action="<?= e($action) ?>" class="d-inline"
                              onsubmit="return confirm('<?= $c['Category_is_active'] ? 'Deactivate' : 'Activate' ?> this category?');">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="toggle">
                            <input type="hidden" name="active" value="<?= $c['Category_is_active'] ? 0 : 1 ?>">
                            <input type="hidden" name="category_id" value="<?= $cid ?>">
                            <button class="btn btn-sm <?= $c['Category_is_active'] ? 'btn-outline-danger' : 'btn-outline-success' ?>" type="submit">
                                <?= $c['Category_is_active'] ? 'Deactivate' : 'Activate' ?>
                            </button>
                        </form>
                    </td>
                </tr>
                <tr class="collapse" id="edit-<?= $cid ?>">
                    <td colspan="5" class="bg-light">
                        <form method="post" action="<?= e($action) ?>" class="row g-2">
                            <?= csrf_field() ?>
                            <input type="hidden" name="action" value="edit">
                            <input type="hidden" name="category_id" value="<?= $cid ?>">
                            <div class="col-md-4"><input class="form-control" name="name" minlength="2" maxlength="100" aria-label="Category name" value="<?= e($c['Category_name']) ?>" required></div>
                            <div class="col-md-6"><input class="form-control" name="description" maxlength="500" aria-label="Category description" value="<?= e($c['Category_description'] ?? '') ?>"></div>
                            <div class="col-md-2"><button class="btn btn-primary w-100" type="submit">Save</button></div>
                        </form>
                    </td>
                </tr>
            <?php endforeach; ?>
            <?php if (!$cats): ?><tr><td colspan="5" class="text-center text-muted py-4">No categories yet.</td></tr><?php endif; ?>
            </tbody>
        </table>
    </div>
</div>
</main>
</div>
<?php require __DIR__ . '/../includes/footer.php'; ?>
