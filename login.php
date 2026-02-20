<?php
session_start();
header('Content-Type: application/json');
require 'db.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){echo json_encode(['error'=>'Invalid method']);exit;}
$email=trim($_POST['email'] ?? '');
$password=trim($_POST['password'] ?? '');
if(!$email || !$password){echo json_encode(['error'=>'Missing fields']);exit;}
try{
  $stmt=$pdo->prepare('SELECT id,name,email,password,role FROM users WHERE email=?');$stmt->execute([$email]);$u=$stmt->fetch();
  if(!$u || !password_verify($password,$u['password'])){echo json_encode(['error'=>'Invalid credentials']);exit;}
  $_SESSION['user_id']=$u['id'];$_SESSION['user_name']=$u['name'];$_SESSION['role']=$u['role'];
  echo json_encode(['success'=>true,'role'=>$u['role']]);
}catch(Exception $e){echo json_encode(['error'=>$e->getMessage()]);}
