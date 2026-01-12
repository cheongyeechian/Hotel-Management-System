<?php
/**
 * Security Headers Implementation
 * Sets Content Security Policy and other security headers
 */

function setSecurityHeaders() {
    // Content Security Policy
    $csp = array(
        "default-src 'self'",
        "script-src 'self' 'unsafe-inline' https://cdn.jsdelivr.net https://ajax.googleapis.com https://unpkg.com",
        "style-src 'self' 'unsafe-inline' https://maxcdn.bootstrapcdn.com https://cdn.jsdelivr.net https://cdnjs.cloudflare.com",
        "img-src 'self' data: https:",
        "font-src 'self' https://maxcdn.bootstrapcdn.com https://cdnjs.cloudflare.com",
        "connect-src 'self'",
        "frame-ancestors 'none'",
        "base-uri 'self'",
        "form-action 'self'"
    );
    
    header("Content-Security-Policy: " . implode("; ", $csp));
    
    // Additional Security Headers
    header("X-Frame-Options: DENY");
    header("X-Content-Type-Options: nosniff");
    header("X-XSS-Protection: 1; mode=block");
    header("Referrer-Policy: strict-origin-when-cross-origin");
}

// Call the function to set headers
setSecurityHeaders();
?>

