<?php

require_once __DIR__ . '/includes/functions.php';

// Clear all session data.
$_SESSION = [];

// Destroy the session.
session_destroy();

// Redirect to login.
header('Location: /adentra-app/login.php');
exit;