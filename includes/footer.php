<?php
/**
 * ArtSpotlight — Public Site Footer Template
 * File: includes/footer.php
 */
if (!isset($base_path)) {
    $base_path = '';
}
?>
</main>

<footer class="site-footer">
  <div class="container">
    <div class="footer-grid">
      <div class="footer-col">
        <div style="display:flex; align-items:center; gap:10px; margin-bottom: 14px;">
          <div style="width:36px; height:36px; border-radius:10px; background:linear-gradient(135deg, #7c3aed, #4f46e5); display:flex; align-items:center; justify-content:center; color:#fde047; font-size:18px; font-weight:900;">
            ✦
          </div>
          <span style="font-size:22px; font-weight:900; color:#ffffff; letter-spacing:-0.5px;">
            Art<span style="color:#c084fc;">Spotlight</span>
          </span>
        </div>
        <p style="font-size: 14px; line-height: 1.7; max-width: 380px; color: #94a3b8;">
          Discover Talent. Explore Creativity. ArtSpotlight is a verified artist information portal connecting performers, painters, vocalists, and creators directly with audiences, talent curators, and booking managers.
        </p>
      </div>

      <div class="footer-col">
        <h4>Explore Platform</h4>
        <ul>
          <li><a href="<?php echo $base_path; ?>index.php">Home Showcase</a></li>
          <li><a href="<?php echo $base_path; ?>artists.php">All Artists Directory</a></li>
          <li><a href="<?php echo $base_path; ?>about.php">How It Works</a></li>
          <li><a href="<?php echo $base_path; ?>contact.php">Contact Coordination Desk</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Artist Disciplines</h4>
        <ul>
          <li><a href="<?php echo $base_path; ?>artists.php?category=Singers">Singers &amp; Vocalists</a></li>
          <li><a href="<?php echo $base_path; ?>artists.php?category=Painters">Painters &amp; Fine Art</a></li>
          <li><a href="<?php echo $base_path; ?>artists.php?category=Musicians">Instrumentalists</a></li>
          <li><a href="<?php echo $base_path; ?>artists.php?category=Dancers">Classical &amp; Modern Dancers</a></li>
          <li><a href="<?php echo $base_path; ?>artists.php?category=Photographers">Concert Photographers</a></li>
        </ul>
      </div>

      <div class="footer-col">
        <h4>Portals &amp; Safety</h4>
        <ul>
          <li><a href="<?php echo $base_path; ?>artist/login.php" style="color:#c084fc; font-weight:600;">✦ Artist Dashboard</a></li>
          <li><a href="<?php echo $base_path; ?>artist/register.php">Join as an Artist</a></li>
          <li><a href="<?php echo $base_path; ?>admin/login.php">★ Administrator Desk</a></li>
          <li style="margin-top:8px; font-size:12px; color:#64748b;">
            Secure session guards &bull; PDO prepared statements &bull; XSS protection
          </li>
        </ul>
      </div>
    </div>

    <div class="footer-bottom">
      <p>&copy; <?php echo date('Y'); ?> ArtSpotlight. All rights reserved. Built with Core PHP 8 and MySQL for XAMPP.</p>
      <p>Crafted for creative arts discovery and talent curation.</p>
    </div>
  </div>
</footer>

<script src="<?php echo (!empty($base_path) ? rtrim($base_path, '/') . '/' : ''); ?>assets/js/script.js"></script>
</body>
</html>
