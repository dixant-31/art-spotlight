<?php
/**
 * ArtSpotlight — Artist Self-Login Portal
 * File: artist/login.php
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

if (isset($_SESSION['artist_logged_in']) && $_SESSION['artist_logged_in'] === true) {
    header('Location: dashboard.php');
    exit;
}

$error_msg = '';
$success_msg = '';

if (isset($_GET['registered'])) {
    $success_msg = 'Registration successful! You may now sign in with your email and password.';
} elseif (isset($_GET['logged_out'])) {
    $success_msg = 'You have been safely signed out of your artist account.';
} elseif (isset($_GET['error']) && $_GET['error'] === 'unauthorized') {
    $error_msg = 'Please log in to access your artist portal dashboard.';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($email) || empty($password)) {
        $error_msg = 'Please provide both your email address and password.';
    } else {
        try {
            $stmt = $pdo->prepare("SELECT * FROM artists WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $artist = $stmt->fetch();

            if ($artist && !empty($artist['password_hash']) && password_verify($password, $artist['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['artist_logged_in'] = true;
                $_SESSION['artist_id'] = $artist['artist_id'];
                $_SESSION['artist_name'] = $artist['name'];
                $_SESSION['artist_email'] = $artist['email'];

                header('Location: dashboard.php');
                exit;
            } else {
                $error_msg = 'Invalid email or password. Please verify your credentials or register a new profile.';
            }
        } catch (PDOException $e) {
            $error_msg = 'Database error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Artist Login — ArtSpotlight</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-body">

<div class="login-card" style="max-width: 460px;">
  <div style="margin-bottom: 24px;">
    <a href="../index.php">
      <img src="../assets/images/logo.svg" alt="ArtSpotlight" style="height: 48px;">
    </a>
    <h2 style="font-size: 22px; color: #1e113a; margin-top: 12px; font-weight: 700;">Artist Portal Login</h2>
    <p style="font-size: 13px; color: #64748b;">Manage your portfolio, update biography, skills, and contact details</p>
  </div>

  <?php if (!empty($error_msg)): ?>
    <div class="alert alert-error" style="text-align: left;"><?php echo sanitize($error_msg); ?></div>
  <?php endif; ?>

  <?php if (!empty($success_msg)): ?>
    <div class="alert alert-success" style="text-align: left;"><?php echo sanitize($success_msg); ?></div>
  <?php endif; ?>

  <form action="login.php" method="POST" style="text-align: left;">
    <div class="form-group">
      <label class="form-label">Artist Email Address</label>
      <input type="email" name="email" class="form-control" required placeholder="e.g. aarav.sharma.booking@gmail.com" autofocus>
    </div>

    <div class="form-group">
      <label class="form-label">Password</label>
      <input type="password" name="password" class="form-control" required placeholder="••••••••">
    </div>

    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
      Sign In to Artist Portal &rarr;
    </button>
  </form>

  <div style="margin-top: 24px; padding-top: 18px; border-top: 1px solid #e2e8f0; font-size: 13px; color: #64748b;">
    <p style="margin-bottom: 10px;">
      Don't have an artist account yet? <br>
      <a href="register.php" style="color: #7c3aed; font-weight: 700;">Join as an Artist (Register Free) &rarr;</a>
    </p>

    <div style="background: #f8fafc; border-radius: 8px; padding: 10px; margin-top: 12px; font-size: 12px; text-align: left; color: #475569;">
      <strong>Sample Artist Demo Credentials:</strong><br>
      Email: <code>aarav.sharma.booking@gmail.com</code><br>
      Password: <code>artist123</code>
    </div>

    <div style="margin-top: 14px;">
      <a href="../index.php" style="color: #64748b;">&larr; Return to Public Website</a>
      &bull;
      <a href="../admin/login.php" style="color: #64748b;">Admin Login</a>
    </div>
  </div>
</div>

</body>
</html>
