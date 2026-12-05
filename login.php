<?php
/**
 * login.php -- login for BOTH roles (Student and Admin).
 *
 * DATA IN  (POST): csrf, email, password
 * TABLES   : READ users JOIN roles (find account by email + its role name). No writes.
 * SESSION  : on success sets user_id, full_name, role, last_activity AFTER session_regenerate_id(true)
 * REDIRECT : Student -> /student/dashboard.php | Admin -> /admin/dashboard.php | failure -> stays here
 * NOTE     : the same generic error is shown for "unknown email" and "wrong password"
 *            so attackers cannot discover which emails are registered.
 */
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect(dashboard_for($_SESSION['role']));
}

$error = '';
$email = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    // Reject malformed login inputs before processing.
    foreach (['email', 'password'] as $field) {
        if (!is_string($_POST[$field] ?? '')) {
            http_response_code(400);
            exit('Invalid form input. Please try again.');
        }
    }

    $email    = strtolower(trim($_POST['email'] ?? ''));
    $password = $_POST['password'] ?? '';

    if ($email === '' || $password === '') {
        $error = 'Enter your email and password.';
    } else {
        // Prepared statement + JOIN: user and role name in one query
        $stmt = $pdo->prepare(
            'SELECT u.User_ID, u.User_full_name, u.User_pswrd_hash, u.User_is_active, r.Role_name
               FROM users u
               JOIN roles r ON r.Role_ID = u.User_role_ID
              WHERE u.User_email = ?'
        );
        $stmt->execute([$email]);
        $user = $stmt->fetch();

        // Always run a hash check (against a throwaway hash if the email doesn't exist)
        // so response time doesn't reveal which emails are registered
        $hash  = $user ? $user['User_pswrd_hash'] : password_hash('not-a-real-password', PASSWORD_BCRYPT);
        $valid = password_verify($password, $hash) && $user !== false;

        if ($valid && (int)$user['User_is_active'] === 1) {
            session_regenerate_id(true); // prevents session fixation: new ID after privilege change

            // Upgrade the hash silently if PHP's default cost has changed
            if (password_needs_rehash($user['User_pswrd_hash'], PASSWORD_BCRYPT)) {
                $upd = $pdo->prepare('UPDATE users SET User_pswrd_hash = ? WHERE User_ID = ?');
                $upd->execute([password_hash($password, PASSWORD_BCRYPT), $user['User_ID']]);
            }

            $_SESSION['user_id']       = (int)$user['User_ID'];
            $_SESSION['full_name']     = $user['User_full_name'];
            $_SESSION['role']          = $user['Role_name'];   // 'Student' or 'Admin'
            $_SESSION['last_activity'] = time();

            redirect(dashboard_for($user['Role_name']));
        } elseif ($valid) {
            $error = 'This account has been deactivated. Please contact the administrator.';
        } else {
            $error = 'Incorrect email or password.';
        }
    }
}

// Messages passed from other pages (?msg=...)
$notices = [
    'registered'     => ['success', 'Account created. You can log in now.'],
    'logged_out'     => ['info',    'You have been logged out.'],
    'timeout'        => ['warning', 'You were logged out after 30 minutes of inactivity.'],
    'login_required' => ['warning', 'Please log in to continue.'],
];
$msg = $_GET['msg'] ?? '';
$notice = is_string($msg) ? ($notices[$msg] ?? null) : null;

$pageTitle = 'Log in';
$authPage  = true;
$bgImage   = 'campus-login.jpg';
require __DIR__ . '/includes/header.php';
?>
<main class="auth-wrap">
  <div class="auth-shell">
    <aside class="auth-brand-panel">
      <img class="auth-brand-logo" src="<?= e(BASE_URL) ?>/assets/images/logo.png" alt="">
      <p class="auth-kicker">KOLEJSOS · UNIMAS</p>
      <h2>Welcome back!</h2>
      <p>Better college living starts here.</p>
      <ul class="auth-benefits">
        <li><i class="bi bi-check-circle" aria-hidden="true"></i> Report maintenance issues</li>
        <li><i class="bi bi-check-circle" aria-hidden="true"></i> Track complaint progress</li>
        <li><i class="bi bi-check-circle" aria-hidden="true"></i> Stay informed about repairs</li>
      </ul>
    </aside>
    <div class="auth-panel">
      <h1 class="auth-title">Log in</h1>
      <p class="auth-lead">Access your KolejSOS account.</p>

    <?php if ($notice): ?>
      <div class="alert alert-<?= $notice[0] ?> py-2"><?= e($notice[1]) ?></div>
    <?php endif; ?>
    <?php if ($error): ?>
      <div class="alert alert-danger py-2" role="alert"><?= e($error) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <?= csrf_field() ?>
      <div class="mb-3">
        <label class="form-label" for="email">Email</label>
        <input type="email" class="form-control" id="email" name="email" value="<?= e($email) ?>"
               autocomplete="username" required autofocus>
      </div>
      <div class="mb-3">
        <label class="form-label" for="password">Password</label>
        <div class="input-group">
            <input type="password" class="form-control" id="password" name="password"
                    autocomplete="current-password" required>
            <button type="button" class="btn btn-outline-secondary password-toggle"
                    data-target="password" aria-label="Show password"
                    aria-controls="password">
                <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
        </div>
      </div>
      <button class="btn btn-primary auth-submit mt-2" type="submit">Sign in</button>
    </form>
    <p class="auth-switch small mt-3 mb-0">No account yet? <a href="<?= BASE_URL ?>/register.php">Register as a student</a></p>
    </div>
  </div>
</main>

<script>
  // Toggle password visibility without changing its value.
  document.querySelectorAll('.password-toggle').forEach(button => {
    button.addEventListener('click', () => {
      const input = document.getElementById(button.dataset.target);
      const icon = button.querySelector('i');
      const show = input.type === 'password';

      input.type = show ? 'text' : 'password';

      icon.classList.toggle('bi-eye', !show);
      icon.classList.toggle('bi-eye-slash', show);

      const field = input.id === 'confirm_password'
        ? 'confirmation password'
        : 'password';

      button.setAttribute('aria-label',
        (show ? 'Hide ' : 'Show ') + field);
    });
  });
</script>
<?php require __DIR__ . '/includes/footer.php'; ?>
