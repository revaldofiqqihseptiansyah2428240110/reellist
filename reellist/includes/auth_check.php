<?php
/**
 * Reellist - Auth Check
 * Sesi 1: Persiapan & Database
 * 
 * Include file ini di awal setiap halaman yang memerlukan login
 */

require_once __DIR__ . '/functions.php';

startSession();

// Jika user belum login, redirect ke login page
if (!isLoggedIn()) {
    header('Location: index.php');
    exit;
}

// Set current user info
$currentUserId = getUserId();
$currentUsername = getUsername();
