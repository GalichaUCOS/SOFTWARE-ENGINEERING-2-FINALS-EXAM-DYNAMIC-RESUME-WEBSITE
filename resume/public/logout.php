<?php
// public/logout.php
require_once __DIR__ . '/../core/db.php';
session_unset();
session_destroy();
header('Location: login.php');
exit;
