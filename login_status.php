<?php
/**
 * Moodle login status checker.
 * Place this file in the root directory of your Moodle installation.
 * It will be requested by external sites to determine if the user is currently logged in.
 */

// Define AJAX_SCRIPT so Moodle knows this is a lightweight JSON response and doesn't load full UI HTML templates
define('AJAX_SCRIPT', true);

// Include Moodle configuration file
require_once(__DIR__ . '/config.php');

// Enable CORS if the landing page is hosted on a different subdomain or domain.
// Replace '*' with the specific origin of your external site in production (e.g., 'https://your-external-site.com')
header('Access-Control-Allow-Origin: *'); 
// NOTE: If using cookies across domains, Access-Control-Allow-Origin cannot be '*' and must be the exact origin,
// and you must uncomment the line below:
// header('Access-Control-Allow-Credentials: true');

header('Content-Type: application/json; charset=utf-8');

// Check if user is logged in and not a guest user
$isLoggedIn = isloggedin() && !isguestuser();

$response = [
    'loggedin' => $isLoggedIn,
];

// If logged in, optionally expose additional non-sensitive information
if ($isLoggedIn) {
    global $USER;
    $response['username'] = $USER->username;
    $response['fullname'] = fullname($USER);
}

echo json_encode($response);
