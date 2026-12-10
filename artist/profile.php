<?php
/**
 * ArtSpotlight — Artist Self-Profile Editor
 * File: artist/profile.php
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';

$artist_id = $_SESSION['artist_id'];
$error_msg = '';
$success_msg = '';

$categories = get_categories();

// Fetch artist data
try {
    $stmt = $pdo->prepare("SELECT * FROM artists WHERE artist_id = :id LIMIT 1");
    $stmt->execute([':id' => $artist_id]);
    $artist = $stmt->fetch();

    if (!$artist) {
        die("Artist not found.");
    }
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = trim($_POST['name'] ?? '');
    $category = trim($_POST['category'] ?? '');
    $location = trim($_POST['location'] ?? 'Mumbai, India');
    $biography = trim($_POST['biography'] ?? '');
    $skills = trim($_POST['skills'] ?? '');
    $experience = trim($_POST['experience'] ?? '');
    $social_link = trim($_POST['social_link'] ?? '');
    $contact_info = trim($_POST['contact_info'] ?? '');
    $password = trim($_POST['password'] ?? '');

    if (empty($name) || empty($category) || empty($biography) || empty($skills) || empty($experience)) {
        $error_msg = 'Please complete all required fields.';
    } else {
        $image_filename = $artist['image'];

        // File upload
        if (isset($_FILES['artist_image']) && $_FILES['artist_image']['error'] === UPLOAD_ERR_OK) {
            $file = $_FILES['artist_image'];
            $allowed_types = ['image/jpeg', 'image/png', 'image/webp'];
            if (in_array(mime_content_type($file['tmp_name']), $allowed_types) && $file['size'] <= 2 * 1024 * 1024) {
                $ext = pathinfo($file['name'], PATHINFO_EXTENSION);
                $unique_name = 'artist_' . time() . '_' . bin2hex(random_bytes(4)) . '.' . strtolower($ext);
                if (move_uploaded_file($file['tmp_name'], __DIR__ . '/../uploads/' . $unique_name)) {
                    $image_filename = $unique_name;
                }
            } else {
                $error_msg = 'Invalid image format or size exceeds 2MB.';
            }
        } elseif (!empty($_POST['custom_image_url'])) {
            $image_filename = trim($_POST['custom_image_url']);
        }

        if (empty($error_msg)) {
            try {
                if (!empty($password)) {
                    $password_hash = password_hash($password, PASSWORD_BCRYPT);
                    $up_stmt = $pdo->prepare("
                        UPDATE artists 
                        SET name = :name, category = :category, location = :location, biography = :biography, 
                            skills = :skills, experience = :experience, image = :image, 
                            social_link = :social_link, contact_info = :contact_info,
                            password_hash = :password_hash, updated_at = NOW()
                        WHERE artist_id = :id
                    ");
                    $up_stmt->execute([
                        ':name' => $name,
                        ':category' => $category,
                        ':location' => $location,
                        ':biography' => $biography,
                        ':skills' => $skills,
                        ':experience' => $experience,
                        ':image' => $image_filename,
                        ':social_link' => $social_link,
                        ':contact_info' => $contact_info,
                        ':password_hash' => $password_hash,
                        ':id' => $artist_id,
                    ]);
                } else {
                    $up_stmt = $pdo->prepare("
                        UPDATE artists 
                        SET name = :name, category = :category, location = :location, biography = :biography, 
                            skills = :skills, experience = :experience, image = :image, 
                            social_link = :social_link, contact_info = :contact_info,
                            updated_at = NOW()
                        WHERE artist_id = :id
                    ");
                    $up_stmt->execute([
                        ':name' => $name,
                        ':category' => $category,
                        ':location' => $location,
                        ':biography' => $biography,
                        ':skills' => $skills,
                        ':experience' => $experience,
                        ':image' => $image_filename,
                        ':social_link' => $social_link,
                        ':contact_info' => $contact_info,
                        ':id' => $artist_id,
                    ]);
                }

                $_SESSION['artist_name'] = $name;
                $success_msg = 'Your artist profile has been successfully updated!';

                // Refresh data
                $stmt->execute([':id' => $artist_id]);
                $artist = $stmt->fetch();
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
  <title>Edit My Profile — ArtSpotlight Artist Portal</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-layout">
  <!-- Sidebar -->
  <aside class="admin-sidebar" style="background-color: #1f143d;">
    <div class="admin-brand">
      <h2>Art<span style="color:#f59e0b;">Spotlight</span></h2>
      <p>ARTIST PORTAL</p>
    </div>

    <ul class="admin-menu">
      <li class="admin-menu-item"><a href="dashboard.php"><span>✨</span> My Overview</a></li>
      <li class="admin-menu-item"><a href="profile.php" class="active"><span>✏️</span> Edit My Profile</a></li>
      <li class="admin-menu-item"><a href="../artist-details.php?id=<?php echo (int)$artist_id; ?>" target="_blank"><span>👁️</span> View Live Public Page</a></li>
      <li class="admin-menu-item"><a href="../index.php" target="_blank"><span>🌐</span> Explore ArtSpotlight</a></li>
    </ul>

    <div class="admin-footer-btn">
      <div style="font-size: 13px; color: #cbd5e1; margin-bottom: 8px;">
        Artist: <strong style="color:#fff;"><?php echo sanitize($artist['name']); ?></strong>
      </div>
      <a href="logout.php" class="btn btn-secondary" style="width: 100%; padding: 8px 12px; font-size: 13px;">Sign Out</a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="admin-main">
    <header class="admin-topbar">
      <div>
        <h1 style="font-size: 22px; color: #1e113a; font-weight: 700;">Edit Profile Information</h1>
        <p style="font-size: 13px; color: #64748b;">Keep your biography, skills, and portfolio picture up to date</p>
      </div>
      <a href="dashboard.php" class="btn btn-outline" style="padding: 8px 16px;">&larr; Back to Dashboard</a>
    </header>

    <div class="admin-content">
      <?php if (!empty($success_msg)): ?>
        <div class="alert alert-success"><?php echo sanitize($success_msg); ?></div>
      <?php endif; ?>

      <?php if (!empty($error_msg)): ?>
        <div class="alert alert-error"><?php echo sanitize($error_msg); ?></div>
      <?php endif; ?>

      <div class="form-card">
        <form action="profile.php" method="POST" enctype="multipart/form-data">
          <div class="form-group">
            <label class="form-label">Stage / Artist Name *</label>
            <input type="text" name="name" class="form-control" required value="<?php echo sanitize($artist['name']); ?>">
          </div>

          <div class="form-group">
            <label class="form-label">Artistic Discipline / Category *</label>
            <select name="category" class="form-control" required>
              <?php foreach ($categories as $cat): ?>
                <option value="<?php echo sanitize($cat); ?>" <?php echo ($artist['category'] === $cat) ? 'selected' : ''; ?>>
                  <?php echo sanitize($cat); ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>

          <div class="form-group">
            <label class="form-label">Location / City &amp; Country</label>
            <input type="text" name="location" class="form-control" value="<?php echo sanitize($artist['location'] ?? 'Mumbai, India'); ?>" placeholder="e.g. Mumbai, India or New York, USA">
          </div>

          <div class="form-group">
            <label class="form-label">Experience *</label>
            <input type="text" name="experience" class="form-control" required value="<?php echo sanitize($artist['experience']); ?>">
          </div>

          <div class="form-group">
            <label class="form-label">Specialties &amp; Skills * (Comma separated)</label>
            <input type="text" name="skills" class="form-control" required value="<?php echo sanitize($artist['skills']); ?>">
          </div>

          <div class="form-group">
            <label class="form-label">Biography *</label>
            <textarea name="biography" class="form-control" required><?php echo sanitize($artist['biography']); ?></textarea>
          </div>

          <div class="form-group">
            <label class="form-label">Current Photograph</label>
            <div style="display: flex; align-items: center; gap: 16px; margin-bottom: 10px;">
              <img src="<?php echo get_artist_image_url($artist['image'], '../'); ?>" alt="Current" style="width: 80px; height: 80px; object-fit: cover; border-radius: 8px; border: 1px solid #cbd5e1;">
              <span style="font-size: 13px; color: #64748b;">Upload a new image below to update your picture</span>
            </div>

            <input type="file" name="artist_image" class="form-control" accept="image/jpeg,image/png,image/webp">
            <div style="margin-top: 6px;">
              <input type="url" name="custom_image_url" class="form-control" value="<?php echo filter_var($artist['image'], FILTER_VALIDATE_URL) ? sanitize($artist['image']) : ''; ?>" placeholder="Or paste image URL" style="font-size: 12px;">
            </div>
          </div>

          <div class="form-group">
            <label class="form-label">Social Profile URL</label>
            <input type="url" name="social_link" class="form-control" value="<?php echo sanitize($artist['social_link']); ?>" placeholder="https://instagram.com/...">
          </div>

          <div class="form-group">
            <label class="form-label">Public Contact Information</label>
            <input type="text" name="contact_info" class="form-control" value="<?php echo sanitize($artist['contact_info']); ?>" placeholder="Email or Phone">
          </div>

          <div class="form-group">
            <label class="form-label">Change Password (leave empty to keep unchanged)</label>
            <input type="password" name="password" class="form-control" placeholder="••••••••">
          </div>

          <button type="submit" class="btn btn-primary" style="width: 100%; margin-top: 10px;">
            Save &amp; Update My Profile
          </button>
        </form>
      </div>
    </div>
  </main>
</div>

</body>
</html>
