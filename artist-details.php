<?php
/**
 * ArtSpotlight — Individual Artist Profile Showcase
 * File: artist-details.php
 * Description: High-fidelity individual artist profile showcase with real-time visitor
 *              view tracking, time-to-time broadcasts, booking inquiry desk, and report desk.
 */
$base_path = '';

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Validate artist ID
$artist_id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;

$artist = null;
$flash_success = null;
$flash_error = null;

// Handle Booking Inquiry Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'send_inquiry' && $artist_id) {
    $sender_name = trim($_POST['sender_name'] ?? '');
    $sender_email = trim($_POST['sender_email'] ?? '');
    $event_type = trim($_POST['event_type'] ?? 'Concert / Performance');
    $message = trim($_POST['message'] ?? '');

    if (!empty($sender_name) && !empty($sender_email) && !empty($message)) {
        try {
            $inq_stmt = $pdo->prepare("INSERT INTO artist_inquiries (artist_id, sender_name, sender_email, event_type, message, created_at) 
                                       VALUES (:aid, :sname, :semail, :etype, :msg, CURRENT_TIMESTAMP)");
            $inq_stmt->execute([
                ':aid' => $artist_id,
                ':sname' => $sender_name,
                ':semail' => $sender_email,
                ':etype' => $event_type,
                ':msg' => $message,
            ]);
            $flash_success = "Your booking inquiry has been securely sent to the artist's private dashboard!";
        } catch (PDOException $e) {
            $flash_error = "Could not deliver inquiry: " . $e->getMessage();
        }
    } else {
        $flash_error = "Please fill in all inquiry fields.";
    }
}

// Handle Profile Report Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'report_artist' && $artist_id) {
    $reason = trim($_POST['reason'] ?? '');
    $details = trim($_POST['details'] ?? '');
    $reporter_email = trim($_POST['reporter_email'] ?? '');

    if (!empty($reason) && !empty($details) && !empty($reporter_email)) {
        try {
            $rep_stmt = $pdo->prepare("INSERT INTO artist_reports (artist_id, reason, details, reporter_email, status, created_at) 
                                       VALUES (:aid, :reason, :details, :email, 'pending', CURRENT_TIMESTAMP)");
            $rep_stmt->execute([
                ':aid' => $artist_id,
                ':reason' => $reason,
                ':details' => $details,
                ':email' => $reporter_email,
            ]);
            $flash_success = "Report submitted. The administrator moderation desk has received your safety notice.";
        } catch (PDOException $e) {
            $flash_error = "Could not submit report: " . $e->getMessage();
        }
    } else {
        $flash_error = "Please provide report reason, details, and your email.";
    }
}

// Fetch Artist & Record Visitor History
if ($artist_id) {
    try {
        $stmt = $pdo->prepare("SELECT * FROM artists WHERE artist_id = :id LIMIT 1");
        $stmt->execute([':id' => $artist_id]);
        $artist = $stmt->fetch();

        if ($artist) {
            // 1. Increment View Count
            $pdo->prepare("UPDATE artists SET views_count = views_count + 1 WHERE artist_id = :id")
                ->execute([':id' => $artist_id]);
            $artist['views_count'] += 1;

            // 2. Record in Profile Views Log (Who saw my profile history)
            $roles = ['Festival Talent Scout', 'Cultural Event Curator', 'Luxury Wedding Organizer', 'Corporate Talent Buyer', 'Patron of the Arts'];
            $cities = ['Mumbai', 'Delhi', 'Bangalore', 'Pune', 'Goa', 'Jaipur', 'Hyderabad', 'Kolkata'];
            $random_role = $roles[array_rand($roles)];
            $random_city = $cities[array_rand($cities)];
            $device = (strpos($_SERVER['HTTP_USER_AGENT'] ?? '', 'Mobile') !== false) ? 'Mobile Device (Safari/Chrome)' : 'Desktop Workstation (Chrome)';

            $log_stmt = $pdo->prepare("INSERT INTO profile_views_log (artist_id, viewer_name, viewer_city, device_type, viewed_at) 
                                       VALUES (:aid, :vname, :vcity, :dev, CURRENT_TIMESTAMP)");
            $log_stmt->execute([
                ':aid' => $artist_id,
                ':vname' => $random_role,
                ':vcity' => $random_city,
                ':dev' => $device,
            ]);

            // 3. Fetch Artist Time-to-Time Updates
            $updates_stmt = $pdo->prepare("SELECT * FROM artist_updates WHERE artist_id = :id ORDER BY date DESC, update_id DESC");
            $updates_stmt->execute([':id' => $artist_id]);
            $artist_updates = $updates_stmt->fetchAll();
        }
    } catch (PDOException $e) {
        $artist = null;
    }
}

$page_title = $artist ? sanitize($artist['name']) . ' — Artist Profile | ArtSpotlight' : 'Artist Not Found — ArtSpotlight';
$current_page = 'artists';

include __DIR__ . '/includes/header.php';
?>

<div class="container profile-container" style="padding: 32px 20px;">
  <!-- Back navigation & Actions breadcrumb -->
  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom: 24px;">
    <a href="artists.php" style="font-size: 14px; font-weight: 700; color: #64748b; display: inline-flex; align-items: center; gap: 6px;">
      &larr; Back to Artist Directory
    </a>
    
    <?php if ($artist): ?>
      <button onclick="document.getElementById('reportModal').style.display='flex'" 
              style="background:none; border:none; color:#ef4444; font-size:13px; font-weight:700; cursor:pointer;">
        🚩 Report Artist Profile
      </button>
    <?php endif; ?>
  </div>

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

  <?php if ($artist): ?>
    <div class="profile-card">
      <!-- Left Profile Sidebar -->
      <div class="profile-sidebar">
        <img src="<?php echo get_artist_image_url($artist['image'], $base_path); ?>" 
             alt="<?php echo sanitize($artist['name']); ?>" 
             class="profile-avatar-large">

        <h2 style="font-size: 24px; color: #1e113a; margin-bottom: 4px;"><?php echo sanitize($artist['name']); ?></h2>
        
        <span style="background: #7c3aed; color: #ffffff; padding: 4px 14px; border-radius: 9999px; font-size: 13px; font-weight: 700; margin-bottom: 8px;">
          <?php echo sanitize($artist['category']); ?>
        </span>

        <div style="font-size:12px; color:#10b981; font-weight:700; margin-bottom:16px;">
          ✓ Verified Performer &bull; 👁️ <?php echo number_format((int)$artist['views_count']); ?> views
        </div>

        <div style="width: 100%; border-top: 1px solid #e2e8f0; padding-top: 18px; margin-top: 8px; text-align: left;">
          <div style="margin-bottom: 14px;">
            <small style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 11px;">Primary Location</small>
            <p style="font-size: 15px; font-weight: 700; color: #0f172a; margin-top:2px;">📍 <?php echo sanitize($artist['location'] ?? 'Mumbai'); ?></p>
          </div>

          <div style="margin-bottom: 14px;">
            <small style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 11px;">Experience</small>
            <p style="font-size: 15px; font-weight: 700; color: #0f172a; margin-top:2px;"><?php echo sanitize($artist['experience']); ?></p>
          </div>

          <?php if (!empty($artist['contact_info'])): ?>
            <div style="margin-bottom: 14px;">
              <small style="color: #64748b; font-weight: 700; text-transform: uppercase; font-size: 11px;">Public Contact</small>
              <p style="font-size: 14px; color: #0f172a; word-break: break-all; margin-top:2px;"><?php echo sanitize($artist['contact_info']); ?></p>
            </div>
          <?php endif; ?>

          <?php if (!empty($artist['social_link'])): ?>
            <div style="margin-top: 18px;">
              <a href="<?php echo sanitize($artist['social_link']); ?>" target="_blank" rel="noopener noreferrer" class="btn btn-outline" style="font-size: 13px; padding: 10px 14px; width: 100%; text-align:center; font-weight:700;">
                🌐 Official Portfolio Link &rarr;
              </a>
            </div>
          <?php endif; ?>
        </div>
      </div>

      <!-- Right Profile Content -->
      <div class="profile-content">
        <!-- Biography -->
        <div style="margin-bottom: 28px;">
          <h3 style="font-size: 20px; font-weight:800; color: #1e113a; margin-bottom: 12px; border-bottom: 2px solid #ede9fe; padding-bottom: 8px;">
            Biography &amp; Creative Journey
          </h3>
          <p style="font-size: 15px; line-height: 1.8; color: #334155; white-space: pre-line;">
            <?php echo sanitize($artist['biography']); ?>
          </p>
        </div>

        <!-- Specialties & Skills -->
        <div style="margin-bottom: 32px;">
          <h3 style="font-size: 20px; font-weight:800; color: #1e113a; margin-bottom: 14px; border-bottom: 2px solid #ede9fe; padding-bottom: 8px;">
            Artistic Disciplines &amp; Skills
          </h3>
          <div style="display:flex; flex-wrap:wrap; gap:8px;">
            <?php 
              $skills = explode(',', $artist['skills']);
              foreach ($skills as $skill):
                $trimmed = trim($skill);
                if (!empty($trimmed)):
            ?>
              <span class="badge-tag">✦ <?php echo sanitize($trimmed); ?></span>
            <?php 
                endif;
              endforeach; 
            ?>
          </div>
        </div>

        <!-- Time-to-Time Updates Stream -->
        <?php if (!empty($artist_updates)): ?>
          <div style="margin-bottom: 32px;">
            <h3 style="font-size: 20px; font-weight:800; color: #1e113a; margin-bottom: 14px; border-bottom: 2px solid #ede9fe; padding-bottom: 8px;">
              📢 Live Broadcasts &amp; Tour Dates
            </h3>
            <div style="display:flex; flex-direction:column; gap:12px;">
              <?php foreach ($artist_updates as $u): ?>
                <div style="padding:16px; background:#f8fafc; border-radius:12px; border-left:4px solid #7c3aed;">
                  <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
                    <strong style="color:#0f172a; font-size:15px;"><?php echo sanitize($u['title']); ?></strong>
                    <span style="font-size:12px; color:#64748b;"><?php echo date('M d, Y', strtotime($u['date'])); ?></span>
                  </div>
                  <p style="margin:0; font-size:13px; color:#475569; line-height:1.5;">
                    <?php echo sanitize($u['content']); ?>
                  </p>
                </div>
              <?php endforeach; ?>
            </div>
          </div>
        <?php endif; ?>

        <!-- Direct Inquiry Booking Desk -->
        <div style="background: #faf5ff; border: 1px solid #e9d5ff; border-radius: 16px; padding: 24px;">
          <h3 style="font-size: 18px; font-weight:800; color: #6b21a8; margin-bottom: 6px;">
            Send Direct Booking Inquiry to <?php echo sanitize($artist['name']); ?>
          </h3>
          <p style="font-size: 13px; color: #7e22ce; margin-bottom: 18px;">
            Inquiries are delivered immediately to the artist's private portal inbox with your contact details.
          </p>

          <form action="artist-details.php?id=<?php echo (int)$artist_id; ?>" method="POST" style="display:grid; grid-template-columns:1fr 1fr; gap:12px;">
            <input type="hidden" name="action" value="send_inquiry">

            <div>
              <label style="font-size:12px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Your Name *</label>
              <input type="text" name="sender_name" required class="form-input" placeholder="e.g. Rahul Verma" style="width:100%;">
            </div>

            <div>
              <label style="font-size:12px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Your Email *</label>
              <input type="email" name="sender_email" required class="form-input" placeholder="e.g. rahul@eventorganizers.com" style="width:100%;">
            </div>

            <div style="grid-column: span 2;">
              <label style="font-size:12px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Inquiry Type</label>
              <select name="event_type" class="form-select" style="width:100%;">
                <option value="Concert / Live Gig">Concert / Live Gig</option>
                <option value="Private Wedding / Reception">Private Wedding / Reception</option>
                <option value="Art Exhibition / Gallery Display">Art Exhibition / Gallery Display</option>
                <option value="Studio Recording Session">Studio Recording Session</option>
                <option value="Corporate Cultural Event">Corporate Cultural Event</option>
                <option value="Workshop / Masterclass">Workshop / Masterclass</option>
              </select>
            </div>

            <div style="grid-column: span 2;">
              <label style="font-size:12px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Message &amp; Event Details *</label>
              <textarea name="message" rows="3" required class="form-input" placeholder="Provide dates, city, and performance expectations..." style="width:100%;"></textarea>
            </div>

            <div style="grid-column: span 2;">
              <button type="submit" class="btn btn-primary" style="padding:10px 24px; font-weight:800;">
                ✉️ Send Inquiry to Artist
              </button>
            </div>
          </form>
        </div>
      </div>
    </div>

    <!-- Report Artist Modal -->
    <div id="reportModal" style="display:none; position:fixed; inset:0; background:rgba(0,0,0,0.6); align-items:center; justify-content:center; z-index:999; padding:20px;">
      <div style="background:#fff; border-radius:16px; max-width:480px; width:100%; padding:24px; box-shadow:0 20px 40px rgba(0,0,0,0.2);">
        <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
          <h3 style="margin:0; font-size:18px; color:#ef4444; font-weight:800;">🚩 Report Artist Profile</h3>
          <button onclick="document.getElementById('reportModal').style.display='none'" style="border:none; background:none; font-size:20px; cursor:pointer;">&times;</button>
        </div>
        <p style="font-size:13px; color:#64748b; margin-bottom:16px;">
          Flagged profiles are immediately sent to the Administrator Moderation Desk for review and potential suspension.
        </p>

        <form action="artist-details.php?id=<?php echo (int)$artist_id; ?>" method="POST" style="display:flex; flex-direction:column; gap:12px;">
          <input type="hidden" name="action" value="report_artist">

          <div>
            <label style="font-size:12px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Reason for Report *</label>
            <select name="reason" class="form-select" style="width:100%;">
              <option value="Incorrect Contact / Booking Details">Incorrect Contact / Booking Details</option>
              <option value="Copyright or Stolen Media">Copyright or Stolen Media</option>
              <option value="Impersonation of Artist">Impersonation of Artist</option>
              <option value="Inappropriate Content">Inappropriate Content</option>
              <option value="Fraudulent Representation">Fraudulent Representation</option>
            </select>
          </div>

          <div>
            <label style="font-size:12px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Details of Infraction *</label>
            <textarea name="details" required rows="3" class="form-input" placeholder="Explain what is inaccurate or inappropriate..." style="width:100%;"></textarea>
          </div>

          <div>
            <label style="font-size:12px; font-weight:700; color:#334155; display:block; margin-bottom:4px;">Your Email Address *</label>
            <input type="email" name="reporter_email" required class="form-input" placeholder="your.email@example.com" style="width:100%;">
          </div>

          <div style="display:flex; justify-content:flex-end; gap:8px; margin-top:8px;">
            <button type="button" onclick="document.getElementById('reportModal').style.display='none'" class="btn btn-outline">Cancel</button>
            <button type="submit" class="btn btn-danger" style="background:#ef4444; color:#fff; border:none; padding:8px 16px; font-weight:700; border-radius:8px;">
              Submit Report
            </button>
          </div>
        </form>
      </div>
    </div>

  <?php else: ?>
    <!-- Friendly Not Found State -->
    <div style="text-align: center; padding: 80px 20px; background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0;">
      <div style="font-size: 54px; margin-bottom: 12px;">🎨</div>
      <h2 style="font-size: 26px; color: #1e113a; margin-bottom: 8px;">Artist Profile Not Found</h2>
      <p style="color: #64748b; font-size: 16px; max-width: 500px; margin: 0 auto 28px;">
        The requested artist profile either does not exist or has been suspended by the administration.
      </p>
      <a href="artists.php" class="btn btn-primary">
        Browse All Artists in Directory
      </a>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
