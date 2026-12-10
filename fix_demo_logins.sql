-- ArtSpotlight demo login repair
-- Run ONLY this file in phpMyAdmin with artspotlight_db selected.
-- This updates the built-in demo admin and sample demo artists only.
-- It does not drop tables or delete artist records.
UPDATE admins
SET password_hash = '$2y$12$WGfaqS09H9TupcHyGBf8tu2unuQFVCKQ1QpSJt910xLzLAU3NIafO'
WHERE username = 'admin';

UPDATE artists
SET password_hash = '$2y$12$qEGywY7PPhJui3k6ohiLi.KQATJZQxpUD3qDcPtR3wa1KvaN1wp6y'
WHERE email IN (
  'aarav.sharma.booking@gmail.com',
  'priya.finearts@gmail.com',
  'marcus.vance.guitar@gmail.com',
  'elena.danceensemble@gmail.com',
  'leo.photo.creative@gmail.com',
  'sam.wright.management@gmail.com',
  'bookings.kaelen@soundwave.com'
);
