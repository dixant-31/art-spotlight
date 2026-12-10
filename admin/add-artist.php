<?php
/**
 * ArtSpotlight — Add New Artist (Admin CRUD Create)
 * File: admin/add-artist.php
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';

$error_msg = '';
$categories = get_categories();

// Form default values
$name = '';
$category = '';
$biography = '';
$skills = '';
$experience = '';
$social_link = '';
$contact_info = '';
$artist_email = '';
$artist_password = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? 'Mumbai, India');
    $biography = trim($_POST['biography'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    $experience = trim($_POST['experience'] ?? '');
    $social_link = trim($_POST['social_link'] ?? '');
    $contact_info = trim($_POST['contact_info'] ?? '');
    $artist_email = trim($_POST['email'] ?? '');
    $artist_password = trim($_POST['password'] ?? '');
    $status = trim($_POST['status'] ?? 'approved');

    // Validation
    if (empty($name) || empty($category) || empty($biography) || empty($skills) || empty($experience)) {
        $error_msg = 'Please complete all required fields (Name, Category, Biography, Skills, and Experience).';
    } else {
        // Image upload handling
        $image_filename = 'placeholder.jpg';

        if (isset($_FILES['artist_image']) && $_FILES['artist_image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['artist_image'];
            $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
            $max_size = 2 * 1024 * 1024; // 2MB

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mime, $allowed_types)) {
                $error_msg = 'Invalid image format. Allowed formats: JPG, PNG, WEBP.';
            } elseif ($file['size'] > $max_size) {
                $error_msg = 'File size exceeds maximum permitted limit of 2MB.';
            } else {
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $unique_name = 'artist_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);
                $destination = __DIR__ . '/../uploads/' . $unique_name;

                if (move_uploaded_file($file['tmp_name'], $destination)) {
                    $image_filename = $unique_name;
                } else {
                    $error_msg = 'Failed to upload image. Please check directory permissions.';
                }
            }
        } elseif (!empty($_POST['custom_image_url'])) {
            // Optional direct URL input (for demos)
            $image_filename = trim($_POST['custom_image_url']);
        }

        if (empty($error_msg)) {
            // Hash password if artist login credentials provided
            $hashed_password = !empty($artist_password) ? password_hash($artist_password, PASSWORD_BCRYPT) : null;
            $email_val = !empty($artist_email) ? $artist_email : (!empty($contact_info) && filter_var($contact_info, FILTER_VALIDATE_EMAIL) ? $contact_info : null);

            try {
                $stmt = $pdo->prepare("
                    INSERT INTO artists (name, category, location, biography, skills, experience, image, social_link, contact_info, email, password_hash, status, created_at)
                    VALUES (:name, :category, :location, :biography, :skills, :experience, :image, :social_link, :contact_info, :email, :password_hash, :status, NOW())
                ");
                $stmt->execute([
                    ':name' => $name,
                    ':category' => $category,
                    ':location' => $location,
                    ':biography' => $biography,
                    ':skills' => $skills,
                    ':experience' => $experience,
                    ':image' => $image_filename,
                    ':social_link' => $social_link,
                    ':contact_info' => $contact_info,
                    ':email' => $email_val,
                    ':password_hash' => $hashed_password,
                    ':status' => in_array($status, ['approved', 'pending', 'suspended']) ? $status : 'approved'
                ]);

                set_flash_message('success', "Artist '{$name}' was successfully added to the database!");
                header('Location: manage-artists.php');
                exit;
            } catch (PDOException $e) {
                $error_msg = 'Database insertion failed: ' . $e->getMessage();
            }
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Add Artist — ArtSpotlight Admin</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-layout">
  <!-- Sidebar -->
  <aside class="admin-sidebar">
    <div class="admin-brand">
      <h2>Art<span style="color:#a855f7;">Spotlight</span></h2>
      <p>CONTROL PANEL</p>
    </div>

    <ul class="admin-menu">
      <li class="admin-menu-item"><a href="dashboard.php"><span>📊</span> Dashboard</a></li>
      <li class="admin-menu-item"><a href="manage-artists.php"><span>👥</span> Manage Artists</a></li>
      <li class="admin-menu-item"><a href="add-artist.php" class="active"><span>➕</span> Add New Artist</a></li>
      <li class="admin-menu-item"><a href="../index.php" target="_blank"><span>🌐</span> View Public Site</a></li>
    </ul>

    <div class="admin-footer-btn">
      <div style="font-size: 13px; color: #94a3b8; margin-bottom: 10px;">
        Signed in as: <strong style="color:#fff;"><?php echo sanitize($_SESSION['admin_username'] ?? 'admin'); ?></strong>
      </div>
      <a href="logout.php" class="btn btn-secondary" style="width: 100%; padding: 8px 12px; font-size: 13px;">Sign Out</a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="admin-main">
    <header class="admin-topbar">
      <div>
        <h1 style="font-size: 22px; color: #1e113a; font-weight: 700;">Add New Artist Record</h1>
        <p style="font-size: 13px; color: #64748b;">Insert a new talent entry into the MySQL database</p>
      </div>
      <a href="manage-artists.php" class="btn btn-outline" style="padding: 8px 16px;">&larr; Back to List</a>
    </header>

    <div class="admin-content">
      <?php if (!empty($error_msg)): ?>
        <div class="alert alert-error"><?php echo sanitize($error_msg); ?></div>
      <?php endif; ?>

      <div class="form-card">
        <form action="add-artist.php" method="POST" enctype="multipart/form-data">
          <!-- Artist Name -->
          <div class="form-group">
            <label class="form-label">Full Name *</label>
            <input type="text" name="name" class="form-control" required value="<?php echo sanitize($name); ?>" placeholder="e.g. Johnathan Miller">
          </div>

          <!-- Category -->
          <div class="form-group">
            <label class="form-label">Category *</label>
            <select name="category" class="form-control" required>
              <option value="">-- Select Category --</option>
              <?php foreach ($categories as $cat): ?>
                <option value="<?php echo sanitize($cat); ?>" <?php echo ($category === $cat) ? 'selected' : ''; ?>>
                  <?php echo sanitize($cat); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Location -->
          <div class="form-group">
            <label class="form-label">Location / City &amp; Country</label>
            <input type="text" name="location" class="form-control" value="<?php echo sanitize($location ?? 'Mumbai, India'); ?>" placeholder="e.g. Mumbai, India or Florence, Italy">
          </div>

          <!-- Status -->
          <div class="form-group">
            <label class="form-label">Profile Status</label>
            <select name="status" class="form-control">
              <option value="approved" selected>Approved (Visible immediately in directory)</option>
              <option value="pending">Pending Review (Awaiting verification)</option>
              <option value="suspended">Suspended (Hidden from directory)</option>
            </select>
          </div>

          <!-- Experience -->
          <div class="form-group">
            <label class="form-label">Experience *</label>
            <input type="text" name="experience" class="form-control" required value="<?php echo sanitize($experience); ?>" placeholder="e.g. 5+ Years / National Awardee">
          </div>

          <!-- Skills -->
          <div class="form-group">
            <label class="form-label">Skills &amp; Specialties * (Comma separated)</label>
            <input type="text" name="skills" class="form-control" required value="<?php echo sanitize($skills); ?>" placeholder="e.g. Oil Painting, Canvas Murals, Portraiture">
            <small style="color: #64748b; font-size: 12px;">Enter comma-separated specialties</small>
          </div>

          <!-- Biography -->
          <div class="form-group">
            <label class="form-label">Biography *</label>
            <textarea name="biography" class="form-control" required placeholder="Describe the artist's creative journey, notable performances, and background..."><?php echo sanitize($biography); ?></textarea>
          </div>

          <!-- Image Upload -->
          <div class="form-group">
            <label class="form-label">Artist Photograph (JPG, PNG, WEBP - Max 2MB)</label>
            <input type="file" name="artist_image" id="artist_image" class="form-control" accept="image/jpeg,image/png,image/webp">
            <div id="image_preview_box" style="margin-top: 12px; display: none;">
              <small style="color:#64748b; display:block; margin-bottom:4px;">Selected Image Preview:</small>
              <img id="image_preview" src="" alt="Preview" style="width: 100px; height: 100px; object-fit: cover; border-radius: 8px; border: 2px solid #e2e8f0;">
            </div>
            <div style="margin-top: 8px;">
              <label style="font-size: 12px; color: #64748b;">Or paste an image URL directly:</label>
              <input type="url" name="custom_image_url" class="form-control" placeholder="https://images.unsplash.com/photo-..." style="font-size: 12px;">
            </div>
          </div>

          <!-- Artist Portal Credentials (Optional) -->
          <div style="background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 8px; padding: 16px; margin-bottom: 20px;">
            <h4 style="color: #6b21a8; font-size: 14px; margin-bottom: 8px;">★ Artist Self-Login Account (Optional)</h4>
            <p style="font-size: 12px; color: #64748b; margin-bottom: 12px;">Allow this artist to log into their own portal at <code>artist/login.php</code> to edit their profile.</p>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
              <div>
                <label class="form-label" style="font-size: 12px;">Login Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo sanitize($artist_email); ?>" placeholder="artist@example.com">
              </div>
              <div>
                <label class="form-label" style="font-size: 12px;">Password</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••">
              </div>
            </div>
          </div>

          <!-- Social Link -->
          <div class="form-group">
            <label class="form-label">Social Media URL</label>
            <input type="url" name="social_link" class="form-control" value="<?php echo sanitize($social_link); ?>" placeholder="https://instagram.com/username">
          </div>

          <!-- Public Contact Info -->
          <div class="form-group">
            <label class="form-label">Public Contact Details (Email or Phone)</label>
            <input type="text" name="contact_info" class="form-control" value="<?php echo sanitize($contact_info); ?>" placeholder="artist.booking@gmail.com / +1-555-0199">
          </div>

          <div style="display: flex; gap: 12px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="flex-grow: 1;">
              Save Artist to Database
            </button>
            <a href="manage-artists.php" class="btn btn-outline">Cancel</a>
          </div>
        </form>
      </div>
    </div>
  </main>
</div>

<script src="../assets/js/script.js"></script>
</body>
</html>
