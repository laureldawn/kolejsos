<?php
/**
 * KolejSOS - config/database.example.php  (TEMPLATE, committed to GitHub)
 * Member 1 (Database Developer)
 *
 * SETUP (each member, once):
 *   Copy this file to config/database.php in the same folder.
 *   config/database.php is listed in .gitignore, so it stays on your
 *   laptop and real passwords never reach GitHub.
 *   Only edit the HOSTING values inside your own copy.
 *
 * Opens ONE PDO connection to MySQL and stores it in $pdo.
 *
 * How other members use it (from a page in a subfolder, e.g. student/):
 *     require_once __DIR__ . '/../config/database.php';
 *     $stmt = $pdo->prepare('SELECT * FROM complaints WHERE Complaint_user_ID = ?');
 *     $stmt->execute([$_SESSION['user_id']]);
 *     $rows = $stmt->fetchAll();
 *
 * Always use prepare() + execute() with ? placeholders.
 * Never put $_POST / $_GET values straight into the SQL string.
 */

// ---------------------------------------------------------------------
// 1. Connection settings
//    Local XAMPP is detected automatically. Member 5 fills in the
//    HOSTING values after creating the database on the hosting panel.
// ---------------------------------------------------------------------
$serverName = $_SERVER['SERVER_NAME'] ?? 'localhost';   // CLI has no SERVER_NAME
$isLocal    = in_array($serverName, ['localhost', '127.0.0.1'], true);

if ($isLocal) {
    // XAMPP default: user root, empty password
    $dbHost = '127.0.0.1';
    $dbName = 'kolejsos';
    $dbUser = 'root';
    $dbPass = '';
} else {
    // HOSTING: replace with the values from the hosting control panel
    $dbHost = 'HOSTING_DB_HOST';
    $dbName = 'HOSTING_DB_NAME';
    $dbUser = 'HOSTING_DB_USER';
    $dbPass = 'HOSTING_DB_PASSWORD';
}

// ---------------------------------------------------------------------
// 2. Time zone
//    Hosting servers are often in another country. Setting both PHP
//    and the MySQL session to Malaysia time (UTC+8) keeps
//    CURRENT_TIMESTAMP and PHP date() consistent.
// ---------------------------------------------------------------------
date_default_timezone_set('Asia/Kuching');

// ---------------------------------------------------------------------
// 3. Connect
// ---------------------------------------------------------------------
$dsn = "mysql:host={$dbHost};dbname={$dbName};charset=utf8mb4";

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION, // throw errors, don't fail silently
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,       // $row['Complaint_title']
    PDO::ATTR_EMULATE_PREPARES   => false,                  // real prepared statements
];

try {
    $pdo = new PDO($dsn, $dbUser, $dbPass, $options);
    $pdo->exec("SET time_zone = '+08:00'");

    // Strict mode for this connection. XAMPP and many shared hosts run
    // MySQL WITHOUT strict mode, so an invalid value (e.g. location type
    // 'Toilet') is saved as an empty string with only a warning.
    // Strict mode makes MySQL reject it with an error instead.
    // Found during testing (TEST 5 in test_constraints.sql).
    $pdo->exec("SET SESSION sql_mode = 'STRICT_TRANS_TABLES,NO_ZERO_IN_DATE,NO_ZERO_DATE,ERROR_FOR_DIVISION_BY_ZERO,NO_ENGINE_SUBSTITUTION'");
} catch (PDOException $e) {
    // Log the real error for us, show a safe message to the user.
    // Never echo $e->getMessage() on the live site: it can reveal
    // the database user name and host.
    error_log('KolejSOS DB connection failed: ' . $e->getMessage());
    http_response_code(500);
    exit('Sorry, the system is temporarily unavailable. Please try again later.');
}

// ---------------------------------------------------------------------
// 4. Lookup helpers
//    Team decision (Part A 3.4.1): find lookup rows by NAME,
//    never hard-code IDs such as status_id = 1.
//
//    Example (Member 3, new complaint):
//        $pendingId = get_status_id($pdo, 'Pending');
//    Example (Member 2, registration):
//        $studentRoleId = get_role_id($pdo, 'Student');
// ---------------------------------------------------------------------

/**
 * Returns the Status_ID for a status name
 * ('Pending', 'In Progress', 'Resolved', 'Withdrawn').
 * Throws an exception if the name does not exist, so a typo is
 * caught during testing instead of saving a wrong value.
 */
function get_status_id(PDO $pdo, string $statusName): int
{
    $stmt = $pdo->prepare('SELECT Status_ID FROM statuses WHERE Status_name = ?');
    $stmt->execute([$statusName]);
    $id = $stmt->fetchColumn();
    if ($id === false) {
        throw new RuntimeException("Unknown status: {$statusName}");
    }
    return (int) $id;
}

/**
 * Returns the Role_ID for a role name ('Student' or 'Admin').
 */
function get_role_id(PDO $pdo, string $roleName): int
{
    $stmt = $pdo->prepare('SELECT Role_ID FROM roles WHERE Role_name = ?');
    $stmt->execute([$roleName]);
    $id = $stmt->fetchColumn();
    if ($id === false) {
        throw new RuntimeException("Unknown role: {$roleName}");
    }
    return (int) $id;
}
