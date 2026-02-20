<?php
header('Content-Type: application/json');
require 'db.php';
if($_SERVER['REQUEST_METHOD']!=='POST'){echo json_encode(['error'=>'Invalid method']);exit;}
$name=trim($_POST['name'] ?? '');
$email=trim($_POST['email'] ?? '');
$password=trim($_POST['password'] ?? '');
$role=trim($_POST['role'] ?? 'customer');
if(!$name || !$email || !$password){echo json_encode(['error'=>'Missing fields']);exit;}
try{
  $stmt=$pdo->prepare('SELECT id FROM users WHERE email=?');$stmt->execute([$email]);if($stmt->fetch()){echo json_encode(['error'=>'Email exists']);exit;}
  $hash=password_hash($password,PASSWORD_DEFAULT);
  $stmt=$pdo->prepare('INSERT INTO users (name,email,password,role) VALUES (?,?,?,?)');
  $stmt->execute([$name,$email,$hash,$role]);
  echo json_encode(['success'=>true,'user_id'=>$pdo->lastInsertId()]);
}catch(Exception $e){http_response_code(500);echo json_encode(['error'=>$e->getMessage()]);}
