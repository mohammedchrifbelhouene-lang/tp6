<?php

if (session_status() !== PHP_SESSION_ACTIVE) {
    session_start();
}

require_once __DIR__ . '/db.php';
require_once __DIR__ . '/functions.php';
require_once __DIR__ . '/users.php';
require_once __DIR__ . '/events.php';
require_once __DIR__ . '/registrations.php';
