<?php
require_once __DIR__.'/../Model/session.php';
checkPost();
require_once __DIR__.'/../Model/db.php';
$name=trim($_POST['name'] ?? '');
$email=trim($_POST['email'] ?? '');
$password=$_POST['password'] ?? '';
$error='';
if (!preg_match('/^[\p{L}\p{M} .-]{2,100}$/u',$name)) $error='Enter a valid name (2–100 characters).';
elseif (!filter_var($email,FILTER_VALIDATE_EMAIL) || strlen($email)>100) $error='Enter a valid email.';
elseif (strlen($password)<8 || strlen($password)>72) $error='Password must be 8–72 bytes.';
if ($error) { flash($error); go('../register.php'); }
$hash=password_hash($password,PASSWORD_DEFAULT);
try {
    $stmt=$conn->prepare('INSERT INTO admins (name,email,password) VALUES (?,?,?)');
    $stmt->bind_param('sss',$name,$email,$hash);
    $stmt->execute();
} catch (mysqli_sql_exception $ex) {
    flash($ex->getCode()===1062?'Email already exists.':'Registration failed. Please try again.');
    go('../register.php');
}
flash('Account created successfully. Please sign in.','success');
go('../login.php');
