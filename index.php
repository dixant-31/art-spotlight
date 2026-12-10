<?php
/**
 * ArtSpotlight — Public Homepage
 * File: index.php
 * Description: Dynamic creative arts showcase with hero search, spotlight artists,
 *              live announcements feed, and category directory.
 */
$page_title = 'ArtSpotlight — Where Creative Vision Meets the World';
$current_page = 'home';
$base_path = '';

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Filter for spotlight tab (via GET param)
$spotlight_cat = isset($_GET['spotlight']) ? trim($_GET['spotlight']) : 'all';

// Fetch Spotlight Artists (Approved only)
try {
    if ($spotlight_cat !== 'all' && !empty($spotlight_cat)) {
        $spot_stmt = $pdo->prepare("SELECT * FROM artists WHERE status = 'approved' AND category = :cat ORDER BY views_count DESC, artist_id ASC LIMIT 4");
        $spot_stmt->execute([':cat' => $spotlight_cat]);
    } else {
        $spot_stmt = $pdo->query("SELECT * FROM artists WHERE status = 'approved' ORDER BY views_count DESC, artist_id ASC LIMIT 4");
    }
    $spotlight_artists = $spot_stmt->fetchAll();
} catch (PDOException $e) {
    $spotlight_artists = [];
}

// Fetch Latest 3 Time-to-Time Announcements
try {
    $updates_stmt = $pdo->query("SELECT u.*, a.name AS artist_name, a.category, a.image 
                                  FROM artist_updates u 
                                  JOIN artists a ON u.artist_id = a.artist_id 
                                  WHERE a.status = 'approved'
                                  ORDER BY u.date DESC, u.update_id DESC LIMIT 3");
    $recent_updates = $updates_stmt->fetchAll();
} catch (PDOException $e) {
    $recent_updates = [];
}

// Fetch Real Category Counts
try {
    $counts_stmt = $pdo->query("SELECT category, COUNT(*) as total FROM artists WHERE status = 'approved' GROUP BY category");
    $db_counts = $counts_stmt->fetchAll(PDO::FETCH_KEY_PAIR);
} catch (PDOException $e) {
    $db_counts = [];
}

// Categories Definition
$categories_meta = [
    'Singers' => ['icon' => '🎤', 'desc' => 'Classical raags, indie acoustic songwriters & live vocalists'],
    'Painters' => ['icon' => '🎨', 'desc' => 'Contemporary canvas, palette knife landscapes & heritage murals'],
    'Musicians' => ['icon' => '🎸', 'desc' => 'Fingerstyle guitarists, tabla fusion & multi-instrumentalists'],
    'Dancers' => ['icon' => '💃', 'desc' => 'Classical ballet soloists, kathak & contemporary choreographers'],
    'Photographers' => ['icon' => '📸', 'desc' => 'Editorial stage photographers & concert lighting documentarians'],
    'Actors' => ['icon' => '🎭', 'desc' => 'Theater monologue performers & cinematic method actors'],
    'DJs' => ['icon' => '🎧', 'desc' => 'Progressive electronic producers & live festival sound mixers'],
    'Other Artists' => ['icon' => '✨', 'desc' => 'Traditional calligraphers, paper gilders & visual sculptors'],
];

include __DIR__ . '/includes/header.php';
?>

<!-- Cinematic Split Hero Section -->
<section class="hero-split">
  <div class="container">
    <div class="hero-split-grid">
      <!-- Left Column: Editorial Headline & Search -->
      <div class="hero-text-col">
        <div class="hero-kicker">
          <span class="pulse-dot"></span>
          <span>Curated Arts Registry &bull; Performer Directory</span>
        </div>

        <h1 class="hero-display-title">
          Where Creative Vision Meets the <span class="text-gradient">World</span>
        </h1>

        <p class="hero-lead-text">
          Explore verified vocalists, painters, classical dancers, and instrumentalists. Access real-time announcements, transparent visitor reach analytics, and direct curator booking in one unified portal.
        </p>

        <!-- Direct Instant Search Form -->
        <form action="artists.php" method="GET" class="hero-search-bar">
          <input type="text" name="search" placeholder="Search by artist name, instrument, or city..." required>
          <button type="submit" class="btn btn-primary">Find Talent</button>
        </form>

        <!-- Quick Discipline Tags -->
        <div class="quick-disciplines">
          <span style="font-size:12px; color:#94a3b8; font-weight:600;">Popular:</span>
          <a href="artists.php?category=Singers" class="quick-tag">🎤 Singers</a>
          <a href="artists.php?category=Painters" class="quick-tag">🎨 Painters</a>
          <a href="artists.php?category=Musicians" class="quick-tag">🎸 Musicians</a>
          <a href="artists.php?category=Dancers" class="quick-tag">💃 Dancers</a>
        </div>
      </div>

      <!-- Right Column: Visual Stage Spotlight Card -->
      <div class="hero-visual-col">
        <div class="spotlight-hero-card">
          <div class="spotlight-card-header">
            <span class="spotlight-badge">✦ Active Performer Spotlight</span>
            <span style="font-size:12px; color:#fde047; font-weight:700;">★ 100% Verified</span>
          </div>

          <div style="display:flex; align-items:center; gap:16px; margin:16px 0;">
            <img src="https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=400&q=80" 
                 alt="Aarav Sharma" 
                 style="width:80px; height:80px; border-radius:50%; object-fit:cover; border:3px solid #fde047;">
            <div>
              <h3 style="color:#ffffff; font-size:20px; font-weight:800; margin:0 0 4px;">Aarav Sharma</h3>
              <div style="font-size:13px; color:#c084fc; font-weight:600;">Classical &amp; Indie Vocalist &bull; Mumbai</div>
              <div style="font-size:12px; color:#94a3b8; margin-top:4px;">1,420 profile inspections &bull; 8+ Yrs Exp</div>
            </div>
          </div>

          <p style="font-size:13px; color:#cbd5e1; line-height:1.6; margin-bottom:16px;">
            "Trained in Hindustani semi-classical and soulful indie acoustic melodies. Performed over 150 concerts across regional arts festivals."
          </p>

          <a href="artist-details.php?id=1" class="btn btn-gold" style="width:100%; text-align:center; padding:10px 18px; font-weight:800;">
            View Aarav's Full Profile &amp; Dates &rarr;
          </a>
        </div>
      </div>
    </div>
  </div>
</section>

<!-- Animated Marquee Ticker -->
<div class="marquee-ribbon">
  <div class="marquee-track">
    <span>✦ Indian Classical Raags</span>
    <span>✦ Contemporary Canvas Murals</span>
    <span>✦ Fingerstyle Acoustic Guitar</span>
    <span>✦ Classical Ballet Soloists</span>
    <span>✦ Concert Stage Photography</span>
    <span>✦ Method Acting &amp; Monologues</span>
    <span>✦ Melodic Techno Production</span>
    <span>✦ Japanese Shodo Calligraphy</span>
    <span>✦ Indian Classical Raags</span>
    <span>✦ Contemporary Canvas Murals</span>
    <span>✦ Fingerstyle Acoustic Guitar</span>
    <span>✦ Classical Ballet Soloists</span>
  </div>
</div>

<!-- Featured Spotlight Artists Section with Interactive Filter Tabs -->
<section class="section">
  <div class="container">
    <div style="display:flex; justify-content:space-between; align-items:flex-end; flex-wrap:wrap; gap:16px; margin-bottom:32px;">
      <div>
        <div class="section-kicker">CURATED TALENT SHOWCASE</div>
        <h2 class="section-title">Spotlight Performers &amp; Artists</h2>
        <p class="section-subtitle" style="margin:0;">
          Verified creative professionals ready for live concerts, gallery exhibitions, and private commissions.
        </p>
      </div>

      <!-- Quick Filter Tabs -->
      <div class="spotlight-tabs">
        <a href="index.php?spotlight=all" class="tab-btn <?php echo ($spotlight_cat === 'all') ? 'active' : ''; ?>">
          All Spotlight
        </a>
        <a href="index.php?spotlight=Singers" class="tab-btn <?php echo ($spotlight_cat === 'Singers') ? 'active' : ''; ?>">
          Singers
        </a>
        <a href="index.php?spotlight=Painters" class="tab-btn <?php echo ($spotlight_cat === 'Painters') ? 'active' : ''; ?>">
          Painters
        </a>
        <a href="index.php?spotlight=Musicians" class="tab-btn <?php echo ($spotlight_cat === 'Musicians') ? 'active' : ''; ?>">
          Musicians
        </a>
        <a href="index.php?spotlight=Dancers" class="tab-btn <?php echo ($spotlight_cat === 'Dancers') ? 'active' : ''; ?>">
          Dancers
        </a>
      </div>
    </div>

    <!-- Spotlight Cards Grid -->
    <?php if (!empty($spotlight_artists)): ?>
      <div class="artist-grid">
        <?php foreach ($spotlight_artists as $artist): ?>
          <div class="artist-card">
            <div class="artist-card-image-wrap">
              <img src="<?php echo get_artist_image_url($artist['image'], $base_path); ?>" 
                   alt="<?php echo sanitize($artist['name']); ?>" 
                   class="artist-card-image"
                   loading="lazy">
              <span class="artist-badge"><?php echo sanitize($artist['category']); ?></span>
              <span class="views-pill">👁️ <?php echo number_format((int)$artist['views_count']); ?> views</span>
            </div>
            <div class="artist-card-body">
              <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:4px;">
                <h3 class="artist-name" style="margin:0;"><?php echo sanitize($artist['name']); ?></h3>
                <span style="font-size:12px; font-weight:700; color:#10b981;">✓ Verified</span>
              </div>
              <p class="artist-exp">📍 <?php echo sanitize($artist['location'] ?? 'Mumbai'); ?> &bull; <?php echo sanitize($artist['experience']); ?> Exp</p>
              <p class="artist-bio-short"><?php echo sanitize($artist['biography']); ?></p>

              <div style="margin-bottom: 16px;">
                <small style="color: #64748b; font-weight: 700; display: block; margin-bottom: 6px; font-size:11px; text-transform:uppercase;">Specialties:</small>
                <div style="font-size: 12px; color: #475569; line-height:1.5;">
                  <?php 
                    $skill_list = explode(',', $artist['skills']);
                    $trimmed = array_slice($skill_list, 0, 2);
                    echo sanitize(implode(' • ', array_map('trim', $trimmed)));
                  ?>
                </div>
              </div>

              <div class="artist-card-footer">
                <a href="artist-details.php?id=<?php echo (int)$artist['artist_id']; ?>" class="btn btn-primary" style="width: 100%; text-align:center;">
                  View Full Profile &amp; Dates &rarr;
                </a>
              </div>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <div style="text-align: center; padding: 48px; background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0;">
        <p style="color: #64748b; font-size: 16px;">No spotlight artists found under this category filter.</p>
        <a href="index.php?spotlight=all" class="btn btn-primary" style="margin-top:12px;">Reset Spotlight Filter</a>
      </div>
    <?php endif; ?>

    <div style="text-align: center; margin-top: 40px;">
      <a href="artists.php" class="btn btn-gold" style="padding: 12px 28px; font-size: 15px; font-weight: 800;">
        Browse All <?php echo count($spotlight_artists); ?>+ Artists in Full Directory &rarr;
      </a>
    </div>
  </div>
</section>

<!-- Live Broadcasts & Announcements Section -->
<section class="section" style="background-color: #f8fafc; border-top: 1px solid #e2e8f0; border-bottom: 1px solid #e2e8f0;">
  <div class="container">
    <div class="section-header" style="text-align:center;">
      <div class="section-kicker">REAL-TIME BROADCASTS</div>
      <h2 class="section-title">Time-to-Time Artist Updates</h2>
      <p class="section-subtitle">
        Concert tour reveals, solo art exhibitions, new releases, and masterclass announcements streaming live from artists.
      </p>
    </div>

    <?php if (!empty($recent_updates)): ?>
      <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap:24px;">
        <?php foreach ($recent_updates as $up): ?>
          <div class="update-card">
            <div style="display:flex; justify-content:space-between; align-items:center; margin-bottom:12px;">
              <span class="update-tag">📢 <?php echo sanitize($up['tag'] ?? 'Update'); ?></span>
              <span style="font-size:12px; color:#64748b;"><?php echo date('M d, Y', strtotime($up['date'])); ?></span>
            </div>
            <h3 style="font-size:18px; font-weight:800; color:#0f172a; margin-bottom:8px; line-height:1.4;">
              <?php echo sanitize($up['title']); ?>
            </h3>
            <p style="font-size:14px; color:#475569; line-height:1.6; margin-bottom:16px;">
              <?php echo sanitize($up['content']); ?>
            </p>
            <div style="display:flex; justify-content:space-between; align-items:center; border-top:1px solid #f1f5f9; padding-top:12px;">
              <span style="font-size:13px; font-weight:700; color:#7c3aed;">By <?php echo sanitize($up['artist_name']); ?></span>
              <a href="artist-details.php?id=<?php echo (int)$up['artist_id']; ?>" style="font-size:13px; font-weight:700; color:#0f172a;">
                View Profile &rarr;
              </a>
            </div>
          </div>
        <?php endforeach; ?>
      </div>
    <?php else: ?>
      <p style="text-align:center; color:#64748b;">No recent broadcasts. Artists can post updates from their dashboard.</p>
    <?php endif; ?>
  </div>
</section>

<!-- Categories Grid Section -->
<section class="section" id="categories" style="background-color: #ffffff;">
  <div class="container">
    <div class="section-header">
      <div class="section-kicker">CREATIVE DISCIPLINES</div>
      <h2 class="section-title">Explore by Art Discipline</h2>
      <p class="section-subtitle">
        Find specialists across 8 distinct creative categories with active talent rosters.
      </p>
    </div>

    <div class="category-grid">
      <?php foreach ($categories_meta as $category_name => $info): 
        $count = $db_counts[$category_name] ?? 0;
      ?>
        <a href="artists.php?category=<?php echo urlencode($category_name); ?>" class="category-card">
          <div class="category-icon">
            <?php echo $info['icon']; ?>
          </div>
          <h3 class="category-name"><?php echo $category_name; ?></h3>
          <p class="category-desc"><?php echo $info['desc']; ?></p>
          <div style="margin-top:12px; font-size:12px; font-weight:700; color:#7c3aed;">
            <?php echo (int)$count; ?> Active Artist<?php echo ((int)$count === 1) ? '' : 's'; ?> &rarr;
          </div>
        </a>
      <?php endforeach; ?>
    </div>
  </div>
</section>

<!-- How ArtSpotlight Works Teaser -->
<section class="section" style="background-color: #090614; color:#ffffff;">
  <div class="container">
    <div style="text-align:center; max-width:700px; margin:0 auto 48px;">
      <span class="hero-badge" style="background:rgba(253,224,71,0.15); color:#fde047;">3-WAY ECOSYSTEM</span>
      <h2 style="font-size:32px; font-weight:900; color:#ffffff; margin:12px 0;">How ArtSpotlight Works</h2>
      <p style="color:#94a3b8; font-size:15px; line-height:1.6;">
        Connecting performers with event managers and audiences through verified self-service management and proactive administrative oversight.
      </p>
    </div>

    <div style="display:grid; grid-template-columns: repeat(auto-fit, minmax(260px, 1fr)); gap:24px;">
      <div style="padding:28px; background:#120b24; border-radius:16px; border:1px solid #231645;">
        <span style="font-size:28px;">🔍</span>
        <h3 style="font-size:18px; font-weight:800; color:#ffffff; margin:14px 0 8px;">01. Discover &amp; Inquire</h3>
        <p style="font-size:13px; color:#94a3b8; line-height:1.6;">
          Search singers, painters, and dancers by skills or city. Inspect visitor reach and send direct performance booking inquiries.
        </p>
      </div>

      <div style="padding:28px; background:#120b24; border-radius:16px; border:1px solid #231645;">
        <span style="font-size:28px;">✨</span>
        <h3 style="font-size:18px; font-weight:800; color:#ffffff; margin:14px 0 8px;">02. Artist Management</h3>
        <p style="font-size:13px; color:#94a3b8; line-height:1.6;">
          Artists register their portfolio, monitor real-time "Who Saw My Profile" viewer analytics, and broadcast tour updates.
        </p>
      </div>

      <div style="padding:28px; background:#120b24; border-radius:16px; border:1px solid #231645;">
        <span style="font-size:28px;">🛡️</span>
        <h3 style="font-size:18px; font-weight:800; color:#ffffff; margin:14px 0 8px;">03. Verified Moderation</h3>
        <p style="font-size:13px; color:#94a3b8; line-height:1.6;">
          Administrators review new artist submissions, accept or decline applications, and inspect community reports to suspend violators.
        </p>
      </div>
    </div>

    <div style="text-align:center; margin-top:36px;">
      <a href="about.php" class="btn btn-secondary" style="border-color:#332066; color:#ffffff;">
        Read Comprehensive Platform Guide &rarr;
      </a>
    </div>
  </div>
</section>

<?php include __DIR__ . '/includes/footer.php'; ?>
