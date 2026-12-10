<?php
/**
 * ArtSpotlight — Manage Artists (CRUD Read / Action Hub)
 * File: admin/manage-artists.php
 * Description: Complete table management of all artists with status toggle (Approve/Suspend),
 *              search, discipline filter, edit, and deletion controllers.
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';

$flash = get_flash_message();

// Handle Status Toggle Action from Query Param
if (isset($_GET['toggle_status']) && isset($_GET['id'])) {
    $aid = (int)$_GET['id'];
    $target_status = ($_GET['toggle_status'] === 'suspend') ? 'suspended' : 'approved';
    try {
        $pdo->prepare("UPDATE artists SET status = :status WHERE artist_id = :id")
            ->execute([':status' => $target_status, ':id' => $aid]);
        set_flash_message('success', "Artist #{$aid} status updated to " . strtoupper($target_status));
        header('Location: manage-artists.php');
        exit;
    } catch (PDOException $e) {
        $flash = ['type' => 'error', 'message' => 'Error updating status: ' . $e->getMessage()];
    }
}

// Search & filter handling inside admin
$search = isset($_GET['search']) ? trim($_GET['search']) : '';
$category = isset($_GET['category']) ? trim($_GET['category']) : '';
$status_filter = isset($_GET['status']) ? trim($_GET['status']) : '';

$sql = "SELECT * FROM artists WHERE 1=1";
$params = [];

if (!empty($search)) {
    $sql .= " AND (name LIKE :search OR skills LIKE :search OR location LIKE :search)";
    $params[':search'] = '%' . $search . '%';
}

if (!empty($category)) {
    $sql .= " AND category = :category";
    $params[':category'] = $category;
}

if (!empty($status_filter)) {
    $sql .= " AND status = :status";
    $params[':status'] = $status_filter;
}

$sql .= " ORDER BY artist_id DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $artists = $stmt->fetchAll();
} catch (PDOException $e) {
    $artists = [];
    $flash = ['type' => 'error', 'message' => 'Error querying artists: ' . $e->getMessage()];
}

$all_categories = get_categories();
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Manage Artists — ArtSpotlight Admin</title>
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
      <li class="admin-menu-item">
        <a href="dashboard.php">
          <span>📊</span> Dashboard &amp; Desk
        </a>
      </li>
      <li class="admin-menu-item">
        <a href="manage-artists.php" class="active">
          <span>👥</span> Manage All Artists
        </a>
      </li>
      <li class="admin-menu-item">
        <a href="add-artist.php">
          <span>➕</span> Add New Artist
        </a>
      </li>
      <li class="admin-menu-item">
        <a href="../index.php" target="_blank">
          <span>🌐</span> View Public Site
        </a>
      </li>
    </ul>

    <div class="admin-footer-btn">
      <div style="font-size: 13px; color: #94a3b8; margin-bottom: 10px;">
        Signed in as: <strong style="color:#fff;"><?php echo sanitize($_SESSION['admin_username'] ?? 'admin'); ?></strong>
      </div>
      <a href="logout.php" class="btn btn-secondary" style="width: 100%; padding: 8px 12px; font-size: 13px;">
        Sign Out
      </a>
    </div>
  </aside>

  <!-- Main Content -->
  <main class="admin-main">
    <header class="admin-topbar">
      <div>
        <h1 style="font-size: 22px; color: #1e113a; font-weight: 800;">Manage Artist Records</h1>
        <p style="font-size: 13px; color: #64748b;">Browse, verify, suspend, edit, or delete artist entries</p>
      </div>
      <div>
        <a href="add-artist.php" class="btn btn-primary" style="padding: 8px 18px; font-size: 14px;">
          + Add New Artist
        </a>
      </div>
    </header>

    <div class="admin-content">
      <?php if ($flash): ?>
        <div class="alert alert-<?php echo $flash['type']; ?>" style="margin-bottom:20px;">
          <?php echo sanitize($flash['message']); ?>
        </div>
      <?php endif; ?>

      <!-- Filter Bar -->
      <div class="filter-bar" style="margin-bottom: 24px;">
        <form action="manage-artists.php" method="GET" style="display:flex; gap:12px; flex-grow:1; flex-wrap:wrap; align-items:center;">
          <input type="text" name="search" class="form-input" placeholder="Search by name, skill, or city..." value="<?php echo sanitize($search); ?>" style="flex-grow:1; min-width:200px;">
          
          <select name="category" class="form-select">
            <option value="">All Categories</option>
            <?php foreach ($all_categories as $cat): ?>
              <option value="<?php echo sanitize($cat); ?>" <?php echo ($category === $cat) ? 'selected' : ''; ?>>
                <?php echo sanitize($cat); ?>
              </option>
            <?php endforeach; ?>
          </select>

          <select name="status" class="form-select">
            <option value="">All Statuses</option>
            <option value="approved" <?php echo ($status_filter === 'approved') ? 'selected' : ''; ?>>Approved Only</option>
            <option value="pending" <?php echo ($status_filter === 'pending') ? 'selected' : ''; ?>>Pending Only</option>
            <option value="suspended" <?php echo ($status_filter === 'suspended') ? 'selected' : ''; ?>>Suspended Only</option>
          </select>

          <button type="submit" class="btn btn-primary" style="padding: 10px 18px;">Filter</button>
          <?php if (!empty($search) || !empty($category) || !empty($status_filter)): ?>
            <a href="manage-artists.php" class="btn btn-outline" style="padding: 10px 14px;">Reset</a>
          <?php endif; ?>
        </form>

        <div style="font-size: 14px; color: #64748b; font-weight: 700;">
          Total: <?php echo count($artists); ?> Artists
        </div>
      </div>

      <!-- Artists Table -->
      <div class="table-card">
        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th style="width: 70px;">ID</th>
                <th>Thumbnail &amp; Name</th>
                <th>Category</th>
                <th>Location &amp; Exp</th>
                <th>Status</th>
                <th>Views</th>
                <th style="width: 240px; text-align: right;">Moderation Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($artists)): ?>
                <?php foreach ($artists as $artist): ?>
                  <tr>
                    <td><strong>#<?php echo (int)$artist['artist_id']; ?></strong></td>
                    <td>
                      <div style="display: flex; align-items: center; gap: 12px;">
                        <img src="<?php echo get_artist_image_url($artist['image'], '../'); ?>" 
                             alt="<?php echo sanitize($artist['name']); ?>" 
                             class="table-thumb">
                        <div>
                          <strong style="color: #1e113a; font-size: 15px;"><?php echo sanitize($artist['name']); ?></strong>
                          <div style="font-size: 12px; color: #64748b; max-width: 240px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                            <?php echo sanitize($artist['skills']); ?>
                          </div>
                        </div>
                      </div>
                    </td>
                    <td>
                      <span style="background: #ede9fe; color: #5b21b6; padding: 4px 10px; border-radius: 9999px; font-size: 12px; font-weight: 700;">
                        <?php echo sanitize($artist['category']); ?>
                      </span>
                    </td>
                    <td>
                      <div>📍 <?php echo sanitize($artist['location'] ?? 'Mumbai'); ?></div>
                      <small style="color:#64748b;"><?php echo sanitize($artist['experience']); ?></small>
                    </td>
                    <td>
                      <?php if ($artist['status'] === 'approved'): ?>
                        <span style="background:#d1fae5; color:#065f46; padding:3px 8px; border-radius:9999px; font-size:11px; font-weight:700;">Approved</span>
                      <?php elseif ($artist['status'] === 'pending'): ?>
                        <span style="background:#fef3c7; color:#92400e; padding:3px 8px; border-radius:9999px; font-size:11px; font-weight:700;">Pending</span>
                      <?php elseif ($artist['status'] === 'suspended'): ?>
                        <span style="background:#fee2e2; color:#991b1b; padding:3px 8px; border-radius:9999px; font-size:11px; font-weight:700;">Suspended</span>
                      <?php else: ?>
                        <span style="color:#64748b; font-size:12px;"><?php echo sanitize($artist['status']); ?></span>
                      <?php endif; ?>
                    </td>
                    <td>👁️ <?php echo number_format((int)$artist['views_count']); ?></td>
                    <td style="text-align: right;">
                      <div class="action-buttons" style="justify-content: flex-end;">
                        <!-- Status Toggle Button -->
                        <?php if ($artist['status'] === 'approved'): ?>
                          <a href="manage-artists.php?toggle_status=suspend&id=<?php echo (int)$artist['artist_id']; ?>" 
                             onclick="return confirm('Suspend artist <?php echo addslashes($artist['name']); ?>? They will be hidden from the directory.');"
                             class="btn btn-sm" 
                             style="background:#fef2f2; color:#dc2626; border:1px solid #fecaca; font-weight:700;"
                             title="Suspend Artist">
                            Suspend
                          </a>
                        <?php else: ?>
                          <a href="manage-artists.php?toggle_status=approve&id=<?php echo (int)$artist['artist_id']; ?>" 
                             class="btn btn-sm" 
                             style="background:#ecfdf5; color:#059669; border:1px solid #a7f3d0; font-weight:700;"
                             title="Approve / Restore Artist">
                            Approve
                          </a>
                        <?php endif; ?>

                        <a href="edit-artist.php?id=<?php echo (int)$artist['artist_id']; ?>" class="btn btn-sm btn-edit">
                          Edit
                        </a>
                        <a href="delete-artist.php?id=<?php echo (int)$artist['artist_id']; ?>" 
                           class="btn btn-sm btn-danger confirm-delete"
                           data-name="<?php echo sanitize($artist['name']); ?>">
                          Delete
                        </a>
                      </div>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="7" style="text-align: center; color: #64748b; padding: 40px;">
                    No artists found matching your criteria.
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>
    </div>
  </main>
</div>

<script src="../assets/js/script.js"></script>
</body>
</html>
