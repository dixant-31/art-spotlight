<?php
/**
 * ArtSpotlight — Administrator Dashboard & Moderation Desk
 * File: admin/dashboard.php
 * Description: Executive admin control center with pending artist approvals,
 *              safety report moderation, artist suspension, and database metrics.
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';

$flash_success = null;
$flash_error = null;

// Handle Admin Actions: Accept Artist
if (isset($_GET['action']) && $_GET['action'] === 'approve_artist' && isset($_GET['id'])) {
    $aid = (int)$_GET['id'];
    try {
        $pdo->prepare("UPDATE artists SET status = 'approved', status_reason = NULL WHERE artist_id = :id")
            ->execute([':id' => $aid]);
        $flash_success = "Artist #{$aid} has been approved and is now live in the public directory!";
    } catch (PDOException $e) {
        $flash_error = "Could not approve artist: " . $e->getMessage();
    }
}

// Handle Admin Actions: Decline Artist
if (isset($_GET['action']) && $_GET['action'] === 'decline_artist' && isset($_GET['id'])) {
    $aid = (int)$_GET['id'];
    try {
        $pdo->prepare("UPDATE artists SET status = 'declined', status_reason = 'Application criteria not met' WHERE artist_id = :id")
            ->execute([':id' => $aid]);
        $flash_success = "Artist #{$aid} application has been declined.";
    } catch (PDOException $e) {
        $flash_error = "Could not decline artist: " . $e->getMessage();
    }
}

// Handle Admin Actions: Suspend Artist from Report
if (isset($_GET['action']) && $_GET['action'] === 'suspend_artist' && isset($_GET['id'])) {
    $aid = (int)$_GET['id'];
    $report_id = isset($_GET['report_id']) ? (int)$_GET['report_id'] : null;
    try {
        $pdo->prepare("UPDATE artists SET status = 'suspended', status_reason = 'Suspended following moderation report' WHERE artist_id = :id")
            ->execute([':id' => $aid]);
        
        if ($report_id) {
            $pdo->prepare("UPDATE artist_reports SET status = 'action_taken' WHERE report_id = :rid")
                ->execute([':rid' => $report_id]);
        }
        $flash_success = "Artist #{$aid} has been SUSPENDED and hidden from public directory discovery.";
    } catch (PDOException $e) {
        $flash_error = "Could not suspend artist: " . $e->getMessage();
    }
}

// Handle Admin Actions: Dismiss Report
if (isset($_GET['action']) && $_GET['action'] === 'dismiss_report' && isset($_GET['report_id'])) {
    $rid = (int)$_GET['report_id'];
    try {
        $pdo->prepare("UPDATE artist_reports SET status = 'dismissed' WHERE report_id = :id")
            ->execute([':id' => $rid]);
        $flash_success = "Report #{$rid} has been dismissed as unfounded.";
    } catch (PDOException $e) {
        $flash_error = "Could not dismiss report: " . $e->getMessage();
    }
}

// Fetch Metrics & Lists
try {
    // Total artists count
    $total_stmt = $pdo->query("SELECT COUNT(*) AS total FROM artists");
    $total_artists = $total_stmt->fetch()['total'] ?? 0;

    // Pending applications count
    $pending_cnt_stmt = $pdo->query("SELECT COUNT(*) AS total FROM artists WHERE status = 'pending'");
    $pending_count = $pending_cnt_stmt->fetch()['total'] ?? 0;

    // Active reports count
    $reports_cnt_stmt = $pdo->query("SELECT COUNT(*) AS total FROM artist_reports WHERE status = 'pending'");
    $reports_count = $reports_cnt_stmt->fetch()['total'] ?? 0;

    // Fetch Pending Artists
    $pending_artists_stmt = $pdo->query("SELECT * FROM artists WHERE status = 'pending' ORDER BY created_at DESC");
    $pending_artists = $pending_artists_stmt->fetchAll();

    // Fetch Active Reports with Artist Info
    $reports_stmt = $pdo->query("SELECT r.*, a.name AS artist_name, a.category, a.status AS artist_status 
                                 FROM artist_reports r 
                                 JOIN artists a ON r.artist_id = a.artist_id 
                                 WHERE r.status = 'pending' 
                                 ORDER BY r.created_at DESC");
    $active_reports = $reports_stmt->fetchAll();

    // Latest 5 artists added
    $recent_stmt = $pdo->query("SELECT * FROM artists ORDER BY artist_id DESC LIMIT 5");
    $recent_artists = $recent_stmt->fetchAll();

    // Breakdown by category
    $breakdown_stmt = $pdo->query("SELECT category, COUNT(*) as count FROM artists GROUP BY category ORDER BY count DESC");
    $category_breakdown = $breakdown_stmt->fetchAll();
} catch (PDOException $e) {
    $total_artists = 0;
    $pending_count = 0;
    $reports_count = 0;
    $pending_artists = [];
    $active_reports = [];
    $recent_artists = [];
    $category_breakdown = [];
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Admin Dashboard &amp; Moderation — ArtSpotlight</title>
  <link rel="stylesheet" href="../assets/css/style.css">
  <link rel="stylesheet" href="../assets/css/admin.css">
</head>
<body>

<div class="admin-layout">
  <!-- Sidebar -->
  <aside class="admin-sidebar">
    <div class="admin-brand">
      <h2>Art<span style="color:#a855f7;">Spotlight</span></h2>
      <p>ADMIN CONTROL PANEL</p>
    </div>

    <ul class="admin-menu">
      <li class="admin-menu-item">
        <a href="dashboard.php" class="active">
          <span>📊</span> Dashboard &amp; Desk
        </a>
      </li>
      <li class="admin-menu-item">
        <a href="manage-artists.php">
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

  <!-- Main Content Area -->
  <main class="admin-main">
    <header class="admin-topbar">
      <div>
        <h1 style="font-size: 22px; color: #1e113a; font-weight: 800;">Administrator Control Center</h1>
        <p style="font-size: 13px; color: #64748b;">Manage talent applications, safety reports, and catalog entries</p>
      </div>
      <div style="display:flex; gap:10px;">
        <a href="add-artist.php" class="btn btn-primary" style="padding: 8px 18px; font-size: 14px;">
          + Add New Artist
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

      <!-- Executive Stat Cards -->
      <div class="stat-grid" style="margin-bottom:24px;">
        <div class="stat-card">
          <div class="stat-title">Total Artists Listed</div>
          <div class="stat-value"><?php echo (int)$total_artists; ?></div>
        </div>

        <div class="stat-card" style="border-left:4px solid #f59e0b;">
          <div class="stat-title">Pending Artist Requests</div>
          <div class="stat-value" style="color:#d97706;"><?php echo (int)$pending_count; ?></div>
          <small style="color:#64748b; font-size:11px;">Awaiting verification</small>
        </div>

        <div class="stat-card" style="border-left:4px solid #ef4444;">
          <div class="stat-title">Active Moderation Reports</div>
          <div class="stat-value" style="color:#dc2626;"><?php echo (int)$reports_count; ?></div>
          <small style="color:#64748b; font-size:11px;">User safety flags</small>
        </div>

        <div class="stat-card">
          <div class="stat-title">Database System</div>
          <div class="stat-value" style="color: #10b981; font-size: 22px;">● MySQL Connected</div>
          <small style="color:#64748b; font-size:11px;">artspotlight_db</small>
        </div>
      </div>

      <!-- SECTION 1: PENDING ARTIST APPLICATIONS (ACCEPT / DECLINE) -->
      <div class="table-card" style="margin-bottom:24px; border:1px solid #fde68a;">
        <div class="table-header-bar" style="background:#fffbeb;">
          <div>
            <h3 style="font-size: 16px; color: #92400e; margin:0; font-weight:800;">
              ⏳ Pending Artist Applications (<?php echo count($pending_artists); ?>)
            </h3>
            <p style="font-size:12px; color:#b45309; margin:2px 0 0;">
              New artists who registered through the portal and require administrator verification before publishing.
            </p>
          </div>
        </div>

        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>Applicant</th>
                <th>Category</th>
                <th>Experience &amp; Skills</th>
                <th>Email Contact</th>
                <th style="text-align:right;">Decision Actions</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($pending_artists)): ?>
                <?php foreach ($pending_artists as $p): ?>
                  <tr>
                    <td>
                      <div style="display:flex; align-items:center; gap:10px;">
                        <img src="<?php echo get_artist_image_url($p['image'], '../'); ?>" class="table-thumb" alt="">
                        <div>
                          <strong><?php echo sanitize($p['name']); ?></strong><br>
                          <small style="color:#64748b;">📍 <?php echo sanitize($p['location'] ?? 'India'); ?></small>
                        </div>
                      </div>
                    </td>
                    <td>
                      <span style="background:#fef3c7; color:#92400e; padding:3px 8px; border-radius:9999px; font-size:12px; font-weight:700;">
                        <?php echo sanitize($p['category']); ?>
                      </span>
                    </td>
                    <td style="max-width:300px; font-size:13px;">
                      <div><strong>Exp:</strong> <?php echo sanitize($p['experience']); ?></div>
                      <small style="color:#475569;"><?php echo sanitize($p['skills']); ?></small>
                    </td>
                    <td><small><?php echo sanitize($p['email'] ?? $p['contact_info']); ?></small></td>
                    <td style="text-align:right;">
                      <a href="dashboard.php?action=approve_artist&id=<?php echo (int)$p['artist_id']; ?>" 
                         class="btn btn-sm" 
                         style="background:#10b981; color:#fff; font-weight:700; text-decoration:none; padding:6px 12px; border-radius:6px; margin-right:4px;">
                        ✓ Accept &amp; Publish
                      </a>
                      <a href="dashboard.php?action=decline_artist&id=<?php echo (int)$p['artist_id']; ?>" 
                         onclick="return confirm('Are you sure you want to decline this artist application?');"
                         class="btn btn-sm btn-danger" 
                         style="padding:6px 10px; font-weight:700;">
                        ✕ Decline
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" style="text-align:center; color:#64748b; padding:24px;">
                    No pending artist applications waiting for verification. All clear!
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- SECTION 2: SAFETY REPORTS MODERATION DESK (SUSPEND ARTIST) -->
      <div class="table-card" style="margin-bottom:24px; border:1px solid #fecaca;">
        <div class="table-header-bar" style="background:#fef2f2;">
          <div>
            <h3 style="font-size: 16px; color: #991b1b; margin:0; font-weight:800;">
              🚩 Safety Reports Moderation Desk (<?php echo count($active_reports); ?>)
            </h3>
            <p style="font-size:12px; color:#b91c1c; margin:2px 0 0;">
              Flagged profiles submitted by public visitors. Admins can inspect and suspend the reported artist immediately.
            </p>
          </div>
        </div>

        <div class="table-responsive">
          <table class="data-table">
            <thead>
              <tr>
                <th>Reported Artist</th>
                <th>Reason</th>
                <th>Infraction Details</th>
                <th>Reporter Email</th>
                <th style="text-align:right;">Moderation Action</th>
              </tr>
            </thead>
            <tbody>
              <?php if (!empty($active_reports)): ?>
                <?php foreach ($active_reports as $r): ?>
                  <tr>
                    <td>
                      <strong><?php echo sanitize($r['artist_name']); ?></strong><br>
                      <small style="color:#7c3aed;"><?php echo sanitize($r['category']); ?> &bull; ID #<?php echo (int)$r['artist_id']; ?></small>
                    </td>
                    <td>
                      <span style="background:#fee2e2; color:#991b1b; font-weight:700; font-size:11px; padding:3px 8px; border-radius:6px;">
                        <?php echo sanitize($r['reason']); ?>
                      </span>
                    </td>
                    <td style="max-width:320px; font-size:13px; color:#334155;">
                      <?php echo sanitize($r['details']); ?>
                    </td>
                    <td><small style="color:#64748b;"><?php echo sanitize($r['reporter_email']); ?></small></td>
                    <td style="text-align:right;">
                      <a href="dashboard.php?action=suspend_artist&id=<?php echo (int)$r['artist_id']; ?>&report_id=<?php echo (int)$r['report_id']; ?>" 
                         onclick="return confirm('Are you sure you want to SUSPEND this artist? Their profile will be hidden immediately from all public discovery.');"
                         class="btn btn-sm btn-danger" 
                         style="background:#dc2626; color:#fff; font-weight:700; padding:6px 12px; margin-right:4px;">
                        ⚠️ Suspend Artist
                      </a>
                      <a href="dashboard.php?action=dismiss_report&report_id=<?php echo (int)$r['report_id']; ?>" 
                         class="btn btn-sm btn-outline" 
                         style="padding:6px 10px;">
                        Dismiss
                      </a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              <?php else: ?>
                <tr>
                  <td colspan="5" style="text-align:center; color:#64748b; padding:24px;">
                    No pending safety reports from visitors. Community health is clean.
                  </td>
                </tr>
              <?php endif; ?>
            </tbody>
          </table>
        </div>
      </div>

      <!-- SECTION 3: RECENTLY ADDED ARTISTS & CATEGORY BREAKDOWN -->
      <div style="display: grid; grid-template-columns: 2fr 1fr; gap: 24px;">
        <div class="table-card">
          <div class="table-header-bar">
            <h3 style="font-size: 16px; color: #1e113a; margin:0;">Active Catalog Artists</h3>
            <a href="manage-artists.php" style="font-size: 13px; font-weight: 700; color:#7c3aed;">View All <?php echo (int)$total_artists; ?> Artists &rarr;</a>
          </div>

          <div class="table-responsive">
            <table class="data-table">
              <thead>
                <tr>
                  <th>Artist</th>
                  <th>Category</th>
                  <th>Status</th>
                  <th>Action</th>
                </tr>
              </thead>
              <tbody>
                <?php foreach ($recent_artists as $artist): ?>
                  <tr>
                    <td>
                      <div style="display:flex; align-items:center; gap:10px;">
                        <img src="<?php echo get_artist_image_url($artist['image'], '../'); ?>" class="table-thumb" alt="">
                        <div>
                          <strong><?php echo sanitize($artist['name']); ?></strong><br>
                          <small style="color:#64748b;">📍 <?php echo sanitize($artist['location'] ?? 'Mumbai'); ?></small>
                        </div>
                      </div>
                    </td>
                    <td><small><?php echo sanitize($artist['category']); ?></small></td>
                    <td>
                      <?php if ($artist['status'] === 'approved'): ?>
                        <span style="color:#10b981; font-weight:700; font-size:12px;">● Approved</span>
                      <?php elseif ($artist['status'] === 'pending'): ?>
                        <span style="color:#f59e0b; font-weight:700; font-size:12px;">● Pending</span>
                      <?php elseif ($artist['status'] === 'suspended'): ?>
                        <span style="color:#ef4444; font-weight:700; font-size:12px;">● Suspended</span>
                      <?php else: ?>
                        <span style="color:#64748b; font-size:12px;"><?php echo sanitize($artist['status']); ?></span>
                      <?php endif; ?>
                    </td>
                    <td>
                      <a href="edit-artist.php?id=<?php echo (int)$artist['artist_id']; ?>" class="btn btn-sm btn-edit">Edit</a>
                    </td>
                  </tr>
                <?php endforeach; ?>
              </tbody>
            </table>
          </div>
        </div>

        <div class="table-card" style="padding: 24px;">
          <h3 style="font-size: 16px; color: #1e113a; margin-bottom: 16px;">Category Distribution</h3>
          <ul style="list-style: none; display: flex; flex-direction: column; gap: 10px; padding:0; margin:0;">
            <?php foreach ($category_breakdown as $item): ?>
              <li style="display: flex; justify-content: space-between; align-items: center; font-size: 13px; padding-bottom: 8px; border-bottom: 1px solid #f1f5f9;">
                <span><?php echo sanitize($item['category']); ?></span>
                <span style="background: #e2e8f0; font-weight: 800; padding: 2px 10px; border-radius: 9999px; font-size: 11px;">
                  <?php echo (int)$item['count']; ?>
                </span>
              </li>
            <?php endforeach; ?>
          </ul>
        </div>
      </div>

    </div>
  </main>
</div>

</body>
</html>
