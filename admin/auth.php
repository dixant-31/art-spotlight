<?php
/**
 * ArtSpotlight — Admin Authentication Guard
 * File: admin/auth.php
 */
require_once __DIR__ . '/../includes/functions.php';

// Enforce login status
require_admin_auth();
?>
