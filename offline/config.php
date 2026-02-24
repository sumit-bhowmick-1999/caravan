<?php
// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'visit_tracker');

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Tracking settings
define('TRACK_ADMIN_PAGES', false); // Set to false to exclude admin pages
define('TRACKED_PAGES', ['index.php']); // Only track these pages
?>