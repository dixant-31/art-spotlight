/**
 * ArtSpotlight — Frontend JavaScript
 * Mobile menu toggle, delete confirmations, image preview
 */

document.addEventListener('DOMContentLoaded', function () {
  // 1. Mobile Menu Toggle
  const mobileToggle = document.getElementById('mobileMenuToggle');
  const navLinks = document.getElementById('navLinks');

  if (mobileToggle && navLinks) {
    mobileToggle.addEventListener('click', function () {
      navLinks.classList.toggle('open');
    });
  }

  // 2. Delete Confirmation modal / alert
  const deleteButtons = document.querySelectorAll('.confirm-delete');
  deleteButtons.forEach(function (button) {
    button.addEventListener('click', function (e) {
      const artistName = this.getAttribute('data-name') || 'this artist';
      const confirmed = confirm(`Are you sure you want to permanently delete "${artistName}"? This action cannot be undone.`);
      if (!confirmed) {
        e.preventDefault();
      }
    });
  });

  // 3. Image Upload Live Preview (Admin forms)
  const imageInput = document.getElementById('artist_image');
  const previewContainer = document.getElementById('image_preview_box');
  const previewImg = document.getElementById('image_preview');

  if (imageInput && previewImg) {
    imageInput.addEventListener('change', function () {
      const file = this.files[0];
      if (file) {
        // Check size (Max 2MB)
        if (file.size > 2 * 1024 * 1024) {
          alert('Warning: Image file size must be less than 2MB.');
          this.value = '';
          return;
        }

        const reader = new FileReader();
        reader.onload = function (e) {
          previewImg.src = e.target.result;
          if (previewContainer) previewContainer.style.display = 'block';
        };
        reader.readAsDataURL(file);
      }
    });
  }
});
