<?php
/**
 * ArtSpotlight — Delete Artist (Admin CRUD Delete)
 * File: admin/delete-artist.php
 */
require_once __DIR__ . '/../config/database.php';
require_once __DIR__ . '/auth.php';

$artist_id = isset($_GET['id']) ? filter_var($_GET['id'], FILTER_VALIDATE_INT) : false;

if (!$artist_id) {
    set_flash_message('error', 'Invalid artist identifier for deletion.');
    header('Location: manage-artists.php');
    exit;
}

try {
    // Check if artist exists
    $stmt = $pdo->prepare("SELECT name, image FROM artists WHERE artist_id = :id LIMIT 1");
    $stmt->execute([':id' => $artist_id]);
    $artist = $stmt->fetch();

    if ($artist) {
        $artist_name = $artist['name'];
        $image_name = $artist['image'];

        // Remove local file if it's an uploaded image and not placeholder
        if (!empty($image_name) && !filter_var($image_name, FILTER_VALIDATE_URL) && $image_name !== 'placeholder.jpg') {
            $file_path = __DIR__ . '/../uploads/' . basename($image_name);
            if (file_exists($file_path) && is_file($file_path)) {
                @unlink($file_path);
            }
        }

        // Delete row from MySQL
        $del_stmt = $pdo->prepare("DELETE FROM artists WHERE artist_id = :id");
        $del_stmt->execute([':id' => $artist_id]);

        set_flash_message('success', "Artist '{$artist_name}' was successfully deleted from the portal.");
    } else {
        set_flash_message('error', "Artist record not found or already deleted.");
    }
} catch (PDOException $e) {
    set_flash_message('error', "Database error while deleting artist: " . $e->getMessage());
}

header('Location: manage-artists.php');
exit;
?>
