<?php
/**
 * ArtSpotlight — Artist Portal Auth Guard
 * File: artist/auth.php
 */
require_once __DIR__ . '/../includes/functions.php';

if (!isset($_SESSION['artist_logged_in']) || $_SESSION['artist_logged_in'] !== true) {
    header('Location: login.php?error=unauthorized');
    exit;
}
?>
