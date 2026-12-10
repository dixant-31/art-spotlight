<?php
/**
 * ArtSpotlight — Artist Portal Logout
 * File: artist/logout.php
 */
session_start();

unset($_SESSION['artist_logged_in']);
unset($_SESSION['artist_id']);
unset($_SESSION['artist_name']);
unset($_SESSION['artist_email']);

header('Location: login.php?logged_out=1');
exit;
?>
