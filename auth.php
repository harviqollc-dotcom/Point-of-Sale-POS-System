<?php
require_once __DIR__.'/../config/app.php';
require_once __DIR__.'/../config/database.php';
require_once __DIR__.'/functions.php';
function require_login(): void { if(empty($_SESSION['user'])) { flash('warning','Please sign in to continue.'); redirect('login.php'); } }
