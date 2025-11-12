<?php
/**
 * Run site scan manually
 *
 * Access this file directly to trigger a site scan:
 * php run-scan.php
 */

// Load WordPress
require_once(__DIR__ . '/../../../wp-load.php');

if (!defined('WPINC')) {
    die('WordPress not loaded');
}

echo "Starting site scan...\n";

require_once(__DIR__ . '/includes/class-wpai-site-scanner.php');

$scanner = new WPAI_Site_Scanner();
$result = $scanner->scan_site();

echo "Scan completed!\n";
echo "Found:\n";
echo "- " . count($result['plugins']) . " plugins\n";
echo "- " . count($result['post_types']) . " custom post types\n";
echo "- " . count($result['taxonomies']) . " taxonomies\n";
echo "- " . count($result['shortcodes']) . " shortcodes\n";
echo "\nScan data saved to database.\n";
