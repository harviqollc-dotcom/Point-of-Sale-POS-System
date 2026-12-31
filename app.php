<?php
define('APP_NAME', 'SmartPOS');
define('BASE_URL', ''); // Leave blank when installed in the web root.
date_default_timezone_set('Africa/Nairobi');
if (session_status() === PHP_SESSION_NONE) { session_set_cookie_params(['httponly'=>true,'samesite'=>'Lax','secure'=>!empty($_SERVER['HTTPS'])]); session_start(); }
