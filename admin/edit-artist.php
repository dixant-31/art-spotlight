<?php
/**
 * ArtSpotlight — Edit Artist (Admin CRUD Update)
 * File: admin/edit-artist.php
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';

$artist_id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;

if (!$artist_id) {
    set_flash_message('error', 'Invalid artist identifier.');
    header('Location: manage-artists.php');
    exit;
}

// Fetch current artist data
try {
    $stmt = $pdo->prepare("SELECT * FROM artists WHERE artist_id = :id LIMIT 1");
    $stmt->execute([':id' => $artist_id]);
    $artist = $stmt->fetch();

    if (!$artist) {
        set_flash_message('error', 'Artist record not found in database.');
        header('Location: manage-artists.php');
        exit;
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

$error_msg = '';
$categories = get_categories();

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? 'Mumbai, India');
    $biography = trim($_POST['biography'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    $experience = trim($_POST['experience'] ?? '');
    $social_link = trim($_POST['social_link'] ?? '');
    $contact_info = trim($_POST['contact_info'] ?? '');
    $email = trim($_POST['email'] ?? '');
    $password = trim($_POST['password'] ?? '');
    $status = trim($_POST['status'] ?? 'approved');
    if (!in_array($status, ['approved', 'pending', 'suspended'])) {
        $status = 'approved';
    }

    if (empty($name) || empty($category) || empty($biography) || empty($skills) || empty($experience)) {
        $error_msg = 'Please fill all required fields.';
    } else {
        $image_filename = $artist['image'];

        // If new file uploaded
        if (isset($_FILES['artist_image']) && $_FILES['artist_image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['artist_image'];
            $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
            $max_size = 2 * 1024 * 1024;

            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $file['tmp_name']);
            finfo_close($finfo);

            if (!in_array($mime, $allowed_types)) {
                $error_msg = 'Invalid image type. Please upload JPG, PNG, or WEBP.';
            } elseif ($file['size'] > $max_size) {
                $error_msg = 'Image file size cannot exceed 2MB.';
            } else {
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $unique_name = 'artist_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);
                $destination = __DIR__ . '/../uploads/' . $unique_name;

                if (move_uploaded_file($file['tmp_name'], $destination)) {
                    $image_filename = $unique_name;
                } else {
                    $error_msg = 'Image upload failed. Check folder permissions.';
                }
            }
        } elseif (!empty($_POST['custom_image_url'])) {
            $image_filename = trim($_POST['custom_image_url']);
        }

        if (empty($error_msg)) {
            try {
                // If new password provided, update password_hash
                if (!empty($password)) {
                    $password_hash = password_hash($password, PASSWORD_BCRYPT);
                    $stmt = $pdo->prepare("
                        UPDATE artists 
                        SET name = :name, category = :category, location = :location, biography = :biography, 
                            skills = :skills, experience = :experience, image = :image, 
                            social_link = :social_link, contact_info = :contact_info,
                            email = :email, password_hash = :password_hash, status = :status, updated_at = NOW()
                        WHERE artist_id = :id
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
                        ':email' => !empty($email) ? $email : null,
                        ':password_hash' => $password_hash,
                        ':status' => $status,
                        ':id' => $artist_id,
                    ]);
                } else {
                    $stmt = $pdo->prepare("
                        UPDATE artists 
                        SET name = :name, category = :category, location = :location, biography = :biography, 
                            skills = :skills, experience = :experience, image = :image, 
                            social_link = :social_link, contact_info = :contact_info,
                            email = :email, status = :status, updated_at = NOW()
                        WHERE artist_id = :id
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
                        ':email' => !empty($email) ? $email : null,
                        ':status' => $status,
                        ':id' => $artist_id,
                    ]);
                }

                set_flash_message('success', "Artist profile for '{$name}' was successfully updated!");
                header('Location: manage-artists.php');
                exit;
            } catch (PDOException $e) {
                $error_msg = 'Update failed: ' . $e->getMessage();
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
  <title>Edit Artist — ArtSpotlight Admin</title>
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
      <li class="admin-menu-item"><a href="manage-artists.php" class="active"><span>👥</span> Manage Artists</a></li>
      <li class="admin-menu-item"><a href="add-artist.php"><span>➕</span> Add New Artist</a></li>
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
        <h1 style="font-size: 22px; color: #1e113a; font-weight: 700;">Edit Artist: <?php echo sanitize($artist['name']); ?></h1>
        <p style="font-size: 13px; color: #64748b;">Update record details for Artist #<?php echo (int)$artist_id; ?></p>
      </div>
      <a href="manage-artists.php" class="btn btn-outline" style="padding: 8px 16px;">&larr; Back to List</a>
    </header>

    <div class="admin-content">
      <?php if (!empty($error_msg)): ?>
        <div class="alert alert-error"><?php echo sanitize($error_msg); ?></div>
      <?php endif; ?>

      <div class="form-card">
        <form action="edit-artist.php?id=<?php echo (int)$artist_id; ?>" method="POST" enctype="multipart/form-data">
          <!-- Artist Name -->
          <div class="form-group">
            <label class="form-label">Full Name *</label>
            <input type="text" name="name" class="form-control" required value="<?php echo sanitize($artist['name']); ?>">
          </div>

          <!-- Category -->
          <div class="form-group">
            <label class="form-label">Category *</label>
            <select name="category" class="form-control" required>
              <?php foreach ($categories as $cat): ?>
                <option value="<?php echo sanitize($cat); ?>" <?php echo ($artist['category'] === $cat) ? 'selected' : ''; ?>>
                  <?php echo sanitize($cat); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <!-- Location -->
          <div class="form-group">
            <label class="form-label">Location / City &amp; Country</label>
            <input type="text" name="location" class="form-control" value="<?php echo sanitize($artist['location'] ?? 'Mumbai, India'); ?>" placeholder="e.g. Mumbai, India or Berlin, Germany">
          </div>

          <!-- Profile Status -->
          <div class="form-group">
            <label class="form-label">Account &amp; Directory Status</label>
            <select name="status" class="form-control">
              <option value="approved" <?php echo ($artist['status'] === 'approved') ? 'selected' : ''; ?>>Approved (Active &amp; Visible to Curators)</option>
              <option value="pending" <?php echo ($artist['status'] === 'pending') ? 'selected' : ''; ?>>Pending Review (Awaiting Admin Decision)</option>
              <option value="suspended" <?php echo ($artist['status'] === 'suspended') ? 'selected' : ''; ?>>Suspended (Blocked due to violation/report)</option>
            </select>
          </div>

          <!-- Experience -->
          <div class="form-group">
            <label class="form-label">Experience *</label>
            <input type="text" name="experience" class="form-control" required value="<?php echo sanitize($artist['experience']); ?>">
          </div>

          <!-- Skills -->
          <div class="form-group">
            <label class="form-label">Skills &amp; Specialties * (Comma separated)</label>
            <input type="text" name="skills" class="form-control" required value="<?php echo sanitize($artist['skills']); ?>">
          </div>

          <!-- Biography -->
          <div class="form-group">
            <label class="form-label">Biography *</label>
            <textarea name="biography" class="form-control" required><?php echo sanitize($artist['biography']); ?></textarea>
          </div>

          <!-- Image -->
          <div class="form-group">
            <label class="form-label">Current Photograph</label>
            <div style="margin-bottom: 12px; display: flex; align-items: center; gap: 16px;">
              <img src="<?php echo get_artist_image_url($artist['image'], '../'); ?>" alt="Current" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1;">
              <span style="font-size: 13px; color: #64748b;">Leave file upload empty to keep this photo</span>
            </div>

            <label class="form-label">Upload New Photo (JPG, PNG, WEBP - Max 2MB)</label>
            <input type="file" name="artist_image" id="artist_image" class="form-control" accept="image/jpeg,image/png,image/webp">
            <div id="image_preview_box" style="margin-top: 10px; display: none;">
              <img id="image_preview" src="" alt="New Preview" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px;">
            </div>

            <div style="margin-top: 8px;">
              <label style="font-size: 12px; color: #64748b;">Or update image URL directly:</label>
              <input type="url" name="custom_image_url" class="form-control" value="<?php echo filter_var($artist['image'], FILTER_VALIDATE_URL) ? sanitize($artist['image']) : ''; ?>" placeholder="https://..." style="font-size: 12px;">
            </div>
          </div>

          <!-- Artist Portal Credentials -->
          <div style="background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 8px; padding: 16px; margin-bottom: 20px;">
            <h4 style="color: #6b21a8; font-size: 14px; margin-bottom: 6px;">★ Artist Self-Login Credentials</h4>
            <p style="font-size: 12px; color: #64748b; margin-bottom: 10px;">Used by this artist to log into <code>artist/login.php</code></p>
            <div style="display: grid; grid-template-columns: 1fr 1fr; gap: 12px;">
              <div>
                <label class="form-label" style="font-size: 12px;">Artist Email</label>
                <input type="email" name="email" class="form-control" value="<?php echo sanitize($artist['email'] ?? ''); ?>" placeholder="artist@example.com">
              </div>
              <div>
                <label class="form-label" style="font-size: 12px;">New Password (leave blank to keep current)</label>
                <input type="password" name="password" class="form-control" placeholder="••••••••">
              </div>
            </div>
          </div>

          <!-- Social Link -->
          <div class="form-group">
            <label class="form-label">Social Media Profile Link</label>
            <input type="url" name="social_link" class="form-control" value="<?php echo sanitize($artist['social_link']); ?>">
          </div>

          <!-- Public Contact Info -->
          <div class="form-group">
            <label class="form-label">Public Contact Information</label>
            <input type="text" name="contact_info" class="form-control" value="<?php echo sanitize($artist['contact_info']); ?>">
          </div>

          <div style="display: flex; gap: 12px; margin-top: 30px;">
            <button type="submit" class="btn btn-primary" style="flex-grow: 1;">
              Update Artist Record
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
