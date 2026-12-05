<?php
// Input: POST action, category_id, name, description, active and CSRF token.
// Table: categories (INSERT or UPDATE only; existing complaint links are retained).
// Response: redirect to Manage Categories with a session success/error message.
require_once __DIR__ . '/../includes/auth.php';
require_role('Admin');
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    header('Allow: POST');
    exit('Method not allowed.');
}
if (!is_string($_POST['csrf'] ?? null) || empty($_SESSION['csrf'])) {
    http_response_code(403);
    exit('Invalid or expired form.');
}
csrf_check();
$back = '/admin/categories.php';
$action = $_POST['action'] ?? '';
$id = filter_var($_POST['category_id'] ?? '', FILTER_VALIDATE_INT, ['options' => ['min_range' => 1]]);
try {
    if (!in_array($action, ['add', 'edit', 'toggle'], true)) {
        $_SESSION['error_message'] = 'Unknown action.';
        redirect($back);
    }
    if ($action !== 'add' && !$id) {
        $_SESSION['error_message'] = 'Invalid category ID.';
        redirect($back);
    }
    if ($action === 'add' || $action === 'edit') {
        $name = $_POST['name'] ?? '';
        $desc = $_POST['description'] ?? '';
        if (!is_string($name) || !is_string($desc) || mb_strlen(trim($name)) < 2 || mb_strlen(trim($name)) > 100 || mb_strlen(trim($desc)) > 500) {
            $_SESSION['error_message'] = 'Name must be 2-100 characters and description at most 500.';
            redirect($back);
        }
        $name = trim($name);
        $desc = trim($desc);
        $desc = $desc === '' ? null : $desc;
        if ($action === 'add') {
            $stmt = $pdo->prepare('INSERT INTO categories (Category_name, Category_description, Category_is_active) VALUES (?, ?, 1)');
            $stmt->execute([$name, $desc]);
            $_SESSION['success_message'] = 'Category added.';
        } else {
            $stmt = $pdo->prepare('UPDATE categories SET Category_name = ?, Category_description = ? WHERE Category_ID = ?');
            $stmt->execute([$name, $desc, $id]);
        }
    } else {
        $active = $_POST['active'] ?? null;
        if (!in_array($active, ['0', '1'], true)) {
            $_SESSION['error_message'] = 'Invalid category status.';
            redirect($back);
        }
        // Set the requested state explicitly rather than flipping on repeated submissions.
        $stmt = $pdo->prepare('UPDATE categories SET Category_is_active = ? WHERE Category_ID = ?');
        $stmt->execute([(int)$active, $id]);
    }
    if ($action !== 'add') {
        $stmt = $pdo->prepare('SELECT 1 FROM categories WHERE Category_ID = ?');
        $stmt->execute([$id]);
        if (!$stmt->fetchColumn()) {
            $_SESSION['error_message'] = 'Category not found.';
        } else {
            $_SESSION['success_message'] = $action === 'edit' ? 'Category updated.' : 'Category status changed.';
        }
    }
} catch (Throwable $ex) {
    if ($ex instanceof PDOException && (int)($ex->errorInfo[1] ?? 0) === 1062) {
        $_SESSION['error_message'] = 'A category with that name already exists.';
    } else {
        error_log('admin_category_save: ' . $ex->getMessage());
        $_SESSION['error_message'] = 'Could not save the category. Please try again.';
    }
}
redirect($back);
