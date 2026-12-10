<?php
/**
 * ArtSpotlight — Artist Information Portal
 * File: config/database.php
 * Description: High-Reliability PDO Database layer with Auto-Database Creation and Migration.
 *              Designed specifically for seamless plug-and-play operation in local XAMPP.
 */

// Default XAMPP MySQL credentials
$db_host = 'localhost';
$db_user = 'root';
$db_pass = '';          // Default XAMPP MySQL password is empty
$db_name = 'artspotlight_db';
$db_port = 3306;

$pdo = null;

$options = [
    PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
    PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    PDO::ATTR_EMULATE_PREPARES   => false,
];

try {
    // 1. Direct connection attempt to existing database
    $dsn = "mysql:host={$db_host};port={$db_port};dbname={$db_name};charset=utf8mb4";
    $pdo = new PDO($dsn, $db_user, $db_pass, $options);
} catch (PDOException $e) {
    // 2. If database does not exist (Error code 1049), auto-create and run schema!
    try {
        $server_dsn = "mysql:host={$db_host};port={$db_port};charset=utf8mb4";
        $server_pdo = new PDO($server_dsn, $db_user, $db_pass, [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION
        ]);

        // Auto-create database
        $server_pdo->exec("CREATE DATABASE IF NOT EXISTS `{$db_name}` DEFAULT CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;");

        // Connect to the newly created database
        $pdo = new PDO($dsn, $db_user, $db_pass, $options);

        // Run database.sql schema initialization
        $sql_file = __DIR__ . '/../database.sql';
        if (file_exists($sql_file)) {
            $sql_content = file_get_contents($sql_file);
            // Execute the schema statements
            $pdo->exec($sql_content);
        }
    } catch (Exception $fallback_error) {
        // Friendly diagnostic screen in case MySQL daemon isn't running or has custom password
        die("<div style='font-family:-apple-system,BlinkMacSystemFont,\"Segoe UI\",Roboto,sans-serif;padding:32px;background:#fef2f2;border:1px solid #fecaca;color:#991b1b;max-width:680px;margin:60px auto;border-radius:16px;box-shadow:0 10px 25px rgba(0,0,0,0.05);'>
            <div style='display:flex;align-items:center;gap:12px;margin-bottom:12px;'>
                <span style='font-size:28px;'>⚠️</span>
                <h2 style='margin:0;font-size:20px;color:#991b1b;'>MySQL Database Connection Notice</h2>
            </div>
            <p style='color:#7f1d1d;font-size:14px;line-height:1.6;'>
                ArtSpotlight was unable to connect to the MySQL daemon on <strong>{$db_host}:{$db_port}</strong>.
            </p>
            <div style='background:#fff;padding:16px;border-radius:10px;border:1px solid #fee2e2;margin:16px 0;font-size:13px;line-height:1.6;color:#334155;'>
                <strong>Quick XAMPP Checklist:</strong>
                <ol style='margin:8px 0 0 20px;padding:0;'>
                    <li>Open <strong>XAMPP Control Panel</strong> and click <strong>Start</strong> next to <strong>MySQL</strong>.</li>
                    <li>If you set a custom MySQL root password, update <code>\$db_pass = 'your_password';</code> in <code>config/database.php</code>.</li>
                    <li>Alternatively, open <a href='http://localhost/phpmyadmin/' target='_blank' style='color:#7c3aed;font-weight:bold;'>phpMyAdmin</a>, click <strong>Import</strong>, and upload <code>database.sql</code>.</li>
                </ol>
            </div>
            <details style='font-size:12px;color:#b91c1c;margin-top:12px;'>
                <summary style='cursor:pointer;font-weight:600;'>Technical error details</summary>
                <pre style='background:#fee2e2;padding:8px;border-radius:6px;overflow:auto;margin-top:6px;'>" . htmlspecialchars($fallback_error->getMessage()) . "</pre>
            </details>
        </div>");
    }
}
?>
