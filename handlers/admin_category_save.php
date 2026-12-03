<?php
// handlers/admin_category_save.php - Add, edit, and deactivate/activate a complaint category.
// INPUT (POST): csrf_token, action = add | edit | toggle,
//               name + description (add/edit), category_id (edit/toggle)
// VALIDATION: admin session; POST + CSRF; name 2-100 chars; description <= 500 chars;
//             name must be unique (database UNIQUE constraint, error 1062 is caught).
// TABLES AFFECTED: categories (INSERT / UPDATE). Rows are never deleted: "deactivate" sets
//                  Category_is_active = 0 so old complaints keep a valid category.
// AFTER: redirects to admin/categories.php with a success/error message.
require_once __DIR__ . '/../includes/admin_auth.php';

$back = $baseUrl . '/admin/categories.php';

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: ' . $back);
    exit;
}
if (!admin_csrf_valid()) {
    admin_flash('error', 'Security check failed. Please try again.');
    header('Location: ' . $back);
    exit;
}

$action = $_POST['action'] ?? '';
$id     = (int)($_POST['category_id'] ?? 0);
$name   = trim($_POST['name'] ?? '');
$desc   = trim($_POST['description'] ?? '');

try {
    if ($action === 'add' || $action === 'edit') {
        if (mb_strlen($name) < 2 || mb_strlen($name) > 100 || mb_strlen($desc) > 500) {
            admin_flash('error', 'Name must be 2-100 characters and description at most 500.');
            header('Location: ' . $back);
            exit;
        }
        $descValue = ($desc === '') ? null : $desc;

        if ($action === 'add') {
            $stmt = $conn->prepare('INSERT INTO categories (Category_name, Category_description) VALUES (?, ?)');
            $stmt->bind_param('ss', $name, $descValue);
            $stmt->execute();
            admin_flash('success', 'Category added.');
        } else {
            $stmt = $conn->prepare('UPDATE categories SET Category_name = ?, Category_description = ? WHERE Category_ID = ?');
            $stmt->bind_param('ssi', $name, $descValue, $id);
            $stmt->execute();
            admin_flash('success', 'Category updated.');
        }
        $stmt->close();
    } elseif ($action === 'toggle') {
        // Flip active/inactive in one statement
        $stmt = $conn->prepare('UPDATE categories SET Category_is_active = 1 - Category_is_active WHERE Category_ID = ?');
        $stmt->bind_param('i', $id);
        $stmt->execute();
        $changed = $stmt->affected_rows;
        $stmt->close();
        admin_flash($changed ? 'success' : 'error', $changed ? 'Category status changed.' : 'Category not found.');
    } else {
        admin_flash('error', 'Unknown action.');
    }
} catch (mysqli_sql_exception $e) {
    if ($e->getCode() === 1062) {              // duplicate Category_name
        admin_flash('error', 'A category with that name already exists.');
    } else {
        error_log('admin_category_save: ' . $e->getMessage());
        admin_flash('error', 'Could not save the category. Please try again.');
    }
}
header('Location: ' . $back);
exit;
