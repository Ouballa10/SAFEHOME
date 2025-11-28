<?php
// config.php
define('DB_HOST', 'localhost');
define('DB_USER', 'root');      // بدّل إذا لزم
define('DB_PASS', '');          // بدّل إذا لزم
define('DB_NAME', 'myapp');

$mysqli = new mysqli(DB_HOST, DB_USER, DB_PASS, DB_NAME);
if ($mysqli->connect_errno) {
    die("DB connection failed: " . $mysqli->connect_error);
}
$mysqli->set_charset('utf8mb4_
