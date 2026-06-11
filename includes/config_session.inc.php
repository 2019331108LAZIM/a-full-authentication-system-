<?php

ini_set('session.use_only_cookies', 1);
ini_set('session.use_strict_mode', 1);

session_set_cookie_params([
    'lifetime' => 1800,
    'path' => '/',
    'domain' => 'localhost',
    'secure' => true,
    'httponly' => true,
]);

session_start();

if (isset($_SESSION['user_id'])) {
    if (!isset($_SESSION['last_regeneration'])) {
        regenerate_session_id_loggedin();
    } else {
        $interval = 60*30; // Fixed: Added missing $ sign
        if (time() - $_SESSION['last_regeneration'] > $interval) {
            regenerate_session_id_loggedin();
        }
    }
} else {
    if (!isset($_SESSION['last_regeneration'])) {
        regenerate_session_id();
    } else {
        $interval = 60*30; // Fixed: Added missing $ sign
        if (time() - $_SESSION['last_regeneration'] > $interval) {
            regenerate_session_id();
        }
    }
}

function regenerate_session_id_loggedin()
{
    // Append user id securely without breaking active session restrictions
    $user_id = $_SESSION['user_id'];
    session_regenerate_id(true);
    $newSessionid = session_create_id();
    $sessionid = $newSessionid . "_" . $user_id;
    session_id($sessionid);

    $_SESSION['last_regeneration'] = time();
}

function regenerate_session_id()
{
    session_regenerate_id(true);
    $_SESSION['last_regeneration'] = time();
}