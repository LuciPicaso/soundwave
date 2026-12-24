<?php
require_once __DIR__ . '/server/auth.php';
checkToken();
$_SESSION = [];
session_destroy();
header('Location: login.php', true, 303);
