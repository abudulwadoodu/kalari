<?php
/**
 * Site-wide configuration and settings.
 * Update these values to customize the site without touching page markup.
 */

// Basic site info
define('SITE_NAME', 'Bogar Veera Marma Kalari');
define('SITE_TAGLINE', 'Traditional Kalaripayattu & Marma Therapy Academy');
define('SITE_URL', 'https://www.bogarveeramarmakalari.example');
define('SITE_DESCRIPTION', 'Learn authentic Kalaripayattu and receive traditional Marma Therapy healing at our academy in Paravila, Thiruvananthapuram (Trivandrum), Kerala.');

// Base path the app is served from (e.g. '' at domain root, '/kalari' in a subfolder).
// Auto-detected so the same codebase works both locally (XAMPP subfolder) and in production (domain root).
define('BASE_URL', rtrim(str_replace('\\', '/', dirname($_SERVER['SCRIPT_NAME'] ?? '')), '/'));

// Contact details
define('CONTACT_ADDRESS', 'Bogar Veera Marma Kalari, Paravila, Thiruvananthapuram (Trivandrum), Kerala, India');
define('CONTACT_PHONE', '+91 98765 43210');
define('CONTACT_PHONE_LINK', '+919876543210');
define('CONTACT_WHATSAPP', '919876543210');
define('CONTACT_EMAIL', 'info@bogarveeramarmakalari.example');
define('CONTACT_MAP_EMBED', 'https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3944.0!2d76.9366!3d8.5241!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x0%3A0x0!2zOMKwMzEnMjYuOCJOIDc2wrA1NicxMS44IkU!5e0!3m2!1sen!2sin!4v0');

// Social links (leave blank string to hide an icon in the footer)
define('SOCIAL_FACEBOOK', 'https://facebook.com/');
define('SOCIAL_INSTAGRAM', 'https://instagram.com/');
define('SOCIAL_YOUTUBE', 'https://youtube.com/');
define('SOCIAL_TWITTER', '');

// Timezone
date_default_timezone_set('Asia/Kolkata');

// Error reporting (set to 0 in production)
define('DEBUG_MODE', false);
if (DEBUG_MODE) {
    error_reporting(E_ALL);
    ini_set('display_errors', '1');
} else {
    error_reporting(0);
    ini_set('display_errors', '0');
}

/**
 * Load a JSON data file from /data and return it as an associative array.
 */
function load_json_data(string $filename): array
{
    $path = __DIR__ . '/../data/' . $filename;
    if (!file_exists($path)) {
        return [];
    }
    $json = file_get_contents($path);
    $data = json_decode($json, true);
    return is_array($data) ? $data : [];
}

/**
 * Escape a string for safe HTML output.
 */
function h(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Build the <title> tag content for a page.
 */
function page_title(string $title): string
{
    return $title ? $title . ' | ' . SITE_NAME : SITE_NAME . ' — ' . SITE_TAGLINE;
}
