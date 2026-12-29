<?php
require_once __DIR__ . "/../config/keamanan.php";

$_SESSION = [];
session_destroy();

header("Location: login.php");
exit;
