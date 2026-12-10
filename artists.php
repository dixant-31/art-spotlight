<?php
/**
 * ArtSpotlight — Explore Artists Directory
 * File: artists.php
 * Description: Filter, search, and explore all approved creative artists in MySQL.
 */
$page_title = 'Explore Artists Directory — ArtSpotlight';
$current_page = 'artists';
$base_path = '';

require_once __DIR__ . '/config/database.php';
require_once __DIR__ . '/includes/functions.php';

// Capture search query and category filter
$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';
$selected_category = isset($_GET['category']) ? trim($_GET['category']) : '';

// Build prepared SQL query (Only approved artists show on public directory)
$sql = "SELECT * FROM artists WHERE status = 'approved'";
$params = [];

if (!empty($search_query)) {
    $sql .= " AND (name LIKE :s_name OR biography LIKE :s_bio OR skills LIKE :s_skills OR location LIKE :s_loc)";
    $search_param = '%' . $search_query . '%';
    $params[':s_name'] = $search_param;
    $params[':s_bio'] = $search_param;
    $params[':s_skills'] = $search_param;
    $params[':s_loc'] = $search_param;
}

if (!empty($selected_category)) {
    $sql .= " AND category = :category";
    $params[':category'] = $selected_category;
}

$sql .= " ORDER BY views_count DESC, artist_id DESC";

try {
    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $artists = $stmt->fetchAll();
} catch (PDOException $e) {
    $artists = [];
}

$all_categories = get_categories();

include __DIR__ . '/includes/header.php';
?>

<div class="container section">
  <div class="section-header">
    <div class="section-kicker">VERIFIED ARTIST DIRECTORY</div>
    <h1 class="section-title">Explore Creative Talent</h1>
    <p class="section-subtitle">
      Discover exceptional singers, painters, instrumentalists, and performers. Filter by discipline or search by location and skill.
    </p>
  </div>

  <!-- Filter & Search Form -->
  <div class="filter-bar">
    <form action="artists.php" method="GET" class="search-form" style="width:100%; display:flex; flex-wrap:wrap; gap:12px; align-items:center;">
      <input type="text" 
             name="search" 
             class="form-input" 
             style="flex-grow:1; min-width:240px;"
             placeholder="Search by name, instrument, genre, or city..." 
             value="<?php echo sanitize($search_query); ?>">

      <select name="category" class="form-select" style="min-width:180px;">
        <option value="">All Categories</option>
        <?php foreach ($all_categories as $cat): ?>
          <option value="<?php echo sanitize($cat); ?>" <?php echo ($selected_category === $cat) ? 'selected' : ''; ?>>
            <?php echo sanitize($cat); ?>
          </option>
        <?php endforeach; ?>
      </select>

      <button type="submit" class="btn btn-primary" style="padding: 10px 22px;">
        Filter
      </button>

      <?php if (!empty($search_query) || !empty($selected_category)): ?>
        <a href="artists.php" class="btn btn-outline" style="padding: 10px 16px;">
          ✕ Clear Filters
        </a>
      <?php endif; ?>
    </form>

    <div style="font-size: 14px; color: #64748b; font-weight: 600; margin-top:10px;">
      Showing <strong><?php echo count($artists); ?></strong> verified artist<?php echo count($artists) === 1 ? '' : 's'; ?>
      <?php if ($selected_category): ?>in <strong><?php echo sanitize($selected_category); ?></strong><?php endif; ?>
    </div>
  </div>

  <!-- Quick Category Pills -->
  <div style="display:flex; flex-wrap:wrap; gap:8px; margin-bottom:28px;">
    <a href="artists.php" class="quick-pill <?php echo empty($selected_category) ? 'active' : ''; ?>">
      All
    </a>
    <?php foreach ($all_categories as $cat): ?>
      <a href="artists.php?category=<?php echo urlencode($cat); ?><?php echo !empty($search_query) ? '&search=' . urlencode($search_query) : ''; ?>" 
         class="quick-pill <?php echo ($selected_category === $cat) ? 'active' : ''; ?>">
        <?php echo sanitize($cat); ?>
      </a>
    <?php endforeach; ?>
  </div>

  <!-- Artist Cards Grid -->
  <?php if (!empty($artists)): ?>
    <div class="artist-grid">
      <?php foreach ($artists as $artist): ?>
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
              <small style="color: #64748b; font-weight: 700; display: block; margin-bottom: 4px; font-size:11px; text-transform:uppercase;">Specialties:</small>
              <div style="font-size: 12px; color: #475569;">
                <?php 
                  $skill_list = explode(',', $artist['skills']);
                  $trimmed = array_slice($skill_list, 0, 2);
                  echo sanitize(implode(' • ', array_map('trim', $trimmed)));
                ?>
              </div>
            </div>

            <div class="artist-card-footer">
              <a href="artist-details.php?id=<?php echo (int)$artist['artist_id']; ?>" class="btn btn-primary" style="width: 100%; text-align:center;">
                View Profile &amp; Contact &rarr;
              </a>
            </div>
          </div>
        </div>
      <?php endforeach; ?>
    </div>

  <?php else: ?>
    <!-- Friendly Empty State -->
    <div style="text-align: center; padding: 60px 20px; background: #ffffff; border-radius: 16px; border: 1px solid #e2e8f0; margin-top: 20px;">
      <div style="font-size: 48px; margin-bottom: 12px;">🔍</div>
      <h3 style="font-size: 22px; color: #1e113a; margin-bottom: 8px;">No Artists Found</h3>
      <p style="color: #64748b; font-size: 15px; max-width: 480px; margin: 0 auto 24px;">
        No active artists found matching your criteria. Try resetting the filters or searching for another instrument or location.
      </p>
      <a href="artists.php" class="btn btn-primary">
        Reset Search &amp; View All Artists
      </a>
    </div>
  <?php endif; ?>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
