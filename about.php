<?php
/**
 * ArtSpotlight — How It Works (About Page)
 * File: about.php
 */
$page_title = 'How It Works — ArtSpotlight Artist Discovery & Moderation';
$current_page = 'about';
$base_path = '';

require_once __DIR__ . '/includes/functions.php';
include __DIR__ . '/includes/header.php';
?>

<div class="container section">
  <div class="section-header" style="text-align: center; max-width: 800px; margin: 0 auto 40px;">
    <span style="display: inline-block; padding: 4px 14px; background: rgba(124, 58, 237, 0.1); color: var(--accent); border-radius: 9999px; font-size: 12px; font-weight: 700; text-transform: uppercase; letter-spacing: 1px; margin-bottom: 12px;">
      Platform Ecosystem &amp; Guide
    </span>
    <h1 class="section-title" style="font-size: 36px; font-weight: 900; color: var(--primary); margin-bottom: 12px;">
      How ArtSpotlight Works
    </h1>
    <p class="section-subtitle" style="font-size: 16px; color: var(--text-muted); line-height: 1.6;">
      ArtSpotlight connects verified creative artists directly with event curators, patrons, and cultural organizers through a transparent 3-way platform: discovery, self-service artist management, and proactive administrative moderation.
    </p>
  </div>

  <div style="max-width: 1000px; margin: 0 auto; display: flex; flex-direction: column; gap: 32px;">
    
    <!-- 3 Pillars Grid -->
    <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(280px, 1fr)); gap: 24px;">
      
      <!-- Role 1: For Audiences & Curators -->
      <div class="info-card" style="border-top: 4px solid var(--accent); position: relative;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 14px;">
          <span style="width: 32px; height: 32px; border-radius: 8px; background: rgba(124, 58, 237, 0.15); color: var(--accent); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">01</span>
          <h2 style="font-size: 18px; font-weight: 800; color: var(--primary); margin: 0;">For Curators &amp; Audiences</h2>
        </div>
        <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6; margin-bottom: 16px;">
          Effortlessly discover exceptional talent across 8 specialized disciplines.
        </p>
        <ul style="font-size: 13px; color: #334155; line-height: 1.8; padding-left: 20px;">
          <li><strong>Instant Multi-Discipline Search:</strong> Filter vocalists, painters, guitarists, and dancers by city or skillset.</li>
          <li><strong>Direct Inquiry Desk:</strong> Send verified performance or booking requests directly to the performer.</li>
          <li><strong>Real-Time Broadcasts:</strong> Read live concert tour dates, gallery exhibitions, and release announcements.</li>
          <li><strong>Community Reporting:</strong> Flag inappropriate or inaccurate profiles to the moderation desk with 1 click.</li>
        </ul>
      </div>

      <!-- Role 2: For Verified Artists -->
      <div class="info-card" style="border-top: 4px solid var(--gold); position: relative;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 14px;">
          <span style="width: 32px; height: 32px; border-radius: 8px; background: rgba(245, 158, 11, 0.15); color: var(--gold); display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">02</span>
          <h2 style="font-size: 18px; font-weight: 800; color: var(--primary); margin: 0;">For Creative Artists</h2>
        </div>
        <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6; margin-bottom: 16px;">
          A dedicated portal to manage your identity, track interest, and share news.
        </p>
        <ul style="font-size: 13px; color: #334155; line-height: 1.8; padding-left: 20px;">
          <li><strong>Instant Self-Registration:</strong> Create your profile with portfolio links, media links, bio, and high-res photo.</li>
          <li><strong>"Who Saw My Profile" Analytics:</strong> View transparent visitor history logs (visitor role, city, device, and timestamp).</li>
          <li><strong>Time-to-Time Updates:</strong> Post live date announcements that broadcast across the site and your profile page.</li>
          <li><strong>Live Booking Inbox:</strong> Review and respond to event inquiries directly from your artist dashboard.</li>
        </ul>
      </div>

      <!-- Role 3: For Administrators -->
      <div class="info-card" style="border-top: 4px solid #10b981; position: relative;">
        <div style="display: flex; align-items: center; gap: 10px; margin-bottom: 14px;">
          <span style="width: 32px; height: 32px; border-radius: 8px; background: rgba(16, 185, 129, 0.15); color: #10b981; display: flex; align-items: center; justify-content: center; font-weight: 800; font-size: 14px;">03</span>
          <h2 style="font-size: 18px; font-weight: 800; color: var(--primary); margin: 0;">For Administrators</h2>
        </div>
        <p style="font-size: 14px; color: var(--text-muted); line-height: 1.6; margin-bottom: 16px;">
          Comprehensive moderation tools to ensure high quality and platform safety.
        </p>
        <ul style="font-size: 13px; color: #334155; line-height: 1.8; padding-left: 20px;">
          <li><strong>Application Verification:</strong> Review new artist submissions; Accept into public catalog or Decline with notes.</li>
          <li><strong>Safety Moderation Desk:</strong> Review reports submitted by visitors; Suspend flagged artists immediately if needed.</li>
          <li><strong>Full CRUD Control:</strong> Edit profiles, update categories, or safely remove inactive accounts.</li>
          <li><strong>Platform Metrics:</strong> Monitor total active artists, pending approvals, and category distributions.</li>
        </ul>
      </div>

    </div>

    <!-- Step-by-Step Flow Chart -->
    <div class="info-card" style="background: #ffffff;">
      <h3 style="font-size: 20px; font-weight: 800; color: var(--primary); margin-bottom: 18px;">
        Lifecycle of an Artist on ArtSpotlight
      </h3>
      <div style="display: grid; grid-template-columns: repeat(auto-fit, minmax(200px, 1fr)); gap: 16px;">
        <div style="padding: 16px; background: #f8fafc; border-radius: 12px; border: 1px solid var(--border-color);">
          <strong style="color: var(--accent); display: block; margin-bottom: 6px; font-size: 14px;">Step 1: Sign Up</strong>
          <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Artist submits registration with bio, skills, and image. Status starts as Pending.</p>
        </div>
        <div style="padding: 16px; background: #f8fafc; border-radius: 12px; border: 1px solid var(--border-color);">
          <strong style="color: var(--accent); display: block; margin-bottom: 6px; font-size: 14px;">Step 2: Admin Review</strong>
          <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Admin checks credentials and clicks "Accept" to verify and publish to public directory.</p>
        </div>
        <div style="padding: 16px; background: #f8fafc; border-radius: 12px; border: 1px solid var(--border-color);">
          <strong style="color: var(--accent); display: block; margin-bottom: 6px; font-size: 14px;">Step 3: Engagement</strong>
          <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Curators discover the artist; views and visitor history are recorded in real time.</p>
        </div>
        <div style="padding: 16px; background: #f8fafc; border-radius: 12px; border: 1px solid var(--border-color);">
          <strong style="color: var(--accent); display: block; margin-bottom: 6px; font-size: 14px;">Step 4: Broadcasts</strong>
          <p style="font-size: 13px; color: var(--text-muted); margin: 0;">Artist posts tour updates and new releases directly to their profile and live feed.</p>
        </div>
      </div>
    </div>

    <!-- Quick Links Bar -->
    <div style="display: flex; flex-wrap: wrap; justify-content: center; gap: 14px; padding: 20px 0;">
      <a href="artists.php" class="btn btn-primary" style="padding: 12px 24px;">Explore Artist Directory &rarr;</a>
      <a href="artist/register.php" class="btn btn-gold" style="padding: 12px 24px;">Join as an Artist</a>
      <a href="contact.php" class="btn" style="padding: 12px 24px; border: 1px solid var(--border-color); background: white;">Contact Coordination Desk</a>
    </div>

  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
