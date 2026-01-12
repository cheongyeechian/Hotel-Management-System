<?php
require_once __DIR__ . '/../includes/security_headers.php';
require_once __DIR__ . '/../includes/session_config.php';
startSecureSession();
include '../config.php';

// Fix XSS Vulnerability: Sanitize user input
$search = isset($_GET['search']) ? htmlspecialchars($_GET['search'], ENT_QUOTES, 'UTF-8') : '';
?>
<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Room Booking Search</title>
</head>
<body>
<?php
// SECURE: Input is now escaped using htmlspecialchars()
echo "<h3>Search results for: " . $search . "</h3>";
?>
</body>
</html>
