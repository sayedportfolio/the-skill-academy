<?php
define('WP_USE_THEMES', false);
require_once __DIR__ . '/wp-load.php';
global $wpdb;
echo 'DB Name: ' . $wpdb->dbname . "\n";
echo 'Table Prefix: ' . $wpdb->prefix . "\n";
$tables = $wpdb->get_results('SHOW TABLES', ARRAY_N);
echo 'Total tables: ' . count($tables) . "\n";
foreach ($tables as $t) {
    if (strpos($t[0], 'tsa_') !== false) {
        echo '  - ' . $t[0] . "\n";
    }
}
echo "\nActive theme: " . get_option('stylesheet') . "\n";
echo "Template: " . get_option('template') . "\n";
echo "TSA Core plugin active: ";
$active = get_option('active_plugins', array());
echo in_array('tsa-core/tsa-core.php', $active, true) ? "YES\n" : "NO\n";
?>