<?php
/**
 * ArtSpotlight — Artist Self-Registration
 * File: artist/register.php
 * Description: Self-service registration for creative artists.
 *              New applications enter 'pending' status for administrative review.
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/../includes/functions.php';

$error_msg = '';
$categories = get_categories();

$name = '';
$email = '';
$category = '';
$experience = '';
$skills = '';
$location = '';
$biography = '';
$social_link = '';
$contact_info = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $experience = trim($_POST['experience'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    $location = trim($_POST['location'] ?? 'Mumbai');
    $biography = trim($_POST['biography'] ?? '');
    $social_link = trim($_POST['social_link'] ?? '');
    $contact_info = trim($_POST['contact_info'] ?? '');

    if (empty($name) || empty($email) || empty($password) || empty($category) || empty($biography) || empty($skills) || empty($experience)) {
        $error_msg = 'Please complete all required fields.';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = 'Please provide a valid email address.';
    } elseif (strlen($password) < 6) {
        $error_msg = 'Password must be at least 6 characters.';
    } else {
        try {
            // Check if email already registered
            $check_stmt = $pdo->prepare("SELECT artist_id FROM artists WHERE email = :email LIMIT 1");
            $check_stmt->execute([':email' => $email]);
            if ($check_stmt->fetch()) {
                $error_msg = 'An artist with this email address already exists. Please log in.';
            } else {
                $password_hash = password_hash($password, PASSWORD_BCRYPT);
                $image_filename = 'placeholder.svg';

                // Check optional image upload
                if (isset($_FILES['artist_image']) && $_FILES['artist_image']['error'] === UPLOAD_ERR_OK) {
                    $file = $_FILES['artist_image'];
                    $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
                    if (in_array(mime_content_type($file['tmp_name']), $allowed_types) && $file['size'] <= 2 * 1024 * 1024) {
                        $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                        $unique_name = 'artist_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);
                        if (move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/' . $unique_name)) {
                            $image_filename = $unique_name;
                        }
                    }
                } elseif (!empty($_POST['custom_image_url'])) {
                    $image_filename = trim($_POST['custom_image_url']);
                }

                // Insert with status = 'pending' for administrative moderation
                $insert_stmt = $pdo->prepare("
                    INSERT INTO artists (name, email, password_hash, category, biography, skills, experience, location, image, social_link, contact_info, status, created_at)
                    VALUES (:name, :email, :password_hash, :category, :biography, :skills, :experience, :location, :image, :social_link, :contact_info, 'pending', CURRENT_TIMESTAMP)
                ");
                $insert_stmt->execute([
                    ':name' => $name,
                    ':email' => $email,
                    ':password_hash' => $password_hash,
                    ':category' => $category,
                    ':biography' => $biography,
                    ':skills' => $skills,
                    ':experience' => $experience,
                    ':location' => !empty($location) ? $location : 'Mumbai',
                    ':image' => $image_filename,
                    ':social_link' => $social_link,
                    ':contact_info' => !empty($contact_info) ? $contact_info : $email,
                ]);

                $new_id = $pdo->lastInsertId();

                // Automatically log in newly registered artist
                session_regenerate_id(true);
                $_SESSION['artist_logged_in'] = true;
                $_SESSION['artist_id'] = $new_id;
                $_SESSION['artist_name'] = $name;
                $_SESSION['artist_email'] = $email;

                header('Location: dashboard.php?welcome=1');
                exit;
            }
        } catch (PDOException $e) {
            $error_msg = 'Registration error: ' . $e->getMessage();
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Artist Registration — ArtSpotlight</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body class="login-body" style="padding: 40px 20px;">

<div class="login-card" style="max-width: 640px; text-align: left;">
  <div style="text-align: center; margin-bottom: 24px;">
    <a href="../index.php" style="text-decoration:none; display:inline-flex; align-items:center; gap:8px;">
      <div style="width:36px; height:36px; border-radius:10px; background:linear-gradient(135deg, #7c3aed, #4f46e5); color:#fde047; font-size:18px; font-weight:900; display:flex; align-items:center; justify-content:center;">✦</div>
      <span style="font-size:22px; font-weight:900; color:#0f172a;">Art<span style="color:#7c3aed;">Spotlight</span></span>
    </a>
    <h2 style="font-size: 22px; color: #1e113a; margin-top: 10px; font-weight: 800;">Artist Registration Portal</h2>
    <p style="font-size: 13px; color: #64748b;">Create your profile to access visitor analytics and booking inquiries</p>
  </div>

  <?php if (!empty($error_msg)): ?>
    <div class="alert alert-error" style="margin-bottom:16px;"><?php echo sanitize($error_msg); ?></div>
  <?php endif; ?>

  <form action="register.php" method="POST" enctype="multipart/form-data">
    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
      <div class="form-group">
        <label class="form-label">Full Stage / Artist Name *</label>
        <input type="text" name="name" class="form-control" required value="<?php echo sanitize($name); ?>" placeholder="e.g. Maya Sen">
      </div>

      <div class="form-group">
        <label class="form-label">Primary Discipline *</label>
        <select name="category" class="form-control" required>
          <option value="">-- Choose Category --</option>
          <?php foreach ($categories as $cat): ?>
            <option value="<?php echo sanitize($cat); ?>" <?php echo ($category === $cat) ? 'selected' : ''; ?>>
              <?php echo sanitize($cat); ?>
            </option>
          <?php endforeach; ?>
        </select>
      </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
      <div class="form-group">
        <label class="form-label">Email (Login ID) *</label>
        <input type="email" name="email" class="form-control" required value="<?php echo sanitize($email); ?>" placeholder="maya.sen.art@gmail.com">
      </div>

      <div class="form-group">
        <label class="form-label">Password *</label>
        <input type="password" name="password" class="form-control" required placeholder="Minimum 6 characters">
      </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
      <div class="form-group">
        <label class="form-label">Experience *</label>
        <input type="text" name="experience" class="form-control" required value="<?php echo sanitize($experience); ?>" placeholder="e.g. 5+ Years / National Exhibitor">
      </div>

      <div class="form-group">
        <label class="form-label">Primary City / Location *</label>
        <input type="text" name="location" class="form-control" required value="<?php echo sanitize($location); ?>" placeholder="e.g. Mumbai, Bangalore, Goa">
      </div>
    </div>

    <div class="form-group">
      <label class="form-label">Specialties / Key Skills *</label>
      <input type="text" name="skills" class="form-control" required value="<?php echo sanitize($skills); ?>" placeholder="e.g. Oil Canvas, Palette Knife, Murals">
    </div>

    <div class="form-group">
      <label class="form-label">Artist Biography *</label>
      <textarea name="biography" rows="4" class="form-control" required placeholder="Tell patrons and curators about your creative background, training, and performances..."><?php echo sanitize($biography); ?></textarea>
    </div>

    <div class="form-group">
      <label class="form-label">Profile Image (Upload or Web URL)</label>
      <input type="file" name="artist_image" class="form-control" accept="image/jpeg,image/png,image/webp">
      <div style="margin-top: 6px;">
        <input type="url" name="custom_image_url" class="form-control" placeholder="Or paste public image link (Unsplash, etc.)" style="font-size: 12px;">
      </div>
    </div>

    <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 14px;">
      <div class="form-group">
        <label class="form-label">Social Portfolio Link</label>
        <input type="url" name="social_link" class="form-control" value="<?php echo sanitize($social_link); ?>" placeholder="https://instagram.com/...">
      </div>

      <div class="form-group">
        <label class="form-label">Public Contact Details</label>
        <input type="text" name="contact_info" class="form-control" value="<?php echo sanitize($contact_info); ?>" placeholder="Booking phone or email">
      </div>
    </div>

    <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px; padding:12px; font-weight:800;">
      Submit Application for Verification &rarr;
    </button>
  </form>

  <div style="text-align: center; margin-top: 20px; font-size: 13px; color: #64748b;">
    Already have an account? <a href="login.php" style="color: #7c3aed; font-weight: 700;">Sign in here</a>
  </div>
</div>

</body>
</html>
