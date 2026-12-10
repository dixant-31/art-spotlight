-- ========================================================
-- ArtSpotlight — Artist Information Portal
-- Database Setup Script (MySQL 5.7+ / 8.0+ & MariaDB 10.3+)
-- Academic Year: 2026–2027 (BCA / MCA Project)
-- Database Name: artspotlight_db
-- ========================================================

SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

CREATE DATABASE IF NOT EXISTS `artspotlight_db` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE `artspotlight_db`;

-- --------------------------------------------------------
-- 1. Table structure for table `admins`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `admin_id` INT AUTO_INCREMENT PRIMARY KEY,
  `username` VARCHAR(100) NOT NULL UNIQUE,
  `password_hash` VARCHAR(255) NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 2. Table structure for table `artists`
-- --------------------------------------------------------
DROP TABLE IF EXISTS `artists`;
CREATE TABLE `artists` (
  `artist_id` INT AUTO_INCREMENT PRIMARY KEY,
  `name` VARCHAR(100) NOT NULL,
  `email` VARCHAR(150) UNIQUE DEFAULT NULL,
  `password_hash` VARCHAR(255) DEFAULT NULL,
  `category` VARCHAR(50) NOT NULL,
  `biography` TEXT NOT NULL,
  `skills` TEXT NOT NULL,
  `experience` VARCHAR(100) NOT NULL,
  `location` VARCHAR(100) DEFAULT 'Mumbai',
  `image` VARCHAR(255) DEFAULT 'placeholder.svg',
  `social_link` VARCHAR(255) DEFAULT NULL,
  `contact_info` VARCHAR(255) DEFAULT NULL,
  `status` ENUM('approved', 'pending', 'declined', 'suspended') DEFAULT 'approved',
  `status_reason` VARCHAR(255) DEFAULT NULL,
  `views_count` INT DEFAULT 1,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  `updated_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP ON UPDATE CURRENT_TIMESTAMP,
  INDEX `idx_category` (`category`),
  INDEX `idx_name` (`name`),
  INDEX `idx_email` (`email`),
  INDEX `idx_status` (`status`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 3. Table structure for table `artist_updates` (Time-to-Time Updates)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `artist_updates`;
CREATE TABLE `artist_updates` (
  `update_id` INT AUTO_INCREMENT PRIMARY KEY,
  `artist_id` INT NOT NULL,
  `title` VARCHAR(255) NOT NULL,
  `content` TEXT NOT NULL,
  `tag` VARCHAR(100) DEFAULT 'Announcement',
  `date` DATE NOT NULL,
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_updates_artist` FOREIGN KEY (`artist_id`) REFERENCES `artists`(`artist_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 4. Table structure for table `profile_views_log` (Who Saw Profile History)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `profile_views_log`;
CREATE TABLE `profile_views_log` (
  `view_id` INT AUTO_INCREMENT PRIMARY KEY,
  `artist_id` INT NOT NULL,
  `viewer_name` VARCHAR(150) NOT NULL,
  `viewer_city` VARCHAR(100) NOT NULL,
  `device_type` VARCHAR(100) NOT NULL,
  `viewed_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_views_artist` FOREIGN KEY (`artist_id`) REFERENCES `artists`(`artist_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 5. Table structure for table `artist_reports` (Safety & Moderation Desk)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `artist_reports`;
CREATE TABLE `artist_reports` (
  `report_id` INT AUTO_INCREMENT PRIMARY KEY,
  `artist_id` INT NOT NULL,
  `reason` VARCHAR(150) NOT NULL,
  `details` TEXT NOT NULL,
  `reporter_email` VARCHAR(150) NOT NULL,
  `status` ENUM('pending', 'reviewed', 'action_taken', 'dismissed') DEFAULT 'pending',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_reports_artist` FOREIGN KEY (`artist_id`) REFERENCES `artists`(`artist_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 6. Table structure for table `artist_inquiries` (Direct Booking Messages)
-- --------------------------------------------------------
DROP TABLE IF EXISTS `artist_inquiries`;
CREATE TABLE `artist_inquiries` (
  `inquiry_id` INT AUTO_INCREMENT PRIMARY KEY,
  `artist_id` INT NOT NULL,
  `sender_name` VARCHAR(100) NOT NULL,
  `sender_email` VARCHAR(150) NOT NULL,
  `event_type` VARCHAR(100) NOT NULL,
  `message` TEXT NOT NULL,
  `status` ENUM('unread', 'read', 'replied') DEFAULT 'unread',
  `created_at` TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  CONSTRAINT `fk_inquiries_artist` FOREIGN KEY (`artist_id`) REFERENCES `artists`(`artist_id`) ON DELETE CASCADE
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- 7. Seed Administrator Account (Username: admin / Password: admin123)
-- --------------------------------------------------------
INSERT INTO `admins` (`admin_id`, `username`, `password_hash`, `created_at`) VALUES
(1, 'admin', '$2y$12$WGfaqS09H9TupcHyGBf8tu2unuQFVCKQ1QpSJt910xLzLAU3NIafO', CURRENT_TIMESTAMP)
ON DUPLICATE KEY UPDATE `username` = 'admin';

-- --------------------------------------------------------
-- 8. Seed Sample Artists (Password for all: artist123)
-- --------------------------------------------------------
INSERT INTO `artists` (`artist_id`, `name`, `email`, `password_hash`, `category`, `biography`, `skills`, `experience`, `location`, `image`, `social_link`, `contact_info`, `status`, `views_count`, `created_at`) VALUES
(1, 'Aarav Sharma', 'aarav.sharma.booking@gmail.com', '$2y$12$qEGywY7PPhJui3k6ohiLi.KQATJZQxpUD3qDcPtR3wa1KvaN1wp6y', 'Singers', 'Classical and contemporary vocalist trained in Hindustani semi-classical and soulful indie acoustic melodies. Performed over 150 live concerts across regional music festivals.', 'Vocal Range F2-G5, Classical Raags, Harmonium, Live Stage Performance', '8+ Years', 'Mumbai', 'https://images.unsplash.com/photo-1516280440614-37939bbacd81?auto=format&fit=crop&w=800&q=80', 'https://instagram.com/aaravsharmamusic', 'aarav.sharma.booking@gmail.com', 'approved', 1420, CURRENT_TIMESTAMP),
(2, 'Priya Kulkarni', 'priya.finearts@gmail.com', '$2y$12$qEGywY7PPhJui3k6ohiLi.KQATJZQxpUD3qDcPtR3wa1KvaN1wp6y', 'Painters', 'Contemporary oil and acrylic canvas painter specialized in Indian heritage landscapes, impressionist portraits, and textured palette-knife modern art.', 'Oil Painting, Acrylic Canvas, Palette Knife, Heritage Murals', '6+ Years', 'Pune', 'https://images.unsplash.com/photo-1534528741775-53994a69daeb?auto=format&fit=crop&w=800&q=80', 'https://instagram.com/priyakulkarni_art', 'priya.finearts@gmail.com', 'approved', 980, CURRENT_TIMESTAMP),
(3, 'Marcus Vance', 'marcus.vance.guitar@gmail.com', '$2y$12$qEGywY7PPhJui3k6ohiLi.KQATJZQxpUD3qDcPtR3wa1KvaN1wp6y', 'Musicians', 'Fingerstyle and flamenco acoustic guitarist with extensive studio session experience, instrumental compositions, and ambient film score arrangements.', 'Fingerstyle Guitar, Flamenco Rhythms, Studio Production, Improvisation', '10+ Years', 'Goa', 'https://images.unsplash.com/photo-1507003211169-0a1dd7228f2d?auto=format&fit=crop&w=800&q=80', 'https://youtube.com/@marcusvanceguitar', 'marcus.vance.guitar@gmail.com', 'approved', 1150, CURRENT_TIMESTAMP),
(4, 'Elena Rostova', 'elena.danceensemble@gmail.com', '$2y$12$qEGywY7PPhJui3k6ohiLi.KQATJZQxpUD3qDcPtR3wa1KvaN1wp6y', 'Dancers', 'Classical ballet soloist and contemporary choreographer exploring cross-cultural performance art, stage direction, and emotive storytelling through dance.', 'Classical Ballet, Contemporary Dance, Stage Choreography, Flexibility Training', '7+ Years', 'Bangalore', 'https://images.unsplash.com/photo-1517841905240-472988babdf9?auto=format&fit=crop&w=800&q=80', 'https://instagram.com/elenarostovadance', 'elena.danceensemble@gmail.com', 'approved', 840, CURRENT_TIMESTAMP),
(5, 'Leo Gallagher', 'leo.photo.creative@gmail.com', '$2y$12$qEGywY7PPhJui3k6ohiLi.KQATJZQxpUD3qDcPtR3wa1KvaN1wp6y', 'Photographers', 'Editorial and concert photographer capturing dynamic live performance energy, fine art monochrome portraits, and cultural street documentary photography.', 'Concert Photography, Medium Format Digital, Studio Lighting, Color Grading', '5+ Years', 'Kolkata', 'https://images.unsplash.com/photo-1522075469751-3a6694fb2f61?auto=format&fit=crop&w=800&q=80', 'https://instagram.com/leogallagher_photo', 'leo.photo.creative@gmail.com', 'approved', 690, CURRENT_TIMESTAMP),
(6, 'Samantha Wright', 'sam.wright.management@gmail.com', '$2y$12$qEGywY7PPhJui3k6ohiLi.KQATJZQxpUD3qDcPtR3wa1KvaN1wp6y', 'Actors', 'Method actor and theater performer with extensive experience in experimental black box theater, monologue festivals, and voiceover dramas.', 'Method Acting, Voice Modulation, Improvisation, Stage Combat', '5+ Years', 'Delhi NCR', 'https://images.unsplash.com/photo-1494790108377-be9c29b29330?auto=format&fit=crop&w=800&q=80', 'https://instagram.com/samwright.actor', 'sam.wright.management@gmail.com', 'approved', 530, CURRENT_TIMESTAMP),
(7, 'DJ Kaelen Nova', 'bookings.kaelen@soundwave.com', '$2y$12$qEGywY7PPhJui3k6ohiLi.KQATJZQxpUD3qDcPtR3wa1KvaN1wp6y', 'DJs', 'Electronic music producer and resident festival DJ spinning progressive house, melodic techno, and deep lounge soundscapes with seamless live remixes.', 'Live Beatmixing, Pioneer CDJ-3000, Ableton Live, Sound Engineering', '9+ Years', 'Goa & Bangalore', 'https://images.unsplash.com/photo-1500648767791-00dcc994a43e?auto=format&fit=crop&w=800&q=80', 'https://soundcloud.com/djkaelennova', 'bookings.kaelen@soundwave.com', 'approved', 1680, CURRENT_TIMESTAMP),
(8, 'Zara Chen', 'zara.inkworks@gmail.com', '$2y$12$qEGywY7PPhJui3k6ohiLi.KQATJZQxpUD3qDcPtR3wa1KvaN1wp6y', 'Other Artists', 'Traditional and contemporary calligraphy artist, specialized in Japanese Shodo, metallic gilding on handmade parchment, and architectural signage.', 'Japanese Shodo, Copperplate Calligraphy, Gold Leaf Gilding, Typography', '4+ Years', 'Jaipur', 'https://images.unsplash.com/photo-1544005313-94ddf0286df2?auto=format&fit=crop&w=800&q=80', 'https://instagram.com/zarachen_ink', 'zara.inkworks@gmail.com', 'approved', 410, CURRENT_TIMESTAMP),
(9, 'Rohan Mehra', 'rohan.tabla.fusion@gmail.com', '$2y$12$qEGywY7PPhJui3k6ohiLi.KQATJZQxpUD3qDcPtR3wa1KvaN1wp6y', 'Musicians', 'Classical Tabla maestro blending Indian classical percussion rhythms with Western jazz funk beats. Seeking verification to reach corporate events.', 'Classical Tabla, Teental, Fusion Percussion, Live Sound Design', '6+ Years', 'Lucknow', 'https://images.unsplash.com/photo-1539571696357-5a69c17a67c6?auto=format&fit=crop&w=800&q=80', 'https://youtube.com/@rohanpercussion', 'rohan.tabla.fusion@gmail.com', 'pending', 45, CURRENT_TIMESTAMP);

-- --------------------------------------------------------
-- 9. Seed Time-to-Time Announcements
-- --------------------------------------------------------
INSERT INTO `artist_updates` (`update_id`, `artist_id`, `title`, `content`, `tag`, `date`, `created_at`) VALUES
(1, 1, 'Autumn Indie Soul Tour Announced!', 'Thrilled to reveal 4 intimate theater shows across Mumbai, Delhi, and Bangalore this November. New acoustic compositions will be performed live.', 'Concert Tour', '2026-10-18', CURRENT_TIMESTAMP),
(2, 1, 'New Semi-Classical Single "Bhairav Mornings" Released', 'Recorded with live harmonium and acoustic cello. Check it out on Spotify and Apple Music.', 'Release', '2026-10-10', CURRENT_TIMESTAMP),
(3, 2, 'Solo Gallery Exhibition at Heritage Guild', 'My new 12-canvas series "Luminous Monsoon Studies" will be on public display from Oct 25 to Nov 5. Free entry for art students!', 'Exhibition', '2026-10-16', CURRENT_TIMESTAMP)
ON DUPLICATE KEY UPDATE `title` = VALUES(`title`);

-- --------------------------------------------------------
-- 10. Seed Profile View Logs (Who Saw Profile History)
-- --------------------------------------------------------
INSERT INTO `profile_views_log` (`view_id`, `artist_id`, `viewer_name`, `viewer_city`, `device_type`, `viewed_at`) VALUES
(1, 1, 'Festival Talent Curator (St. Xavier College)', 'Mumbai', 'Desktop (Chrome / Windows)', CURRENT_TIMESTAMP),
(2, 1, 'Cultural Fest Scout (Sunburn Festival)', 'Delhi', 'Mobile (Safari / iOS)', CURRENT_TIMESTAMP),
(3, 1, 'Luxury Wedding Event Planner', 'Jaipur', 'Tablet (iPad Pro / iPadOS)', CURRENT_TIMESTAMP),
(4, 2, 'Gallery Director (Jehangir Art Gallery)', 'Mumbai', 'Desktop (Firefox / macOS)', CURRENT_TIMESTAMP)
ON DUPLICATE KEY UPDATE `viewer_name` = VALUES(`viewer_name`);

-- --------------------------------------------------------
-- 11. Seed Sample Moderation Report
-- --------------------------------------------------------
INSERT INTO `artist_reports` (`report_id`, `artist_id`, `reason`, `details`, `reporter_email`, `status`, `created_at`) VALUES
(1, 7, 'Incorrect contact info', 'The booking email provided bounced back when attempting to schedule a fest appearance.', 'festcoordinator@gmail.com', 'pending', CURRENT_TIMESTAMP)
ON DUPLICATE KEY UPDATE `reason` = VALUES(`reason`);

SET FOREIGN_KEY_CHECKS = 1;
