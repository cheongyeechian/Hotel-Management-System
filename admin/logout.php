<?php
require_once __DIR__ . '/../includes/session_config.php';
startSecureSession();
destroySecureSession();
header("Location: ../index.php");
exit();
?>