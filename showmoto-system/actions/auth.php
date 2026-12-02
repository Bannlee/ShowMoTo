<?php
require_once __DIR__.'/../includes/bootstrap.php';
if($_SERVER['REQUEST_METHOD']!=='POST') { header('Location: ../login.php'); exit; }
verifyCsrf();$pdo=db();$mode=$_POST['mode']??'login';
try {
 if($mode==='register'){
  $name=trim($_POST['full_name']??'');$user=trim($_POST['username']??'');$email=trim($_POST['email']??'');$pw=$_POST['password']??'';
  if(mb_strlen($name)<2||!preg_match('/^[A-Za-z0-9_]{3,30}$/',$user)||!filter_var($email,FILTER_VALIDATE_EMAIL)||strlen($pw)<8)throw new RuntimeException('Please complete all fields correctly. Password must be at least 8 characters.');
  $q=$pdo->prepare("INSERT INTO users(full_name,username,email,password_hash,role) VALUES(?,?,?,?, 'Client')");$q->execute([$name,$user,$email,password_hash($pw,PASSWORD_DEFAULT)]);
  $_SESSION['user']=['user_id'=>(int)$pdo->lastInsertId(),'full_name'=>$name,'username'=>$user,'email'=>$email,'role'=>'Client'];session_regenerate_id(true);header('Location: ../index.php');exit;
 }
 $id=trim($_POST['identifier']??'');$q=$pdo->prepare("SELECT * FROM users WHERE (email=? OR username=?) AND status='Active'");$q->execute([$id,$id]);$u=$q->fetch();
 if(!$u||!password_verify($_POST['password']??'',$u['password_hash']))throw new RuntimeException('Incorrect username/email or password.');
 $_SESSION['user']=['user_id'=>(int)$u['user_id'],'full_name'=>$u['full_name'],'username'=>$u['username'],'email'=>$u['email'],'role'=>$u['role']];session_regenerate_id(true);
 $to=$u['role']==='Admin'?'admin.php':'index.php';header('Location: ../'.$to);exit;
} catch(Throwable $e) { $_SESSION['auth_error']=$e instanceof PDOException?'That username or email is already registered.':$e->getMessage();header('Location: ../login.php');exit; }
