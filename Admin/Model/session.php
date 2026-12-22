<?php
ini_set('session.use_strict_mode', '1');
session_set_cookie_params(['httponly'=>true, 'samesite'=>'Lax', 'secure'=>!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off']);
session_name('HMSADMIN');
session_start();
function e($s) { return htmlspecialchars((string)$s, ENT_QUOTES, 'UTF-8'); }
function token() { return $_SESSION['csrf'] ??= bin2hex(random_bytes(32)); }
function checkPost() {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST' || !hash_equals(token(), (string)($_POST['csrf'] ?? ''))) {
        http_response_code(403); exit('Invalid request. Return to the form and try again.');
    }
}
function flash($message, $type='error') { $_SESSION['flash'] = [$message,$type]; }
function showFlash() { if (isset($_SESSION['flash'])) { [$m,$t]=$_SESSION['flash']; unset($_SESSION['flash']); echo '<div class="notice '.e($t).'">'.e($m).'</div>'; } }
function go($url) { header('Location: '.$url); exit; }
