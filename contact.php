<?php
/**
 * ArtSpotlight — Contact Us Page
 * File: contact.php
 */
$page_title = 'Contact Us — ArtSpotlight Portal';
$current_page = 'contact';
$base_path = '';

require_once __DIR__ . '/includes/functions.php';

$success_msg = '';
$error_msg = '';
$prefill_inquiry = isset($_GET['inquiry']) ? trim($_GET['inquiry']) : '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = isset($_POST['name']) ? trim($_POST['name']) : '';
    $email = isset($_POST['email']) ? trim($_POST['email']) : '';
    $subject = isset($_POST['subject']) ? trim($_POST['subject']) : '';
    $message = isset($_POST['message']) ? trim($_POST['message']) : '';

    if (empty($name) || empty($email) || empty($message)) {
        $error_msg = 'Please complete all required fields (Name, Email, and Message).';
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $error_msg = 'Please provide a valid email address.';
    } else {
        // Safe mock handling for local academic demo without SMTP dependency
        $success_msg = "Thank you, " . htmlspecialchars($name, ENT_QUOTES, 'UTF-8') . "! Your message has been received and logged successfully. Our student project coordinator will respond soon.";
    }
}

include __DIR__ . '/includes/header.php';
?>

<div class="container section">
  <div class="section-header">
    <h1 class="section-title">Get in Touch</h1>
    <p class="section-subtitle">
      Have an artist recommendation, collaboration proposal, or project question? Send us a note below.
    </p>
  </div>

  <div style="max-width: 860px; margin: 0 auto; display: grid; grid-template-columns: repeat(auto-fit, minmax(320px, 1fr)); gap: 32px;">
    <!-- Contact Info -->
    <div class="info-card">
      <h3 style="font-size: 20px; color: #1e113a; margin-bottom: 16px;">Portal Information</h3>
      <p style="color: #475569; font-size: 14px; margin-bottom: 20px;">
        ArtSpotlight is maintained as an individual student project at the Department of Computer Applications.
      </p>

      <div style="display: flex; flex-direction: column; gap: 16px; font-size: 14px;">
        <div style="display: flex; gap: 12px; align-items: center;">
          <span style="font-size: 20px;">📍</span>
          <div>
            <strong>Campus Project Desk:</strong><br>
            <span style="color: #64748b;">Computer Applications Lab, Academic Block IV</span>
          </div>
        </div>

        <div style="display: flex; gap: 12px; align-items: center;">
          <span style="font-size: 20px;">📧</span>
          <div>
            <strong>Project Email:</strong><br>
            <span style="color: #64748b;">artspotlight.project2027@example.edu</span>
          </div>
        </div>

        <div style="display: flex; gap: 12px; align-items: center;">
          <span style="font-size: 20px;">🕒</span>
          <div>
            <strong>Project Support Hours:</strong><br>
            <span style="color: #64748b;">Monday – Friday: 9:00 AM – 5:00 PM</span>
          </div>
        </div>
      </div>
    </div>

    <!-- Contact Form -->
    <div class="info-card">
      <h3 style="font-size: 20px; color: #1e113a; margin-bottom: 16px;">Send a Message</h3>

      <?php if (!empty($success_msg)): ?>
        <div class="alert alert-success">
          <?php echo $success_msg; ?>
        </div>
      <?php endif; ?>

      <?php if (!empty($error_msg)): ?>
        <div class="alert alert-error">
          <?php echo $error_msg; ?>
        </div>
      <?php endif; ?>

      <form action="contact.php" method="POST">
        <div style="margin-bottom: 16px;">
          <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #334155;">Full Name *</label>
          <input type="text" name="name" class="form-input" style="width: 100%;" required placeholder="e.g. John Doe">
        </div>

        <div style="margin-bottom: 16px;">
          <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #334155;">Email Address *</label>
          <input type="email" name="email" class="form-input" style="width: 100%;" required placeholder="e.g. john@example.com">
        </div>

        <div style="margin-bottom: 16px;">
          <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #334155;">Subject</label>
          <input type="text" name="subject" class="form-input" style="width: 100%;" 
                 value="<?php echo !empty($prefill_inquiry) ? 'Inquiry regarding ' . sanitize($prefill_inquiry) : ''; ?>" 
                 placeholder="e.g. Artist Inquiry">
        </div>

        <div style="margin-bottom: 20px;">
          <label style="display: block; font-size: 13px; font-weight: 600; margin-bottom: 6px; color: #334155;">Message *</label>
          <textarea name="message" class="form-input" style="width: 100%; min-height: 110px;" required placeholder="Write your message here..."></textarea>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">
          Submit Message
        </button>
      </form>
    </div>
  </div>
</div>

<?php include __DIR__ . '/includes/footer.php'; ?>
