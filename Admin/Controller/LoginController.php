<?php
require_once __DIR__.'/../Model/session.php';
checkPost();
require_once __DIR__.'/../Model/db.php';
$email=trim($_POST['email'] ?? '');
$password=$_POST['password'] ?? '';
if (!filter_var($email,FILTER_VALIDATE_EMAIL) || $password==='') {
    flash('Enter a valid email and password.'); go('../login.php');
}
$stmt=$conn->prepare('SELECT id,name,email,password FROM admins WHERE email=?');
$stmt->bind_param('s',$email);
$stmt->execute();
$user=$stmt->get_result()->fetch_assoc();
if (!$user || !password_verify($password,$user['password'])) {
    flash('Invalid email or password.'); go('../login.php');
}
session_regenerate_id(true);
$_SESSION['admin_id']=$user['id'];
$_SESSION['name']=$user['name'];
$_SESSION['email']=$user['email'];
unset($_SESSION['csrf']);
go('../dashboard.php');
