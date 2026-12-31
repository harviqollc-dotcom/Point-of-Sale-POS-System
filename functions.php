<?php
function e($v): string { return htmlspecialchars((string)$v, ENT_QUOTES, 'UTF-8'); }
function money($v): string { return 'KSh ' . number_format((float)$v, 2); }
function redirect(string $url): never { header('Location: '.$url); exit; }
function flash(string $type, string $message): void { $_SESSION['flash']=['type'=>$type,'message'=>$message]; }
function get_flash(): ?array { $f=$_SESSION['flash']??null; unset($_SESSION['flash']); return $f; }
function csrf_field(): string { if(empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(32)); return '<input type="hidden" name="csrf_token" value="'.e($_SESSION['csrf']).'">'; }
function verify_csrf(): void { if($_SERVER['REQUEST_METHOD']==='POST' && !hash_equals($_SESSION['csrf']??'', $_POST['csrf_token']??'')){ http_response_code(419); exit('Invalid or expired form token. Go back and try again.'); } }
function require_role(array $roles): void { if(!in_array($_SESSION['user']['role']??'', $roles, true)){ http_response_code(403); exit('You do not have permission to access this page.'); } }
