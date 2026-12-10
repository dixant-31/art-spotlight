<?php
/**
 * ArtSpotlight — Artist Personal Dashboard
 * File: artist/dashboard.php
 * Description: Real-time artist portal with "Who Saw My Profile" viewer analytics,
 *              time-to-time updates broadcaster, booking inquiry inbox, and status tracking.
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';

$artist_id = (int)$_SESSION['artist_id'];
$flash_success = null;
$flash_error = null;

// Handle New Time-to-Time Update Post
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'post_update') {
    $title = trim($_POST['title'] ?? '');
    $tag = trim($_POST['tag'] ?? 'Announcement');
    $content = trim($_POST['content'] ?? '');
    $date = trim($_POST['date'] ?? date('Y-m-d'));

    if (!empty($title) && !empty($content)) {
        try {
            $up_stmt = $pdo->prepare("INSERT INTO artist_updates (artist_id, title, content, tag, date, created_at) 
                                      VALUES (:aid, :title, :content, :tag, :date, CURRENT_TIMESTAMP)");
            $up_stmt->execute([
                ':aid' => $artist_id,
                ':title' => $title,
                ':content' => $content,
                ':tag' => $tag,
                ':date' => $date,
            ]);
            $flash_success = "Broadcast posted successfully! It is now live on your profile and the homepage feed.";
        } catch (PDOException $e) {
            $flash_error = "Could not post broadcast: " . $e->getMessage();
        }
    } else {
        $flash_error = "Please fill in title and content.";
    }
}

// Fetch Artist Profile
try {
    $stmt = $pdo->prepare("SELECT * FROM artists WHERE artist_id = :id LIMIT 1");
    $stmt->execute([':id' => $artist_id]);
    $artist = $stmt->fetch();

    if (!$artist) {
        die("Artist record not found in database.");
    }

    // Fetch Visitor History (Who saw my profile)
    $views_stmt = $pdo->prepare("SELECT * FROM profile_views_log WHERE artist_id = :id ORDER BY viewed_at DESC LIMIT 8");
    $views_stmt->execute([':id' => $artist_id]);
    $visitor_logs = $views_stmt->fetchAll();

    // Fetch Artist Updates
    $updates_stmt = $pdo->prepare("SELECT * FROM artist_updates WHERE artist_id = :id ORDER BY date DESC, update_id DESC");
    $updates_stmt->execute([':id' => $artist_id]);
    $my_updates = $updates_stmt->fetchAll();

    // Fetch Inquiries Inbox
    $inq_stmt = $pdo->prepare("SELECT * FROM artist_inquiries WHERE artist_id = :id ORDER BY created_at DESC LIMIT 6");
    $inq_stmt->execute([':id' => $artist_id]);
    $inquiries = $inq_stmt->fetchAll();
} catch (PDOException $e) {
    die("Database error: " . $e->getMessage());
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Artist Dashboard — ArtSpotlight</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-layout">
  <!-- Sidebar -->
  <aside class="admin-sidebar" style="background-color: #1f143d;">
    <div class="admin-brand">
      <h2>Art<span style="color:#f59e0b;">Spotlight</span></h2>
      <p>ARTIST CREATOR PORTAL</p>
    </div>

    <ul class="admin-menu">
      <li class="admin-menu-item">
        <a href="dashboard.php" class="active">
          <span>📊</span> Overview &amp; Analytics
        </a>
      </li>
      <li class="admin-menu-item">
        <a href="profile.php">
          <span>✏️</span> Edit My Profile
        </a>
      </li>
      <li class="admin-menu-item">
        <a href="../artist-details.php?id=<?php echo (int)$artist_id; ?>" target="_blank">
          <span>👁️</span> Public Profile Page
        </a>
      </li>
      <li class="admin-menu-item">
        <a href="../index.php" target="_blank">
          <span>🌐</span> Explore ArtSpotlight
        </a>
      </li>
    </ul>

    <div class="admin-footer-btn">
      <div style="font-size: 13px; color: #cbd5e1; margin-bottom: 8px;">
        Artist: <strong style="color:#fff;"><?php echo sanitize($artist['name']); ?></strong>
      </div>
      <a href="logout.php" class="btn btn-secondary" style="width: 100%; padding: 8px 12px; font-size: 13px;">
        Sign Out
      </a>
    </div>
  </aside>

  <!-- Main Content Area -->
  <main class="admin-main">
    <header class="admin-topbar">
      <div>
        <h1 style="font-size: 22px; color: #1e113a; font-weight: 800;">Welcome back, <?php echo sanitize($artist['name']); ?>!</h1>
        <p style="font-size: 13px; color: #64748b;">Manage your portfolio, broadcasts, and viewer engagement</p>
      </div>
      <div>
        <a href="../artist-details.php?id=<?php echo (int)$artist_id; ?>" target="_blank" class="btn btn-primary" style="padding: 8px 16px; font-size: 14px;">
          👁️ Preview Public Page
        </a>
      </div>
    </header>

    <div class="admin-content">
      <?php if ($flash_success): ?>
        <div class="alert alert-success" style="margin-bottom:20px;">
          <?php echo sanitize($flash_success); ?>
        </div>
      <?php endif; ?>

      <?php if ($flash_error): ?>
        <div class="alert alert-error" style="margin-bottom:20px;">
          <?php echo sanitize($flash_error); ?>
        </div>
      <?php endif; ?>

      <!-- Status Banner -->
      <?php if ($artist['status'] === 'approved'): ?>
        <div style="background:#ecfdf5; border:1px solid #a7f3d0; border-radius:12px; padding:14px 20px; display:flex; align-items:center; justify-content:space-between; margin-bottom:24px;">
          <div style="display:flex; align-items:center; gap:10px;">
            <span style="font-size:20px;">✓</span>
            <div>
              <strong style="color:#065f46; font-size:14px;">Profile Status: Approved &amp; Live in Catalog</strong>
              <div style="font-size:12px; color:#047857;">Your profile is publicly searchable across all category filters and the homepage spotlight.</div>
            </div>
          </div>
          <span style="background:#10b981; color:#fff; font-size:11px; font-weight:700; padding:4px 10px; border-radius:9999px;">LIVE</span>
        </div>
      <?php elseif ($artist['status'] === 'pending'): ?>
        <div style="background:#fffbeb; border:1px solid #fde68a; border-radius:12px; padding:14px 20px; display:flex; align-items:center; justify-content:space-between; margin-bottom:24px;">
          <div style="display:flex; align-items:center; gap:10px;">
            <span style="font-size:20px;">⏳</span>
            <div>
              <strong style="color:#92400e; font-size:14px;">Profile Status: Pending Administrator Review</strong>
              <div style="font-size:12px; color:#b45309;">An administrator will verify your portfolio shortly. Once approved, you will appear in the directory.</div>
            </div>
          </div>
          <span style="background:#f59e0b; color:#fff; font-size:11px; font-weight:700; padding:4px 10px; border-radius:9999px;">PENDING</span>
        </div>
      <?php elseif ($artist['status'] === 'suspended'): ?>
        <div style="background:#fef2f2; border:1px solid #fecaca; border-radius:12px; padding:14px 20px; display:flex; align-items:center; justify-content:space-between; margin-bottom:24px;">
          <div style="display:flex; align-items:center; gap:10px;">
            <span style="font-size:20px;">⚠️</span>
            <div>
              <strong style="color:#991b1b; font-size:14px;">Profile Status: Suspended by Moderation Desk</strong>
              <div style="font-size:12px; color:#b91c1c;">Your profile is hidden from public discovery. Reason: <?php echo sanitize($artist['status_reason'] ?? 'Under review'); ?></div>
            </div>
          </div>
          <span style="background:#ef4444; color:#fff; font-size:11px; font-weight:700; padding:4px 10px; border-radius:9999px;">SUSPENDED</span>
        </div>
      <?php endif; ?>

      <!-- Top Analytics Metric Cards -->
      <div class="stat-grid" style="margin-bottom:24px;">
        <div class="stat-card">
          <div class="stat-title">Total Profile Impressions</div>
          <div class="stat-value" style="color:#7c3aed;"><?php echo number_format((int)$artist['views_count']); ?></div>
        </div>

        <div class="stat-card">
          <div class="stat-title">Booking Inquiries Received</div>
          <div class="stat-value" style="color:#0ea5e9;"><?php echo count($inquiries); ?></div>
        </div>

        <div class="stat-card">
          <div class="stat-title">Live Broadcasts Active</div>
          <div class="stat-value" style="color:#f59e0b;"><?php echo count($my_updates); ?></div>
        </div>
      </div>

      <!-- Split Layout: Who Saw My Profile + Post Broadcast -->
      <div style="display:grid; grid-template-columns: 3fr 2fr; gap:24px; margin-bottom:24px;">
        
        <!-- WHO SAW MY PROFILE VISITOR HISTORY -->
        <div class="table-card">
          <div class="table-header-bar">
            <div>
              <h3 style="font-size: 16px; color: #1e113a; margin:0;">👁️ Who Saw My Profile (Visitor History)</h3>
              <p style="font-size:12px; color:#64748b; margin:2px 0 0;">Transparent log of curators and patrons who inspected your portfolio.</p>
            </div>
          </div>

          <div class="table-responsive">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Viewer Role</th>
                  <th>Location</th>
                  <th>Device</th>
                  <th>Timestamp</th>
                </tr>
              </thead>
              <tbody>
                <?php if (!empty($visitor_logs)): ?>
                  <?php foreach ($visitor_logs as $v): ?>
                    <tr>
                      <td>
                        <strong style="color:#1e113a; font-size:13px;"><?php echo sanitize($v['viewer_name']); ?></strong>
                      </td>
                      <td>📍 <?php echo sanitize($v['viewer_city']); ?></td>
                      <td><small style="color:#64748b;"><?php echo sanitize($v['device_type']); ?></small></td>
                      <td>
                        <small style="color:#475569; font-weight:600;">
                          <?php echo date('M d, H:i', strtotime($v['viewed_at'])); ?>
                        </small>
                      </td>
                    </tr>
                  <?php endforeach; ?>
                <?php else: ?>
                  <tr>
                    <td colspan="4" style="text-align:center; color:#64748b; padding:24px;">
                      No visitor engagements logged yet. Share your profile link to receive views.
                    </td>
                  </tr>
                <?php endif; ?>
              </tbody>
            </table>
          </div>
        </div>

        <!-- POST TIME-TO-TIME UPDATE FORM -->
        <div class="form-card" style="margin:0;">
          <h3 style="font-size: 16px; color: #1e113a; margin-bottom:4px;">📢 Post Time-to-Time Update</h3>
          <p style="font-size:12px; color:#64748b; margin-bottom:16px;">
            Broadcast concert dates, new releases, or gallery exhibitions to your fans.
          </p>

          <form action="dashboard.php" method="POST" style="display:flex; flex-direction:column; gap:12px;">
            <input type="hidden" name="action" value="post_update">

            <div>
              <label style="font-size:12px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Announcement Title *</label>
              <input type="text" name="title" required class="form-input" placeholder="e.g. Winter Acoustic Tour Dates" style="width:100%;">
            </div>

            <div style="display:grid; grid-template-columns:1fr 1fr; gap:10px;">
              <div>
                <label style="font-size:12px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Category Tag</label>
                <select name="tag" class="form-select" style="width:100%;">
                  <option value="Concert Tour">Concert Tour</option>
                  <option value="New Release">New Release</option>
                  <option value="Exhibition">Exhibition</option>
                  <option value="Masterclass">Masterclass</option>
                  <option value="General News">General News</option>
                </select>
              </div>

              <div>
                <label style="font-size:12px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Event Date</label>
                <input type="date" name="date" value="<?php echo date('Y-m-d'); ?>" class="form-input" style="width:100%;">
              </div>
            </div>

            <div>
              <label style="font-size:12px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Broadcast Description *</label>
              <textarea name="content" required rows="3" class="form-input" placeholder="Share ticket links, venue details, or exhibition dates..." style="width:100%;"></textarea>
            </div>

            <button type="submit" class="btn btn-primary" style="padding:10px; font-weight:800;">
              Publish Live Update
            </button>
          </form>
        </div>
      </div>

      <!-- Inquiries Inbox Table -->
      <div class="table-card">
        <div class="table-header-bar">
          <h3 style="font-size: 16px; color: #1e113a; margin:0;">✉️ Direct Booking Inquiries Inbox</h3>
        </div>

        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>Sender Name &amp; Email</th>
                <th>Inquiry Type</th>
                <th>Message Content</th>
                <th>Received At</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($inquiries)): ?>
                <?php foreach ($inquiries as $inq): ?>
                  <tr>
                    <td>
                      <strong><?php echo sanitize($inq['sender_name']); ?></strong><br>
                      <small style="color:#7c3aed;"><?php echo sanitize($inq['sender_email']); ?></small>
                    </td>
                    <td>
                      <span style="background:#ede9fe; color:#6b21a8; padding:3px 8px; border-radius:9999px; font-size:11px; font-weight:700;">
                        <?php echo sanitize($inq['event_type']); ?>
                      </span>
                    </td>
                    <td style="max-width:340px; font-size:13px; color:#334155;">
                      <?php echo sanitize($inq['message']); ?>
                    </td>
                    <td>
                      <small style="color:#64748b; font-weight:600;">
                        <?php echo date('M d, Y H:i', strtotime($inq['created_at'])); ?>
                      </small>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="4" style="text-align:center; color:#64748b; padding:24px;">
                    No inquiries in your inbox yet. Visitors can inquire via your public profile page.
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

</body>
</html>
