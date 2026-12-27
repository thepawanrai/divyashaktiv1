<?php
declare(strict_types=1);

require_once dirname(__DIR__) . '/config.php';
require_once dirname(__DIR__) . '/includes/database.php';
require_once dirname(__DIR__) . '/includes/functions.php';

gow_start_session();

if (gow_is_admin_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$csrfToken = gow_csrf_token();
$errorMsg  = '';
$needsInitialSetup = false;

try {
    $pdo = gow_db();
    $countStmt = $pdo->query('SELECT COUNT(*) FROM admin_users');
    $needsInitialSetup = ((int) $countStmt->fetchColumn() === 0);
} catch (Throwable $e) {
    $errorMsg = 'Database connection is not configured yet. Update config.local.php and import database/schema.sql.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST' && $errorMsg === '') {
    if (!gow_verify_csrf($_POST['csrf_token'] ?? null)) {
        $errorMsg = 'Security session expired. Please refresh and try again.';
    } elseif (!gow_check_rate_limit('admin_login', 8, 300)) {
        $errorMsg = 'Too many login attempts. Please wait 5 minutes and try again.';
    } else {
        $pdo = gow_db();
        $countStmt = $pdo->query('SELECT COUNT(*) FROM admin_users');
        $hasAdmins = ((int) $countStmt->fetchColumn() > 0);

        if (!$hasAdmins && (($_POST['action'] ?? '') === 'setup_admin')) {
            $fullName = gow_clean_string($_POST['full_name'] ?? '', 150);
            $username = strtolower(gow_clean_string($_POST['username'] ?? '', 80));
            $email    = strtolower(gow_clean_string($_POST['email'] ?? '', 190));
            $password = (string) ($_POST['password'] ?? '');

            if (mb_strlen($fullName) < 2 || !preg_match('/^[a-z0-9_.-]{3,50}$/', $username) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $errorMsg = 'Enter a valid full name, alphanumeric username (3+ chars), and email.';
            } elseif (strlen($password) < 10) {
                $errorMsg = 'Choose a strong password of at least 10 characters.';
            } else {
                $hash = password_hash($password, PASSWORD_DEFAULT);
                $ins = $pdo->prepare(
                    'INSERT INTO admin_users (username, full_name, email, role, password_hash, is_active)
                     VALUES (?, ?, ?, "super_admin", ?, 1)'
                );
                $ins->execute([$username, $fullName, $email, $hash]);
                $adminId = (int) $pdo->lastInsertId();

                session_regenerate_id(true);
                $_SESSION['gow_admin_id']   = $adminId;
                $_SESSION['gow_admin_name'] = $fullName;
                $_SESSION['gow_admin_role'] = 'super_admin';

                header('Location: dashboard.php');
                exit;
            }
            $needsInitialSetup = true;
        } else {
            $username = strtolower(gow_clean_string($_POST['username'] ?? '', 190));
            $password = (string) ($_POST['password'] ?? '');

            $stmt = $pdo->prepare(
                'SELECT id, full_name, role, password_hash, is_active
                 FROM admin_users
                 WHERE (username = ? OR email = ?)
                 LIMIT 1'
            );
            $stmt->execute([$username, $username]);
            $admin = $stmt->fetch();

            if ($admin && (int) $admin['is_active'] === 1 && password_verify($password, (string) $admin['password_hash'])) {
                $upd = $pdo->prepare('UPDATE admin_users SET last_login_at = NOW() WHERE id = ?');
                $upd->execute([(int) $admin['id']]);

                session_regenerate_id(true);
                $_SESSION['gow_admin_id']   = (int) $admin['id'];
                $_SESSION['gow_admin_name'] = (string) $admin['full_name'];
                $_SESSION['gow_admin_role'] = (string) $admin['role'];

                header('Location: dashboard.php');
                exit;
            }
            $errorMsg = 'Invalid username or password.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="robots" content="noindex,nofollow">
  <title>Admin Login | <?= gow_esc(BRAND_NAME) ?></title>
  <link rel="icon" type="image/jpeg" href="../<?= gow_esc(BRAND_LOGO) ?>">
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/responsive.css">
</head>
<body class="gow-body">
  <main class="subpage-section">
    <div class="container">
      <div class="subpage-card" style="max-width: 500px;">
        <div style="display: flex; align-items: center; gap: 12px; margin-bottom: 20px;">
          <img src="../<?= gow_esc(BRAND_LOGO) ?>" alt="<?= gow_esc(BRAND_NAME) ?>" width="44" height="44" style="border-radius: 50%; border: 2px solid var(--accent-saffron);">
          <div>
            <p class="section-kicker" style="margin-bottom: 2px;">Admin Portal</p>
            <h1 class="section-title" style="font-size: 28px; margin-bottom: 0;">
              <?= $needsInitialSetup ? 'Initial Admin Setup' : 'Sign In' ?>
            </h1>
          </div>
        </div>

        <?php if ($errorMsg !== ''): ?>
          <div class="form-alert form-alert-error" role="alert" style="margin-bottom: 18px;">
            <?= gow_esc($errorMsg) ?>
          </div>
        <?php endif; ?>

        <?php if ($needsInitialSetup): ?>
          <p style="color: var(--ink-muted); font-size: 14.5px; margin-bottom: 20px;">
            No administrator account exists yet. Create your primary Super Admin credentials below. This setup form locks permanently once created.
          </p>
          <form method="POST" action="login.php" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= gow_esc($csrfToken) ?>">
            <input type="hidden" name="action" value="setup_admin">

            <div class="form-field">
              <label for="setup-name" class="form-label">Full Name</label>
              <input type="text" id="setup-name" name="full_name" class="form-input" required maxlength="150">
            </div>
            <div class="form-field">
              <label for="setup-user" class="form-label">Username</label>
              <input type="text" id="setup-user" name="username" class="form-input" required maxlength="50" autocomplete="username">
            </div>
            <div class="form-field">
              <label for="setup-email" class="form-label">Admin Email</label>
              <input type="email" id="setup-email" name="email" class="form-input" required maxlength="190">
            </div>
            <div class="form-field">
              <label for="setup-pass" class="form-label">Password (min 10 characters)</label>
              <input type="password" id="setup-pass" name="password" class="form-input" required minlength="10" autocomplete="new-password">
            </div>
            <button type="submit" class="btn btn-primary btn-block">CREATE ADMIN ACCOUNT</button>
          </form>
        <?php else: ?>
          <form method="POST" action="login.php" class="form-grid">
            <input type="hidden" name="csrf_token" value="<?= gow_esc($csrfToken) ?>">
            <div class="form-field">
              <label for="login-user" class="form-label">Username or Email</label>
              <input type="text" id="login-user" name="username" class="form-input" required autocomplete="username">
            </div>
            <div class="form-field">
              <label for="login-pass" class="form-label">Password</label>
              <input type="password" id="login-pass" name="password" class="form-input" required autocomplete="current-password">
            </div>
            <button type="submit" class="btn btn-primary btn-block">SIGN IN</button>
          </form>
        <?php endif; ?>
      </div>
    </div>
  </main>
</body>
</html>
