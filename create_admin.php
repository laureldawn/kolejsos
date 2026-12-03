<?php
/**
 * create_admin.php -- one-off script to make an Admin account with a properly hashed password.
 * Run from the command line (NOT the browser):
 *     php create_admin.php "System Admin" admin@kolejsos.local "YourStrongPassword"
 * For public hosting without CLI: run it locally with --hash-only, then paste the hash into Member 1's seed SQL:
 *     php create_admin.php --hash-only "YourStrongPassword"
 * DELETE this file from the public server after use.
 *
 * TABLES: READ roles; WRITE users (INSERT admin row).
 */
if (php_sapi_name() !== 'cli') { http_response_code(404); exit; }

if (($argv[1] ?? '') === '--hash-only') {
    echo password_hash($argv[2] ?? '', PASSWORD_BCRYPT) . PHP_EOL;
    exit;
}
if ($argc < 4) { exit("Usage: php create_admin.php \"Full Name\" email password\n"); }

require_once __DIR__ . '/config/database.php';
[$script, $name, $email, $pass] = $argv;

if (strlen($pass) < 8) { exit("Password must be at least 8 characters.\n"); }

$roleId = $pdo->query("SELECT Role_ID FROM roles WHERE Role_name = 'Admin'")->fetchColumn();
if (!$roleId) { exit("Admin role not found in roles table. Ask Member 1 to seed it.\n"); }

$stmt = $pdo->prepare('INSERT INTO users (User_role_ID, User_full_name, User_email, User_pswrd_hash) VALUES (?, ?, ?, ?)');
$stmt->execute([$roleId, $name, strtolower($email), password_hash($pass, PASSWORD_BCRYPT)]);
echo "Admin created: $email\n";
