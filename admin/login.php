<?php
/**
 * ArtSpotlight — Administrator Login
 * File: admin/login.php
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

// If already logged in, redirect straight to dashboard
if (is_admin_logged_in()) {
    header('Location: dashboard.php');
    exit;
}

$error_msg = '';

if (isset($_GET['error']) && $_GET['error'] === 'unauthorized') {
    $error_msg = 'Please log in to access the administrator panel.';
} elseif (isset($_GET['logged_out'])) {
    $success_msg = 'You have been successfully logged out.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = isset($_POST['username']) ? trim($_POST['username']) : '';
    $password = isset($_POST['password']) ? trim($_POST['password']) : '';

    if (empty($username) || empty($password)) {
        $error_msg = 'Please enter both username and password.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM admins WHERE username = :username LIMIT 1");
            $stmt->execute([':username' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                // Regenerate session ID to prevent session fixation
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_id'] = $admin['admin_id'];
                $_SESSION['admin_username'] = $admin['username'];

                header('Location: dashboard.php');
                exit;
            } else {
                $error_msg = 'Invalid username or password. Please try again.';
            }
        } catch (PDOException $e) {
            $error_msg = 'Database error during authentication: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Login — ArtSpotlight</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-body">

<div class="login-card">
  <div style="margin-bottom: 24px;">
    <a href="../index.php">
      <img src="../assets/images/logo.svg" alt="ArtSpotlight" style="height: 48px;">
    </a>
    <h2 style="font-size: 20px; color: #1e113a; margin-top: 12px; font-weight: 700;">Administrator Login</h2>
    <p style="font-size: 13px; color: #64748b;">Enter administrator credentials to manage artists</p>
  </div>

  <?php if (!empty($error_msg)): ?>
    <div class="alert alert-error" style="text-align: left;">
      <?php echo sanitize($error_msg); ?>
    </div>
  <?php endif; ?>

  <?php if (isset($success_msg)): ?>
    <div class="alert alert-success" style="text-align: left;">
      <?php echo sanitize($success_msg); ?>
    </div>
  <?php endif; ?>

  <form action="login.php" method="POST" style="text-align: left;">
    <div class="form-group">
      <label class="form-label" for="username">Username</label>
      <input type="text" id="username" name="username" class="form-control" required autocomplete="username" placeholder="e.g. admin" autofocus>
    </div>

    <div class="form-group">
      <label class="form-label" for="password">Password</label>
      <input type="password" id="password" name="password" class="form-control" required autocomplete="current-password" placeholder="••••••••">
    </div>

    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
      Sign In to Dashboard &rarr;
    </button>
  </form>

  <div style="margin-top: 24px; padding-top: 18px; border-top: 1px solid #e2e8f0; font-size: 13px; color: #64748b;">
    <p style="margin-bottom: 8px;"><strong>Academic Viva Note:</strong></p>
    <p>Default credentials seeded in <code>database.sql</code>:<br>
       Username: <code>admin</code> &bull; Password: <code>admin123</code></p>
    <div style="margin-top: 14px;">
      <a href="../index.php" style="color: #7c3aed; font-weight: 600;">&larr; Return to Public Website</a>
    </div>
  </div>
</div>

</body>
</html>
