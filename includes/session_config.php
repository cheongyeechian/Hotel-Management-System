<?php
/**
 * Secure Session Configuration
 * Sets HttpOnly, Secure, and SameSite cookie attributes
 */

function startSecureSession() {
    // Configure session cookie parameters
    $cookieParams = array(
        'lifetime' => 0,              // Session cookie expires when browser closes
        'path' => '/',                // Available across entire domain
        'domain' => '',               // Current host
        'secure' => false,            // Set to true in production (HTTPS only)
        'httponly' => true,           // No JavaScript access
        'samesite' => 'Strict'        // No cross-site requests
    );
    
    session_set_cookie_params($cookieParams);
    
    // Additional security settings
    ini_set('session.use_strict_mode', 1);           // Only accept server-generated session IDs
    ini_set('session.use_only_cookies', 1);          // Prevent session IDs in URLs
    ini_set('session.cookie_httponly', 1);           // HttpOnly flag
    ini_set('session.cookie_secure', 0);              // Set to 1 in production (HTTPS)
    ini_set('session.cookie_samesite', 'Strict');    // SameSite=Strict
    
    // Start session if not already started
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }
    
    // Periodic session ID regeneration (every 30 minutes)
    if (!isset($_SESSION['last_regeneration'])) {
        $_SESSION['last_regeneration'] = time();
    } elseif (time() - $_SESSION['last_regeneration'] > 1800) {
        session_regenerate_id(true);
        $_SESSION['last_regeneration'] = time();
    }
}

function destroySecureSession() {
    // Clear all session data
    $_SESSION = array();
    
    // Expire the session cookie
    if (isset($_COOKIE[session_name()])) {
        $params = session_get_cookie_params();
        setcookie(
            session_name(),
            '',
            time() - 42000,
            $params['path'],
            $params['domain'],
            $params['secure'],
            $params['httponly']
        );
    }
    
    // Destroy the session
    session_destroy();
}
?>

