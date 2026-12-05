<?php
/**
 * register.php -- student self-registration.
 *
 * DATA IN  (POST): csrf, full_name, matric_no, email, phone, kolej_id, room_no, password, confirm_password
 * TABLES   : READ  kolejs (dropdown + FK check), roles (find 'Student' role id),
 *            READ  users  (duplicate email / matric check)
 *            WRITE users  (INSERT new account, password stored as bcrypt hash)
 * REDIRECT : success -> login.php?msg=registered   |  validation error -> stays on this page
 * NOTE     : role is ALWAYS set to Student on the server. Admin accounts can never be created here.
 */
require_once __DIR__ . '/includes/auth.php';

if (is_logged_in()) {
    redirect(dashboard_for($_SESSION['role']));
}

// Active kolejs for the dropdown (also used to validate the submitted kolej_id)
$kolejs = $pdo->query('SELECT Kolej_ID, Kolej_name FROM kolejs WHERE Kolej_is_active = 1 ORDER BY Kolej_name')
              ->fetchAll();

$errors = [];
$old = ['full_name' => '', 'matric_no' => '', 'email' => '', 'phone' => '', 'kolej_id' => '', 'room_no' => ''];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    csrf_check();
    // Reject malformed registration inputs.
    $fields = [
        'full_name',
        'matric_no',
        'email',
        'phone',
        'kolej_id',
        'room_no',
        'password',
        'confirm_password'
    ];

    foreach ($fields as $field) {
        if (!is_string($_POST[$field] ?? '')) {
            http_response_code(400);
            exit('Invalid form input. Please try again.');
        }
    }

    // 1) Collect + trim incoming data
    $old['full_name'] = trim($_POST['full_name'] ?? '');
    $old['matric_no'] = strtoupper(trim($_POST['matric_no'] ?? ''));
    $old['email']     = strtolower(trim($_POST['email'] ?? ''));
    $old['phone']     = trim($_POST['phone'] ?? '');
    $old['kolej_id']  = trim($_POST['kolej_id'] ?? '');
    $old['room_no']   = trim($_POST['room_no'] ?? '');
    $password         = $_POST['password'] ?? '';
    $confirm          = $_POST['confirm_password'] ?? '';

    // 2) Server-side validation (never trust client-side checks)
    if ($old['full_name'] === '' || mb_strlen($old['full_name']) > 100) {
        $errors['full_name'] = 'Enter your full name (max 100 characters).';
    }
    if (!preg_match('/^[A-Z0-9]{4,20}$/', $old['matric_no'])) {
        $errors['matric_no'] = 'Matric number must be 4-20 letters/digits.';
    }
    if (!filter_var($old['email'], FILTER_VALIDATE_EMAIL) || mb_strlen($old['email']) > 100) {
        $errors['email'] = 'Enter a valid email address.';
    }
    if ($old['phone'] !== '' && !preg_match('/^[0-9+\-\s]{7,15}$/', $old['phone'])) {
        $errors['phone'] = 'Phone number format is invalid.';
    }
    if (mb_strlen($old['room_no']) > 30) {
        $errors['room_no'] = 'Room number is too long (max 30).';
    }
    if (strlen($password) < 8 || strlen($password) > 72) { // bcrypt only uses first 72 bytes
        $errors['password'] = 'Password must be 8-72 characters.';
    } elseif ($password !== $confirm) {
        $errors['confirm_password'] = 'Passwords do not match.';
    }

    // 3) Foreign-key check BEFORE insert: the kolej must exist and be active
    $kolejId = null;
    if (!ctype_digit($old['kolej_id'])) {
        $errors['kolej_id'] = 'Select your residential college.';
    } else {
        $stmt = $pdo->prepare('SELECT Kolej_ID FROM kolejs WHERE Kolej_ID = ? AND Kolej_is_active = 1');
        $stmt->execute([(int)$old['kolej_id']]);
        if (!$stmt->fetch()) {
            $errors['kolej_id'] = 'Selected college is not valid.';
        } else {
            $kolejId = (int)$old['kolej_id'];
        }
    }

    // 4) Duplicate checks (email / matric must be unique)
    if (!$errors) {
        $stmt = $pdo->prepare('SELECT User_email, User_matric_no FROM users WHERE User_email = ? OR User_matric_no = ?');
        $stmt->execute([$old['email'], $old['matric_no']]);
        foreach ($stmt->fetchAll() as $row) {
            if ($row['User_email'] === $old['email'])         $errors['email'] = 'This email is already registered.';
            if ($row['User_matric_no'] === $old['matric_no']) $errors['matric_no'] = 'This matric number is already registered.';
        }
    }

    // 5) Insert
    if (!$errors) {
        // Look up the Student role BY NAME (not a hard-coded ID)
        $stmt = $pdo->prepare("SELECT Role_ID FROM roles WHERE Role_name = 'Student'");
        $stmt->execute();
        $roleId = $stmt->fetchColumn();
        if (!$roleId) {
            error_log('Register: Student role missing in roles table');
            $errors['general'] = 'Registration is unavailable right now. Please contact the administrator.';
        } else {
            try {
                $hash = password_hash($password, PASSWORD_BCRYPT); // never store the plain password
                $stmt = $pdo->prepare(
                    'INSERT INTO users (User_role_ID, User_kolej_ID, User_matric_no, User_full_name, User_email,
                                        User_ph_no, User_room_no, User_pswrd_hash)
                     VALUES (?, ?, ?, ?, ?, ?, ?, ?)'
                );
                $stmt->execute([
                    $roleId, $kolejId, $old['matric_no'], $old['full_name'], $old['email'],
                    $old['phone'] !== '' ? $old['phone'] : null,
                    $old['room_no'] !== '' ? $old['room_no'] : null,
                    $hash,
                ]);
                redirect('/login.php?msg=registered');
            } catch (PDOException $ex) {
                // 23000 = integrity violation (e.g. two people registering the same email at once)
                if ($ex->getCode() === '23000') {
                    $errors['general'] = 'Email or matric number is already registered.';
                } else {
                    error_log('Register error: ' . $ex->getMessage());
                    $errors['general'] = 'Something went wrong. Please try again.';
                }
            }
        }
    }
}

$pageTitle = 'Register';
$authPage  = true;
$bgImage   = 'campus-register.jpg';
require __DIR__ . '/includes/header.php';
?>
<main class="auth-wrap auth-register">
  <div class="auth-shell">
    <aside class="auth-brand-panel">
      <img class="auth-brand-logo" src="<?= e(BASE_URL) ?>/assets/images/logo.png" alt="">
      <p class="auth-kicker">KOLEJSOS · UNIMAS</p>
      <h2>Join your campus community.</h2>
      <p>Better college living starts here.</p>
      <ul class="auth-benefits">
        <li><i class="bi bi-check-circle" aria-hidden="true"></i> Report maintenance issues</li>
        <li><i class="bi bi-check-circle" aria-hidden="true"></i> Track complaint progress</li>
        <li><i class="bi bi-check-circle" aria-hidden="true"></i> Stay informed about repairs</li>
      </ul>
    </aside>
    <div class="auth-panel">
      <h1 class="auth-title">Create a student account</h1>
      <p class="auth-lead">Register to report and track maintenance issues in your kolej.</p>

    <?php if (isset($errors['general'])): ?>
      <div class="alert alert-danger py-2" role="alert"><?= e($errors['general']) ?></div>
    <?php endif; ?>

    <form method="post" novalidate>
      <?= csrf_field() ?>
      <div class="row g-3 text-start">
        <div class="col-12">
          <label class="form-label" for="full_name">Full name</label>
          <input class="form-control <?= isset($errors['full_name']) ? 'is-invalid' : '' ?>" id="full_name" name="full_name" maxlength="100" required value="<?= e($old['full_name']) ?>">
          <div class="invalid-feedback"><?= e($errors['full_name'] ?? '') ?></div>
        </div>
        <div class="col-sm-6">
          <label class="form-label" for="matric_no">Matric number</label>
          <input type="text" class="form-control <?= isset($errors['matric_no']) ? 'is-invalid' : '' ?>" id="matric_no" name="matric_no" maxlength="20" required value="<?= e($old['matric_no']) ?>">
          <div class="invalid-feedback"><?= e($errors['matric_no'] ?? '') ?></div>
        </div>
        <div class="col-sm-6">
          <label class="form-label" for="email">Email</label>
          <input type="email" class="form-control <?= isset($errors['email']) ? 'is-invalid' : '' ?>" id="email" name="email" maxlength="100" required value="<?= e($old['email']) ?>">
          <div class="invalid-feedback"><?= e($errors['email'] ?? '') ?></div>
        </div>
        <div class="col-sm-6">
          <label class="form-label" for="kolej_id">Residential college</label>
          <select class="form-select <?= isset($errors['kolej_id']) ? 'is-invalid' : '' ?>" id="kolej_id" name="kolej_id" required>
            <option value="">Select your kolej</option>
            <?php foreach ($kolejs as $k): ?>
              <option value="<?= (int)$k['Kolej_ID'] ?>" <?= $old['kolej_id'] == $k['Kolej_ID'] ? 'selected' : '' ?>><?= e($k['Kolej_name']) ?></option>
            <?php endforeach; ?>
          </select>
          <div class="invalid-feedback"><?= e($errors['kolej_id'] ?? '') ?></div>
        </div>
        <div class="col-sm-6">
          <label class="form-label" for="room_no">Room number <span class="small fw-normal text-muted">(optional)</span></label>
          <input type="text" class="form-control <?= isset($errors['room_no']) ? 'is-invalid' : '' ?>" id="room_no" name="room_no" maxlength="30" value="<?= e($old['room_no']) ?>">
          <div class="invalid-feedback"><?= e($errors['room_no'] ?? '') ?></div>
        </div>
        <div class="col-sm-6">
          <label class="form-label" for="phone">Phone <span class="small fw-normal text-muted">(optional)</span></label>
          <input type="text" class="form-control <?= isset($errors['phone']) ? 'is-invalid' : '' ?>" id="phone" name="phone" maxlength="15" value="<?= e($old['phone']) ?>">
          <div class="invalid-feedback"><?= e($errors['phone'] ?? '') ?></div>
        </div>

        <div class="col-sm-6">
            <label class="form-label" for="password">Password</label>
            <div class="input-group has-validation">
                <input type="password"
                    class="form-control <?= isset($errors['password']) ? 'is-invalid' : '' ?>"
                    id="password" name="password" minlength="8"
                    autocomplete="new-password" required>
                <button type="button" class="btn btn-outline-secondary password-toggle"
                        data-target="password" aria-label="Show password"
                        aria-controls="password">
                <i class="bi bi-eye" aria-hidden="true"></i>
                </button>
                <div class="invalid-feedback"><?= e($errors['password'] ?? '') ?></div>
            </div>
            <div class="form-text">At least 8 characters.</div>
        </div>

        <div class="col-sm-6">
        <label class="form-label" for="confirm_password">Confirm password</label>
        <div class="input-group has-validation">
            <input type="password"
                class="form-control <?= isset($errors['confirm_password']) ? 'is-invalid' : '' ?>"
                id="confirm_password" name="confirm_password"
                autocomplete="new-password" required>
            <button type="button" class="btn btn-outline-secondary password-toggle"
                    data-target="confirm_password" aria-label="Show confirmation password"
                    aria-controls="confirm_password">
            <i class="bi bi-eye" aria-hidden="true"></i>
            </button>
            <div class="invalid-feedback"><?= e($errors['confirm_password'] ?? '') ?></div>
        </div>
        </div>
      </div>
      <button class="btn btn-primary auth-submit mt-4" type="submit">Create account</button>
    </form>
    <p class="auth-switch small mt-3 mb-0">Already registered? <a href="<?= BASE_URL ?>/login.php">Log in</a></p>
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
