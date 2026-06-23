<?php
/**
 * Reellist - API Logout
 * Sesi 2: Autentikasi
 */

require_once __DIR__ . '/../includes/functions.php';

clearSession();

// Redirect ke halaman login
header("Location: ../index.php");
exit();
